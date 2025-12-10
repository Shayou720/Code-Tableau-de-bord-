const workspace = document.getElementById('workspace');
const commandList = document.getElementById('command-list');
const resultMessage = document.getElementById('result-message');

let draggedItem = null;

// Séquence correcte attendue (10 étapes)
const CORRECT_SEQUENCE = "cmd1,cmd2,cmd3,cmd4,cmd5,cmd6,cmd7,cmd8,cmd9,cmd10";

// Initialisation : Dispersion aléatoire
function initializeCommands() {
    const items = workspace.querySelectorAll('.command-item');
    const maxX = workspace.offsetWidth - 250; 
    const maxY = workspace.offsetHeight - 50;
    
    items.forEach(item => {
        const randomTop = Math.floor(Math.random() * maxY);
        const randomLeft = Math.floor(Math.random() * maxX);
        
        item.style.top = `${Math.max(0, randomTop)}px`;
        item.style.left = `${Math.max(0, randomLeft)}px`;
        item.style.position = 'absolute';
        
        addDnDHandlers(item);
    });
}

function addDnDHandlers(item) {
    item.addEventListener('dragstart', handleDragStart);
    item.addEventListener('dragend', handleDragEnd);
}

[workspace, commandList].forEach(zone => {
    zone.addEventListener('dragover', handleDragOverZone);
    zone.addEventListener('drop', handleDropZone);
});

/* --- Handlers Drag & Drop --- */
function handleDragStart(e) {
    draggedItem = this;
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', '');
    setTimeout(() => this.classList.add('dragging'), 0);
}

function handleDragEnd(e) {
    this.classList.remove('dragging');
    draggedItem = null;
}

function handleDragOverZone(e) {
    e.preventDefault();
}

function handleDropZone(e) {
    e.preventDefault();
    if (!draggedItem) return;

    if (this.id === 'workspace') {
        const rect = workspace.getBoundingClientRect();
        const x = e.clientX - rect.left - (draggedItem.offsetWidth / 2);
        const y = e.clientY - rect.top - (draggedItem.offsetHeight / 2);

        this.appendChild(draggedItem);
        draggedItem.style.position = 'absolute';
        draggedItem.style.left = `${x}px`;
        draggedItem.style.top = `${y}px`;
        
    } else if (this.id === 'command-list') {
        this.appendChild(draggedItem);
        draggedItem.style.position = 'static';
        draggedItem.style.left = '';
        draggedItem.style.top = '';
        draggedItem.style.transform = '';
    }
}

// Tri (Reordering) dans la liste de droite
commandList.addEventListener('dragover', (e) => {
    e.preventDefault();
    const afterElement = getDragAfterElement(commandList, e.clientY);
    if (draggedItem && draggedItem.parentNode === commandList) {
        if (afterElement == null) {
            commandList.appendChild(draggedItem);
        } else {
            commandList.insertBefore(draggedItem, afterElement);
        }
    }
});

function getDragAfterElement(container, y) {
    const draggableElements = [...container.querySelectorAll('.command-item:not(.dragging)')];

    return draggableElements.reduce((closest, child) => {
        const box = child.getBoundingClientRect();
        const offset = y - box.top - box.height / 2;
        if (offset < 0 && offset > closest.offset) {
            return { offset: offset, element: child };
        } else {
            return closest;
        }
    }, { offset: Number.NEGATIVE_INFINITY }).element;
}

/* --- Vérification et Pop-up --- */
function sendSequence() {
    const sequence = Array.from(commandList.children)
        .map(item => item.dataset.cmdId)
        .join(',');

    resultMessage.textContent = "Analyse de la configuration...";
    resultMessage.className = ''; 

    setTimeout(() => {
        if (sequence === CORRECT_SEQUENCE) {
            // SUCCÈS
            resultMessage.textContent = "RÉUSSITE ! Configuration validée.";
            resultMessage.classList.add('success-message');
            
            // Afficher le Pop-up
            document.getElementById('success-modal').style.display = 'flex';
            
        } else if (sequence.length === 0) {
            resultMessage.textContent = "ERREUR : Aucune commande n'a été séquencée.";
            resultMessage.classList.add('error-message');
        } else {
            resultMessage.textContent = "ÉCHEC : La séquence est incorrecte.";
            resultMessage.classList.add('error-message');
        }
    }, 800);
}

// Fonction pour fermer le pop-up
function closeModal() {
    document.getElementById('success-modal').style.display = 'none';
}

window.addEventListener('DOMContentLoaded', initializeCommands);