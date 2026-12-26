(function () {
    'use strict';

    const variantForm = document.getElementById('variant-form');
    if (!variantForm) return;

    let state = {
        selectedSizeId: null,
        selectedColorId: null,
        selectedVariant: null,
        allVariants: [],
        basePrice: 0
    };

    const DOM = {
        sizeOptions: document.getElementById('size-options'),
        colorOptions: document.getElementById('color-options'),
        variantIdInput: document.getElementById('selected_variant_id'),
        qtyInput: document.getElementById('qty'),
        stockInfo: document.getElementById('stock-info'),
        btnAddCart: document.getElementById('btn-add-cart'),
        btnBuyNow: document.getElementById('btn-buy-now')
    };
    const hideSize = variantForm.dataset.hideSize === 'true';

    function init() {
        const variantsData = document.getElementById('variants-data');
        if (variantsData) {
            try {
                state.allVariants = JSON.parse(variantsData.textContent).map(function (variant) {
                    return {
                        ...variant,
                        id: Number(variant.id),
                        size_id: Number(variant.size_id),
                        color_id: Number(variant.color_id),
                        stock: Number(variant.stock),
                        status: Number(variant.status)
                    };
                });
            } catch (e) {
                state.allVariants = [];
            }
        }

        const priceEl = document.querySelector('.product-price-detail .current-price');
        if (priceEl) {
            const priceText = priceEl.textContent.replace(/[^\d]/g, '');
            state.basePrice = parseInt(priceText) || 0;
        }

        bindSizeEvents();
        bindQuantityEvents();
        bindFormEvents();

        if (hideSize) {
            const defaultSizeId = Number(variantForm.dataset.defaultSizeId);
            if (defaultSizeId) {
                state.selectedSizeId = defaultSizeId;
                const defaultSizeButton = DOM.sizeOptions && DOM.sizeOptions.querySelector('[data-size-id="' + defaultSizeId + '"]');
                if (defaultSizeButton) defaultSizeButton.classList.add('active');
                loadColorsForSize(defaultSizeId);
            } else if (DOM.colorOptions) {
                DOM.colorOptions.textContent = 'Sản phẩm hiện đã hết hàng.';
            }
        }
    }

    function bindSizeEvents() {
        if (!DOM.sizeOptions) return;
        DOM.sizeOptions.addEventListener('click', function (e) {
            const btn = e.target.closest('.size-btn');
            if (!btn || btn.disabled) return;

            DOM.sizeOptions.querySelectorAll('.size-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            state.selectedSizeId = parseInt(btn.dataset.sizeId);
            state.selectedColorId = null;
            state.selectedVariant = null;

            loadColorsForSize(state.selectedSizeId);
            updateUI();
        });
    }

    function loadColorsForSize(sizeId) {
        if (!DOM.colorOptions) return;

        const availableVariants = state.allVariants.filter(function (v) {
            return v.size_id === sizeId && v.stock > 0 && v.status === 1;
        });

        if (availableVariants.length === 0) {
            DOM.colorOptions.innerHTML = '<p style="color: var(--danger, #C62828); font-size: 13px;"><i class="fas fa-exclamation-circle"></i> ' + (hideSize ? 'Sản phẩm hiện đã hết hàng.' : 'Size này đã hết hàng') + '</p>';
            return;
        }

        const colorMap = {};
        availableVariants.forEach(function (v) {
            if (!colorMap[v.color_id]) {
                colorMap[v.color_id] = { id: v.color_id, name: v.color_name, hex: v.hex_code, totalStock: 0, variants: [] };
            }
            colorMap[v.color_id].totalStock += v.stock;
            colorMap[v.color_id].variants.push(v);
        });

        const colors = Object.values(colorMap);
        DOM.colorOptions.replaceChildren();

        colors.forEach(function (color) {
            const button = document.createElement('button');
            button.type = 'button';
            button.className = 'color-swatch color-btn';
            button.dataset.colorId = color.id;
            button.dataset.colorName = color.name;
            button.title = color.name + ' (Còn: ' + color.totalStock + ')';
            button.style.backgroundColor = color.hex;
            if (color.hex.toLowerCase() === '#ffffff') button.style.border = '2px solid #ddd';
            button.setAttribute('aria-label', color.name);

            button.addEventListener('click', function () {
                DOM.colorOptions.querySelectorAll('.color-btn').forEach(function (otherButton) {
                    otherButton.classList.remove('active');
                });
                button.classList.add('active');

                state.selectedColorId = Number(button.dataset.colorId);
                state.selectedVariant = state.allVariants.find(function (variant) {
                    return variant.size_id === state.selectedSizeId && variant.color_id === state.selectedColorId;
                }) || null;
                updateUI();
            });

            DOM.colorOptions.appendChild(button);
        });
    }

    function updateUI() {
        if (DOM.variantIdInput) DOM.variantIdInput.value = state.selectedVariant ? state.selectedVariant.id : '';

        const canAdd = state.selectedVariant !== null && state.selectedVariant.stock > 0;
        if (DOM.btnAddCart) DOM.btnAddCart.disabled = !canAdd;
        if (DOM.btnBuyNow) DOM.btnBuyNow.disabled = !canAdd;

        if (DOM.stockInfo) {
            if (state.selectedVariant) {
                const v = state.selectedVariant;
                DOM.stockInfo.innerHTML = '<i class="fas fa-box"></i> Còn <strong>' + v.stock + '</strong> sản phẩm | SKU: <code>' + (v.sku || '-') + '</code>';
                DOM.stockInfo.style.color = v.stock < 20 ? 'var(--danger, #C62828)' : 'var(--text-light, #8D6E63)';
            } else {
                DOM.stockInfo.textContent = '';
            }
        }

        if (DOM.qtyInput) {
            if (state.selectedVariant) {
                DOM.qtyInput.max = state.selectedVariant.stock;
                if (parseInt(DOM.qtyInput.value) > state.selectedVariant.stock) DOM.qtyInput.value = state.selectedVariant.stock;
            } else {
                DOM.qtyInput.max = 99;
            }
        }
    }

    function bindQuantityEvents() {
        const minusBtn = document.querySelector('.qty-btn.minus');
        const plusBtn = document.querySelector('.qty-btn.plus');

        if (minusBtn) minusBtn.addEventListener('click', function () {
            if (!DOM.qtyInput) return;
            const quantity = parseInt(DOM.qtyInput.value, 10) || 1;
            DOM.qtyInput.value = Math.max(1, quantity - 1);
        });

        if (plusBtn) plusBtn.addEventListener('click', function () {
            if (!DOM.qtyInput) return;
            const quantity = parseInt(DOM.qtyInput.value, 10) || 1;
            const max = parseInt(DOM.qtyInput.max, 10) || 99;
            DOM.qtyInput.value = Math.min(max, quantity + 1);
        });

        if (DOM.qtyInput) {
            DOM.qtyInput.addEventListener('change', function () {
                let val = parseInt(this.value);
                const max = parseInt(this.max) || 99;
                if (isNaN(val) || val < 1) val = 1;
                if (val > max) { val = max; showToast('Chỉ còn ' + max + ' sản phẩm!', 'warning'); }
                this.value = val;
            });
        }
    }

    function bindFormEvents() {
        if (!variantForm) return;

        variantForm.addEventListener('submit', function (e) {
            if (!state.selectedVariant) {
                e.preventDefault();
                showToast(hideSize ? 'Vui lòng chọn màu!' : 'Vui lòng chọn size và màu!', 'warning');
                return false;
            }

            e.preventDefault();
            const submitButton = DOM.btnAddCart;
            if (!submitButton || submitButton.disabled) return;

            submitButton.disabled = true;
            fetch(variantForm.getAttribute('action'), {
                method: 'POST',
                body: new FormData(variantForm),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
                .then(function (response) {
                    if (!response.ok) throw new Error('Không thể thêm sản phẩm vào giỏ hàng.');
                    return response.json();
                })
                .then(function (data) {
                    if (!data.success) {
                        showToast(data.message || 'Không thể thêm sản phẩm vào giỏ hàng!', 'error');
                        return;
                    }

                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) cartCount.textContent = data.cart_count;
                    showToast(data.message || 'Đã thêm vào giỏ hàng!', 'success');
                })
                .catch(function (error) {
                    console.error('Lỗi thêm giỏ hàng:', error);
                    showToast('Lỗi kết nối máy chủ!', 'error');
                })
                .finally(function () {
                    submitButton.disabled = false;
                });
        });

        if (DOM.btnBuyNow) {
            DOM.btnBuyNow.addEventListener('click', function () {
                if (!state.selectedVariant) { showToast(hideSize ? 'Vui lòng chọn màu!' : 'Vui lòng chọn size và màu!', 'warning'); return; }
                let buyNowInput = variantForm.querySelector('input[name="buy_now"]');
                if (!buyNowInput) {
                    buyNowInput = document.createElement('input');
                    buyNowInput.type = 'hidden';
                    buyNowInput.name = 'buy_now';
                    buyNowInput.value = '1';
                    variantForm.appendChild(buyNowInput);
                }
                variantForm.submit();
            });
        }
    }

    init();
})();