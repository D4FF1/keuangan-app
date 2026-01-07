@extends('layouts.app')

@section('title', 'Cara Ngatur Duit Jajan - Panduan Lengkap')

@section('content')
<div class="container-home">
    <!-- Hero Banner Modern -->
    <section class="hero-section-modern">
        <div class="hero-container-modern">
            <div class="hero-content-modern">
                <div class="hero-badge">
                    <span>💸 FREE GUIDE</span>
                    <span class="badge-arrow">→</span>
                </div>

                <h1 class="hero-title-modern">
                    <span class="title-line">Kelola Keuangan</span>
                    <span class="title-line highlight">Lebih Cerdas</span>
                </h1>

                <p class="hero-subtitle-modern">
                    Panduan praktis untuk anak muda yang ingin mengatur uang jajan,
                    menabung dengan konsisten, dan mencapai tujuan finansial pertama.
                </p>

                <div class="hero-stats-modern">
                    <div class="hero-stat-modern">
                        <div class="stat-number">30+</div>
                        <div class="stat-label">Tips Praktis</div>
                    </div>
                    <div class="hero-stat-modern">
                        <div class="stat-number">1000+</div>
                        <div class="stat-label">Pengguna Berhasil</div>
                    </div>
                    <div class="hero-stat-modern">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Gratis</div>
                    </div>
                </div>

                <div class="hero-actions-modern">
                    <a href="#start-journey" class="btn-primary-modern">
                        <span class="btn-content">
                            <i class="fas fa-play-circle"></i>
                            Mulai Sekarang
                        </span>
                        <span class="btn-arrow">→</span>
                    </a>
                    <a href="{{ route('tips') }}" class="btn-secondary-modern">
                        <i class="fas fa-book"></i>
                        Lihat Tips
                    </a>
                </div>
            </div>

            <div class="hero-visual-modern">
                <div class="hero-card-stack">
                    <!-- Card 1 -->
                    <div class="hero-card card-1">
                        <div class="card-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="card-content">
                            <h4>Track Expenses</h4>
                            <p>Pantau pengeluaran harian</p>
                        </div>
                    </div>

                    <!-- Card 2 -->
                    <div class="hero-card card-2">
                        <div class="card-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <div class="card-content">
                            <h4>Smart Savings</h4>
                            <p>Tabungan otomatis</p>
                        </div>
                    </div>

                    <!-- Card 3 -->
                    <div class="hero-card card-3">
                        <div class="card-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="card-content">
                            <h4>Set Goals</h4>
                            <p>Tetapkan target finansial</p>
                        </div>
                    </div>

                    <!-- Main Visual -->
                    <div class="main-visual">
                        <div class="visual-graph">
                            <div class="graph-line growth">
                                <div class="line-fill"></div>
                                <div class="line-label">Tabungan</div>
                            </div>
                            <div class="graph-line expense">
                                <div class="line-fill"></div>
                                <div class="line-label">Pengeluaran</div>
                            </div>
                        </div>
                        <div class="visual-stats">
                            <div class="visual-stat">
                                <div class="visual-number">+42%</div>
                                <div class="visual-text">Growth in 3 months</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="scroll-indicator">
            <div class="mouse">
                <div class="wheel"></div>
            </div>
            <span class="scroll-text">Scroll untuk explore</span>
        </div>
    </section>

    <!-- Problem Statement -->
    <section class="section-problem">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Kenapa Uang Cepat Habis?</h2>
                <p class="section-subtitle">Kamu nggak sendirian! Ini masalah yang sering dihadapi anak muda:</p>
            </div>

            <div class="problem-grid">
                <div class="problem-card">
                    <div class="problem-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h3>Uang Habis Minggu Pertama</h3>
                    <p>Gajian baru turun, weekend pertama udah kosong dompet. Padahal masih ada 3 minggu lagi!</p>
                    <ul class="problem-list">
                        <li><i class="fas fa-times-circle"></i> Impulse buying</li>
                        <li><i class="fas fa-times-circle"></i> Nggak ada budget</li>
                        <li><i class="fas fa-times-circle"></i> Lifestyle inflation</li>
                    </ul>
                </div>

                <div class="problem-card">
                    <div class="problem-icon">
                        <i class="fas fa-search-dollar"></i>
                    </div>
                    <h3>Nggak Tau Uang Kemana</h3>
                    <p>Uang sepertinya nggak beli apa-apa, tapi kok bisa ilang ya? Kayak ada yang nyuri diam-diam.</p>
                    <ul class="problem-list">
                        <li><i class="fas fa-times-circle"></i> Nggak catat pengeluaran</li>
                        <li><i class="fas fa-times-circle"></i> Pengeluaran kecil bertumpuk</li>
                        <li><i class="fas fa-times-circle"></i> Langganan yang lupa</li>
                    </ul>
                </div>

                <div class="problem-card">
                    <div class="problem-icon">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <h3>Tabungan Nol Terus</h3>
                    <p>Pengen nabung, tapi ujung-ujungnya tetep dipakai buat jajan. Tabungan cuma jadi wacana.</p>
                    <ul class="problem-list">
                        <li><i class="fas fa-times-circle"></i> Dana darurat kosong</li>
                        <li><i class="fas fa-times-circle"></i> Nggak punya target jelas</li>
                        <li><i class="fas fa-times-circle"></i> Mindset "besok aja"</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="section-stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value">75<small>%</small></div>
                    <div class="stat-desc">Generasi muda kesulitan mengelola uang jajan</div>
                    <div class="stat-source">Survei 2024</div>
                </div>

                <div class="stat-card">
                    <div class="stat-value">Rp 2,1<small>Jt</small></div>
                    <div class="stat-desc">Rata-rata pengeluaran jajan di kota besar</div>
                    <div class="stat-source">Jakarta, Bandung, Surabaya</div>
                </div>

                <div class="stat-card">
                    <div class="stat-value">40<small>%</small></div>
                    <div class="stat-desc">Sukses menabung setelah mulai mencatat</div>
                    <div class="stat-source">Dalam 3 bulan pertama</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Solution - 3 Principles -->
    <section id="how-it-works" class="section-principles">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">3 Prinsip Utama Ngatur Duit Jajan</h2>
                <p class="section-subtitle">Mulai dari hal sederhana, hasilnya luar biasa!</p>
            </div>

            <div class="principles-grid">
                <div class="principle-card">
                    <div class="principle-number">01</div>
                    <div class="principle-icon">
                        <i class="fas fa-clipboard-list"></i>
                    </div>
                    <h3 class="principle-title">Catat Semua Pengeluaran</h3>
                    <p class="principle-desc">Tanpa catatan, kamu buta sama pola pengeluaranmu. Mulai dari catat kecil-kecilan dulu!</p>

                    <div class="principle-tips">
                        <h4><i class="fas fa-lightbulb"></i> Tips Praktis:</h4>
                        <ul>
                            <li><i class="fas fa-check-circle"></i> Pakai aplikasi atau notes sederhana</li>
                            <li><i class="fas fa-check-circle"></i> Cukup 5 menit sebelum tidur</li>
                            <li><i class="fas fa-check-circle"></i> Foto struk belanja sebagai pengingat</li>
                        </ul>
                    </div>
                </div>

                <div class="principle-card">
                    <div class="principle-number">02</div>
                    <div class="principle-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <h3 class="principle-title">Buat Skala Prioritas</h3>
                    <p class="principle-desc">Bedakan kebutuhan vs keinginan. Nggak semua yang pengen harus dibeli sekarang juga!</p>

                    <div class="principle-tips">
                        <h4><i class="fas fa-lightbulb"></i> Level Prioritas:</h4>
                        <ul>
                            <li><i class="fas fa-exclamation-circle"></i> Penting & Mendesak (makan, transport)</li>
                            <li><i class="fas fa-clock"></i> Penting Tapi Tidak Mendesak (investasi)</li>
                            <li><i class="fas fa-star"></i> Tidak Penting (impulse buy)</li>
                        </ul>
                    </div>
                </div>

                <div class="principle-card">
                    <div class="principle-number">03</div>
                    <div class="principle-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h3 class="principle-title">Pisahkan Uang Sesuai Tujuan</h3>
                    <p class="principle-desc">Jangan campur aduk! Pisahkan untuk jajan, tabungan, investasi, dan darurat.</p>

                    <div class="principle-tips">
                        <h4><i class="fas fa-lightbulb"></i> Pembagian Ideal:</h4>
                        <ul>
                            <li><i class="fas fa-utensils"></i> Jajan: 40% dari total</li>
                            <li><i class="fas fa-piggy-bank"></i> Tabungan: 30% dari total</li>
                            <li><i class="fas fa-chart-line"></i> Investasi: 20% dari total</li>
                            <li><i class="fas fa-first-aid"></i> Darurat: 10% dari total</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 30-Day Challenge -->
    <section class="section-challenge">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Transformasi dalam 30 Hari</h2>
                <p class="section-subtitle">Ikuti langkah-langkah sederhana ini untuk hasil maksimal:</p>
            </div>

            <div class="challenge-timeline">
                <div class="timeline-phase">
                    <div class="phase-header">
                        <div class="phase-label">Minggu 1-2</div>
                        <h3 class="phase-title">Phase Observasi</h3>
                    </div>
                    <div class="phase-content">
                        <p><strong>Tugas:</strong> Catat SEMUA pengeluaran tanpa judgement.</p>
                        <div class="phase-tasks">
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Bawa notes atau pakai apps di HP</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Catat sebelum bayar</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Include semua pengeluaran kecil</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-phase">
                    <div class="phase-header">
                        <div class="phase-label">Minggu 3-4</div>
                        <h3 class="phase-title">Phase Analisis</h3>
                    </div>
                    <div class="phase-content">
                        <p><strong>Tugas:</strong> Analisis pola dan buat kategori pengeluaran.</p>
                        <div class="phase-tasks">
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Kelompokkan pengeluaran (makan, transport, hiburan)</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Identifikasi pengeluaran berlebihan</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Tetapkan budget realistis</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="timeline-phase">
                    <div class="phase-header">
                        <div class="phase-label">Hari 15-30</div>
                        <h3 class="phase-title">Phase Action</h3>
                    </div>
                    <div class="phase-content">
                        <p><strong>Tugas:</strong> Implementasi budget dan evaluasi rutin.</p>
                        <div class="phase-tasks">
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Implementasi sistem "uang di dompet"</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Buat tabungan otomatis</span>
                            </div>
                            <div class="task">
                                <i class="fas fa-check-square"></i>
                                <span>Review progress mingguan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tools & Features Section -->
    <section class="section-tools-features">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Tools & Fitur</h2>
                <p class="section-subtitle">Gratis untuk membantu kamu mengelola keuangan dengan lebih baik!</p>
            </div>

            <div class="cards-grid">
                <a href="{{ route('simulasi') }}" class="card">
                    <div class="card-icon">🧮</div>
                    <h3>Simulasi Nabung</h3>
                    <p>Hitung nabung rutin bakal jadi berapa. Lihat keajaiban bunga berbunga!</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('budget') }}" class="card">
                    <div class="card-icon">💰</div>
                    <h3>Atur Budget</h3>
                    <p>Trik 50-30-20 yang bisa bantu kamu bagi duit dengan benar.</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('tips') }}" class="card">
                    <div class="card-icon">💡</div>
                    <h3>Tips Biar Ga Boros</h3>
                    <p>50+ tips praktis yang bisa langsung diterapkan.</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('tracker') }}" class="card">
                    <div class="card-icon">📊</div>
                    <h3>Catat Pengeluaran</h3>
                    <p>Mulai catat biar tau pola pengeluaranmu.</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('quiz') }}" class="card">
                    <div class="card-icon">📝</div>
                    <h3>Quiz Finansial</h3>
                    <p>Test gaya pengelolaan uangmu & dapatkan saran personal!</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('kebutuhan-keinginan') }}" class="card">
                    <div class="card-icon">🤔</div>
                    <h3>Kebutuhan vs Keinginan</h3>
                    <p>Belajar bedakan mana yang penting & mana yang impulsif.</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>

                <a href="{{ route('target') }}" class="card">
                    <div class="card-icon">🎯</div>
                    <h3>Set Target Keuangan</h3>
                    <p>Buat target realistis & lacak progres menuju impianmu.</p>
                    <div class="card-arrow">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Success Stories -->
    <section class="section-stories">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Sudah Terbukti Berhasil!</h2>
                <p class="section-subtitle">Dengar langsung dari mereka yang udah berubah:</p>
            </div>

            <div class="stories-grid">
                <div class="story-card">
                    <div class="story-content">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"Dulu gue tipe orang yang gajian langsung habis dalam 2 minggu. Setelah ikut metode di sini, sekarang udah bisa nabung buat beli motor pertama!"</p>
                    </div>
                    <div class="story-author">
                        <div class="author-avatar">A</div>
                        <div class="author-info">
                            <h4>Orang Keren, 25</h4>
                            <p>Karyawan Swasta, Jakarta</p>
                        </div>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-content">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"Sebagai mahasiswa dengan uang bulanan terbatas, tools budgeting di sini bantu banget. Sekarang bisa nabung sambil tetap bisa nongkrong."</p>
                    </div>
                    <div class="story-author">
                        <div class="author-avatar">S</div>
                        <div class="author-info">
                            <h4>Orang Ganteng, 21</h4>
                            <p>Mahasiswa, Bandung</p>
                        </div>
                    </div>
                </div>

                <div class="story-card">
                    <div class="story-content">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"Pernah punya hutang online shop 5 juta. Setelah disiplin catat dan budget, 8 bulan kemudian hutang lunas dan punya tabungan 3 juta!"</p>
                    </div>
                    <div class="story-author">
                        <div class="author-avatar">R</div>
                        <div class="author-info">
                            <h4>Orang, 23</h4>
                            <p>Freelancer, Surabaya</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Final CTA -->
    <section id="start-journey" class="section-cta">
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Siap Mengubah Nasib Finansialmu?</h2>
                <p class="cta-subtitle">Mulai hari ini, bukan besok. Gratis selamanya, tanpa biaya tersembunyi.</p>

                <div class="cta-features">
                    <div class="feature">
                        <i class="fas fa-shield-alt"></i>
                        <span>100% Gratis</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-users"></i>
                        <span>Komunitas Support</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-download"></i>
                        <span>Template Downloadable</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-mobile-alt"></i>
                        <span>Akses Mobile Friendly</span>
                    </div>
                </div>

                <div class="cta-actions">
                    <a href="{{ route('register') }}" class="btn-cta-primary">
                        <i class="fas fa-user-plus"></i> Daftar Sekarang Gratis
                    </a>
                    <a href="{{ route('tracker') }}" class="btn-cta-secondary">
                        <i class="fas fa-play"></i> Coba Tools Gratis
                    </a>
                </div>

                <p class="cta-note"><i class="fas fa-lock"></i> Data aman, email tidak akan dibagikan ke pihak ketiga</p>
            </div>
        </div>
    </section>

    <!-- Newsletter -->
    <section class="section-newsletter">
        <div class="container">
            <div class="newsletter-card">
                <div class="newsletter-content">
                    <h3><i class="fas fa-envelope"></i> Tips Mingguan Gratis</h3>
                    <p>Bergabung dengan 10.000+ orang yang sudah menerima tips praktis langsung ke email. Tidak ada spam, hanya value.</p>

                    <form class="newsletter-form" method="POST" action="{{ route('subscribe') }}">
                        @csrf
                        <div class="form-group">
                            <input type="email" name="email" class="form-input" placeholder="Masukkan email kamu..." required>
                            <button type="submit" class="form-button">
                                <i class="fas fa-paper-plane"></i> Daftar
                            </button>
                        </div>
                        <p class="form-note"><i class="fas fa-check-circle"></i> Gratis, bisa unsubscribe kapan saja</p>
                    </form>
                </div>

                <div class="newsletter-stats">
                    <div class="newsletter-stat">
                        <div class="stat-number">10.000+</div>
                        <div class="stat-label">Subscriber Aktif</div>
                    </div>
                    <div class="newsletter-stat">
                        <div class="stat-number">95%</div>
                        <div class="stat-label">Kepuasan Pengguna</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
