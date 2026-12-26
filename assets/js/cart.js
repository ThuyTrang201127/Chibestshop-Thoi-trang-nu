(function () {
    'use strict';

    const DOM = {
        cartForm: document.getElementById('cart-update-form'),
        clearForm: document.getElementById('cart-clear-form'),
        qtyInputs: document.querySelectorAll('.cart-item-quantity input[type="number"]'),
        removeBtns: document.querySelectorAll('.cart-item-remove form button[type="submit"]')
    };

    const FREE_SHIP_THRESHOLD = 500000;

    function init() {
        if (!DOM.cartForm) return;
        bindQuantityEvents();
        bindRemoveEvents();
        bindClearEvent();
        updateFreeShipHint();
    }

    function bindQuantityEvents() {
        DOM.qtyInputs.forEach(function (input) {
            input.addEventListener('change', function () {
                let val = parseInt(this.value);
                if (isNaN(val) || val < 1) val = 1;
                if (val > 99) val = 99;
                this.value = val;
            });
        });
    }

    function bindRemoveEvents() {
        DOM.removeBtns.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                if (!confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')) e.preventDefault();
            });
        });
    }

    function bindClearEvent() {
        if (!DOM.clearForm) return;
        DOM.clearForm.addEventListener('submit', function (e) {
            if (!confirm('Bạn có chắc muốn xóa tất cả sản phẩm khỏi giỏ hàng?')) e.preventDefault();
        });
    }

    function updateFreeShipHint() {
        const freeShipHint = document.querySelector('.free-ship-hint');
        if (!freeShipHint) return;
        const totalEl = document.querySelector('.summary-row.total .total-price');
        if (!totalEl) return;

        const currentTotal = parseInt(totalEl.textContent.replace(/[^\d]/g, '')) || 0;
        if (currentTotal < FREE_SHIP_THRESHOLD) {
            const remaining = FREE_SHIP_THRESHOLD - currentTotal;
            freeShipHint.innerHTML = '<i class="fas fa-truck"></i> Thêm <strong>' + formatPrice(remaining) + '</strong> để được miễn phí vận chuyển!';
        } else {
            freeShipHint.innerHTML = '<i class="fas fa-check-circle" style="color: var(--success, #6B8E23);"></i> <strong>Chúc mừng!</strong> Bạn được miễn phí vận chuyển!';
            freeShipHint.style.color = 'var(--success, #6B8E23)';
        }
    }

    function formatPrice(price) {
        return new Intl.NumberFormat('vi-VN').format(price) + '₫';
    }

    init();
})();