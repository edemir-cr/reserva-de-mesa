<?php topo('Reserva de mesa', 'uva'); if (isset($_GET['ok'])) echo '<p class="ok">Reserva confirmada: ' . e($_GET['ok']) . '.</p>'; if ($erro) echo '<p class="aviso">' . e($erro) . '</p>'; ?>
<form method="post" class="cartao estreito"><?= campo_token() ?>
<label>Nome<input name="nome" required maxlength="80" value="<?= e($_POST['nome'] ?? '') ?>"></label>
<label>Telefone com DDD<input name="telefone" type="tel" required maxlength="20" value="<?= e($_POST['telefone'] ?? '') ?>"></label>
<label>Pessoas<input name="pessoas" type="number" min="1" max="8" required value="<?= e($_POST['pessoas'] ?? 2) ?>"></label>
<label>Data<input name="data" type="date" required min="<?= date('Y-m-d') ?>" value="<?= e($_POST['data'] ?? '') ?>"></label>
<label>Horário<select name="hora"><?php foreach ($horas as $h) echo '<option>' . $h . '</option>'; ?></select></label>
<button>Reservar</button></form><?php
fim();
