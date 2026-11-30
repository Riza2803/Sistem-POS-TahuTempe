function openCustomerModal(customer = null) {
    const modal = document.getElementById('modal-customer');
    const form = document.getElementById('customer-form');
    const methodInput = document.getElementById('customer-method');
    const title = document.getElementById('customer-modal-title');

    if (customer) {
        title.textContent = 'Ubah Data Pelanggan';
        form.action = '/pelanggan/' + customer.id;
        methodInput.value = 'PUT';
        document.getElementById('cust_name').value = customer.name || '';
        document.getElementById('cust_phone').value = customer.phone || '';
        document.getElementById('cust_limit').value = Math.round(customer.credit_limit || 0);
        document.getElementById('cust_address').value = customer.address || customer.market_name || '';
    } else {
        title.textContent = 'Tambah Pelanggan Baru';
        form.action = form.dataset.storeUrl || '/pelanggan';
        methodInput.value = 'POST';
        form.reset();
    }
    modal.classList.remove('hidden');
}
