<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-08 14:50:13
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-17 17:16:34
 */

namespace Utils\Socket;

// 不能在协程以外使用
class SwooleCoroutineUdp
{
    private static $sockets = [];
    private $address = null;
    private $ip_long = 0;
    public function __construct(Address $address)
    {
        $this->address = $address;
        $this->ip_long = ip2long($this->address->getIp());
    }

    public function send(Address $remote_address, string $msg, $flags = 0)
    {
        $res = $this->getSocket()->sendto(
            $remote_address->getIp(),
            $remote_address->getPort(),
            $msg
        );
        if (false === $res) {
           throw new \Exception(socket_strerror($this->getSocket()->errCode), $this->getSocket()->errCode);
        }
        return $res;
    }

    public function recv(Address &$remote_address, $len = 1024, $flags = 0)
    {
        $peer = null;
        $data = $this->getSocket()->recvfrom($peer, -1);
        if (false === $data) {
           throw new \Exception(socket_strerror($this->getSocket()->errCode), $this->getSocket()->errCode);
        }
        $remote_address->setIp($peer['address']);
        $remote_address->setPort($peer['port']);
        return $data;
    }

    public function getSocket()
    {
        $key = $this->ip_long . '_' . $this->address->getPort();
        if (empty(self::$sockets[$key])) {
            // 创建socket
            $socket = new \Swoole\Coroutine\Socket(AF_INET, SOCK_DGRAM, 0);
            if (!$socket->bind($this->address->getIp(), $this->address->getPort())) {
                throw new \Exception(socket_strerror($socket->errCode), $socket->errCode);
            }
            self::$sockets[$key] = $socket;
        }
        return self::$sockets[$key];
    }

    public function getAddress()
    {
        return $this->address;
    }
}
