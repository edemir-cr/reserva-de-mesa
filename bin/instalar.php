<?php // Rode no terminal: php bin/instalar.php seu@email.com "Seu Nome"
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__ . '/../includes/lib.php';
if ($argc < 3) exit("Uso: php bin/instalar.php email \"nome\"\n");
$senha = bin2hex(random_bytes(6));
q('INSERT INTO usuarios (nome,email,senha,papel) VALUES (?,?,?,"admin") ON DUPLICATE KEY UPDATE senha=VALUES(senha), papel="admin"',
  [$argv[2], $argv[1], password_hash($senha, PASSWORD_DEFAULT)]);
echo "Administrador criado. Senha provisória: $senha\n";
