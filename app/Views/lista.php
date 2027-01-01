<?php topo('Reservas (' . count($l) . ')', 'uva'); ?>
<div class="grade"><?php foreach ($l as $r): ?><article class="cartao"><h3><?= date('d/m', strtotime($r['data'])) ?> às <?= e($r['hora']) ?></h3><p><?= e($r['mesa']) ?>, <?= (int)$r['pessoas'] ?> pessoas</p><p><?= e($r['nome']) ?><br><?= e($r['telefone']) ?></p>
<form method="post"><?= campo_token() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="perigo" data-confirmar="Cancelar esta reserva?">Cancelar</button></form></article><?php endforeach ?></div><?php if (!$l) echo '<p>Nenhuma reserva.</p>';
fim();
