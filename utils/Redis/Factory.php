<?php

/**
 * @Author: cyz
 * @Date:   2021-03-14 12:53:28
 * @Last Modified by:   cyz
 * @Last Modified time: 2021-03-14 16:10:10
 */

namespace Utils\Redis;

use Utils\Redis\Config;
use Utils\Redis\Redis;

class Factory
{
    public static $connections = [];

    public static function getRedis(Config $config)
    {
        $index = $config->hash();
        if (!empty(self::$connections[$index])) {
            $list = self::$connections[$index];
            foreach ($list as $redis) {
                if ($config->equals($redis->getConfig())) {
                    return $redis;
                }
            }
        }
        $redis = new Redis($config);
        self::$connections[$index][] = $redis;
        return $redis;
    }
}
