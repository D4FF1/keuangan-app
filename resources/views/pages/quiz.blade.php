<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Financial Literacy - Belajar Ngatur Uang Jajan</title>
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
            max-width: 800px;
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

        .quiz-container {
            display: none;
        }

        .quiz-container.active {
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

        .progress-bar {
            background: #e0e0e0;
            height: 10px;
            border-radius: 10px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress-fill {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100%;
            width: 0%;
            transition: width 0.5s ease;
        }

        .question-card {
            background: #f8f9ff;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 25px;
        }

        .question-number {
            color: #667eea;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .question-text {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .option {
            background: white;
            padding: 20px;
            border-radius: 12px;
            border: 2px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 1rem;
            font-weight: 500;
        }

        .option:hover {
            border-color: #667eea;
            transform: translateX(5px);
        }

        .option.selected {
            border-color: #667eea;
            background: #f0f3ff;
        }

        .option.correct {
            border-color: #4CAF50;
            background: #C8E6C9;
        }

        .option.wrong {
            border-color: #f44336;
            background: #ffcdd2;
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
            font-family: 'Poppins', sans-serif;
            width: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none;
        }

        .explanation {
            display: none;
            background: #e7f3ff;
            padding: 20px;
            border-radius: 12px;
            margin-top: 20px;
            border-left: 4px solid #2196F3;
        }

        .explanation.show {
            display: block;
            animation: fadeIn 0.5s ease;
        }

        .explanation h4 {
            color: #1976D2;
            margin-bottom: 10px;
        }

        .explanation p {
            color: #555;
            line-height: 1.7;
        }

        .result-screen {
            display: none;
            text-align: center;
        }

        .result-screen.show {
            display: block;
            animation: slideIn 0.5s ease-out;
        }

        .result-icon {
            font-size: 5rem;
            margin-bottom: 20px;
        }

        .result-score {
            font-size: 3rem;
            font-weight: 700;
            color: #667eea;
            margin-bottom: 15px;
        }

        .result-message {
            font-size: 1.3rem;
            color: #666;
            margin-bottom: 30px;
        }

        .result-details {
            background: #f8f9ff;
            padding: 25px;
            border-radius: 15px;
            margin: 25px 0;
            text-align: left;
        }

        .result-details h3 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .result-item {
            padding: 12px 0;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .result-item:last-child {
            border-bottom: none;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 1.6rem;
            }

            .content-box {
                padding: 25px 20px;
            }

            .question-text {
                font-size: 1.1rem;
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
            <h1>Kuis: Seberapa Paham Kamu?</h1>
        </header>

        <div class="content-box">
            <div class="progress-bar">
                <div class="progress-fill" id="progressBar"></div>
            </div>

            <div class="quiz-container active" id="quizContainer"></div>

            <div class="result-screen" id="resultScreen"></div>
        </div>
    </div>

    <script>
        const quizData = [
            {
                question: "Kamu dapet uang jajan 20 ribu. Yang paling bener dilakuin tuh apa?",
                options: [
                    "Langsung beli makanan/jajan favorit",
                    "Sisihkan buat nabung dulu, baru dipake sisanya",
                    "Traktir semua temen",
                    "Simpen semua, ga dipake sama sekali"
                ],
                correct: 1,
                explanation: "Kebiasaan nyisihin duit buat nabung di awal tuh kunci sukses finansial. Sisihkan dulu sekitar 20%, baru deh pake sisanya buat kebutuhan sama keinginan."
            },
            {
                question: "Temen kamu punya sneakers baru yang keren banget. Duit kamu pas-pasan. Apa yang kamu lakuin?",
                options: [
                    "Langsung beli sneakers yang sama meski harus utang",
                    "Tetep pake sepatu lama, tapi mulai nabung buat beli sneakers",
                    "Pinjam duit orang tua buat beli sekarang",
                    "Sedih dan iri terus-terusan"
                ],
                correct: 1,
                explanation: "Jangan terjebak peer pressure! Mending nabung dengan target jelas daripada utang atau maksa beli. Ini melatih sabar sama ngatur duit yang bener."
            },
            {
                question: "Manakah yang termasuk 'kebutuhan' buat anak sekolah?",
                options: [
                    "Skin game online terbaru",
                    "Sepatu branded limited edition",
                    "Buku pelajaran sama alat tulis",
                    "Langganan 3 platform streaming sekaligus"
                ],
                correct: 2,
                explanation: "Kebutuhan tuh hal-hal yang diperluin buat kegiatan sehari-hari sama belajar, kayak buku, alat tulis, ongkos, sama makan. Sementara skin game, sepatu branded, sama streaming banyak-banyak itu keinginan."
            },
            {
                question: "Kamu punya duit 100 ribu pengen beli earphone 150 ribu. Yang paling bijak?",
                options: [
                    "Pinjam 50 ribu dari temen terus beli sekarang",
                    "Beli earphone lebih murah 100 ribu",
                    "Terus nabung sampe cukup 150 ribu",
                    "Pake duitnya buat yang lain aja"
                ],
                correct: 2,
                explanation: "Nabung sampe cukup itu melatih sabar sama ngindarin utang. Kalau barangnya emang bagus dan worth it, tunggu sampe duitmu cukup. Jadi lebih ngehargain barang yang dibeli juga."
            },
            {
                question: "Apa untungnya catat pengeluaran harian?",
                options: [
                    "Buang waktu sama ribet",
                    "Bisa tau kemana aja duitmu lari terus evaluasi kebiasaan belanja",
                    "Cuma buat orang dewasa yang udah kerja",
                    "Ga ada gunanya buat uang jajan"
                ],
                correct: 1,
                explanation: "Catat pengeluaran bikin kamu lebih aware kemana duitmu pergi. Kamu bisa liat pola 'bocor halus' terus evaluasi kebiasaan. Ini skill penting yang lebih baik dimulai dari sekarang!"
            },
            {
                question: "Metode 50-30-20 tuh artinya?",
                options: [
                    "50% ditabung, 30% kebutuhan, 20% keinginan",
                    "50% kebutuhan, 30% keinginan, 20% ditabung",
                    "50% keinginan, 30% ditabung, 20% kebutuhan",
                    "Ga ada yang bener"
                ],
                correct: 1,
                explanation: "Metode 50-30-20 tuh formula gampang: 50% buat kebutuhan (makan, ongkos, pulsa), 30% buat keinginan (jajan, hiburan), terus 20% nabung. Ini cara paling mudah ngatur duit!"
            },
            {
                question: "Kamu nabung 5 ribu tiap hari. Berapa yang terkumpul dalam 6 bulan?",
                options: [
                    "150 ribu",
                    "300 ribu",
                    "600 ribu",
                    "900 ribu"
                ],
                correct: 3,
                explanation: "5 ribu x 180 hari (6 bulan) = 900 ribu! Ini nunjukin kekuatan nabung kecil tapi konsisten. Jumlah kecil yang rutin lebih powerful daripada jumlah gede yang ga teratur."
            },
            {
                question: "Apa yang dimaksud 'bocor halus' dalam urusan duit?",
                options: [
                    "Duit yang ilang karena dicuri",
                    "Pengeluaran kecil tapi sering yang ga disadarin",
                    "Duit yang sobek sama rusak",
                    "Tabungan yang diambil buat darurat"
                ],
                correct: 1,
                explanation: "'Bocor halus' tuh pengeluaran kecil tapi sering: beli minuman 10 ribu tiap hari, jajan kecil 5 ribu. Keliatan kecil, tapi dalam sebulan bisa ratusan ribu! Awareness tentang ini penting banget."
            },
            {
                question: "Kapan waktu terbaik buat mulai belajar ngatur duit?",
                options: [
                    "Setelah lulus kuliah sama kerja",
                    "Setelah nikah nanti",
                    "Sekarang juga, dari sekarang!",
                    "Nunggu punya duit banyak dulu"
                ],
                correct: 2,
                explanation: "Semakin cepat belajar ngatur duit, semakin bagus! Skill finansial yang dipelajari dari sekarang bakal jadi kebiasaan baik di masa depan. Ga perlu nunggu punya duit banyak buat mulai belajar."
            },
            {
                question: "Apa tujuan utama nabung buat remaja?",
                options: [
                    "Supaya keliatan kaya di depan temen",
                    "Siapin dana darurat sama barang impian di masa depan",
                    "Karena dipaksa ortu",
                    "Ga ada gunanya nabung buat remaja"
                ],
                correct: 1,
                explanation: "Nabung bukan soal keliatan kaya, tapi siapin masa depan: dana darurat kalau butuh mendesak, beli barang impian tanpa utang, sama melatih disiplin finansial dari sekarang."
            }
        ];

        let currentQuestion = 0;
        let score = 0;
        let answered = false;
        let userAnswers = [];

        function updateProgress() {
            const progress = ((currentQuestion + 1) / quizData.length) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
        }

        function renderQuestion() {
            const question = quizData[currentQuestion];
            const container = document.getElementById('quizContainer');

            container.innerHTML = `
                <div class="question-card">
                    <div class="question-number">Pertanyaan ${currentQuestion + 1} dari ${quizData.length}</div>
                    <div class="question-text">${question.question}</div>
                    <div class="options">
                        ${question.options.map((option, index) => `
                            <div class="option" onclick="selectOption(${index})" data-index="${index}">
                                ${option}
                            </div>
                        `).join('')}
                    </div>
                    <div class="explanation" id="explanation">
                        <h4>Penjelasan:</h4>
                        <p>${question.explanation}</p>
                    </div>
                </div>
                <button class="btn" id="nextBtn" onclick="nextQuestion()" disabled>
                    ${currentQuestion === quizData.length - 1 ? 'Lihat Hasil' : 'Lanjut'}
                </button>
            `;

            answered = false;
            updateProgress();
        }

        function selectOption(index) {
            if (answered) return;

            const options = document.querySelectorAll('.option');
            const question = quizData[currentQuestion];

            options.forEach((opt, i) => {
                if (i === question.correct) {
                    opt.classList.add('correct');
                } else if (i === index && i !== question.correct) {
                    opt.classList.add('wrong');
                }
                opt.style.pointerEvents = 'none';
            });

            if (index === question.correct) {
                score++;
            }

            userAnswers.push({
                question: question.question,
                userAnswer: question.options[index],
                correctAnswer: question.options[question.correct],
                isCorrect: index === question.correct
            });

            document.getElementById('explanation').classList.add('show');
            document.getElementById('nextBtn').disabled = false;
            answered = true;
        }

        function nextQuestion() {
            currentQuestion++;
            if (currentQuestion < quizData.length) {
                renderQuestion();
            } else {
                showResults();
            }
        }

        function showResults() {
            const container = document.getElementById('quizContainer');
            const resultScreen = document.getElementById('resultScreen');
            const percentage = Math.round((score / quizData.length) * 100);

            let icon, message;
            if (percentage >= 80) {
                icon = '🏆';
                message = 'Keren Abis! Kamu Udah Paham Banget!';
            } else if (percentage >= 60) {
                icon = '👍';
                message = 'Oke Sih! Terus Belajar Ya!';
            } else {
                icon = '📚';
                message = 'Keep Learning! Pasti Bisa Kok!';
            }

            container.style.display = 'none';
            resultScreen.innerHTML = `
                <div class="result-icon">${icon}</div>
                <div class="result-score">${score}/${quizData.length}</div>
                <div class="result-message">${message}</div>
                <div class="result-details">
                    <h3>Detail Jawaban:</h3>
                    ${userAnswers.map((answer, index) => `
                        <div class="result-item">
                            <span>Soal ${index + 1}</span>
                            <span style="color: ${answer.isCorrect ? '#4CAF50' : '#f44336'}">
                                ${answer.isCorrect ? '✓ Benar' : '✗ Salah'}
                            </span>
                        </div>
                    `).join('')}
                </div>
                <button class="btn" onclick="location.reload()">Ulangi Quiz</button>
            `;
            resultScreen.classList.add('show');
        }

        renderQuestion();
    </script>
</body>
</html>
