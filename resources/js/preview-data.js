import groups from '../../data/ai-tools.json';

const iconService = 'https://t3.gstatic.cn/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&size=256&url=';
const logoMark = new URL('../../images/logo-mark.svg', import.meta.url).href;

const categories = groups.map(group => ({
  id: group.slug,
  key: group.slug,
  name: group.name,
  slug: group.slug,
  url: '',
  sites: group.sites.map((site, index) => ({
    id: `${group.slug}-${index}`,
    title: site.title,
    url: site.url,
    description: site.description,
    image: `${iconService}${encodeURIComponent(site.url)}`,
    permalink: '',
  })),
}));

const isDetail = new URLSearchParams(window.location.search).has('site');
const currentSite = categories[0].sites[0];
const detail = {
  locked: false,
  id: 4,
  title: currentSite.title,
  description: currentSite.description,
  content: '<p>ChatGPT 可用于日常问答、资料整理、文本写作和编程辅助。这里展示由 WordPress 正文输出的详情内容，并与首页使用同一套排版和明暗主题。</p><h2>使用场景</h2><ul><li>整理文章大纲并润色文字</li><li>分析文档和总结重点</li><li>解释代码与排查问题</li></ul><p>具体功能以工具官网为准。</p>',
  targetUrl: currentSite.url,
  image: currentSite.image,
  permalink: '#',
  categories: [{ id: 'ai-chat', name: 'AI聊天助手', slug: 'ai-chat', url: '/#category-ai-chat' }],
  qrUrl: `https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=10&data=${encodeURIComponent(currentSite.url)}`,
  qrName: '手机查看',
  editUrl: '',
  related: categories[0].sites.slice(1, 7),
  commentsHtml: '<div id="comments" class="comments-area nh-panel mt-6 px-5 py-6 sm:px-8 sm:py-8"><div class="comment-respond"><h3 class="comment-reply-title">发表评论</h3><form class="comment-form mt-6 space-y-5"><label for="comment">评论内容</label><textarea id="comment" placeholder="分享你的使用体验"></textarea><div class="form-submit"><button class="nh-button" type="button">发表评论</button></div></form></div></div>',
  adRight: '',
  adFooter: '',
};

export default {
  page: isDetail ? 'site-detail' : 'home',
  detail: isDetail ? detail : null,
  site: {
    name: '烙馍网导航',
    tagline: 'AI 工具导航',
    description: '精心筛选实用的 AI 工具，让每一次搜索都更接近答案。',
    homeUrl: '/',
    logoMark: logoMark,
    githubUrl: 'https://github.com/zhangchunsheng/NavHub',
    contributeUrl: '#directory',
  },
  user: {
    loggedIn: !new URLSearchParams(window.location.search).has('logged-out'),
    name: 'Peter',
    email: 'peter@example.com',
    avatar: logoMark,
    profileUrl: '#',
    adminUrl: '#',
    logoutUrl: '#',
    loginUrl: '#',
    registrationUrl: '#',
  },
  themeMode: 'light',
  options: {
    detailsPage: false,
    lazyload: true,
  },
  engines: [
    { id: 'local', name: '站内', url: '', placeholder: '搜索工具名称或功能' },
    { id: 'baidu', name: '百度', url: 'https://www.baidu.com/s?wd=', placeholder: '百度一下' },
    { id: 'google', name: 'Google', url: 'https://www.google.com/search?q=', placeholder: '使用 Google 搜索' },
    { id: 'bing', name: 'Bing', url: 'https://cn.bing.com/search?q=', placeholder: '使用 Bing 搜索' },
    { id: 'perplexity', name: 'AI 搜索', url: 'https://www.perplexity.ai/search?q=', placeholder: '使用 AI 搜索' },
  ],
  categories,
  hotSites: categories[0]?.sites.slice(0, 5) || [],
  bulletins: [
    { id: 1, title: '已更新 8 个分类、64 个常用 AI 工具', url: '#directory', date: '12/23' },
  ],
  footer: {
    year: 2026,
    icp: '京ICP备16044936号-1',
    icpUrl: 'https://beian.miit.gov.cn/',
    police: '',
    policeUrl: '',
  },
};
