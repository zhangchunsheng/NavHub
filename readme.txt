NavHub 烙馍网导航
================

NavHub 是一个 WordPress 网址导航主题。首页和网址详情页使用 Vue 3、Vite 和 Tailwind CSS，WordPress 继续负责网址、分类、公告、用户登录、访客投稿和主题设置。编译后的前端资源已随主题提供，普通安装不需要 Node.js。

主要功能
--------
- Vue 单页首页：分类侧栏、站内即时筛选、多搜索引擎、公告和返回顶部。
- 响应式布局：桌面多列卡片、手机双列卡片和分类抽屉。
- 账号信息：登录/注册入口，以及登录后的头像、用户名、个人资料、后台和退出链接。
- 明暗主题：自动保存访客选择，并支持减少动画偏好和键盘焦点。
- WordPress 数据：使用现有 sites、favorites、bulletin、主题选项和当前用户会话。
- 受限内容：登录可见分类显示登录提示，管理员可见内容继续按原规则隐藏。
- 原 PHP 首页和网址详情页保留为编译资源缺失时的回退，其他 WordPress 页面继续使用原模板。

一、环境要求
------------
- WordPress 6.0 或更高版本，已在 WordPress 6.6 元数据上标记测试。
- PHP 5.6 或更高版本。
- WordPress 已启用固定链接。
- 仅修改前端源码时需要 Node.js 22.12 或更高版本。

二、安装
--------
1. 将 NavHub 目录上传至 wp-content/themes/，或在 WordPress 后台上传主题 ZIP。
2. 在“外观 → 主题”中启用 NavHub。
3. 在“设置 → 固定链接”中点击“保存更改”，刷新主题自定义路由。
4. 在“主题设置”中配置 Logo、搜索、图标服务、详情页、广告和明暗主题。
5. 在“网址”中管理网址，在“网址分类”中管理导航。分类最多两级，父级分类不要直接添加网址。
6. 如需访客投稿，请新建页面并选择“投稿模板”。

三、填充 AI 工具内容
------------------
主题附带 8 个分类、64 个精选 AI 工具。内容根据 2026-12-23 获取的 AI 工具集公开页面重新整理：

    https://ai-bot.cn/

简介已重新撰写，目标链接清理了推广和追踪参数，并保留来源页供核对。工具名称和图标归各自品牌所有；主题不复制对方 Logo，而是通过已配置的 favicon 服务或网站自定义图标加载。

使用 WP-CLI 导入：

    wp navhub seed

命令优先按目标链接查重，再按同名网址查重。默认只创建缺失内容，可重复执行。

如需覆盖匹配网址的正文、链接、简介、排序和分类：

    wp navhub seed --update

--update 会修改已有 sites 内容，执行前请备份数据库，不要在含有人工编辑内容的站点上盲目执行。启用主题不会自动导入或覆盖内容。

多站点使用
----------
seed 支持多站点，但按单个博客执行。命令只写入当前选中的博客，不会自动同步整个站点网络。各站点的网址、分类和元数据彼此独立，data/ai-tools.json 则作为只读数据源共享。

导入主站点：

    wp navhub seed --url=https://example.com/

导入指定子站点：

    wp navhub seed --url=https://example.com/subsite/

--url 是 WP-CLI 的全局参数，请填写目标站点的完整首页地址。主题需要在目标站点启用，或已在整个网络启用。

不要使用 --skip-themes：navhub seed 由 NavHub 主题注册，并依赖主题注册的 sites 和 favorites 内容类型。跳过主题会导致命令及其运行环境不可用。

如果只需要排除插件冲突，可以保留主题并跳过插件：

    wp navhub seed --url=https://nav.luomor.com/ --skip-plugins

如果仍存在 add_action() 未定义等启动错误，请检查 wp-cli.yml、wp-config.php 或自定义 WP-CLI 启动文件是否在 WordPress 初始化前直接 require 了主题 functions.php、inc/inc.php 或其他钩子代码。这类启动问题不是 seed 数据导入逻辑导致的。

如需逐站导入，可以遍历站点列表：

    for url in $(wp site list --field=url); do
        wp navhub seed --url="$url"
    done

该循环会在每个站点创建一套独立内容，不会覆盖已有内容。不要在循环中直接使用 --update，除非已确认每个站点都允许覆盖匹配内容。目前没有单独的 --network 一次性同步选项。

共享数据文件：

    data/ai-tools.json
    data/ai-tools.php

