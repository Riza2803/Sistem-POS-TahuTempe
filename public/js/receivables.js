function openPayModal(customerId, customerName, remainingDebt) {
    document.getElementById('pay_customer_id').value = customerId;
    document.getElementById('pay-customer-label').textContent =
        customerName + ' | Sisa piutang: Rp ' + Math.round(remainingDebt).toLocaleString('id-ID');
    document.getElementById('pay_amount').value = Math.round(remainingDebt);
    document.getElementById('modal-pay-debt').classList.remove('hidden');
}
