<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ACE Security Center - Dashboard Administration">
    <meta name="theme-color" content="#050511">
    
    <title>ACE Dashboard | Security Center</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/style.css">
    
    <style>
        .hidden-card { display: none !important; }
        html { scroll-behavior: smooth; }
        
        /* Style pour le bouton de validation */
        .btn-validate {
            background: transparent;
            border: 1px solid var(--accent-bleu);
            color: var(--accent-bleu);
            padding: 5px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            font-family: var(--font-body);
            transition: all 0.3s ease;
        }
        .btn-validate:hover {
            background: var(--accent-bleu);
            color: white;
            box-shadow: 0 0 10px rgba(9, 199, 223, 0.4);
        }
        
        /* Style quand c'est fini */
        .mission-card.completed {
            border-color: var(--status-success);
            background: rgba(0, 255, 157, 0.05);
        }
        .mission-card.completed .mission-icon {
            background: var(--status-success);
        }
        .mission-card.completed .mission-icon svg {
            color: var(--ink-black);
        }

        /* Game Over Overlay */
        #game-over-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(5, 5, 17, 0.95);
            z-index: 9999;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }
        #game-over-overlay h1 {
            color: var(--status-error);
            font-family: var(--font-titles);
            font-size: 4rem;
            margin-bottom: 20px;
            text-shadow: 0 0 30px var(--status-error);
        }
        #game-over-overlay p {
            font-size: 1.5rem; color: white;
        }
    </style>
