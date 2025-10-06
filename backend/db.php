<?php
// Simple JSON file based DB helper for expenses
// Provides: read_db(), write_db($data), get_next_id()

define('DB_FILE', __DIR__ . DIRECTORY_SEPARATOR . 'data' . DIRECTORY_SEPARATOR . 'db.json');

function read_db() {
    if (!file_exists(DB_FILE)) {
        // try to create directory and file
        $dir = dirname(DB_FILE);
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents(DB_FILE, json_encode([]));
    }

    $fp = fopen(DB_FILE, 'r');
    if (!$fp) return [];
    // shared lock for reading
    flock($fp, LOCK_SH);
    $contents = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);

    $data = json_decode($contents, true);
    if (!is_array($data)) $data = [];
    return $data;
}

function write_db($data) {
    $fp = fopen(DB_FILE, 'c+');
    if (!$fp) return false;
    // exclusive lock for writing
    if (!flock($fp, LOCK_EX)) {
        fclose($fp);
        return false;
    }
    // truncate and write
    ftruncate($fp, 0);
    rewind($fp);
    $bytes = fwrite($fp, json_encode($data, JSON_PRETTY_PRINT));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $bytes !== false;
}

function get_next_id($data) {
    $max = 0;
    foreach ($data as $item) {
        if (isset($item['id']) && is_numeric($item['id']) && (int)$item['id'] > $max) {
            $max = (int)$item['id'];
        }
    }
    return $max + 1;
}

// Collection helpers
function get_collection($name) {
    $db = read_db();
    if (!isset($db[$name]) || !is_array($db[$name])) return [];
    return $db[$name];
}

function set_collection($name, $arr) {
    $db = read_db();
    $db[$name] = array_values($arr);
    return write_db($db);
}

function get_next_id_for($name) {
    $col = get_collection($name);
    $max = 0;
    foreach ($col as $item) {
        if (isset($item['id']) && is_numeric($item['id']) && (int)$item['id'] > $max) {
            $max = (int)$item['id'];
        }
    }
    return $max + 1;
}

?>