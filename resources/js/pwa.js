if (window.isSecureContext && 'serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch((error) => {
        console.warn('Halaman offline Onigirilin belum tersedia.', error);
    });
}

const banner = document.getElementById('install-banner');
const standalone = window.matchMedia('(display-mode: standalone)');

if (banner && window.isSecureContext && !standalone.matches && !navigator.standalone) {
    setupInstallBanner(banner);
}

function setupInstallBanner(banner) {
    const install = banner.querySelector('#install-app');
    const dismiss = banner.querySelector('#dismiss-install');
    const storageKey = 'onigirilin:install-dismissed';
    let pendingPrompt;

    try {
        if (sessionStorage.getItem(storageKey)) return;
    } catch {
        // Private browsing may block storage. Dismissal still works on this page.
    }

    function hideBanner() {
        banner.hidden = true;
        pendingPrompt = null;
    }

    dismiss.addEventListener('click', () => {
        hideBanner();
        try {
            sessionStorage.setItem(storageKey, '1');
        } catch {
            // The browser may disallow storage even when reading succeeded.
        }
    });

    window.addEventListener('appinstalled', hideBanner);
    standalone.addEventListener('change', () => {
        if (standalone.matches) hideBanner();
    });

    window.addEventListener('beforeinstallprompt', (event) => {
        if (standalone.matches) return;
        event.preventDefault();
        pendingPrompt = event;
        banner.hidden = false;
    });

    install.addEventListener('click', async () => {
        if (!pendingPrompt) return;
        const prompt = pendingPrompt;
        hideBanner();
        try {
            await prompt.prompt();
        } catch (error) {
            console.warn('Gunakan menu instalasi di browser.', error);
        }
    });

    // Safari on iPhone and iPad uses the Share sheet for installation.
    const isiOS = /iPhone|iPad|iPod/.test(navigator.userAgent)
        || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    if (isiOS && /Version\/.*Safari/.test(navigator.userAgent) && !('onbeforeinstallprompt' in window)) {
        install.hidden = true;
        banner.querySelector('#install-description').textContent =
            'Ketuk Bagikan, pilih Tambah ke Layar Utama, lalu ketuk Tambah.';
        banner.hidden = false;
    }
}
