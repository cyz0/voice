<?php

/**
 * @Author: cyz
 * @Date:   2021-03-14 13:46:13
 * @Last Modified by:   cyz
 * @Last Modified time: 2021-03-14 13:56:17
 */

namespace Utils\Contracts;

interface Hashable
{
    public function equals(Hashable $obj): bool;
    public function hash(): string;
}
