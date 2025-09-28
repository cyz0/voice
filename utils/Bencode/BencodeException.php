<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-07 20:26:13
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-12 17:06:28
 */
namespace Utils\Bencode;
use \Exception;

class BencodeException extends Exception
{
    public function __construct($message, $code = 0, Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public function __toString()
    {
        return __CLASS__ . ": [{$this->code}]: {$this->message}\n";
    }
}
