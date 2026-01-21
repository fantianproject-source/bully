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
    <div x-data="dashboardApp()" x-cloak class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-blue-600 to-blue-800 text-white fixed left-0 top-0 h-screen overflow-y-auto shadow-xl">
            <div class="p-6 border-b border-blue-500">
                <h1 class="text-2xl font-bold">Pengaduan Bullying</h1>
                <p class="text-blue-100 text-xs mt-1">Platform Pelaporan Sekolah</p>
            </div>

            <div class="p-6 border-b border-blue-500">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-300 rounded-full flex items-center justify-center">
                        <i class="bi bi-person text-blue-800"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-sm" x-text="userName"></p>
                        <p class="text-xs text-blue-200" x-text="'(' + userRole.toUpperCase() + ')'"></p>
                    </div>
                </div>
            </div>

            <nav class="mt-4 space-y-2 px-4">
                <!-- Dashboard -->
                <button @click="currentPage = 'dashboard'"
                    :class="currentPage === 'dashboard' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                    class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                    <i class="bi bi-speedometer2 w-5 h-5 mr-3"></i> Dashboard
                </button>

                <!-- Siswa Menu -->
                <template x-if="userRole === 'siswa'">
                    <div class="space-y-2">
                        <p class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-4 mt-4">Menu Siswa</p>
                        <button @click="currentPage = 'pengaduan-form'"
                            :class="currentPage === 'pengaduan-form' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-plus-circle w-5 h-5 mr-3"></i> Buat Pengaduan
                        </button>
                        <button @click="currentPage = 'pengaduan-list'"
                            :class="currentPage === 'pengaduan-list' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-list-check w-5 h-5 mr-3"></i> Pengaduan Saya
                        </button>
                    </div>
                </template>

                <!-- Guru Menu -->
                <template x-if="userRole === 'guru'">
                    <div class="space-y-2">
                        <p class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-4 mt-4">Menu Guru/Wali Kelas</p>
                        <button @click="currentPage = 'pengaduan-approval'"
                            :class="currentPage === 'pengaduan-approval' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-check-circle w-5 h-5 mr-3"></i> Persetujuan Pengaduan
                        </button>
                        <button @click="currentPage = 'rombel-siswa'"
                            :class="currentPage === 'rombel-siswa' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-people w-5 h-5 mr-3"></i> Data Siswa Rombel
                        </button>
                    </div>
                </template>

                <!-- Kesiswaan Menu -->
                <template x-if="userRole === 'kesiswaan'">
                    <div class="space-y-2">
                        <p class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-4 mt-4">Menu Kesiswaan/BK</p>
                        <button @click="currentPage = 'pengaduan-handle'"
                            :class="currentPage === 'pengaduan-handle' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-tools w-5 h-5 mr-3"></i> Tindakan Pengaduan
                        </button>
                        <button @click="currentPage = 'laporan-bulanan'"
                            :class="currentPage === 'laporan-bulanan' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-bar-chart w-5 h-5 mr-3"></i> Laporan Bulanan
                        </button>
                    </div>
                </template>

                <!-- Admin Menu -->
                <template x-if="userRole === 'admin'">
                    <div class="space-y-2">
                        <p class="text-xs text-blue-300 uppercase tracking-wider font-semibold px-4 mt-4">Menu Admin</p>
                        <button @click="currentPage = 'all-pengaduan'"
                            :class="currentPage === 'all-pengaduan' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-file-earmark-text w-5 h-5 mr-3"></i> Semua Pengaduan
                        </button>
                        <button @click="currentPage = 'audit-log'"
                            :class="currentPage === 'audit-log' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-clock-history w-5 h-5 mr-3"></i> Audit Log
                        </button>
                        <button @click="currentPage = 'manajemen-user'"
                            :class="currentPage === 'manajemen-user' ? 'bg-blue-500 text-white' : 'text-blue-100 hover:bg-blue-500'"
                            class="w-full flex items-center px-4 py-3 rounded-lg transition text-left">
                            <i class="bi bi-person-gear w-5 h-5 mr-3"></i> Manajemen User
                        </button>
                    </div>
                </template>

                <!-- Logout -->
                <div class="border-t border-blue-500 mt-6 pt-6">
                    <form action="/logout" method="POST" class="flex items-center justify-center">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center px-4 py-3 bg-red-500 hover:bg-red-600 text-white rounded-lg transition">
                            <i class="bi bi-box-arrow-right w-5 h-5 mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 ml-64 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800" x-text="pageTitle"></h2>
                <p class="text-gray-600 mt-1" x-text="pageSubtitle"></p>
            </div>

            <!-- Dashboard Home -->
            <template x-if="currentPage === 'dashboard'">
                <div class="space-y-6">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-sm">Total Pengaduan</p>
                                    <p class="text-3xl font-bold text-blue-600" x-text="stats.total || 0"></p>
                                </div>
                                <i class="bi bi-file-earmark-text text-4xl text-blue-200"></i>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-sm">Menunggu Persetujuan</p>
                                    <p class="text-3xl font-bold text-yellow-600" x-text="stats.pending || 0"></p>
                                </div>
                                <i class="bi bi-hourglass-split text-4xl text-yellow-200"></i>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-sm">Disetujui Guru</p>
                                    <p class="text-3xl font-bold text-blue-600" x-text="stats.approved || 0"></p>
                                </div>
                                <i class="bi bi-check-circle text-4xl text-blue-200"></i>
                            </div>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-gray-600 text-sm">Selesai</p>
                                    <p class="text-3xl font-bold text-green-600" x-text="stats.completed || 0"></p>
                                </div>
                                <i class="bi bi-check2-all text-4xl text-green-200"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                        <div class="space-y-4">
                            <template x-for="activity in recentActivities" :key="activity.id">
                                <div class="flex items-start border-l-4 border-blue-500 pl-4 py-2">
                                    <div class="flex-1">
                                        <p class="font-semibold text-gray-800" x-text="activity.title"></p>
                                        <p class="text-sm text-gray-600" x-text="activity.description"></p>
                                        <p class="text-xs text-gray-500 mt-1" x-text="activity.timestamp"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Pengaduan Form (Siswa) -->
            <template x-if="currentPage === 'pengaduan-form'">
                <div class="bg-white p-6 rounded-lg shadow max-w-3xl">
                    <form @submit="submitPengaduan($event)">
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Judul Pengaduan</label>
                                <input type="text" x-model="form.title" placeholder="Contoh: Bullying Verbal oleh Teman Sekelas"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    required>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Pengaduan</label>
                                <select x-model="form.type"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="bullying">Bullying</option>
                                    <option value="kekerasan">Kekerasan</option>
                                    <option value="pelecehan">Pelecehan</option>
                                    <option value="pengucilan">Pengucilan</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Detail</label>
                                <textarea x-model="form.description" rows="6"
                                    placeholder="Jelaskan kejadian secara detail, termasuk tanggal, waktu, dan lokasi..."
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    required></textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama/Identitas Target</label>
                                <input type="text" x-model="form.target_name" placeholder="Nama siswa yang diadukan (optional)"
                                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Upload Bukti (Optional)</label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:border-blue-500 transition"
                                    @dragover.prevent="dragover = true" @dragleave="dragover = false" @drop.prevent="handleFileDrop($event)"
                                    :class="dragover ? 'bg-blue-50 border-blue-500' : ''">
                                    <input type="file" multiple @change="handleFileSelect($event)" class="hidden" x-ref="fileInput">
                                    <div @click="$refs.fileInput.click()">
                                        <i class="bi bi-cloud-arrow-up text-4xl text-gray-400"></i>
                                        <p class="text-gray-600 mt-2">Drag file ke sini atau klik untuk memilih</p>
                                        <p class="text-xs text-gray-500 mt-1">Max 10MB per file (foto, video, PDF, dokumen)</p>
                                    </div>
                                </div>
                                <div class="mt-4 space-y-2">
                                    <template x-for="(file, index) in form.files" :key="index">
                                        <div class="flex items-center justify-between bg-gray-100 p-3 rounded">
                                            <span class="text-sm" x-text="file.name"></span>
                                            <button type="button" @click="form.files.splice(index, 1)" class="text-red-600 hover:text-red-800">
                                                <i class="bi bi-x"></i>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="flex gap-4 pt-4">
                                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg font-semibold transition">
                                    <i class="bi bi-send mr-2"></i>Kirim Pengaduan
                                </button>
                                <button type="button" @click="currentPage = 'dashboard'" class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 py-2 rounded-lg font-semibold transition">
                                    Batal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </template>

            <!-- Pengaduan List (Siswa) -->
            <template x-if="currentPage === 'pengaduan-list'">
                <div class="space-y-4">
                    <template x-for="pengaduan in pengaduanList" :key="pengaduan.id">
                        <div class="bg-white p-6 rounded-lg shadow hover:shadow-md transition cursor-pointer" @click="viewPengaduanDetail(pengaduan.id)">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <h3 class="text-lg font-semibold text-gray-800" x-text="pengaduan.title"></h3>
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold" 
                                            :class="pengaduan.status === 'menunggu' ? 'bg-yellow-100 text-yellow-800' :
                                                     pengaduan.status === 'disetujui_walikelas' ? 'bg-blue-100 text-blue-800' :
                                                     pengaduan.status === 'ditindak_kesiswaan' ? 'bg-purple-100 text-purple-800' :
                                                     'bg-green-100 text-green-800'"
                                            x-text="pengaduan.status_label"></span>
                                        <span class="px-3 py-1 bg-gray-100 text-gray-800 rounded-full text-xs font-semibold" x-text="pengaduan.type_label"></span>
                                    </div>
                                    <p class="text-gray-600 text-sm mb-3" x-text="pengaduan.description.substring(0, 150) + '...'"></p>
                                    <div class="flex items-center gap-6 text-sm text-gray-500">
                                        <span><i class="bi bi-calendar mr-1"></i><span x-text="new Date(pengaduan.created_at).toLocaleDateString('id-ID')"></span></span>
                                        <span><i class="bi bi-chat-dots mr-1"></i><span x-text="pengaduan.responses_count || 0"></span> Balasan</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
                <template x-if="pengaduanList.length === 0">
                    <div class="bg-gray-100 rounded-lg p-12 text-center">
                        <i class="bi bi-inbox text-6xl text-gray-400"></i>
                        <p class="text-gray-600 mt-4">Belum ada pengaduan yang dibuat</p>
                    </div>
                </template>
            </template>

            <!-- More pages will be added here... -->
            <!-- Pengaduan Approval (Guru) -->
            <template x-if="currentPage === 'pengaduan-approval'">
                <div class="space-y-4">
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Pengaduan yang Menunggu Persetujuan</h3>
                        <template x-for="pengaduan in pengaduanApprovalList" :key="pengaduan.id">
                            <div class="border border-gray-200 rounded-lg p-4 mb-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div>
                                        <h4 class="font-semibold text-gray-800" x-text="pengaduan.title"></h4>
                                        <p class="text-sm text-gray-600 mt-1">Dari: <span x-text="pengaduan.user.name" class="font-semibold"></span></p>
                                    </div>
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-xs font-semibold">Menunggu</span>
                                </div>
                                <p class="text-gray-700 text-sm mb-3" x-text="pengaduan.description.substring(0, 200) + '...'"></p>
                                <div class="flex gap-3">
                                    <button @click="approvePengaduan(pengaduan.id)" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-semibold transition">
                                        <i class="bi bi-check-circle mr-1"></i>Setujui
                                    </button>
                                    <button @click="rejectPengaduan(pengaduan.id)" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm font-semibold transition">
                                        <i class="bi bi-x-circle mr-1"></i>Tolak
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            <!-- Laporan Bulanan (Kesiswaan) -->
            <template x-if="currentPage === 'laporan-bulanan'">
                <div class="space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Laporan Bulan Ini</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Total Pengaduan:</span>
                                    <span class="font-bold" x-text="monthlyReport.current.total || 0"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Bullying:</span>
                                    <span class="font-bold" x-text="monthlyReport.current.bullying || 0"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Kekerasan:</span>
                                    <span class="font-bold" x-text="monthlyReport.current.kekerasan || 0"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Pelecehan:</span>
                                    <span class="font-bold" x-text="monthlyReport.current.pelecehan || 0"></span>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">Perbandingan Bulan Lalu</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Total Pengaduan:</span>
                                    <span class="font-bold" x-text="monthlyReport.previous.total || 0"></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600">Peningkatan:</span>
                                    <span class="font-bold" :class="monthlyReport.difference > 0 ? 'text-red-600' : 'text-green-600'" x-text="(monthlyReport.difference > 0 ? '+' : '') + monthlyReport.difference"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            <!-- Audit Log (Admin) -->
            <template x-if="currentPage === 'audit-log'">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-800">User</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-800">Action</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-800">Model</th>
                                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-800">Waktu</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y">
                                <template x-for="log in auditLogs" :key="log.id">
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 text-sm" x-text="log.user?.name || 'System'"></td>
                                        <td class="px-6 py-4 text-sm"><span class="px-3 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold" x-text="log.action"></span></td>
                                        <td class="px-6 py-4 text-sm" x-text="log.model_type + ' #' + log.model_id"></td>
                                        <td class="px-6 py-4 text-sm text-gray-600" x-text="new Date(log.created_at).toLocaleString('id-ID')"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </template>
        </main>
    </div>

    <script>
        function dashboardApp() {
            return {
                currentPage: 'dashboard',
                userName: '{{ auth()->user()->name }}',
                userRole: '{{ auth()->user()->role->name }}',
                dragover: false,
                stats: {
                    total: 0,
                    pending: 0,
                    approved: 0,
                    completed: 0
                },
                form: {
                    title: '',
                    type: '',
                    description: '',
                    target_name: '',
                    files: []
                },
                pengaduanList: [],
                pengaduanApprovalList: [],
                recentActivities: [],
                monthlyReport: {
                    current: {},
                    previous: {},
                    difference: 0
                },
                auditLogs: [],

                get pageTitle() {
                    const titles = {
                        'dashboard': 'Dashboard',
                        'pengaduan-form': 'Buat Pengaduan Baru',
                        'pengaduan-list': 'Pengaduan Saya',
                        'pengaduan-approval': 'Persetujuan Pengaduan',
                        'pengaduan-handle': 'Tindakan Pengaduan',
                        'rombel-siswa': 'Data Siswa Rombel',
                        'laporan-bulanan': 'Laporan Bulanan',
                        'audit-log': 'Audit Log',
                        'all-pengaduan': 'Semua Pengaduan',
                        'manajemen-user': 'Manajemen User'
                    };
                    return titles[this.currentPage] || 'Dashboard';
                },

                get pageSubtitle() {
                    const subtitles = {
                        'dashboard': 'Ringkasan informasi terkini',
                        'pengaduan-form': 'Laporkan kasus bullying dengan detail yang jelas',
                        'pengaduan-list': 'Daftar pengaduan yang telah Anda kirimkan',
                        'pengaduan-approval': 'Review pengaduan dari siswa Anda',
                        'pengaduan-handle': 'Tangani pengaduan yang sudah disetujui',
                        'laporan-bulanan': 'Analisis pengaduan bulan ini vs bulan lalu'
                    };
                    return subtitles[this.currentPage] || '';
                },

                async init() {
                    await this.loadDashboardData();
                    if (this.userRole === 'siswa') {
                        await this.loadPengaduanList();
                    } else if (this.userRole === 'guru') {
                        await this.loadPengaduanApprovalList();
                    } else if (this.userRole === 'kesiswaan') {
                        await this.loadMonthlyReport();
                    } else if (this.userRole === 'admin') {
                        await this.loadAuditLogs();
                    }
                },

                async loadDashboardData() {
                    try {
                        const response = await fetch('/api/dashboard', {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken()
                            }
                        });
                        const data = await response.json();
                        this.stats = data.stats;
                        this.recentActivities = data.recentActivities || [];
                    } catch (error) {
                        console.error('Error loading dashboard:', error);
                    }
                },

                async loadPengaduanList() {
                    try {
                        const response = await fetch('/api/pengaduan/siswa', {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken()
                            }
                        });
                        const data = await response.json();
                        this.pengaduanList = data.data || [];
                    } catch (error) {
                        console.error('Error loading pengaduan list:', error);
                    }
                },

                async loadPengaduanApprovalList() {
                    try {
                        const response = await fetch('/api/pengaduan/guru', {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken()
                            }
                        });
                        const data = await response.json();
                        this.pengaduanApprovalList = data.data || [];
                    } catch (error) {
                        console.error('Error loading approval list:', error);
                    }
                },

                async loadMonthlyReport() {
                    try {
                        const response = await fetch('/api/laporan/bulanan', {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken()
                            }
                        });
                        const data = await response.json();
                        this.monthlyReport = data;
                    } catch (error) {
                        console.error('Error loading monthly report:', error);
                    }
                },

                async loadAuditLogs() {
                    try {
                        const response = await fetch('/api/laporan/audit-log', {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken()
                            }
                        });
                        const data = await response.json();
                        this.auditLogs = data.data || [];
                    } catch (error) {
                        console.error('Error loading audit logs:', error);
                    }
                },

                async submitPengaduan(event) {
                    event.preventDefault();
                    // Implementation here
                    alert('Pengaduan berhasil dikirim!');
                    this.currentPage = 'pengaduan-list';
                },

                async approvePengaduan(id) {
                    try {
                        const response = await fetch(`/api/pengaduan/${id}/approve`, {
                            method: 'POST',
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                approval_notes: 'Pengaduan disetujui'
                            })
                        });
                        if (response.ok) {
                            alert('Pengaduan berhasil disetujui');
                            await this.loadPengaduanApprovalList();
                        }
                    } catch (error) {
                        console.error('Error approving pengaduan:', error);
                    }
                },

                async rejectPengaduan(id) {
                    // Implementation here
                    alert('Pengaduan ditolak');
                },

                viewPengaduanDetail(id) {
                    // Implementation here
                    alert('View detail untuk pengaduan #' + id);
                },

                handleFileSelect(event) {
                    for (let file of event.target.files) {
                        this.form.files.push(file);
                    }
                },

                handleFileDrop(event) {
                    this.dragover = false;
                    for (let file of event.dataTransfer.files) {
                        this.form.files.push(file);
                    }
                },

                getToken() {
                    // In real implementation, get CSRF token or API token
                    return document.querySelector('meta[name="csrf-token"]')?.content || '';
                }
            };
        }

        // Initialize app
        document.addEventListener('DOMContentLoaded', function() {
            const app = dashboardApp();
            app.init();
        });
    </script>
</body>

</html>
