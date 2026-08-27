<?php
$activeTab = 'ia';
include 'header.php';
?>

<div class="custom-card p-4 mb-4">
    <h3 class="text-warning mb-3"><i class="fa-solid fa-brain me-2"></i>Evidencia Documentada de Inteligencia Artificial</h3>
    <p class="text-light small">Bitácora de refinamiento de prompts para asegurar la precisión folclórica andina sin incurrir en anacronismos visuales.</p>
    
    <div class="table-responsive">
        <table class="table table-dark table-striped align-middle border-secondary mb-3">
            <thead>
                <tr class="text-info text-center">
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
                    
                  
                    <td class="text-center">
                        <div class="p-2 bg-black rounded border border-secondary">
                            <img src="img/pp1.jpeg" alt="Resultado Inicial 1" class="img-fluid rounded mb-2 shadow" style="max-height: 120px; object-fit: cover;">
                            <p class="small text-light mb-0">Cabeza robotizada volando sobre rascacielos.</p>
                        </div>
                    </td>
                    
                    <td class="text-center"><span class="text-danger small fw-bold">Pérdida del contexto folclórico andino.</span></td>
                    
                    <td><small class="text-light">"Cabeza mística flotante con cabello largo andino, rastro de luz azul sobre picos nevados, estilo pintura digital acuarela"</small></td>
                    
                    
                    <td class="text-center">
                        <div class="p-2 bg-black rounded border border-secondary">
                            <img src="img/3i.jpeg" alt="Resultado Mejorado 1" class="img-fluid rounded mb-2 shadow" style="max-height: 120px; object-fit: cover;">
                            <span class="badge bg-success mt-1">Excelente precisión folclórica</span>
                        </div>
                    </td>
                </tr>

                
                <tr>
                    <td><small class="text-light">"Inti usando una app móvil en su choza colonial"</small></td>
                    
                    
                    <td class="text-center">
                        <div class="p-2 bg-black rounded border border-secondary">
                            <img src="img/pp3.jpeg" alt="Resultado Inicial 2" class="img-fluid rounded mb-2 shadow" style="max-height: 120px; object-fit: cover;">
                            <p class="small text-light mb-0">Inti sosteniendo un smartphone de madera en el siglo XVIII.</p>
                        </div>
                    </td>
                    
                    <td class="text-center"><span class="text-danger small fw-bold">Anacronismo histórico en la capa ancestral.</span></td>
                    
                    <td><small class="text-light">"Joven pastor andino descansando en choza humilde de paja al atardecer, sin elementos modernos, iluminación cálida"</small></td>
                    
                    
                    <td class="text-center">
                        <div class="p-2 bg-black rounded border border-secondary">
                            <img src="img/pp5.jpeg" alt="Resultado Mejorado 2" class="img-fluid rounded mb-2 shadow" style="max-height: 120px; object-fit: cover;">
                            <span class="badge bg-success mt-1">Respeto del contexto histórico</span>
                        </div>
                    </td> 
                </tr>
            </tbody>
        </table>
    </div>

    <h5 class="text-info mt-4"><i class="fa-solid fa-wrench me-2"></i>Herramientas de IA Utilizadas</h5>
    <div class="d-flex flex-wrap gap-2">
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-robot me-1 text-warning"></i> ChatGPT (Guion y Prompts)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-image me-1 text-info"></i> Gemini / PixArt-alpha / Midjourney (Generación de Imágenes)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-film me-1 text-danger"></i> PixelVerse (Generación y Animación de Video)</span>
        <span class="badge bg-secondary p-2"><i class="fa-solid fa-microphone me-1 text-success"></i> ElevenLabs (Voz en Off)</span>
    </div>
</div>

<?php include 'footer.php'; ?>