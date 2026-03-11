document.addEventListener('DOMContentLoaded', () => {
    const burger = document.querySelector('[data-burger]');
    const nav = document.querySelector('[data-nav]');

    if (burger && nav) {
        burger.addEventListener('click', () => {
            nav.classList.toggle('open');
            burger.classList.toggle('active');
        });
    }

    document.querySelectorAll('.js-like-btn').forEach((button) => {
        const key = button.dataset.likeKey;
        if (!key) {
            return;
        }

        const counter = button.querySelector('span');
        const storageKey = `multiblog-like-${key}`;
        const liked = localStorage.getItem(storageKey) === '1';

        const render = (state) => {
            button.classList.toggle('liked', state);
            if (counter) {
                counter.textContent = state ? '1' : '0';
            }
        };

        render(liked);

        button.addEventListener('click', () => {
            const nextState = localStorage.getItem(storageKey) !== '1';
            localStorage.setItem(storageKey, nextState ? '1' : '0');
            render(nextState);
        });
    });
});
