<nav>

    <h3>Menu</h3>

    <a href="/Lab10Web/04_tugas_integrasi_modular/dashboard/index">
        Dashboard
    </a>

    <a href="/Lab10Web/04_tugas_integrasi_modular/artikel/index">
        Daftar Artikel
    </a>

    <a href="/Lab10Web/04_tugas_integrasi_modular/artikel/api-demo">
        Demo REST API
    </a>

    <a href="/Lab10Web/04_tugas_integrasi_modular/artikel/tambah">
        Tambah Artikel
    </a>

    <a href="/Lab10Web/04_tugas_integrasi_modular/kategori/index">
        Daftar Kategori
    </a>

    <a href="/Lab10Web/04_tugas_integrasi_modular/kategori/tambah">
        Tambah Kategori
    </a>

    <hr>

    <a href="/Lab10Web/04_tugas_integrasi_modular/profil/index">
        Profil Saya
    </a>

    <?php if (Auth::isAdmin()): ?>
    <a href="/Lab10Web/04_tugas_integrasi_modular/user/index">
        Kelola Pengguna
    </a>
    <?php endif; ?>

    <a href="/Lab10Web/04_tugas_integrasi_modular/auth/logout">
        Logout
    </a>

</nav>
