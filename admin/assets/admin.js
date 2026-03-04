// admin.js - Tab switching, language tabs, and AJAX form saving

document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    initLangTabs();
    initForms();
});

// ===== TAB SWITCHING =====
function initTabs() {
    const tabs = document.querySelectorAll('.sidebar__tab');
    const panels = document.querySelectorAll('.tab-panel');

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const target = tab.dataset.tab;

            tabs.forEach(t => t.classList.remove('is-active'));
            panels.forEach(p => p.classList.remove('is-active'));

            tab.classList.add('is-active');
            const panel = document.getElementById('panel-' + target);
            if (panel) panel.classList.add('is-active');
        });
    });
}

// ===== LANGUAGE TABS =====
function initLangTabs() {
    const langs = ['tr', 'en', 'cs', 'sk'];
    const langLabels = {
        tr: { flag: '\u{1F1F9}\u{1F1F7}', name: 'Turkce' },
        en: { flag: '\u{1F1EC}\u{1F1E7}', name: 'English' },
        cs: { flag: '\u{1F1E8}\u{1F1FF}', name: 'Cestina' },
        sk: { flag: '\u{1F1F8}\u{1F1F0}', name: 'Slovencina' }
    };

    // Find all panels that have lang blocks
    document.querySelectorAll('.tab-panel').forEach(panel => {
        const langBlocks = panel.querySelectorAll('.lang-block');
        if (langBlocks.length === 0) return;

        // Create lang tab bar
        const tabBar = document.createElement('div');
        tabBar.className = 'lang-tabs';

        langs.forEach((lang, i) => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'lang-tab' + (i === 0 ? ' is-active' : '');
            btn.innerHTML = '<span class="lang-flag">' + langLabels[lang].flag + '</span>' + langLabels[lang].name;
            btn.dataset.lang = lang;

            btn.addEventListener('click', () => {
                tabBar.querySelectorAll('.lang-tab').forEach(t => t.classList.remove('is-active'));
                btn.classList.add('is-active');

                langBlocks.forEach(block => {
                    block.classList.toggle('is-active', block.dataset.lang === lang);
                });
            });

            tabBar.appendChild(btn);
        });

        // Insert before first lang block
        const firstBlock = langBlocks[0];
        firstBlock.parentNode.insertBefore(tabBar, firstBlock);

        // Show first language by default
        langBlocks[0].classList.add('is-active');
    });
}

// ===== FORM SAVING =====
function initForms() {
    document.querySelectorAll('.admin-form').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const btn = form.querySelector('.btn--save');
            const originalText = btn.textContent;
            btn.textContent = 'Kaydediliyor...';
            btn.disabled = true;

            const type = form.dataset.type;
            const csrf = document.getElementById('csrf_token').value;
            const formData = new FormData(form);

            const payload = {
                type: type,
                csrf: csrf,
                data: {}
            };

            if (type === 'translations') {
                payload.lang = form.dataset.lang;
            }

            formData.forEach((value, key) => {
                payload.data[key] = value;
            });

            try {
                const res = await fetch('/admin/ajax.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });

                const result = await res.json();

                if (result.success) {
                    showToast('Basariyla kaydedildi!');
                } else {
                    showToast(result.error || 'Bir hata olustu.', true);
                }
            } catch (err) {
                showToast('Baglanti hatasi.', true);
            }

            btn.textContent = originalText;
            btn.disabled = false;
        });
    });
}

// ===== TOAST =====
function showToast(message, isError = false) {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast is-visible' + (isError ? ' is-error' : '');

    setTimeout(() => {
        toast.classList.remove('is-visible');
    }, 3000);
}
