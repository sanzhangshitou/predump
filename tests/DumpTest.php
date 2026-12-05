<?php

declare(strict_types=1);

namespace Dswl\Predump\Tests;

use Dswl\Predump\common\Dump;
use PHPUnit\Framework\TestCase;

class DumpTest extends TestCase
{
    protected function setUp(): void
    {
        $this->resetDump();
    }

    protected function tearDown(): void
    {
        $this->resetDump();
    }

    public function testTextFormatContainsTypeInformation(): void
    {
        Dump::setHtml(false);

        $output = Dump::format([1, 2, 3]);

        $this->assertStringContainsString('array(3)', $output);
        $this->assertStringContainsString('int(1)', $output);
        $this->assertStringNotContainsString('<pre>', $output);
    }

    public function testMultipleVariablesAreAllDumped(): void
    {
        Dump::setHtml(false);

        $output = Dump::format('a', 1);

        $this->assertSame(1, substr_count($output, 'string(1)'));
        $this->assertStringContainsString('int(1)', $output);
    }

    public function testEmptyArgumentsDumpNull(): void
    {
        Dump::setHtml(false);

        $this->assertStringContainsString('NULL', Dump::format());
    }

    public function testObjectIsDumped(): void
    {
        Dump::setHtml(false);

        $object = new \stdClass();
        $object->name = 'predump';

        $output = Dump::format($object);

        $this->assertStringContainsString('stdClass', $output);
        $this->assertStringContainsString('predump', $output);
    }

    public function testHtmlModeEscapesAndWrapsOutput(): void
    {
        Dump::setHtml(true);

        $output = Dump::format('<script>alert(1)</script>');

        $this->assertStringStartsWith('<pre>', $output);
        $this->assertStringContainsString('&lt;script&gt;', $output);
        $this->assertStringNotContainsString('<script>', $output);
    }

    public function testHtmlModeCanBeResetToAuto(): void
    {
        Dump::setHtml(true);
        $this->assertTrue(Dump::isHtml());

        Dump::setHtml(null);
        $this->assertFalse(Dump::isHtml());
    }

    public function testMaxOutputLengthTruncatesOutput(): void
    {
        Dump::setHtml(false);
        Dump::setMaxOutputLength(10);

        $output = Dump::format([1, 2, 3]);

        $this->assertStringContainsString('输出已截断', $output);
        $this->assertLessThan(200, strlen($output));
    }

    public function testTruncationKeepsUtf8CharactersIntact(): void
    {
        Dump::setHtml(false);
        Dump::setMaxOutputLength(40);

        $output = Dump::format(str_repeat('中文', 50));

        $this->assertStringContainsString('输出已截断', $output);
        $this->assertSame(1, preg_match('//u', $output));
    }

    public function testPdTerminatesWithConfiguredExitCode(): void
    {
        if (!function_exists('exec')) {
            $this->markTestSkipped('当前环境禁用了 exec，无法验证 pd() 的退出码。');
        }

        $autoload = var_export(dirname(__DIR__) . '/vendor/autoload.php', true);
        $code = 'require ' . $autoload . ';'
            . '\Dswl\Predump\common\Dump::setHtml(false);'
            . '\Dswl\Predump\common\Dump::setExitCode(7);'
            . 'p("before");'
            . 'pd("after");';

        $output = array();
        $exitCode = 0;
        exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($code) . ' 2>&1', $output, $exitCode);

        $this->assertSame(7, $exitCode);
        $this->assertStringContainsString('after', implode("\n", $output));
    }

    private function resetDump(): void
    {
        Dump::setHtml(null);
        Dump::setMaxOutputLength(0);
        Dump::setExitCode(0);
    }
}
