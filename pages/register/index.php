<?php require_once __DIR__ . '/../page-guard.php'; ?>

<div class="container page-container">
    <div style="max-inline-size: 500px; margin: 0 auto; background: var(--white); padding: 40px; border-radius: var(--radius); box-shadow: var(--shadow);">
        <h1 class="page-title" style="text-align: center; border: none;">Đăng Ký</h1>
        
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Họ tên *</label>
                <input type="text" name="name" required
                       style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Email *</label>
                <input type="email" name="email" required
                       style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Số điện thoại</label>
                <input type="tel" name="phone"
                       style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Địa chỉ</label>
                <textarea name="address" rows="2"
                          style="inline-size: 100%; padding: 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);"></textarea>
            </div>
            <div style="margin-block-end: 15px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Mật khẩu *</label>
                <div class="password-field">
                    <input id="register-password" type="password" name="password" required minlength="6"
                           style="inline-size: 100%; padding: 10px 42px 10px 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                    <button type="button" class="password-toggle" data-password-target="register-password"
                            aria-label="Hiện mật khẩu" aria-pressed="false">
                        <i class="far fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <div style="margin-block-end: 20px;">
                <label style="display: block; margin-block-end: 5px; font-weight: 500;">Nhập lại mật khẩu *</label>
                <div class="password-field">
                    <input id="register-password-confirm" type="password" name="confirm_password"
                           data-password-confirm="register-password" required minlength="6"
                           style="inline-size: 100%; padding: 10px 42px 10px 10px; border: 1px solid var(--brown-lighter); border-radius: var(--radius);">
                    <button type="button" class="password-toggle" data-password-target="register-password-confirm"
                            aria-label="Hiện mật khẩu" aria-pressed="false">
                        <i class="far fa-eye" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Đăng ký</button>
        </form>
        
        <p style="text-align: center; margin-block-start: 20px; color: var(--text-light);">
            Đã có tài khoản? <a href="<?php echo base_url('index.php?page=login'); ?>" style="color: var(--brown-primary); font-weight: 500;">Đăng nhập</a>
        </p>
    </div>
</div>
