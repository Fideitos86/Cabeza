<?php
$activeTab = 'storyboard';
include 'header.php';


 $duracionTotal    = "01:25 min (120 segundos)";
$duracionRelato   = "42 segundos (0:00 - 0:42)";
$duracionSoftware = "21 segundos (0:42 - 1:03)";
$duracionCierre   = "25 segundos (1:03 - 1:25)";
$formatoAspecto   = "16:9 Full HD (1920x1080)";


$escenas = [
    [
        "numero"      => 1,
        "plano"       => "Plano General / Secuencia Nocturna",
        "duracion"    => "9 seg (0:00 - 0:09)",
        "imagen"      => "img/imgc1.jpeg",
        "descripcion" => "Inti camina cansado por el altiplano andino al atardecer. Entra a su humilde choza de paja y piedra, ignora la comida fresca servida sobre la mesa y se acuesta a dormir de inmediato.",
        "audio"       => "Música instrumental andina suave (quena y charango con tono melancólico). Efecto de viento soplando en las alturas.",
        "locucion"    => "'En los Andes, Inti concluye un duro día. Agotado, comete un gran error irse a dormir sin comer ni beber.'"
    ],
    [
        "numero"      => 2,
        "plano"       => "Plano Medio Místico / Desprendimiento",
        "duracion"    => "5 seg (0:09 - 0:14)",
        "imagen"      => "img/imgc2.jpeg",
        "descripcion" => "Noche profunda. El cuerpo de Inti yace inmóvil en la cama. Una mística aura azul rodea su cabeza, la cual se desprende sutilmente del cuello y sale flotando por la pequeña ventana de la choza.",
        "audio"       => "Susurros místicos en eco produciendo el característico sonido rítmico: 'Qati-qati-qati-qati'.",
        "locucion"    => "'A medianoche, la sed transforma su espíritu en el Qhati Qhati, una cabeza flotante condenada a volar en la oscuridad.'"
    ],
    [
        "numero"      => 3,
        "plano"       => "Plano Contrapicado / Vuelo Desorientado",
        "duracion"    => "5 seg (0:14 - 0:19)",
        "imagen"      => "img/imgc3.jpeg",
        "descripcion" => "La cabeza vuela en picada y zozobra sobre inmensos abismos y cañones andinos. Expresión de pánico y desorientación en el rostro flotante al sentirse arrastrada por el aire.",
        "audio"       => "Sonido fuerte de viento de altitud en aumento y percusión retumbante de tensión.",
        "locucion"    => "'Asustado y fuera de control, Inti teme no regresar jamás a su cuerpo.'"
    ],
    [
        "numero"      => 4,
        "plano"       => "Primer Plano / Visión del Mentor",
        "duracion"    => "12 seg (0:19 - 0:31)",
        "imagen"      => "img/imgc4.jpeg",
        "descripcion" => "El rostro sabio y translúcido de Mama Rosa (la abuela) se perfila entre las estrellas del cielo nocturno. Señala con un haz de luz resplandeciente hacia la cima nevada de la montaña.",
        "audio"       => "Voz en eco cavernosa y serena sobrefondo musical celestial.",
        "locucion"    => "Voz de Mama Rosa: ' Nutre tu alma, hijo. Busca el manantial...' 'Al recordar el consejo de su abuela, decide actuar y buscar el agua sagrada'",
    ],
    [
        "numero"      => 5,
        "plano"       => "Plano Detalle / Tensión y Espinas",
        "duracion"    => "5 seg (0:31 - 0:36)",
        "imagen"      => "img/imgc5.jpeg",
        "descripcion" => "La cabeza se aproxima a la cumbre pero fuertes ráfagas la empujan contra arbustos de tola. Su cabello se enreda bruscamente mientras los primeros rayos dorados del amanecer comienzan a iluminar los picos.",
        "audio"       => "Efecto de ramas quebrándose, respiración agitada y crescendo dramático de cuerdas.",
        "locucion"    => "'Matorrales de espinas atrapan su cabello. El tiempo corre y el sol está a punto de asomar.'"
    ],
    [
        "numero"      => 6,
        "plano"       => "Plano Holandés / El Manantial Sagrado",
        "duracion"    => "5 seg (0:36 - 0:41)",
        "imagen"      => "img/imgc6.jpeg",
        "descripcion" => "La cabeza logra soltarse dejando un mechón atrapado en las espinas. Cae a la orilla y bebe una gota brillante de agua pura. Inmediatamente, una luz dorada envuelve su rostro, relajándolo por completo y permitiéndole salir volando a toda velocidad.",
        "audio"       => "Efecto sonoro de sorbo de agua cristalina y sonido resplandeciente mágico.",
        "locucion"    => "'Justo a tiempo, el agua le devuelve la vitalidad para emprender el vuelo de regreso'"
    ],
    [
        "numero"      => 7,
        "plano"       => "Plano Medio / Usuario Moderno",
        "duracion"    => "8 seg (0:41 - 0:49)",
        "imagen"      => "img/imgc7.jpeg",
        "descripcion" => "Inti versión moderna está trabajando hasta tarde frente a su laptop. Su rostro luce cansado y pálido. De pronto, su smartphone emite un resplandor azul vibrante.",
        "audio"       => "Notificación electrónica futurista de la app móvil y pulso rítmico moderno Synthwave.",
        "locucion"    => "'Hoy, el ritmo de vida nos hace repetir esa misma historia: nos acostamos agotados, descuidando nuestras necesidades vitales'"
    ],
    [
        "numero"      => 8,
        "plano"       => "Primer Plano / Interfaz UI App Qhati",
        "duracion"    => "8 seg (0:49 - 0:57)",
        "imagen"      => "img/imgc8.jpeg",
        "descripcion" => "Plano detallado del teléfono. La App 'Qhati: Vital Care' muestra al avatar místico sediento. El usuario presiona los botones 'Registrar Vaso de Agua' y 'Cena Ligera'. El avatar recarga su energía dorada.",
        "audio"       => "Sonidos de interfaz táctil limpios (clicks, confirmación de logro y gotas de agua digitales).",
        "locucion"    => "'Para transformar esta rutina nace Qhati: Vital Care. Con un simple registro, recargas a tu avatar y garantizas tu descanso.'"
    ],
    [
        "numero"      => 9,
        "plano"       => "Plano Medio / Descanso Reparador",
        "duracion"    => "6 seg (0:57 - 1:03)",
        "imagen"      => "img/imgc9.jpeg",
        "descripcion" => "Inti sonríe, toma un vaso de agua real que tiene al lado de la computadora, apaga la laptop y se acuesta en su cama a descansar plácidamente.",
        "audio"       => "Música ambiental relajante con  instrumentos andinos.",
        "locucion"    => "'Te guía a tomar la decisión de cuidar tu cuerpo antes de descansar. Qhati: Cuida tu energía, transforma tu descanso'"
    ],
    [
        "numero"      => 10,
        "plano"       => "Pantalla Dividida / Cierre y Créditos",
        "duracion"    => "22 seg (1:03 - 1:25)",
        "imagen"      => "img/imgc10.jpeg",
        "descripcion" => "Pantalla dividida. Izquierda: Inti ancestral sonriendo al amanecer. Derecha: Inti moderno abriendo las cortinas de su cuarto al sol. Aparecen los créditos finales y logo.",
        "audio"       => "Acorde final armónico con crescendo triunfal y desvanecimiento progresivo a silencio.",
        "locucion"    => "'Qhati: Conecta con tus raíces, cuida tu descanso.'"
    ]
];
?>


