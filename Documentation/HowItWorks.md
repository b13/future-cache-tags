# How It Works

```plaintext
 DataHandler save / move / copy / delete        cache:future:rebuild
 workspace publish (AfterRecordPublishedEvent)  (all TCA tables with starttime / endtime)
                    │                                        │
                    └──────────────┬─────────────────────────┘
                                   ▼
          record live, enabled, starttime or endtime in the future?
                     │ yes                         │ no
                     ▼                             ▼
   resolve the cache tags DataHandler flushes   remove from schedule
   for the record (dry run), store them with
   the next due date in tx_futurecachetags_schedule
                                   │
           ┌───────────────────────┴───────────────────────┐
           ▼                                               ▼
  cache:future:worker (cron / Scheduler,      delayed Messenger message (optional),
  every minute)                               delivered at the due date
           └───────────────────────┬───────────────────────┘
                                   ▼
    all due records → tags merged → flushed once → every record synced again
    (a record with starttime and endtime is rescheduled for its endtime)
```

## What Gets Flushed

The same as when an editor saves the record, resolved without flushing anything:

| Tag                             | Covers                                                                          |
|---------------------------------|---------------------------------------------------------------------------------|
| `pageId_<pid>`                  | the page the record is on (for pages: the page, its siblings and its parent)    |
| `<table>_<uid>`                 | pages showing the record itself (detail views, automatic cache tagging)         |
| `<table>`                       | pages tagged with the whole table                                               |
| `<table>_pid_<pid>`             | lists of the storage folder (Extbase repositories with automatic cache tagging) |
| `TCEMAIN.clearCacheCmd`         | page ids, `cacheTag:<tag>`, `pages`, `all` of the record's page                 |
| `TCEMAIN.clearCache_*`          | `clearCache_pageGrandParent`, `clearCache_pageSiblingChildren`, `clearCache_disable` |

On TYPO3 v13 and v14 the tags come from `DataHandler::prepareCacheFlush()`, including the
`clearCachePostProc` hooks of other extensions. On v15 they come from `CacheFlusher::resolve()`,
including listeners of `BeforeRecordRelatedCachesAreFlushedEvent`. DataHandler in v13 and v14
does not flush `<table>_pid_<pid>` itself; this extension adds it, so list pages tagged by
Extbase are flushed on every version.

## When a Record Is Scheduled

| Record                                              | Schedule                                                     |
|-----------------------------------------------------|--------------------------------------------------------------|
| `starttime` in the future                           | due at `starttime`                                           |
| `endtime` in the future                             | due at `endtime`                                             |
| both in the future                                  | due at `starttime`, then rescheduled for `endtime`           |
| `starttime` / `endtime` changed                     | rescheduled; removed if both are in the past or empty        |
| hidden                                              | removed: it does not become visible at its starttime         |
| shown again                                         | scheduled again                                              |
| deleted / restored                                  | removed / scheduled again                                    |
| moved                                               | rescheduled with the tags of the new page                    |
| copied, localized                                   | the new record is scheduled (unless hidden at copy)          |
| translation                                         | scheduled on its own; synced when its default language record is saved (`l10n_mode=exclude` copies the starttime) |
| changed in a workspace                              | the live schedule stays as is: workspace versions are not published by time |
| published from a workspace                          | the live record is rescheduled or removed                    |
| written without DataHandler (import, SQL)           | found by `cache:future:rebuild`; a stale entry is flushed once and corrected by the worker |
