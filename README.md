# Silverstripe Sanitise Class Name module
[![Build Status](https://travis-ci.org/sunnysideup/silverstripe-sanitise-class-name.svg?branch=master)](https://travis-ci.org/sunnysideup/silverstripe-sanitise-class-name)
[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-sanitise-class-name/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/sunnysideup/silverstripe-sanitise-class-name/?branch=master)
[![codecov.io](https://codecov.io/github/sunnysideup/silverstripe-sanitise-class-name/coverage.svg?branch=master)](https://codecov.io/github/sunnysideup/silverstripe-sanitise-class-name?branch=master)

[![Latest Stable Version](https://poser.pugx.org/sunnysideup/sanitise-class-name/version)](https://packagist.org/packages/sunnysideup/sanitise-class-name)
[![License](https://poser.pugx.org/sunnysideup/sanitise-class-name/license)](https://packagist.org/packages/sunnysideup/sanitise-class-name)
[![Monthly Downloads](https://poser.pugx.org/sunnysideup/sanitise-class-name/d/monthly)](https://packagist.org/packages/sunnysideup/sanitise-class-name)


## TL;DR

### usage

To turn backslashes into hyphens:
```php

Sunnysideup\SanitiseClassName\Sanitiser::sanitise(MyClass::class);
```

To turn hyphens into backslashes:
```php
Sunnysideup\SanitiseClassName\Sanitiser::unsanitise(MyClass::class);
```

#### shortened class names
Sometimes, you do not want a class name to be visible in its full glory
- e.g. in URLS when it mentions your competitors' name.
For this, you can use the scrambled version:

```yml
Sunnysideup\SanitiseClassName\Sanitiser:
  scramble_registry:
    Nincompoop\Ecommerce\Product: awesomeproduct
```

Use shortened class names:
```php
Sunnysideup\SanitiseClassName\Sanitiser::scramble(Product::class);
```

Reverse shortened class names:
```php
Sunnysideup\SanitiseClassName\Sanitiser::unscramble(Product::class);
```


## Requirements



See [composer.json](composer.json) for details


### Suggested Modules



See [composer.json](composer.json) for details


## Installation


```
composer require sunnysideup/sanitise-class-name
```

### Configuration



In the `_config` folder you will find the `sanitise-class-name.yml.example`
file that shows options for the configuration of this module.

We recommend that you:

  1. copy these `sanitise-class-name.yml.example` files into your
`mysite/_config` folder (where available - otherwise search for `private static $` in the module to see what can be configured)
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
