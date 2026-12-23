# CLAUDE.md

本文件用于指导 Claude Code（claude.ai/code）在此代码仓库中工作。

## 项目概述

NavHub 是一个传统的、由服务端渲染的 WordPress 导航主题，使用 PHP 模板、Tailwind CSS、原生 JavaScript、jQuery 和 Font Awesome。前台加载编译后的 `css/tailwind.css`，不再加载 Bootstrap、`css/nav.css` 或 `js/app.js`。样式源文件为 `resources/css/app.css`，修改后必须重新构建；导航交互位于 `js/navigation.js`。

`style.css` 中的当前主题元数据声明支持 WordPress 6.0+（已测试至 6.6）和 PHP 5.6+，同时要求启用固定链接。

## 开发与验证

将此目录安装或软链接到 WordPress 的 `wp-content/themes/navhub`，然后启用 **NavHub** 主题。本仓库不能作为独立的 PHP 应用运行。启用主题后，以及修改重写规则后，需要在 WordPress 后台进入 **设置 → 固定链接 → 保存更改**，以刷新重写规则。

```bash
# 安装 Tailwind 构建依赖
npm install

# 构建压缩后的 css/tailwind.css
npm run build:css

# 修改 PHP 模板或 JavaScript 时监听并自动构建
npm run watch:css

# 检查单个 PHP 文件的语法
php -l functions.php

# 检查主题中所有 PHP 文件的语法
find . -type f -name '*.php' -print0 | xargs -0 -n1 php -l
```

项目未配置自动化测试套件或单个测试的运行命令。功能性修改需要在 WordPress 环境中验证。手动测试所需内容通过 **网址** 文章类型管理；导航分类最多两级，且父级分类不应添加网址。测试访客投稿时，请使用应用了 **投稿模板** 的页面。可通过 `wp navhub seed` 导入 `data/ai-tools.php` 中的演示内容，`--update` 会覆盖同名网址。

## 代码架构

### 启动流程与全局行为

- `functions.php` 加载 `inc/inc.php`，后者是主题的核心加载入口。
- `inc/inc.php` 加载内置的 Codestar 框架、静态资源注册、内容类型、首页查询和 AJAX 处理器；还包含 WordPress 全局钩子、搜索定制、可见性辅助函数、缩略图/favicon 辅助函数以及自定义 `/go/` 路由。
- `inc/register.php` 注册 Tailwind、导航脚本和懒加载资源，将 WordPress 自带的 jQuery 替换为内置的 jQuery 3.7.1，并向 JavaScript 暴露 `theme.ajaxurl`。`css/admin.css` 仅在后台加载。

### 配置与内容模型

Codestar Framework 1.0.2 随仓库存放在 `inc/frame/` 中，通过 WordPress 的 `init` 钩子初始化。主题相关配置位于：

- `inc/frame/config/framework.config.php`：全局主题设置，保存在 WordPress 的 `_navhub_options` 选项中，通过 `io_get_option()` 读取。
- `inc/frame/config/metabox.config.php`：单个导航网址的字段。
- `inc/frame/config/taxonomy.config.php`：导航分类的图标、排序和可见性字段。

`inc/post-type.php` 注册 `sites` 和 `bulletin` 文章类型，以及供网址使用的层级分类法 `favorites`。后台字段、查询和模板共同依赖以下重要的元数据约定：

- 网址：`_sites_link`、`_sites_sescribe`、`_sites_order`、`_thumbnail`、`_wechat_qr` 和 `_visible`。
- 分类：`_term_order`、`_term_ico` 和 `_view_user`。

网址和分类均按数值型排序字段降序排列。可见性统一通过 `io_is_visible()` 检查；新增查询或模板时，需保留公开、登录用户可见和管理员可见之间的区别。

### 渲染流程与模板耦合

- `templates/header-nav.php` 构建侧边栏并赋值顶级分类数组 `$categories`。`index.php` 随后会复用该变量，因此模板的包含顺序不能随意调整。
- 首页针对每个可见分类调用 `inc/fav-content.php` 中的 `fav_con()`。该函数按 `_sites_order` 排序执行 `WP_Query`，并渲染 `templates/site-card.php`。
- 分类页、搜索页和网址详情页的相关内容模板也会使用 `templates/site-card.php`。该模板依赖调用方提供当前的 `$post`、`$link_url` 和 `$default_ico`，并不是拥有独立查询的模板。
- 网址卡片可以打开 `single-sites.php` 详情页，也可以直接打开外部网址。可选的内链跳转使用 `/go/?url=<base64-encoded-url>`。未设置自定义图标时，会回退到配置的远程 favicon 服务。
- `taxonomy-favorites.php` 处理分类页，`search.php` 复用网址卡片模板。`inc/inc.php` 中的搜索钩子同时查询文章和网址，并将匹配范围扩展到文章元数据。

自定义重写规则将网址详情页映射为 `/sites/<ID>.html`，将跳转页映射为 `/go/`。`/go/` 路由由 `inc/inc.php` 通过 `custom_page` 分发至 `go.php`。

### 访客投稿与 AJAX

`template-contribute.php` 同时包含投稿表单和内联 jQuery。表单通过 `theme.ajaxurl` 向 WordPress 的 `admin-ajax.php` 发送请求，使用 `contribute_post`、`img_upload` 和 `img_remove` 这三个 action。当前生效的处理器位于 `inc/ajax.php`；投稿成功后会生成待审核的 `sites` 文章，并写入上述元数据。`inc/contribute-ajax.php` 和 `inc/img-upload.php` 是已弃用的独立实现，应修改 `inc/ajax.php`，不要修改这些旧副本。

翻译使用 `i_theme` 文本域及 `languages/` 目录下的文件，部分主题设置还使用 `io_setting` 文本域。
