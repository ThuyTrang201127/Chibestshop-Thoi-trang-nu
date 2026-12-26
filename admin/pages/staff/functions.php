<?php
function admin_staff() {
    return db_fetch_all(
        "SELECT *
         FROM customers
         WHERE role IN ('admin', 'warehouse_staff') AND status = 1
         ORDER BY created_at DESC"
    );
}

function admin_delete_staff($id) {
    return db_execute(
        "UPDATE customers
         SET status = 0
         WHERE id = ? AND role != 'admin'",
        [$id]
    );
}
