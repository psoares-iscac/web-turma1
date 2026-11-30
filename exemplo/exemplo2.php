<?php
require __DIR__ . "/bd/ligacao.php";

$sql = "SELECT * FROM relatos";
$relatos = $bd->query($sql)->fetchAll();

//echo count($relatos);

?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body> 

<?php 
require __DIR__ . "/inc/cabecalho.php";
?>

<main class="mx-auto max-w-6xl px-4 py-8 flex flex-col gap-6">


    <ul class="grid gap-4 md:grid-cols-2">

    <?php foreach($relatos as $relato): ?>  
    
    <li class="rounded-lg border border-slate-200 bg-white p-4 flex flex-col gap-2">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm">
                <a href="local.html" class="font-semibold hover:underline">Supertubos</a>
                <span class="text-slate-500">hoje, 16:15 · joao_s</span>
            </div>
            <p><?=  $relato['texto'] ?></p>
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                <span class="text-slate-500">Nota <span aria-label="5 em 5">★★★★★</span></span>
                <span class="font-['IBM_Plex_Mono',monospace] text-xs rounded bg-emerald-100 text-emerald-700 px-2 py-0.5">ondas 1,5 obs. / 1,6 prev.</span>
            </div>
        </li>
        
    <?php endforeach ?>
    
    </ul>
</main>

<?php include __DIR__ . "/inc/rodape.php" ?>
</body>
</html>