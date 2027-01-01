<?php // Front controller: recebe a rota e chama o controlador
require __DIR__ . '/../includes/lib.php';
foreach (glob(__DIR__ . '/../app/{Models,Controllers}/*.php', GLOB_BRACE) as $f) require $f;
$rotas = ['reservar' => 'ReservaController@formulario', 'reservas' => 'ReservaController@lista'];
[$classe, $metodo] = explode('@', $rotas[$_GET['r'] ?? 'reservar'] ?? $rotas['reservar']);
(new $classe)->$metodo();
