<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Bully Sekolah - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>

<body class="bg-gray-50">
    <div x-data="app()" x-cloak class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg fixed left-0 top-0 h-screen overflow-y-auto">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-blue-600">Pengaduan Bullying</h1>
                <p class="text-xs text-gray-500 mt-1">Platform Pelaporan Sekolah</p>
                <p class="text-xs text-blue-600 font-semibold mt-3" x-text="'User: ' + userName"></p>
            </div>

            <nav class="mt-6 space-y-2 px-4">
                <!-- Dashboard -->
                <a href="#" @click="currentPage = 'dashboard'"
                    :class="currentPage === 'dashboard' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                    class="flex items-center px-4 py-3 rounded-lg transition">
                    <i class="bi bi-speedometer2 w-5 h-5 mr-3"></i> Dashboard
                </a>

                <!-- Siswa Menu -->
                <template x-if="userRole === 'siswa'">
                    <div>
                        <a href="#" @click="currentPage = 'pengaduan-form'"
                            :class="currentPage === 'pengaduan-form' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-plus-circle w-5 h-5 mr-3"></i> Buat Pengaduan
                        </a>
                        <a href="#" @click="currentPage = 'pengaduan-list'"
                            :class="currentPage === 'pengaduan-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-list-check w-5 h-5 mr-3"></i> Pengaduan Saya
                        </a>
                    </div>
                </template>

                <!-- Guru Menu -->
                <template x-if="userRole === 'guru'">
                    <div>
                        <a href="#" @click="currentPage = 'pengaduan-list'"
                            :class="currentPage === 'pengaduan-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-clipboard-check w-5 h-5 mr-3"></i> Persetujuan Pengaduan
                        </a>
                    </div>
                </template>

                <!-- Kesiswaan Menu -->
                <template x-if="userRole === 'kesiswaan'">
                    <div>
                        <a href="#" @click="currentPage = 'pengaduan-list'"
                            :class="currentPage === 'pengaduan-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-chat-dots w-5 h-5 mr-3"></i> Pengaduan Masuk
                        </a>
                        <a href="#" @click="currentPage = 'laporan'"
                            :class="currentPage === 'laporan' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-file-earmark-pdf w-5 h-5 mr-3"></i> Laporan
                        </a>
                    </div>
                </template>

                <!-- Admin Menu -->
                <template x-if="userRole === 'admin'">
                    <div>
                        <a href="#" @click="currentPage = 'pengaduan-list'"
                            :class="currentPage === 'pengaduan-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                            class="flex items-center px-4 py-3 rounded-lg transition">
                            <i class="bi bi-exclamation-circle w-5 h-5 mr-3"></i> Semua Pengaduan
                        </a>

                        <div class="pt-4">
                            <p class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Master Data</p>
                            <a href="#" @click="currentPage = 'user-list'"
                                :class="currentPage === 'user-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-people w-5 h-5 mr-3"></i> User
                            </a>
                            <a href="#" @click="currentPage = 'guru-list'"
                                :class="currentPage === 'guru-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-person-badge w-5 h-5 mr-3"></i> Guru
                            </a>
                            <a href="#" @click="currentPage = 'siswa-list'"
                                :class="currentPage === 'siswa-list' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-mortarboard w-5 h-5 mr-3"></i> Siswa
                            </a>
                            <a href="#" @click="currentPage = 'master-data'"
                                :class="currentPage === 'master-data' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-gear w-5 h-5 mr-3"></i> Kelas/Rombel
                            </a>
                        </div>

                        <div class="pt-4">
                            <p class="px-4 py-2 text-xs font-bold text-gray-500 uppercase">Laporan</p>
                            <a href="#" @click="currentPage = 'laporan'"
                                :class="currentPage === 'laporan' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-bar-chart w-5 h-5 mr-3"></i> Statistik
                            </a>
                            <a href="#" @click="currentPage = 'audit-log'"
                                :class="currentPage === 'audit-log' ? 'bg-blue-100 text-blue-600' : 'text-gray-700 hover:bg-gray-100'"
                                class="flex items-center px-4 py-3 rounded-lg transition text-sm">
                                <i class="bi bi-clock-history w-5 h-5 mr-3"></i> Audit Log
                            </a>
                        </div>
                    </div>
                </template>

                <hr class="my-4">

                <!-- Logout -->
                <a href="#" @click="logout()"
                    class="flex items-center px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                    <i class="bi bi-box-arrow-right w-5 h-5 mr-3"></i> Logout
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="ml-64 flex-1">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800" x-text="getPageTitle()"></h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">
                            Selamat datang, <strong x-text="userName"></strong> (<span x-text="userRoleDisplay"></span>)
                        </span>
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center text-white font-bold">
                            <i class="bi bi-person-circle"></i>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Dashboard Page -->
                <template x-if="currentPage === 'dashboard'">
                    <div>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                            <div class="bg-white p-6 rounded-lg shadow">
                                <p class="text-gray-500 text-sm">Total Pengaduan</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2">24</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <p class="text-gray-500 text-sm">Ditangani</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">18</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <p class="text-gray-500 text-sm">Menunggu</p>
                                <p class="text-3xl font-bold text-yellow-600 mt-2">4</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow">
                                <p class="text-gray-500 text-sm">Selesai</p>
                                <p class="text-3xl font-bold text-gray-600 mt-2">2</p>
                            </div>
                        </div>

                        <div class="bg-white rounded-lg shadow p-6">
                            <h3 class="text-lg font-bold text-gray-800 mb-4">Pengaduan Terbaru</h3>
                            <p class="text-gray-500">Loading data...</p>
                        </div>
                    </div>
                </template>

                <!-- Pengaduan Form -->
                <template x-if="currentPage === 'pengaduan-form'">
                    <div class="bg-white rounded-lg shadow p-8">
                        <form @submit.prevent="submitPengaduan()">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Judul Pengaduan *</label>
                                    <input type="text" x-model="form.judul"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="Masukkan judul pengaduan" required>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                                    <select x-model="form.kategori"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                        <option value="">Pilih kategori</option>
                                        <option value="verbal">Kekerasan Verbal</option>
                                        <option value="fisik">Kekerasan Fisik</option>
                                        <option value="siber">Cyberbullying</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Kronologi / Deskripsi *</label>
                                <textarea x-model="form.kronologi"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    rows="5" placeholder="Jelaskan peristiwa dengan detail..." required></textarea>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi Kejadian</label>
                                    <input type="text" x-model="form.lokasi"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="Lokasi kejadian">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kejadian *</label>
                                    <input type="date" x-model="form.tanggal_kejadian"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        required>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Terlapor</label>
                                    <input type="text" x-model="form.terlapor"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="Nama siswa yang dilaporkan">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Kelas Terlapor</label>
                                    <input type="text" x-model="form.kelas_terlapor"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                        placeholder="Kelas terlapor">
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="flex items-center">
                                    <input type="checkbox" x-model="form.is_anonim" class="mr-3">
                                    <span class="text-sm font-medium text-gray-700">Laporkan secara anonim</span>
                                </label>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Upload Bukti (Opsional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition"
                                    @drop.prevent="handleFileUpload($event)"
                                    @dragover.prevent="$el.classList.add('bg-blue-50')"
                                    @dragleave.prevent="$el.classList.remove('bg-blue-50')">
                                    <i class="bi bi-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                                    <p class="text-gray-600">Drag file atau klik untuk upload</p>
                                    <p class="text-xs text-gray-500 mt-1">JPG, PNG, PDF (Max 10MB)</p>
                                    <input type="file" multiple @change="handleFileUpload($event)" class="hidden">
                                </div>
                            </div>

                            <template x-if="form.bukti.length > 0">
                                <div class="mb-6">
                                    <p class="text-sm font-medium text-gray-700 mb-2">File yang diupload:</p>
                                    <div class="space-y-2">
                                        <template x-for="(file, idx) in form.bukti" :key="idx">
                                            <div class="flex items-center justify-between bg-gray-50 p-3 rounded">
                                                <span class="text-sm text-gray-700" x-text="file.name"></span>
                                                <button type="button" @click="form.bukti.splice(idx, 1)"
                                                    class="text-red-600 hover:text-red-800">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <div class="flex justify-end space-x-3">
                                <button type="button" @click="currentPage = 'dashboard'"
                                    class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
                                    :disabled="isSubmitting">
                                    <span x-show="!isSubmitting">Kirim Pengaduan</span>
                                    <span x-show="isSubmitting">Mengirim...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </template>

                <!-- Pengaduan List -->
                <template x-if="currentPage === 'pengaduan-list'">
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b flex justify-between items-center">
                            <h3 class="text-lg font-bold text-gray-800">Daftar Pengaduan</h3>
                            <div class="flex gap-2">
                                <select x-model="filterStatus"
                                    class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <option value="">Semua Status</option>
                                    <option value="menunggu_persetujuan">Menunggu Persetujuan</option>
                                    <option value="disetujui_walikelas">Disetujui Wali Kelas</option>
                                    <option value="ditindak_kesiswaan">Ditindak Kesiswaan</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead class="bg-gray-50 border-b">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Judul</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y">
                                    <template x-for="pengaduan in pengaduanList" :key="pengaduan.id">
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 text-sm text-gray-900" x-text="pengaduan.judul"></td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="px-3 py-1 rounded-full text-xs font-medium" :class="getCategoryBadgeClass(pengaduan.kategori)"
                                                    x-text="pengaduan.kategori"></span>
                                            </td>
                                            <td class="px-6 py-4 text-sm">
                                                <span class="px-3 py-1 rounded-full text-xs font-medium" :class="getStatusBadgeClass(pengaduan.status)"
                                                    x-text="pengaduan.status_label"></span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500" x-text="pengaduan.created_at"></td>
                                            <td class="px-6 py-4 text-sm">
                                                <button @click="viewPengaduan(pengaduan.id)"
                                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                                    Lihat Detail
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </template>

                <!-- Laporan Page -->
                <template x-if="currentPage === 'laporan'">
                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-6">Laporan Bulanan Pengaduan</h3>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Total Pengaduan Bulan Ini</p>
                                <p class="text-3xl font-bold text-blue-600 mt-2">12</p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Siswa Pelapor</p>
                                <p class="text-3xl font-bold text-green-600 mt-2">8</p>
                            </div>
                            <div class="bg-yellow-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Trend Bulan Lalu</p>
                                <p class="text-3xl font-bold text-yellow-600 mt-2">+3</p>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <p class="text-gray-600 text-sm">Diselesaikan</p>
                                <p class="text-3xl font-bold text-purple-600 mt-2">10</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="border rounded-lg p-4">
                                <h4 class="font-bold text-gray-800 mb-4">Breakdown Status</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Menunggu Persetujuan</span>
                                        <div class="w-48 bg-gray-200 rounded-full h-2">
                                            <div class="bg-yellow-500 h-2 rounded-full" style="width: 25%"></div>
                                        </div>
                                        <span class="text-sm font-bold">3</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Disetujui Wali Kelas</span>
                                        <div class="w-48 bg-gray-200 rounded-full h-2">
                                            <div class="bg-blue-500 h-2 rounded-full" style="width: 42%"></div>
                                        </div>
                                        <span class="text-sm font-bold">5</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Ditindak Kesiswaan</span>
                                        <div class="w-48 bg-gray-200 rounded-full h-2">
                                            <div class="bg-orange-500 h-2 rounded-full" style="width: 58%"></div>
                                        </div>
                                        <span class="text-sm font-bold">7</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border rounded-lg p-4">
                                <h4 class="font-bold text-gray-800 mb-4">Breakdown Kategori</h4>
                                <div class="space-y-3">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Kekerasan Verbal</span>
                                        <span class="font-bold">5</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Kekerasan Fisik</span>
                                        <span class="font-bold">3</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Cyberbullying</span>
                                        <span class="font-bold">2</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Lainnya</span>
                                        <span class="font-bold">2</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>

                <!-- Placeholder for other pages -->
                <template x-if="['user-list', 'guru-list', 'siswa-list', 'master-data', 'audit-log'].includes(currentPage)">
                    <div class="bg-white rounded-lg shadow p-6">
                        <p class="text-gray-500">Halaman <strong x-text="currentPage"></strong> akan ditambahkan di fase selanjutnya...</p>
                    </div>
                </template>
            </div>
        </main>
    </div>

    <script>
        function app() {
            return {
                currentPage: 'dashboard',
                userRole: '{{ Auth::user()->role->name ?? "siswa" }}',
                userName: '{{ Auth::user()->name ?? "User" }}',
                userRoleDisplay: '{{ Auth::user()->role->display_name ?? "Siswa" }}',
                isSubmitting: false,
                filterStatus: '',
                pengaduanList: [],
                form: {
                    judul: '',
                    kategori: '',
                    kronologi: '',
                    lokasi: '',
                    tanggal_kejadian: '',
                    terlapor: '',
                    kelas_terlapor: '',
                    is_anonim: false,
                    bukti: [],
                },

                async init() {
                    // User already loaded from server-side auth
                    await this.loadPengaduanList();
                },

                async loadUser() {
                    // User already loaded from server-side auth
                    return true;
                },

                async loadPengaduanList() {
                    // Placeholder - dapat diisi dengan API call jika diperlukan
                    this.pengaduanList = [
                        {
                            id: 1,
                            judul: 'Bullying verbal di kantin',
                            kategori: 'verbal',
                            status: 'disetujui_walikelas',
                            status_label: 'Disetujui Wali Kelas',
                            created_at: '2024-01-15 10:30'
                        },
                        {
                            id: 2,
                            judul: 'Kekerasan fisik di lapangan',
                            kategori: 'fisik',
                            status: 'ditindak_kesiswaan',
                            status_label: 'Ditindak Kesiswaan',
                            created_at: '2024-01-14 14:15'
                        }
                    ];
                },

                getPageTitle() {
                    const titles = {
                        'dashboard': 'Dashboard',
                        'pengaduan-form': 'Buat Pengaduan',
                        'pengaduan-list': 'Daftar Pengaduan',
                        'laporan': 'Laporan',
                        'user-list': 'Manajemen User',
                        'guru-list': 'Manajemen Guru',
                        'siswa-list': 'Manajemen Siswa',
                        'master-data': 'Master Data',
                        'audit-log': 'Audit Log',
                    };
                    return titles[this.currentPage] || 'Dashboard';
                },

                async submitPengaduan() {
                    this.isSubmitting = true;
                    try {
                        const formData = new FormData();
                        formData.append('judul', this.form.judul);
                        formData.append('kategori', this.form.kategori);
                        formData.append('kronologi', this.form.kronologi);
                        formData.append('lokasi', this.form.lokasi);
                        formData.append('tanggal_kejadian', this.form.tanggal_kejadian);
                        formData.append('terlapor', this.form.terlapor);
                        formData.append('kelas_terlapor', this.form.kelas_terlapor);
                        formData.append('is_anonim', this.form.is_anonim);

                        for (let i = 0; i < this.form.bukti.length; i++) {
                            formData.append('bukti[]', this.form.bukti[i]);
                        }

                        const response = await fetch('/api/pengaduan', {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                            },
                            body: formData
                        });

                        if (response.ok) {
                            alert('Pengaduan berhasil dikirim!');
                            this.form = {
                                judul: '', kategori: '', kronologi: '', lokasi: '', tanggal_kejadian: '',
                                terlapor: '', kelas_terlapor: '', is_anonim: false, bukti: []
                            };
                            this.currentPage = 'pengaduan-list';
                            await this.loadPengaduanList();
                        } else {
                            const error = await response.json();
                            alert('Error: ' + error.message);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat mengirim pengaduan');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                handleFileUpload(event) {
                    event.preventDefault();
                    const files = event.dataTransfer?.files || event.target.files;
                    if (files) {
                        for (let file of files) {
                            if (file.size <= 10 * 1024 * 1024) {
                                this.form.bukti.push(file);
                            } else {
                                alert('File ' + file.name + ' terlalu besar!');
                            }
                        }
                    }
                },

                viewPengaduan(id) {
                    // Placeholder untuk view detail
                    alert('Lihat detail pengaduan ' + id);
                },

                getCategoryBadgeClass(kategori) {
                    const classes = {
                        'verbal': 'bg-yellow-100 text-yellow-800',
                        'fisik': 'bg-red-100 text-red-800',
                        'siber': 'bg-purple-100 text-purple-800',
                        'lainnya': 'bg-gray-100 text-gray-800',
                    };
                    return classes[kategori] || 'bg-gray-100 text-gray-800';
                },

                getStatusBadgeClass(status) {
                    const classes = {
                        'menunggu_persetujuan': 'bg-yellow-100 text-yellow-800',
                        'disetujui_walikelas': 'bg-blue-100 text-blue-800',
                        'ditolak_walikelas': 'bg-red-100 text-red-800',
                        'ditindak_kesiswaan': 'bg-orange-100 text-orange-800',
                        'selesai': 'bg-green-100 text-green-800',
                    };
                    return classes[status] || 'bg-gray-100 text-gray-800';
                },

                async logout() {
                    if (confirm('Yakin ingin logout?')) {
                        try {
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '{{ route("logout") }}';
                            
                            const csrf = document.createElement('input');
                            csrf.type = 'hidden';
                            csrf.name = '_token';
                            csrf.value = '{{ csrf_token() }}';
                            
                            form.appendChild(csrf);
                            document.body.appendChild(form);
                            form.submit();
                        } catch (error) {
                            console.error('Error:', error);
                        }
                    }
                },

                getToken() {
                    return '{{ Auth::user() ? Auth::user()->id : "" }}';
                }
            }
        }

        // Initialize app when page loads
        document.addEventListener('DOMContentLoaded', () => {
            // App initialized with server-side session auth

</html>
