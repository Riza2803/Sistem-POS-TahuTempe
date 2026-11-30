const cart = [];
const formatRp = (val) => 'Rp ' + Math.round(val).toLocaleString('id-ID');
let lastSavedTransactionId = null;

function addToCart(btn) {
    const id = parseInt(btn.dataset.id, 10);
    const stock = parseInt(btn.dataset.stock, 10);
    const existing = cart.find((i) => i.id === id);
    if (existing) {
        if (existing.quantity < stock) existing.quantity += 1;
    } else {
        cart.push({
            id,
            name: btn.dataset.name,
            price: parseFloat(btn.dataset.price),
            unit: btn.dataset.unit,
            stock,
            quantity: 1,
        });
    }
    renderCart();
}

function updateQty(id, delta) {
    const idx = cart.findIndex((i) => i.id === id);
    if (idx === -1) return;
    cart[idx].quantity += delta;
    if (cart[idx].quantity <= 0) {
        cart.splice(idx, 1);
    } else if (cart[idx].quantity > cart[idx].stock) {
        cart[idx].quantity = cart[idx].stock;
    }
    renderCart();
}

function clearCart() {
    cart.length = 0;
    renderCart();
}

function togglePaymentFields() {
    const type = document.getElementById('pos-payment').value;
    document.getElementById('field-cash').classList.toggle('hidden', type !== 'cash');
    document.getElementById('field-due-date').classList.toggle('hidden', type !== 'piutang');
}

function renderCart() {
    const container = document.getElementById('cart-items');
    if (cart.length === 0) {
        container.innerHTML =
            '<p class="text-sm text-secondary-gray text-center py-6">Belum ada produk dipilih. Klik produk di sebelah kiri untuk menambahkan ke keranjang.</p>';
    } else {
        container.innerHTML = cart
            .map(
                (item) => `
                <div class="flex items-center justify-between gap-2 p-3 rounded-[14px] bg-surface-light/70">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-near-black truncate">${item.name}</p>
                        <p class="text-xs text-secondary-gray number-mono">${formatRp(item.price)} x ${item.quantity}</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" onclick="updateQty(${item.id}, -1)" aria-label="Kurangi jumlah" class="w-8 h-8 rounded-full bg-white border border-border-soft text-near-black font-bold">-</button>
                        <span class="w-7 text-center text-xs font-bold number-mono">${item.quantity}</span>
                        <button type="button" onclick="updateQty(${item.id}, 1)" aria-label="Tambah jumlah" class="w-8 h-8 rounded-full bg-white border border-border-soft text-near-black font-bold">+</button>
                    </div>
                </div>
            `
            )
            .join('');
    }

    const subtotal = cart.reduce((sum, i) => sum + i.price * i.quantity, 0);
    const discount = parseFloat(document.getElementById('pos-discount').value || 0);
    const grandTotal = Math.max(0, subtotal - discount);
    const cash = parseFloat(document.getElementById('pos-cash').value || 0);
    const change = Math.max(0, cash - grandTotal);

    document.getElementById('summary-subtotal').textContent = formatRp(subtotal);
    document.getElementById('summary-total').textContent = formatRp(grandTotal);
    document.getElementById('pos-change').textContent = 'Kembalian: ' + formatRp(change);
}

function openReceiptConfirmModal(tx) {
    lastSavedTransactionId = tx.id;
    const summary = document.getElementById('confirm-receipt-summary');
    const totalText = formatRp(parseFloat(tx.grand_total || 0));
    const changeText =
        parseFloat(tx.change_amount || 0) > 0
            ? ' | Kembalian: ' + formatRp(parseFloat(tx.change_amount))
            : '';
    summary.textContent = 'Nota ' + tx.invoice_no + ' (' + tx.customer_name + ') sebesar ' + totalText + changeText + '.';
    document.getElementById('modal-receipt-confirm').classList.remove('hidden');
    document.getElementById('btn-print-receipt').focus();
}

function finishWithoutPrint() {
    document.getElementById('modal-receipt-confirm').classList.add('hidden');
    window.location.reload();
}

function printSavedReceipt() {
    if (lastSavedTransactionId) {
        window.open('/kasir/nota/' + lastSavedTransactionId, '_blank');
    }
    document.getElementById('modal-receipt-confirm').classList.add('hidden');
    window.location.reload();
}

async function submitCheckout() {
    const errBox = document.getElementById('pos-error');
    errBox.classList.add('hidden');

    if (cart.length === 0) {
        errBox.textContent = 'Tambahkan minimal satu produk ke keranjang sebelum menyimpan transaksi.';
        errBox.classList.remove('hidden');
        return;
    }

    const paymentType = document.getElementById('pos-payment').value;
    const customerId = document.getElementById('pos-customer').value || null;
    if (paymentType === 'piutang' && !customerId) {
        errBox.textContent = 'Pilih pelanggan terlebih dahulu untuk transaksi piutang.';
        errBox.classList.remove('hidden');
        return;
    }

    const btn = document.getElementById('btn-checkout');
    const checkoutUrl = btn.dataset.checkoutUrl || '/kasir/checkout';
    btn.disabled = true;
    btn.textContent = 'Menyimpan transaksi...';

    try {
        const res = await fetch(checkoutUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                items: cart.map((i) => ({ id: i.id, quantity: i.quantity })),
                payment_type: paymentType,
                customer_id: customerId,
                discount: parseFloat(document.getElementById('pos-discount').value || 0),
                cash_amount: parseFloat(document.getElementById('pos-cash').value || 0),
                due_date: document.getElementById('pos-due-date').value || null,
                notes: document.getElementById('pos-notes').value || null,
            }),
        });

        const data = await res.json();
        if (!res.ok || !data.success) {
            throw new Error(data.message || 'Gagal menyimpan transaksi.');
        }

        btn.disabled = false;
        btn.textContent = 'Simpan Transaksi';
        openReceiptConfirmModal(data.transaction);
    } catch (err) {
        errBox.textContent = err.message;
        errBox.classList.remove('hidden');
        btn.disabled = false;
        btn.textContent = 'Simpan Transaksi';
    }
}

(function () {
    let activeCat = 'all';

    function filterProducts() {
        const searchEl = document.getElementById('pos-search');
        const q = (searchEl ? searchEl.value : '').toLowerCase();
        document.querySelectorAll('.product-card').forEach((card) => {
            const matchCat = activeCat === 'all' || card.dataset.category === activeCat;
            const matchQ = card.dataset.name.toLowerCase().includes(q);
            card.classList.toggle('hidden', !(matchCat && matchQ));
        });
    }

    document.querySelectorAll('.cat-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            activeCat = pill.dataset.cat;
            document.querySelectorAll('.cat-pill').forEach((p) => {
                p.classList.remove('bg-near-black', 'text-white');
                p.classList.add('bg-surface-light', 'text-near-black');
            });
            pill.classList.remove('bg-surface-light', 'text-near-black');
            pill.classList.add('bg-near-black', 'text-white');
            filterProducts();
        });
    });

    const searchInput = document.getElementById('pos-search');
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
})();
