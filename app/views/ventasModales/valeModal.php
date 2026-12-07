<script>
    // =====================================================
    // MODAL VALE — funciones
    // =====================================================
    const FRASES_VALE = ['unico', 'suerte', 'bono', 'regalo', 'premio', 'gana', 'vale', 'magia'];

    // Bandera: evita que la recarga del modal interrumpa la impresión
    window.__valeImprimiendo = false;

    // -------- Código único --------
    function generarCodigoVale() {
        const now = new Date();
        const dd = String(now.getDate()).padStart(2, '0');
        const mm = String(now.getMonth() + 1).padStart(2, '0');
        const yy = String(now.getFullYear()).slice(-2);
        const hh = String(now.getHours()).padStart(2, '0');
        const mi = String(now.getMinutes()).padStart(2, '0');
        const ss = String(now.getSeconds()).padStart(2, '0');
        const rnd = String(Math.floor(Math.random() * 90) + 10);
        const frase = FRASES_VALE[Math.floor(Math.random() * FRASES_VALE.length)];
        return (frase + dd + mm + yy + hh + mi + ss + rnd).toUpperCase();
    }

    function regenerarCodigoVale() {
        document.getElementById('vale_codigo').value = generarCodigoVale();
        actualizarPreviewVale();
    }

    // -------- Vista previa --------
    function actualizarPreviewVale() {
        const monto = parseFloat(document.getElementById('vale_monto').value) || 0;
        const codigo = document.getElementById('vale_codigo').value || '—';

        document.getElementById('pv_monto').textContent = '$' + monto.toFixed(2);
        document.getElementById('pv_codigo').textContent = codigo;
    }

    // El monto se puede editar a mano; solo refresca la vista previa
    function montoValeEditado() {
        actualizarPreviewVale();
    }

    // -------- Guardar + imprimir --------
    async function guardarImprimirVale(monto = 0, observacion = '') {
        const codigo = generarCodigoVale();

        // Fecha de expiración: hoy + 30 días, minutos en 0
        const expiracion = new Date();
        expiracion.setDate(expiracion.getDate() + 30);
        expiracion.setMinutes(0, 0, 0);

        // Formato SQL local: YYYY-MM-DD HH:mm:ss
        const pad = n => String(n).padStart(2, '0');
        const expiracionSQL =
            `${expiracion.getFullYear()}-${pad(expiracion.getMonth() + 1)}-${pad(expiracion.getDate())} ` +
            `${pad(expiracion.getHours())}:${pad(expiracion.getMinutes())}:00`;

        if (monto < 1) {
            return Swal.fire('Aviso', 'El monto del vale debe ser al menos $1', 'warning');
        }
        if (!codigo) {
            return Swal.fire('Aviso', 'El código del cupón es obligatorio', 'warning');
        }

        const $btn = $('#btnGuardarVale').prop('disabled', true);
        Swal.fire({
            title: 'Generando vale...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        try {
            const fd = new FormData();
            fd.append('codigo_cupon', codigo);
            fd.append('cliente_id', $('#cliente_id_editar').val() || '');
            fd.append('monto', monto.toFixed(2));
            fd.append('fecha_expiracion', expiracionSQL);
            fd.append('estado', 'activo');
            fd.append('observaciones', observacion || '');

            const resp = await fetch('/myvet/app/controllers/valesController.php?action=crearVale', {
                method: 'POST',
                body: fd
            });
            const res = await resp.json();

            if (res.status !== 'success') {
                Swal.close();
                $btn.prop('disabled', false);
                return Swal.fire('Error', res.message || 'No se pudo crear el vale', 'error');
            }

            // Marcamos que vamos a imprimir ANTES de cerrar el modal,
            // para que el evento hidden.bs.modal no recargue la página a mitad de la impresión
            window.__valeImprimiendo = true;

            bootstrap.Modal.getInstance(document.getElementById('modalCrearVale'))?.hide();

            Swal.fire({
                icon: 'success',
                title: 'Vale creado',
                html: `<p class="mb-1">Código: <b>${codigo}</b></p>
                   <p class="mb-0">Monto: <b>$${monto.toFixed(2)}</b></p>`,
                timer: 2500,
                showConfirmButton: false
            });

            imprimirValeEnIframe({
                codigo: codigo,
                monto: monto,
                emitido: new Date(),
                expira: expiracion,
                obs: observacion
            });

        } catch (e) {
            console.error(e);
            window.__valeImprimiendo = false;
            Swal.close();
            Swal.fire('Error', 'Ocurrió un error al generar el vale: ' + (e.message || e), 'error');
        } finally {
            $btn.prop('disabled', false);
        }
    }

    // =====================================================
    // Ticket en iframe oculto (58/80 mm, siempre B/N)
    // =====================================================

    function imprimirValeEnIframe(datos) {
        const esc = s => String(s ?? '').replace(/[&<>"']/g, c => (
            { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
        ));

        const fmtMoney = n => '$' + (parseFloat(n) || 0).toFixed(2);
        const fmtFecha = d => d
            ? d.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: '2-digit' })
            : 'Sin límite';
        const fmtFechaHora = d => d
            ? d.toLocaleString('es-MX', {
                day: '2-digit',
                month: '2-digit',
                year: '2-digit',
                hour: '2-digit',
                minute: '2-digit'
            })
            : 'Sin límite';

        const codigo = datos.codigo || '';
        const codigoJS = JSON.stringify(codigo);

        document.getElementById('vale-iframe-print')?.remove();

        const iframe = document.createElement('iframe');
        iframe.id = 'vale-iframe-print';
        iframe.style.cssText =
            'position:fixed; left:-9999px; top:-9999px; width:80mm; height:200mm; border:0; opacity:0; pointer-events:none;';
        document.body.appendChild(iframe);

        const doc = iframe.contentWindow.document;
        doc.open();
        doc.write(`<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Vale de Descuento</title><style>
@page { size: auto; margin: 10px; }
*, *::before, *::after { box-sizing: border-box; }
html, body {
    margin: 0 auto;
    padding: 0;
    width: 100%;
    background: #ffffff00;
    font-family: 'Courier New', monospace;
    color: #000;
}
.page-wrap {
    width: 100%;
    display: flex;
    justify-content: center;
    padding: 1mm 0;
}
.ticket {
    width: 70mm;
    max-width: 100%;
    margin: 0 auto;
    padding: 0.5mm 1mm;
    font-size: 13.75px;
    line-height: 1.2;
    text-align: center;
}
.titulo {
    font-size: 18.7px;
    font-weight: bold;
    letter-spacing: 0.5px;
}
.sub {
    font-size: 15.4px;
    font-weight: bold;
    margin-top: 0.5mm;
}
.monto {
    font-size: 22px;
    font-weight: bold;
    margin: 1mm 0;
}
.codigo-texto {
    font-size: 14.85px;
    font-weight: bold;
    letter-spacing: 0.4px;
    word-break: break-all;
    margin: 0.5mm 0 1mm;
}
.barcode {
    display: flex;
    justify-content: center;
    margin: 0.5mm auto 1mm;
}
.barcode svg {
    width: 44mm;
    max-width: 100%;
    height: 11mm;
    display: block;
}
#qr {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 1mm auto;
}
#qr img, #qr canvas {
    width: 13mm !important;
    height: 13mm !important;
    margin: 0 auto;
}
.separator {
    border-top: 1px dashed #000;
    margin: 1.5mm 0;
}
.control-box {
    font-size: 13.2px;
    line-height: 1.25;
    text-align: center;
}
.control-row {
    margin: 0.5mm 0;
}
.terms-box {
    font-size: 11px;
    line-height: 1.18;
    text-align: left;
}
.terms-title {
    font-size: 11.55px;
    font-weight: bold;
    text-transform: uppercase;
    text-align: center;
    margin-bottom: 0.8mm;
}
.terms-list {
    list-style: none;
    margin: 0;
    padding: 0;
}
.terms-list li {
    margin-bottom: 0.8mm;
}
@media print {
    html, body {
        width: 100%;
        margin: 0 auto !important;
    }
    .page-wrap {
        width: 100%;
        display: flex;
        justify-content: center;
    }
    .ticket {
        width: 70mm;
        margin: 0 auto !important;
    }
}
</style>
</head>
<body>
<img src="/myvet/public/assets/logo.ico" style="
    position: fixed;
    top: 15%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 50mm;
    opacity: 0.08;
    z-index: -1;
">
<div class="page-wrap">

    <div class="ticket">
        
        <div class="titulo">VALE DE DESCUENTO</div>
        <div class="sub">BODEGA FORTALEZA</div>

        <div class="separator"></div>

        <div class="monto">${esc(fmtMoney(datos.monto))}</div>
        <div class="codigo-texto">${esc(codigo)}</div>

        <div class="barcode"><svg id="barcode"></svg></div>
        <div id="qr"></div>

        <div class="separator"></div>

        <div class="control-box">
            <div class="control-row"><strong>Emisión:</strong> ${esc(fmtFechaHora(datos.emitido))}</div>
            <div class="control-row"><strong>Vigencia:</strong> ${esc(fmtFecha(datos.emitido))} al ${esc(fmtFecha(datos.expira))}</div>
        </div>

        <div class="separator"></div>

        <div class="terms-box">
            <div class="terms-title">Términos y condiciones</div>
            <ul class="terms-list">
                <li>* Válido en tu próxima compra dentro de la vigencia.</li>
                <li>* Personal e intransferible; un solo uso y un solo canje.</li>
                <li>* Sujeto a validación en sistema; no cambiable por efectivo.</li>
            </ul>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"><\/script>
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"><\/script>
<script>
    window.addEventListener('load', function () {
        try {
            if (typeof JsBarcode !== 'undefined') {
                JsBarcode('#barcode', ${codigoJS}, {
                    format: 'CODE128',
                    width: 1.5,
                    height: 40,
                    displayValue: false,
                    margin: 0
                });
            }
        } catch (err) {
            console.error('Error generando código de barras:', err);
        }
        try {
            if (typeof QRCode !== 'undefined') {
                new QRCode(document.getElementById('qr'), {
                    text: ${codigoJS},
                    width: 98,
                    height: 98,
                    correctLevel: QRCode.CorrectLevel.M
                });
            }
        } catch (err) {
            console.error('Error generando QR:', err);
        }
        window.__valeListo = true;
    });
<\/script>
</body>
</html>`);
        doc.close();

        let intentos = 0;
        const maxIntentos = 40;
        const check = setInterval(() => {
            intentos++;
            const win = iframe.contentWindow;
            if (!win) {
                clearInterval(check);
                window.__valeImprimiendo = false;
                return;
            }

            if (win.__valeListo === true || intentos >= maxIntentos) {
                clearInterval(check);
                try {
                    win.focus();
                    win.print();
                } catch (e) {
                    console.error('Error al imprimir:', e);
                }
                setTimeout(() => {
                    iframe.remove();
                    window.__valeImprimiendo = false;
                    window.location.reload();
                }, 1500);
            }
        }, 100);
    }
    /**
     * Analiza las filas de #tablaDetalleEditar y consulta las ofertas.
     * Por cada producto con oferta, si (cantidad * equivalencia) >= oferta.cantidad:
     *     monto de la línea = (cantidad * equivalencia) / oferta.cantidad * oferta.descuento
     * donde oferta.descuento es un IMPORTE FIJO EN PESOS (ej. $100 por cada 100 piezas).
     * Los montos de todos los productos participantes se SUMAN y ese total
     * es el importe del vale (ej. 5000 piezas, $100 por cada 100 → vale de $500).
     *
     * SI AL MENOS 1 PRODUCTO CALIFICA → genera e imprime el vale con el monto calculado.
     * SI NINGÚN PRODUCTO CALIFICA → NO genera vale y recarga la página.
     */
    async function evaluarOfertasYAbrirCupon() {
        const filas = $('#tablaDetalleEditar tbody tr');
        const recargar = () => window.location.reload();

        if (!filas.length) {
            return Swal.fire('Aviso', 'No hay productos en el detalle para evaluar ofertas.', 'info')
                .then(recargar);
        }

        // 1. Recorrer productos y calcular cantidad * equivalencia
        const itemsDetalle = [];
        filas.each(function () {
            const fila = $(this);
            const rawId = fila.attr('id') || '';
            const productoId = parseInt(rawId.replace('filaEditar-', ''), 10) || 0;

            const cantidadInicial = parseFloat(fila.find('.cantidad-editar').val()) || 0;
            const eqInput = parseFloat(fila.find('.equivalencia').val());
            const eqSelect = parseFloat(fila.find('.unidad-select-editar option:selected').data('equivalencia'));
            const equivalencia = (!isNaN(eqInput) && eqInput > 0)
                ? eqInput
                : ((!isNaN(eqSelect) && eqSelect > 0) ? eqSelect : 1);

            const cantidadEquivalente = cantidadInicial * equivalencia;
            const nombreProducto = fila.find('td').first().text().trim() || `Producto #${productoId}`;

            if (productoId > 0) {
                itemsDetalle.push({
                    producto_id: productoId,
                    nombre: nombreProducto,
                    cantidadInicial,
                    equivalencia,
                    cantidadEquivalente
                });
            }
        });

        if (!itemsDetalle.length) {
            return Swal.fire('Aviso', 'No se detectaron productos válidos en la tabla.', 'warning')
                .then(recargar);
        }

        try {
            // 2. Obtener ofertas registradas
            const resp = await fetch('/myvet/app/controllers/ofertasController.php?action=listar');
            const res = await resp.json();
            const ofertas = (res.success && Array.isArray(res.data)) ? res.data : [];

            if (!ofertas.length) {
                return Swal.fire('Sin ofertas', 'No hay ofertas registradas actualmente.', 'info')
                    .then(recargar);
            }

            // 3. Línea por línea: calcular el monto en pesos y acumularlo
            const participantes = [];
            let montoTotal = 0;

            itemsDetalle.forEach(item => {
                if (item.cantidadEquivalente <= 0) return;

                // Si un mismo producto tiene varias ofertas, se toma la que dé más monto a esa línea
                let mejor = null;

                ofertas.forEach(oferta => {
                    const ofertaProdId = parseInt(oferta.producto_id, 10) || 0;
                    const cantidadLimite = parseFloat(oferta.cantidad) || 0;
                    const importeBase = parseFloat(oferta.descuento) || 0;   // pesos

                    if (ofertaProdId !== item.producto_id) return;
                    if (cantidadLimite <= 0 || importeBase <= 0) return;
                    if (item.cantidadEquivalente < cantidadLimite) return;

                    const montoLinea = (item.cantidadEquivalente / cantidadLimite) * importeBase;

                    if (!mejor || montoLinea > mejor.montoLinea) {
                        mejor = {
                            oferta_id: oferta.id,
                            cantidadLimite,
                            importeBase,
                            montoLinea
                        };
                    }
                });

                if (mejor) {
                    montoTotal += mejor.montoLinea;
                    participantes.push({ ...item, ...mejor });
                }
            });

            // Si NINGÚN producto calificó, no se genera vale y se recarga
            if (!participantes.length) {
                return Swal.fire(
                    'Sin oferta aplicable',
                    'Ningún producto cumple con la cantidad mínima de una oferta.',
                    'info'
                ).then(recargar);
            }

            montoTotal = Math.round(montoTotal * 100) / 100;

            // 4. Observación con el detalle de cada producto participante
            const detalleObs = participantes.map(p =>
                `${p.nombre} (Oferta #${p.oferta_id}: ${p.cantidadEquivalente}/${p.cantidadLimite} x $${p.importeBase} = $${p.montoLinea.toFixed(2)})`
            ).join(' + ');

            const observacion = `Vale por ofertas $${montoTotal.toFixed(2)} → ${detalleObs}`;

            // 5. Generar, guardar e imprimir el vale (solo si hay al menos 1 participante)
            await guardarImprimirVale(montoTotal, observacion);
        } catch (err) {
            console.error('Error al evaluar ofertas:', err);
            Swal.fire('Error', 'No se pudieron consultar las ofertas para validar el cupón.', 'error')
                .then(recargar);
        }
    }

    // =====================================================
    // Recargar la página al cerrar el modal del vale
    // (cubre: cancelar o botón X). Si se está imprimiendo, NO recarga aquí:
    // la recarga se hace al terminar la impresión (ver imprimirValeEnIframe).
    // =====================================================
    (function bindRecargarAlCerrarVale() {
        const bind = function () {
            const modalEl = document.getElementById('modalCrearVale');
            if (!modalEl) return;
            let yaProgramado = false;
            modalEl.addEventListener('hidden.bs.modal', function () {
                if (window.__valeImprimiendo) return;   // la impresión se encarga de recargar
                if (yaProgramado) return;
                yaProgramado = true;
                setTimeout(function () { window.location.reload(); }, 100);
            });
        };
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', bind);
        } else {
            bind();
        }
    })();
</script>