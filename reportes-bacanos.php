<?php
/**
 * Plugin Name: Reportes Bacanos
 * Description: Herramienta de Bienestar Animal Cuba (BAC) usada en la creación de plantillas de reportes para compartir en Redes Sociales y Servicios de Mensajería.
 * Version: 2.1
 */

if (!defined('ABSPATH')) exit;

add_shortcode('reportes_bacanos', 'reportes_bacanos');

function reportes_bacanos() {
    static $cdn_cargados = false;

    $estados = [
        'perdido'          => ['color' => '#026361', 'texto' => '#fff', 'icono' => 'fa-circle-exclamation', 'header' => '¡AYÚDANOS A ENCONTRARLO!'],
        'actualizacion'    => ['color' => '#2C6EB6', 'texto' => '#fff', 'icono' => 'fa-rotate', 'header' => 'ACTUALIZACIÓN'],
        'adoptado'         => ['color' => '#702CB7', 'texto' => '#fff', 'icono' => 'fa-heart', 'header' => '¡FELIZMENTE ADOPTADO!'],
        'adoptame'         => ['color' => '#AB076B', 'texto' => '#fff', 'icono' => 'fa-paw', 'header' => '¡ADOPCIÓN RESPONSABLE!'],
        'evolucion'        => ['color' => '#3C5C1D', 'texto' => '#fff', 'icono' => 'fa-chart-line', 'header' => 'EVOLUCIÓN'],
        'fallecido'        => ['color' => '#2B2B2B', 'texto' => '#fff', 'icono' => 'fa-dove', 'header' => 'VOLASTE AL CIELO'],
        'hogar_temporal'   => ['color' => '#770286', 'texto' => '#fff', 'icono' => 'fa-house', 'header' => 'BUSCA HOGAR TEMPORAL'],
        'medicamento'      => ['color' => '#3A1E02', 'texto' => '#fff', 'icono' => 'fa-pills', 'header' => 'NECESITA MEDICAMENTO'],
        'rescatado'        => ['color' => '#dcb62d', 'texto' => '#fff', 'icono' => 'fa-hand-holding-heart', 'header' => '¡RESCATADO!'],
        'transporte'       => ['color' => '#8C5C00', 'texto' => '#fff', 'icono' => 'fa-truck', 'header' => 'BUSCA TRANSPORTE'],
        'abandonado'       => ['color' => '#004992', 'texto' => '#fff', 'icono' => 'fa-box-open', 'header' => 'FUE ABANDONADO'],
        'accidentado'      => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-truck-medical', 'header' => 'ACCIDENTADO'],
        'atropello'        => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-car-side', 'header' => 'ATROPELLADO'],
        'herido'           => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-bandage', 'header' => 'HERIDO'],
        'maltrato_animal'  => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-ban', 'header' => 'ALTO AL MALTRATO ANIMAL'],
        'mutilacion'       => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-bone', 'header' => 'MUTILADO'],
        'nodriza'          => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-baby-bottle', 'header' => 'BUSCA NODRIZA'],
        'rec_economica'    => ['color' => '#910B0B', 'texto' => '#fff', 'icono' => 'fa-hand-holding-dollar', 'header' => 'RECOLECCIÓN ECONÓMICA'],
    ];

    $estados_con_tel_fijo = ['adoptame', 'adoptado', 'hogar_temporal'];
    $tel_fijo_bac = '+34 607 05 69 94';

    ob_start();
    ?>


<?php if (!$cdn_cargados): $cdn_cargados = true; ?>
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&amp;family=Poppins:wght@400;600;700;800&amp;display=swap" rel="stylesheet">
<?php endif; ?>
<div class="wpm-generator-wrapper">
    <div class="wpm-layout">
        <div class="wpm-form-panel">
            <h2 class="wpm-titulo-form"><i class="fas fa-pen"></i> Nuevo Reporte</h2>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-tag"></i> Tipo de Reporte</label>
                    <select id="wpm-estado" class="wpm-select">
                        <?php foreach ($estados as $key => $e): ?>
                        <option value="<?= esc_attr($key) ?>"
                            data-color="<?= esc_attr($e['color']) ?>"
                            data-texto="<?= esc_attr($e['texto']) ?>"
                            data-icono="<?= esc_attr($e['icono']) ?>"
                            data-header="<?= esc_attr($e['header']) ?>"
                            data-tel-fijo="<?= in_array($key, $estados_con_tel_fijo) ? '1' : '0' ?>">
                            <?= esc_html(ucwords(str_replace('_', ' ', $key))) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-calendar-alt"></i> Fecha del reporte</label>
                    <input type="date" id="wpm-fecha-reporte" class="wpm-input">
                </div>
            </div>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-paw"></i> Nombre del animalito <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <input type="text" id="wpm-nombre" class="wpm-input" placeholder="Ej: Max, Luna, etc.">
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-calendar"></i> Edad aproximada <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <input type="text" id="wpm-edad" class="wpm-input" placeholder="Ej: 2 años, 3 meses">
                </div>
            </div>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-venus-mars"></i> Sexo <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <select id="wpm-sexo" class="wpm-select">
                        <option value="">No especifica</option>
                        <option value="Macho">Macho</option>
                        <option value="Hembra">Hembra</option>
                    </select>
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-paw"></i> Especie <span class="wpm-opcional">(opcional)</span></label>
                    <select id="wpm-especie" class="wpm-select">
                        <option value="">No especifica</option>
                        <option value="perro">Perro</option>
                        <option value="gato">Gato</option>
                        <option value="ave">Ave</option>
                        <option value="reptil">Reptil</option>
                        <option value="pez">Pez</option>
                        <option value="conejo">Conejo</option>
                        <option value="hamster">Hámster</option>
                        <option value="otro">Otro</option>
                    </select>
                    <div class="wpm-field-extra" id="wpm-field-especie-otro" style="display:none">
                        <input type="text" id="wpm-especie-otro" class="wpm-input" placeholder="Especifica la especie">
                    </div>
                </div>
            </div>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-ruler"></i> Raza <span class="wpm-opcional">(opcional)</span></label>
                    <select id="wpm-raza" class="wpm-select">
                        <option value="">No especifica</option>
                    </select>
                    <div class="wpm-field-extra" id="wpm-field-raza-otro" style="display:none">
                        <input type="text" id="wpm-raza-otro" class="wpm-input" placeholder="Otra raza">
                    </div>
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-arrows-alt-v"></i> Tamaño <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <select id="wpm-tamano" class="wpm-select">
                        <option value="">No especifica</option>
                        <option value="Pequeño">Pequeño</option>
                        <option value="Mediano">Mediano</option>
                        <option value="Grande">Grande</option>
                    </select>
                </div>
            </div>

            <div class="wpm-field" id="wpm-field-sanitario">
                <label><i class="fas fa-check-circle"></i> Estado / Condición <span class="wpm-opcional">(opcional)</span></label>
                <div class="wpm-checkbox-group" id="wpm-estado-sanitario">
                    <label class="wpm-checkbox-label" id="wpm-label-san1">
                        <input type="checkbox" id="wpm-san1" value="">
                        <span id="wpm-san1-text"></span>
                    </label>
                    <label class="wpm-checkbox-label" id="wpm-label-san2">
                        <input type="checkbox" id="wpm-san2" value="">
                        <span id="wpm-san2-text"></span>
                    </label>
                    <label class="wpm-checkbox-label" id="wpm-label-san3">
                        <input type="checkbox" id="wpm-san3" value="">
                        <span id="wpm-san3-text"></span>
                    </label>
                </div>
            </div>

            <div class="wpm-field">
                <label><i class="fas fa-info-circle"></i> Señas particulares <span class="wpm-opcional">(opcional)</span></label>
                <textarea id="wpm-senias" class="wpm-textarea" rows="2" placeholder="Ej: Mancha blanca en el pecho, collar rojo"></textarea>
            </div>

            <div class="wpm-field" id="wpm-field-ultima-vez">
                <label><i class="fas fa-clock"></i> Última vez visto <span class="wpm-opcional">(opcional)</span></label>
                <input type="text" id="wpm-ultima-vez" class="wpm-input" placeholder="Ej: Hace 3 días, ayer a la tarde">
            </div>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-map-marker-alt"></i> Provincia <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <select id="wpm-provincia" class="wpm-select">
                        <option value="">Selecciona provincia</option>
                    </select>
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-map-pin"></i> Municipio <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <select id="wpm-municipio" class="wpm-select">
                        <option value="">Selecciona municipio</option>
                    </select>
                </div>
            </div>

            <div class="wpm-field">
                <label><i class="fas fa-road"></i> Dirección de reparto <span class="wpm-opcional">(opcional)</span></label>
                <textarea id="wpm-direccion" class="wpm-textarea" rows="2" placeholder="Ej: Calle 123, entre A y B, reparto"></textarea>
            </div>

            <div class="wpm-field-row">
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-phone"></i> Teléfono de contacto <span class="wpm-obligatorio">* <span class="wpm-requerido-texto">(Requerido)</span></span></label>
                    <input type="tel" id="wpm-telefono" class="wpm-input" placeholder="Ej: +53 5X XXX XXXX" oninput="this.value=this.value.replace(/[^0-9+]/g,'')">
                </div>
                <div class="wpm-field wpm-field-half">
                    <label><i class="fas fa-user"></i> Tutor/a <span class="wpm-opcional">(opcional)</span></label>
                    <input type="text" id="wpm-tutor" class="wpm-input" placeholder="Nombre del tutor">
                </div>
            </div>

            <div class="wpm-field">
                <label><i class="fas fa-image"></i> Fotos <span style="color:#e74c3c">*</span> <span class="wpm-opcional">(máx. 3, mín. 1)</span></label>
                <div class="wpm-cuadros-foto" id="wpm-cuadros-foto">
                    <div class="wpm-cuadro-foto" data-idx="0"><i class="fas fa-plus"></i></div>
                    <div class="wpm-cuadro-foto" data-idx="1"><i class="fas fa-plus"></i></div>
                    <div class="wpm-cuadro-foto" data-idx="2"><i class="fas fa-plus"></i></div>
                    <input type="file" id="wpm-fotos" accept="image/*" multiple>
                </div>
            </div>
        </div>

        <div class="wpm-preview-panel">
            <div class="wpm-titulo-preview"><i class="fas fa-eye"></i> Vista Previa</div>
            <div class="wpm-plantilla-contenedor" id="wpm-plantilla-contenedor">
                <div class="wpm-plantilla-scale" id="wpm-plantilla-scale">
                <div class="wpm-plantilla" id="wpm-plantilla">
                    <div class="wpm-plantilla-header" id="wpm-plantilla-header" style="color:#fff">
                        <div class="wpm-plantilla-header-left">
                            <i class="fas fa-circle-exclamation" id="wpm-plantilla-icono"></i>
                            <span id="wpm-plantilla-titulo">¡AYÚDANOS A ENCONTRARLO!</span>
                            <span id="wpm-plantilla-nombre"></span>
                        </div>
                        <div class="wpm-plantilla-header-right">
                            <span id="wpm-plantilla-fecha-header"></span>
                            <img class="wpm-plantilla-logo" id="wpm-plantilla-logo" src="https://bacuba.org/wp-content/uploads/2023/08/cropped-Logo-BAC-2023_imago-e1731737732982.png" alt="BAC">
                        </div>
                    </div>

                    <div class="wpm-plantilla-fotos" id="wpm-plantilla-fotos">
                        <div class="wpm-fotos-placeholder">
                            <i class="fas fa-camera"></i>
<span>Agrega 1-3 fotos</span>
                        </div>
                    </div>

                    <div class="wpm-plantilla-datos" id="wpm-plantilla-datos">
                        <div class="wpm-datos-grid">
                        <div class="wpm-dato">
                            <i class="fas fa-calendar"></i>
                            <span id="wpm-dato-edad">Edad</span>
                        </div>
                        <div class="wpm-dato">
                            <i class="fas fa-arrows-alt-v"></i>
                            <span id="wpm-dato-tamano">Tamaño</span>
                        </div>
                        <div class="wpm-dato">
                            <i class="fas fa-venus-mars"></i>
                            <span id="wpm-dato-sexo">Sexo</span>
                        </div>
                        <div class="wpm-dato wpm-dato-sanitario" id="wpm-dato-sanitario-wrapper">
                            <i class="fas fa-check-circle"></i>
                            <span id="wpm-dato-sanitario"></span>
                        </div>
                        <div class="wpm-dato">
                            <i class="fas fa-location-dot"></i>
                            <span id="wpm-dato-zona">Ubicación</span>
                        </div>
                        <div class="wpm-dato">
                            <i class="fas fa-phone"></i>
                            <span id="wpm-dato-tel">Teléfono</span>
                        </div>
                        </div>
                        <div class="wpm-plantilla-datos-footer">
                            <span class="wpm-df-left"><i class="fab fa-instagram"></i> @bac_org</span>
                            <span class="wpm-df-center">Juntos por el Bienestar Animal</span>
                            <span class="wpm-df-right"><i class="fas fa-globe"></i> bacuba.org</span>
                        </div>
                    </div>
                    <div class="wpm-dato-fecha" id="wpm-dato-fecha">--/--/----</div>
                </div>
                </div>
            </div>

            <div class="wpm-texto-gen">
                <label><i class="fas fa-align-left"></i> Texto para publicar</label>
                <div class="wpm-texto-gen-wrapper">
                    <textarea id="wpm-texto-generado" class="wpm-textarea-gen" rows="8" readonly></textarea>
                    <button class="wpm-btn-copy-text" id="wpm-btn-copiar-texto" title="Copiar texto">
                        <i class="fas fa-copy"></i> Copiar
                    </button>
                </div>
            </div>

            <div class="wpm-acciones">
                <div class="wpm-btn-split">
                    <button class="wpm-btn-split-btn wpm-btn-split-descargar" id="wpm-btn-descargar">
                        <i class="fas fa-download"></i> Descargar
                    </button>
                    <div class="wpm-btn-split-divider"></div>
                    <button class="wpm-btn-split-btn wpm-btn-split-compartir" id="wpm-btn-compartir">
                        <i class="fas fa-share-alt"></i> Compartir
                    </button>
                </div>
            </div>
            <div class="wpm-info-legal">
                <p><i class="fas fa-info-circle"></i><span> Personaliza los datos y descarga la plantilla para compartir en redes sociales. Al usar esta herramienta aceptas los <a href="#" target="_blank" rel="noopener noreferrer">Términos y Condiciones</a> de BAC.</span></p>
            </div>
        </div>
    </div>
</div>
<!-- Mis Reportes Modal -->
<div class="wpm-reportes-overlay" id="wpm-reportes-overlay" role="dialog" aria-modal="true" aria-label="Mis Reportes" style="display:none">
    <div class="wpm-reportes-panel" id="wpm-reportes-panel">
        <div class="wpm-reportes-header">
            <h2><i class="fas fa-clipboard-list"></i> Mis Reportes</h2>
            <button class="wpm-reportes-close" id="wpm-reportes-close" title="Cerrar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="wpm-reportes-grid" id="wpm-reportes-grid">
            <div class="wpm-reportes-empty">
                <i class="fas fa-inbox"></i>
                <p>Aún no has creado ningún reporte.</p>
                <p class="wpm-reportes-empty-sub">Los reportes que descargues o compartas se guardarán aquí.</p>
            </div>
        </div>
    </div>
</div>

<!-- Mis Reportes Detail Modal -->
<div class="wpm-reportes-detail-overlay" id="wpm-reportes-detail-overlay" role="dialog" aria-modal="true" aria-label="Detalle del reporte" style="display:none">
    <div class="wpm-reportes-detail-panel" id="wpm-reportes-detail-panel">
        <div class="wpm-reportes-detail-header">
            <h2 id="wpm-reportes-detail-title">Reporte</h2>
            <button class="wpm-reportes-close" id="wpm-reportes-detail-close" title="Cerrar">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="wpm-reportes-detail-body">
            <img id="wpm-reportes-detail-img" class="wpm-reportes-detail-img" alt="Reporte">
            <div class="wpm-reportes-detail-acciones">
                <div class="wpm-btn-split">
                    <button class="wpm-btn-split-btn wpm-btn-split-descargar" id="wpm-reportes-detail-descargar">
                        <i class="fas fa-download"></i> Descargar
                    </button>
                    <div class="wpm-btn-split-divider"></div>
                    <button class="wpm-btn-split-btn wpm-btn-split-compartir" id="wpm-reportes-detail-compartir">
                        <i class="fas fa-share-alt"></i> Compartir
                    </button>
                </div>
            </div>
            <div class="wpm-texto-gen-wrapper">
                <textarea id="wpm-reportes-detail-texto" class="wpm-textarea-gen" rows="6" readonly></textarea>
                <button class="wpm-btn-copy-text" id="wpm-btn-copiar-detail-texto" title="Copiar texto">
                    <i class="fas fa-copy"></i> Copiar
                </button>
            </div>
            <button class="wpm-reporte-detail-eliminar" id="wpm-reportes-detail-eliminar">
                <i class="fas fa-trash-alt"></i> Eliminar reporte
            </button>
        </div>
    </div>
</div>

<button id="wpm-btn-reportes" class="wpm-btn-camara-flotante" type="button"
    aria-label="Ver mis reportes guardados" title="Mis Reportes">
    <i class="fas fa-images" aria-hidden="true"></i>
    <span class="wpm-btn-camara-texto">Mis Reportes</span>
</button>

<?php $icon_css = [
    'fa-align-left' => ['0 0 448 512', '<path d=\'M288 64c0 17.7-14.3 32-32 32L32 96C14.3 96 0 81.7 0 64S14.3 32 32 32l224 0c17.7 0 32 14.3 32 32zm0 256c0 17.7-14.3 32-32 32L32 352c-17.7 0-32-14.3-32-32s14.3-32 32-32l224 0c17.7 0 32 14.3 32 32zM0 192c0-17.7 14.3-32 32-32l384 0c17.7 '
        . '0 32 14.3 32 32s-14.3 32-32 32L32 224c-17.7 0-32-14.3-32-32zM448 448c0 17.7-14.3 32-32 32L32 480c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z\'/>'],
    'fa-baby-bottle' => ['0 0 320 512', '<path d=\'M96 0C82.7 0 72 10.7 72 24s10.7 24 24 24c4.4 0 8 3.6 8 8l0 64.9c0 12.2-7.2 23.1-17.2 30.1C53.7 174.1 32 212.5 32 256l0 192c0 35.3 28.7 64 64 64l128 0c35.3 0 64-28.7 64-64l0-192c0-43.5-21.7-81.9-54.8-105c-10-7-17.2-17.9-17.2-30.1L216'
        . ' 56c0-4.4 3.6-8 8-8c13.3 0 24-10.7 24-24s-10.7-24-24-24l-8 0s0 0 0 0s0 0 0 0L104 0s0 0 0 0s0 0 0 0L96 0zm64 382c-26.5 0-48-20.1-48-45c0-16.8 22.1-48.1 36.3-66.4c6-7.8 17.5-7.8 23.5 0C185.9 288.9 208 320.2 208 337c0 24.9-21.5 45-48 45z\'/>'],
    'fa-ban' => ['0 0 512 512', '<path d=\'M367.2 412.5L99.5 144.8C77.1 176.1 64 214.5 64 256c0 106 86 192 192 192c41.5 0 79.9-13.1 111.2-35.5zm45.3-45.3C434.9 335.9 448 297.5 448 256c0-106-86-192-192-192c-41.5 0-79.9 13.1-111.2 35.5L412.5 367.2zM0 256a256 256 0 1 1 512 0A256 256 0 '
        . '1 1 0 256z\'/>'],
    'fa-bandage' => ['0 0 640 512', '<path d=\'M480 416l96 0c35.3 0 64-28.7 64-64l0-192c0-35.3-28.7-64-64-64l-96 0 0 320zM448 96L192 96l0 320 256 0 0-320zM64 96C28.7 96 0 124.7 0 160L0 352c0 35.3 28.7 64 64 64l96 0 0-320L64 96zM248 208a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm120-24a24 2'
        . '4 0 1 1 0 48 24 24 0 1 1 0-48zM248 304a24 24 0 1 1 48 0 24 24 0 1 1 -48 0zm120-24a24 24 0 1 1 0 48 24 24 0 1 1 0-48z\'/>'],
    'fa-bell' => ['0 0 448 512', '<path d=\'M224 0c-17.7 0-32 14.3-32 32l0 19.2C119 66 64 130.6 64 208l0 18.8c0 47-17.3 92.4-48.5 127.6l-7.4 8.3c-8.4 9.4-10.4 22.9-5.3 34.4S19.4 416 32 416l384 0c12.6 0 24-7.4 29.2-18.9s3.1-25-5.3-34.4l-7.4-8.3C401.3 319.2 384 273.9 384 226.8l0-18.8c'
        . '0-77.4-55-142-128-156.8L256 32c0-17.7-14.3-32-32-32zm45.3 493.3c12-12 18.7-28.3 18.7-45.3l-64 0-64 0c0 17 6.7 33.3 18.7 45.3s28.3 18.7 45.3 18.7s33.3-6.7 45.3-18.7z\'/>'],
    'fa-bone' => ['0 0 576 512', '<path d=\'M153.7 144.8c6.9 16.3 20.6 31.2 38.3 31.2l192 0c17.7 0 31.4-14.9 38.3-31.2C434.4 116.1 462.9 96 496 96c44.2 0 80 35.8 80 80c0 30.4-17 56.9-42 70.4c-3.6 1.9-6 5.5-6 9.6s2.4 7.7 6 9.6c25 13.5 42 40 42 70.4c0 44.2-35.8 80-80 80c-33.1 0-61.6-2'
        . '0.1-73.7-48.8C415.4 350.9 401.7 336 384 336l-192 0c-17.7 0-31.4 14.9-38.3 31.2C141.6 395.9 113.1 416 80 416c-44.2 0-80-35.8-80-80c0-30.4 17-56.9 42-70.4c3.6-1.9 6-5.5 6-9.6s-2.4-7.7-6-9.6C17 232.9 0 206.4 0 176c0-44.2 35.8-80 80-80c33.1 0 61.6 20.1 73.7 48.8z\'/>'],
    'fa-box-open' => ['0 0 640 512', '<path d=\'M58.9 42.1c3-6.1 9.6-9.6 16.3-8.7L320 64 564.8 33.4c6.7-.8 13.3 2.7 16.3 8.7l41.7 83.4c9 17.9-.6 39.6-19.8 45.1L439.6 217.3c-13.9 4-28.8-1.9-36.2-14.3L320 64 236.6 203c-7.4 12.4-22.3 18.3-36.2 14.3L37.1 170.6c-19.3-5.5-28.8-27.2-19.8-4'
        . '5.1L58.9 42.1zM321.1 128l54.9 91.4c14.9 24.8 44.6 36.6 72.5 28.6L576 211.6l0 167c0 22-15 41.2-36.4 46.6l-204.1 51c-10.2 2.6-20.9 2.6-31 0l-204.1-51C79 419.7 64 400.5 64 378.5l0-167L191.6 248c27.8 8 57.6-3.8 72.5-28.6L318.9 128l2.2 0z\'/>'],
    'fa-calendar' => ['0 0 448 512', '<path d=\'M96 32l0 32L48 64C21.5 64 0 85.5 0 112l0 48 448 0 0-48c0-26.5-21.5-48-48-48l-48 0 0-32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 32L160 64l0-32c0-17.7-14.3-32-32-32S96 14.3 96 32zM448 192L0 192 0 464c0 26.5 21.5 48 48 48l352 0c26.5 0 48-21'
        . '.5 48-48l0-272z\'/>'],
    'fa-calendar-alt' => ['0 0 448 512', '<path d=\'M96 32l0 32L48 64C21.5 64 0 85.5 0 112l0 48 448 0 0-48c0-26.5-21.5-48-48-48l-48 0 0-32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 32L160 64l0-32c0-17.7-14.3-32-32-32S96 14.3 96 32zM448 192L0 192 0 464c0 26.5 21.5 48 48 48l352 0c26.5 0 4'
        . '8-21.5 48-48l0-272z\'/>'],
    'fa-camera' => ['0 0 512 512', '<path d=\'M149.1 64.8L138.7 96 64 96C28.7 96 0 124.7 0 160L0 416c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-256c0-35.3-28.7-64-64-64l-74.7 0L362.9 64.8C356.4 45.2 338.1 32 317.4 32L194.6 32c-20.7 0-39 13.2-45.5 32.8zM256 192a96 96 0 1 1 0 1'
        . '92 96 96 0 1 1 0-192z\'/>'],
    'fa-car-side' => ['0 0 640 512', '<path d=\'M171.3 96L224 96l0 96-112.7 0 30.4-75.9C146.5 104 158.2 96 171.3 96zM272 192l0-96 81.2 0c9.7 0 18.9 4.4 25 12l67.2 84L272 192zm256.2 1L428.2 68c-18.2-22.8-45.8-36-75-36L171.3 32c-39.3 0-74.6 23.9-89.1 60.3L40.6 196.4C16.8 205.8 0 228.9'
        . ' 0 256L0 368c0 17.7 14.3 32 32 32l33.3 0c7.6 45.4 47.1 80 94.7 80s87.1-34.6 94.7-80l130.7 0c7.6 45.4 47.1 80 94.7 80s87.1-34.6 94.7-80l33.3 0c17.7 0 32-14.3 32-32l0-48c0-65.2-48.8-119-111.8-127zM434.7 368a48 48 0 1 1 90.5 32 48 48 0 1 1 -90.5-32zM160 336a48 48 0 1 1 0 96'
        . ' 48 48 0 1 1 0-96z\'/>'],
    'fa-chart-line' => ['0 0 512 512', '<path d=\'M64 64c0-17.7-14.3-32-32-32S0 46.3 0 64L0 400c0 44.2 35.8 80 80 80l400 0c17.7 0 32-14.3 32-32s-14.3-32-32-32L80 416c-8.8 0-16-7.2-16-16L64 64zm406.6 86.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L320 210.7l-57.4-57.4c-12.5-12.5-32'
        . '.8-12.5-45.3 0l-112 112c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L240 221.3l57.4 57.4c12.5 12.5 32.8 12.5 45.3 0l128-128z\'/>'],
    'fa-check' => ['0 0 448 512', '<path d=\'M438.6 105.4c12.5 12.5 12.5 32.8 0 45.3l-256 256c-12.5 12.5-32.8 12.5-45.3 0l-128-128c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0L160 338.7 393.4 105.4c12.5-12.5 32.8-12.5 45.3 0z\'/>'],
    'fa-check-circle' => ['0 0 512 512', '<path d=\'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM369 209L241 337c-9.4 9.4-24.6 9.4-33.9 0l-64-64c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l47 47L335 175c9.4-9.4 24.6-9.4 33.9 0s9.4 24.6 0 33.9z\'/>'],
    'fa-circle-exclamation' => ['0 0 512 512', '<path d=\'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zm0-384c13.3 0 24 10.7 24 24l0 112c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-112c0-13.3 10.7-24 24-24zM224 352a32 32 0 1 1 64 0 32 32 0 1 1 -64 0z\'/>'],
    'fa-clock' => ['0 0 512 512', '<path d=\'M256 0a256 256 0 1 1 0 512A256 256 0 1 1 256 0zM232 120l0 136c0 8 4 15.5 10.7 20l96 64c11 7.4 25.9 4.4 33.3-6.7s4.4-25.9-6.7-33.3L280 243.2 280 120c0-13.3-10.7-24-24-24s-24 10.7-24 24z\'/>'],
    'fa-copy' => ['0 0 448 512', '<path d=\'M208 0L332.1 0c12.7 0 24.9 5.1 33.9 14.1l67.9 67.9c9 9 14.1 21.2 14.1 33.9L448 336c0 26.5-21.5 48-48 48l-192 0c-26.5 0-48-21.5-48-48l0-288c0-26.5 21.5-48 48-48zM48 128l80 0 0 64-64 0 0 256 192 0 0-32 64 0 0 48c0 26.5-21.5 48-48 48L48 512c-'
        . '26.5 0-48-21.5-48-48L0 176c0-26.5 21.5-48 48-48z\'/>'],
    'fa-dove' => ['0 0 512 512', '<path d=\'M160.8 96.5c14 17 31 30.9 49.5 42.2c25.9 15.8 53.7 25.9 77.7 31.6l0-31.5C265.8 108.5 250 71.5 248.6 28c-.4-11.3-7.5-21.5-18.4-24.4c-7.6-2-15.8-.2-21 5.8c-13.3 15.4-32.7 44.6-48.4 87.2zM320 144l0 30.6s0 0 0 0l0 1.3s0 0 0 0l0 32.1c-60.8-5.1-'
        . '185-43.8-219.3-157.2C97.4 40 87.9 32 76.6 32c-7.9 0-15.3 3.9-18.8 11C46.8 65.9 32 112.1 32 176c0 116.9 80.1 180.5 118.4 202.8L11.8 416.6C6.7 418 2.6 421.8 .9 426.8s-.8 10.6 2.3 14.8C21.7 466.2 77.3 512 160 512c3.6 0 7.2-1.2 10-3.5L245.6 448l74.4 0c88.4 0 160-71.6 160-160'
        . 'l0-160 29.9-44.9c1.3-2 2.1-4.4 2.1-6.8c0-6.8-5.5-12.3-12.3-12.3L400 64c-44.2 0-80 35.8-80 80zm80-16a16 16 0 1 1 0 32 16 16 0 1 1 0-32z\'/>'],
    'fa-download' => ['0 0 512 512', '<path d=\'M288 32c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 242.7-73.4-73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3l128 128c12.5 12.5 32.8 12.5 45.3 0l128-128c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L288 274.7 288 32zM64 352c-35.3 0-64 28.'
        . '7-64 64l0 32c0 35.3 28.7 64 64 64l384 0c35.3 0 64-28.7 64-64l0-32c0-35.3-28.7-64-64-64l-101.5 0-45.3 45.3c-25 25-65.5 25-90.5 0L165.5 352 64 352zm368 56a24 24 0 1 1 0 48 24 24 0 1 1 0-48z\'/>'],
    'fa-globe' => ['0 0 512 512', '<path d=\'M352 256c0 22.2-1.2 43.6-3.3 64l-185.3 0c-2.2-20.4-3.3-41.8-3.3-64s1.2-43.6 3.3-64l185.3 0c2.2 20.4 3.3 41.8 3.3 64zm28.8-64l123.1 0c5.3 20.5 8.1 41.9 8.1 64s-2.8 43.5-8.1 64l-123.1 0c2.1-20.6 3.2-42 3.2-64s-1.1-43.4-3.2-64zm112.6-32l-116'
        . '.7 0c-10-63.9-29.8-117.4-55.3-151.6c78.3 20.7 142 77.5 171.9 151.6zm-149.1 0l-176.6 0c6.1-36.4 15.5-68.6 27-94.7c10.5-23.6 22.2-40.7 33.5-51.5C239.4 3.2 248.7 0 256 0s16.6 3.2 27.8 13.8c11.3 10.8 23 27.9 33.5 51.5c11.6 26 20.9 58.2 27 94.7zm-209 0L18.6 160C48.6 85.9 112.'
        . '2 29.1 190.6 8.4C165.1 42.6 145.3 96.1 135.3 160zM8.1 192l123.1 0c-2.1 20.6-3.2 42-3.2 64s1.1 43.4 3.2 64L8.1 320C2.8 299.5 0 278.1 0 256s2.8-43.5 8.1-64zM194.7 446.6c-11.6-26-20.9-58.2-27-94.6l176.6 0c-6.1 36.4-15.5 68.6-27 94.6c-10.5 23.6-22.2 40.7-33.5 51.5C272.6 508.'
        . '8 263.3 512 256 512s-16.6-3.2-27.8-13.8c-11.3-10.8-23-27.9-33.5-51.5zM135.3 352c10 63.9 29.8 117.4 55.3 151.6C112.2 482.9 48.6 426.1 18.6 352l116.7 0zm358.1 0c-30 74.1-93.6 130.9-171.9 151.6c25.5-34.2 45.2-87.7 55.3-151.6l116.7 0z\'/>'],
    'fa-hand-holding-dollar' => ['0 0 576 512', '<path d=\'M312 24l0 10.5c6.4 1.2 12.6 2.7 18.2 4.2c12.8 3.4 20.4 16.6 17 29.4s-16.6 20.4-29.4 17c-10.9-2.9-21.1-4.9-30.2-5c-7.3-.1-14.7 1.7-19.4 4.4c-2.1 1.3-3.1 2.4-3.5 3c-.3 .5-.7 1.2-.7 2.8c0 .3 0 .5 0 .6c.2 .2 .9 1.2 3.3 2.6c5.8 3'
        . '.5 14.4 6.2 27.4 10.1l.9 .3s0 0 0 0c11.1 3.3 25.9 7.8 37.9 15.3c13.7 8.6 26.1 22.9 26.4 44.9c.3 22.5-11.4 38.9-26.7 48.5c-6.7 4.1-13.9 7-21.3 8.8l0 10.6c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-11.4c-9.5-2.3-18.2-5.3-25.6-7.8c-2.1-.7-4.1-1.4-6-2c-12.6-4.2-19.4-17.8-15.2-30.'
        . '4s17.8-19.4 30.4-15.2c2.6 .9 5 1.7 7.3 2.5c13.6 4.6 23.4 7.9 33.9 8.3c8 .3 15.1-1.6 19.2-4.1c1.9-1.2 2.8-2.2 3.2-2.9c.4-.6 .9-1.8 .8-4.1l0-.2c0-1 0-2.1-4-4.6c-5.7-3.6-14.3-6.4-27.1-10.3l-1.9-.6c-10.8-3.2-25-7.5-36.4-14.4c-13.5-8.1-26.5-22-26.6-44.1c-.1-22.9 12.9-38.6 27.'
        . '7-47.4c6.4-3.8 13.3-6.4 20.2-8.2L264 24c0-13.3 10.7-24 24-24s24 10.7 24 24zM568.2 336.3c13.1 17.8 9.3 42.8-8.5 55.9L433.1 485.5c-23.4 17.2-51.6 26.5-80.7 26.5L192 512 32 512c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l36.8 0 44.9-36c22.7-18.2 50.9-28 80-28l78.3 0 16 '
        . '0 64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0-16 0c-8.8 0-16 7.2-16 16s7.2 16 16 16l120.6 0 119.7-88.2c17.8-13.1 42.8-9.3 55.9 8.5zM193.6 384c0 0 0 0 0 0l-.9 0c.3 0 .6 0 .9 0z\'/>'],
    'fa-hand-holding-heart' => ['0 0 576 512', '<path d=\'M163.9 136.9c-29.4-29.8-29.4-78.2 0-108s77-29.8 106.4 0l17.7 18 17.7-18c29.4-29.8 77-29.8 106.4 0s29.4 78.2 0 108L310.5 240.1c-6.2 6.3-14.3 9.4-22.5 9.4s-16.3-3.1-22.5-9.4L163.9 136.9zM568.2 336.3c13.1 17.8 9.3 42.8-8.5 55.9L'
        . '433.1 485.5c-23.4 17.2-51.6 26.5-80.7 26.5L192 512 32 512c-17.7 0-32-14.3-32-32l0-64c0-17.7 14.3-32 32-32l36.8 0 44.9-36c22.7-18.2 50.9-28 80-28l78.3 0 16 0 64 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0-16 0c-8.8 0-16 7.2-16 16s7.2 16 16 16l120.6 0 119.7-88.2c17.8-13.1 '
        . '42.8-9.3 55.9 8.5zM193.6 384c0 0 0 0 0 0l-.9 0c.3 0 .6 0 .9 0z\'/>'],
    'fa-heart' => ['0 0 512 512', '<path d=\'M47.6 300.4L228.3 469.1c7.5 7 17.4 10.9 27.7 10.9s20.2-3.9 27.7-10.9L464.4 300.4c30.4-28.3 47.6-68 47.6-109.5v-5.8c0-69.9-50.5-129.5-119.4-141C347 36.5 300.6 51.4 268 84L256 96 244 84c-32.6-32.6-79-47.5-124.6-39.9C50.5 55.6 0 115.2 0 185.'
        . '1v5.8c0 41.5 17.2 81.2 47.6 109.5z\'/>'],
    'fa-house' => ['0 0 576 512', '<path d=\'M575.8 255.5c0 18-15 32.1-32 32.1l-32 0 .7 160.2c0 2.7-.2 5.4-.5 8.1l0 16.2c0 22.1-17.9 40-40 40l-16 0c-1.1 0-2.2 0-3.3-.1c-1.4 .1-2.8 .1-4.2 .1L416 512l-24 0c-22.1 0-40-17.9-40-40l0-24 0-64c0-17.7-14.3-32-32-32l-64 0c-17.7 0-32 14.3-32 3'
        . '2l0 64 0 24c0 22.1-17.9 40-40 40l-24 0-31.9 0c-1.5 0-3-.1-4.5-.2c-1.2 .1-2.4 .2-3.6 .2l-16 0c-22.1 0-40-17.9-40-40l0-112c0-.9 0-1.9 .1-2.8l0-69.7-32 0c-18 0-32-14-32-32.1c0-9 3-17 10-24L266.4 8c7-7 15-8 22-8s15 2 21 7L564.8 231.5c8 7 12 15 11 24z\'/>'],
    'fa-image' => ['0 0 512 512', '<path d=\'M0 96C0 60.7 28.7 32 64 32l384 0c35.3 0 64 28.7 64 64l0 320c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 96zM323.8 202.5c-4.5-6.6-11.9-10.5-19.8-10.5s-15.4 3.9-19.8 10.5l-87 127.6L170.7 297c-4.6-5.7-11.5-9-18.7-9s-14.2 3.3-18.7 9l-'
        . '64 80c-5.8 7.2-6.9 17.1-2.9 25.4s12.4 13.6 21.6 13.6l96 0 32 0 208 0c8.9 0 17.1-4.9 21.2-12.8s3.6-17.4-1.4-24.7l-120-176zM112 192a48 48 0 1 0 0-96 48 48 0 1 0 0 96z\'/>'],
    'fa-info-circle' => ['0 0 512 512', '<path d=\'M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32'
        . ' 32 0 1 1 0 64 32 32 0 1 1 0-64z\'/>'],
    'fa-instagram' => ['0 0 448 512', '<path d=\'M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8'
        . ' 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93'
        . '.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.'
        . '1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z\'/>'],
    'fa-location-dot' => ['0 0 384 512', '<path d=\'M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 128a64 64 0 1 1 0 128 64 64 0 1 1 0-128z\'/>'],
    'fa-paw' => ['0 0 512 512', '<path d=\'M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7 .9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 2'
        . '24s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5l0 1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3l0-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-8'
        . '4.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z\'/>'],
    'fa-pen' => ['0 0 512 512', '<path d=\'M362.7 19.3L314.3 67.7 444.3 197.7l48.4-48.4c25-25 25-65.5 0-90.5L453.3 19.3c-25-25-65.5-25-90.5 0zm-71 71L58.6 323.5c-10.4 10.4-18 23.3-22.2 37.4L1 481.2C-1.5 489.7 .8 498.8 7 505s15.3 8.5 23.7 6.1l120.3-35.4c14.1-4.2 27-11.8 37.4-22.2L421'
        . '.7 220.3 291.7 90.3z\'/>'],
    'fa-phone' => ['0 0 512 512', '<path d=\'M164.9 24.6c-7.7-18.6-28-28.5-47.4-23.2l-88 24C12.1 30.2 0 46 0 64C0 311.4 200.6 512 448 512c18 0 33.8-12.1 38.6-29.5l24-88c5.3-19.4-4.6-39.7-23.2-47.4l-96-40c-16.3-6.8-35.2-2.1-46.3 11.6L304.7 368C234.3 334.7 177.3 277.7 144 207.3L193.3 '
        . '167c13.7-11.2 18.4-30 11.6-46.3l-40-96z\'/>'],
    'fa-pills' => ['0 0 576 512', '<path d=\'M112 96c-26.5 0-48 21.5-48 48l0 112 96 0 0-112c0-26.5-21.5-48-48-48zM0 144C0 82.1 50.1 32 112 32s112 50.1 112 112l0 224c0 61.9-50.1 112-112 112S0 429.9 0 368L0 144zM554.9 399.4c-7.1 12.3-23.7 13.1-33.8 3.1L333.5 214.9c-10-10-9.3-26.7 3.1-'
        . '33.8C360 167.7 387.1 160 416 160c88.4 0 160 71.6 160 160c0 28.9-7.7 56-21.1 79.4zm-59.5 59.5C472 472.3 444.9 480 416 480c-88.4 0-160-71.6-160-160c0-28.9 7.7-56 21.1-79.4c7.1-12.3 23.7-13.1 33.8-3.1L498.5 425.1c10 10 9.3 26.7-3.1 33.8z\'/>'],
    'fa-plus' => ['0 0 448 512', '<path d=\'M256 80c0-17.7-14.3-32-32-32s-32 14.3-32 32l0 144L48 224c-17.7 0-32 14.3-32 32s14.3 32 32 32l144 0 0 144c0 17.7 14.3 32 32 32s32-14.3 32-32l0-144 144 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l-144 0 0-144z\'/>'],
    'fa-rotate' => ['0 0 512 512', '<path d=\'M142.9 142.9c-17.5 17.5-30.1 38-37.8 59.8c-5.9 16.7-24.2 25.4-40.8 19.5s-25.4-24.2-19.5-40.8C55.6 150.7 73.2 122 97.6 97.6c87.2-87.2 228.3-87.5 315.8-1L455 55c6.9-6.9 17.2-8.9 26.2-5.2s14.8 12.5 14.8 22.2l0 128c0 13.3-10.7 24-24 24l-8.4 '
        . '0c0 0 0 0 0 0L344 224c-9.7 0-18.5-5.8-22.2-14.8s-1.7-19.3 5.2-26.2l41.1-41.1c-62.6-61.5-163.1-61.2-225.3 1zM16 312c0-13.3 10.7-24 24-24l7.6 0 .7 0L168 288c9.7 0 18.5 5.8 22.2 14.8s1.7 19.3-5.2 26.2l-41.1 41.1c62.6 61.5 163.1 61.2 225.3-1c17.5-17.5 30.1-38 37.8-59.8c5.9-1'
        . '6.7 24.2-25.4 40.8-19.5s25.4 24.2 19.5 40.8c-10.8 30.6-28.4 59.3-52.9 83.8c-87.2 87.2-228.3 87.5-315.8 1L57 457c-6.9 6.9-17.2 8.9-26.2 5.2S16 449.7 16 440l0-119.6 0-.7 0-7.6z\'/>'],
    'fa-rotate-left' => ['0 0 512 512', '<path d=\'M125.7 160l50.3 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L48 224c-17.7 0-32-14.3-32-32L16 64c0-17.7 14.3-32 32-32s32 14.3 32 32l0 51.2L97.6 97.6c87.5-87.5 229.3-87.5 316.8 0s87.5 229.3 0 316.8s-229.3 87.5-316.8 0c-12.5-12.5-12.5-32.8 0-'
        . '45.3s32.8-12.5 45.3 0c62.5 62.5 163.8 62.5 226.3 0s62.5-163.8 0-226.3s-163.8-62.5-226.3 0L125.7 160z\'/>'],
    'fa-ruler' => ['0 0 512 512', '<path d=\'M177.9 494.1c-18.7 18.7-49.1 18.7-67.9 0L17.9 401.9c-18.7-18.7-18.7-49.1 0-67.9l50.7-50.7 48 48c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-48-48 41.4-41.4 48 48c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-48-48 41.4-41.4 48 48c6.2 6.2 16.4 6.2'
        . ' 22.6 0s6.2-16.4 0-22.6l-48-48 41.4-41.4 48 48c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-48-48 50.7-50.7c18.7-18.7 49.1-18.7 67.9 0l92.1 92.1c18.7 18.7 18.7 49.1 0 67.9L177.9 494.1z\'/>'],
    'fa-spinner' => ['0 0 512 512', '<path d=\'M304 48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zm0 416a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM48 304a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm464-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM142.9 437A48 48 0 1 0 75 369.1 48 48 0 1 0 142.9 437zm0-294.2A48 '
        . '48 0 1 0 75 75a48 48 0 1 0 67.9 67.9zM369.1 437A48 48 0 1 0 437 369.1 48 48 0 1 0 369.1 437z\'/>'],
    'fa-tag' => ['0 0 448 512', '<path d=\'M0 80L0 229.5c0 17 6.7 33.3 18.7 45.3l176 176c25 25 65.5 25 90.5 0L418.7 317.3c25-25 25-65.5 0-90.5l-176-176c-12-12-28.3-18.7-45.3-18.7L48 32C21.5 32 0 53.5 0 80zm112 32a32 32 0 1 1 0 64 32 32 0 1 1 0-64z\'/>'],
    'fa-truck' => ['0 0 640 512', '<path d=\'M48 0C21.5 0 0 21.5 0 48L0 368c0 26.5 21.5 48 48 48l16 0c0 53 43 96 96 96s96-43 96-96l128 0c0 53 43 96 96 96s96-43 96-96l32 0c17.7 0 32-14.3 32-32s-14.3-32-32-32l0-64 0-32 0-18.7c0-17-6.7-33.3-18.7-45.3L512 114.7c-12-12-28.3-18.7-45.3-18.'
        . '7L416 96l0-48c0-26.5-21.5-48-48-48L48 0zM416 160l50.7 0L544 237.3l0 18.7-128 0 0-96zM112 416a48 48 0 1 1 96 0 48 48 0 1 1 -96 0zm368-48a48 48 0 1 1 0 96 48 48 0 1 1 0-96z\'/>'],
    'fa-truck-medical' => ['0 0 640 512', '<path d=\'M0 48C0 21.5 21.5 0 48 0L368 0c26.5 0 48 21.5 48 48l0 48 50.7 0c17 0 33.3 6.7 45.3 18.7L589.3 192c12 12 18.7 28.3 18.7 45.3l0 18.7 0 32 0 64c17.7 0 32 14.3 32 32s-14.3 32-32 32l-32 0c0 53-43 96-96 96s-96-43-96-96l-128 0c0 53-43 96'
        . '-96 96s-96-43-96-96l-16 0c-26.5 0-48-21.5-48-48L0 48zM416 256l128 0 0-18.7L466.7 160 416 160l0 96zM160 464a48 48 0 1 0 0-96 48 48 0 1 0 0 96zm368-48a48 48 0 1 0 -96 0 48 48 0 1 0 96 0zM176 80l0 48-48 0c-8.8 0-16 7.2-16 16l0 32c0 8.8 7.2 16 16 16l48 0 0 48c0 8.8 7.2 16 16'
        . ' 16l32 0c8.8 0 16-7.2 16-16l0-48 48 0c8.8 0 16-7.2 16-16l0-32c0-8.8-7.2-16-16-16l-48 0 0-48c0-8.8-7.2-16-16-16l-32 0c-8.8 0-16 7.2-16 16z\'/>'],
    'fa-venus-mars' => ['0 0 640 512', '<path d=\'M176 288a112 112 0 1 0 0-224 112 112 0 1 0 0 288zM352 176c0 86.3-62.1 158.1-144 173.1l0 34.9 32 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-32 0 0 32c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-32-32 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l32 0 0'
        . '-34.9C62.1 334.1 0 262.3 0 176C0 78.8 78.8 0 176 0s176 78.8 176 176zM271.9 360.6c19.3-10.1 36.9-23.1 52.1-38.4c20 18.5 46.7 29.8 76.1 29.8c61.9 0 112-50.1 112-112s-50.1-112-112-112c-7.2 0-14.3 .7-21.1 2c-4.9-21.5-13-41.7-24-60.2C369.3 66 384.4 64 400 64c37 0 71.4 11.4 99'
        . '.8 31l20.6-20.6L487 41c-6.9-6.9-8.9-17.2-5.2-26.2S494.3 0 504 0L616 0c13.3 0 24 10.7 24 24l0 112c0 9.7-5.8 18.5-14.8 22.2s-19.3 1.7-26.2-5.2l-33.4-33.4L545 140.2c19.5 28.4 31 62.7 31 99.8c0 97.2-78.8 176-176 176c-50.5 0-96-21.3-128.1-55.4z\'/>'],
    'fa-arrows-alt-v' => ['0 0 256 512', '<path d=\'M88 32l0 448c0 13.3-10.7 24-24 24s-24-10.7-24-24l0-448c0-13.3 10.7-24 24-24s24 10.7 24 24zm56 24c0 13.3-10.7 24-24 24l-32 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l32 0c13.3 0 24 10.7 24 24zm0 448c0 13.3-10.7 24-24 24l-32 0c-13.3 0-24-'
        . '10.7-24-24s10.7-24 24-24l32 0c13.3 0 24 10.7 24 24zM128 288l0-64c0-13.3 10.7-24 24-24s24 10.7 24 24l0 64c0 13.3-10.7 24-24 24s-24-10.7-24-24zM214 6c9.4 9.4 9.4 24.6 0 33.9l-39 39 39 39c9.4 9.4 9.4 24.6 0 33.9s-24.6 9.4-33.9 0l-56-56c-9.4-9.4-9.4-24.6 0-33.9l56-56c9.4-9.4'
        . ' 24.6-9.4 33.9 0z\'/>'],
    'fa-map-marker-alt' => ['0 0 384 512', '<path d=\'M215.7 499.2C267 435 384 279.4 384 192C384 86 298 0 192 0S0 86 0 192c0 87.4 117 243 168.3 307.2c12.3 15.3 35.1 15.3 47.4 0zM192 256c-35.3 0-64-28.7-64-64s28.7-64 64-64s64 28.7 64 64s-28.7 64-64 64z\'/>'],
    'fa-map-pin' => ['0 0 320 512', '<path d=\'M32 32C32 14.3 46.3 0 64 0l192 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-64 0 0 320c0 17.7-14.3 32-32 32s-32-14.3-32-32l0-320-64 0c-17.7 0-32-14.3-32-32z\'/>'],
    'fa-road' => ['0 0 576 512', '<path d=\'M256 0c-17.7 0-32 14.3-32 32l0 32-64 0c-12.9 0-24.6 7.8-29.6 19.8l-96 256C26.3 355.5 36 376 54 384c6.7 3 14 4.6 21.7 4.9l.3 0c4.3 9 13.3 15.1 24 15.1l80 0 0 64c0 17.7 14.3 32 32 32s32-14.3 32-32l0-64 80 0c10.7 0 19.7-6.1 24-15.1l.3 0c7.7-.'
        . '3 15-1.9 21.8-4.9c18-8 27.7-28.5 21.5-46.2l-96-256C376.6 39.8 364.9 32 352 32l-64 0 0-32c0-17.7-14.3-32-32-32z\'/>'],
];
?>
<style id="wpm-styles">
:root {
    --wpm-accent: #e67e22;
}
html {
    overflow-y: auto;
}
.wpm-generator-wrapper *,
.wpm-generator-wrapper *::before,
.wpm-generator-wrapper *::after {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

.wpm-generator-wrapper {
    --wpm-accent: #e67e22;
    font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    max-width: 1200px;
    margin: 20px auto;
    background: #f5f5f5;
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: visible !important;
    padding-top: 12px;
    position: relative;
}

.wpm-generator-wrapper .wpm-layout {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0;
    min-height: 600px;
    overflow: visible;
    border-radius: 16px;
}

.wpm-generator-wrapper .wpm-form-panel {
    padding: 30px;
    background: #f5f5f5;
    border-right: 1px solid #e8e8e8;
}

.wpm-generator-wrapper .wpm-preview-panel {
    padding: 30px;
    background: #f5f5f5;
    display: flex;
    flex-direction: column;
    gap: 20px;
    align-items: center;
}

.wpm-generator-wrapper .wpm-titulo-form {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 12px;
    border-bottom: 1px solid #ddd;
}

.wpm-generator-wrapper .wpm-titulo-form i {
    color: #e74c3c;
}

.wpm-generator-wrapper .wpm-titulo-preview {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding-bottom: 12px;
    border-bottom: 1px solid #ddd;
}

.wpm-generator-wrapper .wpm-titulo-preview i {
    color: #e74c3c;
}

.wpm-generator-wrapper .wpm-info-legal {
    width: 100%;
    margin-top: 4px;
    text-align: left;
}

.wpm-generator-wrapper .wpm-info-legal p {
    font-size: 12px;
    color: #888;
    margin: 4px 0;
    display: flex;
    align-items: center;
    justify-content: flex-start;
    gap: 5px;
}

.wpm-generator-wrapper .wpm-info-legal .wpm-legal {
    font-size: 11px;
    color: #aaa;
}

.wpm-generator-wrapper .wpm-info-legal a {
    color: var(--wpm-accent);
    text-decoration: none;
}

.wpm-generator-wrapper .wpm-field-row {
    display: flex;
    gap: 12px;
}

.wpm-generator-wrapper .wpm-field-row .wpm-field {
    flex: 1;
    min-width: 0;
}

.wpm-generator-wrapper .wpm-field {
    margin-bottom: 16px;
}

.wpm-generator-wrapper .wpm-field label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    gap: 6px;
}

.wpm-generator-wrapper .wpm-field label i {
    font-size: 13px;
    color: #999;
    width: 16px;
}

.wpm-generator-wrapper .wpm-checkbox-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 4px;
}

