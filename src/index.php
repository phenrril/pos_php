<?php
global $conexion;
include_once "includes/header.php";
include "../conexion.php";
$id_user = $_SESSION['idUser'];
$permiso = "nueva_venta";
$sql = mysqli_query($conexion, "SELECT p.*, d.* FROM permisos p INNER JOIN detalle_permisos d ON p.id = d.id_permiso WHERE d.id_usuario = $id_user AND p.nombre = '$permiso'");
$existe = mysqli_fetch_all($sql);
if (empty($existe) && $id_user != 1) {
    header("Location: permisos.php");
    exit();
}
?>

<style>
.notas-container {
    background: #f8f9fa;
    min-height: calc(100vh - 100px);
    padding: 20px;
}

.notas-header {
    background: linear-gradient(135deg, #2193b0 0%, #6dd5ed 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 30px;
    box-shadow: 0 4px 12px rgba(33, 147, 176, 0.2);
}

.notas-header h1 {
    margin: 0;
    font-size: 2rem;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}

.notas-header p {
    margin: 8px 0 0 0;
    opacity: 0.9;
    font-size: 0.95rem;
}

#app {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 20px;
    padding: 0;
}

.note {
    height: 280px;
    box-sizing: border-box;
    padding: 20px;
    border: none;
    border-radius: 16px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    resize: none;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    font-size: 15px;
    line-height: 1.6;
    background: white;
    color: #2d3748;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.note::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #2193b0, #6dd5ed, #11998e);
}

.note:focus {
    outline: none;
    box-shadow: 0 8px 24px rgba(33, 147, 176, 0.25);
    transform: translateY(-2px);
}

.note::placeholder {
    color: #a0aec0;
    font-style: italic;
}

.add-note {
    height: 280px;
    border: 3px dashed #cbd5e0;
    outline: none;
    background: rgba(255, 255, 255, 0.8);
    border-radius: 16px;
    font-size: 48px;
    color: #2193b0;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 12px;
    position: relative;
    overflow: hidden;
}

.add-note::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(33, 147, 176, 0.1);
    transform: translate(-50%, -50%);
    transition: width 0.6s, height 0.6s;
}

.add-note:hover {
    border-color: #2193b0;
    background: rgba(33, 147, 176, 0.05);
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(33, 147, 176, 0.2);
}

.add-note:hover::before {
    width: 300px;
    height: 300px;
}

.add-note span {
    font-size: 14px;
    font-weight: 600;
    color: #2193b0;
    opacity: 0;
    transition: opacity 0.3s;
}

.add-note:hover span {
    opacity: 1;
}

.note-actions {
    position: absolute;
    top: 10px;
    right: 10px;
    opacity: 0;
    transition: opacity 0.3s;
    display: flex;
    gap: 5px;
}

.note:hover .note-actions {
    opacity: 1;
}

.note-action-btn {
    width: 28px;
    height: 28px;
    border: none;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.9);
    color: #495057;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    transition: all 0.2s;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.note-action-btn:hover {
    background: #2193b0;
    color: white;
    transform: scale(1.1);
}

.note-action-btn.delete:hover {
    background: #eb3349;
}

.note-date {
    position: absolute;
    bottom: 10px;
    left: 20px;
    font-size: 11px;
    color: #a0aec0;
    opacity: 0;
    transition: opacity 0.3s;
}

.note:hover .note-date {
    opacity: 1;
}

.empty-state {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #6c757d;
}

.empty-state i {
    font-size: 4rem;
    opacity: 0.3;
    margin-bottom: 15px;
    color: #2193b0;
}

.empty-state p {
    font-size: 1.1rem;
    margin: 0;
}

@media (max-width: 768px) {
    #app {
        grid-template-columns: 1fr;
    }
    
    .note, .add-note {
        height: 240px;
    }
    
    .notas-header h1 {
        font-size: 1.5rem;
    }
}

/* Modal de confirmación personalizado */
.confirm-modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 10000;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    backdrop-filter: blur(4px);
}

.confirm-modal-overlay.show {
    opacity: 1;
    visibility: visible;
}

.confirm-modal {
    background: white;
    border-radius: 16px;
    padding: 0;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    transform: scale(0.9) translateY(20px);
    transition: all 0.3s ease;
    overflow: hidden;
}

.confirm-modal-overlay.show .confirm-modal {
    transform: scale(1) translateY(0);
}

