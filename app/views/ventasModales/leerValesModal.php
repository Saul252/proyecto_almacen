<!-- ============================================================= -->
<!-- MODAL LEER VALE — escanea o escribe el código y muestra el valor -->
<!-- ============================================================= -->
<style>
    #modalLeerVale .modal-content {
        border: 1px solid var(--bs-border-color);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, .35);
    }

    #modalLeerVale .modal-header {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: #fff;
        border: 0;
        padding: 1rem 1.25rem;
    }

    #modalLeerVale .modal-header .icono {
        width: 2.5rem;
        height: 2.5rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .18);
        border-radius: .75rem;
        font-size: 1.2rem;
    }

    #modalLeerVale .form-control {
        background-color: var(--bs-tertiary-bg);
        border-color: var(--bs-border-color);
        color: var(--bs-body-color);
        font-weight: 700;
        letter-spacing: .05em;
    }

    #modalLeerVale .form-control:focus {
        background-color: var(--bs-body-bg);
        border-color: #0d6efd;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .25);
    }

    #modalLeerVale .vale-resultado {
        min-height: 170px;
        border-radius: .9rem;
        border: 2px dashed var(--bs-border-color);
        background: var(--bs-tertiary-bg);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 1rem;
        transition: background .2s, border-color .2s;
    }

    #modalLeerVale .vale-resultado.ok {
        border-color: var(--bs-success-border-subtle);
        background: var(--bs-success-bg-subtle);
        color: var(--bs-success-text-emphasis);
    }

    #modalLeerVale .vale-resultado.warn {
        border-color: var(--bs-warning-border-subtle);
        background: var(--bs-warning-bg-subtle);
        color: var(--bs-warning-text-emphasis);
    }

    #modalLeerVale .vale-resultado.err {
        border-color: var(--bs-danger-border-subtle);
        background: var(--bs-danger-bg-subtle);
        color: var(--bs-danger-text-emphasis);
    }

    #modalLeerVale .vale-resultado .rv-monto {
        font-size: 2.6rem;
        font-weight: 800;
        line-height: 1.1;
        margin: .25rem 0;
    }

    #modalLeerVale .vale-resultado .rv-codigo {
        font-family: 'Courier New', monospace;
        font-weight: 700;
        word-break: break-all;
        font-size: .85rem;
        opacity: .85;
    }
