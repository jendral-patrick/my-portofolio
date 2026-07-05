<?php
// 3. Konfigurasi Koneksi Database & Handler Form
$host = 'localhost';
$dbname = 'portfolio_db';
$username = 'root'; // Sesuaikan jika database kamu pakai password
$password = ''; 

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = strip_tags(trim($_POST['name'] ?? ''));
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $message = strip_tags(trim($_POST['message'] ?? ''));

    if ($name && $email && $message) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $pdo->prepare("INSERT INTO contacts (name, email, message) VALUES (:name, :email, :message)");
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':message' => $message
            ]);
            $message_sent = true;
        } catch (PDOException $e) {
            $error_message = "Gagal menyimpan pesan. Silakan coba lagi nanti.";
        }
    } else {
        $error_message = "Semua field wajib diisi dengan benar.";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Portfolio</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkBg: '#0f172a', // Slate 900
                        darkCard: '#1e293b', // Slate 800
                        accent: '#38bdf8', // Sky 400
                    }
                }
            }
        }
    </script>
    <style>
        /* Animasi Reveal on Scroll */
        .reveal {
            position: relative;
            transform: translateY(30px);
            opacity: 0;
            transition: all 0.8s ease;
        }
        .reveal.active {
            transform: translateY(0px);
            opacity: 1;
        }
    </style>
