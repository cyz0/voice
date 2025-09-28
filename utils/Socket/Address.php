<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-08 15:43:52
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-12 17:05:35
 */
namespace Utils\Socket;

class Address
{
    private $ip = '0.0.0.0';
    private $port = 0;
    public function __construct(int $port = 0, string $ip = '0.0.0.0')
    {
        $this->ip = $ip;
        $this->port = $port;
    }

    public function getIp()
    {
        return $this->ip;
    }

    public function setIp($ip)
    {
        $this->ip = $ip;
        return $this;
    }

    public function getPort()
    {
        return $this->port;
    }

    public function setPort($port)
    {
        $this->port = $port;
        return $this;
    }
}
