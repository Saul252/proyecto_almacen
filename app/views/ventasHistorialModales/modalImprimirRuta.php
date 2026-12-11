<style>
    #modalImprimirRuta {
        z-index: 10110 !important;
    }

    /* SweetAlert2 siempre por encima del modal */
    .swal2-container {
        z-index: 10120 !important;
    }
</style>

<div class="modal fade" id="modalImprimirRuta" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">

            <div class="modal-header bg-body-tertiary align-items-center py-3">
                <h6 class="modal-title fw-bold">
                    <i class="bi bi-receipt text-primary"></i>
                    Ruta de Reparto: <span id="folioRutaPrint" class="text-primary"></span>
                </h6>

                <div class="d-flex gap-2 ms-auto me-2">
                    <button class="btn btn-primary btn-sm px-3 d-flex align-items-center gap-1"
                        onclick="imprimirModalRuta()">
                        <span>🖨</span> Imprimir
                    </button>
                    <div id="contenedorBotonCancelar"></div>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>

            <div class="modal-body p-0" id="contenidoRutaPrint">
                <!-- AQUÍ SE RENDERIZA TODO EL CONTENIDO DINÁMICO -->
            </div>

        </div>
    </div>
</div>

<!-- Para descargar PDF en móvil -->
<script src="https://cdn.jsdelivr.net/npm/html2pdf.js@0.10.1/dist/html2pdf.bundle.min.js"></script>
<script>
    // ═══════════════════════════════════════════════════════════════
    // CONFIGURACIÓN DE LA EMPRESA (edita estos datos)
    // ═══════════════════════════════════════════════════════════════
    const EMPRESA_RUTA = {
        nombre: 'MYVET',
        sucursal: 'SUCURSAL CENTRO',
        direccion1: 'CALLE Y NÚMERO',
        direccion2: 'COLONIA, C.P., CIUDAD, ESTADO',
        logo: '/myvet/public/assets/logo.ico'
    };

    // ═══════════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════════

    // Misma lógica de conversión que tenías (factor / equivalencia)
    function formatearCantidadRuta(prod) {
        const totalCantidad = parseFloat(prod.totalCantidad) || 0;
        const factor = parseFloat(prod.factor) || 1;
        const equi = parseFloat(prod.equi) || 1;

        const total = totalCantidad / factor;
        const cantidad = totalCantidad / (1 / equi);
        const unidad = total >= 1
            ? prod.unidadReporte
            : (cantidad >= 1 ? prod.nombreEqui : prod.unidadMedida);

        return { cantidad, unidad: unidad || '' };
    }

    function fmtNumRuta(n) {
        const v = parseFloat(n) || 0;
        return Number.isInteger(v) ? v.toString() : v.toFixed(2).replace(/\.?0+$/, '');
    }

    function limpiarDireccion(dir) {
        if (!dir) return '-';
        const prefijos = /^(calle|col\.?|colonia|pueblo|ciudad|cp|c\.p\.|estado|municipio|delegaci[oó]n|entre calles?)\b/i;

        return String(dir)
            .split(',')
            .map(seg => seg.trim()
                .replace(prefijos, '').trim()
                .replace(/^[:;.,\s]+|[:;.,\s]+$/g, ''))
            .filter(seg => seg.length > 0 && !/^(pueblo|colonia|calle|cp)$/i.test(seg))
            .join(', ') || '-';
    }

    // ═══════════════════════════════════════════════════════════════
    // CANCELAR ENTREGA
    // ═══════════════════════════════════════════════════════════════
    function cancelarEntrega(idEntrega) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡Se cancelará la entrega y se devolverá el stock al inventario y lotes!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, cancelar entrega',
            cancelButtonText: 'No'
        }).then((result) => {
            if (!result.isConfirmed) return;

            $.ajax({
                url: '/myvet/app/controllers/repartosController.php',
                type: 'GET',
                dataType: 'json',
                data: { action: 'cancelar_entrega', id: idEntrega },
                success: function (response) {
                    if (response.success) {
                        Swal.fire('¡Cancelado!', response.message, 'success').then(() => {
                            const modalElement = document.getElementById('modalImprimirRuta');
                            const modalInstance = bootstrap.Modal.getInstance(modalElement);
                            if (modalInstance) modalInstance.hide();
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', response.message || 'No se pudo procesar la solicitud.', 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error de red', 'Ocurrió un error al comunicarse con el servidor.', 'error');
                }
            });
        });
    }

    // ═══════════════════════════════════════════════════════════════
    // RENDER DE RUTA DE REPARTO
    // ═══════════════════════════════════════════════════════════════
    async function imprimirRuta(entrega_ida, folioViaje) {
        document.getElementById('folioRutaPrint').textContent = entrega_ida;
        document.getElementById('contenedorBotonCancelar').innerHTML = `
        <button type="button" class="btn btn-outline-danger btn-sm px-2 d-flex align-items-center gap-1" onclick="cancelarEntrega('${entrega_ida}')">
            <i class="bi bi-x-circle"></i> Cancelar Entrega
        </button>
    `;

        const respuesta = await fetch(
            `/myvet/app/controllers/repartosController.php?action=get_ruta_entrega_por_despacho&entrega_id=${entrega_ida}&id=${encodeURIComponent(folioViaje)}`
        );

        const data = await respuesta.json();
        if (!data.success) return;

        const cont = document.getElementById('contenidoRutaPrint');
        const datos = data.data;
        const info = datos[0] || {};

        // Detectar entrega en patio (prefijo EN_PAT)
        const stringEntrega = String(entrega_ida || '').toUpperCase();
        const stringFolio = String(info.folio_viaje || '').toUpperCase();
        const esEntregaPatio = stringEntrega.includes('EN_PAT') || stringFolio.includes('EN_PAT');

        // ── Filas de productos ──
        let filas = '';
        datos.forEach((prod, i) => {
            const fmt = formatearCantidadRuta(prod);
            const codigoProd = prod.codigo || prod.sku || (i + 1);

            filas += `
            <tr>
                <td class="info-value font-monospace fw-semibold text-body">${codigoProd}</td>
                <td class="info-value text-body">${prod.nombreProducto}</td>
                <td class="info-value text-end">${fmtNumRuta(fmt.cantidad)}</td>
                <td class="info-value text-center">${fmt.unidad}</td>
                <td class="info-value text-center no-print-lote">${prod.codigo_lote ?? '-'}</td>
            </tr>
        `;
        });

        const direccionLimpia = limpiarDireccion(info.direccion_entrega);

        // ── Bloque operador / patio ──
        const bloqueOperador = esEntregaPatio ? `
        <div class="info-card h-100">
            <span class="info-value text-body">Punto de Entrega</span>
            <div class="info-value text-body mb-1">ENTREGA EN PATIO / MOSTRADOR</div>
            <div class="info-meta">
                <span class="meta-title text-body">Entregó:</span>
                <span class="meta-value text-body">${info.nombre_chofer ?? '-'}</span>
            </div>
        </div>
    ` : `
        <div class="info-card h-100">
            <div class="info-split d-flex align-items-center justify-content-between">
                <div class="info-col text-center" style="flex:1;">
                    <span class="info-value text-body">Operador / Chofer</span>
                    <div class="info-value text-body">${info.nombre_chofer ?? '-'}</div>
                </div>
                <div class="info-divider-v mx-2"></div>
                <div class="info-col text-center" style="flex:1;">
                    <span class="info-value text-body">Unidad de Transporte</span>
                    <div class="info-value text-body">${info.unidad_nombre ?? '-'}</div>
                    <div class="info-meta justify-content-center gap-1">
                        <span class="meta-title text-body">Placas:</span>
                        <span class="meta-value text-body">${info.unidad_placas ?? '-'}</span>
                    </div>
                </div>
            </div>
        </div>
    `;

        // ── Fechas ──
        const fechasHeader = esEntregaPatio ? `
        <div class="info-value mb-1">Fecha Despacho:____________________</div>
        <div class="info-value mb-1">Hora Entrega:____________________</div>
    ` : `
        <div class="info-value mb-1">Fecha de Salida:____________________</div>
        <div class="info-value mb-1">Fecha de llegada:____________________</div>
    `;

        // ── Firmas ──
        const firmasSeccion = esEntregaPatio ? `
        <div class="row g-4">
            <div class="col-4">
                <div class="firma-box text-center">
                    <div class="firma-linea"></div>
                    <div class="info-value text-body">Firma Despachador / Patio</div>
                    <div class="text-body info-value">Entrega Material</div>
                </div>
            </div>
            <div class="col-4">
                <div class="firma-box text-center">
                    <div class="firma-linea"></div>
                    <div class="info-value text-body">Firma Cliente / Recibe</div>
                    <div class="text-body info-value">Sello y Firma de conformidad</div>
                </div>
            </div>
            <div class="col-4">
                <div class="info-box p-2 border rounded bg-body-tertiary" style="min-height: 80px;">
                    <div class="info-value">Observaciones / Check Patio:</div>
                </div>
            </div>
        </div>
    ` : `
        <div class="row g-4">
            <div class="col-4">
                <div class="firma-box text-center">
                    <div class="firma-linea"></div>
                    <div class="firma-nombre text-body">Firma Chofer / Transportista</div>
                    <div class="text-body small">Nombre y Fecha</div>
                </div>
            </div>
            <div class="col-4">
                <div class="firma-box text-center">
                    <div class="firma-linea"></div>
                    <div class="firma-nombre text-body">Firma Cliente / Recibe</div>
                    <div class="text-body small">Sello y Firma de conformidad</div>
                </div>
            </div>
            <div class="col-4">
                <div class="info-box p-2 border rounded bg-body-tertiary" style="min-height: 80px;">
                    <div class="info-sub small text-body">Observaciones y Comentarios:</div>
                </div>
            </div>
        </div>
    `;

        // ── HTML final ──
        const html = `
    <div class="hoja-ruta-container p-2">
        <style>
            .hoja-ruta-container * {
                text-transform: uppercase !important;
                font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            }
            .font-monospace {
                font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace !important;
            }
            .header-orden {
                display: grid;
                grid-template-columns: 1fr 1.2fr 1.1fr;
                gap: 10px;
                align-items: center;
                padding-bottom: 8px;
                border-bottom: 2px solid var(--bs-border-color);
                margin-bottom: 8px;
            }
            .sucursal-info {
                text-align: center;
                font-size: 9px;
                line-height: 1.25;
                color: var(--bs-body-color);
                font-weight: 500;
            }
            .folios-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 4px;
            }
            .folio-box {
                border: 1px solid var(--bs-border-color);
                border-radius: 6px;
                overflow: hidden;
                text-align: center;
                background: var(--bs-body-bg);
            }
            .folio-box.full-span {
                grid-column: span 2;
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 3px 8px;
            }
            .folio-box-header {
                background: var(--bs-tertiary-bg);
                font-size: 8.5px;
                font-weight: 700;
                letter-spacing: 0.05em;
                padding: 2px 4px;
                border-bottom: 1px solid var(--bs-border-color);
                color: var(--bs-body-color);
            }
            .folio-box-val {
                padding: 3px 6px;
                font-size: 11.5px;
                font-weight: 700;
                color: var(--bs-body-color);
            }
            .info-card {
                background: var(--bs-tertiary-bg);
                border-radius: 10px;
                border: 1px solid var(--bs-border-color);
                padding: 8px 12px;
            }
            .info-value {
                font-size: 11.5px;
                font-weight: 600;
                line-height: 1.25;
                color: var(--bs-body-color);
            }
            .info-divider-v {
                width: 1px;
                height: 44px;
                background: var(--bs-border-color);
            }
            .info-meta {
                margin-top: 2px;
                font-size: 10px;
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                align-items: center;
            }
            .meta-title { color: var(--bs-body-color); font-weight: 500; }
            .meta-value { color: var(--bs-body-color); font-weight: 600; }
            .tabla-orden th {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 0.05em;
                color: var(--bs-body-color);
                border-bottom: 2px solid var(--bs-border-color) !important;
                padding: 6px 6px;
            }
            .tabla-orden td {
                font-size: 11px;
                padding: 6px 6px;
                border-bottom: 1px solid var(--bs-border-color);
                color: var(--bs-body-color);
            }
            .firma-linea {
                width: 85%;
                margin: 25px auto 4px auto;
                border-top: 1px solid var(--bs-body-color);
            }
            .firma-nombre {
                font-size: 10px;
                font-weight: 700;
                color: var(--bs-body-color);
            }
            @media print {
                .no-print-lote { display: none !important; }
            }
        </style>

        <!-- ENCABEZADO -->
        <div class="header-orden">
            <div class="d-flex align-items-center gap-2">
                <img src="${EMPRESA_RUTA.logo}" alt="Logo" style="width:30px; height:30px; object-fit:contain;">
                <div>
                    <div class="fw-bold text-body lh-1" style="font-size: 14.5px; letter-spacing: -0.01em;">${EMPRESA_RUTA.nombre}</div>
                    <div class="fw-bold text-body lh-1 mt-1" style="font-size: 12px; letter-spacing: 0.04em;">${EMPRESA_RUTA.sucursal}</div>
                </div>
            </div>

            <div class="sucursal-info">
                <div class="info-value fw-bold text-body">${EMPRESA_RUTA.nombre} ${EMPRESA_RUTA.sucursal}</div>
                <div class="info-value text-body">${EMPRESA_RUTA.direccion1}</div>
                <div class="info-value text-body">${EMPRESA_RUTA.direccion2}</div>
            </div>

            <div class="folios-grid">
                <div class="folio-box">
                    <div class="info-value folio-box-header"># ENTREGA</div>
                    <div class="info-value folio-box-val font-monospace">${info.folio_viaje ?? entrega_ida}</div>
                </div>
                <div class="folio-box">
                    <div class="info-value folio-box-header"># VENTA</div>
                    <div class="info-value folio-box-val font-monospace">${info.folio_venta ?? '-'}</div>
                </div>
                <div class="folio-box full-span">
                    <span class="info-value p-0">FECHA</span>
                    <span class="info-value">${info.fecha_viaje ?? '-'}</span>
                </div>
            </div>
        </div>

        <!-- CLIENTE + OPERADOR -->
        <div class="row g-2 mb-2">
            <div class="col-6">
                <div class="info-card h-100">
                    <span class="info-value text-body">Vendido a</span>
                    <div class="info-value text-body mb-1">${info.cliente ?? '-'}</div>
                    <div class="info-meta">
                        <span class="meta-title text-body">Teléfono:</span>
                        <span class="meta-value text-body font-monospace">${info.tel_cliente ?? 'SIN TELÉFONO'}</span>
                    </div>
                    <div class="info-meta">
                        <span class="meta-title text-body">Dirección:</span>
                        <span class="meta-value text-body">${direccionLimpia}</span>
                    </div>
                </div>
            </div>

            <div class="col-6">
                ${bloqueOperador}
            </div>
        </div>

        <!-- TABLA -->
        <div class="table-responsive mb-1">
            <table class="table tabla-orden align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 10%">NÚMERO</th>
                        <th style="width: 44%">PRODUCTO</th>
                        <th style="width: 16%" class="text-end">CANTIDAD</th>
                        <th style="width: 10%" class="text-center">UNIDAD</th>
                        <th style="width: 20%" class="text-center no-print-lote">LOTE</th>
                    </tr>
                </thead>
                <tbody>
                    ${filas}
                </tbody>
            </table>
        </div>

        <div class="text-end my-2">
            ${fechasHeader}
        </div>

        <div class="mt-2 pt-1">
            ${firmasSeccion}
        </div>
    </div>
    `;

        cont.innerHTML = html;

        const modal = new bootstrap.Modal(document.getElementById('modalImprimirRuta'));
        modal.show();
    }

    // ═══════════════════════════════════════════════════════════════
    // IMPRESIÓN: escritorio -> iframe / móvil -> PDF
    // ═══════════════════════════════════════════════════════════════
    function imprimirModalRuta() {
        const esMovil = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) || window.innerWidth < 768;

        if (esMovil) {
            descargarPDFModalRuta();
        } else {
            imprimirConIframeEscritorio();
        }
    }

    function descargarPDFModalRuta() {
        const elementoOriginal = document.getElementById('contenidoRutaPrint');
        const folio = document.getElementById('folioRutaPrint')?.textContent?.trim() || 'RUTA';

        if (!elementoOriginal) {
            Swal.fire('Error', 'No se encontró el contenido para generar el PDF.', 'error');
            return;
        }

        // Clon sin la columna LOTE para no alterar el modal visible
        const clon = elementoOriginal.cloneNode(true);
        clon.querySelectorAll('.no-print-lote').forEach(el => el.remove());

        const wrapper = document.createElement('div');
        wrapper.style.cssText = 'position:fixed;left:-9999px;top:0;width:820px;background:#ffffff;color:#000000;';
        wrapper.appendChild(clon);
        document.body.appendChild(wrapper);

        const opt = {
            margin: [5, 5, 5, 5],
            filename: `Orden_Entrega_${folio}.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2, useCORS: true, letterRendering: true },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        Swal.fire({
            title: 'Generando PDF...',
            text: 'Por favor espere un momento.',
            allowOutsideClick: false,
            didOpen: () => { Swal.showLoading(); }
        });

        html2pdf().from(clon).set(opt).save().then(() => {
            wrapper.remove();
            Swal.close();
        }).catch(err => {
            wrapper.remove();
            console.error('Error al generar PDF:', err);
            Swal.fire('Error', 'No se pudo generar el archivo PDF en este dispositivo.', 'error');
        });
    }

    function imprimirConIframeEscritorio() {
        const origen = document.getElementById('contenidoRutaPrint');
        const clon = origen.cloneNode(true);
        clon.querySelectorAll('.no-print-lote').forEach(el => el.remove());

        const contenido = clon.innerHTML;
        const folio = document.getElementById('folioRutaPrint')?.textContent?.trim() || 'RUTA';

        // El iframe debe tener ancho real (no 0) para que Bootstrap calcule bien el layout
        const iframe = document.createElement('iframe');
        iframe.setAttribute('aria-hidden', 'true');
        Object.assign(iframe.style, {
            position: 'fixed', left: '-10000px', top: '0',
            width: '820px', height: '1200px', border: '0'
        });
        document.body.appendChild(iframe);

        const doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`
    <!DOCTYPE html>
    <html lang="es" data-bs-theme="light">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hoja de Entrega / Ruta - ${folio}</title>
        <link id="bsCss" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            /* Variables fijas (por si el CSS de Bootstrap tarda o falla) */
            :root, [data-bs-theme="light"] {
                --bs-body-color: #000000;
                --bs-body-bg: #ffffff;
                --bs-border-color: #333333;
                --bs-tertiary-bg: #f1f3f5;
                --bs-secondary-color: #333333;
            }
            *, *::before, *::after { box-sizing: border-box; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; }
            html, body { margin: 0; padding: 0; background: #ffffff; }
            body { color: #000000; font-size: 11px; line-height: 1.35; }
            .ticket { width: 100%; max-width: 820px; margin: 0 auto; background: #ffffff; border: 1px solid #000000; border-radius: 6px; overflow: hidden; }
            .hoja-ruta-container { padding: 10px 14px !important; }

            /* Bordes explícitos para impresión */
            .header-orden { border-bottom: 2px solid #000000 !important; }
            .info-card { background: #ffffff !important; border: 1px solid #333333 !important; border-radius: 6px; }
            .info-divider-v { background: #333333 !important; width: 1px; }
            .folio-box { border: 1px solid #333333 !important; background: #ffffff !important; }
            .folio-box-header { background: #e5e7eb !important; border-bottom: 1px solid #333333 !important; }
            .info-box { border: 1px solid #333333 !important; background: #ffffff !important; }
            .firma-linea { border-top: 1px solid #000000 !important; }
            table { border-collapse: collapse !important; width: 100%; }
            table thead th { background: #e5e7eb !important; color: #000000 !important; font-size: 9.5px; font-weight: 700; padding: 6px 8px !important; border-bottom: 2px solid #000000 !important; }
            table tbody td { padding: 5px 8px !important; font-size: 11px; color: #000000; border-bottom: 1px solid #999999 !important; }
            .no-print-lote { display: none !important; }

            @media print {
                html, body { margin: 0 !important; padding: 0 !important; background: #ffffff !important; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
                .ticket { width: 100% !important; max-width: 100% !important; border: none !important; box-shadow: none !important; margin: 0 !important; }
                .hoja-ruta-container { padding: 0 !important; }
                .no-print, .no-print-lote { display: none !important; }
                tr { page-break-inside: avoid !important; }
            }
            @page { size: A4 portrait; margin: 10mm; }
        </style>
    </head>
    <body>
        <div class="ticket">
            <div class="hoja-ruta-container">
                ${contenido}
            </div>
        </div>
    </body>
    </html>
    `);
        doc.close();

        const win = iframe.contentWindow;
        let limpiado = false;
        const limpiar = () => {
            if (limpiado) return;
            limpiado = true;
            if (iframe && iframe.parentNode) iframe.parentNode.removeChild(iframe);
        };
        win.onafterprint = limpiar;

        // 1) Esperar el CSS de Bootstrap (antes se imprimía sin esperarlo)
        const link = iframe.contentDocument.getElementById('bsCss');
        const esperarCss = new Promise(res => {
            if (!link || link.sheet) return res();
            link.onload = res;
            link.onerror = res;
            setTimeout(res, 5000);
        });

        // 2) Esperar imágenes (logo)
        const imgs = Array.from(iframe.contentDocument.images || []);
        const esperarImagenes = Promise.all(
            imgs.map(img => img.complete && img.naturalWidth > 0 ? Promise.resolve() : new Promise(res => {
                img.onload = res; img.onerror = res; setTimeout(res, 2500);
            }))
        );

        Promise.all([esperarCss, esperarImagenes])
            .then(() => new Promise(res => setTimeout(res, 150)))
            .then(() => requestAnimationFrame(() => {
                try {
                    win.focus();
                    win.print();
                } catch (e) {
                    console.error('Error al imprimir:', e);
                    limpiar();
                }
                setTimeout(limpiar, 60000);
            }));
    }
</script>