/* ===== RESET & BASE STYLES ===== */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: rgb(81, 83, 219);
    min-height: 100vh;
    color: #333;
    line-height: 1.6;
    padding: 10px;
}

/* ===== CONTAINER ===== */
.container-home {
    max-width: 100%;
    margin: 0 auto;
    padding: 15px;
    opacity: 0;
    animation: fadeIn 0.8s ease-in forwards;
}

@keyframes fadeIn {
    to {
        opacity: 1;
    }
}

/* ===== MODERN HERO SECTION ===== */
.hero-section-modern {
    background:
        radial-gradient(circle at 20% 20%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(118, 75, 162, 0.15) 0%, transparent 50%),
        linear-gradient(135deg,
            rgba(255, 255, 255, 1) 0%,
            rgba(249, 250, 251, 1) 50%,
            rgba(243, 244, 246, 1) 100%);
    padding: 120px 0 180px;
    position: relative;
    overflow: hidden;
    margin-bottom: 60px;
    border-radius: 32px;
    border: 1px solid rgba(102, 126, 234, 0.1);
    box-shadow:
        0 32px 64px rgba(102, 126, 234, 0.12),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    margin-top: -20px;
}

/* Background gradient overlay */
.hero-section-modern::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    right: -50%;
    bottom: -50%;
    background:
        radial-gradient(circle at 30% 30%, rgba(102, 126, 234, 0.08) 0%, transparent 50%),
        radial-gradient(circle at 70% 70%, rgba(118, 75, 162, 0.08) 0%, transparent 50%);
    z-index: 0;
    animation: gradientMove 20s ease-in-out infinite;
}

