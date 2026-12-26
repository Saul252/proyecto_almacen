<?php
date_default_timezone_set('America/Mexico_City');

// Evita warnings si el archivo se incluye sin definir la variable
$archivoActual = $archivoActual ?? '';

$modulos = [

    [
        'id_grupo' => 'ventas_clientes',
        'titulo' => 'Ventas',
        'icono' => 'bi-bag-heart-fill',
        'color' => 'text-success',
        'submodulos' => [
            ['id' => 'ventas', 'url' => '/myvet/ventas', 'icon' => 'bi-cash-coin', 'label' => 'Ventas', 'active' => ($archivoActual == 'ventasController.php')],
            ['id' => 'remisiones', 'url' => '/myvet/remisiones', 'icon' => 'bi-file-earmark-diff-fill', 'label' => 'Remisiones', 'active' => ($archivoActual == 'requisicionesController.php')],
            ['id' => 'ventasCuadricula', 'url' => '/myvet/remisionesc', 'icon' => 'bi-grid-3x3-gap-fill', 'label' => 'Remisiones Cuadricula', 'active' => ($archivoActual == 'requisicionesCuadriculaController.php')],
            ['id' => 'cajaRapida', 'url' => '/myvet/cajaRapida', 'icon' => 'bi-reception-4', 'label' => 'Caja Rápida', 'active' => ($archivoActual == 'cajaRapidaController.php')],
            ['id' => 'cajaRapidaCuadricula', 'url' => '/myvet/cajaRapidac', 'icon' => 'bi-grid-fill', 'label' => 'Caja Rápida Cuadricula', 'active' => ($archivoActual == 'cajaRapidaCuadriculaController.php')],
            ['id' => 'cotizaciones', 'url' => '/myvet/cotizaciones', 'icon' => 'bi-file-earmark-spreadsheet-fill', 'label' => 'Cotizaciones', 'active' => ($archivoActual == 'cotizacionesController.php')],
            ['id' => 'clientes', 'url' => '/myvet/clientes', 'icon' => 'bi-person-rolodex', 'label' => 'Clientes', 'active' => ($archivoActual == 'clientesController.php')],
            ['id' => 'clientesEstatus', 'url' => '/myvet/clientesEstatus', 'icon' => 'bi-person-bounding-box', 'label' => 'Estatus Clientes', 'active' => ($archivoActual == 'clientesEstatus.php')],
            ['id' => 'ventasVendedor', 'url' => '/myvet/ventasVendedor', 'icon' => 'bi-award-fill', 'label' => 'Ventas Vendedor', 'active' => ($archivoActual == 'historialPedidosVendedorController.php')],
            ['id' => 'ventashistorial', 'url' => '/myvet/ventashistorial', 'icon' => 'bi-journal-text', 'label' => 'Historial de Ventas', 'active' => ($archivoActual == 'ventasHistorialController.php')],
            ['id' => 'despachoshistorial', 'url' => '/myvet/despachoshistorial', 'icon' => 'bi-lightning-charge', 'label' => 'Historial Despachos', 'active' => ($archivoActual == 'despachosHistorialController.php'), 'color' => '#711987'],

            ['id' => 'comprobantes', 'url' => '/myvet/comprobantes', 'icon' => 'bi-patch-check-fill', 'label' => 'Crear Comprobantes', 'active' => ($archivoActual == 'comprobantesPagoController.php')],
            ['id' => 'registrarPagos', 'url' => '/myvet/registrarPagos', 'icon' => 'bi-wallet-fill', 'label' => 'Registrar Pagos', 'active' => ($archivoActual == 'registrarPagosController.php')],
            ['id' => 'historialPagos', 'url' => '/myvet/historialPagos', 'icon' => 'bi-coin', 'label' => 'Historial Pagos', 'active' => ($archivoActual == 'historialPagosController.php')],
        ]
    ],
    [
        'id_grupo' => 'compras_proveedores',
        'titulo' => 'Egresos',
        'icono' => 'bi-cart-dash-fill',
        'color' => 'text-danger',
        'submodulos' => [
            ['id' => 'compras', 'url' => '/myvet/compras', 'icon' => 'bi-credit-card-fill', 'label' => 'Compras y Gastos', 'active' => ($archivoActual == 'egresosController.php' || $archivoActual == 'gastos.php')],
            ['id' => 'proveedores', 'url' => '/myvet/proveedores', 'icon' => 'bi-building-up', 'label' => 'Proveedores', 'active' => ($archivoActual == 'proveedoresController.php')],
            ['id' => 'solicitudesCompra', 'url' => '/myvet/solicitudesCompra', 'icon' => 'bi-file-earmark-plus-fill', 'label' => 'Solicitudes Compra', 'active' => ($archivoActual == 'solicitudesCompraController.php')],
        ]
    ],
    [
        'id_grupo' => 'inventario_almacen',
        'titulo' => 'Inventarios',
        'icono' => 'bi-archive-fill',
        'color' => 'text-warning',
        'submodulos' => [
            ['id' => 'almacenes', 'url' => '/myvet/almacenes', 'icon' => 'bi-building-fill', 'label' => 'Almacén', 'active' => ($archivoActual == 'almacenes.php' || $archivoActual == 'almacen.php')],
            ['id' => 'movimientos', 'url' => '/myvet/movimientos', 'icon' => 'bi-shuffle', 'label' => 'Movimientos', 'active' => ($archivoActual == 'movimientosController.php')],
            ['id' => 'Mermas', 'url' => '/myvet/Mermas', 'icon' => 'bi-trash3-fill', 'label' => 'Mermas', 'active' => ($archivoActual == 'mermasController.php')],
            ['id' => 'transmutaciones', 'url' => '/myvet/transmutaciones', 'icon' => 'bi-signpost-split-fill', 'label' => 'Conversiones', 'active' => ($archivoActual == 'transmutacionesController.php')],
            ['id' => 'transmutacionesMasivo', 'url' => '/myvet/transmutacionesMasivo', 'icon' => 'bi-arrow-left-right', 'label' => 'Conversiones Masivo', 'active' => ($archivoActual == 'transmutacionesController.php')],
            ['id' => 'ofertas', 'url' => '/myvet/ofertas', 'icon' => 'bi-percent', 'label' => 'Ofertas', 'active' => ($archivoActual == 'ofertasController.php')],
            ['id' => 'vales', 'url' => '/myvet/vales', 'icon' => 'bi-ticket-perforated', 'label' => 'Vales', 'active' => ($archivoActual == 'valesController.php')],
            ['id' => 'historialLotes', 'url' => '/myvet/historialLotes', 'icon' => 'bi-upc-scan', 'label' => 'Historial de Lotes', 'active' => ($archivoActual == 'lotesHistorialController.php')],
            ['id' => 'comprasHistorial', 'url' => '/myvet/comprasHistorial', 'icon' => 'bi-bookshelf', 'label' => 'Historial de Compras', 'active' => ($archivoActual == 'comprasHistorialController.php')],
        ]
    ],
    [
        'id_grupo' => 'finanzas_tesoreria',
        'titulo' => 'Finanzas',
        'icono' => 'bi-coin',
        'color' => 'text-info',
        'submodulos' => [
            ['id' => 'finanzas', 'url' => '/myvet/finanzas', 'icon' => 'bi-activity', 'label' => 'Finanzas', 'active' => ($archivoActual == 'finanzasController.php')],
            ['id' => 'finanzas_admin', 'url' => '/myvet/finanzas_admin', 'icon' => 'bi-kanban-fill', 'label' => 'Finanzas Admin', 'active' => ($archivoActual == 'finanzasAdmController.php')],
            ['id' => 'corteCaja', 'url' => '/myvet/corteCaja', 'icon' => 'bi-receipt', 'label' => 'Corte de Caja', 'active' => ($archivoActual == 'corteCajaController.php')],
            ['id' => 'tesoreria', 'url' => '/myvet/tesoreria', 'icon' => 'bi-bank', 'label' => 'Tesorería', 'active' => ($archivoActual == 'tesoreriaController.php')],
        ]
    ],
    [
        'id_grupo' => 'logistica_distribucion',
        'titulo' => 'Logística',
        'icono' => 'bi-pin-map-fill',
        'color' => 'text-primary',
        'submodulos' => [
            ['id' => 'entregas', 'url' => '/myvet/entregas', 'icon' => 'bi-send-check-fill', 'label' => 'Despachos', 'active' => ($archivoActual == 'entregasController.php')],
            ['id' => 'vehiculos', 'url' => '/myvet/vehiculos', 'icon' => 'bi-car-front-fill', 'label' => 'Vehículos', 'active' => ($archivoActual == 'vehiculosController.php')],
            ['id' => 'repartos', 'url' => '/myvet/repartos', 'icon' => 'bi-compass-fill', 'label' => 'Repartos', 'active' => ($archivoActual == 'repartosController.php')],
            ['id' => 'misRepartos', 'url' => '/myvet/misRepartos', 'icon' => 'bi-sign-turn-right-fill', 'label' => 'Mis Repartos', 'active' => ($archivoActual == 'misRepartosController.php')],
            ['id' => 'viajesTrabajadores', 'url' => '/myvet/viajesTrabajadores', 'icon' => 'bi-pass-fill', 'label' => 'Viajes Trabajadores', 'active' => ($archivoActual == 'viajesTrabajadoresController.php')],
            ['id' => 'mantenimientos', 'url' => '/myvet/mantenimientos', 'icon' => 'bi-tools', 'label' => 'Mantenimientos', 'active' => ($archivoActual == 'mantenimientosController.php')],
            ['id' => 'verificaciones', 'url' => '/myvet/verificaciones', 'icon' => 'bi-check-all', 'label' => 'Verificaciones', 'active' => ($archivoActual == 'verificacionesController.php')],
        ]
    ],
    // 🦷 ODONTOLOGÍA
    [
        'id_grupo' => 'odontologia',
        'titulo' => 'Odontología',
        'icono' => 'bi-emoji-smile-fill',
        'color' => 'text-info',
        'submodulos' => [
            ['id' => 'clientesPacientes', 'url' => '/myvet/misPacientesDental', 'class' => 'text-info', 'icon' => 'bi-person-vcard-fill', 'label' => 'Pacientes Dentales', 'active' => ($archivoActual == 'clientesPacientesDentales.php')],
            ['id' => 'citasDentales', 'url' => '/myvet/citasDental', 'class' => 'text-info', 'icon' => 'bi-calendar-check-fill', 'label' => 'Citas Dentales', 'active' => ($archivoActual == 'citasController.php')],
            ['id' => 'consultaDental', 'url' => '/myvet/consultaDental', 'class' => 'text-info', 'icon' => 'bi-clipboard2-pulse-fill', 'label' => 'Consulta Dental', 'active' => ($archivoActual == 'consultaDental')],
        ]
    ],
    // 🩺 MEDICINA
    [
        'id_grupo' => 'medicina',
        'titulo' => 'Medicina',
        'icono' => 'bi-heart-pulse-fill',
        'color' => 'text-danger',
        'submodulos' => [
            ['id' => 'misPacientesMedicina', 'url' => '/myvet/misPacientesMedicina', 'class' => 'text-danger', 'icon' => 'bi-person-vcard-fill', 'label' => 'Pacientes Medicina', 'active' => ($archivoActual == 'clientesPacientesMedicina.php')],
            ['id' => 'citasMedicas', 'url' => '/myvet/citasMedicas', 'class' => 'text-danger', 'icon' => 'bi-calendar-plus-fill', 'label' => 'Citas Médicas', 'active' => ($archivoActual == 'citasMedicasController.php')],
            ['id' => 'consultaMedica', 'url' => '/myvet/consultaMedica', 'class' => 'text-danger', 'icon' => 'bi-file-medical-fill', 'label' => 'Consulta Médica', 'active' => ($archivoActual == 'consultaMedica')]
        ]
    ],
    [
        'id_grupo' => 'atencion_veterinaria',
        'titulo' => 'Atención Veterinaria',
        'icono' => 'bi-hospital-fill',
        'color' => 'text-success',
        'submodulos' => [
            ['id' => 'pacientes', 'url' => '/myvet/pacientes', 'icon' => 'bi-paw-fill', 'label' => 'Mascotas / Pacientes', 'active' => ($archivoActual == 'mascotasController.php' || $archivoActual == 'pacientesController.php')],
            ['id' => 'expedientes', 'url' => '/myvet/expedientes', 'icon' => 'bi-folder2-open', 'label' => 'Expedientes Médicos', 'active' => ($archivoActual == 'historialExpedienteController.php')],
            ['id' => 'consultas', 'url' => '/myvet/consultas', 'icon' => 'bi-journal-medical', 'label' => 'Consultas Médicas', 'active' => ($archivoActual == 'consultasController.php' || $archivoActual == 'consultaController.php')],
        ]
    ],
    [
        'id_grupo' => 'recursos_humanos',
        'titulo' => 'RH',
        'icono' => 'bi-person-vcard',
        'color' => 'text-warning',
        'submodulos' => [
            ['id' => 'trabajadores', 'url' => '/myvet/trabajadores', 'icon' => 'bi-person-badge', 'label' => 'Trabajadores', 'active' => ($archivoActual == 'trabajadoresController.php')],
            ['id' => 'nomina', 'url' => '/myvet/nomina', 'icon' => 'bi-currency-dollar', 'label' => 'Nómina', 'active' => ($archivoActual == 'nominaController.php')],
            ['id' => 'prestamos', 'url' => '/myvet/prestamos', 'icon' => 'bi-piggy-bank-fill', 'label' => 'Préstamos', 'active' => ($archivoActual == 'prestamosController.php')],
            ['id' => 'faltas', 'url' => '/myvet/faltas', 'icon' => 'bi-person-x-fill', 'label' => 'Faltas', 'active' => ($archivoActual == 'faltasController.php')],
            ['id' => 'vacaciones', 'url' => '/myvet/vacaciones', 'icon' => 'bi-umbrella-fill', 'label' => 'Vacaciones', 'active' => ($archivoActual == 'vacacionesController.php')],
            ['id' => 'pagos_viajes', 'url' => '/myvet/pagos_viajes', 'icon' => 'bi-credit-card', 'label' => 'Pagos Viajes', 'active' => ($archivoActual == 'pagos_viajesController.php')],
        ]
    ],
    [
        'id_grupo' => 'administracion',
        'titulo' => 'Administración',
        'icono' => 'bi-shield-lock-fill',
        'color' => 'text-info',
        'submodulos' => [
            ['id' => 'usuarios', 'url' => '/myvet/usuarios', 'icon' => 'bi-people-fill', 'label' => 'Usuarios', 'active' => ($archivoActual == 'usuariosController.php')],
            ['id' => 'miAcceso', 'url' => '/myvet/miAcceso', 'icon' => 'bi-person-circle', 'label' => 'Mi Cuenta', 'active' => ($archivoActual == 'miAccesoController.php')],
            ['id' => 'Configuracion', 'url' => '/myvet/configuracionSistema', 'icon' => 'bi-gear-fill', 'label' => 'Configuración', 'active' => ($archivoActual == 'configuracionController.php')],
        ]
    ]
];

