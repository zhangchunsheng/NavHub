<script setup>
import IconBase from './IconBase.vue';
import UserMenu from './UserMenu.vue';

const props = defineProps({
  site: { type: Object, required: true },
  user: { type: Object, required: true },
  theme: { type: String, required: true },
  sidebarOpen: { type: Boolean, default: false },
});

defineEmits(['toggle-theme', 'toggle-sidebar']);
</script>

<template>
  <header class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 backdrop-blur-xl dark:border-slate-800 dark:bg-slate-950/90">
    <div class="mx-auto flex h-[72px] max-w-[1600px] items-center gap-3 px-4 sm:px-6 lg:px-8">
      <button
        type="button"
        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100 lg:hidden dark:text-slate-300 dark:hover:bg-slate-800"
        :aria-label="props.sidebarOpen ? '关闭分类导航' : '打开分类导航'"
        :aria-expanded="props.sidebarOpen"
        @click="$emit('toggle-sidebar')"
      >
        <IconBase :name="props.sidebarOpen ? 'close' : 'menu'" />
      </button>

      <a :href="props.site.homeUrl" class="flex min-w-0 items-center gap-3" aria-label="返回首页">
        <img :src="props.site.logoMark" alt="" class="h-10 w-10 shrink-0 rounded-[14px]">
        <span class="min-w-0">
          <span class="block truncate text-[17px] font-bold tracking-tight">{{ props.site.name }}</span>
          <span class="hidden text-[11px] text-slate-500 sm:block dark:text-slate-400">{{ props.site.tagline || 'AI 工具导航' }}</span>
        </span>
      </a>

      <nav class="ml-6 hidden items-center gap-1 lg:flex" aria-label="主导航">
        <a :href="props.site.homeUrl" class="rounded-lg px-3 py-2 text-sm font-medium text-nav-blue">首页</a>
        <a href="#directory" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-nav-blue dark:text-slate-300 dark:hover:bg-slate-800">工具导航</a>
        <a v-if="props.site.contributeUrl" :href="props.site.contributeUrl" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-nav-blue dark:text-slate-300 dark:hover:bg-slate-800">提交收录</a>
      </nav>

      <div class="ml-auto flex shrink-0 items-center gap-1.5 sm:gap-2">
        <a
          v-if="props.site.githubUrl"
          :href="props.site.githubUrl"
          target="_blank"
          rel="noopener noreferrer"
          class="hidden h-10 w-10 items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 hover:text-nav-blue sm:flex dark:text-slate-400 dark:hover:bg-slate-800"
          aria-label="在 GitHub 查看 NavHub"
        >
          <IconBase name="github" :size="19" />
        </a>
        <button
          type="button"
          class="flex h-10 w-10 items-center justify-center rounded-xl text-slate-500 transition-colors hover:bg-slate-100 hover:text-nav-blue dark:text-slate-400 dark:hover:bg-slate-800"
          :aria-label="props.theme === 'dark' ? '切换到亮色模式' : '切换到暗色模式'"
          @click="$emit('toggle-theme')"
        >
          <IconBase :name="props.theme === 'dark' ? 'sun' : 'moon'" :size="19" />
        </button>
        <div class="mx-1 hidden h-6 w-px bg-slate-200 sm:block dark:bg-slate-700" />
        <UserMenu :user="props.user" />
      </div>
    </div>
  </header>
</template>
