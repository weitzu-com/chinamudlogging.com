# CLAUDE.md — chinamudlogging.com

钻杆/泥浆设备外贸站。**线上生产是 SiteGround 上的独立 WordPress**；本仓库的 Astro 源码与 Vercel 部署只作回滚通道。WordPress 代码、源码对账与验收证据都在 `wordpress/`。

## 目录职责
- `src/`：Astro 站点源码（`pages`、`components`、`layouts`、`data`、`styles`），英文站，仅回滚用
- `wordpress/`：WP 主题/插件扩展、`content-repairs`、`media-sources`、`docs`（验收与迁移证据）
- `scripts/`：`generate-content.mjs`（内容生成）、`check-build.mjs`（产物校验）、`funnel-admin.mjs`（询盘漏斗）、`zoho-oauth-setup.mjs`、`dependency-audit.mjs`
- `tests/`：`*.test.mjs`（node --test，目前覆盖询盘漏斗）
- `docs/`、`public/`

## 常用命令
```
npm run dev
npm run build          # astro check && astro build
npm run check          # astro check
npm run check:dist     # 构建产物校验
npm run test:funnel    # 询盘漏斗测试
npm run verify         # 漏斗测试 + 构建 + 产物校验（改线上前必跑）
npm run content:generate
```

## 部署与分支
- 生产：SiteGround WordPress（域名 chinamudlogging.com）。改 WP 代码要落到 `wordpress/` 并在仓库留验收记录。
- 回滚通道：Vercel 上的 Astro 构建，不要删，它是线上出问题时的退路。
- 主干 `main`；`codex/*`、`ci/*`、`fix/*` 为历史分支，新工作从 `main` 开短分支。

## 禁忌
- 不要把线上 WordPress 的插件/主题文件直接摊到仓库根目录——那套老快照结构已废弃，统一放 `wordpress/`。
- 产品页不得出现供应商身份与内部来源说明（T1 规则）；有搜索展现的页面必须保持可索引（keep-index）。
- 依赖审计已改为每周任务，不要再用依赖告警去否决合并（`8c50233`）。
- 不提交 `wp-config.php`、上传目录、密钥（Zoho OAuth 凭据走环境变量）。