</head>
<body class="bg-darkBg text-slate-100 font-sans selection:bg-accent selection:text-darkBg">

    <!-- Navbar -->
    <nav class="fixed top-0 left-0 w-full z-50 bg-darkBg/80 backdrop-blur-md border-b border-slate-800">
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="#" class="text-xl font-bold tracking-wider text-white">PORT<span class="text-accent">FOLIO.</span></a>
            <div class="hidden md:flex space-x-8 text-sm font-medium text-slate-400">
                <a href="#home" class="hover:text-accent transition-colors">Home</a>
                <a href="#projects" class="hover:text-accent transition-colors">Projects</a>
                <a href="#about" class="hover:text-accent transition-colors">About</a>
                <a href="#contact" class="hover:text-accent transition-colors">Contact</a>
            </div>
        </div>
    </nav>

   <!-- Hero Section -->
    <section id="home" class="min-h-screen flex items-center px-6 pt-20 max-w-6xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center w-full">
            
            <!-- Kolom Kiri: Teks Deskripsi -->
            <div class="order-2 md:order-1">
                <p class="text-accent font-mono text-sm mb-3 tracking-widest">HI THERE, I AM</p>
                <h1 class="text-4xl md:text-6xl font-bold text-white tracking-tight mb-4">
                    Daffa Islamy <span class="block text-slate-400 text-3xl md:text-4xl mt-2">Junior Developer & Graphic Designer.</span>
                </h1>
                <p class="text-slate-400 max-w-xl text-base mb-8 leading-relaxed">
                    Sebagai Junior Web Developer & Graphic Designer, saya fokus membangun aplikasi web & desain, fungsional, dan berperforma optimal. Memadukan arsitektur modern dengan desain antarmuka yang intuitif untuk menciptakan pengalaman digital yang menarik.
                </p>
                <div class="flex space-x-4">
                    <a href="#projects" class="px-6 py-3 bg-accent text-darkBg font-semibold text-sm rounded shadow-lg shadow-accent/20 hover:bg-sky-300 transition-all transform hover:-translate-y-0.5">Lihat Project</a>
                    <a href="#contact" class="px-6 py-3 border border-slate-700 text-slate-300 font-semibold text-sm rounded hover:bg-slate-800 hover:border-slate-600 transition-all transform hover:-translate-y-0.5">Hubungi Saya</a>
                </div>
            </div>

            <!-- Kolom Kanan: Foto Pribadi Berbingkai -->
            <div class="order-1 md:order-2 flex justify-center">
                <div class="relative group">
                    <!-- Bingkai Efek Glow di Belakang Foto -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-accent to-emerald-500 rounded-2xl blur opacity-30 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    
                    <!-- Bingkai Utama & Kontainer Foto -->
                    <div class="relative w-64 h-64 md:w-80 md:h-80 bg-darkCard border border-slate-850 rounded-2xl p-3 flex flex-col justify-between items-center shadow-2xl">
                        <div class="w-full h-[82%] rounded-xl overflow-hidden bg-slate-900 border border-slate-700/50">
                            <!-- Ganti 'foto-kamu.jpg' dengan path file foto aslimu -->
                            <img src="formal.jpeg" alt="Daffa Islamy" class="w-full h-full object-cover object-center filter grayscale contrast-125 hover:grayscale-0 transition-all duration-500">
                        </div>
                        <!-- Label Nama di Bawah Bingkai -->
                        <span class="text-xs font-mono text-slate-400 tracking-widest py-1">DAFFA ISLAMY</span>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- Projects Section (Bento / Grid Layout Modern) -->
    <section id="projects" class="py-24 px-6 max-w-6xl mx-auto section reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-accent font-mono text-xs tracking-widest block mb-2">MY WORK</span>
                <h2 class="text-3xl font-bold text-white">Featured Projects</h2>
            </div>
            <p class="text-slate-400 max-w-md text-sm mt-2 md:mt-0 leading-relaxed">Berikut adalah beberapa project yang saya buat.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Project 1 (Bento Box Large) -->
            <div class="md:col-span-2 bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Web Application</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Website Sekolah</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Platform informasi dan layanan digital Sekolah Merah Putih. Mendukung transparansi akademik, efisiensi manajemen pembelajaran, dan pembentukan karakter unggul generasi bangsa.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Laravel</span> <span>#MySQL</span> <span>#TailwindCSS</span>
                </div>
            </div>

            <!-- Project 2 (Bento Box Small) -->
            <div class="bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Informasi</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Landing Page</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Sistem informasi resmi Sekolah Merah Putih untuk kemudahan akses administrasi, monitoring akademik siswa, dan integrasi kegiatan belajar mengajar yang transparan.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#php</span> <span>#databases</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section (Bento / Grid Layout Modern) -->
    <section id="projects" class=" px-6 max-w-1xl mx-auto section reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Project 1 (Bento Box Large) -->
            <div class="md:col-span-2 bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Web Application</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Website Instansi</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Sistem informasi publik DPKPP Majalengka berbasis web. Membantu transparansi program perumahan layak huni, penanganan kawasan permukiman kumuh, dan integrasi data pertanahan daerah secara real-time.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Laravel</span> <span>#MySQL</span> <span>#TailwindCSS</span> <span>#php</span>
                </div>
            </div>

            <!-- Project 2 (Bento Box Small) -->
            <div class="bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Informasi</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Landing Page</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6"> Platform digital DPKPP Majalengka untuk transparansi program hunian, penataan kawasan permukiman, dan integrasi data pertanahan secara real-time.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Tailwind</span> <span>#JS</span> <span>#boostrap</span>
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class=" px-6 max-w-1xl mx-auto section reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Project 1 (Bento Box Large) -->
            <div class="md:col-span-2 bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Web Application</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Manajemen Gaji Karyawan</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Memanajemen gaji karyawan menggunakan aplikasi web. Memudahkan pengelolaan gaji, kenaikan pangkat, dan integrasi data keuangan.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#PHP</span> <span>#MySQL</span> <span>#CSS</span> <span>#database</span>
                </div>
            </div>

            <!-- Project 2 (Bento Box Small) -->
            <div class="bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Informasi</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Landing Page</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6"> Platform digital untuk mempermudah mengatur keuangan karyawan.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#PHP</span> <span>#MySql</span> <span>#database</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section (Bento / Grid Layout Modern) -->
    <section id="projects" class=" px-6 max-w-1xl mx-auto section reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Project 1 (Bento Box Large) -->
            <div class="md:col-span-2 bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Web Application</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Website Kebersihan Kelas</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Sistem informasi untuk menilai kebersihan kelas menggunakan aplikasi web. Memudahkan pengelolaan kebersihan kelas, monitoring kebersihan, dan mendata nilai kebersihan dari setiap kelas.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Laravel</span> <span>#MySQL</span> <span>#TailwindCSS</span> <span>#php</span> <span>#boostrap</span>
                </div>
            </div>

            <!-- Project 2 (Bento Box Small) -->
            <div class="bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Informasi</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Landing Page</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6"> Platform digital DPKPP Majalengka untuk transparansi program hunian, penataan kawasan permukiman, dan integrasi data pertanahan secara real-time.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Tailwind</span> <span>#JS</span> <span>#boostrap</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Projects Section (Bento / Grid Layout Modern) -->
    <section id="projects" class=" px-6 max-w-1xl mx-auto section reveal">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Project 1 (Bento Box Large) -->
            <div class="md:col-span-2 bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Web Application</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Website Dinas Instansi</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">Sistem informasi publik DPKPP Majalengka berbasis web. Membantu transparansi program perumahan layak huni, penanganan kawasan permukiman kumuh, dan integrasi data pertanahan daerah secara real-time.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Laravel</span> <span>#MySQL</span> <span>#TailwindCSS</span> <span>#php</span>
                </div>
            </div>

            <!-- Project 2 (Bento Box Small) -->
            <div class="bg-darkCard border border-slate-800 rounded-xl p-8 hover:border-slate-700 transition-all group flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-start mb-4">
                        <span class="text-xs font-mono text-accent bg-sky-950 px-2.5 py-1 rounded">Informasi</span>
                        <span class="text-xs text-slate-500 font-mono">2025</span>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2 group-hover:text-accent transition-colors">Landing Page</h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6"> Platform digital DPKPP Majalengka untuk transparansi program hunian, penataan kawasan permukiman, dan integrasi data pertanahan secara real-time.</p>
                </div>
                <div class="flex gap-2 text-xs font-mono text-slate-400">
                    <span>#Tailwind</span> <span>#JS</span> <span>#boostrap</span>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-24 bg-slate-900/50 border-y border-slate-800/60 px-6 section reveal">
        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-accent font-mono text-xs tracking-widest block mb-2">ABOUT ME</span>
                <h2 class="text-3xl font-bold text-white mb-6">Daffa Islamy Fasha</h2>
                <p class="text-slate-400 text-sm leading-relaxed mb-4">
                    Saya seorang junior web developer dan digital designer fresh graduate yang berfokus pada pembuatan produk digital yang interaktif, bersih, dan fungsional.
                    Sebagai lulusan RPL, saya menggabungkan logika pemrograman PHP/Laravel dengan kreativitas desain antarmuka.
                </p>
                <p class="text-slate-400 text-sm leading-relaxed">
                    Saya selalu tertantang untuk mengubah ide kompleks menjadi aplikasi web ultra-modern yang tidak hanya optimal secara performa, tetapi juga memikat secara visual.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-darkCard/50 p-6 rounded-lg border border-slate-800/60">
                    <h4 class="text-white font-bold mb-2 text-sm">Core Tech</h4>
                    <p class="text-slate-400 text-xs leading-relaxed font-mono">PHP, Laravel, MySQL, JavaScript, HTML, CSS, Tailwind, Bootstrap.</p>
                </div>
                <div class="bg-darkCard/50 p-6 rounded-lg border border-slate-800/60">
                    <h4 class="text-white font-bold mb-2 text-sm">Design Style</h4>
                    <p class="text-slate-400 text-xs leading-relaxed font-mono">Figma, Canva, CapCut, Snapseed.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-24 px-6 max-w-3xl mx-auto section reveal">
        <div class="text-center mb-12">
            <span class="text-accent font-mono text-xs tracking-widest block mb-2">GET IN TOUCH</span>
            <h2 class="text-3xl font-bold text-white mb-3">Kirim Pesan</h2>
            <p class="text-slate-400 text-sm">Ada pesan yang ingin ditanyakan? pesan anda akan langsung terkirim ke database pengguna.</p>
        </div>

        <!-- Alert Notification -->
        <?php if ($message_sent): ?>
            <div class="mb-6 p-4 bg-emerald-950/80 border border-emerald-500/30 text-emerald-400 rounded text-sm text-center">
                Pesan kamu berhasil disimpan ke database! Terima kasih telah menghubungi.
            </div>
        <?php endif; ?>
        <?php if ($error_message): ?>
            <div class="mb-6 p-4 bg-rose-950/80 border border-rose-500/30 text-rose-400 rounded text-sm text-center">
                <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="#contact" method="POST" class="space-y-5">
            <div>
                <label for="name" class="block text-xs font-mono text-slate-400 mb-2">NAME</label>
                <input type="text" id="name" name="name" required class="w-full bg-darkCard border border-slate-800 rounded px-4 py-3 text-sm text-white focus:outline-none focus:border-accent transition-colors">
            </div>
            <div>
                <label for="email" class="block text-xs font-mono text-slate-400 mb-2">EMAIL ADDRESS</label>
                <input type="email" id="email" name="email" required class="w-full bg-darkCard border border-slate-800 rounded px-4 py-3 text-sm text-white focus:outline-none focus:border-accent transition-colors">
            </div>
            <div>
                <label for="message" class="block text-xs font-mono text-slate-400 mb-2">MESSAGE</label>
                <textarea id="message" name="message" rows="5" required class="w-full bg-darkCard border border-slate-800 rounded px-4 py-3 text-sm text-white focus:outline-none focus:border-accent transition-colors resize-none"></textarea>
            </div>
            <button type="submit" class="w-full py-3.5 bg-slate-800 border border-slate-700 text-white font-medium text-sm rounded hover:bg-slate-700 hover:border-slate-500 transition-colors tracking-wide">
                Kirim Pesan Sekarang
            </button>
        </form>
    </section>

    <!-- Footer -->
    <footer class="py-12 border-t border-slate-800 bg-darkBg">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
            <!-- Copyright & Brand -->
            <div class="text-center md:text-left">
                <p class="text-sm font-bold tracking-wider text-white mb-1">PORT<span class="text-accent">FOLIO.</span></p>
                <p class="text-xs text-slate-500 font-mono">&copy; 2026 Daffa Islamy. All rights reserved.</p>
            </div>

            <!-- Social Media Links (Clean & Elegant) -->
            <div class="flex items-center space-x-6">
                <!-- Instagram -->
                <a href="https://www.instagram.com/dffaislamy?igsh=MTB5M2RrMGNna2Q0cw==" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 text-slate-400 hover:text-accent transition-colors group" title="Instagram">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                    </svg>
                    <span class="text-xs font-mono hidden sm:inline">Instagram</span>
                </a>

                <!-- GitHub -->
                <a href="https://github.com/jendral-patrick" target="_blank" rel="noopener noreferrer" class="flex items-center space-x-2 text-slate-400 hover:text-accent transition-colors group" title="GitHub">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 19c-5 1.5-5-2.5-7-3m14 6v-3.87a3.37 3.37 0 0 0-.94-2.61c3.14-.35 6.44-1.54 6.44-7A5.44 5.44 0 0 0 20 4.77 5.07 5.07 0 0 0 19.91 1S18.73.65 16 2.48a13.38 13.38 0 0 0-7 0C6.27.65 5.09 1 5.09 1A5.07 5.07 0 0 0 5 4.77a5.44 5.44 0 0 0-1.5 3.78c0 5.42 3.3 6.61 6.44 7A3.37 3.37 0 0 0 9 18.13V22"></path>
                    </svg>
                    <span class="text-xs font-mono hidden sm:inline">GitHub</span>
                </a>

                <!-- Website / Portfolio Link -->
                <a href="#" class="flex items-center space-x-2 text-slate-400 hover:text-accent transition-colors group" title="Website">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"></circle>
                        <line x1="2" y1="12" x2="22" y2="12"></line>
                        <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                    </svg>
                    <span class="text-xs font-mono hidden sm:inline">Website</span>
                </a>
            </div>
        </div>
    </footer>

    <!-- JavaScript Animasi Reveal -->
    <script>
        function reveal() {
            const reveals = document.querySelectorAll(".reveal");
            const windowHeight = window.innerHeight;
            const revealPoint = 100;

            reveals.forEach(element => {
                const revealTop = element.getBoundingClientRect().top;
                if (revealTop < windowHeight - revealPoint) {
                    element.classList.add("active");
                }
            });
        }

        // Jalankan saat scroll dan load awal
        window.addEventListener("scroll", reveal);
        window.addEventListener("DOMContentLoaded", reveal);
    </script>
    
</body>
</html>