</head>
<body>
    <div id="game-over-overlay">
        <h1>SYSTÈME COMPROMIS</h1>
        <p>Le temps est écoulé. Les données ont été volées.</p>
        <button onclick="location.reload()" style="margin-top:30px; padding:15px 30px; cursor:pointer;">Réinitialiser le système</button>
    </div>

    <div class="decoration-blob blob-1" aria-hidden="true"></div>
    <div class="decoration-blob blob-2" aria-hidden="true"></div>

    <div class="dashboard-layout">
        <aside class="sidebar">
            <div class="sidebar-logo"></div>
            <nav class="sidebar-nav">
                <a href="#top" class="nav-item active" onclick="setActive(this)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg><span class="nav-label">Dashboard</span></a>
                <a href="#missions" class="nav-item" onclick="setActive(this)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg><span class="nav-label">Missions</span></a>
            </nav>
            <div class="sidebar-footer"><div class="user-avatar" title="Agent connecté"></div></div>
        </aside>

        <main class="main-content" id="top">
            <header class="header">
                <div class="header-left">
                    <h1 class="page-title">Dashboard</h1>
                </div>
                <div class="header-right">
                    <div class="agent-badge">
                        <div class="agent-avatar">🕵️</div>
                        <div class="agent-info"><span class="agent-name">Agent connecté</span><span class="agent-role">Niveau Accès: Alpha</span></div>
                    </div>
                </div>
            </header>

            <div class="dashboard-content">
                <div class="widgets-grid">
                    
                    <div class="status-card">
                        <div class="status-header">
                            <span class="status-label">Statut Global du Système</span>
                            <div class="status-menu"><div style="width:10px; height:10px; background:white; border-radius:50%"></div></div>
                        </div>
                        <div class="status-value" id="global-status">CRITIQUE</div>
                        <div class="status-stats">
                            <div class="stat-item"><span class="stat-label">Missions restantes</span><span class="stat-value" id="missions-left">3</span></div>
                            <div class="stat-item"><span class="stat-label">Progression</span><span class="stat-value" id="progression-txt">0%</span></div>
                            <div class="stat-item"><span class="stat-label">Temps restant</span><span class="stat-value" id="countdown-timer">--:--</span></div>
                        </div>
                    </div>

                    <div class="mini-stats">
                        <div class="mini-card">
                            <div class="mini-icon threats"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg></div>
                            <div class="mini-content"><div class="mini-value" id="alert-count">3</div><div class="mini-label">Alertes actives</div></div>
                        </div>
                        <div class="mini-card">
                            <div class="mini-icon secured"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg></div>
                            <div class="mini-content"><div class="mini-value" id="missions-done-count">0/3</div><div class="mini-label">Missions terminées</div><div class="mini-progress"><div class="mini-progress-bar success" id="progress-bar-visual" style="width: 0%"></div></div></div>
                        </div>
                    </div>

                    <section class="missions-section" id="missions">
                        <div class="section-header">
                            <h2 class="section-title">Missions Actives</h2>
                            <div class="section-tabs">
                                <button class="tab-btn active" onclick="filterMissions('all', this)">Toutes</button>
                                <button class="tab-btn" onclick="filterMissions('en-cours', this)">En cours</button>
                                <button class="tab-btn" onclick="filterMissions('terminees', this)">Terminées</button>
                            </div>
                        </div>
                        
                        <div class="missions-grid">
                            
                            <div class="mission-card" id="card-1" data-status="en-cours">
                                <a href="epreuve_popup/index.php" style="text-decoration:none; color:inherit; display:block;">
                                    <div class="mission-header">
                                        <div class="mission-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><line x1="9" y1="9" x2="15" y2="15"></line><line x1="15" y1="9" x2="9" y2="15"></line></svg></div>
                                        <div class="mission-info"><h3 class="mission-title">Défense Sociale</h3><span class="mission-subtitle">Mission 01</span></div>
                                    </div>
                                    <p class="mission-desc">Blocage de fenêtres intrusives. Neutralisez les attaques.</p>
                                </a>
                                <div class="mission-footer">
                                    <span class="mission-status critical" id="status-text-1">Critique</span>
                                    <button class="btn-validate" onclick="validateMission(1)">🔒 Valider code</button>
                                </div>
                            </div>

                            <div class="mission-card" id="card-2" data-status="en-cours">
                                <a href="epreuve_reseau/index.php" style="text-decoration:none; color:inherit; display:block;">
                                    <div class="mission-header">
                                        <div class="mission-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect></svg></div>
                                        <div class="mission-info"><h3 class="mission-title">Rétablissement Réseau</h3><span class="mission-subtitle">Mission 02</span></div>
                                    </div>
                                    <p class="mission-desc">Infrastructure compromise. Restaurez les connexions.</p>
                                </a>
                                <div class="mission-footer">
                                    <span class="mission-status warning" id="status-text-2">En attente</span>
                                    <button class="btn-validate" onclick="validateMission(2)">🔒 Valider code</button>
                                </div>
                            </div>

                            <div class="mission-card" id="card-3" data-status="en-cours">
                                <a href="epreuve_decryptage/index.php" style="text-decoration:none; color:inherit; display:block;">
                                    <div class="mission-header">
                                        <div class="mission-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg></div>
                                        <div class="mission-info"><h3 class="mission-title">Décryptage</h3><span class="mission-subtitle">Mission 03</span></div>
                                    </div>
                                    <p class="mission-desc">Données chiffrées détectées. Percez les codes.</p>
                                </a>
                                <div class="mission-footer">
                                    <span class="mission-status active" id="status-text-3">Prêt</span>
                                    <button class="btn-validate" onclick="validateMission(3)">🔒 Valider code</button>
                                </div>
                            </div>

                        </div>
                    </section>
                </div>
            </div>
        </main>
    </div>

    <script>
        // ==========================================
        // 1. CONFIGURATION
        // ==========================================
        const DUREE_ESCAPE_GAME = 60; // Minutes
        
        // LES CODES SECRETS POUR VALIDER LES MISSIONS
        // Tu devras afficher ces codes à la fin de chaque épreuve de tes camarades !
        const SECRET_CODES = {
            1: "POPUP2025",   // Code pour mission 1
            2: "RESEAUOK",    // Code pour mission 2
            3: "CRYPTOKEY"    // Code pour mission 3
        };

        let missionsCompleted = 0;
        const totalMissions = 3;

        // ==========================================
        // 2. LOGIQUE DE VALIDATION (Le Coeur du système)
        // ==========================================
        function validateMission(id) {
            // 1. Demander le code à l'utilisateur
            let userCode = prompt("Entrez le code de validation obtenu à la fin de la mission :");
            
            // Si l'utilisateur annule
            if (userCode === null) return;

            // 2. Vérifier le code (tout en majuscule pour éviter les erreurs)
            if (userCode.toUpperCase() === SECRET_CODES[id]) {
                // SUCCESS !
                markMissionAsDone(id);
                alert("✅ Code Valide ! Mission accomplie.");
            } else {
                // ECHEC
                alert("❌ Code Incorrect ! Accès refusé.");
            }
        }

        function markMissionAsDone(id) {
            const card = document.getElementById('card-' + id);
            const statusText = document.getElementById('status-text-' + id);
            const btn = card.querySelector('.btn-validate');

            // Visuel Carte
            card.classList.add('completed');
            card.setAttribute('data-status', 'terminees');
            
            // Visuel Texte
            statusText.textContent = "TERMINÉ";
            statusText.className = "mission-status success";
            statusText.style.background = "#00ff9d";
            statusText.style.color = "#050511";

            // Cacher le bouton
            btn.style.display = 'none';

            // Mettre à jour les stats globales
            updateGlobalStats();
        }

        function updateGlobalStats() {
            missionsCompleted++;
            
            // Mettre à jour les compteurs
            document.getElementById('missions-done-count').textContent = missionsCompleted + "/" + totalMissions;
            document.getElementById('missions-left').textContent = (totalMissions - missionsCompleted);
            document.getElementById('alert-count').textContent = (totalMissions - missionsCompleted);

            // Barre de progression
            let percentage = Math.round((missionsCompleted / totalMissions) * 100);
            document.getElementById('progress-bar-visual').style.width = percentage + "%";
            document.getElementById('progression-txt').textContent = percentage + "%";

            // Si tout est fini
            if (missionsCompleted === totalMissions) {
                document.getElementById('global-status').textContent = "SÉCURISÉ";
                document.getElementById('global-status').style.color = "#00ff9d";
                // Confettis ou message de victoire ici si tu veux
                setTimeout(() => alert("🎉 FÉLICITATIONS ! SYSTÈME ENTIÈREMENT SÉCURISÉ !"), 500);
            }
        }

        // ==========================================
        // 3. LOGIQUE DU TIMER & GAME OVER
        // ==========================================
        function startTimer(duration, display) {
            let timer = duration * 60, minutes, seconds;
            let interval = setInterval(function () {
                minutes = parseInt(timer / 60, 10);
                seconds = parseInt(timer % 60, 10);
                minutes = minutes < 10 ? "0" + minutes : minutes;
                seconds = seconds < 10 ? "0" + seconds : seconds;
                display.textContent = minutes + ":" + seconds;

                if (--timer < 0) {
                    clearInterval(interval);
                    triggerGameOver();
                }
            }, 1000);
        }

        function triggerGameOver() {
            document.getElementById('game-over-overlay').style.display = 'flex';
        }

        window.onload = function () {
            const display = document.querySelector('#countdown-timer');
            startTimer(DUREE_ESCAPE_GAME, display);
        };

        // ==========================================
        // 4. FILTRES & NAVIGATION
        // ==========================================
        function filterMissions(category, btn) {
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            document.querySelectorAll('.mission-card').forEach(card => {
                const status = card.getAttribute('data-status');
                if (category === 'all' || category === status) {
                    card.classList.remove('hidden-card');
                } else {
                    card.classList.add('hidden-card');
                }
            });
        }

        function setActive(link) {
            document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
            link.classList.add('active');
        }
    </script>
</body>
</html>