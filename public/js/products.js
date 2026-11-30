function previewProductImage(input) {
    const img = document.getElementById('prod-image-preview');
    const placeholder = document.getElementById('prod-image-placeholder');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function openProductModal(product = null) {
    const modal = document.getElementById('modal-product');
    const form = document.getElementById('product-form');
    const methodInput = document.getElementById('product-method');
    const title = document.getElementById('product-modal-title');
    const img = document.getElementById('prod-image-preview');
    const placeholder = document.getElementById('prod-image-placeholder');
    const removeWrap = document.getElementById('remove-image-wrap');
    const removeCheck = document.getElementById('prod_remove_image');

    form.reset();
    if (removeCheck) removeCheck.checked = false;

    if (product) {
        title.textContent = 'Ubah Produk';
        form.action = '/produk/' + product.id;
        methodInput.value = 'PUT';
        document.getElementById('prod_code').value = product.code || '';
        document.getElementById('prod_name').value = product.name || '';
        document.getElementById('prod_category').value = product.category_id || '';
        document.getElementById('prod_unit').value = product.unit || 'bungkus';
        document.getElementById('prod_stock').value = product.stock ?? 0;
        document.getElementById('prod_price').value = Math.round(product.price || 0);
        document.getElementById('prod_cost').value = Math.round(product.cost_price || 0);

        if (product.image_url) {
            img.src = product.image_url;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
            removeWrap.classList.remove('hidden');
        } else {
            img.src = '';
            img.classList.add('hidden');
            placeholder.classList.remove('hidden');
            removeWrap.classList.add('hidden');
        }
    } else {
        title.textContent = 'Tambah Produk Baru';
        form.action = form.dataset.storeUrl || '/produk';
        methodInput.value = 'POST';
        img.src = '';
        img.classList.add('hidden');
        placeholder.classList.remove('hidden');
        removeWrap.classList.add('hidden');
    }
    modal.classList.remove('hidden');
}
