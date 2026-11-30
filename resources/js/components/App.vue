<template>
    <p v-if="showConnection" class="connection" role="status">
        {{ connectionMessage }}
    </p>
    <Teleport to="body">
        <aside v-if="article" class="article-notification" role="status">
            <h2>Добавлена новая статья</h2>
            <p><a :href="article.url">{{ article.title }}</a></p>
            <button type="button" @click="article = null">Закрыть</button>
        </aside>
    </Teleport>
</template>

<script setup>
import { onMounted, onUnmounted, ref } from 'vue';

const props = defineProps({
    echo: { type: Object, required: true },
    showConnection: Boolean,
});
const article = ref(null);
const connecting = 'Подключение к уведомлениям…';
const connectionMessage = ref(connecting);
let removeConnectionListener;

onMounted(() => {
    removeConnectionListener = props.echo.connector.onConnectionChange((state) => {
        if (state !== 'connected') {
            connectionMessage.value = state === 'connecting' ? connecting : 'Подключение к уведомлениям потеряно.';
        }
    });
    props.echo.channel('articles')
        .subscribed(() => { connectionMessage.value = 'Уведомления подключены.'; })
        .error(() => { connectionMessage.value = 'Не удалось подписаться на уведомления.'; })
        .listen('.article.published', ({ article: published }) => { article.value = published; });
});

onUnmounted(() => {
    removeConnectionListener?.();
    props.echo.leave('articles');
    props.echo.disconnect();
});
</script>

<style scoped>
.article-notification {
    position: fixed;
    right: 1rem;
    bottom: 1rem;
    z-index: 10;
    width: min(26rem, calc(100% - 2rem));
    padding: 1.5rem;
    border: 1px solid #dae3ed;
    border-radius: 1rem;
    background: #fff;
    color: #17263b;
    box-shadow: 0 12px 32px #17263b38;
}
.connection { margin-top: 1rem; color: #475569; }
h2 { margin: 0; line-height: 1.25; }
a { color: #243d83; overflow-wrap: anywhere; }
button {
    padding: .55rem .9rem;
    border: 0;
    border-radius: .4rem;
    background: #17263b;
    color: #fff;
    font: inherit;
    cursor: pointer;
}
</style>
