@extends('layouts.app')

@section('title', 'Cara Ngatur Duit Jajan - Panduan Lengkap')

@section('content')
<div class="container">
    <header>
        <h1>Cara Ngatur Duit Jajan</h1>
        <p class="subtitle">Panduan Lengkap Biar Uang Nggak Cepat Habis & Bisa Nabung 💰</p>

        <div class="header-stats">
            <div class="header-stat">
                <div class="header-stat-number">90%</div>
                <div class="header-stat-text">Sukses dari Kebiasaan Kecil</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-number">5 Menit</div>
                <div class="header-stat-text">Cukup untuk Mulai</div>
            </div>
            <div class="header-stat">
                <div class="header-stat-number">1000+</div>
                <div class="header-stat-text">Sudah Berhasil</div>
            </div>
        </div>
    </header>

    <div class="intro">
        <p>
            <strong>Hai Sobat Finansial! 👋</strong> Pernah nggak sih ngerasa duit jajan cepet banget habis? Tenang, kamu nggak sendirian!
        </p>

        <p>
            Website ini hadir sebagai solusi praktis buat belajar ngatur duit jajan dengan cara yang <strong>mudah dipahami dan bisa langsung dipraktekkin</strong>.
        </p>

        <div class="intro-highlight">
            <h3><i class="fas fa-rocket"></i> Transformasi Finansial dalam 30 Hari</h3>
            <p>Dengan konsisten menerapkan metode di sini, dalam 30 hari kamu bisa punya tabungan pertama, mengurangi pengeluaran tidak perlu, dan punya rencana keuangan yang jelas!</p>
        </div>
    </div>

    <div class="main-stats">
        <div class="main-stat">
            <div class="main-stat-number">75%</div>
            <div class="main-stat-text">Generasi muda kesulitan mengelola uang jajan</div>
        </div>
        <div class="main-stat">
            <div class="main-stat-number">Rp 2,1 Jt</div>
            <div class="main-stat-text">Rata-rata pengeluaran jajan di kota besar</div>
        </div>
        <div class="main-stat">
            <div class="main-stat-number">40%</div>
            <div class="main-stat-text">Sukses menabung setelah mulai mencatat</div>
        </div>
    </div>

    <!-- ... (isi konten lainnya sama seperti kode HTML asli) ... -->

    <h2 class="cards-section-title">Tools & Fitur</h2>

    <div class="cards-grid">
        <!-- Card-card yang sudah ada -->
        <a href="{{ route('simulasi') }}" class="card">
            <div class="card-icon">🧮</div>
            <h3>Simulasi Nabung</h3>
            <p>Hitung nabung rutin bakal jadi berapa. Lihat keajaiban bunga berbunga!</p>
        </a>

        <a href="{{ route('budget') }}" class="card">
            <div class="card-icon">💰</div>
            <h3>Atur Budget</h3>
            <p>Trik 50-30-20 yang bisa bantu kamu bagi duit dengan benar.</p>
        </a>

        <a href="{{ route('tips') }}" class="card">
            <div class="card-icon">💡</div>
            <h3>Tips Biar Ga Boros</h3>
            <p>50+ tips praktis yang bisa langsung diterapkan.</p>
        </a>

        <a href="{{ route('tracker') }}" class="card">
            <div class="card-icon">📊</div>
            <h3>Catat Pengeluaran</h3>
            <p>Mulai catat biar tau pola pengeluaranmu.</p>
        </a>

        <!-- Tambahan Card Baru -->
        <a href="{{ route('quiz') }}" class="card">
            <div class="card-icon">📝</div>
            <h3>Quiz Finansial</h3>
            <p>Test gaya pengelolaan uangmu & dapatkan saran personal!</p>
        </a>

        <a href="{{ route('kebutuhan-keinginan') }}" class="card">
            <div class="card-icon">🤔</div>
            <h3>Kebutuhan vs Keinginan</h3>
            <p>Belajar bedakan mana yang penting & mana yang impulsif.</p>
        </a>

        <a href="{{ route('target') }}" class="card">
            <div class="card-icon">🎯</div>
            <h3>Set Target Keuangan</h3>
            <p>Buat target realistis & lacak progres menuju impianmu.</p>
        </a>
    </div>

    <div class="newsletter">
        <h3>Dapatkan Tips Eksklusif Gratis!</h3>
        <p>Bergabunglah dengan 10.000+ orang yang sudah menerima tips mingguan. Gratis, tanpa spam!</p>

        <form class="newsletter-form" method="POST" action="{{ route('subscribe') }}">
            @csrf
            <input type="email" name="email" class="newsletter-input" placeholder="Masukkan email kamu..." required>
            <button type="submit" class="newsletter-button">Daftar Sekarang</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // JavaScript khusus untuk halaman home
    document.addEventListener('DOMContentLoaded', function() {
        // Smooth scroll untuk semua link internal
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Animasi elemen on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -30px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, observerOptions);

        // Animasikan semua card
        document.querySelectorAll('.card').forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = `all 0.5s ease ${index * 0.08}s`;
            observer.observe(card);
        });

        // Animasikan main stats
        document.querySelectorAll('.main-stat').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.5s ease ${index * 0.15 + 0.2}s`;
            observer.observe(item);
        });

        // Animasikan principles
        document.querySelectorAll('.principle').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = `all 0.5s ease ${index * 0.1 + 0.3}s`;
            observer.observe(item);
        });

        // FAQ Toggle
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const faqItem = this.parentElement;
                const isActive = faqItem.classList.contains('active');

                // Tutup semua FAQ
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Buka yang diklik jika sebelumnya tidak aktif
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            });
        });

        // Form Newsletter
        const newsletterForm = document.querySelector('.newsletter-form');
        if (newsletterForm) {
            newsletterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const form = this;
                const formData = new FormData(form);

                fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        form.querySelector('.newsletter-input').value = '';

                        setTimeout(() => {
                            const button = form.querySelector('.newsletter-button');
                            const originalText = button.innerHTML;
                            button.innerHTML = '<i class="fas fa-check"></i> Terdaftar!';
                            button.style.background = '#48bb78';

                            setTimeout(() => {
                                button.innerHTML = originalText;
                                button.style.background = 'white';
                            }, 2000);
                        }, 500);
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                });
            });
        }
    });
</script>
@endpush
