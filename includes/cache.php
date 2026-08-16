<?php
$CACHE_DIR = __DIR__ . '/../cache/';
function cache_get($key, $ttl = 30) {
    global $CACHE_DIR;
    $path = $CACHE_DIR . md5($key) . '.cache';
    if (!file_exists($path)) return null;
    if (time() - filemtime($path) > $ttl) {
        unlink($path);
        return null;
    }
    return unserialize(file_get_contents($path));
}
function cache_set($key, $value) {
    global $CACHE_DIR;
    if (!is_dir($CACHE_DIR)) mkdir($CACHE_DIR, 0777, true);
    $path = $CACHE_DIR . md5($key) . '.cache';
    file_put_contents($path, serialize($value));
}