</style>
<div class="modal fade" id="modalLeerVale" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title d-flex align-items-center gap-2 mb-0">
                    <span class="icono"><i class="bi bi-upc-scan"></i></span>
                    <span>
                        Consultar vale
                        <small class="d-block fw-normal opacity-75" style="font-size:.75rem">
                            Escanea el código de barras o escríbelo
                        </small>
                    </span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4">
                <label class="form-label small fw-semibold text-uppercase text-body-secondary" for="leerVale_codigo">
                    Código del vale
                </label>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-upc"></i></span>
                    <input type="text" id="leerVale_codigo" class="form-control text-uppercase" autocomplete="off"
                        autocapitalize="characters" spellcheck="false" placeholder="Escanea o escribe y presiona Enter">
                    <button class="btn btn-primary" type="button" id="leerVale_btnBuscar">
                        <i class="bi bi-search"></i>
                    </button>

                </div>

                <div id="leerVale_resultado" class="vale-resultado">
                    <i class="bi bi-ticket-perforated fs-1 text-body-tertiary"></i>
                    <span class="text-body-secondary mt-2">Esperando lectura del vale…</span>
                </div>

            </div>

            <div class="modal-footer bg-body-tertiary">
                <div id="contendedor">

                </div>
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        'use strict';

        const URL_VALES = '/myvet/app/controllers/valesController.php';
        const g = (id) => document.getElementById(id);
        const $contenedor = $('#contendedor');

        const modalEl = g('modalLeerVale');
        const inputEl = g('leerVale_codigo');
        const resultadoEl = g('leerVale_resultado');
        const btnBuscar = g('leerVale_btnBuscar');

        // Mover al <body> y quedar por encima de cualquier otro modal abierto
        document.body.appendChild(modalEl);
        modalEl.addEventListener('show.bs.modal', () => {
            const abiertos = [...document.querySelectorAll('.modal.show')].filter(m => m !== modalEl);
            if (abiertos.length) {
                const max = Math.max(...abiertos.map(m => parseInt(getComputedStyle(m).zIndex, 10) || 1055));
                modalEl.style.zIndex = max + 20;
            }
        });
        modalEl.addEventListener('shown.bs.modal', () => {
            const z = parseInt(modalEl.style.zIndex, 10);
            if (z) {
                const bds = document.querySelectorAll('.modal-backdrop');
                if (bds.length) bds[bds.length - 1].style.zIndex = z - 5;
            }
            inputEl.focus();
        });
        modalEl.addEventListener('hidden.bs.modal', () => {
            modalEl.style.zIndex = '';
            resetResultado();
            inputEl.value = '';
        });

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));

        const fmtMoney = (n) => '$' + (parseFloat(n) || 0).toLocaleString('es-MX', {
            minimumFractionDigits: 2, maximumFractionDigits: 2
        });

        function fmtFecha(valor) {
            if (!valor) return 'Sin límite';
            const d = new Date(String(valor).replace(' ', 'T'));
            return isNaN(d) ? esc(valor) : d.toLocaleDateString('es-MX', { day: '2-digit', month: '2-digit', year: 'numeric' });
        }

        function pintar(clase, html) {
            resultadoEl.className = 'vale-resultado ' + clase;
            resultadoEl.innerHTML = html;
        }

        function limpiarBotonUsar() {
            if ($contenedor.length) {
                $contenedor.empty();
            }
        }

        function inyectarBotonUsar(idVale) {
            const id = parseInt(idVale, 10) || 0;
            if (!$contenedor.length || id <= 0) {
                limpiarBotonUsar();
                return;
            }

            const $boton = $('<button>', {
                type: 'button',
                class: 'btn btn-success',
                'data-id': id,
                html: '<i class="bi bi-check2-circle me-1"></i> Marcar como usado'
            }).on('click', function () {
                const idActual = $(this).attr('data-id');
                marcarValeUsado(idActual);
            });

            $contenedor.html($boton);
        }

        function resetResultado() {
            limpiarBotonUsar();
            pintar('', `
                <i class="bi bi-ticket-perforated fs-1 text-body-tertiary"></i>
                <span class="text-body-secondary mt-2">Esperando lectura del vale…</span>`);
        }

        // -------- Marcar vale como usado --------
        let usandoVale = false;

        async function marcarValeUsado(idVale) {
            const id = parseInt(idVale, 10) || 0;
            if (id <= 0 || usandoVale) return;

            usandoVale = true;
            btnBuscar.disabled = true;
            limpiarBotonUsar();

            pintar('', `
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-body-secondary mt-2">Marcando vale como usado…</span>`);

            try {
                const formData = new URLSearchParams();
                formData.append('action', 'marcarValeUsado');
                formData.append('id', String(id));

                const resp = await fetch(`${URL_VALES}?action=marcarValeUsado`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
                    },
                    body: formData.toString()
                });

                if (!resp.ok) throw new Error('HTTP ' + resp.status);
                const res = await resp.json();

                const ok = res.status === 'success' || res.success === true || res.status === true;

                if (!ok) {
                    pintar('warn', `
                        <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                        <div class="fw-bold mt-2">No se pudo usar el vale</div>
                        <small class="mt-1">${esc(res.message || 'Verifica el estado del vale e inténtalo de nuevo.')}</small>`);
                    return;
                }

                pintar('ok', `
                    <i class="bi bi-check-circle-fill fs-2"></i>
                    <div class="small fw-bold" style="letter-spacing:.15em;">USADO</div>
                    <div class="fw-bold mt-2">Vale marcado como usado</div>
                    <small class="mt-1">${esc(res.message || 'Registro actualizado correctamente.')}</small>`);
            } catch (err) {
                console.error('Error al marcar vale como usado:', err);
                pintar('err', `
                    <i class="bi bi-wifi-off fs-1"></i>
                    <div class="fw-bold mt-2">Error al actualizar el vale</div>
                    <small class="mt-1">Fallo de comunicación con el servidor.</small>`);
            } finally {
                usandoVale = false;
                btnBuscar.disabled = false;
                inputEl.value = '';
                inputEl.focus();
            }
        }

        // -------- Buscar vale --------
        let buscando = false;

        async function buscarVale() {
            const codigo = inputEl.value.trim().toUpperCase();
            if (!codigo || buscando) return;

            buscando = true;
            btnBuscar.disabled = true;
            limpiarBotonUsar();

            pintar('', `
                <div class="spinner-border text-primary" role="status"></div>
                <span class="text-body-secondary mt-2">Consultando vale…</span>`);

            try {
                const resp = await fetch(`${URL_VALES}?action=obtenerValePorCodigo&cupon=${encodeURIComponent(codigo)}`);
                if (!resp.ok) throw new Error('HTTP ' + resp.status);
                const res = await resp.json();

                const ok = res.status === 'success' || res.success === true || res.status === true;
                const vale = res.vale || res.data || res.cupon || null;

                if (!ok || !vale) {
                    pintar('err', `
                        <i class="bi bi-x-circle-fill fs-1"></i>
                        <div class="fw-bold mt-2">Vale no encontrado</div>
                        <div class="rv-codigo mt-1">${esc(codigo)}</div>
                        <small class="mt-1">${esc(res.message || 'Verifica el código e inténtalo de nuevo.')}</small>`);
                    return;
                }

                const monto = parseFloat(vale.monto ?? vale.importe ?? 0) || 0;
                const estado = String(vale.estado || '').toLowerCase();
                const expira = vale.fecha_expiracion ? new Date(String(vale.fecha_expiracion).replace(' ', 'T')) : null;
                const vencido = expira && !isNaN(expira) && expira < new Date();
                const activo = estado === 'activo' && !vencido;

                let etiqueta = 'VÁLIDO';
                let icono = 'bi-check-circle-fill';
                let clase = 'ok';
                if (vencido) { etiqueta = 'VENCIDO'; icono = 'bi-exclamation-triangle-fill'; clase = 'warn'; }
                else if (!activo) { etiqueta = (estado || 'no disponible').toUpperCase(); icono = 'bi-exclamation-triangle-fill'; clase = 'warn'; }

                pintar(clase, `
                    <i class="bi ${icono} fs-2"></i>
                    <div class="small fw-bold" style="letter-spacing:.15em;">${esc(etiqueta)}</div>
                    <div class="rv-monto">${esc(fmtMoney(monto))}</div>
                    <div class="rv-codigo">${esc(vale.codigo_cupon || codigo)}</div>
                    <small class="mt-2">Vence: ${fmtFecha(vale.fecha_expiracion)}</small>
                    `);

                if (activo && vale.id) {
                    inyectarBotonUsar(vale.id);
                }
            } catch (err) {
                console.error('Error al consultar vale:', err);
                pintar('err', `
                    <i class="bi bi-wifi-off fs-1"></i>
                    <div class="fw-bold mt-2">No se pudo consultar el vale</div>
                    <small class="mt-1">Fallo de comunicación con el servidor.</small>`);
            } finally {
                buscando = false;
                btnBuscar.disabled = false;
                inputEl.value = '';
                inputEl.focus();
            }
        }

        // El lector de código de barras envía Enter al terminar la lectura
        inputEl.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarVale();
            }
        });
        inputEl.addEventListener('input', () => { inputEl.value = inputEl.value.toUpperCase(); });
        btnBuscar.addEventListener('click', buscarVale);

        // API global
        window.abrirModalLeerVale = () => bootstrap.Modal.getOrCreateInstance(modalEl).show();
    })();
</script>