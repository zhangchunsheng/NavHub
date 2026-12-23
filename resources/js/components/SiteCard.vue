<script setup>
import { computed, ref } from 'vue';
import IconBase from './IconBase.vue';

const props = defineProps({
  site: { type: Object, required: true },
  detailsPage: { type: Boolean, default: false },
  lazyload: { type: Boolean, default: true },
});

const imageFailed = ref(false);
const onImageError = () => {
  if (imageFailed.value) return;
  window.setTimeout(() => { imageFailed.value = true; }, 0);
};
const showImage = computed(() => props.site.image && !imageFailed.value);
const href = computed(() => props.detailsPage && props.site.permalink ? props.site.permalink : props.site.url);
const isExternal = computed(() => !(props.detailsPage && props.site.permalink));
const initial = computed(() => (props.site.title || '?').trim().slice(0, 1).toUpperCase());
</script>

<template>
  <a
    :href="href"
    :target="isExternal ? '_blank' : null"
    :rel="isExternal ? 'noopener noreferrer' : null"
    class="group relative flex min-h-[104px] items-center gap-3 overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-3.5 transition-[border-color,box-shadow] duration-200 hover:border-blue-300 hover:shadow-[0_8px_24px_rgba(36,55,86,0.07)] sm:min-h-[96px] sm:p-4 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-blue-700"
  >
    <div class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-slate-100 text-base font-bold text-slate-500 sm:h-12 sm:w-12 dark:bg-slate-800 dark:text-slate-300">
      <img
        v-if="showImage"
        :src="props.site.image"
        :alt="`${props.site.title} 图标`"
        class="h-full w-full object-cover"
        :loading="props.lazyload ? 'lazy' : 'eager'"
        @error="onImageError"
      >
      <span v-else>{{ initial }}</span>
    </div>
    <div class="min-w-0 flex-1">
      <h3 class="truncate pr-3 text-sm font-semibold leading-6 text-slate-800 transition-colors group-hover:text-nav-blue dark:text-slate-100">
        {{ props.site.title }}
      </h3>
      <p class="mt-1 line-clamp-2 text-xs leading-5 text-slate-500 dark:text-slate-400">{{ props.site.description || '查看工具详情' }}</p>
    </div>
    <IconBase
      :name="isExternal ? 'external' : 'arrowRight'"
      :size="14"
      class="absolute right-3 top-3 text-slate-300 opacity-0 transition-opacity group-hover:opacity-100 dark:text-slate-600"
    />
  </a>
</template>
