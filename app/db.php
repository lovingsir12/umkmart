<?php
// UMKMart - Database Connection
require_once __DIR__ . '/config.php';

function get_db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die('Koneksi database gagal: ' . $conn->connect_error);
        }
        $conn->set_charset('utf8');
    }
    return $conn;
}

function query(string $sql, string $types = '', array $params = []): mysqli_result|bool {
    $db = get_db();
    if ($types === '' || empty($params)) {
        return $db->query($sql);
    }
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        die('Query error: ' . $db->error);
    }
    $bind_params = [$types];
    for ($i = 0; $i < count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_params[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_params);
    $stmt->execute();
    $result = $stmt->get_result();
    $stmt->close();
    return $result;
}

function query_affect(string $sql, string $types = '', array $params = []): int {
    $db = get_db();
    if ($types === '' || empty($params)) {
        $db->query($sql);
        return $db->affected_rows;
    }
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        die('Query error: ' . $db->error);
    }
    $bind_params = [$types];
    for ($i = 0; $i < count($params); $i++) {
        $bind_name = 'bind' . $i;
        $$bind_name = $params[$i];
        $bind_params[] = &$$bind_name;
    }
    call_user_func_array([$stmt, 'bind_param'], $bind_params);
    $stmt->execute();
    $affected = $stmt->affected_rows;
    $stmt->close();
    return $affected;
}

function insert_id(): int {
    return get_db()->insert_id;
}
