<?php
function admin_save_category($action, array $data) {
    if ($action === 'add') {
        return db_execute(
            "INSERT INTO categories (name, slug, description, sort_order)
             VALUES (?, ?, ?, ?)",
            [$data['name'], $data['slug'], $data['description'], $data['sort_order']]
        );
    }

    if ($action === 'update') {
        return db_execute(
            "UPDATE categories
             SET name = ?, slug = ?, description = ?, sort_order = ?
             WHERE id = ?",
            [$data['name'], $data['slug'], $data['description'], $data['sort_order'], $data['id']]
        );
    }

    if ($action === 'delete') {
        return db_execute(
            "UPDATE categories
             SET status = 0
             WHERE id = ?",
            [$data['id']]
        );
    }

    return false;
}
