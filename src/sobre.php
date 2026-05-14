<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/layout.php';

track_page_access('sobre.php');

render_page_start('Gangues e Distritos', 'sobre.php');
?>
<div class="bg-light p-4 mb-4 rounded border">
    <h1 class="h2">Cyberpunk 2077: Gangues e Distritos</h1>
    <p class="mb-0">
        Night City e dividida em regioes com identidades fortes, interesses opostos e niveis diferentes de controle
        corporativo, criminal e tecnologico.
    </p>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="page-box p-4 page-text h-100">
            <p>
                As gangues atuam como forcas politicas locais: algumas dominam o mercado negro de implantes,
                outras controlam rotas de contrabando e seguranca territorial. Isso influencia diretamente
                os tipos de contratos disponiveis em cada bairro.
            </p>
            <p class="mb-0">
                Essa diversidade transforma exploracao em leitura de contexto: equipamento, abordagem e aliados
                precisam mudar conforme o distrito e a faccao em cena.
            </p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="page-box p-2 h-100">
            <img
                class="game-photo game-photo-lg"
                src="assets/images/Gangues.png"
                alt="Distrito urbano com atmosfera cyberpunk"
            >
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Watson e Westbrook</h2>
            <p class="mb-0">
                Areas com forte contraste entre luxo corporativo e ruas comandadas por grupos armados.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">Pacifica e Santo Domingo</h2>
            <p class="mb-0">
                Regioes de infraestrutura pesada, controle fragmentado e oportunidades para operacoes clandestinas.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-card h-100 p-4">
            <h2 class="h5">City Center e Heywood</h2>
            <p class="mb-0">
                Centros de poder economico e zonas residenciais onde influencia e reputacao valem mais que armas.
            </p>
        </div>
    </div>
</div>
<?php render_page_end(); ?>
