<?php
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
function db(): PDO { static $p; if (!$p) { $c = require __DIR__ . '/config.php';
  $p = new PDO($c['dsn'], $c['usuario'], $c['senha'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]); } return $p; }
function q(string $sql, array $a = []): PDOStatement { $s = db()->prepare($sql); $s->execute($a); return $s; }
function e($t): string { return htmlspecialchars((string)$t, ENT_QUOTES, 'UTF-8'); }
function rs($v): string { return 'R$ ' . number_format((float)$v, 2, ',', '.'); }
function usuario(): ?array { return $_SESSION['u'] ?? null; }
function admin(): bool { return (usuario()['papel'] ?? '') === 'admin'; }
function exigir_login(): array { if (!usuario()) { header('Location: entrar.php'); exit; } return usuario(); }
function token(): string { return $_SESSION['t'] ??= bin2hex(random_bytes(16)); }
function campo_token(): string { return '<input type="hidden" name="t" value="' . token() . '">'; }
function conferir_post(): bool { if ($_SERVER['REQUEST_METHOD'] !== 'POST') return false;
  if (!hash_equals(token(), (string)($_POST['t'] ?? ''))) { http_response_code(403); exit('Sessão expirada. Volte e atualize a página.'); } return true; }
function ir(string $u): void { header("Location: $u"); exit; }
function topo(string $titulo, string $cor = 'folha'): void { $u = usuario(); ?>
<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($titulo) ?></title><link rel="stylesheet" href="assets/style.css"><link rel="manifest" href="manifest.webmanifest"><meta name="theme-color" content="#1f4d3a"></head>
<body class="<?= e($cor) ?>"><header><a class="marca" href="index.php">Reserva de Mesa</a><nav>
<a href="index.php">Reservar</a><a href="index.php?r=reservas">Reservas</a>
<?= $u ? '<a href="sair.php">Sair (' . e($u['nome']) . ')</a>' : '<a href="entrar.php">Entrar</a>' ?></nav></header><main><h1><?= e($titulo) ?></h1>
<?php }
function fim(): void { ?></main><footer>2025 - Edemir de Carvalho Rodrigues</footer><script src="assets/app.js"></script></body></html><?php }
