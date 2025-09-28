<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-08 14:50:13
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-12 17:05:33
 */

namespace Utils\Socket;

class Udp
{
    private $socket = null;
    private $address = null;
    public function __construct(Address $address)
    {
        $this->address = $address;
        $socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (false === $socket) {
            throw new \Exception('创建socket失败');
        }
        $this->socket = $socket;
        if (!socket_bind(
            $this->socket,
            $this->address->getIp(),
            $this->address->getPort())) {
            $code = socket_last_error($this->getSocket());
            $msg = socket_strerror($code);
            throw new \Exception($msg, $code);
        }
    }

    public function send(Address $remote_address, string $msg, $flags = 0)
    {
        $res = socket_sendto(
            $this->socket,
            $msg,
            strlen($msg),
            $flags,
            $remote_address->getIp(),
            $remote_address->getPort()
        );
        if (false === $res) {
            $code = socket_last_error($this->socket);
            $msg = socket_strerror($code);
            throw new \Exception($msg, $code);
        }
        return $res;
    }

    public function recv(Address &$remote_address, $len, $flags = 0)
    {
        $buf='';
        $remote_ip='';
        $remote_port=0;
        $res = socket_recvfrom($this->socket, $buf, $len, $flags, $remote_ip, $remote_port);
        if (false === $res) {
            $code = socket_last_error($this->socket);
            $msg = socket_strerror($code);
            throw new \Exception($msg, $code);
        }
        $remote_address->setIp($remote_ip);
        $remote_address->setPort($remote_port);
        return $buf;
    }

    public function getSocket()
    {
        return $this->socket;
    }

    public function getAddress()
    {
        return $this->address;
    }
}
