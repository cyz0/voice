<?php

/**
 * @Author: chenyz
 * @Date:   2021-03-12 17:07:39
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-12 18:34:28
 */
namespace Utils;

class PropertiesToArray
{
    // const integer IS_STATIC  = 1;
    // const integer IS_PUBLIC  = 256;
    // const integer IS_PROTECTED  = 512;
    // const integer IS_PRIVATE  = 1024;
    const P_STATIC = \ReflectionProperty::IS_STATIC;
    const P_PUBLIC = \ReflectionProperty::IS_PUBLIC;
    const P_PROTECTED = \ReflectionProperty::IS_PROTECTED;
    const P_PRIVATE = \ReflectionProperty::IS_PRIVATE;
    const P_ALL = self::P_STATIC | self::P_PUBLIC | self::P_PROTECTED | self::P_PRIVATE;

    public static function toArray(object $obj, int $filter = self::P_ALL)
    {
        $reflect = new \ReflectionObject($obj);
        $properties = $reflect->getProperties($filter);
        $map = [];
        foreach ($properties as $property) {
            $property->setAccessible(true);
            $map[$property->getName()] = self::getPropertyValue($property, $obj);
        }
        return $map;
    }

    private static function getPropertyValue(\ReflectionProperty $property, $obj)
    {
        if (false == version_compare(PHP_VERSION, '7.4.0', '>=') 
            || false == $property->hasType()){
            return $property->getValue($obj);
        }

        if (false == $property->isInitialized($obj)) {
            $value = null;
            switch (strtolower($property->getType()->getName())) {
                case "int":
                    $value = intval($value);
                    break;
                case "bool":
                    $value = boolval($value);
                    break;
                case "float":
                    $value = floatval($value);
                    break;
                case "string":
                    $value = strval($value);
                    break;
                case "array":
                    $value = [];
                    break;
                case "object":
                    $value = null;
                    break;
                    break;
                default:
                    break;
            }
        }else{
            $value = $property->getValue($obj);
        }
        return $value;
    }
}
