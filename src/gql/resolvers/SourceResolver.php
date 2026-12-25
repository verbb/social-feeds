<?php
namespace verbb\socialfeeds\gql\resolvers;

use verbb\socialfeeds\SocialFeeds;
use verbb\socialfeeds\models\Feed;

use craft\gql\base\Resolver;
use craft\helpers\ArrayHelper;

use Exception;

use GraphQL\Type\Definition\ResolveInfo;

class SourceResolver extends Resolver
{
    // Static Methods
    // =========================================================================

    public static function resolve($source, array $arguments, $context, ResolveInfo $resolveInfo): mixed
    {
        // A feed's `sources` field should only return the sources in that feed
        if ($source instanceof Feed) {
            return self::_getSourcesForFeed($source, $arguments);
        }

        return SocialFeeds::$plugin->getSources()->getAllSourcesByParams($arguments);
    }

    public static function resolveOne($source, array $arguments, $context, ResolveInfo $resolveInfo): mixed
    {
        if (!array_key_exists('id', $arguments) && !array_key_exists('handle', $arguments) && !array_key_exists('uid', $arguments)) {
            throw new Exception('You must provide at least one identifier (`id`, `handle`, `uid`) argument to query a `source`.');
        }

        return SocialFeeds::$plugin->getSources()->getSourceByParams($arguments);
    }

    private static function _getSourcesForFeed(Feed $feed, array $arguments): array
    {
        $limit = ArrayHelper::remove($arguments, 'limit');

        $sources = array_filter($feed->getSources(), function($source) use ($arguments) {
            foreach ($arguments as $attribute => $values) {
                if (!in_array((string)$source->$attribute, array_map('strval', (array)$values), true)) {
                    return false;
                }
            }

            return true;
        });

        // Ignore a negative limit, the same as the query for all sources does
        return array_slice($sources, 0, $limit < 0 ? null : $limit);
    }
}
