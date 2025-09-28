<?php

/**
 * @Author: chenyz
 * @Date:   2021-03-12 16:55:38
 * @Last Modified by:   cyz
 * @Last Modified time: 2021-03-19 23:04:33
 */

namespace Utils\Redis;

use Utils\Contracts\Hashable;
use Utils\PropertiesToArray;
use Utils\Redis\Config;

class SwooleCoroutineConfig extends Config
{
    // 当前协程id
    private int $cid = -1;

    private function __construct()
    {
        $this->cid = \Swoole\Coroutine::getCid();
    }
    public static function getInstant()
    {
        return new self();
    }
}
