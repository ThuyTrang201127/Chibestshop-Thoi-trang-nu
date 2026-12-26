<?php
require_once __DIR__ . '/../../page-guard.php';
require_once __DIR__ . '/functions.php';

$page_title = 'Tổng quan - Quản trị ChiBestShop';
$dashboard = admin_dashboard_data();
$total_products = $dashboard['total_products'];
$total_variants = $dashboard['total_variants'];
$total_customers = $dashboard['total_customers'];
$total_orders = $dashboard['total_orders'];
$pending_orders = $dashboard['pending_orders'];
$total_revenue = $dashboard['total_revenue'];
$low_stock_count = $dashboard['low_stock_count'];
$out_of_stock = $dashboard['out_of_stock'];
$recent_orders = $dashboard['recent_orders'];
$low_stock_products = $dashboard['low_stock_products'];
