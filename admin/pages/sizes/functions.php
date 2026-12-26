<?php
require_once __DIR__ . '/../../../helpers/database.php';

function sizes_get_all() {
    return db_fetch_all(
        "SELECT *
         FROM sizes
         WHERE status = 1
         ORDER BY sort_order ASC"
    );
}

function size_get_by_id($id) {
    return db_fetch_one(
        "SELECT *
         FROM sizes
         WHERE id = ?",
        [$id]
    );
}

function size_create($data) {
    return db_execute(
        "INSERT INTO sizes (name, label, sort_order)
         VALUES (?, ?, ?)",
        [$data['name'], $data['label'], $data['sort_order'] ?? 0]
    );
}

function size_update($id, $data) {
    return db_execute(
        "UPDATE sizes
         SET name = ?, label = ?, sort_order = ?
         WHERE id = ?",
        [$data['name'], $data['label'], $data['sort_order'] ?? 0, $id]
    );
}

function size_delete($id) {
    return db_execute(
        "UPDATE sizes
         SET status = 0
         WHERE id = ?",
        [$id]
    );
}
