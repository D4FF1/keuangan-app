<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Target & Rencana - Belajar Ngatur Uang Jajan</title>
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
            max-width: 1000px;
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

        .planner {
            background: #f8f9ff;
            padding: 30px;
            border-radius: 15px;
            margin: 25px 0;
        }

        .step {
            margin-bottom: 30px;
        }

        .step h3 {
            color: #667eea;
            font-size: 1.2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-number {
            background: #667eea;
            color: white;
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #555;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: border-color 0.3s;
        }

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        textarea {
            min-height: 80px;
            resize: vertical;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s;
            width: 100%;
            font-family: 'Poppins', sans-serif;
            margin-top: 20px;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .result-section {
            display: none;
            margin-top: 30px;
        }

        .result-section.show {
            display: block;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            border-left: 5px solid #4CAF50;
        }

        .result-card h4 {
            color: #4CAF50;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .result-info {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .result-info strong {
            color: #667eea;
        }

        .milestone-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .milestone-table th,
        .milestone-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        .milestone-table th {
            background: #667eea;
            color: white;
            font-weight: 600;
        }

        .milestone-table tr:hover {
            background: #f8f9ff;
        }

        .progress-bar-container {
            background: #e0e0e0;
            height: 40px;
            border-radius: 20px;
            overflow: hidden;
            margin: 25px 0;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
        }

        .progress-bar-fill {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            width: 0%;
            transition: width 1s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.4);
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            padding: 0 5px;
            font-size: 0.9rem;
            color: #666;
        }

        .progress-label {
            background: #f8f9ff;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            color: #667eea;
            margin-bottom: 10px;
            display: inline-block;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
            }

            .content-box {
                padding: 25px 20px;
            }

            .milestone-table {
                font-size: 0.9rem;
            }

            .milestone-table th,
            .milestone-table td {
                padding: 10px;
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
            <h1>Nabung Tanpa Target = Jalan Tanpa Arah</h1>
        </header>

        <div class="content-box">
            <p class="intro-text">
                Nabung ga ada tujuannya tuh kayak jalan ga tau mau kemana. Gampang banget tergoda
                buat ambil lagi karena "toh ga tau juga mau dipake buat apa". Dengan
                <strong>target yang jelas</strong>, motivasimu lebih kuat buat konsisten.
                Yuk, bikin rencana nabung yang masuk akal! 🎯
            </p>

            <div class="planner">
                <h2 style="color: #667eea; margin-bottom: 25px; text-align: center;">
                    📋 Rencana Nabungmu
                </h2>

                <div class="step">
                    <h3>
                        <span class="step-number">1</span>
                        Tentuin Tujuan
                    </h3>
                    <div class="input-group">
                        <label for="goal">Pengen beli apa?</label>
                        <input type="text" id="goal" placeholder="Contoh: Earphone Bluetooth, Keyboard Gaming, Dana Darurat">
                    </div>
                </div>

                <div class="step">
                    <h3>
                        <span class="step-number">2</span>
                        Harganya Berapa?
                    </h3>
                    <div class="input-group">
                        <label for="targetPrice">Berapa harga barang yang mau kamu beli? (Rp)</label>
                        <input type="number" id="targetPrice" placeholder="Contoh: 500000" min="0">
                    </div>
                </div>

                <div class="step">
                    <h3>
                        <span class="step-number">3</span>
                        Bisa Sisihkan Berapa?
                    </h3>
                    <div class="input-group">
                        <label for="dailySaving">Realistis aja, per hari bisa sisihkan berapa? (Rp)</label>
                        <input type="number" id="dailySaving" placeholder="Contoh: 10000" min="0">
                    </div>
                </div>

                <button class="btn" onclick="calculatePlan()">Bikin Rencana Sekarang!</button>
            </div>

            <div class="result-section" id="resultSection">
                <div class="result-card">
                    <h4>🎉 Rencana Nabung Buat: <span id="displayGoal"></span></h4>

                    <div class="result-info">
                        <p><strong>Target:</strong> <span id="displayPrice"></span></p>
                        <p><strong>Nabung per Hari:</strong> <span id="displayDaily"></span></p>
                        <p><strong>Waktu yang Dibutuhin:</strong> <span id="displayDays"></span></p>
                    </div>

                    <div style="margin-top: 30px;">
                        <span class="progress-label">📊 Visualisasi Progress</span>
                        <div class="progress-bar-container">
                            <div class="progress-bar-fill" id="progressBar">0%</div>
                        </div>
                        <div class="progress-info">
                            <span>🎯 Mulai</span>
                            <span id="progressPercentText" style="font-weight: 600; color: #667eea;">0%</span>
                            <span>✨ Target Tercapai</span>
                        </div>
                    </div>

                    <h4 style="margin-top: 30px;">📅 Milestone Mingguan:</h4>
                    <table class="milestone-table">
                        <thead>
                            <tr>
                                <th>Minggu</th>
                                <th>Target Terkumpul</th>
                                <th>Progress</th>
                            </tr>
                        </thead>
                        <tbody id="milestoneTable">
                        </tbody>
                    </table>

                    <div class="reflection-box">
                        <h4>🤔 Pertanyaan Penting Buat Diri Sendiri:</h4>
                        <ul>
                            <li>Apa yang paling mungkin bikin kamu gagal nabung?</li>
                            <li>Gimana cara ngatasin godaan itu?</li>
                            <li>Siapa yang bisa ngingetin kalau kamu lupa?</li>
                            <li>Gimana rasanya nanti kalau udah berhasil?</li>
                        </ul>
                        <p style="margin-top: 15px; font-style: italic;">
                            <strong>Tips:</strong> Jawab pertanyaan ini terus simpen. Baca lagi tiap kali
                            mau nyerah atau pengen ambil duit tabungan!
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function calculatePlan() {
            const goal = document.getElementById('goal').value;
            const targetPrice = parseFloat(document.getElementById('targetPrice').value);
            const dailySaving = parseFloat(document.getElementById('dailySaving').value);

            if (!goal || !targetPrice || !dailySaving) {
                alert('Mohon isi semua kolom!');
                return;
            }

            if (dailySaving <= 0 || targetPrice <= 0) {
                alert('Nilai harus lebih besar dari 0!');
                return;
            }

            const daysNeeded = Math.ceil(targetPrice / dailySaving);
            const weeksNeeded = Math.ceil(daysNeeded / 7);

            // Display basic info
            document.getElementById('displayGoal').textContent = goal;
            document.getElementById('displayPrice').textContent = formatRupiah(targetPrice);
            document.getElementById('displayDaily').textContent = formatRupiah(dailySaving);

            const daysText = daysNeeded + ' hari (' + weeksNeeded + ' minggu)';
            document.getElementById('displayDays').textContent = daysText;

            // Create milestone table
            const milestoneTable = document.getElementById('milestoneTable');
            milestoneTable.innerHTML = '';

            for (let week = 1; week <= weeksNeeded; week++) {
                const daysInWeek = Math.min(7, daysNeeded - ((week - 1) * 7));
                const weeklyAmount = dailySaving * daysInWeek;
                const totalSoFar = Math.min(weeklyAmount * week, targetPrice);
                const progressPercent = Math.round((totalSoFar / targetPrice) * 100);

                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>Minggu ${week}</td>
                    <td>${formatRupiah(totalSoFar)}</td>
                    <td>${progressPercent}%</td>
                `;
                milestoneTable.appendChild(row);
            }

            // Show result section with animation
            const resultSection = document.getElementById('resultSection');
            resultSection.classList.add('show');
            resultSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            setTimeout(() => {
                const progressBar = document.getElementById('progressBar');
                const progressPercent = Math.min(100, Math.round((dailySaving * 7) / targetPrice * 100));
                progressBar.style.width = progressPercent + '%';
                progressBar.textContent = progressPercent + '%';
                document.getElementById('progressPercentText').textContent = progressPercent + '%';
            }, 500);
        }

        // Allow Enter key
        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    const nextInput = input.parentElement.parentElement.nextElementSibling?.querySelector('input');
                    if (nextInput) {
                        nextInput.focus();
                    } else {
                        calculatePlan();
                    }
                }
            });
        });
    </script>
</body>
</html>
