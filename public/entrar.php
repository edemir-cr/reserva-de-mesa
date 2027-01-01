<?php require __DIR__ . '/../includes/lib.php'; $erro = '';
if (conferir_post()) {
  $email = strtolower(trim($_POST['email'] ?? '')); $senha = (string)($_POST['senha'] ?? '');
  if (isset($_POST['novo'])) {
    $nome = trim($_POST['nome'] ?? '');
    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 8) $erro = 'Informe nome, e-mail válido e senha com 8 caracteres ou mais.';
    elseif (q('SELECT 1 FROM usuarios WHERE email=?', [$email])->fetch()) $erro = 'Esse e-mail já tem conta. Use Entrar.';
    else q('INSERT INTO usuarios (nome,email,senha) VALUES (?,?,?)', [$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
  }
  if (!$erro) { $u = q('SELECT * FROM usuarios WHERE email=?', [$email])->fetch();
    if ($u && password_verify($senha, $u['senha'])) { session_regenerate_id(true); $_SESSION['u'] = ['id' => $u['id'], 'nome' => $u['nome'], 'papel' => $u['papel']]; ir('index.php'); }
    $erro = 'E-mail ou senha não conferem.'; }
}
topo('Entrar'); if ($erro) echo '<p class="aviso">' . e($erro) . '</p>'; ?>
<div class="duas">
<form method="post" class="cartao"><?= campo_token() ?><h2>Já tenho conta</h2><label>E-mail<input name="email" type="email" required></label><label>Senha<input name="senha" type="password" required></label><button>Entrar</button></form>
<form method="post" class="cartao"><?= campo_token() ?><input type="hidden" name="novo" value="1"><h2>Criar conta</h2><label>Nome<input name="nome" required maxlength="80"></label><label>E-mail<input name="email" type="email" required></label><label>Senha<input name="senha" type="password" minlength="8" required></label><button>Criar conta</button></form>
</div><?php fim();