/* Floating particles background */
.hero-section-modern::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image:
        radial-gradient(circle at 10% 20%, rgba(102, 126, 234, 0.1) 2px, transparent 3px),
        radial-gradient(circle at 30% 40%, rgba(118, 75, 162, 0.08) 1px, transparent 2px),
        radial-gradient(circle at 70% 60%, rgba(102, 126, 234, 0.1) 3px, transparent 4px),
        radial-gradient(circle at 90% 80%, rgba(118, 75, 162, 0.08) 2px, transparent 3px);
    background-size: 300px 300px;
    z-index: 0;
    opacity: 0.6;
}

.hero-container-modern {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 40px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 100px;
    align-items: center;
    position: relative;
    z-index: 2;
}

.hero-content-modern {
    animation: fadeInUp 0.8s ease 0.2s both;
    position: relative;
}

/* Decorative elements */
.hero-content-modern::before {
    content: '';
    position: absolute;
    top: -30px;
    left: -30px;
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 20px;
    opacity: 0.1;
    z-index: -1;
    transform: rotate(45deg);
}

.hero-content-modern::after {
    content: '';
    position: absolute;
    bottom: -20px;
    right: -20px;
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    opacity: 0.05;
    z-index: -1;
}

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 14px 28px;
    border-radius: 16px;
    font-size: 0.95rem;
    font-weight: 600;
    margin-bottom: 50px;
    box-shadow:
        0 12px 28px rgba(102, 126, 234, 0.3),
        0 6px 12px rgba(102, 126, 234, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.3);
    position: relative;
    overflow: hidden;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    animation: badgePulse 3s ease-in-out infinite;
}

.hero-badge::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.4),
        transparent
    );
    transition: left 0.8s ease;
}

.hero-badge:hover::before {
    left: 100%;
}

.badge-arrow {
    font-size: 1.3rem;
    animation: bounceRight 1.5s infinite;
    font-weight: 300;
}

