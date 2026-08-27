<?php
$activeTab = 'heroe';
include 'header.php';

$caminoHeroe = [
    [
        "numero" => "1",
        "etapa" => "Mundo Ordinario",
        "icono" => "fa-house-user",
        "ancestral" => "Inti trabaja arduamente pastoreando alpacas en el altiplano. Llega agotado a su choza al atardecer y se acuesta a dormir sin cenar ni beber agua por puro cansancio.",
        "tecnologico" => "El usuario concluye una larga jornada de estudio o trabajo nocturno y se acuesta directamente a dormir ignorando su hidratación y cena."
    ],
    [
        "numero" => "2",
        "etapa" => "Llamado a la Acción",
        "icono" => "fa-bell",
        "ancestral" => "A medianoche, la cabeza de Inti se desprende de su cuerpo convertida en el Qhati Qhati y sale por la ventana impulsada por una sed insaciable.",
        "tecnologico" => "La App 'Qhati: Vital Care' emite un recordatorio inteligente detectando inactividad de autocuidado antes del modo descanso."
    ],
    [
        "numero" => "3",
        "etapa" => "Rechazo del Llamado / Duda",
        "icono" => "fa-circle-question",
        "ancestral" => "La cabeza vuela atemorizada sobre abismos andinos, sintiendo desorientación y pánico por no poder controlar su vuelo ni regresar inmediatamente.",
        "tecnologico" => "El usuario siente pereza o posterga el registro en la app pensando que no cenar o no beber agua una noche 'no le afectará en nada'."
    ],
    [
        "numero" => "4",
        "etapa" => "Encuentro con el Mentor",
        "icono" => "fa-user-graduate",
        "ancestral" => "Escucha el eco de la voz de su abuela Mama Rosa en el viento, recordándole la existencia del manantial sagrado antes de que despunte el sol.",
        "tecnologico" => "El Avatar Guardián de la aplicación aparece en pantalla ofreciendo un consejo ancestral sobre el impacto de la hidratación nocturna."
    ],
    [
        "numero" => "5",
        "etapa" => "Cruce del Umbral",
        "icono" => "fa-door-open",
        "ancestral" => "Inti supera el pánico inicial y decide volar decididamente en la oscuridad hacia la cumbre donde brota la vertiente de agua cristalina.",
        "tecnologico" => "El usuario decide levantarse unos minutos para servirse un vaso de agua y consumir un refrigerio ligero antes de dormir."
    ],
    [
        "numero" => "6",
        "etapa" => "Pruebas, Aliados y Enemigos",
        "icono" => "fa-shield-halved",
        "ancestral" => "Ráfagas de viento helado empujan a la cabeza hacia matorrales de tola y espinas que intentan enredar su larga cabellera.",
        "tecnologico" => "Distracciones nocturnas (notificaciones de redes sociales, cansancio extremo) dificultan la desconexión a tiempo."
    ],
    [
        "numero" => "7",
        "etapa" => "La Gran Prueba / Abismo",
        "icono" => "fa-skull-crossbones",
        "ancestral" => "El cabello queda atrapado en las espinas mientras los primeros rayos dorados del sol asoman en el horizonte amenazando con destruirlo.",
        "tecnologico" => "El usuario se enfrenta al límite del cansancio y debe decidir entre quedarse dormido con la laptop encendida o cerrar su día adecuadamente."
    ],
    [
        "numero" => "8",
        "etapa" => "La Recompensa (El Elixir)",
        "icono" => "fa-wine-glass-drop",
        "ancestral" => "Logra zafarse perdiendo un mechón de pelo y bebe la gota de agua pura del manantial, restaurando su vitalidad y energía mística.",
        "tecnologico" => "El usuario completa el Check-in Nocturno en la App: registra el consumo de agua y cena, hidratando visualmente a su avatar Qhati."
    ],
    [
        "numero" => "9",
        "etapa" => "El Camino de Regreso",
        "icono" => "fa-wind",
        "ancestral" => "Emprende un vuelo ágil y veloz de retorno, entra por la ventana de su choza y se reconecta con su cuerpo en la cama antes de que salga el sol pleno.",
        "tecnologico" => "El avatar ejecuta la animación del 'Vuelo Reparador', bloqueando notificaciones molestas para asegurar un descanso profundo."
    ],
    [
        "numero" => "10",
        "etapa" => "La Resurrección / Transformación",
        "icono" => "fa-sun",
        "ancestral" => "Inti despierta a salvo en su cuerpo, bebe agua fresca de su vasija y comprende la valiosa lección de cuidar su salud y valorar su vida.",
        "tecnologico" => "El usuario despierta renovado al día siguiente, recibiendo su reporte de descanso y 'gotas de manantial' como recompensa de gamificación."
    ]
];
?>

<div class="custom-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-4 flex-wrap">
        <div>
            <h3 class="text-warning mb-1"><i class="fa-solid fa-route me-2"></i>El Camino del Héroe</h3>
            <p class="text-light small mb-0">Estructura narrativa en 10 etapas: El Viaje Ancestral vs. Reinterpretación Digital en Software</p>
        </div>
        <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill mt-2 mt-md-0">
            <i class="fa-solid fa-mask me-1"></i> Modelo Campbell / Vogler
        </span>
    </div>

    
    <div class="row g-4">
        <?php foreach ($caminoHeroe as $item): ?>
            <div class="col-lg-6">
                <div class="card bg-dark border-secondary h-100 shadow-sm">
                    <div class="card-header border-secondary d-flex justify-content-between align-items-center bg-opacity-25 bg-secondary">
                        <span class="fw-bold text-info">
                            <i class="fa-solid <?= $item['icono'] ?> me-2"></i>Pasaje <?= $item['numero'] ?>: <?= $item['etapa'] ?>
                        </span>
                        <span class="badge bg-outline-info border border-info text-info">Etapa <?= $item['numero'] ?>/10</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <h6 class="text-warning small text-uppercase mb-1">
                                <i class="fa-solid fa-mountain me-1"></i> Relato Ancestral (Inti & El Qhati):
                            </h6>
                            <p class="small text-light mb-0"><?= $item['ancestral'] ?></p>
                        </div>
                        <hr class="border-secondary my-2">
                        <div>
                            <h6 class="text-secondary small text-uppercase mb-1" style="color: var(--secondary-accent) !important;">
                                <i class="fa-solid fa-mobile-screen me-1"></i> Experiencia Digital (App Qhati):
                            </h6>
                            <p class="small text-light mb-0"><?= $item['tecnologico'] ?></p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?>