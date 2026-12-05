# predump

[![CI](https://github.com/sanzhangshitou/predump/actions/workflows/ci.yml/badge.svg)](https://github.com/sanzhangshitou/predump/actions/workflows/ci.yml)
[![Version](https://img.shields.io/github/v/tag/sanzhangshitou/predump?label=version)](https://github.com/sanzhangshitou/predump/tags)
[![License: MIT](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

轻量 PHP 变量格式化打印工具，自动适配命令行与浏览器，无第三方依赖。

## 安装

```bash
composer require dswl/predump
```

## 使用

```php
<?php
require_once __DIR__ . '/vendor/autoload.php';

$arr = [1, 2, 3, 4, 5];

p($arr);   // 格式化打印
pd($arr);  // 格式化打印后终止脚本
```

浏览器中输出带 `<pre>` 的 HTML，并对内容做转义；命令行中输出纯文本，不会混入 HTML 标签。非 HTML 响应（如 JSON 接口）不会额外包裹 `<pre>`，避免污染响应内容。

支持一次打印多个变量：

```php
p($request->all(), $user, $errors);
```

## API

| 方法 / 函数 | 说明 |
| --- | --- |
| `p(...$vars)` / `Dump::p(...$vars)` | 格式化打印一个或多个变量 |
| `pd(...$vars)` / `Dump::pd(...$vars)` | 格式化打印后终止脚本 |
| `Dump::format(...$vars)` | 返回格式化后的字符串，不直接输出 |
| `Dump::setHtml(?bool $enabled = null)` | 指定输出格式：`true` 为 HTML、`false` 为纯文本、`null` 自动判断 |
| `Dump::isHtml()` | 当前是否以 HTML 格式输出 |
| `Dump::setMaxOutputLength(int $bytes = 0)` | 限制单个变量的输出字节数，超出部分截断并提示，`0` 表示不限制 |
| `Dump::setExitCode(int $code = 0)` | 设置 `pd()` 终止脚本时的退出码，默认 `0` |

## 特性

- 自动识别运行环境（CLI / phpdbg / 浏览器 / 非 HTML 响应）
- HTML 输出自动转义，避免被打印内容破坏页面结构
- 支持一次打印多个变量，未传参数时打印 `null`
- 可通过 `Dump::format()` 获取字符串，便于日志或接口调试
- 支持限制输出长度与自定义退出码，避免超大变量拖垮页面或日志
- 截断时保留完整 UTF-8 字符，并兼容 Xdebug 的 HTML 输出
- 兼容 PHP 7.2+，无第三方依赖

## 测试

```bash
composer test     # PHPUnit
composer analyse  # PHPStan 静态分析
```

## 更新日志

详见 [CHANGELOG.md](CHANGELOG.md)。

## License

MIT
