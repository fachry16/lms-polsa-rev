<aside class="absolute left-0 top-0 z-9999 flex h-screen w-72.5 flex-col overflow-y-hidden bg-boxdark duration-300 ease-linear dark:bg-boxdark lg:static lg:translate-x-0">
    <!-- Sidebar Header (Logo Kampus Polsa) -->
    <div class="flex items-center justify-between gap-2 px-6 py-5.5 lg:py-6.5">
        <a href="#" class="text-white font-bold text-xl tracking-wider uppercase">
            MY POLSA LMS
        </a>
    </div>

    <!-- Navigasi Menu Samping -->
    <div class="no-scrollbar flex flex-col overflow-y-auto duration-300 ease-linear">
        <nav class="mt-5 px-4 py-4 lg:mt-9 lg:px-6">
            
            <!-- GROUP 1: UTAMA -->
            <div class="mb-6">
                <h3 class="mb-4 ml-4 text-xs font-semibold text-bodydark2 uppercase tracking-wider">Utama</h3>
                <ul class="flex flex-col gap-1.5">
                    <!-- Dashboard -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->is('dashboard') ? 'bg-meta-4' : '' }}" href="#">
                            <span class="mr-2">📊</span> Dashboard
                        </a>
                    </li>
                </ul>
            </div>

            <!-- GROUP 2: MASTER DATA -->
            <div class="mb-6">
                <h3 class="mb-4 ml-4 text-xs font-semibold text-bodydark2 uppercase tracking-wider">Master Data</h3>
                <ul class="flex flex-col gap-1.5">
                    <!-- Master Mahasiswa -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->routeIs('mahasiswa.*') ? 'bg-meta-4' : '' }}" href="{{ route('mahasiswa.index') }}">
                            <span class="mr-2">👨‍🎓</span> Data Mahasiswa
                        </a>
                    </li>
                    <!-- Master Mata Kuliah -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->is('matakuliah*') ? 'bg-meta-4' : '' }}" href="#">
                            <span class="mr-2">📚</span> Data Mata Kuliah
                        </a>
                    </li>
                    <!-- Master Program Studi -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->is('prodi*') ? 'bg-meta-4' : '' }}" href="#">
                            <span class="mr-2">🏢</span> Program Studi
                        </a>
                    </li>
                </ul>
            </div>

            <!-- GROUP 3: AKADEMIK & REGULASI -->
            <div class="mb-6">
                <h3 class="mb-4 ml-4 text-xs font-semibold text-bodydark2 uppercase tracking-wider">Akademik & KRS</h3>
                <ul class="flex flex-col gap-1.5">
                    <!-- Manajemen KRS Terpadu -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->routeIs('krs.*') ? 'bg-meta-4' : '' }}" href="{{ route('krs.index') }}">
                            <span class="mr-2">📝</span> Manajemen KRS
                        </a>
                    </li>
                    <!-- Pengaturan Tahun Ajaran Aktif -->
                    <li>
                        <a class="group relative flex items-center gap-2.5 rounded-sm px-4 py-2 font-medium text-bodydark1 duration-300 ease-in-out hover:bg-meta-4 dark:hover:bg-meta-4 {{ request()->is('tahun-ajaran*') ? 'bg-meta-4' : '' }}" href="#">
                            <span class="mr-2">⚙️</span> Tahun Ajaran Aktif
                        </a>
                    </li>
                </ul>
            </div>

        </nav>
    </div>
</aside>