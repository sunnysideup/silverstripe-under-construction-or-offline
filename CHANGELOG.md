# Changelog

## [Unreleased] — from 7e20910 to 154b1c6 (2026-12-05)

### Changed
- Updated the module's code to work with Silverstripe 5. The offline/under-construction settings and the calculated values that drive the holding page now use Silverstripe 5's core classes (`Extension`, `ModelData`, and the relocated `ArrayList`/`ArrayData`) instead of the older Silverstripe 4 ones.
- Minor internal modernisation of the Go Offline / Go Online tasks (clearer string checks and tidier type references). Behaviour is intended to be unchanged.

### ⚠️ Review carefully
- This is a framework-level upgrade: the module now relies on Silverstripe 5 classes and will not work on Silverstripe 4. Make sure the site's Silverstripe version matches before deploying.
- The Go Offline / Go Online tasks edit the site's `.htaccess` file, and saving the site settings triggers them. Test toggling offline/online and the allowed IP list on staging first.
- Note that the extension now extends `Extension` rather than `DataExtension`. Check that the SiteConfig database fields for this module (e.g. the on/off setting and excluded IPs) are still created, by running a `dev/build` on staging.


To save time and speed up development, we do not maintain a change log.

Please see commit log on github for changes or contact Sunny Side Up for more information.
