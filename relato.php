<?php
$activeTab = 'relato';
include 'header.php';


$relatoNombre = "La Leyenda del Qhati Qhati (Qati Qati)";
$relatoFuente = "Carrera de Literatura - Tradición Oral Andina";
$appName      = "Qhati: Vital Care";
?>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="custom-card p-4 h-100">
            <h3 class="text-info border-bottom border-secondary pb-2 mb-3">
                <i class="fa-solid fa-scroll me-2"></i>Relato Original Elegido
            </h3>
            <div class="mb-3">
                <p class="mb-1"><strong>Título del Relato:</strong> <span class="text-warning"><?= $relatoNombre ?></span></p>
                <p class="mb-1"><strong>Fuente / Origen:</strong> <span class="text-light"><?= $relatoFuente ?></span></p>
                <p class="mb-0"><strong>Contexto Cultural:</strong> Comunitario / Altiplano Andino (Sin tecnología).</p>
            </div>
            
            <hr class="border-secondary">
            
            <h5 class="text-warning"><i class="fa-solid fa-book-open me-2"></i>Texto Completo de la Leyenda</h5>
            <div class="p-3 bg-dark rounded border border-secondary text-light small style-scroll" style="max-height: 320px; overflow-y: auto;">
                <p>En las altas montañas de los Andes, existe una historia mágica sobre el <strong>QATI QATI</strong>, una cabeza que vuela por los cielos nocturnos. Cuentan que el QATI QATI es una persona que se fue a dormir sin comer o beber, y ahora su cabeza sale a volar con mucha sed. Pero aquí viene lo interesante: si se aleja mucho o su cabello se enreda en los arbustos, la persona se va para siempre.</p>
                
                <p>El QATI QATI comienza su vuelo en la oscuridad de la noche, y a medida que vuela, hace un sonido especial que se escucha como <em>"QATI-QATI-QATI-QATI"</em>. Es como si el viento mismo estuviera tocando una canción para él. Pero hay algo triste en esta historia: cuando el sol empieza a asomarse en el horizonte, el QATI QATI tiene que detener su vuelo. Es como si su historia se apagara con la luz del día.</p>
                
                <p class="mb-0">Así que, en las noches mágicas de los Andes, el QATI QATI nos enseña que es importante no ir a la cama sin comer o beber, y que debemos cuidar de nosotros mismos. También nos recuerda que, como el sol que sale cada mañana, la vida puede ser corta y valiosa, y debemos aprovechar cada momento.</p>
            </div>
            
            <div class="mt-3 alert alert-dark border-warning">
                <strong class="text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i> Regla del Desafío:</strong> El relato conserva su contexto original intacto en los primeros min del video narrativo sin introducir tecnología artificialmente.
            </div>
        </div>
    </div>

   
    <div class="col-lg-6">
        <div class="custom-card p-4 h-100">
            <h3 class="text-info border-bottom border-secondary pb-2 mb-3">
                <i class="fa-solid fa-arrows-rotate me-2"></i>Adaptación Contemporánea
            </h3>
            
            <h5 class="text-warning"><i class="fa-solid fa-user-injured me-2"></i>1. Problema Humano</h5>
            <p class="text-light">
                El agotamiento por el ritmo de vida acelerado hace que las personas olviden atender sus necesidades vitales básicas antes de dormir (cenar e hidratarse). Esto genera déficit de energía, estrés nocturno y pesadillas, equivalentes al "vuelo agónico del Qhati Qhati".
            </p>

            <hr class="border-secondary">

            <h5 class="text-warning"><i class="fa-solid fa-code me-2"></i>2. Reinterpretación desde Desarrollo de Software</h5>
            <p class="text-light">
                Para resolver esta necesidad en el escenario actual, se propone crear <strong><?= $appName ?></strong>, una aplicación móvil gamificada de autocuidado nocturno.
            </p>

            <div class="custom-card p-3 border-info my-3">
                <h6 class="text-info mb-2"><i class="fa-solid fa-ghost me-2"></i>El Avatar Guardián ("Tu Qhati")</h6>
                <p class="small text-light mb-0">
                    Al usuario se le asigna un avatar místico. Si el usuario no registra agua ni cena antes de dormir, el avatar luce sediento y débil. Al cumplir con el registro, el avatar recupera un brillo dorado y realiza un "vuelo reparador" que premia al usuario al despertar.
                </p>
            </div>

            <h5 class="text-warning"><i class="fa-solid fa-bullseye me-2"></i>3. Lección Transmitida</h5>
            <p class="text-light mb-0">
                La tecnología actual actúa como puente para rescatar la sabiduría ancestral andina: el autocuidado es el pilar fundamental para valorar nuestra vida y empezar cada día con energía.
            </p>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?> 