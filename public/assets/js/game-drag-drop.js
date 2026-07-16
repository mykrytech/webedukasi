/**
 * GAME DRAG & DROP - Klasifikasi Sampah
 * Dirujuk di pages/game/drag-drop.blade.php tapi filenya tidak ada di project (game rusak total).
 *
 * Item default disediakan sebagai fallback jika $game->config kosong / tidak sesuai format,
 * supaya game tetap bisa dimainkan walau admin belum mengisi konfigurasi.
 */

document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('dragDropGame');
    if (!section) return;

    const scoreUrl = section.dataset.scoreUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let config = {};
    try {
        config = JSON.parse(section.dataset.config || '{}');
    } catch (e) {
        config = {};
    }

    const DEFAULT_ITEMS = [
        { name: 'Kulit Pisang', icon: 'fa-solid fa-carrot', category: 'organik' },
        { name: 'Sisa Nasi', icon: 'fa-solid fa-bowl-rice', category: 'organik' },
        { name: 'Daun Kering', icon: 'fa-solid fa-leaf', category: 'organik' },
        { name: 'Botol Plastik', icon: 'fa-solid fa-bottle-water', category: 'anorganik' },
        { name: 'Kaleng Minuman', icon: 'fa-solid fa-beer-mug-empty', category: 'anorganik' },
        { name: 'Kardus', icon: 'fa-solid fa-box', category: 'anorganik' },
        { name: 'Baterai Bekas', icon: 'fa-solid fa-car-battery', category: 'b3' },
        { name: 'Lampu Neon', icon: 'fa-solid fa-lightbulb', category: 'b3' },
        { name: 'Puntung Rokok', icon: 'fa-solid fa-smoking', category: 'residu' },
        { name: 'Popok Bekas', icon: 'fa-solid fa-baby', category: 'residu' },
    ];

    const items = Array.isArray(config.items) && config.items.length > 0 ? config.items : DEFAULT_ITEMS;
    const totalRounds = Math.min(items.length, config.rounds || 8);
    const timeLimit = config.time_limit || 60;

    const els = {
        startCard: document.getElementById('ddStartCard'),
        startForm: document.getElementById('ddStartForm'),
        nameInput: document.getElementById('ddParticipantName'),
        gameArea: document.getElementById('ddGameArea'),
        dragItems: document.getElementById('ddDragItems'),
        dropZones: document.getElementById('ddDropZones'),
        score: document.getElementById('ddScore'),
        timer: document.getElementById('ddTimer'),
        lives: document.getElementById('ddLives'),
        resultCard: document.getElementById('ddResultCard'),
        finalScore: document.getElementById('ddFinalScore'),
        rankText: document.getElementById('ddRankText'),
        playAgain: document.getElementById('ddPlayAgain'),
        sfxCorrect: document.getElementById('sfxCorrect'),
        sfxWrong: document.getElementById('sfxWrong'),
    };

    let state = { participantName: '', score: 0, lives: 3, timeLeft: timeLimit, queue: [], timerInterval: null };

    function shuffledQueue() {
        return [...items].sort(() => Math.random() - 0.5).slice(0, totalRounds);
    }

    function playSfx(el) {
        if (el) { el.currentTime = 0; el.play().catch(() => {}); }
    }

    function renderNextItem() {
        if (state.queue.length === 0 || state.lives <= 0 || state.timeLeft <= 0) {
            return finishGame();
        }

        const item = state.queue.shift();
        els.dragItems.innerHTML = `
            <div class="drag-item" draggable="true" data-category="${item.category}">
                <i class="${item.icon}"></i>
                <span>${item.name}</span>
            </div>
        `;

        const dragEl = els.dragItems.querySelector('.drag-item');
        dragEl.addEventListener('dragstart', (e) => {
            e.dataTransfer.setData('text/plain', item.category);
            dragEl.classList.add('dragging');
        });
        dragEl.addEventListener('dragend', () => dragEl.classList.remove('dragging'));

        // Dukungan tap untuk perangkat mobile (tanpa drag)
        dragEl.addEventListener('click', () => {
            dragEl.classList.add('selected-for-tap');
        });
    }

    function setupDropZones() {
        els.dropZones.querySelectorAll('.drop-zone').forEach(zone => {
            zone.addEventListener('dragover', (e) => {
                e.preventDefault();
                zone.classList.add('drag-over');
            });
            zone.addEventListener('dragleave', () => zone.classList.remove('drag-over'));
            zone.addEventListener('drop', (e) => {
                e.preventDefault();
                zone.classList.remove('drag-over');
                const category = e.dataTransfer.getData('text/plain');
                handleAnswer(category === zone.dataset.category, zone);
            });

            // Dukungan tap: klik item lalu klik zona
            zone.addEventListener('click', () => {
                const selected = els.dragItems.querySelector('.selected-for-tap');
                if (selected) {
                    handleAnswer(selected.dataset.category === zone.dataset.category, zone);
                }
            });
        });
    }

    function handleAnswer(isCorrect, zone) {
        zone.classList.add(isCorrect ? 'drop-correct' : 'drop-wrong');
        setTimeout(() => zone.classList.remove('drop-correct', 'drop-wrong'), 500);

        if (isCorrect) {
            state.score += 10;
            playSfx(els.sfxCorrect);
        } else {
            state.lives -= 1;
            playSfx(els.sfxWrong);
        }

        els.score.innerText = state.score;
        els.lives.innerText = Math.max(state.lives, 0);

        renderNextItem();
    }

    function startTimer() {
        state.timerInterval = setInterval(() => {
            state.timeLeft -= 1;
            els.timer.innerText = state.timeLeft;
            if (state.timeLeft <= 0) {
                clearInterval(state.timerInterval);
                finishGame();
            }
        }, 1000);
    }

    function finishGame() {
        clearInterval(state.timerInterval);
        els.gameArea.classList.add('d-none');
        els.resultCard.classList.remove('d-none');
        els.finalScore.innerText = state.score;

        if (typeof confetti === 'function' && state.score > 0) {
            confetti({ particleCount: 100, spread: 70, origin: { y: 0.6 } });
        }

        if (scoreUrl && csrfToken) {
            fetch(scoreUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    participant_name: state.participantName,
                    score: state.score,
                    time_taken: timeLimit - Math.max(state.timeLeft, 0),
                }),
            })
                .then(res => res.json())
                .then(data => {
                    if (data.rank) {
                        els.rankText.innerText = `Kamu berada di peringkat ke-${data.rank}!`;
                    }
                })
                .catch(() => {});
        }
    }

    els.startForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        state.participantName = els.nameInput.value.trim();
        if (!state.participantName) return;

        state.queue = shuffledQueue();
        state.score = 0;
        state.lives = 3;
        state.timeLeft = timeLimit;

        els.score.innerText = 0;
        els.lives.innerText = 3;
        els.timer.innerText = timeLimit;

        els.startCard.classList.add('d-none');
        els.resultCard.classList.add('d-none');
        els.gameArea.classList.remove('d-none');

        setupDropZones();
        renderNextItem();
        startTimer();
    });

    els.playAgain?.addEventListener('click', function () {
        els.resultCard.classList.add('d-none');
        els.startCard.classList.remove('d-none');
    });
});
