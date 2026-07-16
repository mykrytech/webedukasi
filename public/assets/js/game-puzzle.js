/**
 * GAME PUZZLE - Susun Gambar (Sliding Puzzle)
 * Dirujuk di pages/game/puzzle.blade.php tapi filenya tidak ada di project (game rusak total).
 *
 * Implementasi: sliding puzzle grid 3x3 menggunakan drag & drop untuk menukar posisi potongan,
 * dianggap selesai saat seluruh potongan berada di urutan yang benar.
 */

document.addEventListener('DOMContentLoaded', function () {
    const section = document.getElementById('puzzleGame');
    if (!section) return;

    const scoreUrl = section.dataset.scoreUrl;
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

    let config = {};
    try {
        config = JSON.parse(section.dataset.config || '{}');
    } catch (e) {
        config = {};
    }

    const gridSize = config.grid_size || 3; // 3x3 = 9 potongan
    const imageUrl = config.image || null; // jika admin set gambar di config
    const totalPieces = gridSize * gridSize;

    const els = {
        startCard: document.getElementById('pzStartCard'),
        startForm: document.getElementById('pzStartForm'),
        nameInput: document.getElementById('pzParticipantName'),
        gameArea: document.getElementById('pzGameArea'),
        target: document.getElementById('puzzleTarget'),
        pieces: document.getElementById('puzzlePieces'),
        correctCount: document.getElementById('pzCorrectCount'),
        totalCount: document.getElementById('pzTotalCount'),
        timer: document.getElementById('pzTimer'),
        resultCard: document.getElementById('pzResultCard'),
        finalTime: document.getElementById('pzFinalTime'),
        playAgain: document.getElementById('pzPlayAgain'),
        sfxCorrect: document.getElementById('sfxCorrect'),
        sfxWrong: document.getElementById('sfxWrong'),
    };

    let state = { participantName: '', startTime: null, timerInterval: null, correctCount: 0 };

    function formatTime(totalSeconds) {
        const m = String(Math.floor(totalSeconds / 60)).padStart(2, '0');
        const s = String(totalSeconds % 60).padStart(2, '0');
        return `${m}:${s}`;
    }

    function playSfx(el) {
        if (el) { el.currentTime = 0; el.play().catch(() => {}); }
    }

    function buildBoard() {
        els.target.innerHTML = '';
        els.pieces.innerHTML = '';
        els.target.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;
        els.pieces.style.gridTemplateColumns = `repeat(${gridSize}, 1fr)`;

        // Buat slot target berurutan (1..N)
        for (let i = 0; i < totalPieces; i++) {
            const slot = document.createElement('div');
            slot.className = 'puzzle-slot';
            slot.dataset.position = i;
            slot.addEventListener('dragover', (e) => e.preventDefault());
            slot.addEventListener('drop', onDrop);
            els.target.appendChild(slot);
        }

        // Buat potongan acak
        const order = Array.from({ length: totalPieces }, (_, i) => i).sort(() => Math.random() - 0.5);
        order.forEach((pieceIndex) => {
            const piece = document.createElement('div');
            piece.className = 'puzzle-piece';
            piece.draggable = true;
            piece.dataset.pieceIndex = pieceIndex;

            if (imageUrl) {
                const col = pieceIndex % gridSize;
                const row = Math.floor(pieceIndex / gridSize);
                piece.style.backgroundImage = `url('${imageUrl}')`;
                piece.style.backgroundSize = `${gridSize * 100}% ${gridSize * 100}%`;
                piece.style.backgroundPosition = `${(col * 100) / (gridSize - 1)}% ${(row * 100) / (gridSize - 1)}%`;
            } else {
                piece.innerText = pieceIndex + 1;
            }

            piece.addEventListener('dragstart', (e) => {
                e.dataTransfer.setData('text/plain', pieceIndex);
            });

            els.pieces.appendChild(piece);
        });

        els.totalCount.innerText = totalPieces;
        els.correctCount.innerText = 0;
        state.correctCount = 0;
    }

    function onDrop(e) {
        e.preventDefault();
        const pieceIndex = e.dataTransfer.getData('text/plain');
        const pieceEl = els.pieces.querySelector(`[data-piece-index="${pieceIndex}"]`) ||
                         els.target.querySelector(`[data-piece-index="${pieceIndex}"]`);
        const slot = e.currentTarget;

        // Jika slot sudah terisi, kembalikan potongan lama ke area pieces
        const existing = slot.querySelector('.puzzle-piece');
        if (existing) {
            els.pieces.appendChild(existing);
        }

        slot.appendChild(pieceEl);
        checkSlot(slot);
        checkCompletion();
    }

    function checkSlot(slot) {
        const piece = slot.querySelector('.puzzle-piece');
        if (!piece) return;
        const isCorrect = String(piece.dataset.pieceIndex) === String(slot.dataset.position);
        slot.classList.toggle('filled', isCorrect);
        piece.classList.toggle('placed', isCorrect);
        playSfx(isCorrect ? els.sfxCorrect : els.sfxWrong);
    }

    function checkCompletion() {
        const slots = els.target.querySelectorAll('.puzzle-slot');
        let correct = 0;
        slots.forEach(slot => {
            const piece = slot.querySelector('.puzzle-piece');
            if (piece && String(piece.dataset.pieceIndex) === String(slot.dataset.position)) {
                correct++;
            }
        });

        state.correctCount = correct;
        els.correctCount.innerText = correct;

        if (correct === totalPieces) {
            finishGame();
        }
    }

    function startTimer() {
        state.startTime = Date.now();
        state.timerInterval = setInterval(() => {
            const elapsed = Math.floor((Date.now() - state.startTime) / 1000);
            els.timer.innerText = formatTime(elapsed);
        }, 1000);
    }

    function finishGame() {
        clearInterval(state.timerInterval);
        const elapsed = Math.floor((Date.now() - state.startTime) / 1000);

        els.gameArea.classList.add('d-none');
        els.resultCard.classList.remove('d-none');
        els.finalTime.innerText = formatTime(elapsed);

        if (typeof confetti === 'function') {
            confetti({ particleCount: 120, spread: 90, origin: { y: 0.6 } });
        }

        const score = Math.max(1000 - elapsed * 5, 100);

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
                    score: score,
                    time_taken: elapsed,
                }),
            }).catch(() => {});
        }
    }

    els.startForm?.addEventListener('submit', function (e) {
        e.preventDefault();
        state.participantName = els.nameInput.value.trim();
        if (!state.participantName) return;

        els.startCard.classList.add('d-none');
        els.resultCard.classList.add('d-none');
        els.gameArea.classList.remove('d-none');

        buildBoard();
        startTimer();
    });

    els.playAgain?.addEventListener('click', function () {
        els.resultCard.classList.add('d-none');
        els.startCard.classList.remove('d-none');
    });
});