<div class="custom-card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-3 flex-wrap">
        <div>
            <h3 class="text-warning mb-1"><i class="fa-solid fa-clapperboard me-2"></i>Guion Audiovisual & Storyboard Cinemático</h3>
            <p class="text-light small mb-0">Estructura de producción dividida en 10 escenas clave para el cortometraje de 2 minutos</p>
        </div>
        <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill mt-2 mt-md-0">
            <i class="fa-solid fa-film me-1"></i> Formato <?= $formatoAspecto ?>
        </span>
    </div>

    
    <div class="row g-3 mb-4 text-center">
        <div class="col-md-3">
            <div class="bg-dark p-3 rounded border border-secondary">
                <small class="text-light d-block text-uppercase">Duración Total</small>
                <strong class="text-info fs-5"><?= $duracionTotal ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-dark p-3 rounded border border-secondary">
                <small class="text-light d-block text-uppercase">Parte A: Mito Ancestral</small>
                <strong class="text-warning fs-5"><?= $duracionRelato ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-dark p-3 rounded border border-secondary">
                <small class="text-light d-block text-uppercase">Parte B: Software App</small>
                <strong class="text-info fs-5"><?= $duracionSoftware ?></strong>
            </div>
        </div>
        <div class="col-md-3">
            <div class="bg-dark p-3 rounded border border-secondary">
                <small class="text-light d-block text-uppercase">Parte C: Cierre / Créditos</small>
                <strong class="text-danger fs-5"><?= $duracionCierre ?></strong>
            </div>
        </div>
    </div>

    
    <div class="row g-4">
        <?php foreach ($escenas as $e): ?>
            <div class="col-lg-6">
                <div class="card bg-dark border-secondary h-100 shadow-sm overflow-hidden">
                    
                    
                    <div class="position-relative bg-black border-bottom border-secondary text-center" style="min-height: 220px;">
                        
                        
                        <img src="<?= $e['imagen'] ?>" alt="Escena <?= $e['numero'] ?>" class="card-img-top img-fluid object-fit-cover w-100 rounded" style="max-height: 300px; aspect-ratio: 16/9;">
                        
                       
                        <span class="position-absolute top-0 start-0 bg-danger text-white px-3 py-1 fw-bold rounded-end small shadow">
                            Escena <?= $e['numero'] ?>
                        </span>
                        
                        
                        <span class="position-absolute top-0 end-0 bg-dark text-info px-2 py-1 small border-start border-bottom border-secondary rounded-start shadow">
                            <i class="fa-solid fa-clock me-1"></i><?= $e['duracion'] ?>
                        </span>
                    </div>

                    
                    <div class="card-body">
                        <h5 class="card-title text-warning mb-2">
                            <i class="fa-solid fa-video me-2"></i><?= $e['plano'] ?>
                        </h5>
                        <p class="card-text small text-light mb-3"><?= $e['descripcion'] ?></p>
                        
                        <div class="p-2 bg-black bg-opacity-50 rounded border border-secondary small mb-2">
                            <strong class="text-info"><i class="fa-solid fa-music me-1"></i> Diseño Sonoro & Audio:</strong>
                            <span class="text-light"><?= $e['audio'] ?></span>
                        </div>

                        <div class="p-2 bg-black bg-opacity-50 rounded border border-secondary small">
                            <strong class="text-danger"><i class="fa-solid fa-microphone me-1"></i> Voz en Off / Locución:</strong>
                            <span class="text-light fst-italic"><?= $e['locucion'] ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include 'footer.php'; ?> 