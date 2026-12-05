<?php

declare(strict_types=1);

namespace Dswl\Predump\common;

/**
 * 变量格式化打印工具。
 *
 * 在浏览器环境下输出 HTML（自动转义，避免 var_dump 内容破坏页面），
 * 在 CLI / phpdbg 环境下输出纯文本，无需手动加 <pre>。
 */
class Dump
{
    /**
     * 输出格式覆盖：null 表示根据运行环境自动判断。
     *
     * @var bool|null
     */
    private static $html;

    /**
     * 格式化打印一个或多个变量。
     *
     * @param mixed ...$vars 需要打印的变量，为空时打印 null
     */
    public static function p(...$vars): void
    {
        echo self::format(...$vars);
    }

    /**
     * 格式化打印一个或多个变量后终止脚本。
     *
     * @param mixed ...$vars 需要打印的变量，为空时打印 null
     */
    public static function pd(...$vars)
    {
        self::p(...$vars);
        exit;
    }

    /**
     * 返回格式化后的字符串，不直接输出。
     *
     * @param mixed ...$vars 需要格式化的变量，为空时格式化 null
     */
    public static function format(...$vars): string
    {
        if ($vars === []) {
            $vars = [null];
        }

        $output = '';
        foreach ($vars as $var) {
            $output .= self::dumpAsString($var);
        }

        return $output;
    }

    /**
     * 指定输出格式。
     *
     * @param bool|null $enabled true 输出 HTML，false 输出纯文本，null 恢复自动判断
     */
    public static function setHtml(?bool $enabled = null): void
    {
        self::$html = $enabled;
    }

    /**
     * 当前是否以 HTML 格式输出。
     */
    public static function isHtml(): bool
    {
        if (self::$html !== null) {
            return self::$html;
        }

        return PHP_SAPI !== 'cli' && PHP_SAPI !== 'phpdbg';
    }

    /**
     * 将单个变量转换为可输出的字符串。
     *
     * @param mixed $var
     */
    private static function dumpAsString($var): string
    {
        ob_start();
        var_dump($var);
        $dump = (string) ob_get_clean();

        if (!self::isHtml()) {
            return $dump;
        }

        return '<pre>' . htmlspecialchars($dump, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>' . PHP_EOL;
    }
}
