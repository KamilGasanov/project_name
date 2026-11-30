import { createApp } from 'vue';
import { connectEcho } from './bootstrap';
import App from './components/App.vue';

const mount = document.getElementById('app');
if (mount?.dataset.pusherKey) {
    const echo = connectEcho(mount.dataset.pusherKey, mount.dataset.pusherCluster);
    createApp(App, { echo, showConnection: mount.dataset.showConnection === 'yes' }).mount(mount);
}
