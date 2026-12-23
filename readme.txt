NavHub 烙馍网导航
================

NavHub 是一个用于 WordPress 的网址导航主题。当前版本使用 Tailwind CSS 构建前台界面，支持明暗主题、响应式侧边栏、多搜索引擎、网址分类、详情页、访客投稿和后台主题设置。

一、环境要求
------------
- WordPress 6.0 或更高版本，已在 WordPress 6.6 上测试。
- PHP 5.6 或更高版本。
- WordPress 已启用固定链接。
- 修改前端样式时需要 Node.js 20 或更高版本；仅安装和使用主题不需要 Node.js。

二、安装
--------
1. 将 NavHub 目录上传至 wp-content/themes/，或在 WordPress 后台上传主题 ZIP。
2. 在“外观 → 主题”中启用 NavHub。
3. 在“设置 → 固定链接”中点击“保存更改”，刷新主题自定义路由。
4. 在“主题设置”中配置 Logo、布局、搜索、图标服务、广告和明暗主题。
5. 在“网址”中管理网址，在“网址分类”中管理导航。分类最多两级，父级分类不要直接添加网址。

三、填充 AI 工具内容
------------------
主题附带 8 个分类、48 个精选 AI 工具。导入需要 WP-CLI：

    wp navhub seed

该命令只创建缺失内容，优先按目标链接查重，并以同名网址兜底，默认跳过已有内容，可重复执行。

如需用随附数据覆盖已有网址的正文、链接、简介、排序和分类：

    wp navhub seed --update

--update 会覆盖匹配到的 sites 内容，请勿在已有人工编辑内容的站点上盲目执行。导入操作不会在启用主题时自动运行。

内容于 2026-12-23 根据 AI 工具集公开页面整理：

    https://ai-bot.cn/

每条数据保留来源页链接，网址卡片链接至对应工具官网。工具名称和图标归各自品牌所有，图标未随主题复制，主题通过已配置的 favicon 服务加载图标。

四、Tailwind CSS 开发
-------------------
安装构建依赖：

    npm install

构建并压缩 CSS：

    npm run build:css

开发时监听 PHP 模板和 JavaScript 并自动构建：

    npm run watch:css

源文件：resources/css/app.css
编译文件：css/tailwind.css

css/tailwind.css 需要纳入版本控制和发布包，访问者不需要执行 npm。明暗主题通过 body 的 black 类切换，Tailwind 的 dark: 变体已映射到该类。

五、新 Logo
----------
SVG 源文件：

- images/logo.svg：用于深色侧边栏的横向 Logo。
- images/logo-dark.svg：用于浅色背景的横向 Logo。
- images/logo-mark.svg：独立 N 形导航节点标志。

以下 PNG 已由 SVG 生成，保留原文件名以兼容已有后台设置：

- images/logo@2x.png
- images/logo_dark@2x.png
- images/logo-collapsed@2x.png
- images/favicon.png
- images/app-ico.png

六、发布
--------
仓库的 GitHub Actions 会在推送标签时自动打包主题并创建同名 Release：

    git tag v1.0.0
    git push origin v1.0.0

发布包示例：NavHub-v1.0.0.zip。标签应指向包含发布工作流的提交。

七、目录说明
------------
- inc/post-type.php：sites、bulletin 和 favorites 内容模型。
- inc/fav-content.php：分类查询和 Tailwind 卡片栅格。
- inc/seed.php：WP-CLI 内容导入命令。
- data/ai-tools.php：AI 工具演示数据及来源。
- js/navigation.js：侧边栏、子菜单、平滑滚动和公告交互。
- css/admin.css：WordPress 与 Codestar 后台样式。
- .github/workflows/release.yml：标签发布工作流。
