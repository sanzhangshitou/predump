# 更新日志

本项目遵循 [语义化版本](https://semver.org/lang/zh-CN/)。

## [Unreleased]

### 新增

- CI 增加 PHP 8.1 / 8.3 测试矩阵与覆盖率任务，覆盖率报告作为构建产物上传
- 新增 tag 触发的 Release 工作流，自动生成 GitHub Release 说明

### 修复

- 兼容 Xdebug 在 Web 环境下的 HTML 输出，避免被二次包裹与转义

### 变更

- 截断输出时按 UTF-8 字符边界处理，避免中文等多字节字符出现乱码

## [1.2.0] - 2026-12-05

### 新增

- 新增 `Dump::setMaxOutputLength()`，可限制单个变量的输出字节数并提示截断
- 新增 `Dump::setExitCode()`，可自定义 `pd()` 终止脚本时的退出码
- 测试迁移到 PHPUnit，新增 `tests/` 测试套件
- 新增 PHPStan 静态分析配置与 CI 检查

### 变更

- 非 CLI 环境下根据响应 `Content-Type` 与 `Accept` 判断是否输出 HTML，避免 JSON 接口被 `<pre>` 污染

## [1.1.0] - 2026-12-05

### 新增

- 支持一次打印多个变量，`p()` / `pd()` 无参数时输出 `null`
- 新增 `Dump::format()`，返回格式化字符串而不直接输出
- 新增 `Dump::setHtml()`、`Dump::isHtml()`，可手动控制或查询输出格式

### 变更

- 自动识别 CLI / phpdbg / 浏览器环境，命令行下输出纯文本
- 浏览器下使用 `<pre>` 包裹输出并自动转义，避免特殊字符破坏页面
- 补充 Composer 元信息（PHP 版本约束、关键字、测试脚本）
- 同步更新 README、示例页面与测试脚本

## [1.0.0]

- 初始版本：提供 `p()` / `pd()` 格式化打印
