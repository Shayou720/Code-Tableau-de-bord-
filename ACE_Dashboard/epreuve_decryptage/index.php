<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module de Décryptage - ACE</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="logs-interface-container">

        <section id="log-decrypt-challenge" style="padding: 0;">
            <h2 style="color: var(--color-accent-bleu); padding: 20px 20px 0 20px;">
                Logs Système Corrompus 🕵️‍♀️
            </h2>
            <p style="color: var(--color-text-light); padding: 0 20px 20px 20px;">
                La DSIN demande de décrypter les logs pour identifier le code de sécurité.
            </p>

            <div class="logs-interface-3-cols">

                <div id="logs-sidebar" class="interface-column sidebar">
                    <h3 style="color: var(--color-accent-rose); border-bottom: 1px solid var(--color-accent-bleu); padding-bottom: 10px;">LOGS</h3>
                    <ul>
                        <li><a href="#" id="nav-logs" class="active-link" data-target="log-display-area">Logs Réseau & Système</a></li>
                        <li><a href="#" id="nav-reseau" data-target="flag-validation-challenge">Validation</a></li> 
                        <li><a href="../index.php" style="color: var(--color-warning);">⬅ Retour Dashboard</a></li>
                    </ul>
                </div>

                <div id="logs-list-area" class="interface-column list-area">
                    <h3 style="color: var(--color-accent-bleu);">Liste des Événements</h3>
                    <table id="logs-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Heure</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody id="logs-table-body">
                            </tbody>
                    </table>
                </div>

                <div id="log-content-area" class="interface-column content-area">
                    <h3 style="color: var(--color-accent-rose);">Contenu Chiffré</h3>
                    
                    <p style="color: var(--color-text-light); border-bottom: 1px solid #303070; padding-bottom: 10px; margin-bottom: 15px;">
                        Méthodes probables : <strong>ROT13</strong> ou <strong>INVERSION</strong>
                    </p>
                    
                    <pre id="encrypted-content-display">Sélectionnez un log...</pre>
                    
                    <div class="decryption-tools">
                        <h4 style="color: var(--color-accent-bleu); margin-top: 20px; margin-bottom: 10px;">Outils d'analyse</h4>
                        <button class="decrypt-button" data-method="rot">Analyse ROT13</button>
                        <button class="decrypt-button" data-method="inversion">Analyse INVERSION</button>
                    </div>
                    
                    <p class="hint" id="decryption-hint">
                        Sélectionnez un log pour commencer l'analyse.
                    </p>
                </div>
            </div>
        </section>
    </div>

    <section id="flag-validation-challenge" style="display: none;">
        <h2 style="color: var(--color-accent-bleu);">Validation du Code</h2>
        <p style="color: var(--color-text-light);">
            Entrez le code trouvé dans les logs décryptés.
        </p>

        <div id="validation-form-container">
            <label for="flag-input" style="color: var(--color-accent-rose); font-weight: bold; display: block; margin-bottom: 8px;">
                Code de validation :
            </label>
            <input type="text" id="flag-input" placeholder="Entrez le code ici..." required>
            
            <button id="validate-flag-btn">Valider</button>

            <p id="validation-message" style="margin-top: 15px; font-weight: bold;"></p>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            
            // On pointe vers notre fichier PHP local
            const apiEndpoint = 'api.php'; 
            const logsTableBody = document.getElementById('logs-table-body');
            const contentDisplay = document.getElementById('encrypted-content-display');

            const flagInput = document.getElementById('flag-input');
            const validateButton = document.getElementById('validate-flag-btn');
            const messageDisplay = document.getElementById('validation-message');
            
            // LE CODE QUE LE JOUEUR DOIT TROUVER
            const EXPECTED_FLAG = "CRYPTOKEY"; 
            
            const sidebarLinks = document.querySelectorAll('#logs-sidebar a[data-target]');
            const logsSection = document.getElementById('log-decrypt-challenge');
            const validationSection = document.getElementById('flag-validation-challenge');
            const decryptionButtons = document.querySelectorAll('.decrypt-button');
            const decryptionHint = document.getElementById('decryption-hint');

            // 1. CHARGEMENT DES LOGS
            function fetchLogs() {
                fetch(apiEndpoint)
                    .then(response => response.json())
                    .then(logs => {
                        displayLogsList(logs);
                    })
                    .catch(error => {
                        contentDisplay.textContent = "Erreur de chargement des logs.";
                        console.error(error);
                    });
            }

            function displayLogsList(logs) {
                logsTableBody.innerHTML = ''; 
                logs.forEach(log => {
                    const row = logsTableBody.insertRow();
                    row.dataset.logId = log.id; 
                    row.insertCell().textContent = log.id;
                    row.insertCell().textContent = log.timestamp.substring(11, 19); 
                    row.insertCell().textContent = log.type;

                    row.addEventListener('click', () => {
                        document.querySelectorAll('#logs-table-body tr').forEach(r => r.classList.remove('selected'));
                        row.classList.add('selected'); 
                        displayLogContent(log);
                    });
                });
            }

            function displayLogContent(log) {
                contentDisplay.textContent = log.encrypted_content;
                contentDisplay.dataset.raw = log.encrypted_content; // Sauvegarde le texte chiffré
                decryptionHint.textContent = "Analysez ce contenu avec les outils ci-dessous.";
                decryptionHint.style.color = 'var(--color-warning)';
            }

            // 2. NAVIGATION
            sidebarLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault(); 
                    const targetId = link.getAttribute('data-target');
                    logsSection.style.display = 'none';
                    validationSection.style.display = 'none';

                    if (targetId === 'log-display-area') logsSection.style.display = 'block';
                    else if (targetId === 'flag-validation-challenge') validationSection.style.display = 'block';

                    sidebarLinks.forEach(l => l.classList.remove('active-link'));
                    link.classList.add('active-link');
                });
            });

            // 3. OUTILS DE DÉCRYPTAGE (Simulation JS pour l'effet visuel)
            // Algorithme ROT13 simple en JS pour l'affichage client
            function rot13(str) {
                return str.replace(/[a-zA-Z]/g, function (c) {
                    return String.fromCharCode((c <= "Z" ? 90 : 122) >= (c = c.charCodeAt(0) + 13) ? c : c - 26);
                });
            }

            decryptionButtons.forEach(button => {
                button.addEventListener('click', () => {
                    const method = button.getAttribute('data-method');
                    const currentText = contentDisplay.textContent;

                    if (currentText.startsWith('Sélectionnez')) return;

                    if (method === 'rot') {
                        // On applique le ROT13 pour voir si ça devient lisible
                        contentDisplay.textContent = rot13(currentText);
                        decryptionHint.innerHTML = "✅ Algorithme ROT13 appliqué.";
                        decryptionHint.style.color = 'var(--color-success)';
                    } else if (method === 'inversion') {
                        // On inverse le texte
                        contentDisplay.textContent = currentText.split("").reverse().join("");
                        decryptionHint.innerHTML = "✅ Algorithme INVERSION appliqué.";
                        decryptionHint.style.color = 'var(--color-success)';
                    }
                });
            });

            // 4. VALIDATION
            validateButton.addEventListener('click', () => {
                const enteredFlag = flagInput.value.trim().toUpperCase(); 
                if (enteredFlag === EXPECTED_FLAG) {
                    messageDisplay.className = 'success';
                    messageDisplay.style.color = '#00ff9d';
                    messageDisplay.innerHTML = '✅ CODE VALIDE ! <br> Notez ce code : <strong>CRYPTOKEY</strong> <br> Retournez au Dashboard pour valider la mission.';
                } else {
                    messageDisplay.className = 'error';
                    messageDisplay.style.color = '#ff0055';
                    messageDisplay.textContent = '❌ Code incorrect.';
                }
            });
            
            logsSection.style.display = 'block'; 
            fetchLogs();
        });
    </script>
</body>
</html>