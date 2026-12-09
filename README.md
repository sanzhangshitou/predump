# predump

[![Version](https://img.shields.io/github/v/tag/sanzhangshitou/predump?label=version)](https://github.com/sanzhangshitou/predump/tags)
[![PHP](https://img.shields.io/badge/php-%3E%3D7.2-777bb4.svg)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

轻量 PHP 变量格式化打印工具：自动适配命令行与浏览器，HTML 自动转义，零第三方依赖。

## 特性

- 自动识别运行环境：CLI / phpdbg 输出纯文本，浏览器输出带 `<pre>` 的 HTML
- HTML 输出自动转义，避免被打印内容破坏页面结构（防 XSS）
- 非 HTML 响应（如 JSON 接口）不会额外包裹 `<pre>`，避免污染响应内容
- 支持一次打印多个变量，未传参数时打印 `null`
- 支持获取格式化字符串、限制输出长度、自定义终止退出码
- 截断时保留完整 UTF-8 字符，并兼容 Xdebug 的 HTML 输出
- 兼容 PHP 7.2+，无第三方依赖

## 环境要求

| 项目 | 要求 |
| --- | --- |
| PHP | >= 7.2 |
| 扩展 | 无强制依赖（`mbstring` 可选，用于更精确的 UTF-8 截断） |
| Composer | 任意近期版本 |

## 安装

```bash
composer require dswl/predump
```

Composer 会自动加载 `vendor/autoload.php`，全局函数 `p()` / `pd()` 随即可用，无需手动 `require`。

框架项目（如 Laravel、ThinkPHP）中同样适用：辅助函数使用 `function_exists()` 保护，不会覆盖项目中已有的同名函数。

## 快速开始

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

$arr = [1, 2, 3, 4, 5];

p($arr);    // 格式化打印
pd($arr);   // 格式化打印后终止脚本
```

### 输出效果

命令行（纯文本，不混入 HTML 标签）：

```text
array(5) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
  [3]=>
  int(4)
  [4]=>
  int(5)
}
```

浏览器（HTML，内容已转义）：

```html
<pre>array(5) {
  [0]=&gt;
  int(1)
  ...
}</pre>
```

### 一次打印多个变量

```php
p($request->all(), $user, $errors);
```

多个变量会依次输出，便于对比请求参数、用户信息与校验错误。

## 配置

所有配置均为静态设置，对当前进程内后续的 `p()` / `pd()` 生效。

```php
use Dswl\Predump\common\Dump;

// 强制输出格式：true 为 HTML，false 为纯文本，null 恢复自动判断
Dump::setHtml(false);
Dump::setHtml(null);

// 限制单个变量的输出字节数（0 表示不限制）
Dump::setMaxOutputLength(4096);

// 自定义 pd() 终止脚本时的退出码（默认 0）
Dump::setExitCode(1);

// 获取格式化字符串而不直接输出，适合写日志或接口调试
$text = Dump::format($data);
```

超过 `setMaxOutputLength()` 限制时，输出会被截断并追加提示：

```text
... 输出已截断（原始长度 20480 字节）
```

## API

| 方法 / 函数 | 说明 |
| --- | --- |
| `p(...$vars)` / `Dump::p(...$vars)` | 格式化打印一个或多个变量，无参数时打印 `null` |
| `pd(...$vars)` / `Dump::pd(...$vars)` | 格式化打印后终止脚本，退出码由 `setExitCode()` 决定 |
| `Dump::format(...$vars)` | 返回格式化后的字符串，不直接输出 |
| `Dump::setHtml(?bool $enabled = null)` | 指定输出格式：`true` 为 HTML、`false` 为纯文本、`null` 自动判断 |
| `Dump::isHtml()` | 当前是否以 HTML 格式输出 |
| `Dump::setMaxOutputLength(int $bytes = 0)` | 限制单个变量的输出字节数，`0` 表示不限制 |
| `Dump::setExitCode(int $code = 0)` | 设置 `pd()` 终止脚本时的退出码，默认 `0` |

> `pd()` 会直接终止脚本（`exit`），在常驻进程、队列任务或框架生命周期中请谨慎使用。

## 输出格式如何判断

`isHtml()` 按以下顺序判断当前输出格式：

1. `Dump::setHtml(true|false)` 显式指定的值优先；
2. `PHP_SAPI` 为 `cli` 或 `phpdbg` 时输出纯文本；
3. 已发送的响应头 `Content-Type` 为 `text/html` 或 `application/xhtml+xml` 时输出 HTML；
4. 无响应头时参考请求的 `Accept`：包含 `*/*` 视为期望 HTML，否则仅当明确包含 HTML 类型时输出 HTML（因此 `Accept: application/json` 的接口输出纯文本）；
5. 其余情况默认输出 HTML。

## 开发

```bash
composer install                 # 安装开发依赖

composer test                    # PHPUnit 全量测试
composer analyse                 # PHPStan 静态分析（level max，仅分析 src/）

vendor/bin/phpunit --filter testName          # 运行单个用例
vendor/bin/phpunit tests/DumpTest.php         # 运行单个测试文件
```

Windows PowerShell 下可执行 `vendor\bin\phpunit ...`。

## 目录结构

```text
src/
  common/Dump.php    # 核心实现：格式化、环境判断、截断
  helpers.php        # 全局函数 p() / pd()
tests/
  DumpTest.php       # PHPUnit 测试
docs/
  index.html         # 静态示例页面（单文件，无构建步骤）
```

## 更新日志

详见 [CHANGELOG.md](CHANGELOG.md)。

## License

[MIT](LICENSE)
