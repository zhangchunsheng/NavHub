import { createApp } from 'vue';
import App from './App.vue';
import '../css/app.css';

async function bootstrap() {
  let config = window.NavHubData;

  if (!config) {
    const module = await import('./preview-data.js');
    config = module.default;
  }

  let component = App;
  if (config?.page === 'site-detail') {
    const module = await import('./SiteDetailApp.vue');
    component = module.default;
  }

  createApp(component, {
    config: config || { site: {}, user: {}, categories: [] },
  }).mount('#app');
}

bootstrap();
