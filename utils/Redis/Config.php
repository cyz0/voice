<?php

/**
 * @Author: chenyz
 * @Date:   2021-03-12 16:55:38
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-15 16:40:30
 */

namespace Utils\Redis;

use Utils\Contracts\Hashable;
use Utils\PropertiesToArray;

class Config implements Hashable
{
    // public string $host = '127.0.0.1';
    // public int  $port = 6379;
    // public float $timeout = 0.0;
    // public string $persistentId = "";
    // public int $retryInterval = 0;
    // public float $readTimeout = 0.0;
    // public string $password = '';
    // public int $database = '';
    public string $host = '127.0.0.1';
    public int $port = 6379;
    public float $timeout = 0.0;
    public $persistentId = null;
    public int $retryInterval = 0;
    public float $readTimeout = 0.0;
    // 密码
    public string $password = '';
    // 数据库索引
    public int $database = 0;

    public static function getInstant()
    {
        return new self();
    }

    public function hash(): string
    {
        $config = $this->toArray();
        ksort($config);
        return md5(implode($config));
    }

    public function toArray()
    {
        return PropertiesToArray::toArray($this);
    }

    public function equals(Hashable $target): bool
    {
        if (!$target instanceof Config) {
            return false;
        }
        $config = $this->toArray();
        $t_config = $target->toArray();
        foreach ($config as $key => $value) {
            if (!array_key_exists($key, $t_config) || $value != $t_config[$key]) {
                return false;
            }
        }
        return true;
    }

    /**
     * @return string
     */
    public function getHost()
    {
        return $this->host;
    }

    /**
     * @param string $host
     */
    public function setHost(string $host)
    {
        $this->host = $host;
        return $this;
    }

    /**
     * @return int
     */
    public function getPort()
    {
        return $this->port;
    }

    /**
     * @param int $port
     */
    public function setPort(int $port)
    {
        $this->port = $port;
        return $this;
    }

    /**
     * @return float
     */
    public function getTimeout()
    {
        return $this->timeout;
    }

    /**
     * @param float $timeout
     */
    public function setTimeout(float $timeout)
    {
        $this->timeout = $timeout;
        return $this;
    }

    /**
     * @return null
     */
    public function getPersistentId()
    {
        return $this->persistentId;
    }

    /**
     * @param null $persistentId
     */
    public function setPersistentId($persistentId)
    {
        $this->persistentId = $persistentId;
        return $this;
    }

    /**
     * @return int
     */
    public function getRetryInterval()
    {
        return $this->retryInterval;
    }

    /**
     * @param int $retryInterval
     */
    public function setRetryInterval(int $retryInterval)
    {
        $this->retryInterval = $retryInterval;
        return $this;
    }

    /**
     * @return float
     */
    public function getReadTimeout()
    {
        return $this->readTimeout;
    }

    /**
     * @param float $readTimeout
     */
    public function setReadTimeout(float $readTimeout)
    {
        $this->readTimeout = $readTimeout;
        return $this;
    }

    /**
     * @return string
     */
    public function getPassword()
    {
        return $this->password;
    }

    /**
     * @param string $password
     */
    public function setPassword(string $password)
    {
        $this->password = $password;
        return $this;
    }

    /**
     * @return int
     */
    public function getDatabase()
    {
        return $this->database;
    }

    /**
     * @param int $database
     */
    public function setDatabase(int $database)
    {
        $this->database = $database;
        return $this;
    }


}
