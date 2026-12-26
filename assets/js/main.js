document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.password-toggle').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(this.dataset.passwordTarget);
            if (!input) return;

            const isVisible = input.type === 'text';
            input.type = isVisible ? 'password' : 'text';
            this.setAttribute('aria-pressed', String(!isVisible));
            this.setAttribute('aria-label', isVisible ? 'Hiện mật khẩu' : 'Ẩn mật khẩu');
            this.querySelector('i').classList.toggle('fa-eye', isVisible);
            this.querySelector('i').classList.toggle('fa-eye-slash', !isVisible);
        });
    });

    const confirmPassword = document.querySelector('[data-password-confirm]');
    if (confirmPassword) {
        const password = document.getElementById(confirmPassword.dataset.passwordConfirm);
        const validatePasswordMatch = function () {
            confirmPassword.setCustomValidity(
                confirmPassword.value === password.value ? '' : 'Mật khẩu nhập lại không khớp.'
            );
        };

        password.addEventListener('input', validatePasswordMatch);
        confirmPassword.addEventListener('input', validatePasswordMatch);
    }

    // 1. Tự động ẩn thông báo flash sau 4 giây
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function (msg) {
        setTimeout(function () {
            msg.style.transition = 'opacity 0.5s, transform 0.5s';
            msg.style.opacity = '0';
            msg.style.transform = 'translateY(-10px)';
            setTimeout(function () { msg.remove(); }, 500);
        }, 4000);
    });

    // 2. Xác nhận trước khi xóa/thực hiện hành động
    document.querySelectorAll('[data-confirm]').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const message = this.dataset.confirm || 'Bạn có chắc chắn?';
            if (!confirm(message)) e.preventDefault();
        });
    });

    // 3. Đóng modal khi click ra ngoài
    document.querySelectorAll('.modal').forEach(function (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === this) this.style.display = 'none';
        });
    });

    // 4. Xử lý tab trong admin
    const adminTabs = document.querySelectorAll('.admin-tabs .tab-btn');
    adminTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            const tabGroup = this.closest('.admin-container') || document;
            tabGroup.querySelectorAll('.tab-btn').forEach(function (t) { t.classList.remove('active'); });
            tabGroup.querySelectorAll('.tab-content').forEach(function (c) { c.classList.remove('active'); });
            this.classList.add('active');
            const target = tabGroup.querySelector('#tab-' + this.dataset.tab);
            if (target) target.classList.add('active');
        });
    });

    // =====================================================
    // 5. XỬ LÝ WISHLIST BẰNG AJAX (KHÔNG RELOAD TRANG)
    // =====================================================
    document.addEventListener('submit', function (e) {
        const form = e.target instanceof Element ? e.target.closest('.ajax-wishlist-form') : null;
        if (!form) return;

        e.preventDefault(); // ⭐ Ngăn chặn reload trang

        const button = form.querySelector('.btn-wishlist');
        if (!button || button.disabled) return;

        const icon = button.querySelector('i');
        const formData = new FormData(form);

        // Hiệu ứng nhấn nhẹ
        button.style.transform = 'scale(0.9)';
        setTimeout(() => { button.style.transform = ''; }, 150);
        button.disabled = true;

        // Gửi request ngầm đến index.php
        fetch(form.action || window.location.href, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Máy chủ không thể cập nhật yêu thích.');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                if (data.action === 'add') {
                    // Chuyển sang trạng thái ĐÃ thích
                    button.classList.add('active');
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    button.title = 'Bỏ yêu thích';
                    showToast('Đã thêm vào yêu thích!', 'success');
                } else {
                    // Chuyển sang trạng thái CHƯA thích
                    button.classList.remove('active');
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    button.title = 'Thêm vào yêu thích';
                    showToast('Đã bỏ yêu thích!', 'info');
                }
                updateWishlistCount(data.wishlist_count);
            } else {
                if (data.require_login) {
                    showToast('Vui lòng đăng nhập để sử dụng tính năng này!', 'warning');
                    setTimeout(() => { window.location.href = data.login_url; }, 1500);
                } else {
                    showToast(data.message || 'Có lỗi xảy ra!', 'error');
                }
            }
        })
        .catch(error => {
            console.error('Lỗi AJAX:', error);
            showToast('Lỗi kết nối máy chủ!', 'error');
        })
        .finally(() => {
            button.disabled = false;
        });
    });

    console.log('%c ChiBestShop JS Loaded ', 'background: #4A2E25; color: #fff; padding: 5px 10px; border-radius: 3px;');
});

