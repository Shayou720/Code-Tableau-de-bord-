// Fichier : C:\wamp64\www\ace_game\js\game.js

// CONFIGURATION UNIQUE : EXTRÊME
const gameConfig = {
    // 30 fenêtres, 25 secondes.
    // spawnDelay 250ms = Une nouvelle fenêtre apparait tous les 1/4 de seconde !
    extreme: { windows: 20, timeLimit: 35, spawnDelay: 250 } 
};

const virusData = [
    { icon: '🦠', title: 'ACE_VIRUS.EXE', message: 'SYSTÈME ACE COMPROMIS!', details: 'Suppression des fichiers...' },
    { icon: '💀', title: 'TROJAN_2025.BAT', message: 'VOL DE DONNÉES ACE!', details: 'Accès aux projets...' },
    { icon: '🔒', title: 'RANSOM_ACE.DLL', message: 'CRYPTAGE EN COURS!', details: 'Payez maintenant...' },
    { icon: '🕷️', title: 'SPYWARE.SYS', message: 'SURVEILLANCE!', details: 'Enregistrement...' },
    { icon: '💣', title: 'BOMB_EXAM.CMD', message: 'SABOTAGE DÉTECTÉ!', details: 'Effacement...' }
];

// On force la difficulté sur 'extreme' par défaut
let gameState = {
    isRunning: false,
    difficulty: 'extreme',
    windows: [],
    closedCount: 0,
    totalWindows: 30,
    startTime: null,
    timerInterval: null,
    timeLimit: 25
};

document.addEventListener('DOMContentLoaded', () => {
    // On a supprimé la gestion des boutons de difficulté car il n'y en a plus !

    // Empêcher la sélection
    document.addEventListener('selectstart', (e) => {
        if (gameState.isRunning) e.preventDefault();
    });
});

function createFakeWindow(index) {
    const virus = virusData[index % virusData.length];
    const windowEl = document.createElement('div');
    windowEl.className = 'fake-window';
    windowEl.id = `virus-window-${index}`;
    
    // Position aléatoire (on garde des marges pour que ça reste cliquable)
    const maxX = window.innerWidth - 450;
    const maxY = window.innerHeight - 350;
    const x = Math.random() * maxX + 50;
    const y = Math.random() * maxY + 50;
    
    windowEl.style.left = `${x}px`;
    windowEl.style.top = `${y}px`;
    windowEl.style.zIndex = 500 + index;
    
    windowEl.innerHTML = `
        <div class="fake-window-header">
            <span class="fake-window-title">⚠️ ${virus.title}</span>
            <div class="fake-window-close" onclick="closeVirusWindow(${index})">×</div>
        </div>
        <div class="fake-window-content">
            <div class="virus-icon">${virus.icon}</div>
            <div class="virus-message">${virus.message}</div>
            <div class="virus-details">${virus.details}</div>
        </div>
    `;
    
    document.getElementById('desktop').appendChild(windowEl);
    gameState.windows.push(windowEl);
    makeDraggable(windowEl);
}

function makeDraggable(element) {
    const header = element.querySelector('.fake-window-header');
    let isDragging = false;
    let startX, startY, initialLeft, initialTop;
    
    header.addEventListener('mousedown', (e) => {
        if (e.target.classList.contains('fake-window-close')) return;
        isDragging = true;
        startX = e.clientX;
        startY = e.clientY;
        initialLeft = element.offsetLeft;
        initialTop = element.offsetTop;
        
        const maxZ = Math.max(...gameState.windows.map(w => parseInt(w.style.zIndex) || 500));
        element.style.zIndex = maxZ + 1;
    });
    
    document.addEventListener('mousemove', (e) => {
        if (!isDragging) return;
        const dx = e.clientX - startX;
        const dy = e.clientY - startY;
        element.style.left = `${initialLeft + dx}px`;
        element.style.top = `${initialTop + dy}px`;
    });
    
    document.addEventListener('mouseup', () => { isDragging = false; });
}

window.closeVirusWindow = function(index) {
    const windowEl = document.getElementById(`virus-window-${index}`);
    if (!windowEl || !gameState.isRunning) return;
    
    windowEl.classList.add('closing');
    setTimeout(() => {
        windowEl.remove();
        gameState.closedCount++;
        updateStats();
        if (gameState.closedCount >= gameState.totalWindows) {
            endGame(true);
        }
    }, 100); // Fermeture un peu plus rapide pour le mode extreme
};

