<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Kesehatan KDKMP - Tanjung Agung</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 selection:bg-cyan-500 selection:text-slate-900">

    <!-- TOP ANNOUNCEMENT BAR -->
    <div class="bg-gradient-to-r from-cyan-600 to-blue-600 text-center py-2 px-4 text-xs font-semibold tracking-wide uppercase text-white">
        <i class="fa-solid fa-bullhorn mr-2 animate-pulse"></i> Info: Pendaftaran Online Dibuka 24 Jam Melalui Sistem WhatsApp Terintegrasi
    </div>

    <!-- HEADER / NAVIGATION -->
    <header class="border-b border-slate-800 bg-slate-900/80 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="bg-gradient-to-tr from-cyan-500 to-blue-600 p-2.5 rounded-xl shadow-lg shadow-cyan-500/20">
                    <i class="fa-solid fa-square-h text-xl text-white"></i>
                </div>
                <div>
                    <span class="text-lg font-bold tracking-tight block text-white">KDKMP HEALTH</span>
                    <span class="text-xs text-slate-400 block -mt-1">Desa Tanjung Agung</span>
                </div>
            </div>
            <nav class="hidden lg:flex items-center gap-8 text-sm font-medium text-slate-300">
                <a href="#fitur" class="hover:text-cyan-400 transition">E-Layanan</a>
                <a href="#antrean" class="hover:text-cyan-400 transition">Live Antrean</a>
                <a href="#pendaftaran" class="hover:text-cyan-400 transition">Cek Dokter</a>
                <a href="#lokasi" class="hover:text-cyan-400 transition">Kontak</a>
            </nav>
            <div>
                <a href="https://wa.me/628123456789" class="bg-slate-800 border border-slate-700 hover:border-cyan-500 hover:text-cyan-400 px-5 py-2.5 rounded-xl text-sm font-medium transition flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp text-green-400"></i> Hubungi Admin
                </a>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT CONTAINER -->
    <main class="max-w-7xl mx-auto px-6 py-12">
        
        <!-- LAYOUT BARU: SPLIT HERO SECTION WITH WIDGET -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center mb-20">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 bg-slate-800 border border-slate-700 rounded-full px-4 py-1.5 text-xs text-cyan-400 font-medium">
                    <span class="w-2 h-2 rounded-full bg-cyan-400 animate-ping"></span> Modern & Terintegrasi
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                    Sistem Informasi & <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-blue-500">Layanan Kesehatan</span> Desa
                </h1>
                <p class="text-slate-400 text-lg max-w-xl">
                    Selamat datang di portal resmi Klinik KDKMP Desa Tanjung Agung. Akses jadwal dokter, cek status antrean, dan lakukan konsultasi jauh lebih cepat.
                </p>
                <div class="pt-2 flex flex-wrap gap-4">
                    <a href="#pendaftaran" class="bg-gradient-to-r from-cyan-500 to-blue-600 text-white font-semibold px-6 py-3.5 rounded-xl shadow-lg shadow-cyan-500/20 hover:opacity-90 transition">
                        Mulai Konsultasi
                    </a>
                    <a href="#antrean" class="bg-slate-800 border border-slate-700 text-slate-300 hover:text-white px-6 py-3.5 rounded-xl font-semibold transition">
                        Pantau Antrean
                    </a>
                </div>
            </div>
            
            <!-- HERO WIDGET: LIVE ANTREAN SIMULATION -->
            <div id="antrean" class="lg:col-span-5 bg-gradient-to-b from-slate-800 to-slate-900 border border-slate-700 p-8 rounded-2xl shadow-xl relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-cyan-500/10 rounded-full blur-2xl"></div>
                <div class="flex justify-between items-center mb-6">
                    <h3 class="font-bold text-white tracking-wide uppercase text-sm">Status Antrean Hari Ini</h3>
                    <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 text-xs px-2.5 py-1 rounded-md flex items-center gap-1.5 font-medium">
                        <span class="w-1.5 h-1.5 bg-emerald-400 rounded-full animate-pulse"></span> LIVE
                    </span>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800">
                        <span class="text-xs text-slate-400 block mb-1">Poli Umum</span>
                        <span class="text-3xl font-black text-cyan-400">A-14</span>
                        <span class="text-[10px] text-slate-500 block mt-1">Sedang Diperiksa</span>
                    </div>
                    <div class="bg-slate-900/60 p-4 rounded-xl border border-slate-800">
                        <span class="text-xs text-slate-400 block mb-1">Poli KIA/KB</span>
                        <span class="text-3xl font-black text-blue-400">B-06</span>
                        <span class="text-[10px] text-slate-500 block mt-1">Sedang Diperiksa</span>
                    </div>
                </div>
                <div class="bg-slate-900/40 border border-slate-800 rounded-xl p-4 text-center">
                    <p class="text-xs text-slate-400">Total Antrean Tersisa: <span class="text-white font-bold">5 Orang lagi</span></p>
                </div>
            </div>
        </section>

        <!-- LAYOUT BARU: GRID FITUR KARTU VERTIKAL -->
        <section id="fitur" class="py-12 border-t border-slate-800">
            <div class="mb-12">
                <h2 class="text-2xl font-bold text-white">Layanan Unggulan Digital</h2>
                <p class="text-sm text-slate-400 mt-1">Fasilitas medis terpadu yang disediakan untuk seluruh warga Tanjung Agung.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Card 1 -->
                <div class="bg-slate-800/40 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition group">
                    <div class="w-12 h-12 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center text-xl mb-6 group-hover:bg-cyan-500 group-hover:text-slate-900 transition duration-300">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                    <h4 class="font-bold text-white mb-2 text-lg">Rekam Medis Desa</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Pencatatan riwayat kesehatan warga secara aman untuk mempercepat proses penanganan medis.</p>
                </div>
                <!-- Card 2 -->
                <div class="bg-slate-800/40 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition group">
                    <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center text-xl mb-6 group-hover:bg-blue-500 group-hover:text-slate-900 transition duration-300">
                        <i class="fa-solid fa-capsules"></i>
                    </div>
                    <h4 class="font-bold text-white mb-2 text-lg">Apotek Terbuka</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Penyediaan obat rutin berkoordinasi dengan dinkes, gratis atau tersubsidi bagi pemegang kartu jaminan.</p>
                </div>
                <!-- Card 3 -->
                <div class="bg-slate-800/40 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition group">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center text-xl mb-6 group-hover:bg-purple-500 group-hover:text-slate-900 transition duration-300">
                        <i class="fa-solid fa-person-breastfeeding"></i>
                    </div>
                    <h4 class="font-bold text-white mb-2 text-lg">Posyandu & KIA</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Monitoring tumbuh kembang anak, pemenuhan gizi stunting, dan cek berkala ibu hamil.</p>
                </div>
                <!-- Card 4 -->
                <div class="bg-slate-800/40 border border-slate-800 p-6 rounded-2xl hover:border-slate-700 transition group">
                    <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center text-xl mb-6 group-hover:bg-amber-500 group-hover:text-slate-900 transition duration-300">
                        <i class="fa-solid fa-truck-medical"></i>
                    </div>
                    <h4 class="font-bold text-white mb-2 text-lg">Ambulan Siaga</h4>
                    <p class="text-slate-400 text-sm leading-relaxed">Layanan penjemputan darurat bagi pasien kritis di wilayah Desa Tanjung Agung dan sekitarnya.</p>
                </div>
            </div>
        </section>

        <!-- LAYOUT BARU: INTERACTIVE INTERACTION BLOCK -->
        <section id="pendaftaran" class="py-12 border-t border-slate-800 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-4 space-y-4">
                <h2 class="text-2xl font-bold text-white">Cek Jadwal Aktif</h2>
                <p class="text-sm text-slate-400">Pilih poli pelayanan di samping untuk memvalidasi jam operasional terkini di klinik desa.</p>
                <div class="p-4 bg-slate-800/60 border border-slate-700 rounded-xl text-xs text-amber-400 flex gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-0.5"></i>
                    <span>Pendaftaran tatap muka langsung ditutup 30 menit sebelum jam operasional berakhir.</span>
                </div>
            </div>
            
            <!-- FORM/WIDGET INTERAKTIF (JAVASCRIPT TERINTEGRASI) -->
            <div class="lg:col-span-8 bg-slate-800/20 border border-slate-800 p-6 rounded-2xl">
                <div class="mb-4">
                    <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">Pilih Kategori Poli</label>
                    <select id="poliSelect" onchange="updateJadwal()" class="w-full bg-slate-900 border border-slate-700 rounded-xl px-4 py-3 text-white focus:outline-none focus:border-cyan-500 transition">
                        <option value="umum">Poli Umum (Senin s/d Jumat)</option>
                        <option value="kia">Poli Ibu & Anak / KB (Selasa & Kamis)</option>
                        <option value="gigi">Poli Gigi Bersama (Rabu & Sabtu)</option>
                    </select>
                </div>
                <div class="bg-slate-900 p-4 rounded-xl border border-slate-800">
                    <span class="text-xs text-slate-500 block">Jam Operasional Terpilih:</span>
                    <span id="jamOperasional" class="text-lg font-bold text-white block mt-1"><i class="fa-regular fa-clock text-cyan-400 mr-2"></i>08:00 - 14:00 WIB</span>
                    <div class="mt-4 pt-4 border-t border-slate-800/60 flex items-center justify-between flex-wrap gap-2">
                        <span class="text-xs text-slate-400">Status Hari Ini: <strong class="text-emerald-400">Buka</strong></span>
                        <button onclick="alert('Membuka Hubungan WhatsApp Pendaftaran...')" class="bg-cyan-500 hover:bg-cyan-600 text-slate-900 text-xs font-bold px-4 py-2 rounded-lg transition">Ambil Nomor Via WA</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- LAYOUT BARU: FOOTER / KONTAK SPLIT HORIZONTAL -->
        <section id="lokasi" class="py-12 border-t border-slate-800 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <h5 class="text-white font-bold mb-3">Klinik KDKMP Tanjung Agung</h5>
                <p class="text-slate-400 leading-relaxed text-xs">Pusat layanan kesehatan primer yang dikelola swadaya dan didukung perangkat desa untuk mempermudah akses medis masyarakat desa.</p>
            </div>
            <div>
                <h5 class="text-white font-bold mb-3">Kontak Darurat</h5>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><i class="fa-solid fa-phone text-cyan-400 mr-2"></i> Hotline: (0733) 123456</li>
                    <li><i class="fa-brands fa-whatsapp text-cyan-400 mr-2"></i> WhatsApp: 0812-3456-789</li>
                    <li><i class="fa-regular fa-envelope text-cyan-400 mr-2"></i> support@kdkmp-tanjungagung.id</li>
                </ul>
            </div>
            <div>
                <h5 class="text-white font-bold mb-3">Alamat Fisik</h5>
                <p class="text-slate-400 text-xs leading-relaxed">
                    Jl. Lintas Sumatera No. 45, Area Kantor Desa, Kec. Tanjung Agung, Kabupaten Muara Enim, Sumatera Selatan.
                </p>
            </div>
        </section>

    </main>

    <!-- FOOTER MINI -->
    <footer class="bg-slate-950 text-slate-600 py-6 text-center text-xs border-t border-slate-900">
        &copy; 2026 Portal Kesehatan KDKMP Desa Tanjung Agung. All Rights Reserved. Dashboard System v1.2.
    </footer>

    <!-- LOGIC SEDERHANA UNTUK UPDATE JADWAL -->
    <script>
        function updateJadwal() {
            const select = document.getElementById('poliSelect').value;
            const jamTxt = document.getElementById('jamOperasional');
            
            if (select === 'umum') {
                jamTxt.innerHTML = '<i class="fa-regular fa-clock text-cyan-400 mr-2"></i>08:00 - 14:00 WIB';
            } else if (select === 'kia') {
                jamTxt.innerHTML = '<i class="fa-regular fa-clock text-blue-400 mr-2"></i>08:30 - 12:00 WIB';
            } else if (select === 'gigi') {
                jamTxt.innerHTML = '<i class="fa-regular fa-clock text-purple-400 mr-2"></i>09:00 - 13:00 WIB';
            }
        }
    </script>
</body>
</html>