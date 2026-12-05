<?php

declare(strict_types=1);

namespace Dswl\Predump\common;

/**
 * 变量格式化打印工具。
 *
 * 在浏览器环境下输出 HTML（自动转义，避免 var_dump 内容破坏页面），
 * 在 CLI / phpdbg / 非 HTML 响应环境下输出纯文本，无需手动加 <pre>。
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
     * 单次输出的最大字节数，0 表示不限制。
     *
     * @var int
     */
    private static $maxOutputLength = 0;

    /**
     * pd() 终止脚本时使用的退出码。
     *
     * @var int
     */
    private static $exitCode = 0;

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
     * @return never
     */
    public static function pd(...$vars)
    {
        self::p(...$vars);
        exit(self::$exitCode);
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
     * 限制单个变量的输出长度，超出部分会被截断并附带提示。
     *
     * @param int $bytes 最大字节数，传入 0 或负数表示不限制
     */
    public static function setMaxOutputLength(int $bytes = 0): void
    {
        self::$maxOutputLength = $bytes > 0 ? $bytes : 0;
    }

    /**
     * 设置 pd() 终止脚本时使用的退出码。
     *
     * @param int $code 退出码，默认 0
     */
    public static function setExitCode(int $code = 0): void
    {
        self::$exitCode = $code;
    }

    /**
     * 当前是否以 HTML 格式输出。
     */
    public static function isHtml(): bool
    {
        if (self::$html !== null) {
            return self::$html;
        }

        if (PHP_SAPI === 'cli' || PHP_SAPI === 'phpdbg') {
            return false;
        }

        return self::isHtmlResponse();
    }

    /**
     * 根据响应头与 Accept 判断当前请求是否期望 HTML。
     */
    private static function isHtmlResponse(): bool
    {
        foreach (headers_list() as $header) {
            if (stripos($header, 'content-type:') !== 0) {
                continue;
            }

            return stripos($header, 'text/html') !== false
                || stripos($header, 'application/xhtml+xml') !== false;
        }

        $accept = '';
        if (isset($_SERVER['HTTP_ACCEPT']) && is_string($_SERVER['HTTP_ACCEPT'])) {
            $accept = $_SERVER['HTTP_ACCEPT'];
        }

        // 明确指定了非 HTML 的 Accept（如 application/json）时按纯文本输出
        if ($accept !== '' && stripos($accept, '*/*') === false) {
            return stripos($accept, 'text/html') !== false
                || stripos($accept, 'application/xhtml+xml') !== false;
        }

        return true;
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

        if (self::$maxOutputLength > 0 && strlen($dump) > self::$maxOutputLength) {
            $originalLength = strlen($dump);
            $dump = self::truncateUtf8($dump, self::$maxOutputLength)
                . "\n... 输出已截断（原始长度 " . $originalLength . " 字节）\n";
        }

        if (!self::isHtml()) {
            return $dump;
        }

        // Xdebug 在 Web 环境下会直接输出 HTML，避免二次包裹与转义
        if (self::isXdebugHtmlDump($dump)) {
            return $dump;
        }

        return '<pre>' . htmlspecialchars($dump, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</pre>' . PHP_EOL;
    }

    /**
     * 按字节长度截断字符串，并保留完整的 UTF-8 字符。
     */
    private static function truncateUtf8(string $value, int $length): string
    {
        if (function_exists('mb_strcut')) {
            return (string) mb_strcut($value, 0, $length, 'UTF-8');
        }

        $truncated = substr($value, 0, $length);

        // 无 mbstring 时，逐字节回退被截断的多字节字符
        for ($i = 0; $i < 4 && $truncated !== '' && preg_match('//u', $truncated) !== 1; $i++) {
            $truncated = substr($truncated, 0, -1);
        }

        return $truncated;
    }

    /**
     * 判断 var_dump 的结果是否已是 Xdebug 生成的 HTML。
     */
    private static function isXdebugHtmlDump(string $dump): bool
    {
        return strpos($dump, "<pre class='xdebug-var-dump'") === 0
            || strpos($dump, '<pre class="xdebug-var-dump"') === 0;
    }
}
