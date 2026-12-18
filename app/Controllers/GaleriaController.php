<?php
/**
 * Controlador de Galería Institucional (Estilo Facebook)
 */

class GaleriaController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
        $this->ensureTablesExist();
    }

    /**
     * Crea las tablas si aún no existen
     */
    private function ensureTablesExist() {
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

        $this->db->query("
            CREATE TABLE IF NOT EXISTS galeria_reacciones (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                tipo ENUM('like', 'love', 'care', 'haha', 'wow', 'sad', 'angry') NOT NULL DEFAULT 'like',
                ip_hash VARCHAR(64) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY unique_post_user (post_id, ip_hash),
                CONSTRAINT fk_reaccion_post FOREIGN KEY (post_id) REFERENCES galeria_posts(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");

        $this->db->query("
            CREATE TABLE IF NOT EXISTS galeria_comentarios (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                parent_id INT NULL,
                autor_nombre VARCHAR(100) NOT NULL,
                contenido TEXT NOT NULL,
                ip_hash VARCHAR(64) NOT NULL,
                estado ENUM('aprobado', 'oculto') DEFAULT 'aprobado',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                CONSTRAINT fk_comentario_post FOREIGN KEY (post_id) REFERENCES galeria_posts(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }

    private function getVisitorHash() {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
        return hash('sha256', $ip . '|' . $ua . '|' . session_id());
    }

    private function generateCaptcha() {
        $a = random_int(1, 9);
        $b = random_int(1, 9);
        $_SESSION['galeria_captcha_answer'] = $a + $b;
        $_SESSION['galeria_captcha_time'] = time();
        return "$a + $b";
    }

    public function index() {
        $visitorHash = $this->getVisitorHash();

        $posts = $this->db->fetchAll(
            "SELECT * FROM galeria_posts WHERE activo = 1 ORDER BY orden ASC, fecha_publicacion DESC"
        );

        foreach ($posts as &$post) {
            $postId = (int)$post['id'];

            // Conteo de reacciones por tipo
            $reactionRows = $this->db->fetchAll(
                "SELECT tipo, COUNT(*) as total FROM galeria_reacciones WHERE post_id = ? GROUP BY tipo",
                [$postId]
            );
            $reactions = [
                'like' => 0, 'love' => 0, 'care' => 0,
                'haha' => 0, 'wow' => 0, 'sad' => 0, 'angry' => 0
            ];
            $totalReactions = 0;
            foreach ($reactionRows as $row) {
                $reactions[$row['tipo']] = (int)$row['total'];
                $totalReactions += (int)$row['total'];
            }
            $post['reactions'] = $reactions;
            $post['total_reactions'] = $totalReactions;

            // Reacción actual del visitante
            $myReaction = $this->db->fetchOne(
                "SELECT tipo FROM galeria_reacciones WHERE post_id = ? AND ip_hash = ?",
                [$postId, $visitorHash]
            );
            $post['my_reaction'] = $myReaction ? $myReaction['tipo'] : null;

            // Comentarios aprobados
            $comments = $this->db->fetchAll(
                "SELECT * FROM galeria_comentarios WHERE post_id = ? AND estado = 'aprobado' ORDER BY created_at ASC",
                [$postId]
            );
            $post['comments'] = $comments;
            $post['total_comments'] = count($comments);
        }
        unset($post);

        $captchaQuestion = $this->generateCaptcha();
        $pageTitle = 'Galería Institucional';
        require APP_PATH . '/Views/pages/galeria.php';
    }

    public function captcha() {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => true,
            'question' => $this->generateCaptcha()
        ]);
        exit;
    }

    public function react() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        $tipo = $_POST['tipo'] ?? 'like';
        $validTypes = ['like', 'love', 'care', 'haha', 'wow', 'sad', 'angry'];

        if ($postId <= 0 || !in_array($tipo, $validTypes, true)) {
            echo json_encode(['success' => false, 'message' => 'Datos inválidos']);
            exit;
        }

        $visitorHash = $this->getVisitorHash();
        $existing = $this->db->fetchOne(
            "SELECT id, tipo FROM galeria_reacciones WHERE post_id = ? AND ip_hash = ?",
            [$postId, $visitorHash]
        );

        $currentReaction = $tipo;
        if ($existing) {
            if ($existing['tipo'] === $tipo) {
                // Quitar reacción si vuelve a hacer clic en la misma
                $this->db->query("DELETE FROM galeria_reacciones WHERE id = ?", [$existing['id']]);
                $currentReaction = null;
            } else {
                // Cambiar de reacción
                $this->db->query("UPDATE galeria_reacciones SET tipo = ? WHERE id = ?", [$tipo, $existing['id']]);
            }
        } else {
            $this->db->query(
                "INSERT INTO galeria_reacciones (post_id, tipo, ip_hash) VALUES (?, ?, ?)",
                [$postId, $tipo, $visitorHash]
            );
        }

        // Devolver conteos actualizados
        $reactionRows = $this->db->fetchAll(
            "SELECT tipo, COUNT(*) as total FROM galeria_reacciones WHERE post_id = ? GROUP BY tipo",
            [$postId]
        );
        $reactions = [
            'like' => 0, 'love' => 0, 'care' => 0,
            'haha' => 0, 'wow' => 0, 'sad' => 0, 'angry' => 0
        ];
        $total = 0;
        foreach ($reactionRows as $row) {
            $reactions[$row['tipo']] = (int)$row['total'];
            $total += (int)$row['total'];
        }

        echo json_encode([
            'success' => true,
            'my_reaction' => $currentReaction,
            'reactions' => $reactions,
            'total_reactions' => $total
        ]);
        exit;
    }

    public function comment() {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Método no permitido']);
            exit;
        }

        // 1. Antibot: Honeypot
        if (!empty($_POST['website'])) {
            echo json_encode(['success' => false, 'message' => 'Verificación antibot fallida.']);
            exit;
        }

        // 2. Antibot: Tiempo mínimo desde carga/último captcha (2 segundos)
        $captchaTime = (int)($_SESSION['galeria_captcha_time'] ?? 0);
        if ($captchaTime > 0 && (time() - $captchaTime) < 2) {
            echo json_encode(['success' => false, 'message' => 'Por favor espera un momento antes de comentar.']);
            exit;
        }

        // 3. Antibot: Verificación matemática
        $expected = $_SESSION['galeria_captcha_answer'] ?? null;
        $userAnswer = trim($_POST['captcha_answer'] ?? '');
        if ($expected === null || $userAnswer === '' || (int)$userAnswer !== (int)$expected) {
            echo json_encode([
                'success' => false,
                'message' => 'Respuesta antibot incorrecta. Intenta nuevamente.',
                'new_question' => $this->generateCaptcha()
            ]);
            exit;
        }

        $postId = (int)($_POST['post_id'] ?? 0);
        $parentId = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;
        $autor = trim(strip_tags($_POST['autor_nombre'] ?? ''));
        $contenido = trim(strip_tags($_POST['contenido'] ?? ''));

        if ($postId <= 0 || $autor === '' || $contenido === '') {
            echo json_encode(['success' => false, 'message' => 'Completa tu nombre y comentario.']);
            exit;
        }

        if (mb_strlen($autor) > 100 || mb_strlen($contenido) > 1000) {
            echo json_encode(['success' => false, 'message' => 'El texto excede el límite permitido.']);
            exit;
        }

        $visitorHash = $this->getVisitorHash();
        $this->db->query(
            "INSERT INTO galeria_comentarios (post_id, parent_id, autor_nombre, contenido, ip_hash) VALUES (?, ?, ?, ?, ?)",
            [$postId, $parentId, $autor, $contenido, $visitorHash]
        );

        $newQuestion = $this->generateCaptcha();

        echo json_encode([
            'success' => true,
            'comment' => [
                'autor_nombre' => htmlspecialchars($autor, ENT_QUOTES, 'UTF-8'),
                'contenido' => nl2br(htmlspecialchars($contenido, ENT_QUOTES, 'UTF-8')),
                'parent_id' => $parentId,
                'created_at' => 'Justo ahora'
            ],
            'new_question' => $newQuestion
        ]);
        exit;
    }
}
