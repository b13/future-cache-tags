# CDNs and Your Own Code

## Purging a CDN or Reverse Proxy

If you use [Proxy Cache Manager](https://b13.com/typo3-extensions/proxycachemanager?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags),
there is nothing to configure. Its cache belongs to the cache group `pages`, so
when the worker flushes the cache tags of a record, the matching URLs are purged
at your CDN as well.

## Reacting to Flushed Caches

The worker flushes the caches through the CacheManager, not through DataHandler,
so the `clearCachePostProc` hooks of other extensions do not run at the due date.

After every run that flushed caches, the worker dispatches
`B13\FutureCacheTags\Event\AfterScheduledCachesFlushedEvent` with the flushed
tags, the flushed cache groups, and the records that were due. Listen to it to
re-render static files, or to purge a reverse proxy with your own code:

```php
use B13\FutureCacheTags\Event\AfterScheduledCachesFlushedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

final class PurgeProxyListener
{
    #[AsEventListener]
    public function __invoke(AfterScheduledCachesFlushedEvent $event): void
    {
        $tags = $event->getTags();       // tags of the "pages" cache group
        $groups = $event->getGroups();   // "pages" or "all", if a whole group was flushed
        // ...
    }
}
```