.hero-title-modern {
    font-size: 4.2rem;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 32px;
    color: #1a202c;
    letter-spacing: -1px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.title-line {
    display: block;
    margin-bottom: 8px;
}

.title-line.highlight {
    background: linear-gradient(135deg,
        #667eea 0%,
        #764ba2 50%,
        #f687b3 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    background-size: 200% auto;
    animation: gradientFlow 6s ease infinite;
    position: relative;
    display: inline-block;
    padding-right: 20px;
}

.title-line.highlight::after {
    content: '✨';
    position: absolute;
    right: 0;
    top: 0;
    font-size: 2.5rem;
    opacity: 0.7;
    animation: sparkle 3s ease-in-out infinite;
}

.hero-subtitle-modern {
    font-size: 1.4rem;
    color: #4a5568;
    line-height: 1.8;
    margin-bottom: 60px;
    max-width: 90%;
    font-weight: 400;
    position: relative;
    padding: 25px 0 25px 35px;
    border-left: 4px solid;
    border-image: linear-gradient(to bottom, #667eea, #764ba2) 1;
    background: linear-gradient(90deg,
        rgba(102, 126, 234, 0.05) 0%,
        transparent 100%);
    border-radius: 0 12px 12px 0;
}

.hero-subtitle-modern::before {
    content: '💡';
    position: absolute;
    left: -15px;
    top: 25px;
    font-size: 1.8rem;
    background: white;
    border-radius: 50%;
    padding: 8px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    transform: rotate(-5deg);
}

.hero-stats-modern {
    display: flex;
    gap: 50px;
    margin-bottom: 60px;
    position: relative;
    padding-top: 30px;
}

.hero-stats-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.hero-stat-modern {
    text-align: left;
    position: relative;
}

.hero-stat-modern:not(:last-child)::after {
    content: '';
    position: absolute;
    right: -25px;
    top: 50%;
    transform: translateY(-50%);
    width: 1px;
    height: 30px;
    background: linear-gradient(to bottom, transparent, #667eea, transparent);
}

.hero-stat-modern .stat-number {
    font-size: 2.8rem;
    font-weight: 800;
    color: #667eea;
    margin-bottom: 8px;
    line-height: 1;
    background: linear-gradient(135deg, #667eea, #764ba2);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    position: relative;
    display: inline-block;
}

.hero-stat-modern .stat-number::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 40px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, transparent);
    border-radius: 2px;
}

.hero-stat-modern .stat-label {
    font-size: 1rem;
    color: #718096;
    font-weight: 500;
    letter-spacing: 0.3px;
    max-width: 120px;
}

.hero-actions-modern {
    display: flex;
    gap: 28px;
    align-items: center;
    position: relative;
    z-index: 2;
}

.btn-primary-modern {
    display: inline-flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 20px 42px;
    border-radius: 18px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.2rem;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow:
        0 16px 40px rgba(102, 126, 234, 0.35),
        0 8px 20px rgba(102, 126, 234, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    min-width: 250px;
    position: relative;
    overflow: hidden;
    border: none;
    cursor: pointer;
    letter-spacing: 0.3px;
}

.btn-primary-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.5),
        transparent
    );
    transition: left 1s ease;
}

.btn-primary-modern:hover::before {
    left: 100%;
}

.btn-primary-modern:hover {
    transform: translateY(-6px) scale(1.02);
    box-shadow:
        0 24px 60px rgba(102, 126, 234, 0.45),
        0 12px 30px rgba(102, 126, 234, 0.35),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.btn-content {
    display: flex;
    align-items: center;
    gap: 15px;
    position: relative;
    z-index: 1;
}

.btn-content i {
    font-size: 1.4rem;
    animation: pulse 2s infinite;
}

.btn-arrow {
    margin-left: 15px;
    font-size: 1.5rem;
    transition: transform 0.4s ease;
    font-weight: 300;
}

.btn-primary-modern:hover .btn-arrow {
    transform: translateX(12px);
}

.btn-secondary-modern {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: rgba(255, 255, 255, 0.95);
    color: #667eea;
    padding: 20px 32px;
    border-radius: 18px;
    text-decoration: none;
    font-weight: 600;
    font-size: 1.2rem;
    border: 2px solid rgba(102, 126, 234, 0.15);
    transition: all 0.4s ease;
    backdrop-filter: blur(12px);
    box-shadow:
        0 8px 25px rgba(102, 126, 234, 0.1),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    min-width: 180px;
    position: relative;
    overflow: hidden;
}

.btn-secondary-modern::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, rgba(102, 126, 234, 0.1), transparent);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.btn-secondary-modern:hover::before {
    opacity: 1;
}

.btn-secondary-modern:hover {
    background: white;
    border-color: #667eea;
    transform: translateY(-4px);
    box-shadow:
        0 12px 35px rgba(102, 126, 234, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    color: #764ba2;
}

.btn-secondary-modern i {
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.btn-secondary-modern:hover i {
    transform: rotate(15deg);
}

/* Hero Visual Modern - Improved */
.hero-visual-modern {
    animation: fadeInUp 0.8s ease 0.4s both;
    position: relative;
    height: 500px;
}

.hero-visual-modern::before {
    content: '';
    position: absolute;
    top: -40px;
    right: -40px;
    width: 120px;
    height: 120px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 30px;
    opacity: 0.08;
    z-index: 0;
    transform: rotate(15deg);
    animation: float 6s ease-in-out infinite;
}

.hero-card-stack {
    position: relative;
    width: 100%;
    height: 100%;
    perspective: 1200px;
}

/* Main Visual - 3D Card Effect */
.main-visual {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%) rotateX(5deg) rotateY(-5deg);
    width: 380px;
    height: 280px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 24px;
    padding: 35px;
    box-shadow:
        0 40px 80px rgba(0, 0, 0, 0.15),
        0 20px 40px rgba(102, 126, 234, 0.2),
        inset 0 1px 0 rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(241, 245, 249, 0.8);
    backdrop-filter: blur(20px);
    z-index: 3;
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
    transform-style: preserve-3d;
}

.main-visual:hover {
    transform: translate(-50%, -50%) rotateX(0deg) rotateY(0deg) scale(1.05);
    box-shadow:
        0 60px 120px rgba(0, 0, 0, 0.2),
        0 30px 60px rgba(102, 126, 234, 0.3),
        inset 0 1px 0 rgba(255, 255, 255, 1);
}

.visual-graph {
    height: 150px;
    display: flex;
    align-items: flex-end;
    gap: 60px;
    margin-bottom: 35px;
    position: relative;
    padding-bottom: 25px;
}

.visual-graph::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg,
        transparent,
        rgba(102, 126, 234, 0.3),
        transparent);
}

.graph-line {
    width: 80px;
    position: relative;
    z-index: 1;
}

