<?php
/**
 * Controlador Admin de Galería Institucional
 */

class AdminGaleriaController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        if (!isAuthenticated()) redirect(url('admin/login'));
        $this->ensureTable();
    }

    private function ensureTable() {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS galeria_posts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                titulo VARCHAR(255) NOT NULL,
                descripcion TEXT NULL,
                imagen VARCHAR(255) NOT NULL,
                fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
                activo TINYINT(1) DEFAULT 1,
                orden INT DEFAULT 0,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    public function index() {
        $posts = $this->db->fetchAll(
            "SELECT p.*,
                (SELECT COUNT(*) FROM galeria_reacciones r WHERE r.post_id = p.id) as total_reacciones,
                (SELECT COUNT(*) FROM galeria_comentarios c WHERE c.post_id = p.id) as total_comentarios
             FROM galeria_posts p
             ORDER BY p.orden ASC, p.fecha_publicacion DESC"
        );

        $currentPage = 'galeria';
        $pageTitle = 'Galería Institucional';
        require APP_PATH . '/Views/admin/galeria/index.php';
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(url('admin/galeria'));
        }

        $titulo = trim($_POST['titulo'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');

        if ($titulo === '' || empty($_FILES['imagen']['name'])) {
            $_SESSION['error'] = 'El título y la imagen son obligatorios.';
            redirect(url('admin/galeria'));
        }

        $uploadDir = PUBLIC_PATH . '/uploads/galeria/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed, true)) {
            $_SESSION['error'] = 'Formato de imagen no permitido. Usa JPG, PNG, WEBP o GIF.';
            redirect(url('admin/galeria'));
        }

        $filename = 'galeria_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        if (!move_uploaded_file($_FILES['imagen']['tmp_name'], $uploadDir . $filename)) {
            $_SESSION['error'] = 'No se pudo subir la imagen.';
            redirect(url('admin/galeria'));
        }

        $this->db->query(
            "INSERT INTO galeria_posts (titulo, descripcion, imagen, activo) VALUES (?, ?, ?, 1)",
            [$titulo, $descripcion, $filename]
        );

        $_SESSION['success'] = 'Publicación agregada a la galería.';
        redirect(url('admin/galeria'));
    }

    public function toggle($id) {
        $post = $this->db->fetchOne("SELECT id, activo FROM galeria_posts WHERE id = ?", [(int)$id]);
        if ($post) {
            $nuevoEstado = $post['activo'] ? 0 : 1;
            $this->db->query("UPDATE galeria_posts SET activo = ? WHERE id = ?", [$nuevoEstado, (int)$id]);
        }
        redirect(url('admin/galeria'));
    }

    public function delete($id) {
        $post = $this->db->fetchOne("SELECT id, imagen FROM galeria_posts WHERE id = ?", [(int)$id]);
        if ($post) {
            $filePath = PUBLIC_PATH . '/uploads/galeria/' . $post['imagen'];
            if (is_file($filePath)) {
                @unlink($filePath);
            }
            $this->db->query("DELETE FROM galeria_posts WHERE id = ?", [(int)$id]);
            $_SESSION['success'] = 'Publicación eliminada.';
        }
        redirect(url('admin/galeria'));
    }
}