// ===== CÁC HÀM TIỆN ÍCH =====

function updateWishlistCount(count) {
    if (!Number.isInteger(Number(count))) return;

    const wishlistLink = document.querySelector('.wishlist-link');
    if (wishlistLink) {
        let badge = wishlistLink.querySelector('.wishlist-count');
        if (count > 0) {
            if (!badge) {
                badge = document.createElement('span');
                badge.className = 'wishlist-count';
                wishlistLink.appendChild(badge);
            }
            badge.textContent = count;
        } else if (badge) {
            badge.remove();
        }
    }

    document.querySelectorAll('.account-wishlist-count').forEach(function (element) {
        element.textContent = count;
    });
}

function formatPrice(price) {
    return new Intl.NumberFormat('vi-VN').format(price) + '₫';
}

function showLoading(message = 'Đang xử lý...') {
    const overlay = document.createElement('div');
    overlay.id = 'loading-overlay';
    overlay.innerHTML = '<div style="background:#fff;padding:30px;border-radius:8px;text-align:center;"><i class="fas fa-spinner fa-spin" style="font-size:30px;color:#4A2E25;"></i><p style="margin-block-start:10px;color:#29221E;">' + message + '</p></div>';
    overlay.style.cssText = 'position:fixed;inset-block-start:0;inset-inline-start:0;inline-size:100%;block-size:100%;background:rgba(43,30,25,0.5);z-index:99999;display:flex;align-items:center;justify-content:center;';
    document.body.appendChild(overlay);
}

function hideLoading() {
    const overlay = document.getElementById('loading-overlay');
    if (overlay) overlay.remove();
}

// Hàm hiển thị thông báo nhỏ (Toast) - Đã nâng cấp hỗ trợ nhiều loại
function showToast(message, type = 'success') {
    // Xóa toast cũ nếu có
    const oldToast = document.querySelector('.custom-toast');
    if (oldToast) oldToast.remove();

    const toast = document.createElement('div');
    toast.className = 'custom-toast';
    
    let iconClass = 'fa-check-circle';
    let bgColor = '#6B8E23'; // success

    if (type === 'error') {
        iconClass = 'fa-times-circle';
        bgColor = '#C62828';
    } else if (type === 'warning') {
        iconClass = 'fa-exclamation-triangle';
        bgColor = '#F57C00';
    } else if (type === 'info') {
        iconClass = 'fa-info-circle';
        bgColor = '#4A2E25';
    }

    toast.innerHTML = `<i class="fas ${iconClass}"></i> <span>${message}</span>`;
    toast.style.cssText = `
        position: fixed; inset-block-end: 30px; inset-inline-end: 30px; 
        background: ${bgColor}; color: white; 
        padding: 12px 20px; border-radius: 8px; 
        box-shadow: 0 4px 12px rgba(0,0,0,0.15); 
        display: flex; align-items: center; gap: 10px; 
        font-size: 14px; font-weight: 500; z-index: 9999;
        animation: slideInUp 0.3s ease forwards;
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOutDown 0.3s ease forwards';
        setTimeout(() => toast.remove(), 300);
    }, 2500);
}

// Thêm CSS animation cho toast vào head
if (!document.getElementById('toast-animation-style')) {
    const style = document.createElement('style');
    style.id = 'toast-animation-style';
    style.textContent = `
        @keyframes slideInUp { from { transform: translateY(100%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes slideOutDown { from { transform: translateY(0); opacity: 1; } to { transform: translateY(100%); opacity: 0; } }
    `;
    document.head.appendChild(style);
}