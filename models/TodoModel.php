<?php

class TodoModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance()->getPdo();
    }

    // READ - Get all todos
    public function getAllTodos() {
        $sql = 'SELECT * FROM todos ORDER BY created_at DESC';
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // READ - Get single todo by ID
    public function getTodoById($id) {
        $sql = 'SELECT * FROM todos WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // CREATE - Add new todo
    public function createTodo($title, $description = '') {
        $sql = 'INSERT INTO todos (title, description) VALUES (?, ?)';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$title, $description]);
    }

    // UPDATE - Modify todo
    public function updateTodo($id, $title, $description, $isCompleted) {
        $sql = 'UPDATE todos SET title = ?, description = ?, is_completed = ? WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$title, $description, $isCompleted, $id]);
    }

    // UPDATE - Toggle completion status
    public function toggleTodo($id) {
        $sql = 'UPDATE todos SET is_completed = NOT is_completed WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    // DELETE - Remove todo
    public function deleteTodo($id) {
        $sql = 'DELETE FROM todos WHERE id = ?';
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }
}
?>