.wpm-generator-wrapper .wpm-checkbox-label {
    display: flex !important;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 500;
    color: #555;
    cursor: pointer;
    padding: 6px 12px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    transition: all 0.2s;
}

.wpm-generator-wrapper .wpm-checkbox-label input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: var(--wpm-accent);
    cursor: pointer;
}

.wpm-generator-wrapper .wpm-checkbox-label:has(input:checked) {
    border-color: var(--wpm-accent);
    background: color-mix(in srgb, var(--wpm-accent) 10%, transparent);
    color: var(--wpm-accent);
}

.wpm-generator-wrapper .wpm-opcional {
    font-weight: 400;
    font-size: 11px;
    color: #aaa;
}

.wpm-generator-wrapper .wpm-obligatorio {
    color: #e74c3c;
    font-weight: 700;
}

.wpm-generator-wrapper .wpm-requerido-texto {
    font-size: 10px;
    font-weight: 400;
    opacity: 0.8;
}

.wpm-generator-wrapper .wpm-field-error input,
.wpm-generator-wrapper .wpm-field-error select,
.wpm-generator-wrapper .wpm-field-error textarea {
    border-color: #e74c3c !important;
    box-shadow: 0 0 0 2px rgba(231, 76, 60, 0.2) !important;
}

.wpm-generator-wrapper .wpm-field-error .wpm-checkbox-group {
    padding: 8px;
    border: 2px solid #e74c3c;
    border-radius: 8px;
    background: rgba(231, 76, 60, 0.05);
}

