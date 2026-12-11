<?php
$current_page = basename($_SERVER['PHP_SELF']);
$total_pedidos_pendientes = 0;
if (isset($conn)) {
    try {
        $qPed = $conn->query("SELECT COUNT(*) as c FROM VENTA WHERE tipo_venta = 'Online' AND estado_pedido IN ('Pendiente', 'En Preparación') AND estado != 'Cancelada'");
        if ($qPed) $total_pedidos_pendientes = (int)$qPed->fetch_assoc()['c'];
    } catch(Exception $e) {}
}
?>
<link rel="stylesheet" href="../../public/css/admin_responsive.css?v=2">

<aside class="sidebar pt-4" id="vendedorSidebar">
    <div class="sidebar-mobile-header d-md-none">
        <img src="../../public/assets/images/logo_motoverify.png" alt="Motoverify">
        <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Cerrar menú">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <nav class="flex-grow-1">
        <a href="dashboard.php" class="nav-item <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-house"></i> Inicio
        </a>
        <a href="pedidos.php" class="nav-item <?= $current_page == 'pedidos.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-boxes-packing"></i> Pedidos de Clientes
            <?php if ($total_pedidos_pendientes > 0): ?>
                <span class="badge bg-danger rounded-pill ms-auto" style="font-size: 0.72rem;"><?= $total_pedidos_pendientes ?></span>
            <?php endif; ?>
        </a>
        <a href="catalogo.php" class="nav-item <?= $current_page == 'catalogo.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-book"></i> Catálogo
        </a>
        <a href="marcas.php" class="nav-item <?= $current_page == 'marcas.php' ? 'active' : '' ?>">
            <i class="fa-regular fa-star"></i> Marcas
        </a>
        <a href="repuestos.php" class="nav-item <?= $current_page == 'repuestos.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-puzzle-piece"></i> Repuestos
        </a>
        <a href="ventas.php" class="nav-item <?= $current_page == 'ventas.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-cart-shopping"></i> Punto de Venta
        </a>
        <a href="historial_ventas.php" class="nav-item <?= $current_page == 'historial_ventas.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-clock-rotate-left"></i> Mis Ventas
        </a>
    </nav>
    <div class="mt-auto border-top pt-3 pb-3">
        <a href="perfil.php" class="nav-item <?= $current_page == 'perfil.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gear"></i> Mi Perfil
        </a>
    </div>
</aside>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<script>
(function () {
    const sidebar = document.getElementById('vendedorSidebar');
    const backdrop = document.getElementById('sidebarBackdrop');
    const closeBtn = document.getElementById('sidebarCloseBtn');
    const topbar = document.querySelector('.topbar-global');
    const mainContent = document.querySelector('.main-content');

    function isMobile() {
        return window.innerWidth < 768;
    }

    function openSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.add('show');
        backdrop.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        if (!sidebar || !backdrop) return;
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        document.body.style.overflow = '';
    }

    function syncTopbarSpacing() {
        if (!topbar || !mainContent) return;
        if (isMobile()) {
            const hasSearch = !!topbar.querySelector('.search-container');
            document.body.classList.toggle('topbar-compact', !hasSearch);
            mainContent.style.marginTop = topbar.offsetHeight + 'px';
        } else {
            document.body.classList.remove('topbar-compact');
            mainContent.style.marginTop = '';
            closeSidebar();
        }
    }

    document.addEventListener('click', function (e) {
        const menuBtn = e.target.closest('#mobileMenuBtn');
        if (menuBtn) {
            if (sidebar && sidebar.classList.contains('show')) {
                closeSidebar();
            } else {
                openSidebar();
            }
            return;
        }
        if (e.target === backdrop) {
            closeSidebar();
        }
    });

    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);

    if (sidebar) {
        sidebar.querySelectorAll('.nav-item').forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) closeSidebar();
            });
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show')) {
            closeSidebar();
        }
    });

    window.addEventListener('resize', syncTopbarSpacing);
    window.addEventListener('load', syncTopbarSpacing);
    syncTopbarSpacing();
})();
</script>