<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';

function db() {
    static $connection = null;

    if ($connection === null) {
        $config = require __DIR__ . '/../config/database.php';
        $connection = (new Database($config))->getConnection();
    }

    return $connection;
}

function db_execute($sql, array $params = []) {
    $statement = db()->prepare($sql);
    return $statement->execute($params);
}

function db_fetch_one($sql, array $params = []) {
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetch();
}

function db_fetch_all($sql, array $params = []) {
    $statement = db()->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}
