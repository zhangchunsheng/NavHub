import groups from '../../data/ai-tools.json';

const iconService = 'https://t3.gstatic.cn/faviconV2?client=SOCIAL&type=FAVICON&fallback_opts=TYPE,SIZE,URL&size=128&url=';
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

export default {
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
