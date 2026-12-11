const $ = selector => document.querySelector(selector);
const user = $('#name').textContent;
$('#me').textContent = Array.from(user)[0].toUpperCase();
const icons = {
    Messages:'M3 5h18v14H3z M3 6l9 7 9-7',
    Notifications:'M4 17h16l-2-4V9a6 6 0 0 0-12 0v4z M10 20q2 3 4 0',
    Like:'M2 10h4v11H2z M6 11l6-9q3 0 1 7h7q2 0 1 3l-3 9H6z',
    Reply:'M6 18Q-3 7 10 4Q22 2 22 12Q22 20 10 19L4 22Z',
    Share:'M2 20Q3 9 14 8V3L22 11L14 18V13Q8 13 2 20Z'
};
icons.Dislike = icons.Like;
function icon(button, label) {
    button.setAttribute('aria-label', label);
    button.title = label;
    button.innerHTML = '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="' + icons[label] + '"/></svg>';
}
document.querySelectorAll('.icon').forEach(b => icon(b,b.dataset.panel));
const dialog = $('dialog');
const editor = $('textarea');
const search = $('input[type=search]');
function panel(title, message, submit) {
    $('dialog h2').textContent = title;
    $('dialog p').textContent = message;
    editor.form.hidden = !submit;
    editor.value = '';
    editor.form.onsubmit = event => {
        event.preventDefault();
        if (!editor.value.trim()) return;
        submit(editor.value.trim());
        dialog.close();
    };
    dialog.showModal();
}
$('#close').onclick = () => dialog.close();
const messages = {
    Messages:'Your inbox is empty.',
    Notifications:'You’re all caught up.',
    Battlepass:'Season 01 · Level 1 — Forest badge · Level 2 — Summit profile frame',
    'Ranked Leaderboard':'1. Maya Chen · 940 XP  |  2. Leo Park · 820 XP',
    Privacy:'Feed activity stays in this tab and clears when you reload.',
    Terms:'This is a classroom demo. Use sample content only.',
    Post:'This post will appear in your feed until you reload.'
};
document.querySelectorAll('[data-panel]').forEach(b => {
    const title = b.dataset.panel;
    b.onclick = () => panel(title,messages[title],title === 'Post' ? text => {
        search.value = '';
        addPost(user,text);
        search.oninput();
        window.scrollTo(0,0);
    } : null);
});
document.querySelectorAll('#groups button').forEach(b => {
    b.onclick = () => b.textContent = b.textContent === 'Join' ? 'Joined' : 'Join';
});
search.oninput = () => {
    const query = search.value.trim().toLowerCase();
    document.querySelectorAll('article').forEach(post => {
        post.hidden = !post.textContent.toLowerCase().includes(query);
    });
    $('#empty').hidden = !!$('article:not([hidden])');
};
function addPost(author,caption,scene) {
    const post = document.createElement('article');
    post.innerHTML = '<div class="row"><span class="avatar"></span><strong></strong><button aria-label="Post options">•••</button></div><p></p><div class="actions"></div>';
    post.querySelector('span').textContent = Array.from(author)[0].toUpperCase();
    post.querySelector('strong').textContent = author;
    post.querySelector('p').textContent = caption;
    if (scene) {
        const art = document.createElement('div');
        art.className = 'landscape ' + scene;
        art.role = 'img';
        art.setAttribute('aria-label','Illustrated mountain ridges at sunrise');
        post.querySelector('p').before(art);
    }
    post.querySelector('button').onclick = () => panel('Post options','Reporting is unavailable in this local demo.');
    const actions = post.querySelector('.actions');
    for (const label of ['Like','Dislike','Reply','Share']) {
        const button = document.createElement('button');
        icon(button,label);
        actions.append(button);
        if (label === 'Reply') {
            button.onclick = () => panel('Reply','Replies last until reload.',text => {
                const reply = document.createElement('p');
                reply.textContent = user + ': ' + text;
                post.append(reply);
            });
        } else if (label === 'Share') {
            button.onclick = async () => {
                try {
                    await navigator.clipboard.writeText(caption);
                    panel('Share','Caption copied.');
                } catch { panel('Copy caption',caption); }
            };
        } else {
            button.setAttribute('aria-pressed','false');
            button.onclick = () => {
                const selected = button.getAttribute('aria-pressed') === 'true';
                actions.querySelectorAll('[aria-pressed]').forEach(b => b.setAttribute('aria-pressed','false'));
                button.setAttribute('aria-pressed',String(!selected));
            };
        }
    }
    $('#posts').prepend(post);
}
addPost('Leo Park','A little color before the rain.','dusk');
addPost('Maya Chen','Early light on the ridge. Worth the 5 AM start.','dawn');
