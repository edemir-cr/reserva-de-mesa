<?php // Padrão do XAMPP. Para mudar, crie config.local.php (fora do Git) retornando o mesmo formato.
if (is_file(__DIR__ . '/config.local.php')) return require __DIR__ . '/config.local.php';
return ['dsn' => 'mysql:host=' . (getenv('BD_HOST') ?: '127.0.0.1') . ';dbname=sistemas;charset=utf8mb4',
        'usuario' => getenv('BD_USUARIO') ?: 'root', 'senha' => getenv('BD_SENHA') ?: ''];
