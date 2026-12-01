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
}
