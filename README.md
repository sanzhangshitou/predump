# predump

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

浏览器中输出带 `<pre>` 的 HTML，并对内容做转义；命令行中输出纯文本，不会混入 HTML 标签。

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

## 特性

- 自动识别运行环境（CLI / phpdbg / 浏览器）
- HTML 输出自动转义，避免被打印内容破坏页面结构
- 支持一次打印多个变量，未传参数时打印 `null`
- 可通过 `Dump::format()` 获取字符串，便于日志或接口调试
- 兼容 PHP 7.2+，无第三方依赖

## 测试

```bash
composer test
```

## 更新日志

### 1.1.0

- 自动适配 CLI 与浏览器输出，无需手动补 `<pre>`
- HTML 输出增加转义，修复特殊字符破坏页面的问题
- 支持一次打印多个变量
- 新增 `Dump::format()`、`Dump::setHtml()`、`Dump::isHtml()`
- 测试脚本可在无 Composer 依赖时直接运行

## License

MIT
