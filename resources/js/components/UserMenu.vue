<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import IconBase from './IconBase.vue';

const props = defineProps({
  user: { type: Object, required: true },
});

const open = ref(false);
const root = ref(null);

const close = () => { open.value = false; };
const onDocumentClick = (event) => {
  if (open.value && root.value && !root.value.contains(event.target)) close();
};
const onEscape = (event) => {
  if (event.key === 'Escape') close();
};

onMounted(() => {
  document.addEventListener('click', onDocumentClick);
  document.addEventListener('keydown', onEscape);
});
onBeforeUnmount(() => {
  document.removeEventListener('click', onDocumentClick);
  document.removeEventListener('keydown', onEscape);
});
</script>

<template>
  <div ref="root" class="relative flex items-center gap-2">
    <template v-if="!props.user.loggedIn">
      <a
        v-if="props.user.registrationUrl"
        :href="props.user.registrationUrl"
        class="hidden rounded-lg px-3 py-2 text-sm font-medium text-slate-600 transition-colors hover:bg-slate-100 hover:text-nav-blue sm:block dark:text-slate-300 dark:hover:bg-slate-800"
      >注册</a>
      <a
        :href="props.user.loginUrl"
        class="inline-flex h-10 items-center gap-2 rounded-xl bg-nav-blue px-3.5 text-sm font-semibold text-white transition-colors hover:bg-nav-blue-dark sm:px-4"
      >
        <IconBase name="user" :size="17" />
        <span>登录</span>
      </a>
    </template>

    <template v-else>
      <button
        type="button"
        class="flex h-11 items-center gap-2 rounded-xl px-1.5 text-left transition-colors hover:bg-slate-100 sm:px-2 dark:hover:bg-slate-800"
        :aria-expanded="open"
        aria-haspopup="menu"
        aria-label="打开账号菜单"
        @click.stop="open = !open"
      >
        <img
          v-if="props.user.avatar"
          :src="props.user.avatar"
          :alt="`${props.user.name}的头像`"
          class="h-8 w-8 rounded-full border border-slate-200 object-cover dark:border-slate-700"
        >
        <span v-else class="flex h-8 w-8 items-center justify-center rounded-full bg-nav-soft text-nav-blue dark:bg-slate-700 dark:text-blue-300">
          <IconBase name="user" :size="17" />
        </span>
        <span class="hidden max-w-28 truncate text-sm font-medium sm:block">{{ props.user.name }}</span>
        <IconBase name="chevronDown" :size="14" class="hidden text-slate-400 sm:block" />
      </button>

      <Transition name="fade">
        <div
          v-if="open"
          role="menu"
          class="absolute right-0 top-[calc(100%+8px)] z-50 w-60 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl dark:border-slate-700 dark:bg-slate-900"
        >
          <div class="border-b border-slate-100 px-4 py-3 dark:border-slate-800">
            <p class="truncate text-sm font-semibold">{{ props.user.name }}</p>
            <p v-if="props.user.email" class="mt-0.5 truncate text-xs text-slate-500 dark:text-slate-400">{{ props.user.email }}</p>
          </div>
          <div class="p-2">
            <a :href="props.user.profileUrl" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" @click="close">
              <IconBase name="user" :size="17" />个人资料
            </a>
            <a v-if="props.user.adminUrl" :href="props.user.adminUrl" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800" @click="close">
              <IconBase name="dashboard" :size="17" />管理后台
            </a>
          </div>
          <div class="border-t border-slate-100 p-2 dark:border-slate-800">
            <a :href="props.user.logoutUrl" role="menuitem" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm text-red-600 hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/30" @click="close">
              <IconBase name="logout" :size="17" />退出登录
            </a>
          </div>
        </div>
      </Transition>
    </template>
  </div>
</template>

<style scoped>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 150ms ease, transform 150ms ease;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
  transform: translateY(-4px);
}
</style>
