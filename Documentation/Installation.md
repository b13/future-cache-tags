# Installation

## Requirements

TYPO3 v13.4, v14.3, or v15 with PHP 8.2+ (PHP 8.5+ for TYPO3 v15).
EXT:workspaces is optional.

## Install the Extension

```bash
composer require b13/future-cache-tags
```

Or install it in the Extension Manager from the
[TYPO3 Extension Repository](https://extensions.typo3.org/extension/future_cache_tags/)
with the extension key `future_cache_tags`.

Then set up the database table and fill the schedule:

```bash
vendor/bin/typo3 extension:setup
vendor/bin/typo3 cache:future:rebuild
```

`cache:future:rebuild` adds the records that exist already. Run it once after
installing, and after imports that bypass DataHandler.

Finally, set up the worker that flushes the caches: [Running the Worker](Worker.md).

## Enable Automatic Cache Tagging

We recommend enabling automatic cache tagging, so that list pages carry the tags
of the records they list, even of records that are not visible yet:

```php
$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['frontend.cache.autoTagging'] = true;
```

Without it, only the record's own page, `<table>_<uid>` tags set by plugins, and
`TCEMAIN.clearCacheCmd` are flushed. Setting
`TCEMAIN.clearCacheCmd = <list page id>` on the storage folder is the classic way
to get the same result.
