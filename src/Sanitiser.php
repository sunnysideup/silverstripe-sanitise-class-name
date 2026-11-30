<?php

namespace Sunnysideup\SanitiseClassName;

use SilverStripe\Core\Config\Config;

class Sanitiser
{
    /**
     * you can fill this variable like this:
     * ```php
     *     Sunnysideup\Ecommerce\Product => 'Product'
     * ```.
     *
     * @var array
     */
    private static $scramble_registry = [];

    public static function sanitise(string $className): string
    {
        return str_replace('\\', '-', $className);
    }

    public static function unsanitise(string $className): string
    {
        return str_replace('-', '\\', $className);
    }

    public static function scramble(string $className): string
    {
        $registry = self::get_registry();

        return $registry[$className] ?? $className;
    }

    public static function unscramble(string $className): string
    {
        $registry = self::get_registry();
        $registry = array_flip($registry);
        if (!empty($registry[$className])) {
            return $registry[$className];
        }

        return $className;
    }

    protected static function get_registry(): array
    {
        return (array) Config::inst()->get(self::class, 'scramble_registry');
    }
}
