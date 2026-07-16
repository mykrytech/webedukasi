/* =========================================================
   PETUALANGAN SI ECO — GAME TEBAK TEMPAT SAMPAH
   (game-tebak-tempat-sampah.js)
   Tebak kategori sampah berdasarkan warna tempat sampah.
   Cepat dan seru!
   ========================================================= */

(function () {
    const section = document.getElementById('tebakGame');
    if (!section) return;

    const scoreUrl = section.dataset.scoreUrl;
    let config = {};
    try {
        config = JSON.parse(section.dataset.config || '{}');
    } catch (e) {
        config = {};
    }

    // Kategori tempat sampah dengan warna
    const TEBAK_BINS = [
        { color: 'Hijau', hex: '#22C55E', label: 'Organik' },
        { color: 'Kuning', hex: '#FACC15', label: 'Anorganik' },
        { color: 'Merah', hex: '#EF4444', label: 'B3' },
        { color: 'Abu-abu', hex: '#6B7280', label: 'Residu' },
    ];

    // Item sampah default (jika admin belum isi config)
    const DEFAULT_ITEMS = [
        { name: 'Kulit Pisang', emoji: '🍌', correct: 'Organik' },
        { name: 'Botol Plastik', emoji: '🧴', correct: 'Anorganik' },
        { name: 'Baterai Bekas', emoji: '🔋', correct: 'B3' },
        { name: 'Puntung Rokok', emoji: '🚬', correct: 'Residu' },
        { name: 'Sisa Nasi', emoji: '🍚', correct: 'Organik' },
        { name: 'Kaleng Minuman', emoji: '🥫', correct: 'Anorganik' },
        { name: 'Obat Kadaluarsa', emoji: '💊', correct: 'B3' },
        { name: 'Popok Bekas', emoji: '🩲', correct: 'Residu' },
        { name: 'Daun Kering', emoji: '🍂', correct: 'Organik' },
        { name: 'Kardus Bekas', emoji: '📦', correct: 'Anorganik' },
    ];

    const tebakItems = Array.isArray(config.items) && config.items.length ? config.items : DEFAULT_ITEMS;

    // Elemen DOM
    const startScreen = document.getElementById('tebakStartScreen');
    const startForm = document.getElementById('tebakStartForm');
    const playerNameInput = document.getElementById('tebakPlayerName');

    const gameScreen = document.getElementById('tebakGameScreen');
    const scoreLabel = document.getElementById('scoreLabel');
    const questionCounter = document.getElementById('questionCounter');
    const totalQuestions = document.getElementById('totalQuestions');
    const itemImage = document.getElementById('tebakItemImage');
    const itemName = document.getElementById('tebakItemName');
    const binOptions = document.getElementById('tebakBinOptions');

    const resultScreen = document.getElementById('tebakResultScreen');
    const finalScore = document.getElementById('tebakFinalScore');
    const btnRestart = document.getElementById('btnRestartTebak');

    // State
    let score = 0;
    let currentIndex = 0;
    let questions = [];
    let playerName = '';

    totalQuestions.textContent = tebakItems.length;

    startForm.addEventListener('submit', function (e) {
        e.preventDefault();
        playerName = playerNameInput.value.trim();
        if (!playerName) {
            notify('warning', 'Oops!', 'Isi nama kamu dulu ya!');
            playerNameInput.focus();
            return;
        }
        startGame();
    });

    function startGame() {
        score = 0;
        currentIndex = 0;
        questions = shuffle(tebakItems.slice());

        startScreen.classList.add('d-none');
        gameScreen.classList.remove('d-none');
        resultScreen.classList.add('d-none');
        scoreLabel.textContent = '0';

        renderQuestion();
    }

    function renderQuestion() {
        const item = questions[currentIndex];
        questionCounter.textContent = currentIndex + 1;

        // Tampilkan emoji sampah
        itemImage.innerHTML = '<span style="font-size:6rem" aria-hidden="true">' + item.emoji + '</span>';
        itemName.textContent = item.name;

        // Clear dan render tombol-tombol pilihan tempat sampah
        binOptions.innerHTML = '';
        TEBAK_BINS.forEach(function (bin) {
            const col = document.createElement('div');
            col.className = 'col-6 col-md-3';
            col.innerHTML = '<button class="btn-bin w-100" data-label="' + bin.label + '" style="background:' + bin.hex + ';">'
                + '<i class="fa-solid fa-trash-can fa-2x"></i>'
                + '<div class="mt-1 fw-700">' + bin.color + '</div>'
                + '<small>' + bin.label + '</small>'
                + '</button>';
            binOptions.appendChild(col);
        });

        // Attach event listeners ke semua tombol
        binOptions.querySelectorAll('.btn-bin').forEach(function (btn) {
            btn.addEventListener('click', function () {
                handleAnswer(this.dataset.label === item.correct);
            });
        });
    }

    function handleAnswer(isCorrect) {
        if (isCorrect) {
            score += 10;
            playFeedbackSound('correct');
        } else {
            playFeedbackSound('wrong');
        }
        scoreLabel.textContent = score;

        // Lanjut ke soal berikutnya
        currentIndex++;
        if (currentIndex < questions.length) {
            setTimeout(renderQuestion, 400);
        } else {
            setTimeout(finishGame, 400);
        }
    }

    function finishGame() {
        gameScreen.classList.add('d-none');
        resultScreen.classList.remove('d-none');
        finalScore.textContent = score;

        fireConfetti();

        // Kirim skor ke backend
        fetch(scoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
            },
            body: JSON.stringify({
                participant_name: playerName,
                score: score,
                level: 1,
            }),
        }).catch(function () { /* silent fail */ });
    }

    btnRestart.addEventListener('click', function () {
        resultScreen.classList.add('d-none');
        startScreen.classList.remove('d-none');
        playerNameInput.value = '';
        playerNameInput.focus();
    });

    // Elemen audio efek suara (didefinisikan di blade: #sfxCorrect / #sfxWrong)
    const sfxCorrectEl = document.getElementById('sfxCorrect');
    const sfxWrongEl = document.getElementById('sfxWrong');

    function playFeedbackSound(type) {
        const el = type === 'correct' ? sfxCorrectEl : sfxWrongEl;
        if (el) {
            el.currentTime = 0;
            el.play().catch(function () { /* browser blokir autoplay, abaikan */ });
        }
    }

    function fireConfetti() {
        if (typeof confetti === 'function') {
            confetti({ particleCount: 120, spread: 90, origin: { y: 0.6 } });
        }
    }

    function shuffle(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
        return array;
    }

    function notify(icon, title, text) {
        if (window.Swal) {
            Swal.fire({
                icon: icon,
                title: title,
                text: text,
                confirmButtonColor: '#22C55E',
            });
        } else {
            alert(title + ': ' + text);
        }
    }
})();
