<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-08 15:21:34
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-02-08 15:41:29
 */

// var_dump(MSG_OOB);
$socket = socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
$msg = 'chenyingzhang';
if (!socket_bind($socket, "0.0.0.0", 9000)) {
    $code = socket_last_error($dsfa);
    $msg = socket_strerror($code);
    throw new \Exception($msg, $code);
}
$res = socket_sendto($socket, $msg, strlen($msg), 0, '192.168.56.101', 9001);
if (FALSE === $res) {
    $code = socket_last_error($dsfa);
    $msg = socket_strerror($code);
    throw new \Exception($msg, $code);
}
var_dump($res);