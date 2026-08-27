<?php
$activeTab = 'estreno';
include 'header.php';


$videoUrlEmbed = "https://www.youtube.com/embed/dgtz6dLn7-U"; 
$duracionVideo   = "01:25 min (42s Ancestral + 24s Modernidad)";
$formatoVideo    = "MP4 16:9 Full HD (1920x1080)";
$presentacionUrl = "https://docs.google.com/presentation/d/e/2PACX-1vX.../embed?start=false&loop=false";
?>


<div class="row g-4 mb-4">

    <div class="col-lg-8">
        <div class="custom-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="text-warning mb-0"><i class="fa-solid fa-video me-2"></i>Video Narrativo</h3>
                <span class="badge bg-danger px-3 py-2 rounded-pill"><i class="fa-solid fa-play me-1"></i> Cortometraje Final</span>
            </div>
            
            
            <div class="ratio ratio-16x9 rounded overflow-hidden shadow border border-secondary mb-3">
                <iframe src="<?= $videoUrlEmbed ?>" title="Cortometraje Qhati Qhati" allowfullscreen></iframe>
            </div>

            <div class="d-flex justify-content-between align-items-center text-muted small flex-wrap gap-2">
                <span><i class="fa-solid fa-clock me-1 text-info"></i> <strong class="text-light ">Duración:</strong><strong class="text-light "> <?= $duracionVideo ?></strong></span>
                <span><i class="fa-solid fa-file-video me-1 text-danger"></i> <strong class="text-light ">Formato:</strong> <strong class="text-light "><?= $formatoVideo ?></strong></span>
            </div>
        </div>
    </div>

    
    <div class="col-lg-4">
        <div class="custom-card p-4 h-100">
            <h4 class="text-danger border-bottom border-secondary pb-2 mb-3">
                <i class="fa-solid fa-clapperboard me-2"></i>Sinopsis del Proyecto
            </h4>
            <p class="text-light small leading-relaxed">
                En las frías alturas andinas, el joven pastor Inti comete el error de dormirse sin comer ni beber. Durante la noche, su extrema sed desencadena la mística transformación de su cabeza en el <strong>Qhati Qhati</strong>, una criatura en peligro de perecer entre espinas si el sol amanece antes de hallar el manantial.
            </p>
            
            <hr class="border-secondary my-3">
            
            <h5 class="text-info mb-2"><i class="fa-solid fa-layer-group me-2"></i>Estructura Temporal</h5>
            <ul class="list-unstyled small text-muted mb-0">
                <li class="mb-2"><strong class="text-warning">Parte A (0:00 - 0:42):</strong> <strong class="text-light ">Leyenda folclórica andina del Qhati Qhati.</strong> </li>
                <li class="mb-2"><strong class="text-info">Parte B (0:42 - 1:03):</strong><strong class="text-light "> Transición tecnológica y propuesta app móvil.</strong></li>
                <li><strong class="text-danger">Parte C (1:01 - 1:25):</strong><strong class="text-light "> Cierre reflexivo, hábito saludable y créditos.</strong></li>
            </ul>
        </div>
    </div>
</div>


