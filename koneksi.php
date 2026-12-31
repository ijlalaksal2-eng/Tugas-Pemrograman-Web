<?php
date_default_timezone_set('Asia/Jakarta');

$configFile = __DIR__ . '/config.local.php';

$config = [
    'servername' => 'localhost',
    'username' => 'root',
    'password' => '',
    'db' => 'webdailyjournal',
];

if (is_file($configFile)) {
    $localConfig = require $configFile;

    if (!is_array($localConfig)) {
        throw new RuntimeException('config.local.php must return an array.');
    }

    foreach (array_keys($config) as $key) {
        if (!array_key_exists($key, $localConfig) || !is_string($localConfig[$key])) {
            throw new RuntimeException("Missing or invalid database setting: {$key}");
        }
    }

    $config = $localConfig;
}

$conn = new mysqli(
    $config['servername'],
    $config['username'],
    $config['password'],
    $config['db']
);

if ($conn->connect_error) {
    die("Connection failed : " . $conn->connect_error);
}
?>
