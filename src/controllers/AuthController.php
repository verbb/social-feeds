<?php
namespace verbb\socialfeeds\controllers;

use verbb\socialfeeds\SocialFeeds;

use Craft;
use craft\elements\User;
use craft\web\Controller;

use yii\web\ForbiddenHttpException;
use yii\web\Response;

use verbb\auth\Auth;
use verbb\auth\helpers\Session;

use Throwable;

class AuthController extends Controller
{
    // Properties
    // =========================================================================

    protected array|int|bool $allowAnonymous = ['callback'];


    // Public Methods
    // =========================================================================

    public function beforeAction($action): bool
    {
        // Don't require CSRF validation for callback requests
        if ($action->id === 'callback') {
            $this->enableCsrfValidation = false;
        }

        return parent::beforeAction($action);
    }

    public function actionConnect(): ?Response
    {
        $this->requirePermission('socialFeeds-sources');
        $this->requirePostRequest();

        $sourceHandle = $this->request->getRequiredParam('source');

        try {
            if (!($source = SocialFeeds::$plugin->getSources()->getSourceByHandle($sourceHandle))) {
                return $this->asFailure(Craft::t('social-feeds', 'Unable to find source “{source}”.', ['source' => $sourceHandle]));
            }

            // Keep track of which source instance is for, so we can fetch it in the callback
            Session::set('sourceHandle', $sourceHandle);

            // Keep track of who started the connection, so the callback can check they're still allowed to finish it
            Session::set('socialFeedsUserId', Craft::$app->getUser()->getId());

            return Auth::$plugin->getOAuth()->connect('social-feeds', $source);
        } catch (Throwable $e) {
            SocialFeeds::error('Unable to authorize connect “{source}”: “{message}” {file}:{line}', [
                'source' => $sourceHandle,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return $this->asFailure(Craft::t('social-feeds', 'Unable to authorize connect “{source}”.', ['source' => $sourceHandle]));
        }
    }

    public function actionCallback(): ?Response
    {
        // Restore the session data that we saved before authorization redirection from the cache back to session
        Session::restoreSession($this->request->getParam('state'));

        $this->_requireAuthorizedInitiator();

        // Get both the origin (failure) and redirect (success) URLs
        $origin = Session::get('origin');
        $redirect = Session::get('redirect');

        // Get the source we're current authorizing
        if (!($sourceHandle = Session::get('sourceHandle'))) {
            Session::setError('social-feeds', Craft::t('social-feeds', 'Unable to find source.'), true);

            return $this->redirect($origin);
        }

        if (!($source = SocialFeeds::$plugin->getSources()->getSourceByHandle($sourceHandle))) {
            Session::setError('social-feeds', Craft::t('social-feeds', 'Unable to find source “{source}”.', ['source' => $sourceHandle]), true);

            return $this->redirect($origin);
        }

        try {
            // Fetch the access token from the source and create a Token for us to use
            $token = Auth::$plugin->getOAuth()->callback('social-feeds', $source);

            if (!$token) {
                Session::setError('social-feeds', Craft::t('social-feeds', 'Unable to fetch token.'), true);

                return $this->redirect($origin);
            }

            // Save the token to the Auth plugin, with a reference to this source
            $token->reference = $source->id;
            Auth::$plugin->getTokens()->upsertToken($token);
        } catch (Throwable $e) {
            $error = Craft::t('social-feeds', 'Unable to process callback for “{source}”: “{message}” {file}:{line}', [
                'source' => $sourceHandle,
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            SocialFeeds::error($error);

            // Show the error detail in the CP
            Craft::$app->getSession()->setFlash('social-feeds:callback-error', $error);

            return $this->redirect($origin);
        }

        Session::setNotice('social-feeds', Craft::t('social-feeds', '{provider} connected.', ['provider' => $source->providerName]), true);

        return $this->redirect($redirect);
    }

    public function actionDisconnect(): ?Response
    {
        $this->requirePermission('socialFeeds-sources');
        $this->requirePostRequest();

        $sourceHandle = $this->request->getRequiredParam('source');

        if (!($source = SocialFeeds::$plugin->getSources()->getSourceByHandle($sourceHandle))) {
            return $this->asFailure(Craft::t('social-feeds', 'Unable to find source “{source}”.', ['source' => $sourceHandle]));
        }

        // Delete all tokens for this source
        Auth::$plugin->getTokens()->deleteTokenByOwnerReference('social-feeds', $source->id);

        return $this->asModelSuccess($source, Craft::t('social-feeds', '{provider} disconnected.', ['provider' => $source->providerName]), 'source');
    }


    // Private Methods
    // =========================================================================

    private function _requireAuthorizedInitiator(): void
    {
        $userId = Session::get('socialFeedsUserId');

        // Only accept callbacks for a connection started by a user who can still manage sources
        if (!is_int($userId) && !(is_string($userId) && ctype_digit($userId))) {
            throw new ForbiddenHttpException('The Social Feeds connection is no longer authorized.');
        }

        $user = Craft::$app->getUsers()->getUserById((int)$userId);

        if (
            !$user ||
            $user->getStatus() !== User::STATUS_ACTIVE ||
            $user->locked ||
            $user->passwordResetRequired ||
            !$user->can('socialFeeds-sources')
        ) {
            throw new ForbiddenHttpException('The Social Feeds connection is no longer authorized.');
        }
    }

}
