# CLAUDE.md

本文件用于指导 Claude Code（claude.ai/code）在此代码仓库中工作。

## 项目概述

NavHub 是一个 WordPress 网址导航主题。首页和网址详情页使用 Vue 3、Vite 和 Tailwind CSS，其他页面保留 PHP 模板、jQuery、Bootstrap 和 Font Awesome。WordPress 继续管理网址、分类、公告、用户会话、投稿和主题设置。

`style.css` 声明 WordPress 6.0+（已测试至 6.6）和 PHP 5.6+。前台开发需要 Node.js 22.12+；普通安装直接使用已编译的 `assets/dist/`，不需要 Node.js。

## 常用命令

```bash
# 安装前端依赖
npm ci

# 启动包含 64 个示例工具的独立开发预览
npm run dev

# 构建 WordPress 资源和独立生产预览
npm run build

# 修改源码时监听构建
npm run watch

# 预览生产构建
npm run preview

# 检查单个 PHP 文件
php -l inc/vue-app.php

# 检查全部 PHP 文件
find . -type f -name '*.php' -not -path './node_modules/*' -print0 | xargs -0 -n1 php -l

# 导入 8 个分类、64 个 AI 工具；默认跳过已有内容
wp navhub seed

# 覆盖匹配内容，执行前需要备份数据库
wp navhub seed --update
```

项目没有配置自动化测试套件。修改后至少执行 `npm run build` 和 PHP 语法检查，并在浏览器验证搜索、账号菜单、明暗模式及移动抽屉。真实 WordPress 功能需在安装环境中验证。

## 前端架构

- `resources/js/main.js`：启动 Vue；优先读取 `window.NavHubData`，独立预览时动态加载示例数据。
- `resources/js/App.vue`：管理首页的站内筛选、分类滚动、主题和移动抽屉状态。
- `resources/js/SiteDetailApp.vue`：网址详情、二维码、相关网址及 WordPress 评论展示。
- `resources/js/components/`：头部、账号菜单、分类侧栏、搜索区、卡片和页脚。
- `resources/css/app.css`：Tailwind 入口、主题色、暗色模式和减少动画规则。
- `data/ai-tools.json`：前端预览与 WP-CLI 共用的内容源；不要另建重复数据副本。
- `vite.config.js`：同时构建 WordPress 入口和独立 `index.html` 预览。

`assets/dist/` 是必须提交和发布的编译产物，不要手工编辑。发布工作流排除 `resources/`、Node 配置和开发文档，因此打标签前必须运行 `npm run build`。

## WordPress 集成

- `inc/vue-app.php` 读取 Vite manifest、加载模块脚本，并将网址、分类、公告、主题设置和当前登录用户注入 `window.NavHubData`；详情页还包含正文、二维码、相关网址和由 WordPress 输出的评论 HTML。
- `inc/register.php` 在首页存在编译产物时只加载 Vue 资源；缺失时回退到原 PHP 首页。其他模板仍加载原 CSS/JS。
- `index.php` 提供首页挂载点，`single-sites.php` 提供详情挂载点；两者都保留原 PHP 回退。`header.php` / `footer.php` 根据 Vue 页面模式调整容器。
- 登录与退出完全使用 WordPress 会话；不要把 Cookie、密码或私密选项写入前端数据。
- `inc/inc.php` 中的 `modify_head_js()` 在 `wp_head` 输出管理员自定义代码；纯 JavaScript 自动包裹 `<script>`，完整 `<script>` 标签保持原样。`navhub_decode_stored_code()` 兼容已实体编码的旧选项；多站点仅超级管理员可修改原始 head/footer 代码，单站点要求 `unfiltered_html`。

## 内容模型与后台

Codestar Framework 位于 `inc/frame/`。主题配置在 `inc/frame/config/`，全局选项通过 `io_get_option()` 读取。`css/admin.css` 只用于 Codestar 字段布局，配色与 WordPress 原生后台一致；不要用主题样式覆盖 `#wpadminbar`、`#adminmenu`、`.wp-core-ui`、`.widefat` 等核心后台组件。

`inc/post-type.php` 注册 `sites`、`bulletin` 和层级分类法 `favorites`。分类最多两级，父级分类不直接添加网址。共享元数据：

- 网址：`_sites_link`、`_sites_sescribe`、`_sites_order`、`_thumbnail`、`_wechat_qr`、`_visible`。
- 分类：`_term_order`、`_term_ico`、`_view_user`。

网址和分类按数值排序字段降序排列。可见性必须通过 `io_is_visible()` 判断；Vue 数据桥也需保留公开、登录可见和管理员可见的区别。

`inc/seed.php` 提供 `wp navhub seed`，优先按 URL、再按标题查重。不要在主题启用时自动导入或覆盖数据库。

原 PHP 回退仍使用 `inc/fav-content.php` 和 `templates/site-card.php`；卡片模板依赖调用方提供 `$post`、`$link_url` 和 `$default_ico`。访客投稿的生效处理器在 `inc/ajax.php`，`inc/contribute-ajax.php` 和 `inc/img-upload.php` 是已弃用副本。

详细安装、开发和发布说明见 `readme.txt`。
