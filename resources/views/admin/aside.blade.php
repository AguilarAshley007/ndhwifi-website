<div class="sidebar">
    <div class="sidebar-title">
        Panel de Administración
    </div>

    <a href="/admin/ajustes" class="sidebar-link {{ request()->is('admin/ajustes*') ? 'active' : '' }}">
        <i class="bi bi-gear"></i> Ajustes
    </a>

    <a href="/admin/servicios" class="sidebar-link {{ request()->is('admin/servicios*') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Servicios
    </a>

    <a href="{{ route('zonas.index') }}" class="sidebar-link {{ request()->is('admin/zonas*') ? 'active' : '' }}">
        <i class="bi bi-geo-alt"></i> Zonas de internet
    </a>

    <a href="{{ route('paquetes.index') }}" class="sidebar-link {{ request()->is('admin/paquetes*') ? 'active' : '' }}">
        <i class="bi bi-wifi"></i> Paquetes
    </a>

    <a href="/admin/galeria" class="sidebar-link {{ request()->is('admin/galeria*') ? 'active' : '' }}">
        <i class="bi bi-images"></i> Galería
    </a>
</div>