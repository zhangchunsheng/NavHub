<script setup>
import { computed, ref, watch, onBeforeUnmount } from 'vue';
import AppHeader from './components/AppHeader.vue';
import CategorySidebar from './components/CategorySidebar.vue';
import AppFooter from './components/AppFooter.vue';
import SiteCard from './components/SiteCard.vue';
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

const site = computed(() => ({ name: 'NavHub', homeUrl: '/', logoMark: '', githubUrl: '', contributeUrl: '', ...props.config.site }));
const user = computed(() => ({ loggedIn: false, loginUrl: '#', ...props.config.user }));
const options = computed(() => ({ detailsPage: false, lazyload: true, ...props.config.options }));
const detail = computed(() => props.config.detail || { locked: false, title: '', related: [] });
const categories = computed(() => (props.config.categories || []).map((category, index) => {
  const key = String(category.slug || category.id || index);
  return { ...category, key, iconName: categoryIcons[key] || 'folder', sites: category.sites || [] };
}));
const activeCategory = ref(detail.value.categories?.[0]?.slug || categories.value[0]?.key || '');
const footer = computed(() => ({ year: new Date().getFullYear(), ...props.config.footer }));
const related = computed(() => detail.value.related || []);
const imageFailed = ref(false);
const onImageError = () => {
  if (imageFailed.value) return;
  window.setTimeout(() => { imageFailed.value = true; }, 0);
};
const showQr = ref(false);
const sidebarOpen = ref(false);
const theme = ref(props.config.themeMode === 'dark' ? 'dark' : 'light');
const initial = computed(() => (detail.value.title || '?').trim().slice(0, 1).toUpperCase());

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
onBeforeUnmount(() => { document.body.style.overflow = ''; });

const navigate = (category) => {
  sidebarOpen.value = false;
  window.location.href = `${site.value.homeUrl}#category-${category.key}`;
};
</script>

<template>
  <div class="navhub-app" :class="{ dark: theme === 'dark' }">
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

      <main class="min-w-0 flex-1 px-4 py-7 sm:px-6 sm:py-10 lg:pl-0 lg:pr-8 xl:pr-10">
        <div class="max-w-[1200px]">
          <nav class="mb-6 flex items-center gap-2 text-xs text-slate-500 dark:text-slate-400" aria-label="面包屑">
            <a :href="site.homeUrl" class="inline-flex items-center gap-1.5 rounded-md hover:text-nav-blue"><IconBase name="home" :size="14" />首页</a>
            <span aria-hidden="true">/</span>
            <span>网址详情</span>
          </nav>

          <article v-if="detail.locked" class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center dark:border-slate-800 dark:bg-slate-900">
            <div class="mx-auto mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-nav-soft text-nav-blue dark:bg-blue-950/60 dark:text-blue-300"><IconBase name="lock" :size="23" /></div>
            <h1 class="text-xl font-semibold">此内容需登录后查看</h1>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">登录账号后即可查看网址详情和相关内容。</p>
            <a :href="detail.loginUrl" class="mt-6 inline-flex items-center gap-2 rounded-xl bg-nav-blue px-5 py-2.5 text-sm font-semibold text-white hover:bg-nav-blue-dark"><IconBase name="user" :size="17" />立即登录</a>
          </article>

          <template v-else>
            <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-8 dark:border-slate-800 dark:bg-slate-900">
              <div class="lg:flex lg:items-start lg:gap-8">
                <div class="flex h-28 w-28 shrink-0 items-center justify-center overflow-hidden rounded-[26px] border border-slate-200 bg-slate-50 p-5 sm:h-32 sm:w-32 dark:border-slate-700 dark:bg-slate-800">
                  <img v-if="detail.image && !imageFailed" :src="detail.image" :alt="`${detail.title} 图标`" class="h-full w-full object-contain" @error="onImageError">
                  <span v-else class="text-4xl font-bold text-slate-400">{{ initial }}</span>
                </div>

                <div class="mt-6 min-w-0 flex-1 lg:mt-0">
                  <div v-if="detail.categories?.length" class="mb-3 flex flex-wrap gap-2">
                    <a v-for="category in detail.categories" :key="category.id" :href="category.url" class="rounded-lg bg-nav-soft px-2.5 py-1 text-xs font-medium text-nav-blue hover:bg-blue-100 dark:bg-blue-950/60 dark:text-blue-300">{{ category.name }}</a>
                  </div>
                  <h1 class="text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl dark:text-white">{{ detail.title }}</h1>
                  <p v-if="detail.description" class="mt-3 max-w-2xl text-sm leading-7 text-slate-600 sm:text-base dark:text-slate-300">{{ detail.description }}</p>

                  <div class="mt-6 flex flex-wrap items-center gap-3">
                    <a v-if="detail.targetUrl" :href="detail.targetUrl" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center gap-2 rounded-xl bg-nav-blue px-5 text-sm font-semibold text-white transition-colors hover:bg-nav-blue-dark">
                      访问网站<IconBase name="external" :size="16" />
                    </a>
                    <button type="button" class="inline-flex h-11 items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 text-sm font-medium text-slate-600 transition-colors hover:border-nav-blue hover:text-nav-blue dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300" :aria-expanded="showQr" @click="showQr = !showQr">
                      <IconBase name="qrCode" :size="17" />{{ detail.qrName || '手机查看' }}
                    </button>
                    <a v-if="detail.editUrl" :href="detail.editUrl" class="inline-flex h-11 items-center gap-2 rounded-xl px-3 text-sm font-medium text-slate-500 hover:bg-slate-100 hover:text-nav-blue dark:text-slate-400 dark:hover:bg-slate-800"><IconBase name="pen" :size="16" />编辑</a>
                  </div>

                  <div v-if="showQr" class="mt-6 inline-flex flex-col items-center rounded-2xl border border-slate-200 bg-slate-50 p-4 dark:border-slate-700 dark:bg-slate-800">
                    <img :src="detail.qrUrl" :alt="`${detail.title}二维码`" class="h-36 w-36 rounded-lg bg-white object-contain" loading="lazy">
                    <span class="mt-2 text-xs text-slate-500 dark:text-slate-400">使用手机扫码访问</span>
                  </div>
                </div>

                <aside v-if="detail.adRight" class="mt-8 w-full shrink-0 lg:mt-0 lg:w-64" v-html="detail.adRight" />
              </div>

              <div v-if="detail.content" class="site-content mt-8 border-t border-slate-200 pt-8 dark:border-slate-800" v-html="detail.content" />
              <div v-else-if="detail.description" class="site-content mt-8 border-t border-slate-200 pt-8 dark:border-slate-800">
                <p>{{ detail.description }}</p>
              </div>
            </article>

            <section v-if="related.length" class="mt-10" aria-labelledby="related-title">
              <div class="mb-4 flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-nav-soft text-nav-blue dark:bg-blue-950/60 dark:text-blue-300"><IconBase name="compass" :size="19" /></span>
                <h2 id="related-title" class="text-lg font-bold">相关导航</h2>
              </div>
              <div class="grid grid-cols-2 gap-3 xl:grid-cols-3">
                <SiteCard v-for="item in related" :key="item.id" :site="item" :details-page="options.detailsPage" :lazyload="options.lazyload" />
              </div>
            </section>

            <aside v-if="detail.adFooter" class="mt-10" v-html="detail.adFooter" />
            <section v-if="detail.commentsHtml" class="comments-panel mt-10" aria-label="评论" v-html="detail.commentsHtml" />
          </template>
        </div>
      </main>
    </div>

    <AppFooter :site="site" :footer="footer" />
  </div>
</template>
