<?php
$ficheiro = __DIR__ . "/aragem.sqlite";

$bd = new PDO('sqlite:' . $ficheiro);
$bd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
