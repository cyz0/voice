<?php

/**
 * @Author: chenyz
 * @Date:   2021-02-07 19:50:23
 * @Last Modified by:   chenyz
 * @Last Modified time: 2021-03-19 10:52:08
 */
namespace Utils\Bencode;

use Utils\Bencode\BencodeException;

class Bencode
{
    public static function encode($data)
    {
        if (is_int($data)) {
            return self::encodeInt($data);
        }
        switch (true) {
            case is_int($data):
                return self::encodeInt($data);
                break;
            case is_string($data):
                return self::encodeString($data);
                break;
            case is_array($data):
                return self::encodeArray($data);
                break;
            default:
                // code...
                break;
        }
        return '';
    }

    private static function encodeInt(int $num)
    {
        // integer: 格式为 i<整数>e。如 i1999e 表示数字1999
        return 'i' . $num . 'e';
    }

    private static function encodeString(string $str)
    {
        // string: 格式为 <字符串长度>:<字符串>。如 hell: 4:hell
        return strlen($str) . ':' . $str;
    }

    private static function encodeArray(array $arr)
    {
        if (self::isList($arr)) {
            return self::encodeList($arr);
        }
        return self::encodeMap($arr);
    }

    private static function encodeList(array $list)
    {
        // list: 格式为 l[数据1][数据2][数据3][…]e。如 l5:hello5:worldi101ee 表示列表[hello, world, 101]
        $str = 'l';
        foreach ($list as $value) {
            $tmp = self::encode($value);
            $str .= $tmp;
        }
        return $str . 'e';
    }

    private static function encodeMap(array $map)
    {
        // dictionary: 格式为 d[key1][value1][key2][value2][…]e，其中 key 必须是 string 而且按照字母顺序排序。如 d2:aai100e2:bb2:bb2:cci200ee 表示字典 {aa:100, bb:bb, cc:200}
        $str = 'd';
        foreach ($map as $key => $value) {
            $tmp = self::encode($key);
            $str .= $tmp;
            $tmp = self::encode($value);
            $str .= $tmp;
        }
        return $str . 'e';
    }

    private static function isList(array $arr)
    {
        return array_keys($arr) === range(0, count($arr) - 1);
    }

    public static function decode($str)
    {
        $pos = 0;
        $res = null;
        switch (true) {
            case 'l' == $str[$pos]:
                $res = self::decodeList($str, $pos);
                break;
            case 'd' == $str[$pos]:
                $res = self::decodeMap($str, $pos);
                break;
            case 'i' == $str[$pos]:
                $res = self::decodeInt($str, $pos);
                break;
            case is_numeric($str[$pos]):
                $res = self::decodeString($str, $pos);
                break;
            default:
                throw new BencodeException('Illegal encode string!');
                break;
        }
        return $res;
    }

    private static function decodeInt(string $str, int &$pos)
    {
        // integer: 格式为 i<整数>e。如 i1999e 表示数字1999
        if ('i' != $str[$pos]) {
            throw new BencodeException('Illegal integer encode string!');
        }
        $num = '';
        $index = $pos + 1;
        $len = strlen($str) - 1;
        while ($index < $len) {
            if ('e' != $str[$index]) {
                $num .= $str[$index];
            } else {
                break;
            }
            $index++;
        }
        $tmp = intval($num);
        if ('e' != $str[$index] || !is_numeric($num) || $tmp != $num) {
            throw new BencodeException('Illegal integer encode string!');
        }
        $pos = $index + 1;
        return intval($tmp);
    }

    private static function decodeString(string $str, int &$pos)
    {
        // string: 格式为 <字符串长度>:<字符串>。如 hell: 4:hell
        $separator_pos = strpos($str, ':', $pos);
        if (false == $separator_pos || $separator_pos <= $pos) {
            throw new BencodeException('not string encode string!');
        }
        $len = substr($str, $pos, $separator_pos - $pos);
        if (!is_numeric($len) || intval($len) != $len) {
            throw new BencodeException('Illegal string encode string!');
        }
        $res = substr($str, $separator_pos + 1, $len);
        if (strlen($res) != $len) {
            throw new BencodeException('Illegal string encode string!');
        }
        $pos = $separator_pos + 1 + $len;
        return $res;
    }

    private static function decodeList(string $str, int &$pos)
    {
        // list: 格式为 l[数据1][数据2][数据3][…]e。如 l5:hello5:worldi101ee 表示列表[hello, world, 101]
        if ('l' != $str[$pos]) {
            throw new BencodeException('not list encode string!');
        }
        $pos++;
        $list = [];
        $len = strlen($str);
        while ($pos < $len) {
            switch (true) {
                case 'e' == $str[$pos]:
                    // 结尾
                    $pos++;
                    return $list;
                    break;
                default:
                    $list[] = self::decodeNextElement($str, $pos);
                    break;
            }
        }
        return $list;
    }

    private static function decodeMap(string $str, int &$pos)
    {
        // dictionary: 格式为 d[key1][value1][key2][value2][…]e，其中 key 必须是 string 而且按照字母顺序排序。如 d2:aai100e2:bb2:bb2:cci200ee 表示字典 {aa:100, bb:bb, cc:200}
        if ('d' != $str[$pos]) {
            throw new BencodeException('not map encode string!');
        }
        $pos++;
        $map = [];
        $len = strlen($str);
        while ($pos < $len) {
            switch (true) {
                case 'e' == $str[$pos]:
                    // 结尾
                    $pos++;
                    return $map;
                    break;
                default:
                    $map[self::decodeNextElement($str, $pos)] = self::decodeNextElement($str, $pos);
                    break;
            }
        }
        return $map;
    }

    private static function decodeNextElement(string $str, int &$pos)
    {
        switch (true) {
            case 'l' == $str[$pos]:
                return self::decodeList($str, $pos);
                break;
            case 'd' == $str[$pos]:
                return self::decodeMap($str, $pos);
                break;
            case 'i' == $str[$pos]:
                return self::decodeInt($str, $pos);
                break;
            case is_numeric($str[$pos]):
                return self::decodeString($str, $pos);
                break;
            default:
                throw new BencodeException('Illegal encode string!');
                break;
        }
    }
}
