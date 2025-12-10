<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>ÉPREUVE 7 - Rétablissement du réseau (Avancé)</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="network-panel">
        <header>
            <h2>Blocs de commande réseau</h2>
            <p>Rétablissez la connectivité en assemblant les <strong>10 commandes</strong> dans le bon ordre. (5 commandes sont inutiles)</p>
        </header>

        <div class="game-area">
            
            <div class="column">
                <h3>Zone de Stockage</h3>
                <ul id="workspace">
                    <li class="command-item" draggable="true" data-cmd-id="fake1">ls -la /var/www/html</li>
                    <li class="command-item" draggable="true" data-cmd-id="fake2">cat /etc/passwd</li>
                    <li class="command-item" draggable="true" data-cmd-id="fake3">sudo ufw status</li>
                    <li class="command-item" draggable="true" data-cmd-id="fake4">traceroute 8.8.8.8</li>
                    <li class="command-item" draggable="true" data-cmd-id="fake5">whoami</li>

                    <li class="command-item" draggable="true" data-cmd-id="cmd4">ip addr flush dev eth0</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd9">sudo systemctl start networking</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd2">sudo systemctl stop NetworkManager</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd7">ip route add default via 192.168.1.1</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd1">sudo systemctl stop networking</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd5">ip addr add 192.168.1.50/24 dev eth0</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd10">ping -c 4 google.com</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd3">ip link set eth0 down</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd8">echo "nameserver 1.1.1.1" > /etc/resolv.conf</li>
                    <li class="command-item" draggable="true" data-cmd-id="cmd6">ip link set eth0 up</li>
                </ul>
            </div>

            <div class="column">
                <h3>Zone de Séquence</h3>
                <ul id="command-list">
                    </ul>
            </div>

        </div>

        <footer>
            <button id="restart-button" onclick="sendSequence()">Exécuter la séquence</button>
            <div id="result-message"></div>
        </footer>
    </div>

    <div id="success-modal" class="modal-overlay">
        <div class="modal-content">
            <h2 class="modal-title">ACCÈS AUTORISÉ</h2>
            <p>La séquence est valide. Le réseau est rétabli.</p>
            <div class="flag-box">FLAG: CTF{NET_ADMIN_MASTER}</div>
            <button class="modal-close-btn" onclick="closeModal()">Fermer la session</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>