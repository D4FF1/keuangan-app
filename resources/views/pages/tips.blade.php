<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips Anti Boros - Belajar Ngatur Uang Jajan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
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
            padding: 20px;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            opacity: 0;
            animation: fadeIn 0.8s ease-in forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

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

        header {
            text-align: center;
            padding: 30px 20px;
            color: white;
        }

        h1 {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .content-box {
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            margin: 25px 0;
        }

        .intro-text {
            color: #555;
            line-height: 1.8;
            margin-bottom: 30px;
            font-size: 1.05rem;
        }

        .tips-list {
            list-style: none;
        }

        .tip-item {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 15px;
            margin-bottom: 20px;
            border-left: 5px solid #667eea;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .tip-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.2);
        }

        .tip-item.checked {
            background: #e8f5e9;
            border-left-color: #4CAF50;
        }

        .tip-item.checked .tip-icon {
            background: #4CAF50;
        }

        .tip-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            display: inline-block;
            width: 60px;
            height: 60px;
            background: #667eea;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s;
        }

        .tip-item h3 {
            color: #667eea;
            font-size: 1.3rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .tip-item.checked h3 {
            color: #4CAF50;
        }

        .tip-item p {
            color: #666;
            line-height: 1.7;
            font-size: 1rem;
        }

        .checkmark {
            font-size: 1.5rem;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .tip-item.checked .checkmark {
            opacity: 1;
        }

        .progress-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 25px;
            border-radius: 15px;
            color: white;
            text-align: center;
            margin: 30px 0;
        }

        .progress-section h3 {
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .progress-bar {
            background: rgba(255,255,255,0.3);
            height: 30px;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 10px;
        }

        .progress-fill {
            background: white;
            height: 100%;
            width: 0%;
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
            font-weight: 600;
        }

        .motivation-box {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .motivation-box h3 {
            color: #856404;
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .motivation-box p {
            color: #856404;
            line-height: 1.7;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
            }

            .content-box {
                padding: 25px 20px;
            }

            .tip-item {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="{{ route('dashboard') }}"> Kembali ke Beranda</a>
        </div>

        <header>
            <h1>Biar Duit Ga Ngilang Entah Kemana</h1>
        </header>

        <div class="content-box">
            <p class="intro-text">
                Boros tuh sebenernya bukan soal seberapa banyak yang kamu belanjain, tapi tentang
                <strong>kemana aja duitmu lari</strong>. Kadang kita ga sadar uang jajan abis
                buat hal-hal kecil yang sebenernya ga penting-penting amat. Ini tips yang gampang
                langsung dipraktekin! 💪
            </p>

            <div class="progress-section">
                <h3>Udah Dipraktein yang Mana Aja?</h3>
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill">0%</div>
                </div>
                <p id="progressText">Klik yang udah kamu lakuin!</p>
            </div>

            <ul class="tips-list">
                <li class="tip-item" onclick="toggleTip(this)">
                    <div class="tip-icon">💰</div>
                    <h3>
                        1. Bagi Jadi 3 Bagian
                        <span class="checkmark">✓</span>
                    </h3>
                    <p>
                        Tiap dapet uang jajan, langsung bagi jadi 3: <strong>50% buat kebutuhan</strong>
                        (makan, ongkos), <strong>30% buat jajan/seneng-seneng</strong>, terus <strong>20% ditabung</strong>.
                        Jadi masih bisa enjoy tapi tetep nabung!
                    </p>
                </li>

                <li class="tip-item" onclick="toggleTip(this)">
                    <div class="tip-icon">⏰</div>
                    <h3>
                        2. Tunda 24 Jam Dulu
                        <span class="checkmark">✓</span>
                    </h3>
                    <p>
                        Pengen beli sesuatu yang ga urgent? Tahan dulu 24 jam. Besoknya masih
                        pengen dan duitnya ga ganggu tabungan, baru deh beli. Biasanya kalo udah ditunda
                        suka ilang sendiri kok keinginannya!
                    </p>
                </li>

                <li class="tip-item" onclick="toggleTip(this)">
                    <div class="tip-icon">📝</div>
                    <h3>
                        3. Catat Aja di HP
                        <span class="checkmark">✓</span>
                    </h3>
                    <p>
                        Ga usah ribet pake aplikasi. Cukup catat di notes HP: tanggal, beli apa,
                        berapa. Seminggu kemudian coba cek lagi: "Wah, ternyata banyak banget duit keluar
                        buat jajan yang ga perlu!" Pas tau gini, otomatis lebih aware.
                    </p>
                </li>

                <li class="tip-item" onclick="toggleTip(this)">
                    <div class="tip-icon">🚫</div>
                    <h3>
                        4. Stop "Bocor Halus"
                        <span class="checkmark">✓</span>
                    </h3>
                    <p>
                        Bocor halus itu pengeluaran kecil tapi sering: beli minuman 10 ribu tiap hari,
                        jajan kecil 5 ribu tiap istirahat. Keliatan kecil kan? Tapi coba deh dikumpulin
                        sebulan bisa ratusan ribu! Kurangin frekuensinya aja.
                    </p>
                </li>

                <li class="tip-item" onclick="toggleTip(this)">
                    <div class="tip-icon">🎯</div>
                    <h3>
                        5. Punya Target Jelas
                        <span class="checkmark">✓</span>
                    </h3>
                    <p>
                        Kenapa sih nabung? Mau beli apa? Earphone? Keyboard? Dana darurat? Tulis tujuanmu
                        terus jadiin wallpaper HP. Tiap mau jajan yang ga perlu, inget tuh tujuan.
                        "Ah mending nabung dulu deh, nanti bisa beli yang lebih bagus!"
                    </p>
                </li>
            </ul>

            <div class="motivation-box">
                <h3>🔥 Keep Going!</h3>
                <p>
                    <strong>"Disiplin itu jembatan dari tujuan ke hasil."</strong>
                    Ga perlu langsung sempurna kok. Pilih satu tips yang paling gampang,
                    lakuin terus sampe jadi kebiasaan, baru deh tambahin yang lain. Progres dikit-dikit
                    juga tetep progres! 💪
                </p>
            </div>
        </div>
    </div>

    <script>
        let checkedCount = 0;
        const totalTips = document.querySelectorAll('.tip-item').length;

        function toggleTip(element) {
            element.classList.toggle('checked');
            updateProgress();
        }

        function updateProgress() {
            checkedCount = document.querySelectorAll('.tip-item.checked').length;
            const percentage = Math.round((checkedCount / totalTips) * 100);

            const progressFill = document.getElementById('progressFill');
            const progressText = document.getElementById('progressText');

            progressFill.style.width = percentage + '%';
            progressFill.textContent = percentage + '%';

            if (percentage === 0) {
                progressText.textContent = 'Klik yang udah kamu lakuin!';
            } else if (percentage < 50) {
                progressText.textContent = 'Oke nih! Lanjut yang lain! 💪';
            } else if (percentage < 100) {
                progressText.textContent = 'Mantep! Udah di jalur yang bener! 🔥';
            } else {
                progressText.textContent = '🎉 Perfect! Kamu udah jago ngatur duit! 🏆';
            }
        }

        // Animation on scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, observerOptions);

        document.querySelectorAll('.tip-item').forEach((item, index) => {
            item.style.opacity = '0';
            item.style.transform = 'translateY(20px)';
            item.style.transition = 'all 0.5s ease';
            observer.observe(item);
        });
    </script>
</body>
</html>