// Estado del enlace INICIO (antes usaba $grupoActivo sin definir)
$inicioActivo = ($archivoActual == 'inicio.php');

// Identificador del usuario para guardar sus preferencias por separado en el equipo
$idUsuarioPrefs = $_SESSION['id_usuario'] ?? $_SESSION['id'] ?? $_SESSION['nombre'] ?? 'anon';
?>

<?php if (!empty($_SESSION['sidebar_bg'])): ?>
    <style>
        /* Color personalizado SOLO cuando NO se está en modo oscuro */
        :root:not([data-bs-theme="dark"]),
        [data-bs-theme="light"] {
            --navbar-dark:
                <?= htmlspecialchars($_SESSION['sidebar_bg'], ENT_QUOTES) ?>
                !important;
        }
    </style>
<?php endif; ?>

<style>
    .navbar-premium {
        background: var(--navbar-dark) !important;
        color: #0b0b0b !important;
    }

    .navbar-premium .active-nav-item {
        background: var(--navbar-dark) !important;
        border-radius: 8px;
        color: #0b0b0b !important;
    }

    @media (min-width: 992px) {
        .navbar .dropdown:hover>.dropdown-menu {
            display: block;
        }
    }



    @media (max-width: 991.98px) {
        .navbar-collapse {
            background: var(--navbar-dark) !important;
            padding: 1rem;
            color: #ffffff !important;
            border-radius: 0 0 12px 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            max-height: 80vh;
            overflow-y: auto;
        }

        .main-conent {
            padding-top: 70px !important;
        }

        .navbar-nav .dropdown-menu {
            background: var(--navbar-dark) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            margin-top: 0.25rem;
        }

        .navbar-nav .dropdown-item:hover,
        .navbar-nav .dropdown-item:focus {
            background-color: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
        }
    }

    .modulo-item.modulo-oculto {
        display: none !important;
    }

    #contenedorMasModulos .mas-grupo-titulo {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--bs-secondary-color, #94a3b8);
        padding: 0.4rem 0.8rem 0.2rem 0.8rem;
        margin-top: 0.2rem;
    }

    /* Puente invisible para que el hover no se rompa */
    .dropdown-menu::before {
        content: "";
        position: absolute;
        top: -12px;
        left: 0;
        right: 0;
        height: 12px;
        background: transparent;
    }

    .dropdown-menu-end {
        right: 0 !important;
        left: auto !important;
        transform: none !important;
    }

    /* Notificaciones */
    .hover-notif:hover {
        background-color: var(--bs-secondary-bg) !important;
    }

    #menuNotif .dropdown-item,
    #menuNotif label {
        color: var(--bs-body-color) !important;
    }

    .notif-config-item {
        cursor: pointer;
        border-radius: 8px;
        padding: 6px 8px;
    }

    .notif-config-item:hover {
        background-color: var(--bs-secondary-bg);
    }
</style>

<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

<nav class="navbar fixed-top navbar-expand-lg navbar-dark navbar-premium shadow-sm rounded-bottom-5">
    <div class="container-fluid px-2 px-md-4">

        <!-- BOTÓN MÓVIL -->
        <div class="d-flex align-items-center gap-2 me-lg-3">
            <button class="navbar-toggler shadow-none p-1 ms-2 border-0" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarMainContent" aria-controls="navbarMainContent" aria-expanded="false"
                aria-label="Abrir Menú">
                <i class="bi bi-list fs-2 text-body-emphasis"></i>
            </button>
        </div>

        <!-- MÓDULOS -->
        <div class="collapse navbar-collapse" id="navbarMainContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1 d-flex flex-wrap flex-lg-nowrap" id="mainNavList">

                <li class="nav-item modulo-item" data-titulo="">
                    <a class="nav-link d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark <?= $inicioActivo ? 'active-nav-item fw-bold' : '' ?>"
                        href="/myvet/inicio">
                        <i class="bi-house-heart-fill fs-5 icono text-info"></i>
                        <span class="text-nowrap acceso">INICIO</span>
                    </a>
                </li>

                <?php foreach ($modulos as $index => $grupo): ?>
                    <?php
                    $submodulosPermitidos = array_filter($grupo['submodulos'], function ($sub) {
                        return puedeVerModulo($sub['id']);
                    });
                    if (empty($submodulosPermitidos))
                        continue;

                    $grupoActivo = false;
                    foreach ($submodulosPermitidos as $sub) {
                        if ($sub['active']) {
                            $grupoActivo = true;
                            break;
                        }
                    }
                    ?>

                    <li class="nav-item dropdown modulo-item" data-titulo="<?= htmlspecialchars($grupo['titulo']) ?>">
                        <a class="nav-link dropdown-toggle no-arrow d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark <?= $grupoActivo ? 'active-nav-item fw-bold' : '' ?>"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="<?= $grupo['icono'] ?> fs-5 icono <?= $grupo['color'] ?? 'text-info' ?>"></i>
                            <span class="text-nowrap acceso"><?= $grupo['titulo'] ?></span>
                            <i class="bi bi-chevron-down ms-1 icono" style="font-size: 0.7rem;"></i>
                        </a>

                        <ul class="dropdown-menu shadow-lg border p-2 rounded-3">
                            <?php foreach ($submodulosPermitidos as $m): ?>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 px-3 text-dark <?= $m['active'] ? 'active shadow-sm' : '' ?>"
                                        href="<?= $m['url'] ?>">
                                        <i class="<?= $m['icon'] ?> fs-6 <?= $m['class'] ?? $grupo['color'] ?? '' ?>"></i>
                                        <span><?= $m['label'] ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                <?php endforeach; ?>

                <!-- BOTÓN "MÁS" -->
                <li class="nav-item dropdown d-none" id="dropdownMasModulos">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2 px-3 py-2 rounded-3 text-dark bg-body-secondary bg-opacity-25"
                        href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots fs-5 text-warning"></i>
                        <span>Más</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-start shadow-lg border p-2 rounded-3"
                        id="contenedorMasModulos" style="min-width: 240px; max-height: 80vh; overflow-y: auto;">
                    </ul>
                </li>
            </ul>
        </div>

        <!-- CONTROLES DERECHOS -->
        <div class="d-flex align-items-center gap-2 gap-md-3">

            <div class="d-flex align-items-center rounded-pill p-1 shadow-sm
                bg-white bg-opacity-25 border border-white border-opacity-50
                bg-md-white bg-opacity-md-25
                text-body-emphasis">

                <!-- SOPORTE -->
                <a href="https://wa.me/525523789029?text=Hola,%20necesito%20ayuda%20o%20reportar%20un%20problema%20con%20el%20sistema."
                    target="_blank"
                    class="btn btn-sm btn-link d-flex align-items-center gap-2 px-3 py-1 rounded-pill shadow-none border-0 bg-transparent text-success fw-semibold">
                    <i class="bi bi-whatsapp fs-6"></i>
                    <span class="small d-none d-lg-inline">Soporte / Ayuda</span>
                </a>

                <div class="vr opacity-50 mx-1"></div>

                <!-- TEMA -->
                <button type="button"
                    class="btn btn-sm btn-link text-decoration-none d-flex align-items-center gap-2 px-3 py-1 rounded-pill shadow-none border-0 bg-transparent text-body-emphasis"
                    id="btnThemeToggle" onclick="alternarModoOscuro()">
                    <i class="bi bi-moon-stars-fill fs-6" id="themeIcon"></i>
                    <span class="small d-none d-lg-inline" id="themeLabel">Tema</span>
                </button>

                <div class="vr opacity-50 mx-1"></div>

                <!-- NOTIFICACIONES -->
                <div class="dropdown">
                    <!-- data-bs-auto-close="outside": el menú no se cierra al hacer clic dentro (necesario para los checks) -->
                    <button
                        class="btn btn-sm btn-link text-decoration-none position-relative px-3 py-1 rounded-pill shadow-none border-0 bg-transparent text-body-emphasis"
                        type="button" id="btnNotif" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        aria-expanded="false">
                        <i class="bi bi-bell fs-6"></i>
                        <span id="notif-badge"
                            class="position-absolute top-25 start-75 translate-middle badge rounded-pill bg-danger d-none"
                            style="font-size: 0.6rem;">0</span>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg mt-2 rounded-4 p-0 overflow-hidden"
                        id="menuNotif" style="width: 340px; max-width: 90vw; max-height: 480px; overflow-y: auto;">

                        <!-- Encabezado con engranaje -->
                        <li
                            class="p-3 border-bottom bg-body-tertiary d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold text-body small">
                                <i class="bi bi-bell-fill text-primary me-2"></i>Notificaciones
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill"
                                    style="font-size: 0.7rem;">Alertas</span>
                                <button type="button" id="btnConfigNotif"
                                    class="btn btn-sm btn-light rounded-circle border shadow-sm p-0 d-flex align-items-center justify-content-center"
                                    style="width:28px;height:28px;" title="Configurar notificaciones">
                                    <i class="bi bi-gear-fill small"></i>
                                </button>
                            </div>
                        </li>

                        <!-- Vista: lista de notificaciones -->
                        <li id="lista-notificaciones">
                            <div class="p-3 text-center text-body-secondary small">Sin notificaciones</div>
                        </li>

                        <!-- Vista: configuración (se llena por JS) -->
                        <li id="panelConfigNotif" class="d-none p-3">
                            <div class="fw-bold small mb-2 text-body">
                                <i class="bi bi-sliders me-1"></i> Elige qué notificaciones recibir
                            </div>

                            <label
                                class="notif-config-item d-flex align-items-center gap-2 w-100 border-bottom pb-2 mb-2">
                                <input type="checkbox" class="form-check-input m-0" id="chkNotifTodas">
                                <span class="small fw-semibold">Seleccionar todas</span>
                            </label>

                            <div id="listaChecksNotif" class="d-flex flex-column gap-1"></div>

                            <div class="d-flex justify-content-between gap-2 mt-3">
                                <button type="button" id="btnCancelarConfigNotif"
                                    class="btn btn-sm btn-outline-secondary flex-fill">
                                    <i class="bi bi-x-lg"></i> Cancelar
                                </button>
                                <button type="button" id="btnGuardarConfigNotif"
                                    class="btn btn-sm btn-success flex-fill">
                                    <i class="bi bi-save-fill"></i> Guardar
                                </button>
                            </div>
                            <div class="text-body-secondary mt-2" style="font-size: 0.68rem;">
                                Se guarda solo en este equipo y navegador.
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="vr opacity-50 mx-1"></div>

                <!-- USUARIO -->
                <div class="dropdown">
                    <button
                        class="btn user-dropdown-btn d-flex align-items-center gap-2 p-1 pe-3 rounded-pill shadow-sm border-0 bg-transparent text-body-emphasis"
                        type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">

                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0 bg-primary text-white"
                            style="width:34px;height:34px;">
                            <i class="bi bi-person-fill"></i>
                        </div>

                        <div class="text-center flex-grow-1 d-none d-md-block me-1">
                            <span class="d-block lh-1 small fw-semibold text-body-emphasis text-truncate"
                                style="max-width: 120px;">
                                <?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?>
                            </span>
                        </div>

                        <i class="bi bi-chevron-down flex-shrink-0 text-body-emphasis"></i>
                    </button>

                    <ul class="dropdown-menu dropdown-menu-end shadow-lg mt-2 rounded-3" style="min-width: 200px;">
                        <li class="px-3 py-2 border-bottom">
                            <p class="mb-0 small text-body-secondary">Sesión activa</p>
                            <p class="mb-0 fw-bold text-body-emphasis text-truncate" style="max-width: 170px;">
                                <?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?>
                            </p>
                        </li>
                        <li>
                            <a class="dropdown-item text-danger d-flex align-items-center gap-2 py-2 mt-1 rounded-2"
                                href="/myvet/logout.php">
                                <i class="bi bi-box-arrow-right"></i>
                                <span>Cerrar Sesión</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>
            <!-- FIN CONTENEDOR DERECHO -->

        </div>

    </div>
