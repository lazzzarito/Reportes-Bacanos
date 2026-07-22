(function() {
    'use strict';
    var estadosTelFijo = ESTADOS_CON_TEL_FIJO;
    var telFijoBAC = TEL_FIJO_BAC;
    var fotos = [];

    var sanitarioMap = ESTADOS_SANITARIOS;
    var estadosConFecha = ESTADOS_CON_FECHA;
    var headerNombreMap = HEADER_NOMBRE_MAP;
    var razasPorEspecie = RAZAS_POR_ESPECIE;
    var provinciasMunicipios = PROVINCIAS_MUNICIPIOS;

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
        fotosCamara: document.getElementById('wpm-fotos-camara'),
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
        var camaraInput = el.fotosCamara;

        // Save and detach hidden inputs before clearing
        if (hiddenInput.parentNode) {
            hiddenInput.parentNode.removeChild(hiddenInput);
        }
        if (camaraInput.parentNode) {
            camaraInput.parentNode.removeChild(camaraInput);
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

        // Re-append the hidden inputs
        cuadrosContainer.appendChild(hiddenInput);
        cuadrosContainer.appendChild(camaraInput);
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

        var especieTexto = ESPECIE_TEXTO;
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
        el.fotosCamara.value = '';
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

    el.fotosCamara.addEventListener('change', function() {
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

    function limpiarCamposRequeridos() {
        var checks = [
            el.nombre, el.edad, el.telefono, el.tamano, el.sexo, el.provincia, el.municipio
        ];
        for (var i = 0; i < checks.length; i++) {
            if (checks[i] && !(checks[i].value || '').trim()) {
                return false;
            }
        }
        if (fotos.length === 0) return false;
        return true;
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

        var pendientes = 0;

        function contarPendiente() { pendientes++; }
        function restarPendiente() { pendientes--; }

        var imgs = plantillaNode.querySelectorAll('img');
        for (var i = 0; i < imgs.length; i++) {
            if (!imgs[i].complete || imgs[i].naturalWidth === 0) {
                contarPendiente();
                imgs[i].onload = restarPendiente;
                imgs[i].onerror = restarPendiente;
            }
        }

        var bgImgs = plantillaNode.querySelectorAll('.wpm-foto-bg');
        for (var i = 0; i < bgImgs.length; i++) {
            var bgUrl = window.getComputedStyle(bgImgs[i]).backgroundImage;
            var match = bgUrl.match(/url\(["']?([^"']+)["']?\)/);
            if (match) {
                contarPendiente();
                var img = new Image();
                img.onload = restarPendiente;
                img.onerror = restarPendiente;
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
                        // fallback to download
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
                if (window.cuelumePlay) window.cuelumePlay('success');
                setTimeout(function() {
                    btn.innerHTML = orig;
                    btn.classList.remove('wpm-btn-copy-success');
                }, 2000);
            }).catch(function() {});
        }
    });

    /* ============================================
       Mis Reportes (localStorage)
       ============================================ */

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
            // Storage full - remove oldest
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
                if (window.cuelumePlay) window.cuelumePlay('success');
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

    // Limpiar errores al empezar a escribir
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