.confirm-modal-header {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
    padding: 20px;
    text-align: center;
}

.confirm-modal-header i {
    font-size: 3rem;
    margin-bottom: 10px;
    display: block;
}

.confirm-modal-header h3 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
}

.confirm-modal-body {
    padding: 25px;
    text-align: center;
}

.confirm-modal-body p {
    margin: 0;
    color: #495057;
    font-size: 1rem;
    line-height: 1.6;
}

.confirm-modal-footer {
    padding: 20px;
    display: flex;
    gap: 10px;
    justify-content: center;
    border-top: 1px solid #e0e0e0;
}

.confirm-btn {
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.95rem;
}

.confirm-btn-cancel {
    background: #e0e0e0;
    color: #495057;
}

.confirm-btn-cancel:hover {
    background: #cbd5e0;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.confirm-btn-delete {
    background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%);
    color: white;
}

.confirm-btn-delete:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(235, 51, 73, 0.4);
}
</style>

<div class="notas-container">
    <div class="notas-header">
        <h1>
            <i class="fas fa-sticky-note"></i>
            Notas Rápidas
        </h1>
        <p>Organiza tus ideas y recordatorios. Haz doble clic en una nota para eliminarla o usa el botón de eliminar.</p>
    </div>

    <div id="app">
        <button class="add-note" type="button">
            <i class="fas fa-plus"></i>
            <span>Nueva Nota</span>
        </button>
    </div>
</div>

<script>
// Variable para almacenar el callback actual
let currentConfirmCallback = null;