<div class="custom-card p-4 mb-4">
    <h4 class="text-warning border-bottom border-secondary pb-2 mb-3">
        <i class="fa-solid fa-compass me-2"></i>Explorar Componentes del Desafío
    </h4>
    <div class="row g-3 text-center">
        <div class="col-md-3">
            <a href="relato.php" class="btn btn-outline-info w-100 p-3 text-start text-decoration-none rounded shadow-sm">
                <i class="fa-solid fa-book-open fs-4 d-block mb-2 text-warning"></i>
                <strong class="d-block text-white">Relato & Adaptación</strong>
                <small class="text-light">Mito original e impacto urbano</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="heroe.php" class="btn btn-outline-info w-100 p-3 text-start text-decoration-none rounded shadow-sm">
                <i class="fa-solid fa-mask fs-4 d-block mb-2 text-info"></i>
                <strong class="d-block text-white">Camino del Héroe</strong>
                <small class="text-light">Desglose en 10 etapas de Campbell</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="storyboard.php" class="btn btn-outline-info w-100 p-3 text-start text-decoration-none rounded shadow-sm">
                <i class="fa-solid fa-images fs-4 d-block mb-2 text-danger"></i>
                <strong class="d-block text-white">Guion & Storyboard</strong>
                <small class="text-light">10 escenas cinemáticas con fotos</small>
            </a>
        </div>
        <div class="col-md-3">
            <a href="software.php" class="btn btn-outline-info w-100 p-3 text-start text-decoration-none rounded shadow-sm">
                <i class="fa-solid fa-mobile-screen fs-4 d-block mb-2 text-success"></i>
                <strong class="d-block text-white">Propuesta Software</strong>
                <small class="text-light">App Qhati: Vital Care & Mockups</small>
            </a>
        </div>
    </div>
</div>

<!-- PRESENTACIÓN DE DIAPOSITIVAS INTEGRADA 
<div class="custom-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-2 mb-3">
        <h3 class="text-warning mb-0"><i class="fa-solid fa-file-powerpoint me-2"></i>Presentación Integrada del Proyecto</h3>
        <span class="badge bg-secondary">Diapositivas Oficiales</span>
    </div>
    <div class="ratio ratio-16x9 rounded overflow-hidden shadow border border-secondary">
        <iframe src="<?= $presentacionUrl ?>" allowfullscreen="true"></iframe>
    </div>
</div>-->

<div class="custom-card p-4 mb-4" id="ia">
    <h3 class="text-warning mb-3"><i class="fa-solid fa-brain me-2"></i>Evidencia Documentada de Inteligencia Artificial</h3>
    <p class="text-light small">Bitácora de refinamiento de prompts para asegurar la precisión folclórica andina sin incurrir en anacronismos visuales.</p>
    
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle border-secondary mb-3">
            <thead>
                <tr class="text-info">
                    <th style="width: 20%;">Prompt Inicial</th>
                    <th style="width: 20%;">Resultado Inicial</th>
                    <th style="width: 20%;">Error / Inconsistencia</th>
                    <th style="width: 20%;">Prompt Corregido</th>
                    <th style="width: 20%;">Resultado Mejorado</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><small class="text-light">"Genera una imagen de una cabeza volando sobre la ciudad moderna de noche"</small></td>
                    <td>Cabeza robotizada volando sobre rascacielos.</td>
                    <td><span class="text-danger">Pérdida del contexto folclórico andino.</span></td>
                    <td><small class="text-light">"Cabeza mística flotante con cabello largo andino, rastro de luz azul sobre picos nevados, estilo pintura digital acuarela"</small></td>
                    <td><span class="badge bg-success">Excelente precisión folclórica</span></td>
                </tr>
                <tr>
                    <td><small class="text-light">"Inti usando una app móvil en su choza colonial"</small></td>
                    <td>Inti sosteniendo un smartphone de madera en el siglo XVIII.</td>
                    <td><span class="text-danger">Anacronismo histórico en la capa ancestral.</span></td>
                    <td><small class="text-light">"Joven pastor andino descansando en choza humilde de paja al atardecer, sin elementos modernos, iluminación cálida"</small></td>
                    <td><span class="badge bg-success">Respeto del contexto histórico</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h5 class="text-info mt-3"><i class="fa-solid fa-wrench me-2"></i>Herramientas de IA Utilizadas</h5>
    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-robot me-1 text-warning"></i> ChatGPT /Gemini(Guion y Prompts)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-image me-1 text-info"></i> Gemini / PixArt-alpha / Midjourney (Generación de Imágenes)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-film me-1 text-danger"></i> PixelVerse (Generación y Animación de Video)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-microphone me-1 text-success"></i> ElevenLabs (Voz en Off)</span>
    </div>
</div>
 
<?php include 'footer.php'; ?>