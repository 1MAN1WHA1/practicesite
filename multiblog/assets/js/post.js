document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('comment-form');
    const commentsList = document.getElementById('comments-list');
    const status = document.getElementById('comment-status');
    const countNode = document.getElementById('comments-count');

    if (!form || !commentsList) {
        return;
    }

    const escapeHtml = (value) => value
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#039;');

    const setupLikeButton = (button) => {
        if (!button) {
            return;
        }

        const key = button.dataset.likeKey;
        if (!key) {
            return;
        }

        const counter = button.querySelector('span');
        const storageKey = `multiblog-like-${key}`;

        const render = (liked) => {
            button.classList.toggle('liked', liked);
            if (counter) {
                counter.textContent = liked ? '1' : '0';
            }
        };

        render(localStorage.getItem(storageKey) === '1');
        button.addEventListener('click', () => {
            const liked = localStorage.getItem(storageKey) !== '1';
            localStorage.setItem(storageKey, liked ? '1' : '0');
            render(liked);
        });
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (status) {
            status.textContent = 'Отправка...';
        }

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Не удалось добавить комментарий.');
            }

            const comment = data.comment;
            const article = document.createElement('article');
            article.className = 'comment-item';
            article.dataset.commentId = comment.id;
            article.innerHTML = `
                <div class="comment-header">
                    <strong>${escapeHtml(comment.user_name)}</strong>
                    <span>${escapeHtml(comment.created_at)}</span>
                </div>
                <p>${comment.body_html}</p>
                <button class="like-btn like-btn-small js-like-btn" type="button" data-like-key="comment-${comment.id}">
                    ❤ <span>0</span>
                </button>
            `;

            commentsList.prepend(article);
            form.reset();
            if (countNode) {
                countNode.textContent = String(Number(countNode.textContent || '0') + 1);
            }
            if (status) {
                status.textContent = data.message;
            }

            setupLikeButton(article.querySelector('.js-like-btn'));
        } catch (error) {
            if (status) {
                status.textContent = error.message;
            }
        }
    });
});
