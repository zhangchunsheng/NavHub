<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import AppHeader from './components/AppHeader.vue';
import CategorySidebar from './components/CategorySidebar.vue';
import SearchHero from './components/SearchHero.vue';
import SiteSection from './components/SiteSection.vue';
import AppFooter from './components/AppFooter.vue';
import IconBase from './components/IconBase.vue';

const props = defineProps({
  config: { type: Object, required: true },
});

const categoryIcons = {
  'ai-chat': 'chat',
  'ai-writing': 'pen',
  'ai-image': 'image',
  'ai-video': 'video',
  'ai-office': 'briefcase',
  'ai-programming': 'code',
  'ai-audio': 'music',
  'ai-search': 'search',
};

const site = computed(() => ({
  name: 'NavHub',
  description: '',
  homeUrl: '/',
  logoMark: '',
  githubUrl: '',
  contributeUrl: '',
  ...props.config.site,
}));
const user = computed(() => ({ loggedIn: false, loginUrl: '#', ...props.config.user }));
const options = computed(() => ({ detailsPage: false, lazyload: true, ...props.config.options }));
const categories = computed(() => (props.config.categories || []).map((category, index) => {
  const key = String(category.slug || category.id || index);
  return {
    ...category,
    key,
    iconName: categoryIcons[key] || 'folder',
    sites: category.sites || [],
  };
}));
const engines = computed(() => props.config.engines?.length ? props.config.engines : [{ id: 'local', name: '站内', url: '', placeholder: '搜索工具' }]);
const totalTools = computed(() => categories.value.reduce((total, category) => total + category.sites.length, 0));
const allSites = computed(() => categories.value.flatMap(category => category.sites));
const hotSites = computed(() => props.config.hotSites?.length ? props.config.hotSites : allSites.value.slice(0, 5));
const bulletins = computed(() => props.config.bulletins || []);
const footer = computed(() => ({ year: new Date().getFullYear(), ...props.config.footer }));

const query = ref('');
const activeCategory = ref(categories.value[0]?.key || '');
const sidebarOpen = ref(false);
const showBackTop = ref(false);
const theme = ref(props.config.themeMode === 'dark' ? 'dark' : 'light');

try {
  const savedTheme = localStorage.getItem('navhub-theme');
  if (savedTheme === 'dark' || savedTheme === 'light') theme.value = savedTheme;
} catch {}

const applyTheme = () => {
  const dark = theme.value === 'dark';
  document.documentElement.classList.toggle('dark', dark);
  document.querySelector('meta[name="theme-color"]')?.setAttribute('content', dark ? '#101724' : '#ffffff');
};
applyTheme();

watch(theme, value => {
  applyTheme();
  try { localStorage.setItem('navhub-theme', value); } catch {}
});
watch(sidebarOpen, value => {
  document.body.style.overflow = value ? 'hidden' : '';
});

const filteredCategories = computed(() => {
  const term = query.value.trim().toLocaleLowerCase();
  if (!term) return categories.value;
  return categories.value.map(category => ({
    ...category,
    sites: category.sites.filter(site => `${site.title} ${site.description} ${site.url}`.toLocaleLowerCase().includes(term)),
  })).filter(category => category.sites.length);
});
const resultCount = computed(() => filteredCategories.value.reduce((total, category) => total + category.sites.length, 0));

const scrollToDirectory = () => {
  document.getElementById('directory')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};
