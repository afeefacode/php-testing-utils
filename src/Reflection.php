<?php

namespace Afeefa\Component\TestingUtils;

class Reflection
{
    public static function getProtectedProperty($object, string $name)
    {
        $properties = static::getProperties($object);
        return $properties[$name] ?? null;
    }

    public static function invokeProtectedMethod($object, string $methodName, ...$arguments)
    {
        $rm = new \ReflectionMethod($object, $methodName);
        // ab PHP 8.1 wirkungslos, ab 8.5 deprecated
        if (PHP_VERSION_ID < 80100) {
            $rm->setAccessible(true);
        }
        return $rm->invoke($object, ...$arguments);
    }

    private static function getProperties($object)
    {
        $properties = [];
        try {
            $rc = new \ReflectionClass($object);
            do {
                $rp = [];
                /** \ReflectionProperty $p */
                foreach ($rc->getProperties() as $p) {
                    if (PHP_VERSION_ID < 80100) {
                        $p->setAccessible(true);
                    }
                    $rp[$p->getName()] = $p->getValue($object);
                }
                $properties = array_merge($rp, $properties);
            } while ($rc = $rc->getParentClass());
        } catch (\ReflectionException $e) {
        }
        return $properties;
    }
}
