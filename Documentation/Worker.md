# Running the Worker

The worker flushes the caches of all records that are due. Start it with cron or
the Scheduler, with Symfony Messenger, or with both.

## Cron or Scheduler (Default)

```bash
* * * * * /path/to/vendor/bin/typo3 cache:future:worker
```

Or add an "Execute console commands" task for `cache:future:worker` in the
Scheduler with a frequency of one minute.

Caches are flushed at most a minute late. Overlapping runs are prevented by a
lock.

## Symfony Messenger

Enable `useMessenger` in the extension configuration (Admin Tools > Settings >
Extension Configuration > future_cache_tags). Every new due date then dispatches
a `ProcessDueRecordsMessage` with a `DelayStamp`, routed to the transport set in
`messengerTransport` (`doctrine` by default), so it is delivered on time:

```bash
vendor/bin/typo3 messenger:consume doctrine
```

The transport must support delayed messages (doctrine, amqp, redis). The message
only says "process what is due now", so duplicate or late messages do no harm,
and the cron worker can run alongside as a safety net.

## Commands

| Command                                   | Description                                                                 |
|-------------------------------------------|-----------------------------------------------------------------------------|
| `cache:future:worker`                     | Flushes the caches of all due records. `--dry-run` lists records and tags; `-v` lists them while flushing. |
| `cache:future:rebuild`                    | Rebuilds the schedule from all tables. `--table=tx_news_domain_model_news` (repeatable) rebuilds single tables. |
