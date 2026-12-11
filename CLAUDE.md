# CLAUDE.md — chinamudlogging.com

WordPress 站点的主题与自研插件快照仓库。**这里不是可运行工程**，只放能直接上传到线上的文件。

## 内容
- `themes/cml/`：站点主题（`style.css`、`functions.php`、`theme.json`、`templates/`、`parts/`、`inc/`、`assets/`）
- `plugins/`：四个自研插件 —— `cml-core`、`cml-full-translations`、`cml-hubspot`、`cml-sensor-selection`
- 目录名即线上目录名：改目录名 = 停用插件 + 丢设置。

## 怎么跑
无 `package.json`、无构建、无测试。改动靠 WordPress 后台主题编辑器或 SFTP 覆盖对应文件生效；仓库内不定义部署脚本（快照本身是部署物料）。

## 分支
- `main`：线上快照基线（2026-11-18 首次快照）
- `release/p0-20261118`：P0 修复集 —— C1 缩短联系与产品页询盘路径、T1 产品页去掉供应商身份与内部来源说明、keep-ranking-pages 保留有搜索展现的页面索引
- 其余 `fix/*` 为单点分支，合入 `release/p0-20261118`，再合 `main`

## 硬约束
- 不引入 node 依赖、构建链、锁文件：快照必须保持"可直接上传"。
- 不动 `cml_keep_index_slugs` 逻辑：有搜索展现的页面必须保持可索引。
- 产品页不出现供应商身份、订单溯源说明等内部信息（T1 规则）。
- 排查 PHP 至少过一遍 `php -l`；结构改动优先在子主题/插件里加钩子，别直接改 `cml-core` 的核心流程。
- 不提交 `wp-config.php`、上传目录、缓存与备份文件。

当前状态以 `~/Desktop/00_原点知识库/自动化/巡检/claude-<日期>.md` 为准（该仓库暂无远端，备份待补）。