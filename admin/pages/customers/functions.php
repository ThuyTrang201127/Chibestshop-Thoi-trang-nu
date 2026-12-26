<?php
function admin_customers() {
    return db_fetch_all(
        "SELECT *
         FROM customers
         WHERE role = 'customer' AND status = 1
         ORDER BY created_at DESC"
    );
}
