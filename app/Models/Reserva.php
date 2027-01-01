<?php
class Reserva {
    const HORAS = ['18:00', '19:00', '20:00', '21:00', '22:00'];

    public static function mesaLivre(int $pessoas, string $data, string $hora): ?array {
        return q('SELECT id,nome FROM mesas m WHERE lugares>=? AND NOT EXISTS (SELECT 1 FROM reservas r WHERE r.mesa_id=m.id AND r.data=? AND r.hora=?) ORDER BY lugares,id LIMIT 1', [$pessoas, $data, $hora])->fetch() ?: null;
    }
    public static function criar(int $mesa, string $nome, string $tel, int $pessoas, string $data, string $hora): void {
        q('INSERT INTO reservas (mesa_id,nome,telefone,pessoas,data,hora) VALUES (?,?,?,?,?,?)', [$mesa, mb_substr($nome, 0, 80), mb_substr($tel, 0, 20), $pessoas, $data, $hora]);
    }
    public static function proximas(): array {
        return q('SELECT r.*, m.nome mesa FROM reservas r JOIN mesas m ON m.id=r.mesa_id WHERE data>=CURDATE() ORDER BY data,hora,m.id')->fetchAll();
    }
    public static function cancelar(int $id): void { q('DELETE FROM reservas WHERE id=?', [$id]); }
}
