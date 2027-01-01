<?php

declare(strict_types=1);

namespace B13\FutureCacheTags\Event;

/*
 * This file is part of TYPO3 CMS-based extension "future_cache_tags" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\FutureCacheTags\Cache\FlushTarget;
use B13\FutureCacheTags\Schedule\ScheduledRecord;

/**
 * Dispatched after the worker flushed the caches of due records.
 *
 * The caches are flushed through the CacheManager, not through DataHandler,
 * so the "clearCachePostProc" hooks do not run at this moment. Listen to this
 * event to react to the flushed tags, e.g. to re-render static files or to
 * purge a reverse proxy.
 */
final class AfterScheduledCachesFlushedEvent
{
    /**
     * @param list<ScheduledRecord> $records
     */
    public function __construct(
        private readonly FlushTarget $flushTarget,
        private readonly array $records,
    ) {
    }

    public function getFlushTarget(): FlushTarget
    {
        return $this->flushTarget;
    }

    /**
     * @return list<string>
     */
    public function getTags(string $group = 'pages'): array
    {
        return $this->flushTarget->getTags($group);
    }

    /**
     * Complete cache groups flushed, "pages" or "all"
     *
     * @return list<string>
     */
    public function getGroups(): array
    {
        return $this->flushTarget->getGroups();
    }

    /**
     * @return list<ScheduledRecord>
     */
    public function getRecords(): array
    {
        return $this->records;
    }
}
