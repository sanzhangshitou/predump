# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## 项目概述

`dswl/predump` 是一个零第三方依赖的 PHP 变量格式化打印库（`p()` / `pd()`），自动适配 CLI、phpdbg 与浏览器环境。最低支持 PHP 7.2，PSR-4 命名空间为 `Dswl\Predump\` → `src/`，全局函数通过 Composer `files` autoload 预加载。

## 常用命令

```powershell
composer install                         # 安装开发依赖（vendor 未提交）
composer test                            # 运行 PHPUnit 全量测试
composer analyse                         # PHPStan level max，仅分析 src/
vendor\bin\phpunit --filter testName     # 单测某个用例
vendor\bin\phpunit tests\DumpTest.php    # 只跑某个测试文件
php -r "require 'vendor/autoload.php'; p([1,2,3]);"   # 手动冒烟验证输出
```

- 没有配置代码格式化/Lint 工具（无 php-cs-fixer/phpcs 配置），风格以 `.editorconfig` 为准：UTF-8、LF、4 空格缩进（YAML 为 2）。
- 仓库只有 `.github/workflows/release.yml`（tag 推送时自动创建 GitHub Release），没有独立的 CI 工作流文件；README 不再引用不存在的 `ci.yml` 徽章。

## 代码结构

- `src/common/Dump.php`：全部核心逻辑，单类 + 静态状态（`$html` 覆盖、`$maxOutputLength`、`$exitCode`）。注意命名空间段是小写 `common`，与目录名一致。
- `src/helpers.php`：定义全局 `p()` / `pd()`，均用 `function_exists()` 保护，避免与 Laravel 等框架的同名函数冲突。
- `tests/DumpTest.php`：PHPUnit 测试，兼容 PHPUnit 8.5–11。
- `docs/index.html`：无构建步骤的单文件静态落地页（内联 CSS/JS、明暗主题、复制按钮），不是库的运行依赖。

## 核心行为与实现要点

输出流程：`p()` → `format()` → 对每个变量 `dumpAsString()`（`ob_start()` 捕获 `var_dump()` 结果）→ 按需截断 → 按输出模式包裹。多参数被逐个拼接；无参数时打印 `null`。

输出模式判定顺序（`isHtml()`）：

1. `Dump::setHtml(true|false)` 显式覆盖优先；
2. `PHP_SAPI` 为 `cli` / `phpdbg` → 纯文本；
3. 已有响应头中 `Content-Type` 为 `text/html` 或 `application/xhtml+xml` → HTML；
4. 无上述头时看 `$_SERVER['HTTP_ACCEPT']`：包含 `*/*` 视为 HTML，否则仅当明确包含 HTML 类型才输出 HTML（因此 JSON 接口不会混入 `<pre>`）；
5. 默认 HTML。

HTML 模式用 `<pre>` + `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` 包裹并转义；若 `var_dump` 结果本身已是 Xdebug 的 `<pre class='xdebug-var-dump'` 开头，则原样输出，避免二次包裹。Xdebug 检测依赖该前缀字符串，改动默认 HTML 包装时需同步。

截断（`setMaxOutputLength()`，0 为不限）优先用 `mb_strcut()`；无 mbstring 时先 `substr` 再按 `preg_match('//u')` 逐字节回退，确保不切断多字节字符。

## 修改约束

- **保持 PHP 7.2 语法兼容**：不能用 typed properties、箭头函数、联合类型、`match`、nullsafe、原生 `never`（`pd()` 仅在 docblock 标注 `@return never`）。使用新语法必须同步提升 `composer.json` 的 `php` 约束。
- PHPStan 为 level max 且只扫 `src/`；新增代码需满足静态分析，禁止用 baseline 掩盖。
- 测试依赖静态配置，`setUp()` / `tearDown()` 中的 `resetDump()` 必须保留，否则用例相互污染。
- `pd()` 退出码测试通过 `exec()` 启子进程验证，环境禁用 `exec` 时会被跳过。
- `composer.lock` 被 `.gitignore` 忽略，不要提交。
- 新增公开辅助函数需同时实现 `Dump` 静态方法并更新 `src/helpers.php` 与 README 的 API 表。

## 发布约定

`CHANGELOG.md` 使用中文、遵循语义化版本。版本号没有集中常量，散布在 `CHANGELOG.md` 和 `docs/index.html`（徽章、示例输出、页脚，共 3 处 `1.3.2`）中，发版时需一并更新；推送 tag 后由 `release.yml` 自动生成 Release。
