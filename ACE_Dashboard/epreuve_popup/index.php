<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ACE 2025 - Cyber Escape Game</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="logo-ace">ACE 2025</div>

    <div id="desktop">
        <div id="controlPanel">
            <div class="window-header">
                <span class="window-title">🛡️ ACE 2025 - CYBER DEFENSE SYSTEM</span>
                <div class="window-controls">
                    <button class="window-btn window-minimize">_</button>
                    <button class="window-btn window-maximize">□</button>
                    <button class="window-btn window-close" onclick="alert('Système verrouillé')">×</button>
                </div>
            </div>
            <div class="window-content">
                <h1>⚠️ SYSTÈME COMPROMIS ⚠️</h1>
                
                <div class="warning-box">
                    <p>🔴 ALERTE CRITIQUE: Infiltration détectée dans le réseau ACE!</p>
                    <p>NEUTRALISEZ TOUTES LES MENACES RAPIDEMENT!</p>
                </div>

                <div class="difficulty-selector">
                    <button class="difficulty-btn active" style="width: 100%; border-color: #FF0055; background: rgba(255, 0, 85, 0.2); cursor: default;">
                        ☠️ MODE LÉGENDE ☠️<br>
                        <small style="font-size: 1.2em; color: #fff;">30 MENACES • 25 SECONDES</small>
                    </button>
                </div>

                <div class="stats-grid">
                    <div class="stat-box"><span class="stat-label">⏱️ CHRONO</span><span class="stat-value" id="timer">00:00</span></div>
                    <div class="stat-box"><span class="stat-label">🎯 RESTANTES</span><span class="stat-value" id="remaining">30</span></div>
                    <div class="stat-box"><span class="stat-label">✅ ÉLIMINÉES</span><span class="stat-value" id="closed">0</span></div>
                    <div class="stat-box"><span class="stat-label">📊 STATUT</span><span class="stat-value" id="status">PRÊT</span></div>
                </div>

                <div class="progress-container">
                    <div class="progress-fill" id="progress"></div>
                    <div class="progress-text" id="progressText">0%</div>
                </div>

                <div class="control-buttons">
                    <button class="big-button" id="startBtn" onclick="startGame()">🚀 LANCER LA DÉFENSE</button>
                    <button class="big-button" id="resetBtn" style="display: none;">🔄 RÉINITIALISER</button>
                </div>
            </div>
        </div>

        <div id="taskbar">
            <div class="taskbar-item">💻 ACE System</div>
            <div class="taskbar-item alert" id="alertIndicator" style="display: none;">⚠️ INTRUSION ACTIVE</div>
        </div>
    </div>

    <div id="resultOverlay">
        <div class="result-box" id="resultBox">
            <h2 class="result-title" id="resultTitle"></h2>
            
            <div id="successContent" style="display: none;">
                <p style="color: var(--success); font-size: 1.3em;">🎉 Menaces neutralisées !</p>
                <div id="accessCode" style="margin: 20px 0; font-size: 2em; color: yellow;">...</div>
                <p>Notez ce code pour la suite.</p>
            </div>

            <div id="failureContent" style="display: none;">
                <p style="color: var(--error);">💀 Le système reste compromis...</p>
            </div>

            <div class="result-stats">
                <div>Temps: <span id="finalTime"></span> | Score: <span id="finalClosed"></span>/<span id="finalTotal"></span></div>
            </div>
            <button class="big-button" onclick="closeResult()">CONTINUER</button>
        </div>
    </div>

    <script src="js/game.js"></script>
</body>
</html>