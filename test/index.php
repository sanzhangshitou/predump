<?php

declare(strict_types=1);

use Dswl\Predump\common\Dump;

// 优先使用 Composer 自动加载，未安装依赖时直接加载源码，方便单独运行
$autoload = __DIR__ . '/../vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
} else {
    require_once __DIR__ . '/../src/common/Dump.php';
    require_once __DIR__ . '/../src/helpers.php';
}

$failures = 0;

function check(string $name, bool $ok, string $detail = ''): void
{
    global $failures;

    if ($ok) {
        echo "[PASS] {$name}" . PHP_EOL;
        return;
    }

    $failures++;
    echo "[FAIL] {$name}" . ($detail !== '' ? ": {$detail}" : '') . PHP_EOL;
}

// 纯文本模式（与 CLI 默认行为一致）
Dump::setHtml(false);

$out = Dump::format([1, 2, 3]);
check('文本模式包含数组长度', strpos($out, 'array(3)') !== false);
check('文本模式包含元素类型', strpos($out, 'int(1)') !== false);
check('文本模式不含 pre 标签', strpos($out, '<pre>') === false);

$out = Dump::format('a', 1);
check('支持一次打印多个变量', substr_count($out, 'string(1)') === 1 && strpos($out, 'int(1)') !== false);

$out = Dump::format();
check('无参数时打印 null', strpos($out, 'NULL') !== false);

// HTML 模式
Dump::setHtml(true);

$out = Dump::format('<script>alert(1)</script>');
check('HTML 模式使用 pre 包裹', strpos($out, '<pre>') === 0);
check('HTML 模式转义特殊字符', strpos($out, '&lt;script&gt;') !== false && strpos($out, '<script>') === false);

// 恢复自动判断
Dump::setHtml(null);
check('自动识别 CLI 环境', Dump::isHtml() === false);

// 实际输出示例
echo PHP_EOL . '输出示例:' . PHP_EOL;
p([1, 2, 3, 4, 5]);

echo PHP_EOL . ($failures === 0 ? '全部通过' : "{$failures} 项失败") . PHP_EOL;
exit($failures === 0 ? 0 : 1);
