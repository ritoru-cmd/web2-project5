<nav class="navbar">
    <div><strong>WEB2 Laravel</strong></div>
    <div>
        <a href="{{ route('inventaris.index') }}" class="{{ request()->routeIs('inventaris.index') ? 'active' : '' }}">
            Inventaris
        </a>
        <a href="{{ route('inventaris.create') }}"
            class="{{ request()->routeIs('inventaris.create') ? 'active' : '' }}">
            Tambah Barang
        </a>
        <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.index') ? 'active' : '' }}">
            Kategori
        </a>
        <a href="{{ route('kategori.create') }}" class="{{ request()->routeIs('kategori.create') ? 'active' : '' }}">
            Tambah Kategori
        </a>
    </div>
</nav>