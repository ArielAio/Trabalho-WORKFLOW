<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

track_page_access('inicio.php');

render_page_start('Mercenarios de Night City', 'inicio.php');
?>
<div class="bg-light p-4 mb-4 rounded border">
    <h1 class="h2">Cyberpunk 2077: Mercenarios de Night City</h1>
    <p class="mb-0">
        Em Night City, cada contrato pode mudar sua reputacao. Sobreviver depende de reflexos, estrategia
        e da capacidade de negociar com fixers, corpos e gangues rivais.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="page-box p-4 page-text h-100">
            <p>
                O mundo de Cyberpunk 2077 combina verticalidade urbana, conflitos corporativos e escolhas morais que
                afetam relacionamentos, oportunidades e desfechos. Cada distrito tem ritmo proprio e riscos diferentes.
            </p>
            <p class="mb-0">
                O jogo ficou conhecido por misturar narrativa cinematografica com liberdade de build, permitindo que
                cada jogador monte seu proprio estilo entre netrunner, solo ou especialista em furtividade.
            </p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="page-box p-2 h-100">
            <img
                class="game-photo game-photo-lg"
                src="assets/images/Mercenarios.webp"
                alt="Arte estilizada inspirada no universo de Cyberpunk 2077"
            >
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Contratos de alto risco</h2>
            <p class="mb-0">
                Misses de infiltracao, escolta ou resgate exigem leitura rapida do ambiente e adaptacao constante.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Escolhas com consequencias</h2>
            <p class="mb-0">
                Dialogos e decisoes influenciam aliados, desbloqueiam caminhos e podem fechar portas importantes.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Identidade visual marcante</h2>
            <p class="mb-0">
                Neon, publicidade holografica e ruas densas criam uma atmosfera unica dentro da ficcao cientifica.
            </p>
        </div>
    </div>
</div>
<?php render_page_end(); ?>