</nav>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

<div class="modal fade" id="modalConfirmarCancelacion" tabindex="-1" aria-labelledby="modalConfirmarCancelacionLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalConfirmarCancelacionLabel">Confirmar Cancelación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="modalTextoDetalle" class="fw-semibold mb-2"></p>
                <p id="modalTextoSub" class="text-muted small"></p>
                <div id="wrapperMotivoSinPago" class="d-none mt-3">
                    <label class="form-label small fw-bold">Motivo de la cancelación:</label>
                    <input type="text" id="inputMotivoSinPago" class="form-field form-control"
                        placeholder="Escriba el motivo...">
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i> Regresar
                </button>
                <div id="contenedorBotonesAccion" class="d-flex gap-2"></div>
            </div>
        </div>
    </div>
</div>

<script>
    const usuario = <?= intval($_SESSION['rol'] ?? 0) ?>;
    const esAdminNotif = usuario <= 2;
    const TOAST_DURATION = 6000; // ms (antes 500, desaparecía casi al instante)

    /* ==========================================================================
       UTILIDADES
       ========================================================================== */
    function esc(valor) {
        return String(valor ?? '').replace(/[&<>"']/g, c => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[c]));
    }

    function mostrarToast({ texto, style = {}, className = '', onClick = null, close = true }) {
        if (typeof Toastify !== 'function') return;
        Toastify({
            text: texto,
            duration: TOAST_DURATION,
            close: close,
            gravity: 'top',
            position: 'right',
            stopOnFocus: true,
            className: className,
            style: Object.assign({ borderRadius: '14px', padding: '16px 20px' }, style),
            onClick: onClick || function () { }
        }).showToast();
    }

    /* ==========================================================================
       PREFERENCIAS DE NOTIFICACIONES (localStorage)
       ========================================================================== */
    const NOTIF_STORAGE_KEY = 'myvet_notif_prefs_<?= htmlspecialchars((string) $idUsuarioPrefs, ENT_QUOTES) ?>';

    // Catálogo de tipos de notificación.
    // almacen / toast = llaves internas de los objetos de más abajo
    const NOTIF_TIPOS = [
        { id: 'traspasos', label: 'Traspasos recibidos', icon: 'bi-box-seam-fill', color: 'text-success', soloAdmin: false, almacen: 'traspasos', toast: 'traspaso' },
        { id: 'cancelacionesRecientes', label: 'Avisos de ventas eliminadas', icon: 'bi-trash3-fill', color: 'text-danger', soloAdmin: false, almacen: null, toast: null },
        { id: 'cancelaciones', label: 'Solicitudes de cancelación', icon: 'bi-x-octagon-fill', color: 'text-danger', soloAdmin: true, almacen: 'cancelaciones', toast: 'cancelacion' },
        { id: 'mantenimientos', label: 'Próximos mantenimientos', icon: 'bi-tools', color: 'text-warning', soloAdmin: true, almacen: 'mantenimientos', toast: 'mantenimiento' },
        { id: 'verificaciones', label: 'Próximas verificaciones', icon: 'bi-clipboard-check-fill', color: 'text-primary', soloAdmin: true, almacen: 'verificaciones', toast: 'verificacion' }
    ];

    const tiposVisibles = () => NOTIF_TIPOS.filter(t => !t.soloAdmin || esAdminNotif);

    function cargarPreferenciasNotif() {
        const defaults = {};
        NOTIF_TIPOS.forEach(t => defaults[t.id] = true);
        try {
            const guardado = JSON.parse(localStorage.getItem(NOTIF_STORAGE_KEY) || '{}');
            return Object.assign(defaults, guardado);
        } catch (e) {
            console.warn('No se pudieron leer las preferencias de notificaciones:', e);
            return defaults;
        }
    }

    let prefsNotif = cargarPreferenciasNotif();

    function notifActiva(tipo) {
        return prefsNotif[tipo] !== false;
    }

    /* ==========================================================================
       ALMACÉN GLOBAL Y ESTADO DE TOASTS
       ========================================================================== */
    const almacenNotificaciones = {
        mantenimientos: [],
        cancelaciones: [],
        traspasos: [],
        verificaciones: []
    };

    const estadoToasts = {
        verificacion: { primeraCarga: true, ultimoConteo: 0 },
        mantenimiento: { primeraCarga: true, ultimoConteo: 0 },
        cancelacion: { primeraCarga: true, ultimoConteo: 0 },
        traspaso: { primeraCarga: true, ultimoConteo: 0 }
    };

    // Datos de solicitudes pendientes (evita pasar textos con comillas por onclick)
    const cancelacionesPendientes = {};
    let cancelacionActual = { idVenta: 0, id: 0, razon: '' };

    /* ==========================================================================
       RENDERIZADOR CENTRALIZADO
       ========================================================================== */
    function renderizarListaNotificaciones() {
        const lista = document.getElementById('lista-notificaciones');
        const badge = document.getElementById('notif-badge');

        const todosLosHTML = [
            ...(notifActiva('traspasos') ? almacenNotificaciones.traspasos : []),
            ...(notifActiva('cancelaciones') ? almacenNotificaciones.cancelaciones : []),
            ...(notifActiva('mantenimientos') ? almacenNotificaciones.mantenimientos : []),
            ...(notifActiva('verificaciones') ? almacenNotificaciones.verificaciones : [])
        ];

        const total = todosLosHTML.length;

        if (badge) {
            if (total > 0) {
                badge.innerText = total;
                badge.classList.remove('d-none');
            } else {
                badge.classList.add('d-none');
            }
        }

        if (lista) {
            if (total === 0) {
                const hayActivas = tiposVisibles().some(t => notifActiva(t.id));
                lista.innerHTML = hayActivas
                    ? '<div class="p-4 text-center text-body-secondary small">Sin notificaciones pendientes</div>'
                    : '<div class="p-4 text-center text-body-secondary small"><i class="bi bi-bell-slash fs-4 d-block mb-1"></i>Tienes todas las notificaciones desactivadas</div>';
            } else {
                lista.innerHTML = todosLosHTML.join('');
            }
        }
    }

    /* ==========================================================================
       PANEL DE CONFIGURACIÓN DE NOTIFICACIONES
       ========================================================================== */
    function construirPanelConfigNotif() {
        const cont = document.getElementById('listaChecksNotif');
        if (!cont) return;

        cont.innerHTML = tiposVisibles().map(t => `
            <label class="notif-config-item d-flex align-items-center gap-2 w-100">
                <input type="checkbox" class="form-check-input m-0 chk-notif-tipo" id="chkNotif_${t.id}" data-tipo="${t.id}">
                <i class="bi ${t.icon} ${t.color}"></i>
                <span class="small">${esc(t.label)}</span>
            </label>
        `).join('');

        cont.querySelectorAll('.chk-notif-tipo').forEach(chk => {
            chk.addEventListener('change', sincronizarCheckTodas);
        });

        const chkTodas = document.getElementById('chkNotifTodas');
        if (chkTodas) {
            chkTodas.addEventListener('change', () => {
                cont.querySelectorAll('.chk-notif-tipo').forEach(c => c.checked = chkTodas.checked);
                chkTodas.indeterminate = false;
            });
        }
    }

    function sincronizarCheckTodas() {
        const checks = Array.from(document.querySelectorAll('.chk-notif-tipo'));
        const chkTodas = document.getElementById('chkNotifTodas');
        if (!chkTodas || checks.length === 0) return;
        const marcados = checks.filter(c => c.checked).length;
        chkTodas.checked = marcados === checks.length;
        chkTodas.indeterminate = marcados > 0 && marcados < checks.length;
    }

    function cargarChecksDesdePrefs() {
        document.querySelectorAll('.chk-notif-tipo').forEach(chk => {
            chk.checked = notifActiva(chk.dataset.tipo);
        });
        sincronizarCheckTodas();
    }

    function mostrarPanelConfig(mostrar) {
        const panel = document.getElementById('panelConfigNotif');
        const lista = document.getElementById('lista-notificaciones');
        if (!panel || !lista) return;

        if (mostrar) {
            cargarChecksDesdePrefs();
            panel.classList.remove('d-none');
            lista.classList.add('d-none');
        } else {
            panel.classList.add('d-none');
            lista.classList.remove('d-none');
        }
    }

    function guardarPreferenciasNotif() {
        const anteriores = Object.assign({}, prefsNotif);
        const nuevas = Object.assign({}, prefsNotif);

        document.querySelectorAll('.chk-notif-tipo').forEach(chk => {
            nuevas[chk.dataset.tipo] = chk.checked;
        });

        try {
            localStorage.setItem(NOTIF_STORAGE_KEY, JSON.stringify(nuevas));
        } catch (e) {
            console.error('Error guardando preferencias:', e);
            mostrarToast({
                texto: '❌ No se pudieron guardar las preferencias en este equipo',
                style: { background: '#dc3545', color: '#fff' }
            });
            return;
        }

        prefsNotif = nuevas;

        NOTIF_TIPOS.forEach(t => {
            const antes = anteriores[t.id] !== false;
            const ahora = prefsNotif[t.id] !== false;

            // Se desactivó: limpiar lo acumulado
            if (antes && !ahora && t.almacen) {
                almacenNotificaciones[t.almacen] = [];
            }
            // Se activó: que vuelva a avisar con toast en la siguiente consulta
            if (!antes && ahora && t.toast) {
                estadoToasts[t.toast].primeraCarga = true;
                estadoToasts[t.toast].ultimoConteo = 0;
            }
        });

        renderizarListaNotificaciones();
        mostrarPanelConfig(false);

        mostrarToast({
            texto: '✅ Preferencias de notificaciones guardadas',
            style: { background: '#198754', color: '#fff', fontWeight: '600' }
        });

        // Refrescar de inmediato lo que se acaba de activar
        mantenimientoSistema();
    }

    /* ==========================================================================
       CONSULTAS AL BACKEND (cada una respeta las preferencias)
       ========================================================================== */
    function mantenimientoSistema() {
        if (notifActiva('cancelacionesRecientes')) verificarCancelacionesRecientes();
        if (notifActiva('traspasos')) verificarNotificaciones();

        if (esAdminNotif) {
            if (notifActiva('mantenimientos')) verificarMantenimientos();
            if (notifActiva('cancelaciones')) verificarSolicitudesCancelacion();
            if (notifActiva('verificaciones')) verificarVerificaciones();
        }
    }

    /* ---------- Cancelaciones recientes (aviso tipo toast, 5 min) ---------- */
    const idsCancelacionesNotificadas = new Set();

    function verificarCancelacionesRecientes() {
        fetch('/myvet/app/controllers/ventasHistorialController.php?action=obtenerCancelacionesRecientes')
            .then(res => res.json())
            .then(res => {
                if (res.status === 'success' && Array.isArray(res.data) && res.data.length > 0) {
                    res.data.forEach(item => {
                        if (!idsCancelacionesNotificadas.has(item.id)) {
                            idsCancelacionesNotificadas.add(item.id);

                            mostrarToast({
                                texto: `🗑️ VENTA ELIMINADA\nSe canceló la venta #${item.id_venta}\nMotivo: ${item.razon || 'Sin motivo especificado'}`,
                                style: {
                                    background: '#dc3545', color: '#ffffff', borderRadius: '12px',
                                    fontWeight: '600', padding: '14px 18px',
                                    boxShadow: '0 4px 12px rgba(0,0,0,0.15)'
                                }
                            });

                            if (typeof getVentas === 'function') getVentas();
                        }
                    });
                }
            })
            .catch(err => console.error('Error cancelaciones recientes:', err));
    }

    /* ---------- Solicitudes de cancelación pendientes ---------- */
    function verificarSolicitudesCancelacion() {
        fetch('/myvet/app/controllers/ventasHistorialController.php?action=obtenerSolicitudesPendientes')
            .then(res => res.json())
            .then(res => {
                if (!notifActiva('cancelaciones')) return; // pudo desactivarse mientras llegaba la respuesta

                const items = res.data || res.items || [];
                const cantidad = items.length;
                const estado = estadoToasts.cancelacion;

                if (cantidad > 0 && (estado.primeraCarga || cantidad > estado.ultimoConteo)) {
                    const u = items[0] || {};
                    mostrarToast({
                        texto: `⚠️ CANCELACIÓN SOLICITADA\nVenta #${u.id_venta || ''}\nMotivo: ${u.razon || 'Sin motivo'}`,
                        className: 'toast-cancelacion toast-cancel-close',
                        style: { background: '#ffffff', color: '#000' },
                        onClick: () => window.location.href = '/myvet/ventashistorial'
                    });
                    estado.primeraCarga = false;
                }
                estado.ultimoConteo = cantidad;

                // Guardar los datos para usarlos por id (sin pasar texto por onclick)
                Object.keys(cancelacionesPendientes).forEach(k => delete cancelacionesPendientes[k]);
                items.forEach(item => cancelacionesPendientes[item.id] = item);

                almacenNotificaciones.cancelaciones = items.map(item => `
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom bg-body-tertiary hover-notif">
                    <div style="flex: 1; line-height: 1.4;">
                        <b class="text-danger d-block small text-uppercase">Venta #${esc(item.id_venta)}</b>
                        <b class="d-block text-body-secondary" style="font-size: 0.75rem;">Motivo: ${esc(item.razon || 'Sin especificación')}</b>
                        <div class="mt-1"><small class="text-body-tertiary" style="font-size: 0.70rem;">Por: ${esc(item.usuario_nombre || 'Usuario')}</small></div>
                    </div>
                    <div class="d-flex gap-1 ms-2">
                        <button onclick="aceptarCancelacionPorId(${Number(item.id)})" class="btn btn-success btn-sm rounded-circle shadow-sm" style="width:32px; height:32px;" title="Aceptar"><i class="bi bi-check-lg"></i></button>
                        <button onclick="procesarEliminarCancelacion(${Number(item.id)})" class="btn btn-danger btn-sm rounded-circle shadow-sm" style="width:32px; height:32px;" title="Eliminar"><i class="bi bi-trash"></i></button>
                    </div>
                </div>`);

                renderizarListaNotificaciones();
            })
            .catch(err => console.error('Error cancelaciones:', err));
    }

    /* ---------- Traspasos ---------- */
    function verificarNotificaciones() {
        fetch('/myvet/app/backend/movimientos/get_notificaciones_traspaso.php?t=' + Date.now())
            .then(res => res.json())
            .then(data => {
                if (!notifActiva('traspasos')) return;

                const items = data.items || [];
                const cantidad = parseInt(data.cantidad) || 0;
                const estado = estadoToasts.traspaso;

                if (cantidad > 0 && (estado.primeraCarga || cantidad > estado.ultimoConteo)) {
                    const u = items[0] || {};
                    mostrarToast({
                        texto: `📦 TRASPASO RECIBIDO\n${u.emisor} envió ${u.cantidad_texto || u.cantidad} de ${u.producto}`,
                        className: 'toast-traspaso toast-red-close',
                        style: { background: '#ffffff', color: '#000' },
                        onClick: () => window.location.href = '/myvet/almacenes'
                    });
                    estado.primeraCarga = false;
                }
                estado.ultimoConteo = cantidad;

                almacenNotificaciones.traspasos = items.map(item => `
                <div class="d-flex align-items-center justify-content-between p-3 border-bottom bg-body hover-notif">
                    <div style="flex: 1; line-height: 1.4;">
                        <b class="d-block small text-uppercase text-success">${esc(item.producto)}</b>
                        <b class="d-block text-success" style="font-size: 0.75rem;">De: ${esc(item.emisor)}</b>
                        <div class="mt-1"><b class="d-block small text-uppercase text-success">${esc(item.cantidad_texto || (item.cantidad + ' PZA'))}</b></div>
                    </div>
                    <button onclick="procesarRecepcionRapida(${Number(item.id)})" class="btn btn-success btn-sm rounded-circle shadow-sm" style="width:32px; height:32px;"><i class="bi bi-check-lg"></i></button>
                </div>`);

                renderizarListaNotificaciones();
            })
            .catch(err => console.error('Error traspasos:', err));
    }

    /* ---------- Mantenimientos ---------- */
    function verificarMantenimientos() {
        fetch('/myvet/app/controllers/mantenimientosController.php?action=listarProximoMantenimiento')
            .then(r => r.json())
            .then(data => {
                if (!notifActiva('mantenimientos')) return;

                const items = Array.isArray(data) ? data : [];
                const cantidad = items.length;
                const estado = estadoToasts.mantenimiento;

                if (cantidad > 0 && (estado.primeraCarga || cantidad > estado.ultimoConteo)) {
                    const item = items[0];
                    mostrarToast({
                        texto: `🚗 PRÓXIMO MANTENIMIENTO\n${item.estado}\n\n${item.vehiculo} ${item.placas}`,
                        style: { background: '#ffffff', color: '#111', borderLeft: '5px solid #ffc107', borderRadius: '15px', padding: '18px' },
                        onClick: () => window.location.href = '/myvet/mantenimientos'
                    });
                    estado.primeraCarga = false;
                }
                estado.ultimoConteo = cantidad;

                almacenNotificaciones.mantenimientos = items.map(item => {
                    const dias = parseInt(item.dias_restantes);
                    const color = dias <= 0 ? 'danger' : (dias <= 3 ? 'warning' : 'success');
                    return `
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom hover-notif">
                        <div>
                            <div class="small"><b>${esc(item.estado)}</b></div>
                            <div class="fw-bold text-${color}">Vehículo: ${esc(item.vehiculo)}</div>
                            <div class="small text-secondary">${esc(item.placas)}</div>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-circle" onclick="window.location='/myvet/mantenimientos'">
                            <i class="bi bi-arrow-right text-danger"></i>
                        </button>
                    </div>`;
                });

                renderizarListaNotificaciones();
            })
            .catch(err => console.error('Error mantenimientos:', err));
    }

    /* ---------- Verificaciones (ahora SÍ entran a la lista unificada) ---------- */
    function verificarVerificaciones() {
        fetch('/myvet/app/controllers/verificacionesController.php?action=listarProximaVerificacion')
            .then(r => r.json())
            .then(data => {
                if (!notifActiva('verificaciones')) return;

                const items = Array.isArray(data) ? data : [];
                const cantidad = items.length;
                const estado = estadoToasts.verificacion;

                const badgeVerif = document.getElementById('badge-verificaciones');
                if (badgeVerif) {
                    badgeVerif.innerText = cantidad;
                    badgeVerif.classList.toggle('d-none', cantidad === 0);
                }

                if (cantidad > 0 && (estado.primeraCarga || cantidad > estado.ultimoConteo)) {
                    const item = items[0];
                    mostrarToast({
                        texto: `📋 PRÓXIMA VERIFICACIÓN\n${item.estado}\n\n${item.vehiculo} - ${item.placas}`,
                        style: { background: '#fff', color: '#111', borderLeft: '5px solid #0d6efd', borderRadius: '15px', padding: '18px' },
                        onClick: () => window.location.href = '/myvet/verificaciones'
                    });
                    estado.primeraCarga = false;
                }
                estado.ultimoConteo = cantidad;

                const construirItem = item => {
                    const dias = parseInt(item.dias_restantes);
                    const color = dias <= 0 ? 'danger' : (dias <= 3 ? 'warning' : 'success');
                    return `
                    <div class="d-flex justify-content-between align-items-center p-3 border-bottom hover-notif">
                        <div>
                            <div class="small fw-bold">${esc(item.estado)}</div>
                            <div class="fw-bold text-${color}">Vehículo: ${esc(item.vehiculo)}</div>
                            <div class="small text-secondary">Placas: ${esc(item.placas)}</div>
                        </div>
                        <button class="btn btn-outline-primary btn-sm rounded-circle" onclick="window.location='/myvet/verificaciones'">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>`;
                };

                almacenNotificaciones.verificaciones = items.map(construirItem);

                // Compatibilidad: si alguna pantalla tiene su propio contenedor, también se llena
                const listaVerif = document.getElementById('lista-verificaciones');
                if (listaVerif) {
                    listaVerif.innerHTML = cantidad === 0
                        ? '<div class="p-4 text-center text-body-secondary">No hay verificaciones próximas.</div>'
                        : items.map(construirItem).join('');
                }

                renderizarListaNotificaciones();
            })
            .catch(err => console.error('Error verificaciones:', err));
    }

    /* ---------- Ventas eliminadas globales (opcional, usa la misma preferencia) ---------- */
    let ultimoIdVentaEliminadaNotificada = 0;

    function verificarVentasEliminadasGlobales() {
        if (!notifActiva('cancelacionesRecientes')) return;

        fetch('/myvet/app/controllers/ventasHistorialController.php?action=obtenerUltimaVentaEliminada')
            .then(res => res.json())
            .then(data => {
                if (data && data.id_venta && data.id_venta !== ultimoIdVentaEliminadaNotificada) {
                    mostrarToast({
                        texto: `🚨 ATENCIÓN GLOBAL\nSe ha cancelado/eliminado la Venta #${data.folio || data.id_venta}`,
                        style: { background: '#dc3545', color: '#ffffff', borderRadius: '12px', fontWeight: '600', padding: '16px' }
                    });
                    ultimoIdVentaEliminadaNotificada = data.id_venta;
                    if (typeof getVentas === 'function') getVentas();
                }
            })
            .catch(err => console.error('Error al consultar ventas eliminadas:', err));
    }

    /* ==========================================================================
       HANDLERS Y ESTILOS AUXILIARES
       ========================================================================== */
    function inyectarEstilosToast() {
        if (!document.getElementById('style-toast-custom')) {
            const style = document.createElement('style');
            style.id = 'style-toast-custom';
            style.innerHTML = `
            .toast-close { opacity: 1 !important; font-weight: bold; font-size: 20px; margin-left: 10px; }
            .toast-red-close .toast-close { color: #ff0000 !important; }
            .toast-cancel-close .toast-close { color: #dc3545 !important; }
        `;
            document.head.appendChild(style);
        }
    }

    // Wrapper que toma los datos del almacén por id
    function aceptarCancelacionPorId(id) {
        const item = cancelacionesPendientes[id];
        if (!item) return;
        procesarAceptarCancelacion(item.idVenta, item.id, item.pagado, item.venta_total, item.folio, item.razon);
    }

    function procesarAceptarCancelacion(idVenta, id, pagado, total, folio, razon) {
        const montoPagado = parseFloat(pagado) || 0;
        const modalElem = document.getElementById('modalConfirmarCancelacion');
        const modalBs = bootstrap.Modal.getOrCreateInstance(modalElem);

        const textoDetalle = document.getElementById('modalTextoDetalle');
        const textoSub = document.getElementById('modalTextoSub');
        const wrapperMotivo = document.getElementById('wrapperMotivoSinPago');
        const contenedorBotones = document.getElementById('contenedorBotonesAccion');

        cancelacionActual = { idVenta: idVenta, id: id, razon: razon || '' };

        textoDetalle.textContent = `¿Aceptar y Cancelar Venta ${folio || '#' + idVenta}?`;

        if (montoPagado > 0) {
            textoSub.textContent = `Motivo reportado: "${razon}". Selecciona si deseas reintegrar el dinero al saldo del cliente o solo anular la venta.`;
            wrapperMotivo.classList.add('d-none');

            contenedorBotones.innerHTML = `
            <button class="btn btn-danger" onclick="ejecutarCancelacionEncadenada(cancelacionActual.idVenta, cancelacionActual.id, false, cancelacionActual.razon)">
                <i class="bi bi-x-circle"></i> Sin Saldo
            </button>
            <button class="btn btn-success" onclick="ejecutarCancelacionEncadenada(cancelacionActual.idVenta, cancelacionActual.id, true, cancelacionActual.razon)">
                <i class="bi bi-cash-stack"></i> Con Saldo a Favor
            </button>
        `;
        } else {
            textoSub.textContent = 'Esta venta no tiene pagos registrados. Se procederá a cancelarla sin saldo.';
            wrapperMotivo.classList.remove('d-none');
            document.getElementById('inputMotivoSinPago').value = razon || '';

            contenedorBotones.innerHTML = `
            <button class="btn btn-danger" onclick="confirmarSinPago(cancelacionActual.idVenta, cancelacionActual.id)">
                <i class="bi bi-check-lg"></i> Sí, cancelar venta
            </button>
        `;
        }

        modalBs.show();
    }

    function confirmarSinPago(idVenta, id) {
        const motivoInput = document.getElementById('inputMotivoSinPago').value.trim();
        if (!motivoInput) {
            alert('¡El motivo es obligatorio!');
            return;
        }
        ejecutarCancelacionEncadenada(idVenta, id, false, motivoInput);
    }

    async function ejecutarCancelacionEncadenada(idVenta, id, conSaldo, motivo) {
        const modalElem = document.getElementById('modalConfirmarCancelacion');
        const modalBs = bootstrap.Modal.getInstance(modalElem);
        if (modalBs) modalBs.hide();

        const esOscuro = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const esModoOscuroObj = {
            background: esOscuro ? '#1e293b' : '#ffffff',
            color: esOscuro ? '#f8fafc' : '#1e2022'
        };

        Swal.fire({
            title: 'Procesando cancelación...',
            text: 'Por favor espere...',
            didOpen: () => Swal.showLoading(),
            allowOutsideClick: false,
            ...esModoOscuroObj
        });

        try {
            // 1. Aceptar solicitud
            const formData = new FormData();
            formData.append('id', id);

            const respSolicitud = await fetch('/myvet/app/controllers/ventasHistorialController.php?action=aceptarSolicitudCancelacion', {
                method: 'POST',
                body: formData
            });
            const dataSolicitud = await respSolicitud.json();

            if (dataSolicitud.status !== 'success' && !dataSolicitud.success) {
                Swal.fire({ icon: 'error', title: 'Error', text: dataSolicitud.message || 'Error al aceptar solicitud.', ...esModoOscuroObj });
                return;
            }

            // 2. Anular / Reintegrar
            const accion = conSaldo ? 'cancelarVenta' : 'cancelarVentaSinSaldo';
            const urlController = typeof URL_CONTROLLER !== 'undefined' ? URL_CONTROLLER : '/myvet/app/controllers/ventasHistorialController.php';

            const respCancelacion = await fetch(`${urlController}?action=${accion}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id_venta: idVenta, motivo: motivo })
            });
            const resCancelacion = await respCancelacion.json();

            if (resCancelacion.status === 'success' || resCancelacion.success) {
                await Swal.fire({
                    title: '¡Venta Cancelada!',
                    text: resCancelacion.message || 'Procesado correctamente.',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false,
                    ...esModoOscuroObj
                });

                if (typeof verificarSolicitudesCancelacion === 'function') verificarSolicitudesCancelacion();
                if (typeof getVentas === 'function') getVentas();
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: resCancelacion.message, ...esModoOscuroObj });
            }

        } catch (error) {
            console.error('Error:', error);
            Swal.fire({ icon: 'error', title: 'Error de conexión', text: 'No se pudo conectar con el servidor.', ...esModoOscuroObj });
        }
    }

    async function procesarEliminarCancelacion(id) {
        const esOscuro = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const confirm = await Swal.fire({
            title: '¿Eliminar solicitud?',
            text: 'Esta acción borrará físicamente el registro.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#dc3545',
            background: esOscuro ? '#1e293b' : '#ffffff',
            color: esOscuro ? '#f8fafc' : '#1e2022'
        });

        if (!confirm.isConfirmed) return;

        const formData = new FormData();
        formData.append('id', id);

        try {
            const response = await fetch('/myvet/app/controllers/ventasHistorialController.php?action=eliminarSolicitudCancelacion', { method: 'POST', body: formData });
            const data = await response.json();
            if (data.status === 'success') verificarSolicitudesCancelacion();
            else Swal.fire({ icon: 'error', title: 'Error', text: data.message });
        } catch (err) { console.error(err); }
    }

    window.procesarRecepcionRapida = function (id) {
        if (!confirm('¿Confirmar recepción de material?')) return;
        const formData = new FormData();
        formData.append('id', id);

        fetch('/myvet/app/controllers/traspasosController.php?action=recibirTraspaso', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if (data.success || data.status === 'success') location.reload();
                else alert('Error: ' + (data.message || 'No se pudo procesar'));
            })
            .catch(err => console.error(err));
    };
</script>

<script>
    /* ==========================================================================
       TEMA (se aplica lo antes posible para evitar parpadeo)
       ========================================================================== */
    (function () {
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-bs-theme', savedTheme);
    })();

    function actualizarBotonTema(tema) {
        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');
        if (!icon || !label) return;

        if (tema === 'dark') {
            icon.className = 'bi bi-sun-fill fs-6 text-warning';
            label.textContent = 'Modo Claro';
        } else {
            icon.className = 'bi bi-moon-stars-fill fs-6';
            label.textContent = 'Modo Oscuro';
        }
    }

    function alternarModoOscuro() {
        const html = document.documentElement;
        const nuevoTema = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';

        html.setAttribute('data-bs-theme', nuevoTema);
        localStorage.setItem('theme', nuevoTema);

        actualizarBotonTema(nuevoTema);
        if (typeof seleccionarFondoInicio === 'function') {
            seleccionarFondoInicio();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {

        inyectarEstilosToast();
        actualizarBotonTema(document.documentElement.getAttribute('data-bs-theme'));

        /* ---------- Sidebar (solo si existe en la página) ---------- */
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        if (sidebar) {
            let overlay = document.querySelector('.sidebar-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.className = 'sidebar-overlay';
                document.body.appendChild(overlay);
            }

            if (window.innerWidth <= 992) {
                sidebar.classList.remove('show');
                overlay.classList.remove('active');
            } else {
                sidebar.classList.add('hidden');
                document.body.classList.add('sidebar-hidden');
            }

            if (toggleBtn) {
                toggleBtn.addEventListener('click', (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    if (window.innerWidth <= 992) {
                        sidebar.classList.toggle('show');
                        overlay.classList.toggle('active');
                    } else {
                        sidebar.classList.toggle('hidden');
                        document.body.classList.toggle('sidebar-hidden');
                    }
                });
            }
        }

        /* ---------- Panel de configuración de notificaciones ---------- */
        // Nota: ya NO hay handler manual de click en btnNotif; Bootstrap abre/cierra
        // el dropdown (antes había doble control que causaba conflictos).
        construirPanelConfigNotif();

        const btnConfig = document.getElementById('btnConfigNotif');
        const btnGuardar = document.getElementById('btnGuardarConfigNotif');
        const btnCancelar = document.getElementById('btnCancelarConfigNotif');
        const menuNotif = document.getElementById('menuNotif');

        if (btnConfig) {
            btnConfig.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const panel = document.getElementById('panelConfigNotif');
                mostrarPanelConfig(panel.classList.contains('d-none'));
            });
        }
        if (btnGuardar) btnGuardar.addEventListener('click', guardarPreferenciasNotif);
        if (btnCancelar) btnCancelar.addEventListener('click', () => mostrarPanelConfig(false));

        // Al cerrar el dropdown, volver siempre a la vista de lista
        const dropdownNotif = document.getElementById('btnNotif');
        if (dropdownNotif) {
            dropdownNotif.addEventListener('hidden.bs.dropdown', () => mostrarPanelConfig(false));
        }
        if (menuNotif) {
            menuNotif.addEventListener('click', (e) => e.stopPropagation());
        }

        renderizarListaNotificaciones();

        /* ---------- Agrupamiento dinámico del menú ("Más") ---------- */
        const mainList = document.getElementById('mainNavList');
        const masBtnContainer = document.getElementById('dropdownMasModulos');
        const masUl = document.getElementById('contenedorMasModulos');

        let itemWidths = [];
        let isMeasuring = false;

        function guardarAnchosBase() {
            const items = Array.from(document.querySelectorAll('.modulo-item'));
            itemWidths = items.map(item => item.getBoundingClientRect().width || 120);
        }

        function recalcularMenuMasFluid() {
            if (!mainList || !masBtnContainer || !masUl || isMeasuring) return;

            if (window.innerWidth < 992) {
                document.querySelectorAll('.modulo-item').forEach(el => el.classList.remove('modulo-oculto'));
                masBtnContainer.classList.add('d-none');
                masUl.innerHTML = '';
                return;
            }

            if (itemWidths.length === 0) {
                guardarAnchosBase();
            }

            isMeasuring = true;

            requestAnimationFrame(() => {
                const containerWidth = mainList.parentElement.clientWidth;
                const items = Array.from(document.querySelectorAll('.modulo-item'));

                let totalAcumulado = 0;
                let overflowIndex = -1;
                const reservaMas = 100;

                for (let i = 0; i < itemWidths.length; i++) {
                    totalAcumulado += itemWidths[i] + 4;
                    if (totalAcumulado > (containerWidth - reservaMas) && overflowIndex === -1) {
                        overflowIndex = i;
                    }
                }

                if (overflowIndex !== -1) {
                    // Retroceder 1 para garantizar al menos 2 módulos en "Más"
                    if (overflowIndex > 0) {
                        overflowIndex = overflowIndex - 1;
                    }

                    masBtnContainer.classList.remove('d-none');
                    masUl.innerHTML = '';

                    const fragment = document.createDocumentFragment();

                    items.forEach((item, index) => {
                        if (index >= overflowIndex) {
                            item.classList.add('modulo-oculto');

                            const titulo = item.getAttribute('data-titulo') || '';
                            const subitems = item.querySelectorAll('.dropdown-menu li');

                            // El enlace INICIO no tiene submenú: se agrega directo
                            if (subitems.length === 0) {
                                const link = item.querySelector('a');
                                if (link) {
                                    const li = document.createElement('li');
                                    li.innerHTML = `<a class="dropdown-item d-flex align-items-center gap-2 rounded-2 py-2 px-3" href="${link.getAttribute('href')}"><i class="bi-house-heart-fill text-info"></i><span>Inicio</span></a>`;
                                    fragment.appendChild(li);
                                }
                                return;
                            }

                            const headerLi = document.createElement('li');
                            headerLi.className = 'mas-grupo-titulo';
                            headerLi.textContent = titulo;
                            fragment.appendChild(headerLi);

                            subitems.forEach(subLi => fragment.appendChild(subLi.cloneNode(true)));

                            const dividerLi = document.createElement('li');
                            dividerLi.innerHTML = '<hr class="dropdown-divider my-1">';
                            fragment.appendChild(dividerLi);
                        } else {
                            item.classList.remove('modulo-oculto');
                        }
                    });

                    masUl.appendChild(fragment);
                } else {
                    items.forEach(item => item.classList.remove('modulo-oculto'));
                    masBtnContainer.classList.add('d-none');
                    masUl.innerHTML = '';
                }

                isMeasuring = false;
            });
        }

        const resizeObserver = new ResizeObserver(() => recalcularMenuMasFluid());
        if (mainList && mainList.parentElement) {
            resizeObserver.observe(mainList.parentElement);
        }

        // Re-medir cuando terminen de cargar fuentes/iconos (los anchos cambian)


        /* ---------- Polling de notificaciones ---------- */
        mantenimientoSistema();
        setInterval(mantenimientoSistema, 35000);
    });
</script>
<script>
    /* ==========================================================================
       DETECTOR DE CONEXIÓN + BUSCAMINAS OPCIONAL
       Flujo:
         offline  → aviso con borreguito triste + botón "Jugar"
         jugar    → abre buscaminas (puede volver al aviso)
         online   → cierra lo que esté abierto + borreguito feliz
       Sin polling, sin fetch · solo eventos nativos del navegador
       ========================================================================== */
    (function () {

        /* ----------------------------------------------------------------------
           1) BORREGUITO TRISTE (para el aviso de "sin conexión")
           ---------------------------------------------------------------------- */
        const SVG_BORREGUITO_TRISTE = `
   <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="500" height="500">
  <defs>
    <clipPath id="innerCircleClipSad">
      <circle cx="250" cy="250" r="182" />
    </clipPath>

    
    <linearGradient id="skyGradSad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#607B8B" />
      <stop offset="100%" stop-color="#B0C4DE" />
    </linearGradient>

    
    <linearGradient id="waveGradSad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#4A778D" />
      <stop offset="100%" stop-color="#1E3D52" />
    </linearGradient>

    <path id="topTextPathSad" d="M 48,250 A 202,202 0 1,1 452,250" />
    <path id="bottomTextPathSad" d="M 42,250 A 208,208 0 0,0 458,250" />
  </defs>

  
  <circle cx="250" cy="250" r="245" fill="#182B3E" stroke="#FFF8EB" stroke-width="4" />

  
  <path d="M 8,225 Q 35,235 62,225 L 62,310 Q 30,295 15,270 Z" fill="#4A778D" />
  <path d="M 492,225 Q 465,235 438,225 L 438,310 Q 470,295 485,270 Z" fill="#4A778D" />

  
  <circle cx="250" cy="250" r="190" fill="#FFF8EB" />
  <circle cx="250" cy="250" r="184" fill="#182B3E" />

  
  <text fill="#FFF8EB" font-family="&#39;Arial Black&#39;, &#39;Impact&#39;, sans-serif" font-weight="900" font-size="34" letter-spacing="2.5">
    <textPath href="#topTextPathSad" startOffset="50%" text-anchor="middle">
      ¡SE FUE EL INTERNET!
    </textPath>
  </text>

  
  <text fill="#FFF8EB" font-family="&#39;Arial Black&#39;, &#39;Impact&#39;, sans-serif" font-weight="900" font-size="25" letter-spacing="1.5">
    <textPath href="#bottomTextPathSad" startOffset="50%" text-anchor="middle">
      • SIN CONEXIÓN • MODO TRISTE •
    </textPath>
  </text>

  
  <g clip-path="url(#innerCircleClipSad)">
    <rect x="60" y="60" width="380" height="380" fill="url(#skyGradSad)" />

    
    <g transform="translate(155, 82)">
      <path d="M 0,18 Q 25,-2 50,18" fill="none" stroke="#FFF8EB" stroke-width="4" stroke-linecap="round" opacity="0.5" />
      <path d="M 10,27 Q 25,13 40,27" fill="none" stroke="#FFF8EB" stroke-width="4" stroke-linecap="round" opacity="0.5" />
      <circle cx="25" cy="36" r="3.5" fill="#FFF8EB" opacity="0.5" />
      
      <line x1="5" y1="5" x2="45" y2="40" stroke="#E05A47" stroke-width="4.5" stroke-linecap="round" />
    </g>

    
    <path d="M 95,140 Q 110,125 125,133 Q 140,120 155,135 Q 165,135 170,140 Z" fill="#D0DCE5" />
    <path d="M 315,145 Q 335,125 355,135 Q 375,118 395,135 Q 415,132 425,145 Z" fill="#D0DCE5" />

    
    <path d="M 65,260 C 110,235 160,245 205,270 C 260,300 340,305 435,280 L 435,440 L 65,440 Z" fill="url(#waveGradSad)" stroke="#182B3E" stroke-width="4" />

    
    <path d="M 245,260 C 200,265 165,255 148,270 C 138,280 168,295 245,282 Z" fill="#E89A9D" stroke="#182B3E" stroke-width="3.5" />

    
    <path d="M 180,312 C 165,302 140,290 132,298 C 125,304 140,315 152,320 C 135,326 122,336 128,344 C 135,350 162,336 185,330 C 235,355 320,350 365,318 C 395,295 405,245 385,215 C 365,190 325,195 312,222 C 295,260 235,288 180,312 Z" fill="#6C7A86" stroke="#182B3E" stroke-width="4" stroke-linejoin="round" />
    <path d="M 215,334 C 265,348 325,340 362,315 C 380,298 388,270 380,252 C 350,285 285,320 215,334 Z" fill="#95A3AF" />

    
    <path d="M 295,308 C 280,328 268,348 275,353 C 283,358 305,338 318,320" fill="#6C7A86" stroke="#182B3E" stroke-width="4" stroke-linecap="round" />
    <path d="M 365,300 C 378,312 392,324 388,330 C 384,336 366,326 355,315" fill="#6C7A86" stroke="#182B3E" stroke-width="4" stroke-linecap="round" />

    
    
    <line x1="330" y1="210" x2="344" y2="205" stroke="#182B3E" stroke-width="2.5" stroke-linecap="round" />
    <line x1="382" y1="210" x2="368" y2="205" stroke="#182B3E" stroke-width="2.5" stroke-linecap="round" />
    
    <circle cx="338" cy="216" r="4.5" fill="#182B3E" />
    <circle cx="336.5" cy="214.5" r="1.5" fill="#FFFFFF" />
    <circle cx="374" cy="216" r="4.5" fill="#182B3E" />
    <circle cx="372.5" cy="214.5" r="1.5" fill="#FFFFFF" />
    
    <path d="M 332,222 Q 328,230 332,233 Q 336,230 332,222 Z" fill="#76C7EC" />
    <path d="M 380,222 Q 384,230 380,233 Q 376,230 380,222 Z" fill="#76C7EC" />

    
    <ellipse cx="358" cy="225" rx="6.5" ry="4" fill="#182B3E" />
    <path d="M 345,238 Q 358,230 371,238" fill="none" stroke="#182B3E" stroke-width="3" stroke-linecap="round" />
    
    <g stroke="#182B3E" stroke-width="2" stroke-linecap="round">
      <line x1="340" y1="230" x2="326" y2="235" />
      <line x1="340" y1="234" x2="327" y2="241" />
      <line x1="376" y1="230" x2="390" y2="235" />
      <line x1="376" y1="234" x2="389" y2="241" />
    </g>

    
    <path d="M 238,215 C 228,245 235,275 258,285 L 265,295 C 272,298 280,292 276,282 L 295,260 C 305,245 298,220 286,210 Z" fill="#F8B4B7" stroke="#182B3E" stroke-width="3.5" />
    
    <path d="M 248,225 C 242,248 250,268 268,275" fill="none" stroke="#E89A9D" stroke-width="3" stroke-linecap="round" />

    
    <path d="M 255,238 C 272,243 288,245 296,251 C 300,255 294,261 286,258 C 272,253 258,251 250,248" fill="#F8B4B7" stroke="#182B3E" stroke-width="3" stroke-linecap="round" />

    
    <g fill="#E58288" stroke="#182B3E" stroke-width="3" stroke-linejoin="round">
      <path d="M 218,172 C 195,165 180,170 185,180 C 190,186 205,184 215,182" />
      <path d="M 212,185 C 185,188 174,195 182,202 C 190,206 202,198 212,195" />
      <path d="M 215,198 C 192,208 184,218 196,220 C 206,220 214,208 220,205" />

      <path d="M 305,165 C 325,158 340,162 335,172 C 330,178 315,176 308,175" />
      <path d="M 312,178 C 338,180 348,188 340,195 C 332,199 320,190 312,188" />
      <path d="M 310,190 C 332,200 340,210 328,212 C 318,212 310,200 304,198" />
    </g>

    
    <ellipse cx="264" cy="180" rx="52" ry="38" transform="rotate(-4 264 180)" fill="#F8B4B7" stroke="#182B3E" stroke-width="3.5" />

    
    
    <line x1="234" y1="170" x2="250" y2="165" stroke="#182B3E" stroke-width="3" stroke-linecap="round" />
    <line x1="300" y1="166" x2="284" y2="162" stroke="#182B3E" stroke-width="3" stroke-linecap="round" />
    
    <circle cx="244" cy="179" r="6.5" fill="#182B3E" />
    <circle cx="242" cy="177" r="2.2" fill="#FFFFFF" />
    <circle cx="292" cy="174" r="6.5" fill="#182B3E" />
    <circle cx="290" cy="172" r="2.2" fill="#FFFFFF" />
    
    <path d="M 237,187 Q 232,198 237,202 Q 242,198 237,187 Z" fill="#76C7EC" />
    <path d="M 299,182 Q 304,193 299,197 Q 294,193 299,182 Z" fill="#76C7EC" />
    
    <path d="M 254,196 Q 269,186 284,194" fill="none" stroke="#182B3E" stroke-width="3" stroke-linecap="round" />

    
    <g transform="rotate(-12 258 140)">
      <path d="M 222,132 C 205,116 195,99 202,94 C 210,89 225,109 232,129 Z" fill="#FFF8EB" stroke="#182B3E" stroke-width="2.5" />
      <path d="M 230,136 L 236,102 C 238,94 252,94 258,100 C 264,94 278,94 280,102 L 286,136 Z" fill="#C99A62" stroke="#182B3E" stroke-width="3" stroke-linejoin="round" />
      <path d="M 198,134 C 198,149 318,149 318,134 C 318,124 295,126 285,130 L 230,130 C 220,126 198,124 198,134 Z" fill="#D6AA72" stroke="#182B3E" stroke-width="3" />
      <path d="M 230,126 Q 258,132 286,126" fill="none" stroke="#C84B31" stroke-width="5" />
      <circle cx="258" cy="129" r="4" fill="#F4C44E" stroke="#182B3E" stroke-width="1.5" />
    </g>

    
    <path d="M 105,365 Q 135,355 165,365 Q 195,350 230,365 Q 260,358 285,375 L 285,435 L 105,435 Z" fill="#DCE6EC" stroke="#182B3E" stroke-width="3.5" />
  </g>
</svg>`;

        /* ----------------------------------------------------------------------
           2) BORREGUITO FELIZ (para el aviso de "conexión restaurada")
           ---------------------------------------------------------------------- */
        const SVG_BORREGUITO_FELIZ = `
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="500" height="500">
  <defs>
    <clipPath id="innerCircleClipHappy">
      <circle cx="250" cy="250" r="182" />
    </clipPath>

    
    <linearGradient id="skyGradHappy" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#58C4F6" />
      <stop offset="100%" stop-color="#D4F5FF" />
    </linearGradient>

    
    <linearGradient id="waveGradHappy" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#48B2E0" />
      <stop offset="100%" stop-color="#1E6089" />
    </linearGradient>

    <path id="topTextPathHappy" d="M 48,250 A 202,202 0 1,1 452,250" />
    <path id="bottomTextPathHappy" d="M 42,250 A 208,208 0 0,0 458,250" />
  </defs>

  
  <circle cx="250" cy="250" r="245" fill="#1C3958" stroke="#FFF8EB" stroke-width="4" />

  
  <path d="M 8,225 Q 35,215 62,235 L 62,310 Q 30,295 15,270 Z" fill="#5BBCE4" />
  <path d="M 492,225 Q 465,215 438,235 L 438,310 Q 470,295 485,270 Z" fill="#5BBCE4" />

  
  <circle cx="250" cy="250" r="190" fill="#FFF8EB" />
  <circle cx="250" cy="250" r="184" fill="#1C3958" />

  
  <text fill="#FFF8EB" font-family="&#39;Arial Black&#39;, &#39;Impact&#39;, sans-serif" font-weight="900" font-size="33" letter-spacing="2">
    <textPath href="#topTextPathHappy" startOffset="50%" text-anchor="middle">
      ¡YA VOLVIÓ EL INTERNET!
    </textPath>
  </text>

  
  <text fill="#FFF8EB" font-family="&#39;Arial Black&#39;, &#39;Impact&#39;, sans-serif" font-weight="900" font-size="25" letter-spacing="1.5">
    <textPath href="#bottomTextPathHappy" startOffset="50%" text-anchor="middle">
      • SEÑAL AL 100% • CONECTADOS •
    </textPath>
  </text>

  
  <g clip-path="url(#innerCircleClipHappy)">
    <rect x="60" y="60" width="380" height="380" fill="url(#skyGradHappy)" />

    
    <circle cx="195" cy="108" r="14" fill="#FAD06C" />
    <g stroke="#FAD06C" stroke-width="2.5" stroke-linecap="round">
      <line x1="195" y1="86" x2="195" y2="90" />
      <line x1="195" y1="126" x2="195" y2="130" />
      <line x1="173" y1="108" x2="177" y2="108" />
      <line x1="213" y1="108" x2="217" y2="108" />
      <line x1="180" y1="93" x2="183" y2="96" />
      <line x1="207" y1="120" x2="210" y2="123" />
    </g>

    
    <g transform="translate(320, 92)">
      <path d="M 0,18 Q 25,-2 50,18" fill="none" stroke="#2ECC71" stroke-width="4.5" stroke-linecap="round" />
      <path d="M 9,26 Q 25,12 41,26" fill="none" stroke="#2ECC71" stroke-width="4.5" stroke-linecap="round" />
      <path d="M 17,34 Q 25,26 33,34" fill="none" stroke="#2ECC71" stroke-width="4.5" stroke-linecap="round" />
      <circle cx="25" cy="41" r="4" fill="#2ECC71" />
    </g>

    
    <path d="M 105,135 Q 115,120 130,128 Q 145,115 160,130 Q 170,130 175,135 Z" fill="#FFFFFF" />
    <path d="M 330,152 Q 345,135 365,142 Q 385,128 405,142 Q 420,140 430,152 Z" fill="#FFFFFF" />

    
    <path d="M 65,240 C 80,140 180,140 205,205 C 215,230 190,245 175,230 C 160,210 130,210 135,250 C 140,300 220,330 330,310 C 380,300 410,275 435,280 L 435,440 L 65,440 Z" fill="url(#waveGradHappy)" stroke="#1C3958" stroke-width="4" />
    <path d="M 75,220 C 90,145 175,145 205,200 C 215,220 190,235 178,220 C 165,200 130,190 110,215 C 95,230 75,230 75,220 Z" fill="#FFF8EB" stroke="#1C3958" stroke-width="3.5" />

    
    <path d="M 245,255 C 200,250 165,220 148,232 C 135,242 165,282 245,280 Z" fill="#F8A5A8" stroke="#1C3958" stroke-width="3.5" />
    <path d="M 240,262 C 200,260 175,238 160,245 C 152,250 175,270 240,270 Z" fill="#FBC4C6" />

    
    <path d="M 180,310 C 165,295 140,275 132,282 C 125,288 140,305 152,312 C 135,318 122,330 128,338 C 135,345 162,332 185,328 C 235,355 320,350 365,315 C 395,290 405,235 385,205 C 365,180 325,185 312,215 C 295,255 235,285 180,310 Z" fill="#7D8C99" stroke="#1C3958" stroke-width="4" stroke-linejoin="round" />
    <path d="M 215,332 C 265,348 325,340 362,312 C 380,295 388,265 380,245 C 350,280 285,318 215,332 Z" fill="#A6B4C0" />

    
    <g fill="#586774">
      <circle cx="285" cy="265" r="4" />
      <circle cx="300" cy="255" r="3.5" />
      <circle cx="272" cy="278" r="3" />
      <circle cx="255" cy="285" r="4" />
    </g>

    
    <path d="M 295,305 C 280,322 265,342 272,348 C 280,354 305,335 318,318" fill="#7D8C99" stroke="#1C3958" stroke-width="4" stroke-linecap="round" />
    <path d="M 365,295 C 380,302 398,310 395,318 C 392,325 370,320 355,312" fill="#7D8C99" stroke="#1C3958" stroke-width="4" stroke-linecap="round" />

    
    <path d="M 332,208 Q 338,198 345,208" fill="none" stroke="#1C3958" stroke-width="3.2" stroke-linecap="round" />
    <path d="M 368,208 Q 374,198 380,208" fill="none" stroke="#1C3958" stroke-width="3.2" stroke-linecap="round" />
    <ellipse cx="360" cy="218" rx="7" ry="4.5" fill="#1C3958" />
    <path d="M 342,226 Q 355,232 360,223 Q 365,232 378,226" fill="none" stroke="#1C3958" stroke-width="3" stroke-linecap="round" />
    <path d="M 347,228 C 350,246 370,246 373,228 Z" fill="#8C2D38" stroke="#1C3958" stroke-width="2.5" />
    <path d="M 353,239 Q 360,235 367,239 Q 360,244 353,239 Z" fill="#E87A82" />
    <g stroke="#1C3958" stroke-width="2" stroke-linecap="round">
      <line x1="340" y1="222" x2="326" y2="218" />
      <line x1="340" y1="227" x2="325" y2="228" />
      <line x1="380" y1="222" x2="394" y2="218" />
      <line x1="380" y1="227" x2="395" y2="228" />
    </g>

    
    <path d="M 235,215 C 225,245 235,275 258,285 L 265,295 C 272,298 280,292 276,282 L 295,260 C 305,245 300,220 288,210 Z" fill="#FBC4C6" stroke="#1C3958" stroke-width="3.5" />
    
    <path d="M 248,225 C 242,248 250,268 268,275" fill="none" stroke="#F49EA2" stroke-width="3" stroke-linecap="round" />

    
    <path d="M 255,235 C 272,240 288,242 296,248 C 300,252 294,258 286,255 C 272,250 258,248 250,245" fill="#FBC4C6" stroke="#1C3958" stroke-width="3" stroke-linecap="round" />

    
    <g fill="#F28B91" stroke="#1C3958" stroke-width="3" stroke-linejoin="round">
      <path d="M 218,162 C 195,145 180,145 185,158 C 190,168 205,172 215,172" />
      <path d="M 212,175 C 185,168 172,172 180,182 C 188,188 202,186 212,185" />
      <path d="M 215,188 C 190,192 180,202 192,206 C 202,208 212,198 220,195" />

      <path d="M 305,155 C 325,135 340,138 335,150 C 330,160 315,165 308,165" />
      <path d="M 312,168 C 338,160 350,164 342,174 C 334,180 320,178 312,178" />
      <path d="M 310,180 C 334,184 342,194 330,198 C 320,200 310,190 304,188" />
    </g>

    
    <ellipse cx="264" cy="175" rx="52" ry="38" transform="rotate(-6 264 175)" fill="#FBC4C6" stroke="#1C3958" stroke-width="3.5" />

    
    <circle cx="244" cy="174" r="6.5" fill="#1C3958" />
    <circle cx="242" cy="172" r="2.2" fill="#FFFFFF" />
    <circle cx="292" cy="168" r="6.5" fill="#1C3958" />
    <circle cx="290" cy="166" r="2.2" fill="#FFFFFF" />
    <ellipse cx="232" cy="184" rx="7" ry="4" fill="#F28B91" opacity="0.85" />
    <ellipse cx="305" cy="178" rx="7" ry="4" fill="#F28B91" opacity="0.85" />
    <path d="M 253,181 Q 270,185 285,177 C 283,196 257,198 253,181 Z" fill="#8C2D38" stroke="#1C3958" stroke-width="2.5" />
    <path d="M 260,189 Q 270,185 278,188 Q 270,194 260,189 Z" fill="#E87A82" />

    
    <g transform="rotate(-8 258 135)">
      <path d="M 222,128 C 205,112 195,95 202,90 C 210,85 225,105 232,125 Z" fill="#FFF8EB" stroke="#1C3958" stroke-width="2.5" />
      <path d="M 230,132 L 236,98 C 238,90 252,90 258,96 C 264,90 278,90 280,98 L 286,132 Z" fill="#D9A76A" stroke="#1C3958" stroke-width="3" stroke-linejoin="round" />
      <path d="M 198,130 C 198,145 318,145 318,130 C 318,120 295,122 285,126 L 230,126 C 220,122 198,120 198,130 Z" fill="#E6B87D" stroke="#1C3958" stroke-width="3" />
      <path d="M 230,122 Q 258,128 286,122" fill="none" stroke="#C84B31" stroke-width="5" />
      <circle cx="258" cy="125" r="4" fill="#F4C44E" stroke="#1C3958" stroke-width="1.5" />
    </g>

    
    <path d="M 105,365 Q 135,345 165,360 Q 195,335 230,360 Q 260,350 285,375 L 285,435 L 105,435 Z" fill="#FFF8EB" stroke="#1C3958" stroke-width="3.5" />
    <g fill="#FFF8EB" stroke="#48B2E0" stroke-width="1.5" opacity="0.85">
      <circle cx="395" cy="175" r="7" />
      <circle cx="408" cy="195" r="5" />
      <circle cx="418" cy="235" r="3.5" />
      <circle cx="115" cy="175" r="4.5" />
      <circle cx="100" cy="265" r="4" />
    </g>
  </g>
</svg>
        `;

        /* ----------------------------------------------------------------------
           3) ESTILOS DEL BUSCAMINAS
           ---------------------------------------------------------------------- */
        function inyectarEstilosBuscaminas() {
            if (document.getElementById('style-buscaminas')) return;
            const style = document.createElement('style');
            style.id = 'style-buscaminas';
            style.textContent = `
            .myvet-mines-popup { max-width: 95vw !important; padding: 1.2em 1em !important; }
            .myvet-mines { padding: 2px; }
            .myvet-mines-header {
                display: flex; justify-content: space-between; align-items: center;
                background: #e2e8f0; padding: 8px 12px; border-radius: 10px;
                margin-bottom: 10px; font-weight: 700; font-size: 0.95rem;
                color: #1e293b;
            }
            .myvet-mines-counter { font-family: 'Courier New', monospace; letter-spacing: 0.5px; }
            .myvet-mines-reset {
                background: none; border: none; font-size: 1.4rem; cursor: pointer;
                padding: 2px 10px; border-radius: 8px; transition: transform .15s;
                line-height: 1;
            }
            .myvet-mines-reset:hover { transform: scale(1.15); }
            .myvet-mines-board {
                display: grid; gap: 2px; margin: 0 auto; width: 100%;
                max-width: 340px; background: #94a3b8; padding: 3px;
                border-radius: 8px; user-select: none; -webkit-user-select: none;
                -webkit-tap-highlight-color: transparent;
            }
            .mm-cell {
                display: flex; align-items: center; justify-content: center;
                font-weight: 700; font-size: clamp(0.68rem, 2.1vw, 1rem);
                border: none; border-radius: 3px; cursor: pointer;
                background: linear-gradient(145deg, #e2e8f0, #cbd5e1);
                color: #1e293b; padding: 0; aspect-ratio: 1;
                transition: background .08s, transform .04s;
                box-shadow: inset 0 1px 0 rgba(255,255,255,0.55);
                font-family: inherit;
            }
            .mm-cell:hover:not(.mm-revealed):not(.mm-flag) {
                background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
            }
            .mm-cell:active:not(.mm-revealed) { transform: scale(0.93); }
            .mm-cell.mm-revealed {
                background: #f8fafc; cursor: default;
                box-shadow: inset 0 0 0 1px #e2e8f0;
            }
            .mm-cell.mm-flag { background: linear-gradient(145deg, #fef3c7, #fde68a); }
            .mm-cell.mm-mine, .mm-cell.mm-wrong { background: #fecaca !important; }
            .mm-n1 { color: #2563eb; } .mm-n2 { color: #16a34a; }
            .mm-n3 { color: #dc2626; } .mm-n4 { color: #7c3aed; }
            .mm-n5 { color: #b45309; } .mm-n6 { color: #0891b2; }
            .mm-n7 { color: #111827; } .mm-n8 { color: #6b7280; }
            .myvet-mines-hint {
                font-size: 0.68rem; opacity: 0.6; text-align: center;
                margin-top: 10px; line-height: 1.4;
            }
            [data-bs-theme="dark"] .myvet-mines-header { background: #0f172a; color: #e2e8f0; }
            [data-bs-theme="dark"] .mm-cell:not(.mm-revealed):not(.mm-flag) {
                background: linear-gradient(145deg, #475569, #334155);
                color: #e2e8f0;
                box-shadow: inset 0 1px 0 rgba(255,255,255,0.08);
            }
            [data-bs-theme="dark"] .mm-cell:not(.mm-revealed):not(.mm-flag):hover {
                background: linear-gradient(145deg, #64748b, #475569);
            }
            [data-bs-theme="dark"] .mm-cell.mm-revealed {
                background: #0f172a;
                box-shadow: inset 0 0 0 1px #1e293b;
            }
            [data-bs-theme="dark"] .mm-cell.mm-flag {
                background: linear-gradient(145deg, #92400e, #451a03);
            }
            [data-bs-theme="dark"] .mm-n1 { color: #60a5fa; }
            [data-bs-theme="dark"] .mm-n2 { color: #4ade80; }
            [data-bs-theme="dark"] .mm-n3 { color: #f87171; }
            [data-bs-theme="dark"] .mm-n4 { color: #a78bfa; }
            [data-bs-theme="dark"] .mm-n5 { color: #fbbf24; }
            [data-bs-theme="dark"] .mm-n6 { color: #22d3ee; }
            [data-bs-theme="dark"] .mm-n7 { color: #f1f5f9; }
            [data-bs-theme="dark"] .mm-n8 { color: #94a3b8; }
        `;
            document.head.appendChild(style);
        }

        /* ----------------------------------------------------------------------
           4) ESTADO DEL BUSCAMINAS
           ---------------------------------------------------------------------- */
        const mmState = {
            filas: 9, columnas: 9, minas: 10,
            tablero: [], revelado: [], banderas: [],
            juegoTerminado: false, minasColocadas: false,
            banderasColocadas: 0, celdasReveladas: 0,
            tiempoInicio: null, timerId: null
        };

        /* ----------------------------------------------------------------------
           5) LÓGICA DEL BUSCAMINAS
           ---------------------------------------------------------------------- */
        function inicializarBuscaminas() {
            const board = document.getElementById('mm-board');
            if (!board) return;

            board.style.gridTemplateColumns = `repeat(${mmState.columnas}, 1fr)`;

            mmState.tablero = [];
            mmState.revelado = [];
            mmState.banderas = [];
            mmState.juegoTerminado = false;
            mmState.minasColocadas = false;
            mmState.banderasColocadas = 0;
            mmState.celdasReveladas = 0;
            mmState.tiempoInicio = null;
            detenerTimer();

            const timeEl = document.getElementById('mm-time');
            const minesEl = document.getElementById('mm-mines');
            const resetBtn = document.getElementById('mm-reset');
            if (timeEl) timeEl.textContent = '⏱ 0';
            if (minesEl) minesEl.textContent = `💣 ${mmState.minas}`;
            if (resetBtn) resetBtn.textContent = '🙂';

            for (let f = 0; f < mmState.filas; f++) {
                mmState.tablero[f] = [];
                mmState.revelado[f] = [];
                mmState.banderas[f] = [];
                for (let c = 0; c < mmState.columnas; c++) {
                    mmState.tablero[f][c] = 0;
                    mmState.revelado[f][c] = false;
                    mmState.banderas[f][c] = false;
                }
            }

            board.innerHTML = '';
            for (let f = 0; f < mmState.filas; f++) {
                for (let c = 0; c < mmState.columnas; c++) {
                    const cell = document.createElement('button');
                    cell.className = 'mm-cell';
                    cell.type = 'button';
                    cell.dataset.f = f;
                    cell.dataset.c = c;

                    cell.addEventListener('click', (e) => { e.preventDefault(); mmClick(f, c); });
                    cell.addEventListener('contextmenu', (e) => { e.preventDefault(); mmBandera(f, c); });

                    let pressTimer = null;
                    cell.addEventListener('touchstart', () => {
                        pressTimer = setTimeout(() => { mmBandera(f, c); pressTimer = null; }, 450);
                    }, { passive: true });
                    const cancelPress = () => { if (pressTimer) { clearTimeout(pressTimer); pressTimer = null; } };
                    cell.addEventListener('touchend', cancelPress);
                    cell.addEventListener('touchmove', cancelPress);
                    cell.addEventListener('touchcancel', cancelPress);

                    board.appendChild(cell);
                }
            }

            if (resetBtn) resetBtn.onclick = () => inicializarBuscaminas();
        }

        function colocarMinas(excluirF, excluirC) {
            let colocadas = 0;
            while (colocadas < mmState.minas) {
                const f = Math.floor(Math.random() * mmState.filas);
                const c = Math.floor(Math.random() * mmState.columnas);
                if (Math.abs(f - excluirF) <= 1 && Math.abs(c - excluirC) <= 1) continue;
                if (mmState.tablero[f][c] === -1) continue;
                mmState.tablero[f][c] = -1;
                colocadas++;
            }
            for (let f = 0; f < mmState.filas; f++) {
                for (let c = 0; c < mmState.columnas; c++) {
                    if (mmState.tablero[f][c] === -1) continue;
                    let count = 0;
                    for (let df = -1; df <= 1; df++) {
                        for (let dc = -1; dc <= 1; dc++) {
                            if (df === 0 && dc === 0) continue;
                            const nf = f + df, nc = c + dc;
                            if (nf >= 0 && nf < mmState.filas && nc >= 0 && nc < mmState.columnas) {
                                if (mmState.tablero[nf][nc] === -1) count++;
                            }
                        }
                    }
                    mmState.tablero[f][c] = count;
                }
            }
        }

        function mmClick(f, c) {
            if (mmState.juegoTerminado) return;
            if (mmState.banderas[f][c] || mmState.revelado[f][c]) return;
            if (!mmState.minasColocadas) {
                colocarMinas(f, c);
                mmState.minasColocadas = true;
                iniciarTimer();
            }
            if (mmState.tablero[f][c] === -1) { perderJuego(f, c); return; }
            revelarCelda(f, c);
            verificarVictoria();
        }

        function revelarCelda(f, c) {
            if (f < 0 || f >= mmState.filas || c < 0 || c >= mmState.columnas) return;
            if (mmState.revelado[f][c] || mmState.banderas[f][c]) return;
            mmState.revelado[f][c] = true;
            mmState.celdasReveladas++;
            const cell = document.querySelector(`.mm-cell[data-f="${f}"][data-c="${c}"]`);
            if (!cell) return;
            cell.classList.add('mm-revealed');
            const valor = mmState.tablero[f][c];
            if (valor > 0) {
                cell.textContent = valor;
                cell.classList.add(`mm-n${valor}`);
            } else if (valor === 0) {
                for (let df = -1; df <= 1; df++)
                    for (let dc = -1; dc <= 1; dc++) {
                        if (df === 0 && dc === 0) continue;
                        revelarCelda(f + df, c + dc);
                    }
            }
        }

        function mmBandera(f, c) {
            if (mmState.juegoTerminado || mmState.revelado[f][c]) return;
            const cell = document.querySelector(`.mm-cell[data-f="${f}"][data-c="${c}"]`);
            if (!cell) return;
            const minesEl = document.getElementById('mm-mines');
            if (mmState.banderas[f][c]) {
                mmState.banderas[f][c] = false;
                mmState.banderasColocadas--;
                cell.classList.remove('mm-flag');
                cell.textContent = '';
            } else {
                if (mmState.banderasColocadas >= mmState.minas) return;
                mmState.banderas[f][c] = true;
                mmState.banderasColocadas++;
                cell.classList.add('mm-flag');
                cell.textContent = '🚩';
            }
            if (minesEl) minesEl.textContent = `💣 ${mmState.minas - mmState.banderasColocadas}`;
        }

        function verificarVictoria() {
            if (mmState.celdasReveladas === mmState.filas * mmState.columnas - mmState.minas) {
                mmState.juegoTerminado = true;
                detenerTimer();
                const resetBtn = document.getElementById('mm-reset');
                if (resetBtn) resetBtn.textContent = '😎';
                for (let f = 0; f < mmState.filas; f++)
                    for (let c = 0; c < mmState.columnas; c++)
                        if (mmState.tablero[f][c] === -1 && !mmState.banderas[f][c]) {
                            const cell = document.querySelector(`.mm-cell[data-f="${f}"][data-c="${c}"]`);
                            if (cell) { cell.classList.add('mm-flag'); cell.textContent = '🚩'; }
                        }
            }
        }

        function perderJuego(fMina, cMina) {
            mmState.juegoTerminado = true;
            detenerTimer();
            const resetBtn = document.getElementById('mm-reset');
            if (resetBtn) resetBtn.textContent = '💀';
            for (let f = 0; f < mmState.filas; f++)
                for (let c = 0; c < mmState.columnas; c++) {
                    const cell = document.querySelector(`.mm-cell[data-f="${f}"][data-c="${c}"]`);
                    if (!cell) continue;
                    if (mmState.tablero[f][c] === -1) {
                        cell.classList.add('mm-revealed', 'mm-mine');
                        if (!mmState.banderas[f][c]) cell.textContent = '💣';
                    } else if (mmState.banderas[f][c]) {
                        cell.classList.add('mm-wrong');
                        cell.textContent = '❌';
                    }
                }
            const celdaExplosion = document.querySelector(`.mm-cell[data-f="${fMina}"][data-c="${cMina}"]`);
            if (celdaExplosion) {
                celdaExplosion.style.background = '#dc2626';
                celdaExplosion.textContent = '💥';
            }
        }

        function iniciarTimer() {
            if (mmState.timerId) return;
            mmState.tiempoInicio = Date.now();
            mmState.timerId = setInterval(() => {
                const seg = Math.floor((Date.now() - mmState.tiempoInicio) / 1000);
                const timeEl = document.getElementById('mm-time');
                if (timeEl) timeEl.textContent = `⏱ ${seg}`;
            }, 1000);
        }

        function detenerTimer() {
            if (mmState.timerId) { clearInterval(mmState.timerId); mmState.timerId = null; }
        }

        /* ----------------------------------------------------------------------
           6) ESTADO GENERAL
           ---------------------------------------------------------------------- */
        let estadoConexion = navigator.onLine;
        const esOscuro = () => document.documentElement.getAttribute('data-bs-theme') === 'dark';

        /* ----------------------------------------------------------------------
           7) ALERTA: SIN CONEXIÓN (con botón para jugar)
           ---------------------------------------------------------------------- */
        function mostrarAlertaOffline() {
            if (!estadoConexion) {
                const dark = esOscuro();
                Swal.fire({

                    html: `
                    <div class="d-flex flex-column align-items-center">
                        ${SVG_BORREGUITO_TRISTE}
                       
                        <small style="opacity:.55;margin-top:6px;">
                            Este aviso se cerrará solo cuando vuelva la red.
                        </small>
                    </div>
                `,
                    showConfirmButton: true,
                    confirmButtonText: '🎮 Jugar mientras regresa el internet',
                    confirmButtonColor: '#0d6efd',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    background: dark ? '#1e293b' : '#ffffff',
                    color: dark ? '#f8fafc' : '#1e2022',
                    didOpen: () => {
                        Swal.getPopup()?.querySelector('.swal2-close')?.remove();
                        const svg = Swal.getPopup()?.querySelector('svg');
                        if (svg) {
                            svg.animate(
                                [
                                    { transform: 'rotate(-3deg) translateY(0px)' },
                                    { transform: 'rotate(3deg)  translateY(-4px)' },
                                    { transform: 'rotate(-3deg) translateY(0px)' }
                                ],
                                { duration: 2400, iterations: Infinity, easing: 'ease-in-out' }
                            );
                        }
                    }
                }).then((result) => {
                    if (result.isConfirmed && !estadoConexion) {
                        mostrarAlertaJuego();
                    }
                });
            }
        }

        /* ----------------------------------------------------------------------
           8) ALERTA: BUSCAMINAS (con botón para volver)
           ---------------------------------------------------------------------- */
        function mostrarAlertaJuego() {
            inyectarEstilosBuscaminas();
            const dark = esOscuro();

            Swal.fire({
                title: '💣 Buscaminas',
                html: `
                <div class="myvet-mines">
                    <div class="myvet-mines-header">
                        <div class="myvet-mines-counter" id="mm-mines">💣 10</div>
                        <button class="myvet-mines-reset" id="mm-reset" type="button" title="Reiniciar">🙂</button>
                        <div class="myvet-mines-counter" id="mm-time">⏱ 0</div>
                    </div>
                    <div class="myvet-mines-board" id="mm-board"></div>
                    <div class="myvet-mines-hint">
                        <b>Clic</b>: descubrir · <b>Clic derecho</b> o <b>mantener</b>: bandera 🚩
                    </div>
                </div>
            `,
                width: 460,
                showConfirmButton: true,
                confirmButtonText: '← Volver al aviso',
                confirmButtonColor: '#64748b',
                allowOutsideClick: false,
                allowEscapeKey: false,
                background: dark ? '#1e293b' : '#ffffff',
                color: dark ? '#f8fafc' : '#1e2022',
                customClass: { popup: 'myvet-mines-popup' },
                didOpen: () => {
                    Swal.getPopup()?.querySelector('.swal2-close')?.remove();
                    inicializarBuscaminas();
                },
                willClose: () => { detenerTimer(); }
            }).then((result) => {
                if (result.isConfirmed && !estadoConexion) {
                    mostrarAlertaOffline();
                }
            });
        }

        /* ----------------------------------------------------------------------
           9) ALERTA: CONEXIÓN RESTAURADA
           ---------------------------------------------------------------------- */
        function mostrarAlertaConexionRestaurada() {
            const dark = esOscuro();
            Swal.fire({
                icon: undefined,
                title: '¡Conexión restaurada!',
                html: `
                <div class="d-flex flex-column align-items-center">
                    ${SVG_BORREGUITO_FELIZ}
                    <p class="mt-3 mb-0 fw-semibold">Y hay internet otra vez 🎉</p>
                </div>
            `,
                timer: 2500,
                timerProgressBar: true,
                showConfirmButton: false,
                background: dark ? '#1e293b' : '#f8fafc',
                color: dark ? '#f8fafc' : '#1e2022',
                didOpen: () => {
                    const svg = Swal.getPopup()?.querySelector('svg');
                    if (svg) {
                        svg.animate(
                            [
                                { transform: 'scale(0.85) rotate(-4deg)' },
                                { transform: 'scale(1.08) rotate(3deg)' },
                                { transform: 'scale(1)    rotate(0deg)' }
                            ],
                            { duration: 700, iterations: 1, easing: 'cubic-bezier(.34,1.56,.64,1)' }
                        );
                    }
                }
            });
        }

        /* ----------------------------------------------------------------------
           10) EVENTOS NATIVOS DEL NAVEGADOR
           ---------------------------------------------------------------------- */
        window.addEventListener('offline', () => {
            estadoConexion = false;
            mostrarAlertaOffline();
        });

        window.addEventListener('online', () => {
            const estabaDesconectado = !estadoConexion;
            estadoConexion = true;
            detenerTimer();
            if (estabaDesconectado) {
                // Swal.fire cierra automáticamente cualquier alerta previa
                mostrarAlertaConexionRestaurada();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            if (!navigator.onLine) {
                estadoConexion = false;
                mostrarAlertaOffline();
            }
        });

        /* ----------------------------------------------------------------------
           11) API pública opcional
           ---------------------------------------------------------------------- */
        window.myvetConexion = {
            estaOnline: () => estadoConexion,
            jugar: () => { if (!estadoConexion) mostrarAlertaJuego(); }
        };

    })();
</script>