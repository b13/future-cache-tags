![CI](https://github.com/b13/future-cache-tags/actions/workflows/ci.yml/badge.svg)

# EXT:future_cache_tags - Flush page caches when scheduled records go live

> 📖 **Full documentation:** [b13.com/typo3-extensions/future-cache-tags/documentation](https://b13.com/typo3-extensions/future-cache-tags/documentation?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags)

A news record with a starttime of today 16:00 is shown on a news list whose page cache lives
for a day. At 16:00 nothing happens: the record only shows up when someone flushes the cache.
TYPO3 watches the start and end times of the content elements on a page, but a query never tells
which other records it did *not* return because their starttime is still in the future
([Forge #107564](https://forge.typo3.org/issues/107564)).

This extension remembers every record with a future `starttime` or `endtime`, together with
the cache tags TYPO3 would flush if an editor saved the record at that moment, and flushes
them when the time has come. It works for pages, content elements, news, events and every
other TCA table with `starttime` / `endtime`, and it follows workspace publishing.

## Compatibility

TYPO3 v13.4, v14.3, and v15 with PHP 8.2+ (PHP 8.5+ for TYPO3 v15).

## Installation

```bash
composer require b13/future-cache-tags
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:future:rebuild
```

Then run the worker every minute, with cron or as a Scheduler task:

```cron
* * * * * /path/to/vendor/bin/typo3 cache:future:worker
```

For list pages, enable automatic cache tagging, see
[Installation](Documentation/Installation.md).

## Documentation

The [documentation on b13.com](https://b13.com/typo3-extensions/future-cache-tags/documentation?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags)
covers automatic cache tagging, Symfony Messenger, all commands, which cache tags are flushed, and
the event for your own code. The same chapters are in the [Documentation](Documentation/Index.md) folder.

## Development

All test suites run in containers (docker or podman) via `Build/Scripts/runTests.sh`:

```bash
# Install TYPO3 v13, v14 (default) or v15
Build/Scripts/runTests.sh -t 13 -s composerInstall

Build/Scripts/runTests.sh -s unit
Build/Scripts/runTests.sh -s functional            # mariadb
Build/Scripts/runTests.sh -s functional -d sqlite
Build/Scripts/runTests.sh -t 13 -s phpstan
Build/Scripts/runTests.sh -s cgl
```

The functional tests cover the scheduling behavior from
[How It Works](Documentation/HowItWorks.md): `Tests/Functional/DataHandlerTest.php`
(starttime, endtime, hidden, delete, move, copy, translations), `WorkerTest.php`, `RebuildTest.php`,
`WorkspaceTest.php` and `MessengerTest.php`. CI runs them on TYPO3 v13.4, v14.3 and v15 with
mariadb, postgres and sqlite, and once without EXT:workspaces.

## License

The extension is licensed under GPL v2+, same as the TYPO3 Core. For details see the LICENSE file in this repository.

## Open Issues

If you find an issue, feel free to create an issue on GitHub or a pull request.

## Credits

Future Cache Tags was created by Benni Mack and is maintained by
[b13 GmbH](https://b13.com/?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags), Stuttgart, Germany.

It solves [Forge #107564](https://forge.typo3.org/issues/107564). The idea of flushing
caches in the future was inspired by [inspiredminds/contao-future-cache-invalidation](https://github.com/inspiredminds/contao-future-cache-invalidation),
which solves the same problem for Contao with delayed Messenger messages.

[Read the Future Cache Tags documentation on b13.com](https://b13.com/typo3-extensions/future-cache-tags/documentation?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags) or
[find more TYPO3 extensions we have developed](https://b13.com/typo3-extensions?utm_source=readme&utm_medium=referral&utm_campaign=future-cache-tags)
that help us deliver value in client projects. As part of our work, we focus on
testing and best practices to ensure long-term performance, reliability, and
results in all our code.
