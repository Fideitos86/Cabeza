<?php
$activeTab = 'software';
include 'header.php';


$appName        = "Qhati: Vital Care";
$stackTecnico   = ["Flutter / React Native", "Node.js (Express)", "Firebase / PostgreSQL", "IA Predictiva (TensorFlow Lite)"];
$audiencia      = "Estudiantes universitarios, programadores y trabajadores nocturnos propensos a la deshidratación y desnutrición por estrés.";
?>


<div class="custom-card p-4 mb-4">
    
    
    <div class="d-flex justify-content-between align-items-center border-bottom border-secondary pb-3 mb-4 flex-wrap">
        <div>
            <h3 class="text-info mb-1"><i class="fa-solid fa-mobile-screen-button me-2"></i>Propuesta de Software: "<?= $appName ?>"</h3>
            <p class="text-light small mb-0">Reinterpretación tecnológica del mito del Qhati Qhati para la preservación del autocuidado nocturno</p>
        </div>
        <span class="badge bg-info text-dark fs-6 px-3 py-2 rounded-pill fw-bold mt-2 mt-md-0">
            <i class="fa-solid fa-code me-1"></i> Mención: Desarrollo de Software
        </span>
    </div>

    
    <div class="alert alert-dark border-info p-4 mb-4 shadow-sm">
        <h5 class="text-warning mb-3">
            <i class="fa-solid fa-diagram-next me-2"></i>Secuencia de Interacción del Sistema (Flujo Requerido)
        </h5>
        <div class="row g-3 text-center align-items-center">
            <div class="col-md-3">
                <div class="bg-dark p-3 rounded border border-secondary h-100">
                    <span class="badge bg-secondary mb-2">Paso 1</span>
                    <h6 class="text-warning mb-1"><i class="fa-solid fa-user me-1"></i> Usuario</h6>
                    <p class="small text-light mb-0">Inti Moderno concluyendo su jornada nocturna frente a la pantalla.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-dark p-3 rounded border border-primary h-100">
                    <span class="badge bg-primary mb-2">Paso 2</span>
                    <h6 class="text-info mb-1"><i class="fa-solid fa-right-to-bracket me-1"></i> Entrada</h6>
                    <p class="small text-light mb-0">Check-in nocturno: Registro rápido de vaso de agua e ingesta de cena ligera antes de dormir.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-dark p-3 rounded border border-info h-100">
                    <span class="badge bg-info text-dark mb-2">Paso 3</span>
                    <h6 class="text-info mb-1"><i class="fa-solid fa-gears me-1"></i> Proceso</h6>
                    <p class="small text-light mb-0">El algoritmo procesa los datos de salud y nutre/energiza místicamente al Avatar Guardián Qhati.</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="bg-dark p-3 rounded border border-success h-100">
                    <span class="badge bg-success mb-2">Paso 4</span>
                    <h6 class="text-success mb-1"><i class="fa-solid fa-square-check me-1"></i> Resultado</h6>
                    <p class="small text-light mb-0">Ejecución del "Vuelo Reparador", bloqueo de notificaciones y recompensa de salud al despertar.</p>
                </div>
            </div>
        </div>
    </div>

    
    <h4 class="text-warning border-bottom border-secondary pb-2 mb-4">
        <i class="fa-solid fa-layer-group me-2"></i>Diseño de Interfaz & Mockups (3 Pantallas Clave)
    </h4>

    <div class="row g-4 mb-5">
        
        
        <div class="col-lg-4">
            <div class="card bg-dark border-secondary h-100 text-center shadow-sm">
                <div class="position-relative p-3 bg-black border-bottom border-secondary">
                    <img src="img/op1.jpeg" alt="Pantalla 1" class="img-fluid mockup-img rounded shadow" style="max-height: 420px;">
                </div>
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="fa-solid fa-ghost me-2"></i>Pantalla 1: Home / Estado del Qhati</h5>
                    <p class="card-text small text-light">
                        Muestra el estado místico del avatar sobre un fondo andino dinámico. Si el usuario no ha consumido agua ni alimentos, el avatar luce pálido, con ojos sedientos y envuelto en auras débiles.
                    </p>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card bg-dark border-secondary h-100 text-center shadow-sm">
                <div class="position-relative p-3 bg-black border-bottom border-secondary">
                    <img src="img/op2.jpeg" alt="Pantalla 2" class="img-fluid mockup-img rounded shadow" style="max-height: 420px;">
                </div>
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="fa-solid fa-glass-water me-2"></i>Pantalla 2: Check-In Nocturno</h5>
                    <p class="card-text small text-light">
                        Módulo de entrada intuitivo de 2 pasos simples. Permite marcar mediante deslizadores rápidos el número de vasos de agua bebidos y la confirmación de ingesta de alimentos antes de activar el modo descanso.
                    </p>
                </div>
            </div>
        </div>

        
        <div class="col-lg-4">
            <div class="card bg-dark border-secondary h-100 text-center shadow-sm">
                <div class="position-relative p-3 bg-black border-bottom border-secondary">
                    <img src="img/op3.jpeg" alt="Pantalla 3" class="img-fluid mockup-img rounded shadow" style="max-height: 420px;">
                </div>
                <div class="card-body">
                    <h5 class="card-title text-info"><i class="fa-solid fa-wand-magic-sparkles me-2"></i>Pantalla 3: Vuelo Reparador</h5>
                    <p class="card-text small text-light">
                        Pantalla de recompensa visual. El avatar recupera su resplandor dorado celestial y realiza un vuelo ágil sobre los picos nevados, otorgando 'Gotas de Manantial' gamificadas al despertar.
                    </p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="bg-dark p-4 rounded border border-secondary h-100">
                <h5 class="text-warning mb-3"><i class="fa-solid fa-microchip me-2"></i>Arquitectura & Tech Stack</h5>
                <ul class="list-group list-group-flush bg-transparent">
                    <li class="list-group-item bg-transparent text-light border-secondary">
                        <strong class="text-info">Frontend Móvil:</strong> React Native / Flutter (Multiplataforma iOS & Android).
                    </li>
                    <li class="list-group-item bg-transparent text-light border-secondary">
                        <strong class="text-info">Backend API:</strong> Node.js con Framework Express y GraphQL.
                    </li>
                    <li class="list-group-item bg-transparent text-light border-secondary">
                        <strong class="text-info">Base de Datos:</strong> PostgreSQL para métricas y Firebase para tiempo real.
                    </li>
                    <li class="list-group-item bg-transparent text-light border-secondary">
                        <strong class="text-info">Gamificación:</strong> Canvas / Lottie Animations para renderizado del Qhati.
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-md-6">
            <div class="bg-dark p-4 rounded border border-secondary h-100">
                <h5 class="text-warning mb-3"><i class="fa-solid fa-bullseye me-2"></i>Impacto & Valor Educativo</h5>
                <p class="small text-light">
                    La propuesta une la ciencia del desarrollo de software con la preservación del patrimonio oral andino:
                </p>
                <div class="p-2 bg-black bg-opacity-50 rounded border border-secondary small mb-2">
                    <strong class="text-success"><i class="fa-solid fa-check me-1"></i> Prevención de Desnutrición:</strong> Reduce desórdenes de sueño y cuadros fatiga crónica en universitarios.
                </div>
                <div class="p-2 bg-black bg-opacity-50 rounded border border-secondary small">
                    <strong class="text-info"><i class="fa-solid fa-heart me-1"></i> Rescate Cultural:</strong> Mantiene viva la tradición oral mediante el lenguaje de la tecnología moderna.
                </div>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?> 