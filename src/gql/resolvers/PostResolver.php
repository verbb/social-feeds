<?php
namespace verbb\socialfeeds\gql\resolvers;

use verbb\socialfeeds\SocialFeeds;
use verbb\socialfeeds\base\SourceInterface;

use craft\gql\base\Resolver;

use GraphQL\Error\UserError;
use GraphQL\Type\Definition\ResolveInfo;

class PostResolver extends Resolver
{
    // Static Methods
    // =========================================================================

    public static function resolve($source, array $arguments, $context, ResolveInfo $resolveInfo): mixed
    {
        $arguments = self::_normalizeArguments($arguments);

        if ($source instanceof SourceInterface) {
            return $source->getPosts($arguments);
        }

        // Directly under `socialFeeds`, there's no source to get posts from, so use every source that a feed could
        $sources = array_filter(SocialFeeds::$plugin->getSources()->getAllEnabledSources(), function($source) {
            return $source->isConnected();
        });

        return SocialFeeds::$plugin->getPosts()->getPostsForSources($sources, $arguments);
    }

    public static function resolveOne($source, array $arguments, $context, ResolveInfo $resolveInfo)
    {
        return $source->getPosts(self::_normalizeArguments($arguments))[0] ?? null;
    }

    private static function _normalizeArguments(array $arguments): array
    {
        $limit = $arguments['limit'] ?? self::DEFAULT_LIMIT;
        $offset = $arguments['offset'] ?? 0;

        if ($limit < 0 || $limit > self::MAX_LIMIT) {
            throw new UserError('`limit` must be between 0 and 100.');
        }

        if ($offset < 0) {
            throw new UserError('`offset` must be zero or greater.');
        }

        $arguments['limit'] = $limit;
        $arguments['offset'] = $offset;

        return $arguments;
    }


    // Constants
    // =========================================================================

    private const DEFAULT_LIMIT = 50;
    private const MAX_LIMIT = 100;
}
