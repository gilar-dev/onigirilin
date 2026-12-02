const productForm = document.querySelector('[data-auto-product-slug]');

if (productForm) {
    const name = productForm.elements.namedItem('name');
    const slug = productForm.elements.namedItem('slug');
    const slugFromName = () => name.value.toLowerCase()
        .replace(/[^\p{L}\p{N}]+/gu, '-')
        .replace(/^-|-$/g, '');

    const syncSlug = () => {
        slug.value = slugFromName();
    }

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