.wpm-generator-wrapper .wpm-select,
.wpm-generator-wrapper .wpm-input,
.wpm-generator-wrapper .wpm-textarea {
    width: 100%;
    padding: 10px 14px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    background: #fff;
    transition: border-color 0.2s;
    color: #333;
}

.wpm-generator-wrapper .wpm-select:focus,
.wpm-generator-wrapper .wpm-input:focus,
.wpm-generator-wrapper .wpm-textarea:focus {
    outline: none;
    border-color: var(--wpm-accent);
}

.wpm-generator-wrapper .wpm-textarea {
    resize: vertical;
    min-height: 50px;
}

.wpm-generator-wrapper .wpm-select {
    cursor: pointer;
    appearance: auto;
}

.wpm-generator-wrapper .wpm-cuadros-foto {
    display: flex;
    gap: 8px;
    margin-top: 6px;
}

.wpm-generator-wrapper .wpm-cuadro-foto {
    width: 70px;
    height: 70px;
    border: 2px dashed #d0d0d0;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
    position: relative;
    overflow: hidden;
    flex-shrink: 0;
    background: #fafafa;
}

.wpm-generator-wrapper .wpm-cuadro-foto:hover {
    border-color: #e74c3c;
    background: color-mix(in srgb, var(--wpm-accent) 10%, transparent);
}

.wpm-generator-wrapper .wpm-cuadro-foto i {
    font-size: 28px;
    color: #bbb;
    pointer-events: none;
}

.wpm-generator-wrapper .wpm-cuadro-foto.has-foto {
    border-style: solid;
    border-color: #e0e0e0;
}

.wpm-generator-wrapper .wpm-cuadro-foto.has-foto i {
    display: none;
}

.wpm-generator-wrapper .wpm-cuadro-foto .wpm-cuadro-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
}

.wpm-generator-wrapper .wpm-cuadro-foto .wpm-cuadro-del {
    position: absolute;
    top: 2px;
    right: 2px;
    width: 18px;
    height: 18px;
    border: none;
    border-radius: 50%;
    background: rgba(231,76,60,0.8);
    color: #fff;
    font-size: 12px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    line-height: 1;
    z-index: 1;
}

.wpm-generator-wrapper .wpm-plantilla-contenedor {
    width: 100%;
    display: flex;
    justify-content: center;
    overflow: visible;
    min-height: 600px;
}

.wpm-generator-wrapper .wpm-plantilla-scale {
    width: 600px;
    height: 600px;
    transform-origin: center;
    overflow: visible;
    flex-shrink: 0;
    transition: transform 0.15s ease;
}

.wpm-generator-wrapper .wpm-plantilla {
    width: 600px;
    height: 600px;
    flex-shrink: 0;
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    position: relative;
}

.wpm-generator-wrapper #wpm-fotos {
    position: absolute;
    opacity: 0;
    width: 0.1px;
    height: 0.1px;
}

.wpm-generator-wrapper,
.wpm-generator-wrapper *,
.wpm-generator-wrapper *::before,
.wpm-generator-wrapper *::after {
    box-sizing: border-box;
}

.wpm-generator-wrapper .wpm-plantilla-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 22px;
    min-height: 60px;
    flex: 0 0 10%;
    position: relative;
    z-index: 2;
    overflow: hidden;
}

.wpm-generator-wrapper .wpm-plantilla-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
    overflow: hidden;
}

.wpm-generator-wrapper #wpm-plantilla-titulo,
.wpm-generator-wrapper #wpm-plantilla-nombre {
    font-family: 'Luckiest Guy', 'Poppins', sans-serif;
    font-size: 18px;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    white-space: normal;
    word-break: break-word;
    overflow: visible;
}

.wpm-generator-wrapper .wpm-plantilla-header-left i {
    font-size: 30px;
}

.wpm-generator-wrapper .wpm-plantilla-header-right {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    font-weight: 600;
    opacity: 0.9;
}

.wpm-generator-wrapper .wpm-plantilla-logo {
    height: 32px;
    width: auto;
    max-width: 60px;
    flex-shrink: 0;
    border-radius: 4px;
}

.wpm-generator-wrapper .wpm-plantilla-fotos {
    flex: 0 0 64%;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    z-index: 1;
    border-radius: 16px;
}

.wpm-generator-wrapper .wpm-plantilla-fotos img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.wpm-generator-wrapper .wpm-fotos-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: rgba(255,255,255,0.6);
    font-size: 14px;
    font-weight: 500;
}

.wpm-generator-wrapper .wpm-fotos-placeholder i {
    font-size: 40px;
    filter: brightness(0) invert(1);
}

    .wpm-generator-wrapper .wpm-plantilla-datos {
    display: flex;
    flex-direction: column;
    flex: 0 0 26%;
    padding: 16px 20px 10px;
    font-size: 14px;
    font-weight: 600;
    position: relative;
    z-index: 2;
    overflow: hidden;
    min-height: 0;
}

.wpm-generator-wrapper .wpm-datos-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    flex: 1;
    align-content: center;
}

.wpm-generator-wrapper .wpm-capturando .wpm-foto-controles,
.wpm-generator-wrapper .wpm-capturando .wpm-resize-handle,
.wpm-generator-wrapper .wpm-capturando .wpm-cuadro-del {
    display: none !important;
}

.wpm-generator-wrapper .wpm-plantilla-datos-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-shrink: 0;
    margin-top: auto;
    padding-top: 8px;
    border-top: 1px solid rgba(255,255,255,0.2);
    font-size: 11px;
    font-weight: 600;
    position: relative;
    z-index: 1;
}

.wpm-generator-wrapper .wpm-plantilla-datos-footer span {
    display: flex;
    align-items: center;
    gap: 5px;
    opacity: 0.85;
}

.wpm-generator-wrapper .wpm-plantilla-datos-footer .wpm-df-center {
    font-style: italic;
    font-weight: 500;
}

.wpm-generator-wrapper .wpm-dato-fecha {
    position: absolute;
    z-index: 3;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    align-items: center;
    justify-content: center;
    height: 28px;
    font-size: 13px;
    font-weight: 700;
    padding: 0 20px;
    letter-spacing: 1px;
    border-radius: 20px;
    background: rgba(0,0,0,0.15);
    line-height: 1;
    white-space: nowrap;
}