const navigate = (category) => {
  activeCategory.value = category.key;
  sidebarOpen.value = false;
  query.value = '';
  nextTick(() => {
    document.getElementById(`category-${category.key}`)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
};
const handleSearch = ({ query: value, engine }) => {
  query.value = value;
  if (!engine || engine.id === 'local') {
    nextTick(scrollToDirectory);
    return;
  }
  if (value && engine.url) {
    const opened = window.open(`${engine.url}${encodeURIComponent(value)}`, '_blank', 'noopener,noreferrer');
    if (opened) opened.opener = null;
  }
};
const clearSearch = () => { query.value = ''; };
const backToTop = () => window.scrollTo({ top: 0, behavior: 'smooth' });

let ticking = false;
const updateOnScroll = () => {
  if (ticking) return;
  ticking = true;
  requestAnimationFrame(() => {
    showBackTop.value = window.scrollY > 600;
    if (!query.value) {
      let current = categories.value[0]?.key || '';
      for (const category of categories.value) {
        const section = document.getElementById(`category-${category.key}`);
        if (section && section.getBoundingClientRect().top <= 180) current = category.key;
      }
      activeCategory.value = current;
    }
    ticking = false;
  });
};

onMounted(() => {
  window.addEventListener('scroll', updateOnScroll, { passive: true });
  updateOnScroll();
  nextTick(() => {
    if (window.location.hash.startsWith('#category-')) {
      document.getElementById(window.location.hash.slice(1))?.scrollIntoView({ block: 'start' });
    }
  });
});
onBeforeUnmount(() => {
  window.removeEventListener('scroll', updateOnScroll);
  document.body.style.overflow = '';
});
</script>

<template>
  <div class="navhub-app" :class="{ dark: theme === 'dark' }">
    <a href="#directory" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-nav-blue focus:px-4 focus:py-2 focus:text-white">跳转到工具列表</a>
    <AppHeader
      :site="site"
      :user="user"
      :theme="theme"
      :sidebar-open="sidebarOpen"
      @toggle-theme="theme = theme === 'dark' ? 'light' : 'dark'"
      @toggle-sidebar="sidebarOpen = !sidebarOpen"
    />

    <div class="mx-auto flex max-w-[1600px]">
      <CategorySidebar
        :categories="categories"
        :active-id="activeCategory"
        :open="sidebarOpen"
        @close="sidebarOpen = false"
        @navigate="navigate"
      />

      <main class="min-w-0 flex-1">
        <SearchHero
          v-model="query"
          :site="site"
          :engines="engines"
          :total-tools="totalTools"
          :total-categories="categories.length"
          :hot-sites="hotSites"
          @search="handleSearch"
        />

        <div id="directory" class="scroll-mt-24 px-4 py-8 sm:px-6 sm:py-10 lg:pl-0 lg:pr-8 xl:pr-10">
          <aside v-if="bulletins.length && !query" class="mb-8 flex items-center gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 px-4 py-3 text-sm dark:border-blue-900/60 dark:bg-blue-950/30">
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white text-nav-blue dark:bg-slate-900 dark:text-blue-300"><IconBase name="info" :size="17" /></span>
            <div class="min-w-0 flex-1 truncate">
              <a :href="bulletins[0].url" class="font-medium text-slate-700 hover:text-nav-blue dark:text-slate-200">{{ bulletins[0].title }}</a>
            </div>
            <time v-if="bulletins[0].date" class="shrink-0 text-xs text-slate-400">{{ bulletins[0].date }}</time>
          </aside>

          <div v-if="query" class="mb-6 flex items-center justify-between gap-4 rounded-2xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
            <p class="text-sm text-slate-600 dark:text-slate-300">找到 <strong class="text-nav-blue">{{ resultCount }}</strong> 个与“{{ query }}”相关的工具</p>
            <button type="button" class="shrink-0 text-xs font-medium text-slate-500 hover:text-nav-blue" @click="clearSearch">清除搜索</button>
          </div>

          <div class="space-y-10">
            <SiteSection
              v-for="category in filteredCategories"
              :key="category.key"
              :category="category"
              :sites="category.sites"
              :details-page="options.detailsPage"
              :lazyload="options.lazyload"
            />
          </div>

          <div v-if="!filteredCategories.length" class="rounded-2xl border border-dashed border-slate-300 bg-white/60 px-6 py-16 text-center dark:border-slate-700 dark:bg-slate-900/50">
            <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400 dark:bg-slate-800"><IconBase name="search" :size="23" /></div>
            <h2 class="text-lg font-semibold">{{ query ? '没有找到匹配的工具' : '暂无收录内容' }}</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ query ? '试试更短的关键词，或清除搜索浏览全部工具。' : '内容正在整理中，请稍后再来。' }}</p>
            <button v-if="query" type="button" class="mt-5 rounded-xl bg-nav-blue px-4 py-2.5 text-sm font-semibold text-white hover:bg-nav-blue-dark" @click="clearSearch">浏览全部工具</button>
          </div>
        </div>
      </main>
    </div>

    <AppFooter :site="site" :footer="footer" />

    <Transition name="fade">
      <button
        v-if="showBackTop"
        type="button"
        class="fixed bottom-6 right-5 z-30 flex h-11 w-11 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 shadow-lg hover:text-nav-blue sm:right-8 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300"
        aria-label="返回顶部"
        @click="backToTop"
      >
        <IconBase name="arrowUp" :size="19" />
      </button>
    </Transition>
  </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 160ms ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
