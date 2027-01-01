# Future Cache Tags for TYPO3

Future Cache Tags flushes the right caches the moment a scheduled record goes
live or expires. It remembers every record with a start or end time in the
future, together with the cache tags TYPO3 would flush if an editor saved it.

## Compatibility

TYPO3 v13.4, v14.3, and v15 with PHP 8.2+ (PHP 8.5+ for TYPO3 v15).

## Contents

| Chapter | What It Covers |
|---|---|
| [Introduction](Introduction.md) | Why scheduled records show up late, and what TYPO3 handles on its own |
| [Installation](Installation.md) | Composer, the first rebuild, and automatic cache tagging |
| [Running the Worker](Worker.md) | Cron, Scheduler, or Symfony Messenger, and all commands |
| [How It Works](HowItWorks.md) | Which cache tags are flushed, and when a record is scheduled |
| [CDNs and Your Own Code](Event.md) | Purging a CDN, and the event after every flush |

## Where to Start

**Setting it up for the first time?** Read [Installation](Installation.md),
then choose how to run the worker in [Running the Worker](Worker.md).

**A list page still shows up late?** Check automatic cache tagging in
[Installation](Installation.md), and use the `--dry-run` option from
[Running the Worker](Worker.md) to see what would be flushed.
