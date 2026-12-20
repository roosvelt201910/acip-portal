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

        $files = $_FILES['imagenes'] ?? null;
        if ($titulo === '' || empty($files['name'][0])) {
            $_SESSION['error'] = 'El título y al menos una imagen son obligatorios.';
            redirect(url('admin/galeria'));
        }

        $uploadDir = PUBLIC_PATH . '/uploads/galeria/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $uploadedFiles = [];

        foreach ($files['name'] as $i => $origName) {
            if (empty($origName) || $files['error'][$i] !== UPLOAD_ERR_OK) {
                continue;
            }
            $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
            if (!in_array($ext, $allowed, true)) {
                continue;
            }
            $filename = 'galeria_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            if (move_uploaded_file($files['tmp_name'][$i], $uploadDir . $filename)) {
                $uploadedFiles[] = $filename;
            }
        }

        if (empty($uploadedFiles)) {
            $_SESSION['error'] = 'No se pudo subir ninguna imagen válida (JPG, PNG, WEBP, GIF).';
        } else {
            $imagenValue = count($uploadedFiles) === 1 ? $uploadedFiles[0] : json_encode($uploadedFiles);
            $this->db->query(
                "INSERT INTO galeria_posts (titulo, descripcion, imagen, activo) VALUES (?, ?, ?, 1)",
                [$titulo, $descripcion, $imagenValue]
            );
            $_SESSION['success'] = 'Publicación agregada a la galería.';
        }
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
            $imagenes = json_decode($post['imagen'], true);
            if (!is_array($imagenes)) {
                $imagenes = [$post['imagen']];
            }
            foreach ($imagenes as $img) {
                $filePath = PUBLIC_PATH . '/uploads/galeria/' . $img;
                if (is_file($filePath)) {
                    @unlink($filePath);
                }
            }
            $this->db->query("DELETE FROM galeria_posts WHERE id = ?", [(int)$id]);
            $_SESSION['success'] = 'Publicación eliminada.';
        }
        redirect(url('admin/galeria'));
    }
}
