-- Tabla de publicaciones de la Galería Institucional
CREATE TABLE IF NOT EXISTS galeria_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NULL,
    imagen VARCHAR(255) NOT NULL,
    fecha_publicacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    activo TINYINT(1) DEFAULT 1,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de reacciones estilo Facebook
CREATE TABLE IF NOT EXISTS galeria_reacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    tipo ENUM('like', 'love', 'care', 'haha', 'wow', 'sad', 'angry') NOT NULL DEFAULT 'like',
    ip_hash VARCHAR(64) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_post_user (post_id, ip_hash),
    CONSTRAINT fk_reaccion_post FOREIGN KEY (post_id) REFERENCES galeria_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla de comentarios con soporte para respuestas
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