.wpm-generator-wrapper .wpm-dato {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
    font-weight: 600;
    padding: 8px 12px;
    border-radius: 8px;
    background: rgba(0,0,0,0.06);
    transition: background 0.2s;
    position: relative;
    z-index: 1;
    overflow: hidden;
}

.wpm-generator-wrapper .wpm-dato i {
    font-size: 16px;
    color: #fff;
    flex-shrink: 0;
    width: 20px;
    text-align: center;
}

.wpm-generator-wrapper .wpm-dato span {
    line-height: 1.3;
    white-space: normal;
    word-break: break-word;
    overflow: visible;
}

.wpm-generator-wrapper .wpm-dato-sanitario {
    justify-content: flex-start;
    gap: 6px;
    background: rgba(0,0,0,0.06);
    padding: 8px 12px;
    font-size: 13px;
}

.wpm-generator-wrapper .wpm-dato-sanitario i {
    font-size: 16px;
    flex-shrink: 0;
}

.wpm-generator-wrapper .wpm-dato-sanitario > span {
    white-space: normal;
    line-height: 1.4;
    min-width: 0;
}



.wpm-generator-wrapper .wpm-editor-foto {
    position: relative;
    overflow: hidden;
    cursor: grab;
    outline: 1px solid rgba(0,0,0,0.08);
}

.wpm-generator-wrapper .wpm-editor-foto:active {
    cursor: grabbing;
}

.wpm-generator-wrapper .wpm-editor-foto .wpm-foto-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-repeat: no-repeat;
    background-size: 100%;
    background-position: 50% 50%;
    will-change: transform, background-size, background-position;
}

.wpm-generator-wrapper .wpm-editor-foto .wpm-foto-controles {
    position: absolute;
    top: 6px;
    right: 6px;
    display: flex;
    gap: 4px;
    opacity: 0;
    transition: opacity 0.2s;
    z-index: 2;
}

.wpm-generator-wrapper .wpm-editor-foto:hover .wpm-foto-controles {
    opacity: 1;
}

.wpm-generator-wrapper .wpm-foto-controles button {
    width: 26px;
    height: 26px;
    border: none;
    border-radius: 50%;
    background: rgba(0,0,0,0.5);
    color: #fff;
    font-size: 13px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
}

.wpm-generator-wrapper .wpm-foto-controles button:hover {
    background: rgba(0,0,0,0.8);
}

.wpm-generator-wrapper .wpm-foto-controles .wpm-btn-eliminar {
    background: rgba(231,76,60,0.7);
}

.wpm-generator-wrapper .wpm-foto-controles .wpm-btn-eliminar:hover {
    background: rgba(231,76,60,1);
}

.wpm-generator-wrapper .wpm-resize-handle {
    transition: background 0.2s, opacity 0.2s;
    opacity: 0.6;
    font-family: 'Poppins', sans-serif;
}

.wpm-generator-wrapper .wpm-resize-handle:hover,
.wpm-generator-wrapper .wpm-resize-handle:active {
    opacity: 1;
    background: rgba(255,255,255,0.95) !important;
}

.wpm-generator-wrapper .wpm-plantilla::before {
    content: '';
    position: absolute;
    inset: 0;
    background: url('https://javierlarrea.com/wp-content/uploads/2026/07/bg-generador-plantillas.webp') center/cover no-repeat;
    opacity: 0.15;
    pointer-events: none;
    z-index: 0;
}

.wpm-generator-wrapper .wpm-texto-gen {
    width: 100%;
}

.wpm-generator-wrapper .wpm-texto-gen label {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
}

.wpm-generator-wrapper .wpm-texto-gen label i {
    color: #e74c3c;
    font-size: 14px;
}

.wpm-generator-wrapper .wpm-textarea-gen {
    width: 100%;
    padding: 12px 14px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    line-height: 1.6;
    resize: vertical;
    background: #fff;
    color: #333;
    transition: border-color 0.2s;
}

.wpm-generator-wrapper .wpm-textarea-gen:focus {
    outline: none;
    border-color: var(--wpm-accent);
}

.wpm-generator-wrapper .wpm-texto-gen-wrapper {
    position: relative;
}

.wpm-generator-wrapper .wpm-btn-copy-text {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(85,85,85,0.85);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: background 0.2s;
    z-index: 2;
    line-height: 1;
}
.wpm-generator-wrapper .wpm-btn-copy-text:hover {
    background: rgba(85,85,85,1);
}
.wpm-generator-wrapper .wpm-btn-copy-text.wpm-btn-copy-success {
    background: rgba(39,174,96,0.9);
    pointer-events: none;
}

.wpm-generator-wrapper .wpm-acciones {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    width: 100%;
}

.wpm-generator-wrapper .wpm-btn {
    flex: 1;
    min-width: 140px;
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: normal;
    word-break: break-word;
    min-width: 0;
    transition: all 0.2s;
}

.wpm-generator-wrapper .wpm-btn-split {
    display: flex;
    flex: 1;
    min-width: 140px;
    padding: 0;
    border: none;
    border-radius: 10px;
    overflow: hidden;
    cursor: default;
}
.wpm-generator-wrapper .wpm-btn-split-btn {
    flex: 1;
    border: none;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 6px;
    transition: background 0.2s;
    white-space: normal;
    word-break: break-word;
    text-align: center;
    min-width: 0;
}
.wpm-generator-wrapper .wpm-btn-split-btn i {
    color: #fff;
    flex-shrink: 0;
}
.wpm-generator-wrapper .wpm-btn-split-divider {
    width: 1px;
    background: rgba(255,255,255,0.2);
    align-self: stretch;
    flex-shrink: 0;
}

