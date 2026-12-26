<?php
function format_price($p) { return number_format($p, 0, ',', '.') . '₫'; }

function product_price($product) {
    return $product['sale_price'] ?? $product['price'];
}

function product_image($filename) {
    $placeholder = asset('images/placeholder.svg');
    $filename = basename(str_replace('\\', '/', (string)$filename));
    $filePath = __DIR__ . '/../uploads/products/' . $filename;

    if ($filename === '' || !is_file($filePath)) {
        return $placeholder;
    }

    return upload_url('products/' . rawurlencode($filename));
}

function create_slug($s) {
    $s = preg_replace('/[àáạảãâầấậẩẫăằắặẳẵ]/u','a',$s);
    $s = preg_replace('/[èéẹẻẽêềếệểễ]/u','e',$s);
    $s = preg_replace('/[ìíịỉĩ]/u','i',$s);
    $s = preg_replace('/[òóọỏõôồốộổỗơờớợởỡ]/u','o',$s);
    $s = preg_replace('/[ùúụủũưừứựửữ]/u','u',$s);
    $s = preg_replace('/[ỳýỵỷỹ]/u','y',$s);
    $s = preg_replace('/đ/u','d',$s);
    $s = strtolower($s);
    $s = preg_replace('/[^a-z0-9\-]/','-',$s);
    $s = preg_replace('/-+/','-',$s);
    return trim($s,'-');
}

function base_url($p = '') { return SITE_URL . '/' . ltrim($p, '/'); }
function asset($p) { return base_url('assets/' . ltrim($p, '/')); }
function upload_url($p) { return UPLOAD_URL . '/' . ltrim($p, '/'); }

function redirect($u) { header('Location: ' . $u); exit; }

function set_flash($t, $m) { $_SESSION['flash'] = ['type' => $t, 'message' => $m]; }
function get_flash() {
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}

function clean($d) { return htmlspecialchars(trim($d), ENT_QUOTES, 'UTF-8'); }
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }

function csrf_token() {
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf_token($token) {
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function format_date($d) { return date('d/m/Y H:i', strtotime($d)); }
function truncate($t, $l = 100) { return mb_strlen($t) <= $l ? $t : mb_substr($t, 0, $l) . '...'; }

function require_login() {
    if (!isset($_SESSION['customer_id'])) { set_flash('error','Vui lòng đăng nhập!'); redirect(base_url('index.php?page=login')); }
}
function pagination($cur, $total, $base, $page_param = 'page') {
    if ($total <= 1) return '';
    $h = '<nav class="pagination"><ul>';
    if ($cur > 1) $h .= '<li><a href="'.$base.'&'.$page_param.'='.($cur-1).'">&laquo;</a></li>';
    for ($i = 1; $i <= $total; $i++) $h .= '<li'.($i==$cur?' class="active"':'').'><a href="'.$base.'&'.$page_param.'='.$i.'">'.$i.'</a></li>';
    if ($cur < $total) $h .= '<li><a href="'.$base.'&'.$page_param.'='.($cur+1).'">&raquo;</a></li>';
    return $h . '</ul></nav>';
}

function get_order_status_label($s) {
    return ['pending'=>'Chờ xác nhận','confirmed'=>'Đã xác nhận','processing'=>'Đang xử lý','shipping'=>'Đang giao','delivered'=>'Đã giao','cancelled'=>'Đã hủy'][$s] ?? $s;
}
function get_stock_type_label($t) {
    return ['in'=>'Nhập kho','out'=>'Xuất kho','adjust'=>'Điều chỉnh','return'=>'Trả hàng','sale'=>'Bán hàng'][$t] ?? $t;
}