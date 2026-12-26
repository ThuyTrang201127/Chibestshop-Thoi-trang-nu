<?php
require_once __DIR__ . '/../../../helpers/database.php';

function colors_get_all() {
    return db_fetch_all(
        "SELECT *
         FROM colors
         WHERE status = 1
         ORDER BY sort_order ASC"
    );
}

function color_get_by_id($id) {
    return db_fetch_one(
        "SELECT *
         FROM colors
         WHERE id = ?",
        [$id]
    );
}

function color_create($data) {
    return db_execute(
        "INSERT INTO colors (name, hex_code, sort_order)
         VALUES (?, ?, ?)",
        [$data['name'], $data['hex_code'], $data['sort_order'] ?? 0]
    );
}

function color_update($id, $data) {
    return db_execute(
        "UPDATE colors
         SET name = ?, hex_code = ?, sort_order = ?
         WHERE id = ?",
        [$data['name'], $data['hex_code'], $data['sort_order'] ?? 0, $id]
    );
}

function color_delete($id) {
    return db_execute(
        "UPDATE colors
         SET status = 0
         WHERE id = ?",
        [$id]
    );
}