.wpm-btn-split-descargar { background: var(--wpm-accent); }
.wpm-btn-split-descargar:hover { background: color-mix(in srgb, var(--wpm-accent) 80%, #000); }
.wpm-btn-split-compartir { background: #27ae60; }
.wpm-btn-split-compartir:hover { background: color-mix(in srgb, #27ae60 80%, #000); }

.wpm-generator-wrapper .wpm-btn-split-gris { background: #555; }
.wpm-generator-wrapper .wpm-btn-split-gris .wpm-btn-split-btn:hover { background: rgba(0,0,0,0.15); }

.wpm-generator-wrapper .wpm-btn-reportes {
    flex: 0 0 auto;
    min-width: 0;
    padding: 12px 16px;
    border: none;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    white-space: nowrap;
    background: #555;
    color: #fff;
    transition: background 0.2s;
}
.wpm-generator-wrapper .wpm-btn-reportes:hover {
    background: #444;
}
.wpm-generator-wrapper .wpm-btn-reportes i {
    color: #fff;
}

.wpm-generator-wrapper .wpm-acciones .wpm-btn i { color: #fff; }

/* Mis Reportes Modal */
.wpm-reportes-overlay {
    position: fixed;
    inset: 0;
    z-index: 10000;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: stretch;
    justify-content: flex-end;
}

.wpm-reportes-panel {
    width: 420px;
    max-width: 100%;
    background: #fff;
    display: flex;
    flex-direction: column;
    animation: wpm-slide-right 0.3s ease;
    box-shadow: -4px 0 24px rgba(0,0,0,0.15);
}

@keyframes wpm-slide-right {
    from { transform: translateX(100%); }
    to { transform: translateX(0); }
}

@keyframes wpm-slide-up {
    from { transform: translateY(100%); }
    to { transform: translateY(0); }
}

.wpm-reportes-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid #eee;
    flex-shrink: 0;
}
.wpm-reportes-header h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}
.wpm-reportes-header h2 i {
    color: #e74c3c;
}

.wpm-reportes-close {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: #f0f0f0;
    color: #666;
    font-size: 16px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s;
    flex-shrink: 0;
}
.wpm-reportes-close:hover {
    background: #e0e0e0;
    color: #333;
}

.wpm-reportes-grid {
    flex: 1;
    overflow-y: auto;
    padding: 20px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    align-content: start;
}

.wpm-reportes-empty {
    grid-column: 1 / -1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px 20px;
    color: #999;
    min-height: 200px;
}
.wpm-reportes-empty i {
    font-size: 48px;
    margin-bottom: 16px;
    color: #ddd;
}
.wpm-reportes-empty p {
    margin: 4px 0;
    font-size: 14px;
}
.wpm-reportes-empty-sub {
    font-size: 12px !important;
    color: #bbb;
}

.wpm-reporte-card {
    background: #f8f8f8;
    border-radius: 12px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    transition: box-shadow 0.2s;
    cursor: pointer;
}
.wpm-reporte-card:hover {
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}
.wpm-reporte-card-img {
    width: 100%;
    aspect-ratio: 1;
    object-fit: cover;
    display: block;
    background: #eee;
}
.wpm-reporte-card-body {
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}
.wpm-reporte-card-info {
    flex: 1;
    min-width: 0;
}
.wpm-reporte-card-nombre {
    font-size: 14px;
    font-weight: 700;
    color: #333;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.wpm-reporte-card-tipo {
    font-size: 11px;
    color: #999;
    margin-top: 2px;
}
.wpm-reporte-card-ver {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: none;
    background: transparent;
    color: #ccc;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: color 0.2s;
}
.wpm-reporte-card-ver:hover {
    color: #e74c3c;
}

/* Detail Modal - right panel (matches Mis Reportes modal) */
.wpm-reportes-detail-overlay {
    position: fixed;
    inset: 0;
    z-index: 10001;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: stretch;
    justify-content: flex-end;
}

.wpm-reportes-detail-panel {
    width: 420px;
    max-width: 100%;
    background: #fff;
    display: flex;
    flex-direction: column;
    animation: wpm-slide-right 0.3s ease;
    box-shadow: -4px 0 24px rgba(0,0,0,0.15);
}

.wpm-reportes-detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px;
    border-bottom: 1px solid #eee;
    flex-shrink: 0;
}
.wpm-reportes-detail-header h2 {
    margin: 0;
    font-size: 18px;
    font-weight: 700;
    color: #333;
    display: flex;
    align-items: center;
    gap: 10px;
}
.wpm-reportes-detail-header h2 i {
    color: var(--wpm-accent);
}

.wpm-reportes-detail-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
}
.wpm-reportes-detail-img {
    width: 100%;
    border-radius: 10px;
    margin-bottom: 16px;
    background: #eee;
}
.wpm-reportes-detail-acciones {
    margin-bottom: 16px;
}

.wpm-reportes-detail-body .wpm-btn-split {
    display: flex;
    flex: 1;
    min-width: 140px;
    padding: 0;
    border: none;
    border-radius: 10px;
    overflow: hidden;
    cursor: default;
}
.wpm-reportes-detail-body .wpm-btn-split-btn {
    flex: 1;
    border: none;
    color: #fff;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 12px 6px;
    transition: background 0.2s;
    white-space: normal;
    word-break: break-word;
    text-align: center;
    min-width: 0;
}
.wpm-reportes-detail-body .wpm-btn-split-btn i {
    color: #fff;
    flex-shrink: 0;
}
.wpm-reportes-detail-body .wpm-btn-split-divider {
    width: 1px;
    background: rgba(255,255,255,0.2);
    align-self: stretch;
    flex-shrink: 0;
}
.wpm-reportes-detail-body .wpm-btn-split-descargar { background: var(--wpm-accent); }
.wpm-reportes-detail-body .wpm-btn-split-descargar:hover { background: color-mix(in srgb, var(--wpm-accent) 80%, #000); }
.wpm-reportes-detail-body .wpm-btn-split-compartir { background: #27ae60; }
.wpm-reportes-detail-body .wpm-btn-split-compartir:hover { background: color-mix(in srgb, #27ae60 80%, #000); }

.wpm-reportes-detail-body .wpm-textarea-gen {
    width: 100%;
    padding: 12px 14px;
    border: 2px solid #e0e0e0;
    border-radius: 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    line-height: 1.6;
    resize: vertical;
    background: #fff;
    color: #333;
    transition: border-color 0.2s;
    box-sizing: border-box;
}
.wpm-reportes-detail-body .wpm-textarea-gen:focus {
    outline: none;
    border-color: var(--wpm-accent);
}
.wpm-reportes-detail-body .wpm-texto-gen-wrapper {
    position: relative;
}
.wpm-reportes-detail-body .wpm-btn-copy-text {
    position: absolute;
    top: 8px;
    right: 8px;
    background: rgba(85,85,85,0.85);
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 5px 10px;
    font-family: 'Poppins', sans-serif;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: background 0.2s;
    z-index: 2;
    line-height: 1;
}
.wpm-reportes-detail-body .wpm-btn-copy-text:hover {
    background: rgba(85,85,85,1);
}
.wpm-reportes-detail-body .wpm-btn-copy-text.wpm-btn-copy-success {
    background: rgba(39,174,96,0.9);
    pointer-events: none;
}
.wpm-reporte-detail-eliminar {
    width: 100%;
    padding: 12px;
    border: 2px solid #e74c3c;
    border-radius: 10px;
    background: transparent;
    color: #e74c3c;
    font-family: 'Poppins', sans-serif;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    box-sizing: border-box;
    margin-top: 16px;
}
.wpm-reporte-detail-eliminar:hover {
    background: #e74c3c;
    color: #fff;
}
.wpm-reportes-grid,
.wpm-reportes-detail-body,
html {
    scrollbar-width: none;
}
.wpm-reportes-grid::-webkit-scrollbar,
.wpm-reportes-detail-body::-webkit-scrollbar,
html::-webkit-scrollbar {
    display: none;
}

.wpm-textarea-gen,
.wpm-reportes-detail-body .wpm-textarea-gen {
    scrollbar-width: thin;
    scrollbar-color: rgba(0,0,0,0.2) transparent;
}
.wpm-textarea-gen::-webkit-scrollbar,
.wpm-reportes-detail-body .wpm-textarea-gen::-webkit-scrollbar {
    width: 4px;
}
.wpm-textarea-gen::-webkit-scrollbar-thumb,
.wpm-reportes-detail-body .wpm-textarea-gen::-webkit-scrollbar-thumb {
    background: rgba(0,0,0,0.2);
    border-radius: 2px;
}
.wpm-textarea-gen::-webkit-scrollbar-track,
.wpm-reportes-detail-body .wpm-textarea-gen::-webkit-scrollbar-track {
    background: transparent;
}

.wpm-btn-camara-flotante {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    position: fixed;
    bottom: 24px;
    right: 24px;
    width: 52px;
    height: 52px;
    padding: 0 14px;
    border-radius: 26px;
    border: none;
    background: #e74c3c;
    color: #fff;
    font-size: 20px;
    cursor: pointer;
    z-index: 9999;
    transition: background 0.2s, transform 0.15s, width 0.35s ease, padding 0.35s ease;
    white-space: nowrap;
    visibility: hidden;
}
.wpm-btn-camara-flotante.wpm-btn-camara-visible {
    visibility: visible !important;
}
.wpm-btn-camara-flotante:hover {
    background: #c0392b;
}
.wpm-btn-camara-flotante:active {
    transform: scale(0.95) !important;
}
.wpm-btn-camara-flotante.wpm-btn-camara-expandido {
    width: auto;
    padding: 0 16px 0 14px;
}
.wpm-btn-camara-flotante.wpm-btn-camara-expandido .wpm-btn-camara-texto {
    max-width: 180px;
    opacity: 1;
    margin-left: 8px;
}
.wpm-btn-camara-texto {
    white-space: nowrap;
    overflow: hidden;
    max-width: 0;
    opacity: 0;
    font-size: 13px;
    font-weight: 700;
    font-family: 'Poppins', sans-serif;
    transition: max-width 0.35s ease, opacity 0.3s ease, margin 0.3s ease;
    margin-left: 0;
}
.wpm-btn-camara-flotante.wpm-btn-camara-float-anim {
    animation: wpm-camara-float 3s ease-in-out 1;
}
.wpm-btn-camara-flotante.wpm-btn-deshabilitado {
    opacity: 0.4;
    pointer-events: none;
}
@keyframes wpm-camara-float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-6px); }
}

@media (max-width: 768px) {
    .wpm-reportes-overlay {
        align-items: flex-end;
        justify-content: center;
    }
    .wpm-reportes-detail-overlay {
        align-items: flex-end;
        justify-content: center;
    }
    .wpm-reportes-panel {
        width: 100%;
        max-height: 95dvh;
        border-radius: 20px 20px 0 0;
        animation: wpm-slide-up 0.3s ease;
    }
    .wpm-reportes-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        padding: 16px;
    }
    .wpm-reportes-detail-panel {
        width: 100%;
        max-width: 100%;
        max-height: 95dvh;
        border-radius: 20px 20px 0 0;
        animation: wpm-slide-up 0.3s ease;
    }
}

@media (prefers-color-scheme: dark) {
    .wpm-generator-wrapper {
        background: #121212;
        box-shadow: 0 4px 20px rgba(0,0,0,0.4);
    }

    .wpm-generator-wrapper .wpm-form-panel {
        background: #121212;
        border-right-color: #2a2a2a;
    }

    .wpm-generator-wrapper .wpm-preview-panel {
        background: #121212;
    }

    .wpm-generator-wrapper .wpm-titulo-form {
        color: #e0e0e0;
    }

    .wpm-generator-wrapper .wpm-titulo-preview {
        color: #e0e0e0;
    }

    .wpm-generator-wrapper .wpm-titulo-preview i {
        color: #e74c3c;
    }
    .wpm-generator-wrapper .wpm-titulo-preview i::before {
        filter: none !important;
    }

    .wpm-generator-wrapper .wpm-titulo-form,
    .wpm-generator-wrapper .wpm-titulo-preview {
        border-bottom-color: #333;
    }

    .wpm-generator-wrapper .wpm-field label {
        color: #bbb;
    }

    .wpm-generator-wrapper .wpm-field label i {
        color: #666;
    }

    .wpm-generator-wrapper .wpm-select,
    .wpm-generator-wrapper .wpm-input,
    .wpm-generator-wrapper .wpm-textarea {
        border-color: #333;
        background: #242424;
        color: #ddd;
    }

    .wpm-generator-wrapper .wpm-checkbox-label {
        border-color: #333;
        color: #bbb;
        background: #222;
    }

    .wpm-generator-wrapper .wpm-checkbox-label:has(input:checked) {
        border-color: var(--wpm-accent);
        background: #2a1f0e;
        color: var(--wpm-accent);
    }

    .wpm-generator-wrapper .wpm-opcional {
        color: #555;
    }

    .wpm-generator-wrapper .wpm-cuadro-foto {
        border-color: #333;
        background: #1e1e1e;
    }

    .wpm-generator-wrapper .wpm-cuadro-foto:hover {
        background: #2a1f0e;
        border-color: #e74c3c;
    }

    .wpm-generator-wrapper .wpm-cuadro-foto i {
        color: #555;
    }

    .wpm-generator-wrapper .wpm-cuadro-foto.has-foto {
        border-color: #333;
    }

    .wpm-generator-wrapper .wpm-texto-gen label {
        color: #bbb;
    }

    .wpm-generator-wrapper .wpm-textarea-gen {
        border-color: #333;
        background: #242424;
        color: #ddd;
    }

    .wpm-generator-wrapper .wpm-plantilla {
        background: #fff;
        box-shadow: 0 4px 16px rgba(0,0,0,0.4);
    }

    .wpm-generator-wrapper .wpm-resize-handle {
        background: rgba(60,60,60,0.8);
        color: #ccc;
    }

    .wpm-generator-wrapper .wpm-resize-handle:hover,
    .wpm-generator-wrapper .wpm-resize-handle:active {
        background: rgba(80,80,80,0.95) !important;
    }

    .wpm-generator-wrapper .fas:before,
    .wpm-generator-wrapper .fab:before {
        filter: invert(1);
    }

    .wpm-generator-wrapper .wpm-plantilla .fas:before,
    .wpm-generator-wrapper .wpm-plantilla .fab:before {
        filter: brightness(0) invert(1);
    }

    .wpm-generator-wrapper .wpm-acciones .fas:before,
    .wpm-generator-wrapper .wpm-acciones .fab:before {
        filter: none;
    }

    .wpm-generator-wrapper .wpm-titulo-form i {
        color: #e74c3c;
    }
    .wpm-generator-wrapper .wpm-titulo-form i::before,
    .wpm-generator-wrapper .wpm-titulo-preview i::before {
        filter: none !important;
    }

    .wpm-generator-wrapper .wpm-texto-gen label i {
        color: #e74c3c;
    }
    .wpm-generator-wrapper .wpm-texto-gen label i::before {
        filter: none !important;
    }

    .wpm-reportes-panel,
    .wpm-reportes-detail-panel {
        background: #1a1a1a;
    }
    .wpm-reportes-header,
    .wpm-reportes-detail-header {
        border-bottom-color: #333;
    }
    .wpm-reportes-header h2,
    .wpm-reportes-detail-header h2 {
        color: #e0e0e0;
    }
    .wpm-reportes-close {
        background: #333;
        color: #999;
    }
    .wpm-reportes-close:hover {
        background: #444;
        color: #fff;
    }
    .wpm-reporte-card {
        background: #242424;
    }
    .wpm-reporte-card-nombre {
        color: #e0e0e0;
    }
    .wpm-reporte-card-tipo {
        color: #666;
    }
    .wpm-reporte-card-img {
        background: #1e1e1e;
    }
    .wpm-reportes-detail-body .wpm-textarea-gen {
        border-color: #333;
        background: #242424;
        color: #ddd;
    }
    .wpm-reportes-detail-body .wpm-btn-copy-text {
        background: rgba(200,200,200,0.15);
    }
    .wpm-reportes-detail-body .wpm-btn-copy-text:hover {
        background: rgba(200,200,200,0.25);
    }
    .wpm-reportes-detail-body .wpm-btn-copy-text.wpm-btn-copy-success {
        background: rgba(39,174,96,0.9);
    }
    .wpm-reporte-detail-eliminar {
        border-color: #e74c3c;
        color: #e74c3c;
    }
    .wpm-reporte-detail-eliminar:hover {
        background: #e74c3c;
        color: #fff;
    }
    .wpm-textarea-gen,
    .wpm-reportes-detail-body .wpm-textarea-gen {
        scrollbar-color: rgba(255,255,255,0.15) transparent;
    }
    .wpm-textarea-gen::-webkit-scrollbar-thumb,
    .wpm-reportes-detail-body .wpm-textarea-gen::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.15);
    }
}

.wpm-generator-wrapper .wpm-plantilla .fas:before,
.wpm-generator-wrapper .wpm-plantilla .fab:before {
    filter: brightness(0) invert(1);
}

.wpm-generator-wrapper .wpm-field-extra {
    margin-top: 6px;
}

@media (max-width: 800px) {
    .wpm-generator-wrapper .wpm-layout {
        grid-template-columns: 1fr;
    }

    .wpm-generator-wrapper .wpm-form-panel {
        border-right: none;
        margin-bottom: 16px;
    }

    .wpm-generator-wrapper .wpm-form-panel::after {
        content: '';
        display: block;
        border-bottom: 1px dashed #ddd;
        margin-top: 16px;
    }

    .wpm-generator-wrapper .wpm-acciones {
        flex-direction: column;
    }

    .wpm-generator-wrapper .wpm-btn {
        min-width: auto;
    }
}

@media (max-width: 480px) {
    .wpm-generator-wrapper {
        margin: 5px;
        border-radius: 8px;
        width: calc(100% - 10px);
        max-width: calc(100vw - 10px);
        overflow-x: hidden;
    }

    .wpm-generator-wrapper .wpm-layout {
        min-height: auto;
        width: 100%;
    }

    .wpm-generator-wrapper .wpm-form-panel {
        padding: 12px;
        overflow-x: hidden;
    }

    .wpm-generator-wrapper .wpm-textarea {
        resize: none;
    }

    .wpm-generator-wrapper .wpm-preview-panel {
        padding: 8px;
        overflow: hidden;
    }

    .wpm-generator-wrapper .wpm-plantilla-contenedor {
        overflow: hidden;
    }

    .wpm-generator-wrapper .wpm-titulo-form {
        font-size: 15px;
        margin-bottom: 12px;
    }

    .wpm-generator-wrapper .wpm-field {
        margin-bottom: 10px;
    }

    .wpm-generator-wrapper .wpm-field-row {
        flex-direction: column;
        gap: 0;
    }

    .wpm-generator-wrapper .wpm-field label {
        font-size: 11px;
    }

    .wpm-generator-wrapper .wpm-select,
    .wpm-generator-wrapper .wpm-input,
    .wpm-generator-wrapper .wpm-textarea {
        padding: 6px 10px;
        font-size: 12px;
        max-width: 100%;
        box-sizing: border-box;
    }

    .wpm-generator-wrapper .wpm-field {
        max-width: 100%;
    }

    .wpm-generator-wrapper .wpm-field-half {
        max-width: 100%;
    }

    .wpm-generator-wrapper .wpm-textarea-gen {
        max-width: 100%;
    }

    .wpm-generator-wrapper .wpm-checkbox-label {
        font-size: 12px;
        padding: 5px 10px;
        max-width: 100%;
    }

    .wpm-generator-wrapper .wpm-checkbox-group {
        flex-direction: column;
        gap: 6px;
    }

    .wpm-generator-wrapper .wpm-preview-panel {
        padding: 6px;
        gap: 8px;
        overflow: hidden;
    }

    .wpm-generator-wrapper .wpm-plantilla-contenedor {
        min-height: 600px;
        overflow: visible;
        margin-top: -70px;
    }

    .wpm-generator-wrapper .wpm-texto-gen {
        margin-top: -140px;
    }

    .wpm-generator-wrapper .wpm-titulo-preview {
        font-size: 15px;
    }

    .wpm-generator-wrapper .wpm-info-legal p {
        font-size: 11px;
    }

    .wpm-generator-wrapper .wpm-info-legal .wpm-legal {
        font-size: 10px;
    }

    .wpm-generator-wrapper .wpm-plantilla .fas:before,
    .wpm-generator-wrapper .wpm-plantilla .fab:before {
        filter: brightness(0) invert(0.85);
    }

    .wpm-generator-wrapper .wpm-acciones .wpm-btn i::before {
        filter: brightness(0) invert(1);
    }

    .wpm-generator-wrapper .wpm-plantilla-header {
        padding: 12px 14px;
        min-height: 70px;
    }

    .wpm-generator-wrapper #wpm-plantilla-titulo,
    .wpm-generator-wrapper #wpm-plantilla-nombre {
        font-size: 14px;
    }

    .wpm-generator-wrapper .wpm-plantilla-header-left {
        gap: 6px;
    }

    .wpm-generator-wrapper .wpm-plantilla-header-left i {
        font-size: 24px;
    }

    .wpm-generator-wrapper .wpm-dato-fecha {
        font-size: 12px;
        height: 24px;
        padding: 0 14px;
    }

    .wpm-generator-wrapper .wpm-plantilla-datos {
        padding: 12px 12px 8px;
        font-size: 12px;
    }

    .wpm-generator-wrapper .wpm-datos-grid {
        gap: 4px;
    }

    .wpm-generator-wrapper .wpm-plantilla-datos-footer {
        font-size: 10px;
        padding-top: 6px;
    }

    .wpm-generator-wrapper .wpm-dato {
        font-size: 12px;
        padding: 6px 8px;
    }

    .wpm-generator-wrapper .wpm-dato i {
        font-size: 14px;
        width: 16px;
        display: flex;
        align-items: center;
    }

    .wpm-generator-wrapper .wpm-dato-sanitario {
        font-size: 11px;
        padding: 6px 8px;
    }

    .wpm-generator-wrapper .wpm-editor-foto .wpm-foto-controles {
        opacity: 1;
        top: 4px;
        right: 4px;
        gap: 6px;
    }

    .wpm-generator-wrapper .wpm-foto-controles button {
        width: 36px;
        height: 36px;
        font-size: 18px;
    }

    .wpm-generator-wrapper .wpm-resize-handle {
        width: 20px !important;
        font-size: 14px !important;
        opacity: 0.9 !important;
    }

/* Poppins font self-hosted via @font-face */

<?php foreach ($icon_css as $class => $data): ?>.wpm-generator-wrapper .<?= $class ?>:before { background-image: url("data:image/svg+xml,<?= rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="' . $data[0] . '">' . $data[1] . '</svg>') ?>"); }
<?php endforeach; ?>
.wpm-generator-wrapper .fa-spin:before {
    content: '';
    display: inline-block;
    width: 1em;
    height: 1em;
    background-size: contain;
    background-repeat: no-repeat;
    background-position: center;
    animation: wpm-fa-spin 2s linear infinite;
}

@keyframes wpm-fa-spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>

<script>
(function() {
    'use strict';

    var estadosTelFijo = <?= json_encode($estados_con_tel_fijo) ?>;
    var telFijoBAC = <?= json_encode($tel_fijo_bac) ?>;
    var fotos = [];

    var sanitarioMap = {
        'perdido': ['Con collar', 'Identificado', 'Esterilizado'],
        'adoptame': ['Desparasitado', 'Vacunado', 'Esterilizado'],
        'adoptado': ['Desparasitado', 'Vacunado', 'Esterilizado'],
        'hogar_temporal': ['Desparasitado', 'Vacunado', 'Esterilizado'],
        'rescatado': ['Desparasitado', 'Vacunado', 'Esterilizado'],
        'abandonado': ['Desparasitado', 'Vacunado', 'Esterilizado'],
        'accidentado': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'atropello': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'herido': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'mutilacion': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'maltrato_animal': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'nodriza': ['Hospitalizado', 'En recuperaci\u00f3n', 'Requiere cirug\u00eda'],
        'rec_economica': ['Hospitalizado', 'En tratamiento', 'Urgente'],
        'medicamento': ['Hospitalizado', 'En tratamiento', 'Urgente'],
    };

    var estadosConFecha = ['evolucion', 'actualizacion', 'fallecido'];

    var headerNombreMap = {
        perdido: '\u00a1AY\u00daDANOS A ENCONTRAR A ',
        adoptame: '\u00a1ADOPCI\u00d3N RESPONSABLE PARA ',
        adoptado: '\u00a1FELIZMENTE ADOPTADO ',
        hogar_temporal: 'BUSCA HOGAR TEMPORAL ',
        rescatado: '\u00a1RESCATADO ',
        abandonado: 'FUE ABANDONADO ',
        accidentado: 'ACCIDENTADO ',
        atropello: 'ATROPELLADO ',
        herido: 'HERIDO ',
        maltrato_animal: 'ALTO AL MALTRATO ANIMAL - ',
        mutilacion: 'MUTILADO ',
        nodriza: 'BUSCA NODRIZA PARA ',
        rec_economica: 'RECOLECCI\u00d3N ECON\u00d3MICA - ',
        medicamento: 'NECESITA MEDICAMENTO - ',
        evolucion: 'EVOLUCI\u00d3N - ',
        transporte: 'BUSCA TRANSPORTE PARA ',
        actualizacion: 'ACTUALIZACI\u00d3N - ',
        fallecido: 'VOLASTE AL CIELO ',
    };

    var razasPorEspecie = {
        perro: ['Mixto','Pastor Alemán','Labrador','Golden Retriever','Bulldog','Caniche','Chihuahua','Pitbull','Boxer','Beagle','Pastor Belga','Husky','Dálmata','Doberman','Rottweiler','San Bernardo','Yorkshire','Schnauzer','Shih Tzu','Pug','Otra'],
        gato:  ['Mixto','Persa','Siamés','Maine Coon','Bengalí','Sphynx','Angora','Ragdoll','Exótico','Scottish Fold','British Shorthair','Abisinio','Birmano','Otra'],
        ave:   ['Mixto','Otra'],
        reptil:['Mixto','Otra'],
        pez:   ['Mixto','Otra'],
        conejo:['Mixto','Otra'],
        hamster:['Mixto','Otra'],
        otro:  ['Mixto','Otra'],
    };

    var provinciasMunicipios = {
        'Pinar del Río': ['Consolación del Sur','Los Palacios','Mantua','Minas de Matahambre','Pinar del Río','San Juan y Martínez','San Luis','Sandino','Viñales'],
        'Artemisa': ['Alquízar','Artemisa','Bauta','Caimito','Guanajay','Güira de Melena','Mariel','San Antonio de los Baños','Bahía Honda','Candelaria','San Cristóbal'],
        'La Habana': ['Plaza de la Revolución','Centro Habana','La Habana Vieja','Vedado','Miramar','Playa','Marianao','La Lisa','Diez de Octubre','Cerro','Boyeros','Arroyo Naranjo','San Miguel del Padrón','Cotorro','Guanabacoa','Regla','Habana del Este','Chavez','El Cerro'],
        'Mayabeque': ['Bejucal','Batabanó','Güines','Jaruco','Madruga','Melena del Sur','Nueva Paz','Quivicán','San José de las Lajas','San Nicolás de Bari','Santa Cruz del Norte'],
        'Matanzas': ['Calimete','Cárdenas','Ciénaga de Zapata','Colón','Jagüey Grande','Jovellanos','Limonar','Los Arabos','Martí','Matanzas','Pedro Betancourt','Perico','Unión de Reyes'],
        'Cienfuegos': ['Abreus','Aguada de Pasajeros','Cienfuegos','Cruces','Cumanayagua','Lajas','Palmira','Rodas'],
        'Villa Clara': ['Caibarién','Camajuaní','Cifuentes','Corralillo','Encrucijada','Manicaragua','Placetas','Quemado de Güines','Ranchuelo','Remedios','Sagua la Grande','Santa Clara','Santo Domingo'],
        'Sancti Spíritus': ['Cabaiguán','Fomento','Jatibonico','La Sierpe','Sancti Spíritus','Taguasco','Trinidad','Yaguajay'],
        'Ciego de Ávila': ['Baraguá','Bolivia','Chambas','Ciego de Ávila','Ciro Redondo','Florencia','Majagua','Morón','Primero de Enero','Venezuela'],
        'Camagüey': ['Camagüey','Carlos Manuel de Céspedes','Esmeralda','Florida','Guáimaro','Jimaguayú','Minas','Najasa','Nuevitas','Santa Cruz del Sur','Sibanicú','Sierra de Cubitas','Vertientes'],
        'Las Tunas': ['Amancio','Colombia','Jesús Menéndez','Jobabo','Las Tunas','Majibacoa','Manatí','Puerto Padre'],
        'Holguín': ['Antilla','Báguanos','Banes','Cacocum','Calixto García','Cueto','Frank País','Gibara','Holguín','Mayarí','Moa','Rafael Freyre','Sagua de Tánamo','Urbano Noris'],
        'Granma': ['Bartolomé Masó','Bayamo','Buey Arriba','Campechuela','Cauto Cristo','Guisa','Jiguaní','Manzanillo','Media Luna','Niquero','Pilón','Río Cauto','Yara'],
        'Santiago de Cuba': ['Contramaestre','Mella','Palma Soriano','San Luis','Santiago de Cuba','Segundo Frente','Songo-La Maya','Tercer Frente'],
        'Guantánamo': ['Baracoa','Caimanera','El Salvador','Guantánamo','Imías','Maisí','Manuel Tames','Niceto Pérez','San Antonio del Sur','Yateras'],
    };

    var el = {
        estado: document.getElementById('wpm-estado'),
        nombre: document.getElementById('wpm-nombre'),
        edad: document.getElementById('wpm-edad'),
        raza: document.getElementById('wpm-raza'),
        tamano: document.getElementById('wpm-tamano'),
        sexo: document.getElementById('wpm-sexo'),
        especie: document.getElementById('wpm-especie'),
        especieOtro: document.getElementById('wpm-especie-otro'),
        fieldEspecieOtro: document.getElementById('wpm-field-especie-otro'),
        razaOtro: document.getElementById('wpm-raza-otro'),
        fieldRazaOtro: document.getElementById('wpm-field-raza-otro'),
        san1: document.getElementById('wpm-san1'),
        san2: document.getElementById('wpm-san2'),
        san3: document.getElementById('wpm-san3'),
        san1Text: document.getElementById('wpm-san1-text'),
        san2Text: document.getElementById('wpm-san2-text'),
        san3Text: document.getElementById('wpm-san3-text'),
        labelSan1: document.getElementById('wpm-label-san1'),
        labelSan2: document.getElementById('wpm-label-san2'),
        labelSan3: document.getElementById('wpm-label-san3'),
        fieldSanitario: document.getElementById('wpm-field-sanitario'),
        senias: document.getElementById('wpm-senias'),
        ultimaVez: document.getElementById('wpm-ultima-vez'),
        fieldUltimaVez: document.getElementById('wpm-field-ultima-vez'),
        provincia: document.getElementById('wpm-provincia'),
        municipio: document.getElementById('wpm-municipio'),
        direccion: document.getElementById('wpm-direccion'),
        telefono: document.getElementById('wpm-telefono'),
        tutor: document.getElementById('wpm-tutor'),
        fotosInput: document.getElementById('wpm-fotos'),
        plantillaHeader: document.getElementById('wpm-plantilla-header'),
        plantillaIcono: document.getElementById('wpm-plantilla-icono'),
        plantillaTitulo: document.getElementById('wpm-plantilla-titulo'),
        plantillaFotos: document.getElementById('wpm-plantilla-fotos'),
        plantillaDatos: document.getElementById('wpm-plantilla-datos'),
        plantillaNombre: document.getElementById('wpm-plantilla-nombre'),
        datoEdad: document.getElementById('wpm-dato-edad'),
        datoTamano: document.getElementById('wpm-dato-tamano'),
        datoSexo: document.getElementById('wpm-dato-sexo'),
        datoZona: document.getElementById('wpm-dato-zona'),
        datoTel: document.getElementById('wpm-dato-tel'),
        datoSanitario: document.getElementById('wpm-dato-sanitario'),
        datoSanitarioWrapper: document.getElementById('wpm-dato-sanitario-wrapper'),
        datoFecha: document.getElementById('wpm-dato-fecha'),
        fechaInput: document.getElementById('wpm-fecha-reporte'),
        cartelFechaHeader: document.getElementById('wpm-plantilla-fecha-header'),
        textoGenerado: document.getElementById('wpm-texto-generado'),
        btnDescargar: document.getElementById('wpm-btn-descargar'),
        btnCompartir: document.getElementById('wpm-btn-compartir'),
        btnCopiarTexto: document.getElementById('wpm-btn-copiar-texto'),
        btnReportes: document.getElementById('wpm-btn-reportes'),
        reportesOverlay: document.getElementById('wpm-reportes-overlay'),
        reportesPanel: document.getElementById('wpm-reportes-panel'),
        reportesGrid: document.getElementById('wpm-reportes-grid'),
        reportesClose: document.getElementById('wpm-reportes-close'),
        detailOverlay: document.getElementById('wpm-reportes-detail-overlay'),
        detailPanel: document.getElementById('wpm-reportes-detail-panel'),
        detailTitle: document.getElementById('wpm-reportes-detail-title'),
        detailImg: document.getElementById('wpm-reportes-detail-img'),
        detailTexto: document.getElementById('wpm-reportes-detail-texto'),
        detailDescargar: document.getElementById('wpm-reportes-detail-descargar'),
        detailCompartir: document.getElementById('wpm-reportes-detail-compartir'),
        detailClose: document.getElementById('wpm-reportes-detail-close'),
        detailEliminar: document.getElementById('wpm-reportes-detail-eliminar'),
        btnCopiarDetailTexto: document.getElementById('wpm-btn-copiar-detail-texto'),
        cartel: document.getElementById('wpm-plantilla'),
        wrapper: document.querySelector('.wpm-generator-wrapper'),
        plantillaHeaderLeft: document.querySelector('.wpm-plantilla-header-left'),
        datosPlantilla: document.querySelectorAll('.wpm-dato'),
        cuadrosFoto: document.getElementById('wpm-cuadros-foto'),
    };

    function actualizarTodo() {
        actualizarSanitario();
        actualizarEstado();
        actualizarTelefono();
        actualizarDatos();
        actualizarFecha();
        posicionarPill();
        actualizarUltimaVezVisibility();
        actualizarTexto();
        actualizarFotosPrevisualizacion();
        actualizarEscala();
    }

    function updateRazaOtroVisibility() {
        if (el.raza.value === 'Otra') {
            el.fieldRazaOtro.style.display = 'block';
        } else {
            el.fieldRazaOtro.style.display = 'none';
            el.razaOtro.value = '';
        }
    }

    function lightenColor(hex, amount) {
        hex = hex.replace('#', '');
        var r = parseInt(hex.substring(0, 2), 16);
        var g = parseInt(hex.substring(2, 4), 16);
        var b = parseInt(hex.substring(4, 6), 16);
        r = Math.min(255, Math.round(r + (255 - r) * amount));
        g = Math.min(255, Math.round(g + (255 - g) * amount));
        b = Math.min(255, Math.round(b + (255 - b) * amount));
        return '#' + r.toString(16).padStart(2, '0') + g.toString(16).padStart(2, '0') + b.toString(16).padStart(2, '0');
    }

    function actualizarEstado() {
        el._iconosCache = null;
        var opt = el.estado.options[el.estado.selectedIndex];
        var color = opt.getAttribute('data-color');
        var textoColor = opt.getAttribute('data-texto');
        var icono = opt.getAttribute('data-icono');
        var header = opt.getAttribute('data-header');
        var estadoKey = el.estado.value;
        var nombre = el.nombre.value.trim();

        el.plantillaHeader.style.color = textoColor;
        el.plantillaIcono.className = 'fas ' + icono;

        if (nombre && headerNombreMap[estadoKey]) {
            el.plantillaTitulo.textContent = headerNombreMap[estadoKey] + nombre.toUpperCase() + '!';
        } else {
            el.plantillaTitulo.textContent = header;
        }

        if (el.plantillaDatos) {
            el.plantillaDatos.style.color = textoColor;
        }
        if (el.datoFecha) {
            el.datoFecha.style.background = color;
            el.datoFecha.style.color = textoColor;
        }

        if (el.cartel) {
            el.cartel.style.background = color;
        }

        if (el.wrapper) {
            el.wrapper.style.setProperty('--wpm-accent', color);
            el.wrapper.style.setProperty('--wpm-accent-light', lightenColor(color, 0.6));
        }
        if (el.detailOverlay) {
            el.detailOverlay.style.setProperty('--wpm-accent', color);
        }

        ajustarFontSizeTitulo();
        ajustarFontSizeDatos();
    }

    function ajustarFontSizeTitulo() {
        var elTitulo = el.plantillaTitulo;
        var padre = el.plantillaHeaderLeft;
        if (!elTitulo || !padre) return;
        var maxW = padre.offsetWidth - 10;
        var maxLines = 3;
        var low = 11, high = 18, best = 11;
        while (low <= high) {
            var mid = Math.floor((low + high) / 2);
            elTitulo.style.fontSize = mid + 'px';
            var h = elTitulo.offsetHeight;
            var lines = Math.round(h / (mid * 1.2));
            if (elTitulo.scrollWidth <= maxW && lines <= maxLines) {
                best = mid;
                low = mid + 1;
            } else {
                high = mid - 1;
            }
        }
        elTitulo.style.fontSize = best + 'px';
    }

    function ajustarFontSizeDatos() {
        var datos = el.datosPlantilla;
        for (var i = 0; i < datos.length; i++) {
            var d = datos[i];
            var span = d.querySelector('span');
            if (!span || !span.textContent.trim()) continue;
            var startFs = parseInt(window.getComputedStyle(span).fontSize) || 13;
            var low = 10, high = startFs, best = 10;
            while (low <= high) {
                var mid = Math.floor((low + high) / 2);
                span.style.fontSize = mid + 'px';
                if (span.scrollHeight <= d.clientHeight) {
                    best = mid;
                    low = mid + 1;
                } else {
                    high = mid - 1;
                }
            }
            span.style.fontSize = best + 'px';
        }
    }

    function actualizarEscala() {
        var wrapper = document.getElementById('wpm-plantilla-scale');
        var container = document.getElementById('wpm-plantilla-contenedor');
        if (!wrapper || !container) return;
        var maxWidth = container.clientWidth;
        var scale = Math.min(1, maxWidth / 600);
        wrapper.style.transform = 'scale(' + scale + ')';
        wrapper.style.height = (600 * scale) + 'px';
    }

    function actualizarSanitario() {
        var estadoKey = el.estado.value;
        var options = sanitarioMap[estadoKey];

        if (!options) {
            el.fieldSanitario.style.display = 'none';
            el.san1.checked = false;
            el.san2.checked = false;
            el.san3.checked = false;
            return;
        }

        el.fieldSanitario.style.display = 'block';
        var texts = [el.san1Text, el.san2Text, el.san3Text];
        var checks = [el.san1, el.san2, el.san3];
        var labels = [el.labelSan1, el.labelSan2, el.labelSan3];

        for (var i = 0; i < 3; i++) {
            if (i < options.length) {
                texts[i].textContent = options[i];
                checks[i].value = options[i];
                labels[i].style.display = '';
            } else {
                checks[i].checked = false;
                labels[i].style.display = 'none';
            }
        }
    }

    function actualizarTelefono() {
        var estadoKey = el.estado.value;
        var esFijo = estadosTelFijo.indexOf(estadoKey) !== -1;
        if (esFijo && !el.telefono.value) {
            el.telefono.value = telFijoBAC;
        }
        el.telefono.readOnly = false;
        el.telefono.style.background = '';
    }

    function actualizarUltimaVezVisibility() {
        if (el.estado.value === 'perdido') {
            el.fieldUltimaVez.style.display = 'block';
        } else {
            el.fieldUltimaVez.style.display = 'none';
            el.ultimaVez.value = '';
        }
    }

    function actualizarRazas() {
        var especieVal = el.especie.value;
        var select = el.raza;
        select.innerHTML = '<option value="">No especifica</option>';
        if (especieVal && razasPorEspecie[especieVal]) {
            var razas = razasPorEspecie[especieVal];
            for (var i = 0; i < razas.length; i++) {
                var opt = document.createElement('option');
                opt.value = razas[i];
                opt.textContent = razas[i];
                select.appendChild(opt);
            }
        }
        if (el.especie.value === 'otro') {
            el.fieldEspecieOtro.style.display = 'block';
        } else {
            el.fieldEspecieOtro.style.display = 'none';
            el.especieOtro.value = '';
        }
        // Reset raza-otro on species change
        el.fieldRazaOtro.style.display = 'none';
        el.razaOtro.value = '';
    }

    function actualizarProvincias() {
        var select = el.provincia;
        select.innerHTML = '<option value="">Selecciona provincia</option>';
        var provincias = Object.keys(provinciasMunicipios);
        for (var i = 0; i < provincias.length; i++) {
            var opt = document.createElement('option');
            opt.value = provincias[i];
            opt.textContent = provincias[i];
            select.appendChild(opt);
        }
    }

    function actualizarMunicipios() {
        var provinciaVal = el.provincia.value;
        var select = el.municipio;
        select.innerHTML = '<option value="">Selecciona municipio</option>';
        if (provinciaVal && provinciasMunicipios[provinciaVal]) {
            var municipios = provinciasMunicipios[provinciaVal];
            for (var i = 0; i < municipios.length; i++) {
                var opt = document.createElement('option');
                opt.value = municipios[i];
                opt.textContent = municipios[i];
                select.appendChild(opt);
            }
        }
    }

    function actualizarDatos() {
        el.plantillaNombre.textContent = '';
        el.datoEdad.textContent = el.edad.value || 'Edad';
        el.datoTamano.textContent = el.tamano.value || 'Tama\u00f1o';
        el.datoSexo.textContent = el.sexo.value || 'Sexo';
        var prov = el.provincia.value || '';
        var mun = el.municipio.value || '';
        var zonaText = prov && mun ? prov + ', ' + mun : prov || mun || 'Ubicaci\u00f3n';
        el.datoZona.textContent = zonaText;
        el.datoZona.style.fontSize = zonaText.length > 20 ? '11px' : '';

        var telVal = el.telefono.value;
        var tutorVal = el.tutor.value.trim();
        if (telVal) {
            var telTexto = telVal;
            if (tutorVal && telVal !== telFijoBAC) {
                telTexto += ' (' + tutorVal + ')';
            }
            el.datoTel.textContent = telTexto;
        } else {
            el.datoTel.textContent = 'Tel\u00e9fono';
        }

        var sanitarios = [];
        if (el.san1.checked) sanitarios.push(el.san1.value);
        if (el.san2.checked) sanitarios.push(el.san2.value);
        if (el.san3.checked) sanitarios.push(el.san3.value);

        if (sanitarios.length > 0) {
            el.datoSanitario.innerHTML = sanitarios.join(', ');
            el.datoSanitarioWrapper.style.display = '';
            el.datoSanitario.style.fontSize = sanitarios.length >= 3 ? '11px' : '';
        } else {
            el.datoSanitario.textContent = '';
            el.datoSanitarioWrapper.style.display = 'none';
        }

        // Show raza-otro if Otra selected
        if (el.raza.value === 'Otra') {
            el.fieldRazaOtro.style.display = 'block';
        } else {
            el.fieldRazaOtro.style.display = 'none';
            el.razaOtro.value = '';
        }
    }

    function actualizarFecha() {
        var val = el.fechaInput.value;
        var texto;
        if (val) {
            var partes = val.split('-');
            texto = partes[2] + '/' + partes[1] + '/' + partes[0];
        } else {
            var now = new Date();
            var dia = String(now.getDate()).padStart(2, '0');
            var mes = String(now.getMonth() + 1).padStart(2, '0');
            var anio = now.getFullYear();
            texto = dia + '/' + mes + '/' + anio;
        }
        el.datoFecha.textContent = texto;
    }

    function posicionarPill() {
        var pill = el.datoFecha;
        var datos = el.plantillaDatos;
        if (pill && datos) {
            pill.style.top = (datos.offsetTop - pill.offsetHeight / 2) + 'px';
        }
    }

    function actualizarFotosPrevisualizacion() {
        // Cleanup old document-level listeners
        if (el._cleanupFotos) {
            el._cleanupFotos.forEach(function(fn) { fn(); });
        }
        el._cleanupFotos = [];
        var cuadrosContainer = el.cuadrosFoto;
        if (!cuadrosContainer) return;
        var hiddenInput = el.fotosInput;

        // Save and detach hidden input before clearing
        if (hiddenInput.parentNode) {
            hiddenInput.parentNode.removeChild(hiddenInput);
        }

        cuadrosContainer.innerHTML = '';

        for (var ci = 0; ci < 3; ci++) {
            var cuadro;

            if (ci < fotos.length) {
                cuadro = document.createElement('div');
                cuadro.className = 'wpm-cuadro-foto';
                cuadro.setAttribute('data-idx', ci);
                cuadro.classList.add('has-foto');
                var bg = document.createElement('div');
                bg.className = 'wpm-cuadro-bg';
                bg.style.backgroundImage = 'url("' + fotos[ci].url + '")';
                cuadro.appendChild(bg);
                var del = document.createElement('button');
                del.className = 'wpm-cuadro-del';
                del.textContent = '\u00d7';
                del.onclick = (function(idx) {
                    return function(e) { e.stopPropagation(); eliminarFoto(idx); };
                })(ci);
                cuadro.appendChild(del);
            } else {
                cuadro = document.createElement('label');
                cuadro.className = 'wpm-cuadro-foto';
                cuadro.setAttribute('data-idx', ci);
                cuadro.setAttribute('for', 'wpm-fotos');
                cuadro.addEventListener('click', function() {
                    el.fotosInput.value = '';
                });
                var icon = document.createElement('i');
                icon.className = 'fas fa-plus';
                cuadro.appendChild(icon);
            }

            cuadrosContainer.appendChild(cuadro);
        }

        // Re-append the hidden input
        cuadrosContainer.appendChild(hiddenInput);
        hiddenInput.disabled = fotos.length >= 3;

        el.plantillaFotos.innerHTML = '';

        if (fotos.length === 0) {
            el.plantillaFotos.innerHTML = '<div class="wpm-fotos-placeholder"><i class="fas fa-camera"></i><span>Agrega 1-3 fotos</span></div>';
            return;
        }

        // Ensure flexWidth on each foto
        for (var fi = 0; fi < fotos.length; fi++) {
            if (!fotos[fi].flexWidth) fotos[fi].flexWidth = 1;
        }

        var grid = document.createElement('div');
        grid.style.cssText = 'display:grid;gap:0;width:100%;height:100%;';

        if (fotos.length === 1) {
            grid.style.gridTemplateColumns = '1fr';
            grid.style.gridTemplateRows = '1fr';
        } else {
            // All photos in one row, sized by flexWidth
            var totalFlex = 0;
            for (var k = 0; k < fotos.length; k++) totalFlex += fotos[k].flexWidth;
            var cols = [];
            for (var k = 0; k < fotos.length; k++) {
                cols.push((fotos[k].flexWidth / totalFlex * 100) + '%');
            }
            grid.style.gridTemplateColumns = cols.join(' ');
            grid.style.gridTemplateRows = '1fr';
        }

        for (var j = 0; j < fotos.length; j++) {
            var fotoData = fotos[j];
            var ctn = document.createElement('div');
            ctn.className = 'wpm-editor-foto';

            var bg = document.createElement('div');
            bg.className = 'wpm-foto-bg';
            bg.style.backgroundImage = 'url("' + fotoData.url + '")';
            bg.style.backgroundSize = (fotoData.scale * 100) + '%';
            bg.style.backgroundPosition = 'calc(50% + ' + fotoData.offsetX + 'px) calc(50% + ' + fotoData.offsetY + 'px)';

            var ctrls = document.createElement('div');
            ctrls.className = 'wpm-foto-controles';

            var zoomInBtn = document.createElement('button');
            zoomInBtn.innerHTML = '+';
            zoomInBtn.title = 'Acercar';
            zoomInBtn.onclick = function(fd, elBg) {
                return function() {
                    fd.scale = Math.min(3, fd.scale + 0.2);
                    elBg.style.backgroundSize = (fd.scale * 100) + '%';
                };
            }(fotoData, bg);

            var zoomOutBtn = document.createElement('button');
            zoomOutBtn.innerHTML = '\u2212';
            zoomOutBtn.title = 'Alejar';
            zoomOutBtn.onclick = function(fd, elBg) {
                return function() {
                    fd.scale = Math.max(0.5, fd.scale - 0.2);
                    elBg.style.backgroundSize = (fd.scale * 100) + '%';
                };
            }(fotoData, bg);

            var delBtn = document.createElement('button');
            delBtn.innerHTML = '\u2715';
            delBtn.className = 'wpm-btn-eliminar';
            delBtn.title = 'Eliminar';
            delBtn.onclick = function(idx) {
                return function() { eliminarFoto(idx); };
            }(j);

            ctrls.appendChild(zoomInBtn);
            ctrls.appendChild(zoomOutBtn);
            ctrls.appendChild(delBtn);

            ctn.appendChild(bg);
            ctn.appendChild(ctrls);

            // Drag to pan (mouse + touch)
            (function(fd, elBg, elCtn, cleanups) {
                var dragging = false;
                var startX, startY, startOffX, startOffY;
                function iniciarArrastre(ex, ey) {
                    dragging = true;
                    startX = ex;
                    startY = ey;
                    startOffX = fd.offsetX;
                    startOffY = fd.offsetY;
                }
                function moverArrastre(ex, ey) {
                    if (!dragging) return;
                    fd.offsetX = startOffX + (ex - startX);
                    fd.offsetY = startOffY + (ey - startY);
                    elBg.style.backgroundPosition = 'calc(50% + ' + fd.offsetX + 'px) calc(50% + ' + fd.offsetY + 'px)';
                }
                function terminarArrastre() { dragging = false; }
                function onMouseDown(e) {
                    if (e.target !== elCtn && e.target !== elBg) return;
                    if (e.target.closest('.wpm-foto-controles')) return;
                    if (e.target.closest('.wpm-resize-handle')) return;
                    e.preventDefault();
                    iniciarArrastre(e.clientX, e.clientY);
                }
                function onTouchStart(e) {
                    if (e.target.closest('.wpm-foto-controles')) return;
                    if (e.target.closest('.wpm-resize-handle')) return;
                    e.preventDefault();
                    var t = e.touches[0];
                    iniciarArrastre(t.clientX, t.clientY);
                }
                function onMouseMove(e) { moverArrastre(e.clientX, e.clientY); }
                function onTouchMove(e) {
                    if (!dragging) return;
                    var t = e.touches[0];
                    moverArrastre(t.clientX, t.clientY);
                }
                elCtn.addEventListener('mousedown', onMouseDown);
                elCtn.addEventListener('touchstart', onTouchStart, { passive: false });
                document.addEventListener('mousemove', onMouseMove);
                document.addEventListener('touchmove', onTouchMove, { passive: false });
                document.addEventListener('mouseup', terminarArrastre);
                document.addEventListener('touchend', terminarArrastre);
                cleanups.push(function() {
                    document.removeEventListener('mousemove', onMouseMove);
                    document.removeEventListener('touchmove', onTouchMove);
                    document.removeEventListener('mouseup', terminarArrastre);
                    document.removeEventListener('touchend', terminarArrastre);
                });
            })(fotoData, bg, ctn, el._cleanupFotos);

            // Resize handle (except last photo)
            if (fotos.length > 1 && j < fotos.length - 1) {
                var handle = document.createElement('button');
                handle.className = 'wpm-resize-handle';
                handle.title = 'Ajustar ancho de foto';
                handle.style.cssText = 'position:absolute;top:0;right:0;width:14px;height:100%;cursor:col-resize;z-index:10;border:none;background:rgba(255,255,255,0.7);display:flex;align-items:center;justify-content:center;font-size:12px;color:#666;';
                handle.textContent = '\u21F4';
                ctn.appendChild(handle);

                (function(fd, nextFd, hdl, gridEl, fotosArr, cleanups) {
                    var resizing = false;
                    var startX, startFlex1, startFlex2;
                    function iniciarRedimension(e) {
                        resizing = true;
                        var cx = e.touches ? e.touches[0].clientX : e.clientX;
                        startX = cx;
                        startFlex1 = fd.flexWidth;
                        startFlex2 = nextFd.flexWidth;
                        e.preventDefault();
                        e.stopPropagation();
                    }
                    function moverRedimension(e) {
                        if (!resizing) return;
                        var cx = e.touches ? e.touches[0].clientX : e.clientX;
                        var dx = (cx - startX) / gridEl.offsetWidth;
                        var minFlex = 0.3;
                        var total = startFlex1 + startFlex2;
                        var newFlex1 = Math.max(minFlex, Math.min(total - minFlex, startFlex1 + dx * total));
                        var newFlex2 = total - newFlex1;
                        fd.flexWidth = newFlex1;
                        nextFd.flexWidth = newFlex2;
                        var totalFlex = 0;
                        for (var n = 0; n < fotosArr.length; n++) totalFlex += fotosArr[n].flexWidth;
                        var cols = [];
                        for (var n = 0; n < fotosArr.length; n++) {
                            cols.push((fotosArr[n].flexWidth / totalFlex * 100) + '%');
                        }
                        gridEl.style.gridTemplateColumns = cols.join(' ');
                    }
                    function terminarRedimension() {
                        resizing = false;
                    }
                    hdl.addEventListener('mousedown', iniciarRedimension);
                    hdl.addEventListener('touchstart', iniciarRedimension, { passive: false });
                    document.addEventListener('mousemove', moverRedimension);
                    document.addEventListener('touchmove', moverRedimension, { passive: false });
                    document.addEventListener('mouseup', terminarRedimension);
                    document.addEventListener('touchend', terminarRedimension);
                    cleanups.push(function() {
                        document.removeEventListener('mousemove', moverRedimension);
                        document.removeEventListener('touchmove', moverRedimension);
                        document.removeEventListener('mouseup', terminarRedimension);
                        document.removeEventListener('touchend', terminarRedimension);
                    });
                })(fotoData, fotos[j + 1], handle, grid, fotos, el._cleanupFotos);
            }

            grid.appendChild(ctn);
        }

        el.plantillaFotos.appendChild(grid);
    }

    function eliminarFoto(idx) {
        if (fotos[idx] && fotos[idx].url) {
            URL.revokeObjectURL(fotos[idx].url);
        }
        fotos.splice(idx, 1);
        actualizarFotosPrevisualizacion();
        actualizarTexto();
    }

    function obtenerDatosForm() {
        var opt = el.estado.options[el.estado.selectedIndex];
        var sanitario = [];
        if (el.san1.checked) sanitario.push(el.san1.value);
        if (el.san2.checked) sanitario.push(el.san2.value);
        if (el.san3.checked) sanitario.push(el.san3.value);
        var especieVal = el.especie.value === 'otro' ? (el.especieOtro.value.trim() || 'otro') : el.especie.value;
        var razaVal = el.raza.value === 'Otra' ? (el.razaOtro.value.trim() || 'Otra') : el.raza.value;
        var prov = el.provincia.value;
        var mun = el.municipio.value;
        return {
            estadoKey: el.estado.value,
            estadoLabel: opt.textContent.trim().toLowerCase(),
            color: opt.getAttribute('data-color'),
            textoColor: opt.getAttribute('data-texto'),
            icono: opt.getAttribute('data-icono'),
            header: opt.getAttribute('data-header'),
            nombre: el.nombre.value.trim(),
            edad: el.edad.value.trim(),
            raza: razaVal,
            tamano: el.tamano.value,
            sexo: el.sexo.value,
            especie: especieVal,
            sanitario: sanitario,
            senias: el.senias.value.trim(),
            ultimaVez: el.ultimaVez.value.trim(),
            provincia: prov,
            municipio: mun,
            zona: prov && mun ? prov + ', ' + mun : prov || mun || '',
            direccion: el.direccion.value.trim(),
            telefono: el.telefono.value.trim(),
            tutor: el.tutor.value.trim(),
        };
    }

    function generarTexto() {
        var d = obtenerDatosForm();
        var t = '';
        var n = d.nombre || '[nombre]';
        var z = d.zona || '[zona]';
        var tel = d.telefono || '[tel\u00e9fono]';
        var tutor = d.tutor || '[persona de contacto]';
        var edad = d.edad;
        var raza = d.raza;
        var tamano = d.tamano;
        var senias = d.senias;
        var ultimaVez = d.ultimaVez;
        var descSexo = d.sexo ? d.sexo.toLowerCase() : '';
        var especie = d.especie;
        var dir = d.direccion;
        var tagName = n.replace(/[\s,]+/g, '');
        var tagZone = z ? z.replace(/[\s,]+/g, '') : '';

        var especieTexto = {
            perro: { m: 'perrito', f: 'perrita', n: 'perro' },
            gato: { m: 'gatico', f: 'gatica', n: 'gato' },
            ave: { m: 'ave', f: 'ave', n: 'ave' },
            reptil: { m: 'reptil', f: 'reptil', n: 'reptil' },
            pez: { m: 'pez', f: 'pez', n: 'pez' },
            conejo: { m: 'conejito', f: 'conejita', n: 'conejo' },
            hamster: { m: 'h\u00e1mster', f: 'h\u00e1mster', n: 'h\u00e1mster' },
            otro: { m: 'animal', f: 'animal', n: 'animal' },
        };
        var espData = especie && especieTexto[especie] ? especieTexto[especie] : null;

        function especieWord() {
            if (!espData) return '';
            if (descSexo === 'macho') return espData.m;
            if (descSexo === 'hembra') return espData.f;
            return espData.n;
        }

        function descBase() {
            var parts = [];
            var ew = especieWord();
            if (ew) parts.push('es ' + ew);
            if (edad) parts.push('tiene ' + edad);
            if (raza) parts.push('es ' + raza);
            if (tamano) parts.push('tama\u00f1o ' + tamano.toLowerCase());
            return parts.length ? ' (' + parts.join(', ') + ')' : '';
        }

        function tagFin(extra) {
            var tags = ['#BAC', extra];
            if (tagName && n !== '[nombre]') tags.push('#' + tagName);
            if (tagZone && z) tags.push('#' + tagZone);
            return tags.join(' ');
        }

        switch (d.estadoKey) {
            case 'perdido':
                t = '\ud83d\udd34 \u00a1AY\u00daDANOS A ENCONTRARLO! \ud83d\udd34\n\n';
                t += n + ' se encuentra perdido' + descBase() + ' y su familia est\u00e1 desesperada busc\u00e1ndolo. ' +
                    tutor + ' no para de recorrer la zona llam\u00e1ndolo, cada minuto sin noticias se hace eterno. Necesitamos de la solidaridad de todos para que ' + n + ' vuelva sano y salvo a casa.\n\n';
                if (senias) t += '\ud83d\udd0d Se\u00f1as particulares: ' + senias + '\n\n';
                t += '\ud83d\udccd Se vio por \u00faltima vez en ' + z;
                if (ultimaVez) t += ', aproximadamente ' + ultimaVez;
                t += '. Si lo ves, no lo corras ni lo asustes, av\u00edsame de inmediato.\n\n';
                t += '\ud83d\udcde Contacto: ' + tutor + ' al ' + tel + '. Cualquier informaci\u00f3n, por peque\u00f1a que sea, puede ser la clave para reencontrarnos.\n\n';
                t += 'Comparte este mensaje en tus redes y grupos. Entre m\u00e1s personas lo vean, m\u00e1s esperanza tenemos. \u00a1Gracias de coraz\u00f3n por tu ayuda! \ud83d\ude4f\n\n';
                t += tagFin('#MascotasPerdidas');
                break;

            case 'adoptame':
                t = '\ud83d\udc3e \u00a1ADOPCI\u00d3N RESPONSABLE! \ud83d\udc3e\n\n';
                t += n + ' busca un hogar lleno de amor y cuidados' + descBase() + '. Es un animalito noble, sociable y con mucho cari\u00f1o para dar. ' +
                    tutor + ' lo ha cuidado con dedicaci\u00f3n y quiere asegurarse de que encuentre la familia que merece. Se entrega con compromiso de seguimiento y todas las atenciones veterinarias.\n\n';
                if (d.sanitario && d.sanitario.length > 0) {
                    t += '\u2705 Estado sanitario: ' + d.sanitario.join(', ') + '\n\n';
                }
                t += '\ud83d\udccd Se encuentra en ' + z + ', al cuidado de ' + tutor + '. Si quieres darle una segunda oportunidad y convertirte en su familia para siempre, contacta con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Adoptar es salvar una vida, es abrir tu coraz\u00f3n y tu hogar a quien solo sabe dar amor incondicional. No compres, adopta. \u00a1Comparte para que encuentre su hogar definitivo! \ud83c\udfe1\ud83d\udc95\n\n';
                t += tagFin('#AdopcionResponsable');
                break;

            case 'adoptado':
                t = '\ud83d\udc96 \u00a1FELIZMENTE ADOPTADO! \ud83d\udc96\n\n';
                t += '\u00a1Buenas noticias! ' + n + descBase() + ' ya encontr\u00f3 una familia responsable que le brindar\u00e1 todo el amor y los cuidados que merece. ' + tutor + ' y todo el equipo estamos emocionados con este final feliz.\n\n';
                t += '\ud83c\udf89 Gracias inmensas a cada persona que comparti\u00f3 su publicaci\u00f3n, pregunt\u00f3 por \u00e9l y ayud\u00f3 a que este sue\u00f1o se hiciera realidad. Sin la solidaridad de esta comunidad nada de esto ser\u00eda posible.\n\n';
                t += 'Recuerda: adoptar es un acto de amor y compromiso para toda la vida. ' + n + ' comienza una nueva etapa llena de caricias y felicidad. \u00a1Seguimos trabajando para que m\u00e1s animales encuentren su hogar definitivo! \ud83d\udc95\n\n';
                t += tagFin('#FinalFeliz');
                break;

            case 'hogar_temporal':
                t = '\ud83c\udfe0 BUSCA HOGAR TEMPORAL \ud83c\udfe0\n\n';
                t += n + ' necesita un hogar temporal urgente' + descBase() + '. Es un animal tranquilo y agradecido que solo necesita un lugar transitorio donde quedarse mientras ' + tutor + ' le busca su familia definitiva. No pide mucho, solo cari\u00f1o y un espacio seguro.\n\n';
                t += '\ud83c\udfe1 \u00bfPuedes abrirle las puertas de tu hogar por unos d\u00edas o semanas? ' + tutor + ' se hace cargo de todos los gastos de alimentaci\u00f3n y veterinario. Solo necesitamos que le brindes amor, techo y compa\u00f1\u00eda.\n\n';
                t += '\ud83d\udccd Est\u00e1 en ' + z + ', al cuidado temporal de ' + tutor + '. Si puedes ayudar o conoces a alguien que pueda, contacta con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Prestar tu hogar temporalmente es salvar una vida. Mientras est\u00e1 contigo, le estamos buscando su familia para siempre. \u00a1Comparte por favor! \ud83d\ude4f\n\n';
                t += tagFin('#HogarTemporal');
                break;

            case 'rescatado':
                t = '\ud83e\udd1d \u00a1RESCATADO! \ud83e\udd1d\n\n';
                t += n + ' fue rescatado' + descBase() + ' cuando se encontraba en situaci\u00f3n de vulnerabilidad. Gracias a la intervenci\u00f3n r\u00e1pida de ' + tutor + ' y nuestros colaboradores, pudimos ponerlo a salvo y sacarlo del peligro.\n\n';
                t += '\ud83d\udccd Fue encontrado en ' + z + ' y actualmente recibe atenci\u00f3n veterinaria, alimentaci\u00f3n adecuada y mucho cari\u00f1o para recuperarse tanto f\u00edsica como emocionalmente.\n\n';
                if (senias) t += '\ud83d\udd0d ' + senias + '\n\n';
                t += '\ud83d\udcde ' + tutor + ' lo est\u00e1 cuidando temporalmente. Si quieres colaborar con su recuperaci\u00f3n o est\u00e1s interesado en darle un hogar definitivo, contacta con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Gracias a todos los que hacen posible estos rescates. Cada vida cuenta, cada gesto suma. \u00a1Comparte para que esta historia tenga un final feliz! \ud83d\udc95\n\n';
                t += tagFin('#Rescatado');
                break;

            case 'abandonado':
                t = '\ud83d\udce6 FUE ABANDONADO \ud83d\udce6\n\n';
                t += n + ' fue abandonado' + descBase() + '. Fue encontrado solo, sin identificaci\u00f3n, asustado y en total estado de indefensi\u00f3n. ' + tutor + ' lo recogi\u00f3 para darle una oportunidad, porque ning\u00fan animal merece ser abandonado a su suerte.\n\n';
                t += '\ud83d\udccd Fue hallado en ' + z + '. Ya est\u00e1 a resguardo gracias a ' + tutor + ', pero necesita una familia que le devuelva la confianza y le brinde la vida digna que merece.\n\n';
                t += '\u26a0\ufe0f Abandonar un animal es maltrato. Si no puedes cuidarlo, busca ayuda. Entre todos podemos construir una sociedad m\u00e1s justa y responsable con los animales.\n\n';
                t += '\ud83d\udcde Si quieres darle un hogar o colaborar, contacta con ' + tutor + ' al ' + tel + '. Comparte para que ' + n + ' encuentre pronto una familia llena de amor y respeto.\n\n';
                t += tagFin('#NoAlAbandono');
                break;

            case 'accidentado':
            case 'atropello':
            case 'herido':
            case 'mutilacion':
            case 'maltrato_animal':
            case 'nodriza':
            case 'rec_economica':
                t = '\ud83d\udea8 ' + d.header + ' \ud83d\udea8\n\n';
                var estadoText = d.header.replace(/[!]/g, '').trim().toLowerCase();
                t += n + descBase() + ' ' + (d.estadoKey === 'atropello' ? 'fue ' : 'est\u00e1 ') + estadoText + '. ' + tutor + ' est\u00e1 haciendo todo lo posible por atenderlo, pero la situaci\u00f3n es cr\u00edtica y cada minuto cuenta desesperadamente.\n\n';
                t += '\ud83d\udccd Se encuentra en ' + z + ', al cuidado de ' + tutor + '. Necesitamos ayuda urgente para cubrir gastos veterinarios y medicamentos. Si puedes colaborar, contacta YA con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Por favor, comparte este mensaje lo antes posible. Necesitamos llegar a cuantas m\u00e1s personas mejor para que ' + n + ' reciba la atenci\u00f3n que necesita para salvarse. \u00a1Gracias por tu solidaridad! \ud83d\ude4f\n\n';
                t += tagFin('#Urgente');
                break;




            case 'medicamento':
                t = '\ud83d\udc8a NECESITA MEDICAMENTO \ud83d\udc8a\n\n';
                t += n + descBase() + ' necesita medicaci\u00f3n urgente para continuar su tratamiento';
                if (senias) t += ': ' + senias;
                t += '. Sin este medicamento, su salud corre grave riesgo y ' + tutor + ' est\u00e1 angustiado porque los gastos superan lo que puede cubrir.\n\n';
                t += '\ud83d\udccd Se encuentra en ' + z + ', al cuidado de ' + tutor + '.\n';
                if (dir) t += '\ud83d\udce2 Direcci\u00f3n para donaciones o reparto: ' + dir + '\n';
                t += '\ud83d\udcde Si puedes donar el medicamento o colaborar econ\u00f3micamente para adquirirlo, contacta con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Tu ayuda puede marcar la diferencia entre la vida y la muerte. No dejes de compartir, quiz\u00e1s alguien cerca tiene lo que necesita. \u00a1Gracias de coraz\u00f3n! \ud83d\ude4f\n\n';
                t += tagFin('#AyudaMedicamento');
                break;

            case 'evolucion':
                t = '\ud83d\udcc8 EVOLUCI\u00d3N \ud83d\udcc8\n\n';
                t += '\u00a1Actualizaci\u00f3n sobre ' + n + '! ' + descBase();
                t += '\n\n';
                if (senias) t += senias + '\n\n';
                t += n + ' contin\u00faa evolucionando favorablemente gracias a la atenci\u00f3n veterinaria y al cari\u00f1o incansable de ' + tutor + '. Poco a poco va recuperando fuerzas y mostrando su verdadera personalidad, llena de dulzura y gratitud.\n\n';
                t += '\ud83d\udccd Permanece en ' + z + ', bajo el cuidado de ' + tutor + ' y supervisi\u00f3n profesional.\n\n';
                t += 'Agradecemos profundamente a cada persona que aport\u00f3 su granito de arena, ya sea compartiendo, donando o ayudando. Sin ustedes esta evoluci\u00f3n no habr\u00eda sido posible. \u00a1Gracias de coraz\u00f3n! \ud83d\udc95\n\n';
                t += tagFin('#Evolucion');
                break;

            case 'transporte':
                t = '\ud83d\ude9a BUSCA TRANSPORTE \ud83d\ude9a\n\n';
                t += n + descBase() + ' necesita traslado urgente';
                if (senias) t += '. ' + senias;
                t += '. ' + tutor + ' est\u00e1 buscando desesperadamente a alguien que pueda ayudarnos con el transporte para que ' + n + ' llegue a un lugar seguro donde recibir atenci\u00f3n.\n\n';
                t += '\ud83d\udccd Origen: ' + z + ', contacto: ' + tutor + '.\n';
                if (dir) t += '\ud83d\udce2 Direcci\u00f3n de recogida o entrega: ' + dir + '\n';
                t += '\ud83d\udcde Si puedes ayudar con el transporte o conoces a alguien que viaje en esa direcci\u00f3n, contacta con ' + tutor + ' al ' + tel + '\n\n';
                t += 'Un traslado puede salvarle la vida. Si viajas en esa ruta y puedes ayudar, tu apoyo ser\u00e1 invaluable para ' + n + '. \u00a1Comparte para encontrar a esa persona solidaria! \ud83d\ude4f\n\n';
                t += tagFin('#BuscaTransporte');
                break;

            case 'actualizacion':
                t = '\ud83d\udd04 ACTUALIZACI\u00d3N \ud83d\udd04\n\n';
                t += '\u00a1Actualizaci\u00f3n importante sobre ' + n + '! ' + descBase();
                t += '\n\n';
                if (senias) t += senias + '\n\n';
                t += 'Seguimos trabajando para brindarle la mejor atenci\u00f3n. ' + tutor + ' est\u00e1 al frente de sus cuidados, velando por su bienestar y recuperaci\u00f3n. Agradecemos a todos los que se solidarizaron e hicieron posible que hoy est\u00e9 mejor.\n\n';
                t += '\ud83d\udccd Ubicaci\u00f3n: ' + z + '. Contacto: ' + tutor + ' al ' + tel + '\n\n';
                t += 'Seguiremos informando sobre su evoluci\u00f3n. Gracias por formar parte de esta red de ayuda y amor animal. \u00a1Juntos somos imparables! \ud83d\ude4f\n\n';
                t += tagFin('#Actualizacion');
                break;

            case 'fallecido':
                t = '\ud83d\udd4a\ufe0f VOLASTE AL CIELO \ud83d\udd4a\ufe0f\n\n';
                t += 'Con profundo dolor despedimos a ' + n + descBase() + ', que parti\u00f3 f\u00edsicamente pero vivir\u00e1 por siempre en los corazones de ' + tutor + ' y todos los que tuvimos la suerte de conocerlo. Su partida deja un vac\u00edo inmenso.\n\n';
                if (senias) t += senias + '\n\n';
                t += '\ud83d\udccd ' + z + '. ' + tutor + ' agradece de coraz\u00f3n todas las muestras de cari\u00f1o y apoyo recibidas en este momento tan dif\u00edcil.\n\n';
                t += 'Acompa\u00f1amos a ' + tutor + ' en este duro adi\u00f3s. Que el arco\u00edris te reciba con la misma alegr\u00eda que nos regalaste en vida. Corre libre, amiguito, y gracias por tanto amor. \ud83c\udf08\n\n';
                t += tagFin('#VolasteAlCielo');
                break;

            default:
                t = d.header + '\n\n';
                t += n + ' - ' + z + ' - ' + tel + '\n\n#BAC';
        }

        return t;
    }

    function actualizarTexto() {
        el.textoGenerado.value = generarTexto();
    }

    function limpiarTodo() {
        el.estado.selectedIndex = 0;
        el.nombre.value = '';
        el.edad.value = '';
        el.raza.value = '';
        el.tamano.value = '';
        el.sexo.value = '';
        el.especie.value = '';
        el.especieOtro.value = '';
        el.fieldEspecieOtro.style.display = 'none';
        el.razaOtro.value = '';
        el.fieldRazaOtro.style.display = 'none';
        el.san1.checked = false;
        el.san2.checked = false;
        el.san3.checked = false;
        el.senias.value = '';
        el.ultimaVez.value = '';
        el.provincia.selectedIndex = 0;
        el.municipio.selectedIndex = 0;
        actualizarMunicipios();
        el.direccion.value = '';
        el.telefono.value = '';
        el.telefono.readOnly = false;
        el.telefono.style.background = '';
        el.tutor.value = '';
        el.fechaInput.value = '';
        el.fotosInput.value = '';
        fotos = [];
        actualizarRazas();
        actualizarTodo();
    }

    el.fotosInput.addEventListener('change', function() {
        var disponibles = 3 - fotos.length;
        if (disponibles <= 0) return;
        var files = Array.from(this.files).slice(0, disponibles);
        files.forEach(function(file) {
            if (!fotos.some(function(f) { return f.file.name === file.name && f.file.size === file.size; })) {
                fotos.push({ file: file, url: URL.createObjectURL(file), offsetX: 0, offsetY: 0, scale: 1 });
            }
        });
        this.value = '';
        actualizarFotosPrevisualizacion();
        actualizarTexto();
    });

    var inputsParaActualizar = [
        el.estado, el.nombre, el.fechaInput, el.edad, el.raza, el.tamano, el.sexo, el.especie,
        el.especieOtro, el.razaOtro,
        el.san1, el.san2, el.san3,
        el.senias, el.ultimaVez, el.provincia, el.municipio, el.direccion, el.telefono, el.tutor
    ];

    for (var i = 0; i < inputsParaActualizar.length; i++) {
        if (inputsParaActualizar[i]) {
            inputsParaActualizar[i].addEventListener('change', actualizarTodo);
            inputsParaActualizar[i].addEventListener('input', actualizarTodo);
        }
    }

    el.especie.addEventListener('change', function() {
        actualizarRazas();
        actualizarTodo();
    });

    el.raza.addEventListener('change', function() {
        updateRazaOtroVisibility();
        actualizarTodo();
    });

    el.provincia.addEventListener('change', function() {
        actualizarMunicipios();
        actualizarTodo();
    });

    function mostrarEnBoton(btn, mensaje, tipo, timems, cbRestaurar) {
        var icon = tipo === 'success' ? 'fa-check' : 'fa-exclamation-circle';
        btn.innerHTML = '<i class="fas ' + icon + '"></i> ' + mensaje;
        btn.disabled = true;
        clearTimeout(btn._msgTimeout);
        btn._msgTimeout = setTimeout(cbRestaurar || function() {
            btn.disabled = false;
        }, timems || 2000);
    }

    function obtenerIconosBlancosCss(ns) {
        if (el._iconosCache && el._iconosCache.ns === ns) {
            return el._iconosCache.css;
        }
        var css = '';
        var icons = el.cartel.querySelectorAll('.fas, .fab');
        var seen = {};
        for (var i = 0; i < icons.length; i++) {
            var icon = icons[i];
            var cls = '';
            for (var j = 0; j < icon.classList.length; j++) {
                var c = icon.classList[j];
                if (c === 'fas' || c === 'fab' || c === 'fa-spin' || c === 'fa-spin-fast' || seen[c]) continue;
                cls = c;
                seen[c] = true;
                break;
            }
            if (!cls) continue;
            var before = window.getComputedStyle(icon, '::before');
            var bg = before.getPropertyValue('background-image');
            if (!bg || bg === 'none') continue;
            var match = bg.match(/data:image\/svg\+xml,(.+?)(["'])?\)/);
            if (!match) continue;
            var svgEncoded = match[1];
            var svgDecoded;
            try { svgDecoded = decodeURIComponent(svgEncoded); } catch(e) { continue; }
            if (svgDecoded.indexOf('fill=') === -1) {
                svgDecoded = svgDecoded.replace('<svg ', '<svg fill="white" ');
            }
            var svgReEncoded;
            try { svgReEncoded = encodeURIComponent(svgDecoded); } catch(e) { continue; }
            css += '.' + ns + ' .' + cls + ':before{background-image:url("data:image/svg+xml,' + svgReEncoded + '")!important}';
        }
        el._iconosCache = { ns: ns, css: css };
        return css;
    }

    function ocultarControlesDescarga() {
        el.cartel.classList.add('wpm-capturando');
    }

    function restaurarControlesDescarga() {
        el.cartel.classList.remove('wpm-capturando');
    }

    function descargarComoCanvas() {
        return new Promise(function(resolve, reject) {
            try {
                var node = el.cartel;

                var ns = 'wpm-dl-' + Date.now();
                var iconWhiteCss = obtenerIconosBlancosCss(ns);
                var styleFix = document.createElement('style');
                styleFix.id = 'wpm-fix-descarga';
                styleFix.textContent =
                    '.' + ns + ' #wpm-plantilla-header{padding:14px 22px!important;min-height:60px!important}' +
                    '.' + ns + ' #wpm-plantilla-titulo,.' + ns + ' #wpm-plantilla-nombre{font-size:18px!important}' +
                    '.' + ns + ' .wpm-dato{font-size:14px!important;padding:8px 12px!important}' +
                    '.' + ns + ' .wpm-dato i{font-size:16px!important;width:20px!important}' +
                    '.' + ns + ' .wpm-plantilla-datos{padding:16px 16px 12px!important;font-size:13px!important}' +
                    '.' + ns + ' .wpm-plantilla-header-left i{font-size:30px!important}' +
                    '.' + ns + ' .wpm-datos-grid{gap:8px!important}' +
                    '.' + ns + ' .wpm-plantilla-datos-footer{font-size:12px!important;padding-top:8px!important}' +
                    '.' + ns + ' .wpm-dato-fecha{font-size:13px!important;height:28px!important;padding:0 20px!important}' +
                    '.' + ns + ' .wpm-dato-sanitario{font-size:13px!important;padding:8px 12px!important}' +
                    iconWhiteCss +
                    '.' + ns + ' .wpm-dato-sanitario{flex-wrap:nowrap!important}';
                document.body.appendChild(styleFix);
                
                var clone = node.cloneNode(true);
                clone.style.width = '600px';
                clone.style.height = '600px';
                clone.style.borderRadius = '0';
                clone.style.overflow = 'visible';
                var wrapper = document.createElement('div');
                wrapper.className = 'wpm-generator-wrapper ' + ns;
                wrapper.style.position = 'absolute';
                wrapper.style.left = '-9999px';
                wrapper.style.top = '0px';
                wrapper.style.width = '1200px';
                wrapper.style.overflow = 'visible';
                wrapper.appendChild(clone);
                document.body.appendChild(wrapper);

                setTimeout(function() {
                    var pillClone = clone.querySelector('#wpm-dato-fecha');
                    var datosClone = clone.querySelector('#wpm-plantilla-datos');
                    if (pillClone && datosClone) {
                        pillClone.style.top = (datosClone.offsetTop - pillClone.offsetHeight / 2) + 'px';
                    }
                    html2canvas(clone, {
                        width: 600,
                        height: 600,
                        scale: 2048 / 600,
                        useCORS: true,
                        allowTaint: true,
                        logging: false,
                        backgroundColor: null,
                    }).then(function(canvas) {
                        wrapper.remove();
                        styleFix.remove();
                        resolve(canvas.toDataURL('image/png'));
                    }).catch(function(err) {
                        wrapper.remove();
                        styleFix.remove();
                        reject(err);
                    });
                }, 100);
            } catch (e) {
                reject(e);
            }
        });
    }

    function limpiarErrores() {
        var fields = document.querySelectorAll('.wpm-field-error');
        for (var i = 0; i < fields.length; i++) {
            fields[i].classList.remove('wpm-field-error');
        }
    }

    function resaltarErrores() {
        limpiarErrores();
        var required = [
            { el: el.nombre, parent: el.nombre ? el.nombre.closest('.wpm-field') || el.nombre.parentElement : null },
            { el: el.edad, parent: el.edad ? el.edad.closest('.wpm-field') || el.edad.parentElement : null },
            { el: el.telefono, parent: el.telefono ? el.telefono.closest('.wpm-field') || el.telefono.parentElement : null },
            { el: el.tamano, parent: el.tamano ? el.tamano.closest('.wpm-field') || el.tamano.parentElement : null },
            { el: el.sexo, parent: el.sexo ? el.sexo.closest('.wpm-field') || el.sexo.parentElement : null },
            { el: el.provincia, parent: el.provincia ? el.provincia.closest('.wpm-field') || el.provincia.parentElement : null },
            { el: el.municipio, parent: el.municipio ? el.municipio.closest('.wpm-field') || el.municipio.parentElement : null },
        ];
        for (var i = 0; i < required.length; i++) {
            var r = required[i];
            var val = r.el ? (r.el.value || '').trim() : '';
            if (!val && r.parent) {
                r.parent.classList.add('wpm-field-error');
            }
        }
    }

    function procesarImagen(btn, opciones) {
        var origHtml = btn.innerHTML;

        limpiarErrores();

        if (fotos.length === 0) {
            mostrarEnBoton(btn, 'Agrega al menos 1 foto', 'error', 2500, function() {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            });
            return;
        }

        var camposFaltantes = [];
        if (!el.nombre.value.trim()) camposFaltantes.push('Nombre');
        if (!el.edad.value.trim()) camposFaltantes.push('Edad');
        if (!el.telefono.value.trim()) camposFaltantes.push('Tel\u00e9fono');
        if (!el.tamano.value) camposFaltantes.push('Tama\u00f1o');
        if (!el.sexo.value) camposFaltantes.push('Sexo');
        if (!el.provincia.value) camposFaltantes.push('Provincia');
        if (!el.municipio.value) camposFaltantes.push('Municipio');

        if (camposFaltantes.length > 0) {
            resaltarErrores();
            mostrarEnBoton(btn, 'Faltan campos obligatorios', 'error', 3000, function() {
                btn.innerHTML = origHtml;
                btn.disabled = false;
            });
            return;
        }

        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + opciones.loadingText;
        btn.disabled = true;

        var d = obtenerDatosForm();
        var nombreArchivo = d.nombre ? 'reporte-' + d.estadoKey + '-' + d.nombre.replace(/\s+/g, '_') + '.png' : 'reporte-' + d.estadoKey + '.png';

        var plantillaNode = el.cartel;

        function restaurarBtn() {
            btn.innerHTML = origHtml;
            btn.disabled = false;
        }

        function limpiarTodoDescarga() {
            restaurarControlesDescarga();
        }

        ocultarControlesDescarga();

        var imgs = plantillaNode.querySelectorAll('img');
        var pendientes = 0;
        for (var i = 0; i < imgs.length; i++) {
            if (!imgs[i].complete || imgs[i].naturalWidth === 0) {
                pendientes++;
                imgs[i].onload = function() { pendientes--; };
                imgs[i].onerror = function() { pendientes--; };
            }
        }

        var bgImgs = plantillaNode.querySelectorAll('.wpm-foto-bg');
        for (var i = 0; i < bgImgs.length; i++) {
            var bgUrl = window.getComputedStyle(bgImgs[i]).backgroundImage;
            var match = bgUrl.match(/url\(["']?([^"']+)["']?\)/);
            if (match) {
                pendientes++;
                var img = new Image();
                img.onload = function() { pendientes--; };
                img.onerror = function() { pendientes--; };
                img.src = match[1];
            }
        }

        function procederDescarga() {
            if (pendientes > 0) {
                setTimeout(procederDescarga, 100);
                return;
            }
            descargarComoCanvas()
                .then(function(dataUrl) {
                    opciones.callback(dataUrl, nombreArchivo, restaurarBtn);
                })
                .catch(function(err) {
                    console.error('Error:', err);
                    mostrarEnBoton(btn, '\u2717 Error al generar la imagen', 'error', 3000, restaurarBtn);
                })
                .finally(function() {
                    limpiarTodoDescarga();
                });
        }

        setTimeout(procederDescarga, 200);
    }

    el.btnDescargar.addEventListener('click', function() {
        procesarImagen(el.btnDescargar, {
            loadingText: 'Descargando...',
            callback: function(dataUrl, nombreArchivo, restaurarBtn) {
                var link = document.createElement('a');
                link.download = nombreArchivo;
                link.href = dataUrl;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                guardarReporte(dataUrl, nombreArchivo);
                limpiarTodo();
                mostrarEnBoton(el.btnDescargar, '\u2713 Descargado', 'success', 2500, restaurarBtn);
            }
        });
    });

    el.btnCompartir.addEventListener('click', function() {
        procesarImagen(el.btnCompartir, {
            loadingText: 'Compartiendo...',
            callback: function(dataUrl, nombreArchivo, restaurarBtn) {
                compartirOAbrir(dataUrl, nombreArchivo, function(exito) {
                    if (exito) {
                        guardarReporte(dataUrl, nombreArchivo);
                        limpiarTodo();
                        mostrarEnBoton(el.btnCompartir, '\u2713 Compartido', 'success', 2500, restaurarBtn);
                    } else {
                        restaurarBtn();
                    }
                });
            }
        });
    });

    function compartirOAbrir(dataUrl, nombreArchivo, cb) {
        fetch(dataUrl)
            .then(function(res) { return res.blob(); })
            .then(function(blob) {
                var file = new File([blob], nombreArchivo, { type: 'image/png' });
                if (navigator.share) {
                    navigator.share({
                        files: [file],
                        title: 'Reporte BAC',
                    }).then(function() { cb(true); })
                    .catch(function(err) {
                        if (err.name === 'AbortError') { cb(false); return; }
                        var link = document.createElement('a');
                        link.download = nombreArchivo;
                        link.href = dataUrl;
                        document.body.appendChild(link);
                        link.click();
                        document.body.removeChild(link);
                        cb(true);
                    });
                } else {
                    var link = document.createElement('a');
                    link.download = nombreArchivo;
                    link.href = dataUrl;
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    cb(true);
                }
            })
            .catch(function() { cb(false); });
    }

    el.btnCopiarTexto.addEventListener('click', function() {
        var texto = el.textoGenerado.value;
        if (!texto.trim()) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(texto).then(function() {
                var btn = el.btnCopiarTexto;
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copiado';
                btn.classList.add('wpm-btn-copy-success');
                setTimeout(function() {
                    btn.innerHTML = orig;
                    btn.classList.remove('wpm-btn-copy-success');
                }, 2000);
            }).catch(function() {});
        }
    });

    /* Mis Reportes */
    var REPORTES_KEY = 'wpm_reportes_bac';

    function obtenerReportes() {
        try {
            return JSON.parse(localStorage.getItem(REPORTES_KEY)) || [];
        } catch(e) { return []; }
    }

    function guardarReporte(dataUrl, nombreArchivo) {
        var d = obtenerDatosForm();
        var reportes = obtenerReportes();
        var reporte = {
            id: Date.now(),
            nombre: d.nombre || d.estadoLabel,
            estadoKey: d.estadoKey,
            estadoLabel: d.estadoLabel,
            dataUrl: dataUrl,
            texto: el.textoGenerado.value,
            fecha: new Date().toISOString(),
            nombreArchivo: nombreArchivo,
        };
        reportes.unshift(reporte);
        if (reportes.length > 50) reportes = reportes.slice(0, 50);
        try {
            localStorage.setItem(REPORTES_KEY, JSON.stringify(reportes));
        } catch(e) {
            while (reportes.length > 0) {
                reportes.pop();
                try {
                    localStorage.setItem(REPORTES_KEY, JSON.stringify(reportes));
                    break;
                } catch(e2) {}
            }
        }
    }

    function eliminarReporte(id) {
        var reportes = obtenerReportes();
        reportes = reportes.filter(function(r) { return r.id !== id; });
        localStorage.setItem(REPORTES_KEY, JSON.stringify(reportes));
        renderReportes();
    }

    function renderReportes() {
        var reportes = obtenerReportes();
        var grid = el.reportesGrid;
        if (reportes.length === 0) {
            grid.innerHTML =
                '<div class="wpm-reportes-empty">' +
                    '<i class="fas fa-inbox"></i>' +
                    '<p>A\u00fan no has creado ning\u00fan reporte.</p>' +
                    '<p class="wpm-reportes-empty-sub">Los reportes que descargues o compartas se guardar\u00e1n aqu\u00ed.</p>' +
                '</div>';
            return;
        }
        var html = '';
        for (var i = 0; i < reportes.length; i++) {
            var r = reportes[i];
            html +=
                '<div class="wpm-reporte-card" data-id="' + r.id + '">' +
                    '<img class="wpm-reporte-card-img" src="' + r.dataUrl + '" alt="' + r.nombre + '" loading="lazy">' +
                    '<div class="wpm-reporte-card-body">' +
                        '<div class="wpm-reporte-card-info">' +
                            '<div class="wpm-reporte-card-nombre">' + r.nombre + '</div>' +
                            '<div class="wpm-reporte-card-tipo">' + r.estadoLabel + ' \u2022 ' + new Date(r.fecha).toLocaleDateString() + '</div>' +
                        '</div>' +
                        '<button class="wpm-reporte-card-ver" data-id="' + r.id + '" title="Ver reporte"><i class="fas fa-eye"></i></button>' +
                    '</div>' +
                '</div>';
        }
        grid.innerHTML = html;

        var cards = grid.querySelectorAll('.wpm-reporte-card');
        for (var i = 0; i < cards.length; i++) {
            cards[i].addEventListener('click', function() {
                var id = parseInt(this.getAttribute('data-id'));
                verReporte(id);
            });
        }

        var verBtns = grid.querySelectorAll('.wpm-reporte-card-ver');
        for (var i = 0; i < verBtns.length; i++) {
            verBtns[i].addEventListener('click', function(e) {
                e.stopPropagation();
                var id = parseInt(this.getAttribute('data-id'));
                verReporte(id);
            });
        }
    }

    function trapearFocus(overlay) {
        return function(e) {
            if (e.key !== 'Tab') return;
            var focusable = overlay.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (!focusable.length) return;
            var first = focusable[0];
            var last = focusable[focusable.length - 1];
            if (e.shiftKey) {
                if (document.activeElement === first) {
                    e.preventDefault();
                    last.focus();
                }
            } else {
                if (document.activeElement === last) {
                    e.preventDefault();
                    first.focus();
                }
            }
        };
    }

    var reporteActual = null;

    function verReporte(id) {
        var reportes = obtenerReportes();
        var r = null;
        for (var i = 0; i < reportes.length; i++) {
            if (reportes[i].id === id) { r = reportes[i]; break; }
        }
        if (!r) return;
        reporteActual = r;
        el.detailTitle.textContent = r.nombre;
        el.detailImg.src = r.dataUrl;
        el.detailTexto.value = r.texto;
        el.detailOverlay.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        el._lastFocus = document.activeElement;
        setTimeout(function() { el.detailClose.focus(); }, 50);
    }

    el.detailDescargar.addEventListener('click', function() {
        if (!reporteActual) return;
        var link = document.createElement('a');
        link.download = reporteActual.nombreArchivo;
        link.href = reporteActual.dataUrl;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });

    el.detailCompartir.addEventListener('click', function() {
        if (!reporteActual) return;
        compartirOAbrir(reporteActual.dataUrl, reporteActual.nombreArchivo, function() {});
    });

    el.detailEliminar.addEventListener('click', function() {
        if (!reporteActual) return;
        if (!confirm('\u00bfEst\u00e1s seguro de eliminar este reporte?')) return;
        eliminarReporte(reporteActual.id);
        cerrarDetail();
    });

    el.btnCopiarDetailTexto.addEventListener('click', function() {
        var texto = el.detailTexto.value;
        if (!texto.trim()) return;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(texto).then(function() {
                var btn = el.btnCopiarDetailTexto;
                var orig = btn.innerHTML;
                btn.innerHTML = '<i class="fas fa-check"></i> Copiado';
                btn.classList.add('wpm-btn-copy-success');
                setTimeout(function() {
                    btn.innerHTML = orig;
                    btn.classList.remove('wpm-btn-copy-success');
                }, 2000);
            }).catch(function() {});
        }
    });

    el.btnReportes.addEventListener('click', function() {
        renderReportes();
        el.reportesOverlay.style.display = 'flex';
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
        el._lastFocus = document.activeElement;
        setTimeout(function() { el.reportesClose.focus(); }, 50);
    });

    function cerrarReportes() {
        el.reportesOverlay.style.display = 'none';
        document.documentElement.style.overflow = '';
        document.body.style.overflow = '';
        if (el._lastFocus) el._lastFocus.focus();
    }

    el.reportesClose.addEventListener('click', cerrarReportes);
    el.reportesOverlay.addEventListener('click', function(e) {
        if (e.target === el.reportesOverlay) cerrarReportes();
    });
    el.reportesOverlay.addEventListener('keydown', trapearFocus(el.reportesOverlay));

    function cerrarDetail() {
        el.detailOverlay.style.display = 'none';
        if (el.reportesOverlay.style.display === 'none' || el.reportesOverlay.style.display === '') {
            document.documentElement.style.overflow = '';
            document.body.style.overflow = '';
        }
        if (el._lastFocus) el._lastFocus.focus();
    }

    el.detailClose.addEventListener('click', cerrarDetail);
    el.detailOverlay.addEventListener('click', function(e) {
        if (e.target === el.detailOverlay) cerrarDetail();
    });
    el.detailOverlay.addEventListener('keydown', trapearFocus(el.detailOverlay));

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (el.detailOverlay.style.display !== 'none' && el.detailOverlay.style.display !== '') cerrarDetail();
            else if (el.reportesOverlay.style.display !== 'none' && el.reportesOverlay.style.display !== '') cerrarReportes();
        }
    });

    document.addEventListener('input', function(e) {
        var field = e.target.closest('.wpm-field-error');
        if (field) field.classList.remove('wpm-field-error');
    });

    actualizarProvincias();
    actualizarRazas();
    actualizarMunicipios();

    actualizarTodo();

    if (el.estado.value === 'perdido') {
        el.fieldUltimaVez.style.display = 'block';
    } else {
        el.fieldUltimaVez.style.display = 'none';
    }

    var resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            posicionarPill();
            ajustarFontSizeTitulo();
            ajustarFontSizeDatos();
            actualizarEscala();
        }, 150);
    });
})();

window.addEventListener('load', function () {
    var btnReportes = document.getElementById('wpm-btn-reportes');
    if (btnReportes) {
        var inicialActiva = true;
        setTimeout(function () {
            btnReportes.classList.add('wpm-btn-camara-visible', 'wpm-btn-camara-float-anim', 'wpm-btn-camara-expandido');
        }, 1100);
        setTimeout(function () {
            btnReportes.classList.remove('wpm-btn-camara-expandido');
            inicialActiva = false;
        }, 5000);
        btnReportes.addEventListener('mouseenter', function () {
            if (!inicialActiva) btnReportes.classList.add('wpm-btn-camara-expandido');
        });
        btnReportes.addEventListener('mouseleave', function () {
            if (!inicialActiva) btnReportes.classList.remove('wpm-btn-camara-expandido');
        });
    }
});
</script>

    <?php
    return ob_get_clean();
}
