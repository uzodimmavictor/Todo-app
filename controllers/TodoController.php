<?php

class TodoController {
    private $model;

    public function __construct() {
        $this->model = new TodoModel();
    }

    // Display all todos
    public function index() {
        $todos = $this->model->getAllTodos();
        require_once __DIR__ . '/../views/index.php';
    }

    // Show create form
    public function create() {
        require_once __DIR__ . '/../views/create.php';
    }

    // Store new todo
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');

            if (empty($title)) {
                $_SESSION['error'] = 'Le titre est obligatoire';
                header('Location: ' . BASE_URL . '?action=create');
                exit;
            }

            if ($this->model->createTodo($title, $description)) {
                $_SESSION['success'] = 'Tâche ajoutée avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de l\'ajout';
            }
            header('Location: ' . BASE_URL);
            exit;
        }
    }

    // Show edit form
    public function edit($id) {
        $todo = $this->model->getTodoById($id);
        if (!$todo) {
            $_SESSION['error'] = 'Tâche non trouvée';
            header('Location: ' . BASE_URL);
            exit;
        }
        require_once __DIR__ . '/../views/edit.php';
    }

    // Update todo
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $isCompleted = isset($_POST['is_completed']) ? 1 : 0;

            if (empty($title)) {
                $_SESSION['error'] = 'Le titre est obligatoire';
                header('Location: ' . BASE_URL . '?action=edit&id=' . $id);
                exit;
            }

            if ($this->model->updateTodo($id, $title, $description, $isCompleted)) {
                $_SESSION['success'] = 'Tâche mise à jour avec succès';
            } else {
                $_SESSION['error'] = 'Erreur lors de la mise à jour';
            }
            header('Location: ' . BASE_URL);
            exit;
        }
    }

    // Toggle completion status
    public function toggle($id) {
        if ($this->model->toggleTodo($id)) {
            $_SESSION['success'] = 'Statut mis à jour';
        } else {
            $_SESSION['error'] = 'Erreur lors de la mise à jour';
        }
        header('Location: ' . BASE_URL);
        exit;
    }

    // Delete todo
    public function delete($id) {
        if ($this->model->deleteTodo($id)) {
            $_SESSION['success'] = 'Tâche supprimée avec succès';
        } else {
            $_SESSION['error'] = 'Erreur lors de la suppression';
        }
        header('Location: ' . BASE_URL);
        exit;
    }
}
?>
