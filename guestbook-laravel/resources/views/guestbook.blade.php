<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Bitter</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<style>
    body { 
        font-family: sans-serif; 
        background: #e6ecf0; 
        margin: 0; 
    }

    .container { 
        max-width: 600px; 
        margin: 0 auto; 
        background: white; 
        min-height: 100vh; /* белый фон на всю высоту экрана */
    }

    nav { 
        background: white; 
        padding: 15px; 
        border-bottom: 1px solid #ddd; 
        position: sticky;
        top: 0; 
        z-index: 100;
    }

    .post-form { 
        padding: 20px; 
        border-bottom: 8px solid #e6ecf0; 
    }

    textarea { 
        width: 100%; 
        border: 1px solid #ccd6dd; 
        border-radius: 8px; 
        padding: 10px; 
        resize: none; /* запрещаем растягивать поле мышкой */
        box-sizing: border-box;
    }

    button.send-btn { 
        background: #1da1f2;
        color: white; 
        border: none; 
        padding: 10px 20px; 
        border-radius: 20px; 
        font-weight: bold; 
        cursor: pointer; 
        margin-top: 10px; 
    }

    button.send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .page-title { 
        padding: 15px; 
        border-bottom: 1px solid #eee; 
        font-size: 1.2em; 
        font-weight: bold; 
    }
</style>
</head>
<body>

<div id="app" class="container">
    <nav>
        <a href="/" style="font-weight: bold; text-decoration: none; color: #1da1f2; font-size: 1.5em;">Bitter</a>
        <div style="float: right;">
            <a href="/">Лента</a> | <a href="/user/admin">Мой профиль</a>
        </div>
    </nav>

    <div class="post-form">
        <form @submit.prevent="sendPost">
            <input type="text" v-model="formData.name" placeholder="Автор" 
                   style="width: 100%; margin-bottom: 10px; border: 1px solid #ccd6dd; border-radius: 8px; padding: 10px; box-sizing: border-box;">
        
           <textarea v-model="formData.message" rows="3" placeholder="Что нового?" maxlength="280" required></textarea>
        
            <div style="text-align: right;">
               <button type="submit" class="send-btn" :disabled="loading">
                    <span v-if="loading">...</span>
                    <span v-else>Твитнуть</span>
                </button>
            </div>
        </form>
    </div>

    <div class="page-title">
        {{ ($name ?? '') ? 'Посты пользователя @' . $name : 'Главная лента' }}
    </div>

    <div id="feed">
        <post-item v-for="post in posts" :key="post.id" :message="post">
            <template #actions>
                <button @click="deletePost(post.id)" class="delete-btn">Удалить</button>
            </template>
        </post-item>

        <div v-if="posts.length === 0" style="padding: 20px; text-align: center; color: gray;">
            Сообщений пока нет...
        </div>
    </div> 
</div>

<script>
    const { createApp, ref, onMounted } = Vue; //ждем пока все дерево dom отрисуется на экране- запускаем функцию

    const PostItem = {
        props: ['message'],
        template: `
            <div class="post-card">
                <strong>@@{{ message.name }}</strong>
                <p>@@{{ message.message }}</p>
                <div class="actions">
                    <slot name="actions"></slot>
                </div>
            </div>
        `
    };

    createApp({
        components: {
            'post-item': PostItem
        },
        setup() {
            // передаем переменную из php во Vue безопасно
            const nameFromUrl = "{{ $name ?? 'admin' }}";
            const name = ref("{{ $name ?? '' }}");
            const posts = ref([]);
            const formData = ref({ 
            name: nameFromUrl, //тут значение привяжется к инпуту выше
            message: '' 
            });
            const loading = ref(false);

            const fetchPosts = async () => {
                try {
                    // если имени не то грузим всех через /api/user/admin/posts или создаем роут для всех
                    const url = name.value ? `/api/user/${name.value}/posts` : '/api/user/all/posts';
                    const response = await axios.get(url);
                    posts.value = response.data;
                } catch (e) {
                    console.error("Ошибка загрузки");
                }
            };

            const sendPost = async () => {
                if (!formData.value.message.trim()) return;
                loading.value = true;
                try {
                    const response = await axios.post("/api/posts", formData.value);
                    posts.value.unshift(response.data);
                    formData.value.message = ''; 
                } catch (e) { 
                    alert('Ошибка при сохранении'); 
                } finally { 
                    loading.value = false; 
                }
            };

            const deletePost = async (id) => {
                if (!confirm('Удалить этот твит?')) return;
                try {
                    await axios.delete(`/api/guestbook/${id}`);
                    posts.value = posts.value.filter(p => p.id !== id);
                } catch (e) { 
                    alert('Ошибка при удалении'); 
                }
            };

            onMounted(fetchPosts);

            return { formData, posts, sendPost, deletePost, loading, name };
        }
    }).mount('#app');
</script>
</body>
</html>