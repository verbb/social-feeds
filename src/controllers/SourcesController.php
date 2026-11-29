<?php
namespace verbb\socialfeeds\controllers;

use verbb\socialfeeds\SocialFeeds;
use verbb\socialfeeds\base\SourceInterface;
use verbb\socialfeeds\records\Source as SourceRecord;

use Craft;
use craft\helpers\App;
use craft\helpers\ArrayHelper;
use craft\helpers\Json;
use craft\web\Controller;

use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SourcesController extends Controller
{
    // Public Methods
    // =========================================================================

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->requireCpRequest();
        $this->requirePermission('socialFeeds-sources');

        return true;
    }

    public function actionIndex(): Response
    {
        $sources = SocialFeeds::$plugin->getSources()->getAllSources();

        return $this->renderTemplate('social-feeds/sources', [
            'sources' => $sources,
        ]);
    }

    public function actionEdit(?string $handle = null, SourceInterface $source = null): Response
    {
        $sourcesService = SocialFeeds::$plugin->getSources();

        if ($source === null) {
            if ($handle !== null) {
                $source = $sourcesService->getSourceByHandle($handle);

                if ($source === null) {
                    throw new NotFoundHttpException('Source not found');
                }
            }
        }

        $allSourceTypes = $sourcesService->getAllSourceTypes();

        $sourceInstances = [];
        $sourceOptions = [];

        foreach ($allSourceTypes as $sourceType) {
            /** @var SourceInterface $sourceInstance */
            $sourceInstance = Craft::createObject($sourceType);

            if ($source === null) {
                $source = $sourceInstance;
            }

            $sourceInstances[$sourceType] = $sourceInstance;

            $sourceOptions[] = [
                'value' => $sourceType,
                'label' => $sourceInstance::displayName(),
            ];
        }

        // Sort them by name
        ArrayHelper::multisort($sourceOptions, 'label');

        if ($handle && $sourcesService->getSourceByHandle($handle)) {
            $title = trim($source->name) ?: Craft::t('social-feeds', 'Edit Source');
        } else {
            $title = Craft::t('social-feeds', 'Create a new source');
        }

        return $this->renderTemplate('social-feeds/sources/_edit', [
            'title' => $title,
            'source' => $source,
            'sourceOptions' => $sourceOptions,
            'sourceInstances' => $sourceInstances,
            'sourceTypes' => $allSourceTypes,
        ]);
    }

    public function actionSave(): ?Response
    {
        $this->requirePostRequest();

        $sourcesService = SocialFeeds::$plugin->getSources();
        $sourceId = $this->request->getParam('sourceId') ?: null;
        $type = $this->request->getParam('type');

        if ($sourceId) {
            $oldSource = $sourcesService->getSourceById($sourceId);

            if (!$oldSource) {
                throw new BadRequestHttpException("Invalid source ID: $sourceId");
            }
        }

        $handle = $this->request->getParam('handle');
        $settings = $this->request->getParam("types.$type");

        $source = $sourcesService->createSource([
            'id' => $sourceId,
            'type' => $type,
            'name' => $this->request->getParam('name'),
            'handle' => $handle,
            'enabled' => (bool)$this->request->getParam('enabled'),
            'settings' => $settings,
        ]);

        if ($error = $this->_getEnvironmentSettingsError($source, $settings, $handle)) {
            [$attribute, $message] = $error;

            $source->addError($attribute, $message);

            return $this->asModelFailure($source, Craft::t('social-feeds', 'Couldn’t save source.'), 'source');
        }

        if (!$sourcesService->saveSource($source)) {
            return $this->asModelFailure($source, Craft::t('social-feeds', 'Couldn’t save source.'), 'source');
        }

        return $this->asModelSuccess($source, Craft::t('social-feeds', 'Source saved.'), 'source');
    }

    public function actionReorder(): Response
    {
        $this->requirePostRequest();
        $this->requireAcceptsJson();

        $sourceIds = Json::decode($this->request->getRequiredBodyParam('ids'));
        SocialFeeds::$plugin->getSources()->reorderSources($sourceIds);

        return $this->asSuccess();
    }

    public function actionDelete(): Response
    {
        $this->requirePostRequest();
        $this->requireAcceptsJson();

        $sourceId = $this->request->getRequiredBodyParam('id');

        SocialFeeds::$plugin->getSources()->deleteSourceById($sourceId);

        return $this->asSuccess();
    }

    public function actionRefreshSettings(): Response
    {
        $this->requirePostRequest();
        $this->requireAcceptsJson();

        $sourcesService = SocialFeeds::$plugin->getSources();

        $sourceHandle = $this->request->getRequiredBodyParam('source');
        $setting = $this->request->getRequiredBodyParam('setting');

        $source = $sourcesService->getSourceByHandle($sourceHandle);

        if (!$source) {
            throw new BadRequestHttpException("Invalid source: $sourceHandle");
        }

        return $this->asJson($source->getSourceSettings($setting, false));
    }


    // Private Methods
    // =========================================================================

    /**
     * Returns the setting and error message when the posted source settings can't be saved by the current user, or
     * `null` when they can.
     *
     * The client ID is resolved with `App::parseEnv()` and sent to the provider in the authorisation URL the user's
     * browser opens, so only admins can point source settings at environment variables. A reference an admin already
     * saved can stay. Changing the source type also means entering a variable-backed client ID or secret again, so it
     * can't move to another provider. This follows the Craft 5 release, which uses a Base helper that Base 2 lacks.
     */
    private function _getEnvironmentSettingsError(SourceInterface $source, mixed $posted, mixed $handle): ?array
    {
        if (Craft::$app->getRequest()->getIsConsoleRequest() || Craft::$app->getUser()->getIsAdmin()) {
            return null;
        }

        if (is_string($posted)) {
            $posted = Json::decodeIfJson($posted);
        }

        $posted = is_array($posted) ? $posted : [];

        // Config file overrides replace posted settings when the source is created, so those values never come from
        // the request.
        if (is_string($handle) && $handle !== '' && $posted) {
            $posted = array_diff_key($posted, SocialFeeds::$plugin->getSources()->getSourceOverrides($handle));
        }

        // Compare against the saved row, because loaded sources have config file overrides merged into their settings.
        // Use the created source's ID, as posted settings can also set it.
        $record = $source->id ? SourceRecord::findOne(['id' => $source->id]) : null;
        $stored = $record ? Json::decodeIfJson((string)$record->settings) : [];
        $stored = is_array($stored) ? $stored : [];

        foreach ($this->_getEnvironmentReferences($posted) as [$path, $value]) {
            if ($this->_getValueAt($stored, $path) !== $value) {
                $attribute = is_string($path[0]) ? $path[0] : 'settings';

                return [$attribute, Craft::t('social-feeds', 'Only admins can use environment variables here.')];
            }
        }

        if (!$record || $record->type === get_class($source)) {
            return null;
        }

        foreach (['clientId', 'clientSecret'] as $attribute) {
            $saved = $stored[$attribute] ?? null;
            $carried = !array_key_exists($attribute, $posted) || $posted[$attribute] === $saved;

            if ($carried && $this->_containsEnvironmentReference($saved)) {
                return [$attribute, Craft::t('social-feeds', 'Enter the credentials again after changing where this connects.')];
            }
        }

        return null;
    }

    private function _containsEnvironmentReference(mixed $value): bool
    {
        if (!is_string($value) || !str_contains($value, '$')) {
            return false;
        }

        // The `${VAR}` and `$VAR` forms that `App::parseEnv()` resolves. Craft 4 releases differ in exactly which shapes
        // they resolve, so a value the installed version would change counts as well.
        return preg_match('/\$\{\w+}/', $value) === 1
            || preg_match('/(?<=^|\/)\$\w+(?=$|\/)/', $value) === 1
            || (preg_match('/\$\w/', $value) === 1 && App::parseEnv($value) !== $value);
    }

    private function _getEnvironmentReferences(array $settings, array $path = []): array
    {
        $references = [];

        foreach ($settings as $key => $value) {
            if (is_array($value)) {
                array_push($references, ...$this->_getEnvironmentReferences($value, [...$path, $key]));
            } elseif ($this->_containsEnvironmentReference($value)) {
                $references[] = [[...$path, $key], $value];
            }
        }

        return $references;
    }

    private function _getValueAt(array $settings, array $path): mixed
    {
        foreach ($path as $key) {
            if (!is_array($settings) || !array_key_exists($key, $settings)) {
                return null;
            }

            $settings = $settings[$key];
        }

        return $settings;
    }
}
