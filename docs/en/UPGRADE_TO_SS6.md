# Upgrading to Silverstripe CMS 6

## Requirements

⚠️ **BREAKING CHANGE:** Silverstripe 4 and 5 are no longer supported.

- `silverstripe/framework` is now `^6.0` (was `^4.0 || ^5.0`).
- Added `silverstripe/siteconfig: ^6.0` and `silverstripe/asset-admin: ^6.0` as explicit requirements (the module already used both).
- Typed class constants (`private const string ...`) in `CalculatedValues` require PHP 8.3 or higher.

## Build tasks (`GoOffline`, `GoOnline`)

⚠️ **BREAKING CHANGE:** Both tasks were rewritten for the SS6 `BuildTask` API.

- `run(HTTPRequest $request)` is replaced by `execute(InputInterface $input, PolyOutput $output): int`. It writes the result to the output and returns `Command::SUCCESS`.
- The logic now lives in a new public method, `performAction(): string`. Call this method instead of `run()` from your own code.
- The `$segment` config no longer exists. It is replaced by `protected static string $commandName`:
  - `GoOffline`: `go-offline-or-under-construction`
  - `GoOnline`: `go-online-or-finish-construction`
- `$title` is now typed (`protected string`). `$description` is now `protected static string`.
- If you subclass either task, update your overrides to the same signatures.
- If you call `->run(null)` anywhere, replace it with `->performAction()`. `run()` no longer works for this purpose.

**🚨 CRITICAL REVIEW REQUIRED: `CalculatedValues::go_offline_link()` still builds `/dev/tasks/<segment>` URLs. SS6 tasks are identified by `commandName` and the `segment` config is gone, so the generated links are likely broken. Fix this manually and test the links in the CMS.**

**🚨 CRITICAL REVIEW REQUIRED: `GoOnline::performAction()` reads and rewrites `.htaccess` without the `isReady()` check that `GoOffline` uses. Check that behaviour is safe in your environment (for example, a missing `.htaccess` file).**

## Extensions

⚠️ **BREAKING CHANGE:** In `SiteConfigExtension`, `requireDefaultRecords()` is renamed to `onRequireDefaultRecords()`. Rename any overrides or calls in your own extensions.

- `SiteConfigExtension::onBeforeWrite()` now uses `$task->performAction()` to set `UnderConstructionOutcome`. It previously used `$task->run(null)`.
- `onBeforeWrite()` now checks `Controller::curr() instanceof Controller` before reading the request IP.

## Fixes

- `GoOnline` now reports "Your site is now online." It previously said "offline".

## Other follow-up

**🚨 CRITICAL REVIEW REQUIRED: The `templates/*.ss` files were only scanned, not fully reviewed, for SS6 template changes. Test the offline and under-construction pages.**

- `.agents/` is added to `.gitignore`.
