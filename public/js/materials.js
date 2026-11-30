function syncMaterialFields(selectEl) {
    const opt = selectEl.options[selectEl.selectedIndex];
    if (!opt || !opt.value) return;
    document.getElementById('ord_material_name').value = opt.dataset.name || '';
    document.getElementById('ord_unit').value = opt.dataset.unit || 'unit';
    if (opt.dataset.supplier) {
        document.getElementById('ord_supplier').value = opt.dataset.supplier;
    }
    const qty = parseFloat(document.getElementById('ord_qty').value || 1);
    const unitPrice = parseFloat(opt.dataset.price || 0);
    if (unitPrice > 0) {
        document.getElementById('ord_cost').value = Math.round(qty * unitPrice);
    }
}

function openOrderModal(material = null) {
    const modal = document.getElementById('modal-add-order');
    if (!modal) return;
    if (material) {
        const select = document.getElementById('ord_material');
        if (select) {
            select.value = material.id;
            syncMaterialFields(select);
        }
    }
    if (typeof openModalById === 'function') {
        openModalById('modal-add-order');
    } else {
        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
}

function openManageSupplierModal() {
    if (typeof openModalById === 'function') {
        openModalById('modal-manage-supplier');
    } else {
        const modal = document.getElementById('modal-manage-supplier');
        if (modal) {
            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }
}

function resetSupplierForm() {
    const form = document.getElementById('supplier-form');
    if (!form) return;
    form.action = '/bahan-baku/suppliers';
    const methodField = document.getElementById('supplier-method-field');
    if (methodField) methodField.innerHTML = '';
    document.getElementById('supplier_id').value = '';
    document.getElementById('sup_name').value = '';
    document.getElementById('sup_type').value = '';
    document.getElementById('sup_phone').value = '';
    document.getElementById('sup_address').value = '';
    document.getElementById('supplier-form-title').textContent = 'Tambah Supplier Baru';
    document.getElementById('btn-submit-supplier').textContent = 'Simpan Supplier';
    document.getElementById('btn-cancel-edit-supplier').classList.add('hidden');
}

function editSupplier(supplier) {
    if (!supplier) return;
    const form = document.getElementById('supplier-form');
    if (!form) return;
    form.action = '/bahan-baku/suppliers/' + supplier.id;
    const methodField = document.getElementById('supplier-method-field');
    if (methodField) {
        methodField.innerHTML = '<input type="hidden" name="_method" value="PUT">';
    }
    document.getElementById('supplier_id').value = supplier.id;
    document.getElementById('sup_name').value = supplier.name || '';
    document.getElementById('sup_type').value = supplier.material_type || '';
    document.getElementById('sup_phone').value = supplier.phone || '';
    document.getElementById('sup_address').value = supplier.address || '';
    document.getElementById('supplier-form-title').textContent = 'Edit Data Supplier: ' + supplier.name;
    document.getElementById('btn-submit-supplier').textContent = 'Perbarui Supplier';
    document.getElementById('btn-cancel-edit-supplier').classList.remove('hidden');

    // Scroll container to top form
    const container = document.querySelector('#modal-manage-supplier .overflow-y-auto');
    if (container) {
        container.scrollTo({ top: 0, behavior: 'smooth' });
    }
}
