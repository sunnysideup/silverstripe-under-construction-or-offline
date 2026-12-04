## Fixed
- src/Tasks/GoOffline.php, GoOnline.php: `execute()` returned strings (must return int in SS6 BuildTask); logic moved into public `performAction()`, execute now writes output and returns `Command::SUCCESS`. Removed unused imports/docblocks.
- src/Tasks/GoOnline.php: success message wrongly said "offline"; now "online".
- src/Extensions/SiteConfigExtension.php: `$task->run(null)` (removed in SS6) replaced with `performAction()`.
- composer.json: added `silverstripe/siteconfig` and `silverstripe/asset-admin` ^6.0, which the code uses.

## ⚠️ Upgrade work still to do
- src/Api/CalculatedValues.php: `CalculatedValues::go_offline_link()` still builds `/dev/tasks/<segment>` URLs; SS6 tasks use `commandName` (and the `segment` config no longer exists), so these links are likely wrong.
- templates/*.ss: not reviewed for SS6 template changes beyond a quick scan; no issues seen.
