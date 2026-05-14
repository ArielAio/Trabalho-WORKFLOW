<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

track_page_access('contato.php');

render_page_start('Tecnologia e Implantes', 'contato.php');
?>
<div class="bg-light p-4 mb-4 rounded border">
    <h1 class="h2">Cyberpunk 2077: Tecnologia e Implantes</h1>
    <p class="mb-0">
        No universo de Cyberpunk 2077, aprimoramentos ciberneticos e softwares de combate ampliam as possibilidades
        de cada mercenario em campo.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="page-box p-4 page-text h-100">
            <p>
                Implantes oculares, sistemas neurais e reforcos musculares alteram leitura tatica, mobilidade e dano.
                Cada configuracao exige equilibrio entre desempenho, custo e risco de sobrecarga.
            </p>
            <p class="mb-0">
                A combinacao de hardware corporal e quickhacks cria estilos de jogo muito distintos,
                indo de abordagens silenciosas ate confrontos diretos com alto poder de fogo.
            </p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="page-box p-2 h-100">
            <img
                class="game-photo game-photo-lg"
                src="assets/images/Implantes.webp"
                alt="Equipamentos e implantes com estilo cyberpunk"
            >
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Sistema de cyberware</h2>
            <p class="mb-0">
                Slots de corpo limitam combinacoes e tornam a montagem da build uma decisao estrategica constante.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Quickhacks taticos</h2>
            <p class="mb-0">
                Invadir cameras, cegar inimigos e quebrar defesas abre vantagem antes mesmo do combate comecar.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Arsenal de proxima geracao</h2>
            <p class="mb-0">
                Armas inteligentes, tecnicas e power weapons reforcam a identidade futurista dos confrontos.
            </p>
        </div>
    </div>
</div>
<?php render_page_end(); ?>
