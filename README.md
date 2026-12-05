# Silverstripe Under Construction module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-under-construction-or-offline.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-under-construction-or-offline)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-under-construction-or-offline/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-under-construction-or-offline/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-under-construction-or-offline/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-under-construction-or-offline?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/under-construction-or-offline/version)](https://packagist.org/packages/sunnysideup/under-construction-or-offline)
[![License](https://poser.pugx.org/sunnysideup/under-construction-or-offline/license)](https://packagist.org/packages/sunnysideup/under-construction-or-offline)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/under-construction-or-offline/d/monthly)](https://packagist.org/packages/sunnysideup/under-construction-or-offline)


## TL;DR

This module only works in apache!

To try it out, install and go to the siteconfig, open the `offline tab`, choose your settings and save.

You can put your site in offline and in online mode from here.

It ...

1. creates offline file.

2. adds the following to your `.htacces` file in public folder:

```.htaccess
Options +FollowSymlinks

RewriteEngine on

RewriteCond %{REMOTE_ADDR} !^123.45.67.89 
RewriteCond %{REQUEST_URI} !^\/offline/

RewriteRule .* /offline/offline.php [R=302,L]
```
Where 123.45.67.89 is your ip address ..

## Documentation



 * [API Docs](http://docs.ssmods.com/sunnysideup/under-construction-or-offline/classes.xhtml)


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/under-construction-or-offline
```

### Configuration



In the `_config` folder you will find the `under-construction-or-offline.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `under-construction-or-offline.yml.example` files into your
`app/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
  2. remove the .example extension,
  3. delete the lines you do not care about, and
  4. adjust the configurations that you would like to use.


## Contributing



We welcome any contributions. See [CONTRIBUTING.md](CONTRIBUTING.md) for more details.

## Paid assistance



You can pay us to create an improved / adapted version of this module for your own projects.  Please contact us if you like to find out more: [www.sunnysideup.co.nz](http://www.sunnysideup.co.nz).  For exmaple, we can write tests for this module.  

## Author



Sunny Side Up Ltd.


## Care to see more modules?

To find other modules, please visit [ssmods.com](http://ssmods.com/).
