<?php
class ReservaController {
    public function formulario(): void {
        date_default_timezone_set('America/Recife');
        $horas = Reserva::HORAS; $erro = '';
        if (conferir_post()) {
            $nome = trim($_POST['nome'] ?? ''); $tel = trim($_POST['telefone'] ?? ''); $n = (int)($_POST['pessoas'] ?? 0);
            $data = $_POST['data'] ?? ''; $hora = $_POST['hora'] ?? '';
            $d = DateTime::createFromFormat('!Y-m-d H:i', "$data $hora");
            if (mb_strlen($nome) < 3 || strlen(preg_replace('/\D/', '', $tel)) < 10 || $n < 1 || $n > 8 || !in_array($hora, $horas, true)
                || !$d || $d->format('Y-m-d') !== $data || $d < new DateTime() || $d > new DateTime('+90 days'))
                $erro = 'Confira nome, telefone com DDD, quantidade de pessoas e um horário futuro (até 90 dias).';
            elseif (!$mesa = Reserva::mesaLivre($n, $data, $hora)) $erro = 'Não há mesa livre nesse horário. Tente outro.';
            else try { Reserva::criar($mesa['id'], $nome, $tel, $n, $data, $hora); ir('index.php?ok=' . urlencode($mesa['nome'])); }
            catch (PDOException $x) { if ($x->getCode() !== '23000') throw $x; $erro = 'Essa mesa acabou de ser reservada. Envie de novo.'; }
        }
        require __DIR__ . '/../Views/formulario.php';
    }
    public function lista(): void {
        exigir_login();
        if (!admin()) { http_response_code(403); exit('Acesso restrito.'); }
        if (conferir_post()) { Reserva::cancelar((int)($_POST['id'] ?? 0)); ir('index.php?r=reservas'); }
        $l = Reserva::proximas();
        require __DIR__ . '/../Views/lista.php';
    }
}