.line-fill {
    width: 100%;
    background: linear-gradient(to top, #667eea, #764ba2);
    border-radius: 8px 8px 0 0;
    transition: height 1.6s cubic-bezier(0.34, 1.56, 0.64, 1);
    box-shadow:
        0 8px 20px rgba(102, 126, 234, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    position: relative;
    overflow: hidden;
}

.line-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 20px;
    background: linear-gradient(to bottom,
        rgba(255, 255, 255, 0.8),
        transparent);
}

.growth .line-fill {
    height: 0;
    animation: growBar 1.5s ease-out 1s forwards;
}

.expense .line-fill {
    height: 0;
    background: linear-gradient(to top, #ed8936, #dd6b20);
    box-shadow:
        0 8px 20px rgba(237, 137, 54, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    animation: growBar 1.5s ease-out 1.2s forwards;
}

.line-label {
    position: absolute;
    bottom: -35px;
    left: 0;
    width: 100%;
    text-align: center;
    font-size: 0.95rem;
    color: #4a5568;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding-top: 8px;
    border-top: 2px solid rgba(102, 126, 234, 0.2);
}

.visual-stats {
    text-align: center;
    position: relative;
}

.visual-stats::before {
    content: '';
    position: absolute;
    top: -20px;
    left: 50%;
    transform: translateX(-50%);
    width: 60%;
    height: 1px;
    background: linear-gradient(90deg,
        transparent,
        rgba(102, 126, 234, 0.3),
        transparent);
}

.visual-stat {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 18px 32px;
    border-radius: 18px;
    display: inline-block;
    box-shadow:
        0 12px 30px rgba(102, 126, 234, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.4);
    animation: statPulse 4s ease-in-out infinite;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.visual-number {
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 6px;
    letter-spacing: 0.5px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
}

.visual-text {
    font-size: 0.95rem;
    opacity: 0.95;
    letter-spacing: 0.3px;
    font-weight: 500;
}

/* Floating Cards */
.hero-card {
    position: absolute;
    background: rgba(255, 255, 255, 0.98);
    border-radius: 20px;
    padding: 28px;
    box-shadow:
        0 20px 40px rgba(0, 0, 0, 0.12),
        0 8px 16px rgba(102, 126, 234, 0.15),
        inset 0 1px 0 rgba(255, 255, 255, 0.8);
    display: flex;
    align-items: center;
    gap: 22px;
    width: 280px;
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(241, 245, 249, 0.8);
    z-index: 2;
    backdrop-filter: blur(15px);
    transform-style: preserve-3d;
}

.hero-card:hover {
    transform: translateY(-15px) scale(1.05) rotateX(5deg);
    box-shadow:
        0 30px 60px rgba(0, 0, 0, 0.2),
        0 15px 30px rgba(102, 126, 234, 0.25),
        inset 0 1px 0 rgba(255, 255, 255, 1);
    z-index: 4;
}

.card-1 {
    top: 30px;
    right: 20px;
    animation: floatCard 8s ease-in-out infinite;
    transform-origin: center center;
}

.card-2 {
    top: 120px;
    left: 10px;
    animation: floatCard 8s ease-in-out infinite 0.3s;
    transform-origin: center center;
}

.card-3 {
    bottom: 80px;
    right: 10px;
    animation: floatCard 8s ease-in-out infinite 0.6s;
    transform-origin: center center;
}

.card-icon {
    width: 68px;
    height: 68px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.8rem;
    flex-shrink: 0;
    box-shadow:
        0 12px 24px rgba(102, 126, 234, 0.4),
        inset 0 1px 0 rgba(255, 255, 255, 0.5);
    transition: all 0.3s ease;
}

.hero-card:hover .card-icon {
    transform: scale(1.1) rotate(10deg);
    box-shadow:
        0 16px 32px rgba(102, 126, 234, 0.5),
        inset 0 1px 0 rgba(255, 255, 255, 0.6);
}

.card-content h4 {
    color: #1a202c;
    font-size: 1.2rem;
    margin-bottom: 8px;
    font-weight: 700;
    letter-spacing: 0.3px;
}

.card-content p {
    color: #718096;
    font-size: 0.95rem;
    margin: 0;
    font-weight: 400;
    line-height: 1.5;
}

/* Scroll Indicator Modern */
.scroll-indicator {
    position: absolute;
    bottom: 80px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 16px;
    z-index: 2;
}

.mouse {
    width: 38px;
    height: 68px;
    border: 2px solid rgba(102, 126, 234, 0.3);
    border-radius: 20px;
    display: flex;
    justify-content: center;
    padding-top: 16px;
    position: relative;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(15px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.mouse::before {
    content: '';
    position: absolute;
    top: 10px;
    left: 50%;
    transform: translateX(-50%);
    width: 5px;
    height: 5px;
    background: linear-gradient(to bottom, #667eea, #764ba2);
    border-radius: 50%;
    opacity: 0.7;
}

.wheel {
    width: 6px;
    height: 14px;
    background: linear-gradient(to bottom, #667eea, #764ba2);
    border-radius: 3px;
    animation: scrollModern 2.5s cubic-bezier(0.65, 0, 0.35, 1) infinite;
    box-shadow: 0 2px 4px rgba(102, 126, 234, 0.3);
}

.scroll-text {
    color: #718096;
    font-size: 0.9rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    opacity: 0.9;
    position: relative;
    padding-bottom: 8px;
}

.scroll-text::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 40px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #667eea, transparent);
}

/* New Animations */
@keyframes growBar {
    from {
        height: 0;
    }
    to {
        height: var(--target-height, 120px);
    }
}

@keyframes badgePulse {
    0%, 100% {
        box-shadow:
            0 12px 28px rgba(102, 126, 234, 0.3),
            0 6px 12px rgba(102, 126, 234, 0.2),
            inset 0 1px 0 rgba(255, 255, 255, 0.4);
    }
    50% {
        box-shadow:
            0 16px 36px rgba(102, 126, 234, 0.4),
            0 8px 20px rgba(102, 126, 234, 0.3),
            inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
}

@keyframes statPulse {
    0%, 100% {
        transform: scale(1);
        box-shadow:
            0 12px 30px rgba(102, 126, 234, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.4);
    }
    50% {
        transform: scale(1.03);
        box-shadow:
            0 16px 40px rgba(102, 126, 234, 0.5),
            inset 0 1px 0 rgba(255, 255, 255, 0.6);
    }
}

@keyframes sparkle {
    0%, 100% {
        opacity: 0.7;
        transform: scale(1) rotate(0deg);
    }
    50% {
        opacity: 1;
        transform: scale(1.2) rotate(180deg);
    }
}

@keyframes gradientMove {
    0%, 100% {
        transform: translate(0, 0);
    }
    33% {
        transform: translate(50px, 50px);
    }
    66% {
        transform: translate(-50px, -50px);
    }
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.1);
    }
}

/* Responsive Design for Hero Section */
@media (max-width: 1400px) {
    .hero-container-modern {
        gap: 80px;
        max-width: 1100px;
    }

    .hero-title-modern {
        font-size: 3.8rem;
    }

    .hero-visual-modern {
        height: 450px;
    }
}

@media (max-width: 1200px) {
    .hero-container-modern {
        gap: 60px;
        padding: 0 30px;
    }

    .hero-title-modern {
        font-size: 3.2rem;
    }

    .main-visual {
        width: 340px;
        height: 250px;
    }

    .hero-card {
        width: 250px;
    }
}

@media (max-width: 1024px) {
    .hero-section-modern {
        padding: 100px 0 140px;
        border-radius: 28px;
    }

    .hero-container-modern {
        grid-template-columns: 1fr;
        gap: 80px;
        text-align: center;
    }

    .hero-content-modern::before,
    .hero-content-modern::after {
        display: none;
    }

    .hero-title-modern {
        font-size: 3rem;
        text-align: center;
    }

    .title-line.highlight::after {
        position: relative;
        display: inline-block;
        margin-left: 10px;
        top: 5px;
    }

    .hero-subtitle-modern {
        max-width: 100%;
        margin: 0 auto 50px;
        padding: 20px 25px;
        border-left: none;
        border-radius: 16px;
        border-top: 4px solid;
        border-image: linear-gradient(to right, #667eea, #764ba2) 1;
        text-align: center;
    }

    .hero-subtitle-modern::before {
        left: 50%;
        transform: translateX(-50%);
        top: -25px;
    }

    .hero-stats-modern {
        justify-content: center;
        flex-wrap: wrap;
        gap: 40px;
        padding-top: 20px;
    }

    .hero-stats-modern::before {
        left: 50%;
        transform: translateX(-50%);
        width: 120px;
    }

    .hero-stat-modern:not(:last-child)::after {
        display: none;
    }

    .hero-actions-modern {
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .hero-visual-modern {
        height: 400px;
        margin: 0 auto;
        max-width: 600px;
    }

    .main-visual {
        position: relative;
        margin: 40px auto 0;
        left: auto;
        top: auto;
        transform: none;
    }

    .hero-card {
        position: relative;
        margin: 20px auto;
        width: 100%;
        max-width: 300px;
    }

    .card-1, .card-2, .card-3 {
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        bottom: auto;
        animation: none;
    }

    .scroll-indicator {
        bottom: 60px;
    }
}

@media (max-width: 768px) {
    .hero-section-modern {
        padding: 80px 0 120px;
        border-radius: 24px;
        margin: -10px 0 40px;
    }

    .hero-container-modern {
        padding: 0 20px;
    }

    .hero-title-modern {
        font-size: 2.5rem;
    }

    .hero-subtitle-modern {
        font-size: 1.2rem;
        padding: 20px;
        margin-bottom: 40px;
    }

    .hero-badge {
        font-size: 0.9rem;
        padding: 12px 24px;
        margin-bottom: 40px;
    }

    .hero-stats-modern {
        gap: 30px;
        margin-bottom: 40px;
    }

    .hero-stat-modern .stat-number {
        font-size: 2.2rem;
    }

    .hero-stat-modern .stat-label {
        font-size: 0.9rem;
    }

    .btn-primary-modern,
    .btn-secondary-modern {
        padding: 18px 32px;
        font-size: 1.1rem;
        min-width: 100%;
        justify-content: center;
    }

    .btn-content {
        gap: 10px;
    }

    .hero-actions-modern {
        flex-direction: column;
        gap: 15px;
    }

    .hero-visual-modern {
        height: 350px;
    }

    .main-visual {
        width: 300px;
        height: 220px;
        padding: 25px;
    }

    .visual-graph {
        height: 120px;
        gap: 40px;
    }

    .graph-line {
        width: 60px;
    }

    .scroll-indicator {
        bottom: 40px;
    }
}

@media (max-width: 480px) {
    .hero-section-modern {
        padding: 60px 0 100px;
        border-radius: 20px;
    }

    .hero-title-modern {
        font-size: 2rem;
        line-height: 1.2;
    }

    .title-line.highlight::after {
        font-size: 1.8rem;
        top: 3px;
    }

    .hero-subtitle-modern {
        font-size: 1.1rem;
        padding: 15px;
        margin-bottom: 30px;
    }

    .hero-badge {
        font-size: 0.8rem;
        padding: 10px 20px;
        margin-bottom: 30px;
    }

    .hero-stats-modern {
        gap: 25px;
        margin-bottom: 30px;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .hero-stat-modern .stat-number::after {
        left: 50%;
        transform: translateX(-50%);
    }

    .btn-primary-modern,
    .btn-secondary-modern {
        padding: 16px 24px;
        font-size: 1rem;
    }

    .main-visual {
        width: 280px;
        height: 200px;
        padding: 20px;
    }

    .visual-graph {
        height: 100px;
        gap: 30px;
    }

    .graph-line {
        width: 50px;
    }

    .line-label {
        font-size: 0.85rem;
        bottom: -30px;
    }

    .visual-number {
        font-size: 1.6rem;
    }

    .scroll-indicator {
        bottom: 30px;
    }
}
/* ===== SECTION STYLES ===== */
section {
    background: white;
    padding: 40px 0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin: 30px 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.section-header {
    text-align: center;
    margin-bottom: 40px;
}

.section-title {
    color: #667eea;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 15px;
    position: relative;
    display: inline-block;
    padding-bottom: 12px;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    border-radius: 2px;
}

.section-subtitle {
    font-size: 1rem;
    color: #666;
    max-width: 600px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ===== PROBLEM SECTION ===== */
.section-problem {
    background: #f8f9fa;
}

.problem-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.problem-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
}

.problem-card:hover {
    transform: translateY(-5px);
}

.problem-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    color: white;
    font-size: 1.5rem;
}

.problem-card h3 {
    color: #333;
    font-size: 1.3rem;
    margin-bottom: 12px;
    font-weight: 600;
}

.problem-card p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
    font-size: 0.95rem;
}

.problem-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.problem-list li {
    padding: 8px 0;
    border-bottom: 1px solid #eee;
    color: #666;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 10px;
}

.problem-list li:last-child {
    border-bottom: none;
}

.problem-list li i {
    color: #ff6b6b;
    font-size: 0.85rem;
}

/* ===== STATISTICS SECTION ===== */
.section-stats {
    background: white;
    padding: 40px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
}

.stat-card {
    text-align: center;
    padding: 30px 20px;
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border-radius: 15px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
}

.stat-card:hover {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    transform: translateY(-5px);
}

.stat-card:hover .stat-value,
.stat-card:hover .stat-desc,
.stat-card:hover .stat-source {
    color: white;
}

.stat-value {
    font-size: 2.8rem;
    font-weight: 800;
    color: #667eea;
    margin-bottom: 8px;
    line-height: 1;
}

.stat-value small {
    font-size: 1.5rem;
    font-weight: 600;
}

.stat-desc {
    font-size: 1rem;
    color: #333;
    font-weight: 500;
    margin-bottom: 8px;
    line-height: 1.4;
}

.stat-source {
    font-size: 0.85rem;
    color: #666;
    opacity: 0.8;
}

/* ===== PRINCIPLES SECTION ===== */
.section-principles {
    background: #f8f9fa;
}

.principles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.principle-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    position: relative;
    overflow: hidden;
    transition: transform 0.3s ease;
}

.principle-card:hover {
    transform: translateY(-5px);
}

.principle-number {
    position: absolute;
    top: 15px;
    right: 15px;
    font-size: 4rem;
    font-weight: 800;
    color: rgba(102, 126, 234, 0.1);
    line-height: 1;
}

.principle-icon {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.5rem;
    margin-bottom: 20px;
}

.principle-title {
    font-size: 1.3rem;
    color: #333;
    margin-bottom: 12px;
    font-weight: 600;
}

.principle-desc {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 0.95rem;
}

.principle-tips {
    background: #f8f9fa;
    padding: 18px;
    border-radius: 10px;
    border-left: 4px solid #667eea;
}

.principle-tips h4 {
    color: #333;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.95rem;
}

.principle-tips h4 i {
    color: #667eea;
    font-size: 1rem;
}

.principle-tips ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.principle-tips li {
    padding: 5px 0;
    color: #555;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 8px;
}

.principle-tips li i {
    font-size: 0.8rem;
}

.principle-tips li i.fa-check-circle {
    color: #48bb78;
}

.principle-tips li i.fa-exclamation-circle {
    color: #ed8936;
}

.principle-tips li i.fa-clock {
    color: #4299e1;
}

.principle-tips li i.fa-star {
    color: #9f7aea;
}

/* ===== CHALLENGE SECTION ===== */
.section-challenge {
    background: white;
}

.challenge-timeline {
    max-width: 900px;
    margin: 0 auto;
    position: relative;
}

.challenge-timeline::before {
    content: '';
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #667eea, #764ba2);
    transform: translateX(-50%);
}

.timeline-phase {
    position: relative;
    margin-bottom: 40px;
}

.timeline-phase:nth-child(odd) {
    padding-right: calc(50% + 20px);
    text-align: right;
}

.timeline-phase:nth-child(even) {
    padding-left: calc(50% + 20px);
}

.timeline-phase::before {
    content: '';
    position: absolute;
    top: 25px;
    width: 16px;
    height: 16px;
    background: white;
    border: 4px solid #667eea;
    border-radius: 50%;
}

.timeline-phase:nth-child(odd)::before {
    right: calc(50% - 8px);
}

.timeline-phase:nth-child(even)::before {
    left: calc(50% - 8px);
}

.phase-header {
    margin-bottom: 12px;
}

.phase-label {
    display: inline-block;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 8px;
}

.phase-title {
    font-size: 1.2rem;
    color: #333;
    margin: 0;
    font-weight: 600;
}

.phase-content {
    background: #f8f9fa;
    padding: 18px;
    border-radius: 10px;
    border-left: 4px solid #667eea;
}

.phase-content p {
    color: #333;
    margin-bottom: 12px;
    font-weight: 500;
    font-size: 0.95rem;
}

.phase-tasks {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.task {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #555;
    font-size: 0.9rem;
}

.task i {
    color: #48bb78;
    font-size: 0.9rem;
}

/* ===== TOOLS & FEATURES SECTION ===== */
.section-tools-features {
    background: #f8f9fa;
}

.cards-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 25px;
    margin-top: 20px;
}

.card {
    background: white;
    border-radius: 15px;
    padding: 30px 25px;
    text-decoration: none;
    color: inherit;
    display: block;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    border: 1px solid #e9ecef;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    height: 100%;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    border-color: #667eea;
}

.card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    transform: scaleX(0);
    transition: transform 0.3s ease;
}

.card:hover::before {
    transform: scaleX(1);
}

.card-icon {
    font-size: 3rem;
    margin-bottom: 20px;
    display: block;
    line-height: 1;
}

.card h3 {
    color: #333;
    font-size: 1.3rem;
    margin-bottom: 12px;
    font-weight: 600;
    line-height: 1.3;
}

.card p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 0.95rem;
    flex-grow: 1;
}

.card-arrow {
    color: #667eea;
    font-size: 1.2rem;
    transition: transform 0.3s ease;
    opacity: 0;
    transform: translateX(-10px);
}

.card:hover .card-arrow {
    opacity: 1;
    transform: translateX(0);
}

/* ===== STORIES SECTION ===== */
.section-stories {
    background: white;
}

.stories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
}

.story-card {
    background: white;
    border-radius: 15px;
    padding: 25px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    border: 1px solid #e9ecef;
    transition: transform 0.3s ease;
}

.story-card:hover {
    transform: translateY(-5px);
}

.story-content {
    position: relative;
    margin-bottom: 20px;
}

.quote-icon {
    position: absolute;
    top: -10px;
    left: -5px;
    font-size: 2rem;
    color: rgba(102, 126, 234, 0.2);
}

.story-content p {
    color: #555;
    line-height: 1.6;
    font-style: italic;
    margin: 0;
    padding-left: 15px;
    font-size: 0.95rem;
}

.story-author {
    display: flex;
    align-items: center;
    gap: 12px;
    padding-top: 15px;
    border-top: 1px solid #e9ecef;
}

.author-avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #667eea, #764ba2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.author-info h4 {
    color: #333;
    margin: 0 0 3px 0;
    font-size: 1rem;
}

.author-info p {
    color: #666;
    margin: 0;
    font-size: 0.85rem;
}

/* ===== CTA SECTION ===== */
.section-cta {
    background: linear-gradient(135deg, rgba(81, 83, 219, 0.9) 0%, rgba(103, 126, 234, 0.9) 100%);
    color: white;
    text-align: center;
    padding: 60px 0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    margin: 40px 0;
}

.cta-content {
    max-width: 700px;
    margin: 0 auto;
    padding: 0 20px;
}

.cta-title {
    font-size: 2.2rem;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.2;
    text-shadow: 1px 2px 4px rgba(0,0,0,0.3);
}

.cta-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    margin-bottom: 30px;
    line-height: 1.6;
}

.cta-features {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 30px;
}

.feature {
    display: flex;
    align-items: center;
    gap: 8px;
    background: rgba(255, 255, 255, 0.1);
    padding: 8px 15px;
    border-radius: 20px;
    backdrop-filter: blur(10px);
    font-size: 0.9rem;
}

.feature i {
    font-size: 1rem;
}

.cta-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.btn-cta-primary, .btn-cta-secondary {
    padding: 14px 28px;
    border-radius: 50px;
    font-weight: 600;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    transition: all 0.3s ease;
    font-size: 1rem;
    min-width: 200px;
    justify-content: center;
    cursor: pointer;
}

.btn-cta-primary {
    background: white;
    color: #667eea;
    border: none;
}

.btn-cta-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.btn-cta-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.btn-cta-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-3px);
}

