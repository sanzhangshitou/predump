<?php

use Dswl\Predump\common\Dump;

if (!function_exists('p')) {
    /**
     * 格式化打印一个或多个变量。
     *
     * @param mixed ...$vars
     */
    function p(...$vars): void
    {
        Dump::p(...$vars);
    }
}

if (!function_exists('pd')) {
    /**
     * 格式化打印一个或多个变量后终止脚本。
     *
     * @param mixed ...$vars
     * @return never
     */
    function pd(...$vars)
    {
        Dump::pd(...$vars);
    }
}
