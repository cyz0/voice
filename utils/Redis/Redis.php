<?php

/**
 * @Author: cyz
 * @Date:   2021-03-14 13:59:04
 * @Last Modified by:   cyz
 * @Last Modified time: 2021-03-14 16:11:52
 */

namespace Utils\Redis;

use Redis as PhpRedis;
use Utils\Redis\Config;
use Utils\Redis\Exception\CommandNotSupportedException;

class Redis
{
    // Config
    private $config;

    // PhpRedis
    private $redis;

    // __call 支持的方法
    const COMMANDS = ['del', 'dump', 'exists', 'expire', 'expireat', 'keys', 'migrate', 'move', 'object', 'persist', 'pexpire', 'pexpireat', 'pttl', 'randomkey', 'rename', 'renamenx', 'restore', 'sort', 'ttl', 'type', 'scan', 'append', 'bitcount', 'bitop', 'decr', 'decrby', 'get', 'getbit', 'getrange', 'getset', 'incr', 'incrby', 'incrbyfloat', 'mget', 'mset', 'msetnx', 'psetex', 'set', 'setbit', 'setex', 'setnx', 'setrange', 'strlen', 'hdel', 'hexists', 'hget', 'hgetall', 'hincrby', 'hincrbyfloat', 'hkeys', 'hlen', 'hmget', 'hmset', 'hset', 'hsetnx', 'hvals', 'hscan', 'blpop', 'brpop', 'brpoplpush', 'lindex', 'linsert', 'llen', 'lpop', 'lpush', 'lpushx', 'lrange', 'lrem', 'lset', 'ltrim', 'rpop', 'rpoplpush', 'rpush', 'rpushx', 'sadd', 'scard', 'sdiff', 'sdiffstore', 'sinter', 'sinterstore', 'sismember', 'smembers', 'smove', 'spop', 'srandmember', 'srem', 'sunion', 'sunionstore', 'sscan', 'zadd', 'zcard', 'zcount', 'zincrby', 'zrange', 'zrangebyscore', 'zrank', 'zrem', 'zremrangebyrank', 'zremrangebyscore', 'zrevrange', 'zrevrangebyscore', 'zrevrank', 'zscore', 'zunionstore', 'zinterstore', 'zscan', 'psubscribe', 'publish', 'pubsub', 'punsubscribe', 'subscribe', 'unsubscribe', 'discard', 'exec', 'multi', 'unwatch', 'watch', 'eval', 'evalsha', 'script', 'auth', 'echo', 'ping', 'select', 'bgrewriteaof', 'bgsave', 'client', 'config', 'dbsize', 'flushall', 'flushdb', 'info', 'lastsave', 'save', 'slaveof', 'slowlog', 'time', 'command', 'unlink', 'pipeline', 'wait', 'bitfield', 'bitpos', 'resetstat', 'zremrangebylex', 'zlexcount', 'zrangebylex', 'zrevrangebylex', 'bzpopmax', 'bzpopmin', 'zpopmax', 'zpopmin', 'hstrlen', 'geoadd', 'geohash', 'geopos', 'geodist', 'georadius', 'georadiusbymember', 'getlasterror', 'clearlasterror', 'pfadd', 'pfcount', 'pfmerge', 'rawcommand', 'getmode', 'xack', 'xadd', 'xclaim', 'xdel', 'xgroup', 'xinfo', 'xlen', 'xpending', 'xrange', 'xread', 'xreadgroup', 'xrevrange', 'xtrim', 'saddarray'];

    public function __construct(Config $config)
    {
        $this->config = $config;
        $redis = new PhpRedis();
        $redis->pconnect(
            $config->getHost(),
            $config->getPort(),
            $config->getTimeout(),
            $config->getPersistentId(),
            $config->getRetryInterval(),
            $config->getReadTimeout()
        );

        if (!empty($config->getPassword())) {
            // 密码
            $redis->auth($config->getPassword());
        }

        // 切换数据库
        $redis->select($config->getDatabase());

        $this->redis = $redis;
    }

    /**
     * @return \Utils\Redis\Config
     */
    public function getConfig(): \Utils\Redis\Config
    {
        return $this->config;
    }

    /**
     * @return PhpRedis
     */
    public function getRedis(): PhpRedis
    {
        return $this->redis;
    }

    public function __call($command, $parameters)
    {
        $l_command = strtolower($command);
        if (!in_array($l_command, self::COMMANDS)) {
            throw new CommandNotSupportedException('Command Not Supported: ' . $command);
        }

        if (empty($parameters)) {
            return $this->redis->{$l_command}();
        }
        return $this->redis->{$l_command}(...$parameters);
    }
}
