<?php

declare(strict_types=1);

namespace B13\FutureCacheTags\Tests\Functional;

/*
 * This file is part of TYPO3 CMS-based extension "future_cache_tags" by b13.
 *
 * It is free software; you can redistribute it and/or modify it under
 * the terms of the GNU General Public License, either version 2
 * of the License, or any later version.
 */

use B13\TestFlushedEventListener\RecordFlushedEvents;
use PHPUnit\Framework\Attributes\Test;

/**
 * AfterScheduledCachesFlushedEvent
 */
final class FlushedEventTest extends AbstractFunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'b13/future-cache-tags',
        __DIR__ . '/Fixtures/Extensions/test_flushed_event_listener',
    ];

    private int $now;
    private int $uid;

    protected function setUp(): void
    {
        parent::setUp();
        $this->now = time();
        $this->uid = $this->createRecord('tt_content', 2, ['header' => 'Scheduled', 'starttime' => $this->now + 3600]);
        RecordFlushedEvents::$events = [];
    }

    #[Test]
    public function eventIsDispatchedWithTheFlushedTags(): void
    {
        $this->process($this->now + 3600);

        self::assertCount(1, RecordFlushedEvents::$events);
        $event = RecordFlushedEvents::$events[0];
        self::assertContains('tt_content_' . $this->uid, $event->getTags());
        self::assertContains('pageId_2', $event->getTags());
        self::assertCount(1, $event->getRecords());
        self::assertSame($this->uid, $event->getRecords()[0]->uid);
    }

    #[Test]
    public function noEventIsDispatchedWithoutDueRecords(): void
    {
        $this->process($this->now + 3599);

        self::assertSame([], RecordFlushedEvents::$events);
    }

    #[Test]
    public function noEventIsDispatchedOnDryRun(): void
    {
        $this->process($this->now + 3600, true);

        self::assertSame([], RecordFlushedEvents::$events);
    }
}
