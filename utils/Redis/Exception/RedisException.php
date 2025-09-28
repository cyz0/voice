<?php

/**
 * @Author: chenyz
 * @Date:   2021-03-12 15:18:09
 * @Last Modified by:   cyz
 * @Last Modified time: 2021-03-14 16:11:24
 */

namespace Utils\Redis\Exception;
use \Exception;

class RedisException extends Exception
{
    // public function __construct($message, $code = 0, Exception $previous = null)
    // {
    //     parent::__construct($message, $code, $previous);
    // }

    public function __toString()
    {
        return __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }
}