function startGame() {
    if (gameState.isRunning) return;
    
    // NETTOYAGE
    gameState.windows.forEach(w => w.remove());
    gameState.windows = [];
    gameState.closedCount = 0;
    clearInterval(gameState.timerInterval);
    
    const config = gameConfig['extreme']; // On force le mode extreme
    gameState.isRunning = true;
    gameState.totalWindows = config.windows;
    gameState.timeLimit = config.timeLimit;
    gameState.startTime = Date.now();
    
    document.getElementById('startBtn').style.display = 'none';
    document.getElementById('resetBtn').style.display = 'inline-block';
    document.getElementById('status').textContent = 'CRITIQUE';
    document.getElementById('status').style.color = 'var(--error)';
    document.getElementById('alertIndicator').style.display = 'block';
    
    // Boucle de spawn
    for (let i = 0; i < config.windows; i++) {
        setTimeout(() => {
            if (gameState.isRunning) createFakeWindow(i);
        }, i * config.spawnDelay);
    }
    
    startTimer();
    updateStats();
}

function startTimer() {
    gameState.timerInterval = setInterval(() => {
        if (!gameState.isRunning) return;
        
        const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
        
        // Affichage
        const mins = Math.floor(elapsed / 60).toString().padStart(2, '0');
        const secs = (elapsed % 60).toString().padStart(2, '0');
        document.getElementById('timer').textContent = `${mins}:${secs}`;
        
        if (elapsed >= gameState.timeLimit) {
            endGame(false);
        }
    }, 100);
}

function updateStats() {
    document.getElementById('closed').textContent = gameState.closedCount;
    document.getElementById('remaining').textContent = gameState.totalWindows - gameState.closedCount;
    const progress = (gameState.closedCount / gameState.totalWindows) * 100;
    document.getElementById('progress').style.width = `${progress}%`;
    document.getElementById('progressText').textContent = `${Math.round(progress)}%`;
}

function endGame(success) {
    gameState.isRunning = false;
    clearInterval(gameState.timerInterval);
    
    const elapsed = Math.floor((Date.now() - gameState.startTime) / 1000);
    const mins = Math.floor(elapsed / 60).toString().padStart(2, '0');
    const secs = (elapsed % 60).toString().padStart(2, '0');
    
    gameState.windows.forEach(w => w.remove());
    
    const overlay = document.getElementById('resultOverlay');
    overlay.style.display = 'flex';
    document.getElementById('finalTime').textContent = `${mins}:${secs}`;
    document.getElementById('finalClosed').textContent = gameState.closedCount;
    document.getElementById('finalTotal').textContent = gameState.totalWindows;

    const isVictory = success && elapsed <= gameState.timeLimit;
    const statusText = isVictory ? 'VICTOIRE' : 'ECHEC';

    fetch('api/submit_result.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            difficulty: 'EXTREME', // On envoie EXTREME au serveur
            timeSpent: elapsed,
            windowsClosed: gameState.closedCount,
            status: statusText
        })
    })
    .then(response => response.json())
    .then(data => {
        if (isVictory) {
            document.getElementById('resultBox').className = 'result-box';
            document.getElementById('resultTitle').textContent = '✅ SYSTÈME SAUVÉ !';
            document.getElementById('resultTitle').className = 'result-title success-title';
            document.getElementById('successContent').style.display = 'block';
            document.getElementById('failureContent').style.display = 'none';
            document.getElementById('accessCode').textContent = data.code || "ERREUR";
        } else {
            document.getElementById('resultBox').className = 'result-box failure';
            document.getElementById('resultTitle').textContent = '❌ SYSTÈME DÉTRUIT';
            document.getElementById('resultTitle').className = 'result-title failure-title';
            document.getElementById('successContent').style.display = 'none';
            document.getElementById('failureContent').style.display = 'block';
        }
    })
    .catch(err => console.error("Erreur PHP:", err));
}

function resetGame() {
    gameState.isRunning = false;
    clearInterval(gameState.timerInterval);
    gameState.windows.forEach(w => w.remove());
    gameState.windows = [];
    gameState.closedCount = 0;
    
    document.getElementById('timer').textContent = '00:00';
    document.getElementById('closed').textContent = '0';
    document.getElementById('remaining').textContent = '30'; // Reset à 30
    document.getElementById('status').textContent = 'PRÊT';
    document.getElementById('status').style.color = '#fff';
    document.getElementById('progress').style.width = '0%';
    document.getElementById('progressText').textContent = '0%';
    document.getElementById('alertIndicator').style.display = 'none';
    
    document.getElementById('startBtn').style.display = 'inline-block';
    document.getElementById('resetBtn').style.display = 'none';
    document.getElementById('resultOverlay').style.display = 'none';
}

window.closeResult = function() {
    document.getElementById('resultOverlay').style.display = 'none';
    resetGame();
}