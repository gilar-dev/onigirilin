import './pwa.js';

const productForm = document.querySelector('[data-auto-product-slug]');
const mobileNav = document.querySelector('#mobile-nav');

if (mobileNav) {
    document.querySelector('#mobile-nav-open').addEventListener('click', () => mobileNav.showModal());
    mobileNav.addEventListener('click', (event) => {
        const outside = event.target === mobileNav && event.clientX < mobileNav.getBoundingClientRect().left;
        if (outside || event.target.closest('a[href]')) {
            mobileNav.close();
        }
    });
    // Close the modal at the desktop breakpoint to release focus and the page scroll lock.
    window.matchMedia('(min-width: 48rem)').addEventListener('change', (event) => {
        if (event.matches && mobileNav.open) mobileNav.close();
    });
}

if (productForm) {
    const name = productForm.elements.namedItem('name');
    const slug = productForm.elements.namedItem('slug');
    // Match ProductRequest's fallback, including non-Latin letters and digits.
    const slugFromName = () => name.value.toLowerCase()
        .replace(/[^\p{L}\p{N}]+/gu, '-')
        .replace(/^-|-$/g, '');

    const syncSlug = () => {
        slug.value = slugFromName();
    };

    name.addEventListener('input', syncSlug);

    const picker = productForm.querySelector('#product-photo');
    const preview = productForm.querySelector('#photo-preview');
    let temporaryUrl;
    picker.addEventListener('change', () => {
        if (temporaryUrl) URL.revokeObjectURL(temporaryUrl);
        const file = picker.files[0];
        temporaryUrl = file && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type)
            && file.size <= 2 * 1024 * 1024 ? URL.createObjectURL(file) : null;
        const source = temporaryUrl || preview.dataset.original;
        preview.hidden = !source;
        if (source) preview.src = source;
        else preview.removeAttribute('src');
    });
}

/**
 * Copy value to clipboard
 */
window.copyToClipboard = (target) => {
    const content = document.getElementById('invitation-url-input');
    window.navigator.clipboard.writeText(content.value);
    target.textContent = 'Disalin';
    target.style.border = 'none';
    target.style.color = '#016630';
    target.style.backgroundColor = '#dcfce7';
}
