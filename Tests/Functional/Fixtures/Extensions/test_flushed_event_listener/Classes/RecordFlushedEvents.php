<?php

declare(strict_types=1);

namespace B13\TestFlushedEventListener;

/*
 * This file is part of TYPO3 CMS-based extension "future_cache_tags" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\FutureCacheTags\Event\AfterScheduledCachesFlushedEvent;
use TYPO3\CMS\Core\Attribute\AsEventListener;

final class RecordFlushedEvents
{
    /**
     * @var list<AfterScheduledCachesFlushedEvent>
     */
    public static array $events = [];

    #[AsEventListener]
    public function __invoke(AfterScheduledCachesFlushedEvent $event): void
    {
        self::$events[] = $event;
    }
}