四、Vue / Vite / Tailwind 开发
---------------------------
安装依赖：

    npm ci

启动带完整示例数据的开发预览：

    npm run dev

默认地址：

    http://127.0.0.1:5173/

生产构建：

    npm run build

开发时监听并重新构建：

    npm run watch

预览生产构建：

    npm run preview

前端入口和目录：
- resources/js/main.js：Vue 启动入口。
- resources/js/App.vue：搜索、分类、主题和页面状态。
- resources/js/components/：头部、账号、侧栏、搜索、卡片和页脚组件。
- resources/css/app.css：Tailwind 与全局样式。
- resources/js/preview-data.js：独立预览数据，仅在 WordPress 未提供数据时加载。
- vite.config.js：构建配置。

编译产物：

    assets/dist/manifest.json
    assets/dist/app.*.js
    assets/dist/app.*.css
    assets/dist/index.html

assets/dist 需要纳入版本控制和发布包。WordPress 通过 inc/vue-app.php 读取 manifest，普通访客不会加载前端源码或 node_modules。

五、登录与账号入口
----------------
主题不新建用户系统，也不保存账号密码。登录、注册、退出和头像均使用 WordPress 现有功能。

- 未登录：显示“登录”，允许注册时同时显示“注册”。
- 已登录：显示头像和用户名，菜单提供个人资料、管理后台和退出登录。
- 注册入口是否显示由 WordPress“设置 → 常规 → 任何人都可以注册”控制。

六、head 自定义 JavaScript
------------------------
在“主题设置 → 添加代码 → head 自定义 js 代码”中填写的内容通过 wp_head 输出在 HTML <head> 内。

可以直接填写 JavaScript：

    console.log('NavHub');

主题会自动添加 script 标签，也可以填写完整标签：

    <script src="https://example.com/script.js" defer></script>

该功能用于管理员自定义代码，不会执行访客提交的内容。旧版本已保存为 &#60;、&#34; 等 HTML 实体的代码会在输出时自动解码，通常不需要重新粘贴。

多站点仅超级管理员可以新增或修改 head/footer 原始代码；单站点需要 unfiltered_html 权限。权限不足的账号保存其他主题设置时会保留原代码，不会清空，也不能注入脚本。footer 自定义代码使用相同的实体兼容处理。

七、新版 Logo
------------
SVG 源文件：
- images/logo-mark.svg：由导航节点组成的独立标志。
- images/logo.svg：浅色背景横向 Logo。
- images/logo-dark.svg：深色背景横向 Logo。

兼容现有主题设置的 PNG：
- images/logo@2x.png
- images/logo_dark@2x.png
- images/logo-collapsed@2x.png
- images/favicon.png
- images/app-ico.png

Vue 首页使用方形标志和动态站点名称，因此仍可在后台替换 Logo。

登录页背景插画：
- images/login.svg：可编辑的节点网络矢量源文件。
- images/login.png：实际加载的 1440×960 背景图，沿用原路径，无需修改后台设置。

八、发布
--------
仓库的 GitHub Actions 会在推送标签时自动打包主题并创建同名 Release：

    git tag v1.0.0
    git push origin v1.0.0

发布包示例：NavHub-v1.0.0.zip。标签应指向包含发布工作流和编译产物的提交。发布 ZIP 排除前端源码、构建依赖、开发文档和 GitHub 配置，但包含 WordPress 运行所需的编译资源。

九、主要 PHP 文件
---------------
- inc/vue-app.php：Vite 资源加载、首页/详情数据桥、登录信息、相关网址和评论数据。
- inc/register.php：前台与后台资源注册；Vue 资源缺失时回退。
- inc/post-type.php：sites、bulletin 和 favorites 内容模型。
- inc/seed.php：WP-CLI 内容导入命令。
- inc/inc.php：全局 WordPress 钩子及 head 自定义代码。
- index.php：Vue 首页挂载点和原 PHP 回退。
- single-sites.php：Vue 详情页挂载点和原 PHP 回退。
- css/admin.css：仅调整 Codestar 字段布局，采用 WordPress 原生后台配色；不覆盖核心菜单、顶栏、按钮、表格和通知样式。
- .github/workflows/release.yml：标签发布工作流。

十、安全说明
------------
不要将 WordPress Cookie、登录凭证、API 密钥或私有配置写入主题文件、数据文件、README 或 Git 提交。主题发布包不包含本地开发服务和用户会话。
