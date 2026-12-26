<?php require_once dirname(__DIR__, 2) . '/page-guard.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>?v=<?php echo filemtime(BASE_PATH . '/assets/css/style.css'); ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: linear-gradient(135deg, #2B1E19 0%, #4A2E25 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-box { background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.3); width: 100%; max-width: 420px; }
        .login-box h1 { text-align: center; color: #000000; margin-bottom: 5px; font-weight: 400; }
        .login-box .subtitle { text-align: center; color: #000000; margin-bottom: 30px; font-size: 14px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; margin-bottom: 6px; color: #000000; font-weight: 500; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #E5D5C9; border-radius: 6px; font-size: 14px; outline: none; transition: border-color 0.3s; box-sizing: border-box; }
        .form-group input:focus { border-color: #4A2E25; }
        .btn-login { width: 100%; padding: 12px; background: #4A2E25; color: #fff; border: none; border-radius: 6px; font-size: 15px; cursor: pointer; transition: background 0.3s; }
        .btn-login:hover { background: #2B1E19; }
        .demo-info { margin-top: 20px; padding: 15px; background: #F5EEE8; border-radius: 6px; font-size: 13px; color: #29221E; }
        .demo-info strong { color: #000000; }
        .flash-message { padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; font-size: 14px; }
        .flash-error { background: #FDECEE; color: #8F1D2B; border-left: 4px solid #B42336; }
        .flash-success { background: #E8F5EE; color: #205C43; border-left: 4px solid #2E7D5B; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>ChiBestShop</h1>
        <p class="subtitle">Admin Panel - Đăng nhập</p>
        
        <?php if ($flash): ?>
        <div class="flash-message flash-<?php echo $flash['type']; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" required value="<?php echo htmlspecialchars($login_email); ?>">
            </div>
            <div class="form-group">
                <label><i class="fas fa-lock"></i> Mật khẩu</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn-login">
                <i class="fas fa-sign-in-alt"></i> Đăng nhập
            </button>
        </form>
        
        <div class="demo-info">
            <strong>Tài khoản demo:</strong><br>
            👑 Admin: admin@chibestshop.com / admin123<br>
            👷 Nhân viên kho: kho@chibestshop.com / admin123
        </div>
        
        <p style="text-align: center; margin-top: 20px; font-size: 13px;">
            <a href="<?php echo base_url(); ?>" style="color: #4A2E25;">
                <i class="fas fa-arrow-left"></i> Quay lại trang chủ
            </a>
        </p>
    </div>
</body>
</html>