.cta-note {
    font-size: 0.85rem;
    opacity: 0.8;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

.cta-note i {
    font-size: 0.9rem;
}

/* ===== NEWSLETTER SECTION ===== */
.section-newsletter {
    background: #f8f9fa;
    padding: 40px 0;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    margin: 40px 0;
}

.newsletter-card {
    background: white;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    align-items: center;
}

.newsletter-content h3 {
    color: #333;
    font-size: 1.5rem;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.newsletter-content h3 i {
    color: #667eea;
    font-size: 1.3rem;
}

.newsletter-content p {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 0.95rem;
}

.newsletter-form {
    max-width: 500px;
}

.form-group {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.form-input {
    flex: 1;
    padding: 12px 18px;
    border: 2px solid #e0e0e0;
    border-radius: 50px;
    font-size: 0.95rem;
    transition: border-color 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.form-input:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.form-button {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    border: none;
    padding: 12px 25px;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
    font-family: 'Poppins', sans-serif;
}

.form-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
}

.form-note {
    font-size: 0.8rem;
    color: #666;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-note i {
    color: #48bb78;
    font-size: 0.9rem;
}

.newsletter-stats {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.newsletter-stat {
    text-align: center;
}

.stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: #667eea;
    margin-bottom: 5px;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
}

/* ===== ANIMATIONS ===== */
@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

@keyframes scroll {
    0% {
        transform: translateY(0);
        opacity: 1;
    }
    100% {
        transform: translateY(15px);
        opacity: 0;
    }
}

@keyframes bounce {
    0%, 100% {
        transform: translateX(0);
    }
    50% {
        transform: translateX(3px);
    }
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* ===== NAVIGATION ===== */
.nav {
    margin-bottom: 20px;
}

.nav a {
    color: white;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-weight: 500;
    transition: opacity 0.3s;
}

.nav a:hover {
    opacity: 0.8;
}

/* ===== SCROLL PROGRESS ===== */
.scroll-progress {
    position: fixed;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: linear-gradient(90deg, #667eea, #764ba2);
    z-index: 10000;
    transition: width 0.3s ease;
}

/* ===== RESPONSIVE DESIGN ===== */
@media (max-width: 1024px) {
    .hero-container-modern {
        grid-template-columns: 1fr;
        gap: 40px;
        text-align: center;
    }

    .hero-title-modern {
        font-size: 2.8rem;
    }

    .hero-subtitle-modern {
        max-width: 100%;
        margin-left: auto;
        margin-right: auto;
    }

    .hero-stats-modern {
        justify-content: center;
    }

    .hero-actions-modern {
        justify-content: center;
    }

    .hero-card-stack {
        height: 350px;
    }

    .card-1, .card-2, .card-3 {
        position: relative;
        top: auto;
        right: auto;
        left: auto;
        bottom: auto;
        margin: 0 auto 15px;
        width: 100%;
        max-width: 250px;
    }

    .main-visual {
        position: relative;
        left: auto;
        transform: none;
        width: 100%;
        max-width: 300px;
        margin: 30px auto 0;
    }

    .challenge-timeline::before {
        left: 30px;
    }

    .timeline-phase:nth-child(odd),
    .timeline-phase:nth-child(even) {
        padding-left: 60px;
        padding-right: 0;
        text-align: left;
    }

    .timeline-phase::before {
        left: 21px !important;
    }

    .cards-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .newsletter-card {
        grid-template-columns: 1fr;
        gap: 25px;
    }
}

@media (max-width: 768px) {
    .container-home {
        padding: 10px;
    }

    .hero-section-modern {
        padding: 60px 0 80px;
    }

    .hero-title-modern {
        font-size: 2.2rem;
    }

    .hero-subtitle-modern {
        font-size: 1.1rem;
    }

    .hero-stats-modern {
        gap: 20px;
        flex-wrap: wrap;
    }

    .hero-stat-modern .stat-number {
        font-size: 1.8rem;
    }

    .hero-actions-modern {
        flex-direction: column;
        align-items: stretch;
    }

    .btn-primary-modern,
    .btn-secondary-modern {
        width: 100%;
        justify-content: center;
    }

    .hero-card-stack {
        height: auto;
    }

    .section-title {
        font-size: 1.5rem;
    }

    .section-subtitle {
        font-size: 0.95rem;
    }

    .cta-title {
        font-size: 1.8rem;
    }

    .cta-subtitle {
        font-size: 1rem;
    }

    .problem-grid,
    .principles-grid,
    .stories-grid {
        grid-template-columns: 1fr;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .cards-grid {
        grid-template-columns: 1fr;
    }

    .cta-features {
        gap: 12px;
    }

    .feature {
        padding: 6px 12px;
        font-size: 0.85rem;
    }

    .form-group {
        flex-direction: column;
    }

    .form-button {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 480px) {
    .hero-title-modern {
        font-size: 1.8rem;
    }

    .hero-subtitle-modern {
        font-size: 1rem;
    }

    .hero-badge {
        font-size: 0.8rem;
        padding: 6px 12px;
    }

    .hero-stats-modern {
        gap: 15px;
    }

    .hero-stat-modern .stat-number {
        font-size: 1.5rem;
    }

    .hero-stat-modern .stat-label {
        font-size: 0.8rem;
    }

    .section-title {
        font-size: 1.3rem;
    }

    .cta-title {
        font-size: 1.6rem;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .btn-cta-primary, .btn-cta-secondary {
        width: 100%;
        justify-content: center;
        min-width: unset;
    }

    .hero-cta,
    .cta-actions {
        flex-direction: column;
    }

    section {
        padding: 30px 0;
        margin: 20px 0;
    }

    .container {
        padding: 0 15px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter Animation for hero stats
    const heroStatNumbers = document.querySelectorAll('.hero-stat-modern .stat-number');

    heroStatNumbers.forEach(stat => {
        const target = parseInt(stat.textContent);
        let current = 0;
        const increment = target / 30;

        const updateCounter = () => {
            if (current < target) {
                current += increment;
                stat.textContent = Math.ceil(current) + (stat.textContent.includes('+') ? '+' : '');
                setTimeout(updateCounter, 50);
            } else {
                stat.textContent = target + (stat.textContent.includes('+') ? '+' : '');
            }
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    updateCounter();
                    observer.unobserve(entry.target.parentElement);
                }
            });
        }, { threshold: 0.5 });

        observer.observe(stat.parentElement);
    });

    // Animate graph lines on scroll
    const animateGraphLines = () => {
        const graphLines = document.querySelectorAll('.line-fill');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const line = entry.target;
                    if (line.parentElement.classList.contains('growth')) {
                        line.style.height = '80px';
                    } else if (line.parentElement.classList.contains('expense')) {
                        line.style.height = '50px';
                    }
                }
            });
        }, { threshold: 0.5 });

        graphLines.forEach(line => observer.observe(line));
    };

    // Scroll animations for all sections
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Animate cards
        const cards = document.querySelectorAll('.problem-card, .principle-card, .card, .story-card, .stat-card');
        cards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'all 0.6s ease';
            observer.observe(card);
        });

        // Animate timeline phases
        const phases = document.querySelectorAll('.timeline-phase');
        phases.forEach((phase, index) => {
            phase.style.opacity = '0';
            phase.style.transform = 'translateX(' + (index % 2 === 0 ? '-30px' : '30px') + ')';
            phase.style.transition = 'all 0.6s ease ' + (index * 0.2) + 's';
            observer.observe(phase);
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetElement = document.querySelector(targetId);
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });

    // Newsletter form submission
    const newsletterForm = document.querySelector('.newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const form = this;
            const submitButton = form.querySelector('.form-button');
            const originalHTML = submitButton.innerHTML;

            // Show loading state
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
            submitButton.disabled = true;

            // Simulate API call
            setTimeout(() => {
                // Show success state
                submitButton.innerHTML = '<i class="fas fa-check"></i> Berhasil!';
                submitButton.style.background = '#48bb78';
                form.reset();

                // Reset after 2 seconds
                setTimeout(() => {
                    submitButton.innerHTML = originalHTML;
                    submitButton.style.background = '';
                    submitButton.disabled = false;
                }, 2000);
            }, 1500);
        });
    }

    // Card hover effects
    document.querySelectorAll('.card, .hero-card').forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-10px)';
        });

        card.addEventListener('mouseleave', function() {
            if (!this.classList.contains('animated')) {
                this.style.transform = 'translateY(0)';
            }
        });
    });

    // Initialize everything
    animateGraphLines();
    initScrollAnimations();

    // Add scroll progress indicator
    const progressBar = document.createElement('div');
    progressBar.className = 'scroll-progress';
    progressBar.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        z-index: 10000;
        transition: width 0.3s ease;
    `;
    document.body.appendChild(progressBar);

    window.addEventListener('scroll', () => {
        const winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        const height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        const scrolled = (winScroll / height) * 100;
        progressBar.style.width = scrolled + '%';
    });
});
</script>
@endpush
