# Introduction

A news record with a start time of today, 16:00, belongs on a news list whose
page cache lives for a day. At 16:00 nothing happens: the record only shows up
when someone flushes the cache.

## What TYPO3 Handles on Its Own

When TYPO3 caches a page, it looks at the start and end times of the content
elements on that page and shortens the cache lifetime accordingly. Scheduled
content elements therefore appear on time on their own page.

For all other tables, TYPO3 has to be told where to look. With the TypoScript
option `config.cache` you list tables and storage folders, and TYPO3 takes their
start and end times into account:

```plaintext
config.cache.all = tx_news_domain_model_news:14
```

This has to be maintained for every table and every storage folder.

## Why It Can't Find Out by Itself

A database query returns the records that are visible now. It never tells which
records it did *not* return because their start time is still in the future. So
TYPO3 doesn't know that a page is waiting for a record
([Forge #107564](https://forge.typo3.org/issues/107564)).

## What This Extension Does

Future Cache Tags starts from the record, not from the page. It remembers every
record with a start or end time in the future, together with the cache tags
TYPO3 would flush if an editor saved the record at that moment, and flushes them
when the time has come.

It works for pages, content elements, news, events, and every other TCA table
with start and end times, and it follows workspace publishing.

The idea of flushing caches in the future was inspired by
[inspiredminds/contao-future-cache-invalidation](https://github.com/inspiredminds/contao-future-cache-invalidation),
which solves the same problem for Contao with delayed Messenger messages.