// Función para mostrar modal de confirmación personalizado
function showConfirmModal(onConfirm) {
    // Guardar el callback actual
    currentConfirmCallback = onConfirm;
    
    // Crear overlay si no existe
    let overlay = document.getElementById("confirmModalOverlay");
    if (!overlay) {
        overlay = document.createElement("div");
        overlay.id = "confirmModalOverlay";
        overlay.className = "confirm-modal-overlay";
        overlay.innerHTML = `
            <div class="confirm-modal">
                <div class="confirm-modal-header">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>¿Eliminar nota?</h3>
                </div>
                <div class="confirm-modal-body">
                    <p>Esta acción no se puede deshacer. ¿Estás seguro de que deseas eliminar esta nota?</p>
                </div>
                <div class="confirm-modal-footer">
                    <button class="confirm-btn confirm-btn-cancel" id="cancelDelete">
                        <i class="fas fa-times"></i> Cancelar
                    </button>
                    <button class="confirm-btn confirm-btn-delete" id="confirmDelete">
                        <i class="fas fa-trash-alt"></i> Eliminar
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(overlay);
        
        // Event listeners únicos que siempre usan el callback actual
        overlay.querySelector("#cancelDelete").addEventListener("click", () => {
            hideConfirmModal();
        });
        
        overlay.querySelector("#confirmDelete").addEventListener("click", () => {
            hideConfirmModal();
            if (currentConfirmCallback) {
                currentConfirmCallback();
                currentConfirmCallback = null; // Limpiar después de usar
            }
        });
        
        // Cerrar al hacer clic fuera del modal
        overlay.addEventListener("click", (e) => {
            if (e.target === overlay) {
                hideConfirmModal();
            }
        });
    }
    
    // Cerrar con ESC
    const escHandler = (e) => {
        if (e.key === "Escape") {
            hideConfirmModal();
            document.removeEventListener("keydown", escHandler);
        }
    };
    document.addEventListener("keydown", escHandler);
    
    // Mostrar modal
    setTimeout(() => {
        overlay.classList.add("show");
    }, 10);
}

function hideConfirmModal() {
    const overlay = document.getElementById("confirmModalOverlay");
    if (overlay) {
        overlay.classList.remove("show");
    }
}

const notesContainer = document.getElementById("app");
const addNoteButton = notesContainer.querySelector(".add-note");

// Cargar notas existentes
getNotes().forEach((note) => {
    const noteElement = createNoteElement(note.id, note.content, note.date);
    notesContainer.insertBefore(noteElement, addNoteButton);
});

// Si no hay notas, mostrar estado vacío
if (getNotes().length === 0) {
    const emptyState = document.createElement("div");
    emptyState.className = "empty-state";
    emptyState.innerHTML = `
        <i class="fas fa-sticky-note"></i>
        <p>No tienes notas aún. Haz clic en el botón "+" para crear tu primera nota.</p>
    `;
    notesContainer.insertBefore(emptyState, addNoteButton);
}

addNoteButton.addEventListener("click", () => addNote());

function getNotes() {
    return JSON.parse(localStorage.getItem("stickynotes-notes") || "[]");
}

function saveNotes(notes) {
    localStorage.setItem("stickynotes-notes", JSON.stringify(notes));
}

function formatDate(dateString) {
    if (!dateString) return '';
    const date = new Date(dateString);
    const now = new Date();
    const diffTime = Math.abs(now - date);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'Hoy';
    if (diffDays === 1) return 'Ayer';
    if (diffDays < 7) return `Hace ${diffDays} días`;
    
    return date.toLocaleDateString('es-ES', { day: 'numeric', month: 'short' });
}

function createNoteElement(id, content, date) {
    const container = document.createElement("div");
    container.style.position = "relative";
    container.setAttribute("data-note-id", id);
    
    const element = document.createElement("textarea");
    element.classList.add("note");
    element.value = content;
    element.placeholder = "Escribe tu nota aquí...";
    
    const actions = document.createElement("div");
    actions.className = "note-actions";
    
    const deleteBtn = document.createElement("button");
    deleteBtn.className = "note-action-btn delete";
    deleteBtn.innerHTML = '<i class="fas fa-trash-alt"></i>';
    deleteBtn.title = "Eliminar nota";
    deleteBtn.addEventListener("click", (e) => {
        e.stopPropagation();
        showConfirmModal(() => {
            deleteNote(id, container);
        });
    });
    
    actions.appendChild(deleteBtn);
    
    const dateElement = document.createElement("div");
    dateElement.className = "note-date";
    dateElement.textContent = formatDate(date);
    
    container.appendChild(element);
    container.appendChild(actions);
    container.appendChild(dateElement);
    
    element.addEventListener("input", () => {
        updateNote(id, element.value);
    });
    
    element.addEventListener("blur", () => {
        updateNote(id, element.value);
    });
    
    // Doble clic para eliminar
    container.addEventListener("dblclick", (e) => {
        // Evitar que se active si se hace doble clic en el botón de eliminar
        if (e.target.classList.contains("note-action-btn")) {
            return;
        }
        showConfirmModal(() => {
            deleteNote(id, container);
        });
    });
    
    return container;
}

function addNote() {
    const notes = getNotes();
    const noteObject = {
        id: Math.floor(Math.random() * 100000),
        content: "",
        date: new Date().toISOString()
    };
    
    const noteElement = createNoteElement(noteObject.id, noteObject.content, noteObject.date);
    notesContainer.insertBefore(noteElement, addNoteButton);
    
    // Remover estado vacío si existe
    const emptyState = notesContainer.querySelector(".empty-state");
    if (emptyState) {
        emptyState.remove();
    }
    
    notes.push(noteObject);
    saveNotes(notes);
    
    // Enfocar la nueva nota
    const textarea = noteElement.querySelector(".note");
    setTimeout(() => textarea.focus(), 100);
}

function updateNote(id, newContent) {
    const notes = getNotes();
    const targetNote = notes.filter((note) => note.id == id)[0];
    
    if (targetNote) {
        targetNote.content = newContent;
        targetNote.date = targetNote.date || new Date().toISOString();
        saveNotes(notes);
        
        // Actualizar fecha en el elemento
        const noteElement = document.querySelector(`[data-note-id="${id}"]`);
        if (noteElement) {
            const dateElement = noteElement.querySelector(".note-date");
            if (dateElement) {
                dateElement.textContent = formatDate(targetNote.date);
            }
        }
    }
}

function deleteNote(id, element) {
    const notes = getNotes().filter((note) => note.id != id);
    saveNotes(notes);
    
    if (element && element.parentNode) {
        element.parentNode.removeChild(element);
    }
    
    // Mostrar estado vacío si no hay notas
    if (notes.length === 0) {
        const emptyState = document.createElement("div");
        emptyState.className = "empty-state";
        emptyState.innerHTML = `
            <i class="fas fa-sticky-note"></i>
            <p>No tienes notas aún. Haz clic en el botón "+" para crear tu primera nota.</p>
        `;
        notesContainer.insertBefore(emptyState, addNoteButton);
    }
}

</script>

<?php include_once "includes/footer.php"; ?>
