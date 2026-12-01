<?php

function dbSetting($name, $default) {
    $value = getenv($name);
    return $value === false ? $default : $value;
}

function getDB() {
    static $db = null;
    if ($db instanceof PDO) return $db;

    $host = dbSetting('DB_HOST', '127.0.0.1');
    $port = dbSetting('DB_PORT', '3308');
    $name = dbSetting('DB_NAME', 'bdescolinha');
    $ports = [$port];
    if ($host === '127.0.0.1' && in_array($port, ['3306', '3308'], true)) {
        $ports[] = $port === '3308' ? '3306' : '3308';
    }

    foreach ($ports as $candidatePort) {
        try {
            $db = new PDO("mysql:host=$host;port=$candidatePort;dbname=$name;charset=utf8mb4",
                dbSetting('DB_USER', 'root'), dbSetting('DB_PASS', ''), [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
            return $db;
        } catch (PDOException $error) {
            // Uma instância local pode estar em 3306 ou 3308 no XAMPP.
        }
    }
    error_log('GestorFC: falha na conexão com o banco nas portas ' . implode(', ', $ports) . '.');
    http_response_code(503);
    exit('Não foi possível conectar ao banco de dados. Tente novamente mais tarde.');
}
