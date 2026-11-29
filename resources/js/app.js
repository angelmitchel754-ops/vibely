

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const refreshLikes = async () => {
    await Promise.all(Array.from(document.querySelectorAll('[data-like-status]'), async (card) => {
        const response = await fetch(card.dataset.likeStatus, {
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error(`Could not refresh likes (${response.status}).`);
        }
        const status = await response.json();
        const button = card.querySelector('.like-button');
        if (button) {
            button.setAttribute('aria-pressed', String(status.liked));
            button.querySelector('.like-count').textContent = status.likes_count;
        }
    }));
};

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('.like-form');
    if (!form) return;

    event.preventDefault();
    const response = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json' },
    });
    if (!response.ok) {
        throw new Error(`Could not update like (${response.status}).`);
    }
    const result = await response.json();
    const button = form.querySelector('.like-button');
    button.setAttribute('aria-pressed', String(result.liked));
    button.querySelector('.like-count').textContent = result.likes_count;
});

const chat = document.querySelector('[data-chat]');
if (chat) {
    const feed = chat.querySelector('[data-chat-messages]');
    const currentUserId = Number(chat.dataset.currentUser);
    const form = chat.querySelector('[data-message-form]');
    const input = form.querySelector('input[name="content"]');

    const appendMessage = (message) => {
        if (feed.querySelector(`[data-message-id="${message.id}"]`)) return;
        const row = document.createElement('div');
        row.dataset.messageId = message.id;
        row.className = `flex ${Number(message.sender_id) === currentUserId ? 'justify-end' : 'justify-start'}`;
        const bubble = document.createElement('p');
        bubble.className = `max-w-[80%] whitespace-pre-wrap rounded-2xl px-4 py-2 text-sm ${Number(message.sender_id) === currentUserId ? 'bg-fuchsia-600 text-white' : 'bg-slate-100 text-slate-800'}`;
        bubble.textContent = message.content;
        row.append(bubble);
        feed.append(row);
        feed.scrollTop = feed.scrollHeight;
    };

    const latestMessageId = () => Math.max(0, ...Array.from(feed.querySelectorAll('[data-message-id]'), (row) => Number(row.dataset.messageId)));

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!input.value.trim()) return;

        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' },
        });
        if (!response.ok) {
            throw new Error(`Could not send message (${response.status}).`);
        }
        appendMessage(await response.json());
        input.value = '';
    });

    const refreshMessages = async () => {
        const url = new URL(chat.dataset.updatesUrl, window.location.origin);
        url.searchParams.set('after', latestMessageId());
        const response = await fetch(url, { headers: { Accept: 'application/json' } });
        if (!response.ok) {
            throw new Error(`Could not refresh messages (${response.status}).`);
        }
        for (const message of await response.json()) appendMessage(message);
    };

    feed.scrollTop = feed.scrollHeight;
    window.setInterval(() => refreshMessages().catch((error) => console.error(error)), 3000);
}
