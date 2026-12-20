<?php ob_start(); ?>

<style>
.admin-galeria-wrap {
    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    gap: 24px;
    margin-bottom: 28px;
}

@media (max-width: 1024px) {
    .admin-galeria-wrap {
        grid-template-columns: 1fr;
    }
}

.modern-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.06);
    border: 1px solid #e2e8f0;
}

.modern-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 14px;
    border-bottom: 1px solid #f1f5f9;
}

.modern-card-header h2 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.modern-label {
    display: block;
    font-weight: 600;
    font-size: 13.5px;
    color: #334155;
    margin-bottom: 6px;
}

.modern-input {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid #cbd5e1;
    border-radius: 10px;
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
    outline: none;
}

.modern-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}

/* Drag & Drop Zone */
.drop-zone {
    border: 2px dashed #94a3b8;
    border-radius: 14px;
    padding: 30px 20px;
    text-align: center;
    background: #f8fafc;
    cursor: pointer;
    transition: all 0.25s ease;
    position: relative;
}

.drop-zone:hover,
.drop-zone.drag-over {
    border-color: #2563eb;
    background: #eff6ff;
    transform: translateY(-2px);
}

.drop-zone-icon {
    font-size: 36px;
    color: #3b82f6;
    margin-bottom: 10px;
}

.drop-zone-text {
    font-size: 14px;
    color: #334155;
    font-weight: 600;
}

.drop-zone-sub {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
}

.drop-zone-file {
    display: none;
    margin-top: 12px;
    padding: 8px 12px;
    background: #dcfce7;
    color: #166534;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    align-items: center;
    justify-content: space-between;
}

/* Live Preview Card (Facebook style) */
.preview-fb-card {
    background: #ffffff;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 10px rgba(0,0,0,0.06);
    overflow: hidden;
}

.preview-fb-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
}

.preview-fb-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #8b1e3f, #b91c1c);
    color: #fff;
    font-weight: 800;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.preview-fb-body {
    padding: 0 14px 12px;
    font-size: 14px;
    color: #0f172a;
}

.preview-fb-media {
    background: #f1f5f9;
    min-height: 220px;
    max-height: 320px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.preview-fb-media img {
    width: 100%;
    max-height: 320px;
    object-fit: cover;
    display: none;
}

.preview-fb-placeholder {
    color: #94a3b8;
    text-align: center;
    padding: 30px;
    font-size: 13px;
}

.preview-fb-actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    padding: 8px 14px;
    border-top: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 13px;
    font-weight: 600;
    text-align: center;
}

.btn-publish {
    background: linear-gradient(135deg, #1e3a8a, #2563eb);
    color: #fff;
    border: none;
    padding: 12px 22px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: transform 0.2s, box-shadow 0.2s;
}

.btn-publish:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.28);
}

.posts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
    gap: 20px;
}

.post-item-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    background: #fff;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.post-item-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(15, 23, 42, 0.09);
}
</style>

<?php if (!empty($_SESSION['success'])): ?>
    <div style="padding: 12px 16px; background: #dcfce7; color: #166534; border-radius: 10px; margin-bottom: 18px; font-weight: 600;">
        <i class="fas fa-check-circle"></i> <?= e($_SESSION['success']); unset($_SESSION['success']); ?>
    </div>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div style="padding: 12px 16px; background: #fee2e2; color: #991b1b; border-radius: 10px; margin-bottom: 18px; font-weight: 600;">
        <i class="fas fa-exclamation-circle"></i> <?= e($_SESSION['error']); unset($_SESSION['error']); ?>
    </div>
<?php endif; ?>

<div class="admin-galeria-wrap">
    <!-- Formulario con Drag & Drop -->
    <div class="modern-card">
        <div class="modern-card-header">
            <h2><i class="fas fa-cloud-upload-alt" style="color: #2563eb;"></i> Nueva Publicación</h2>
            <a href="<?= url('galeria') ?>" target="_blank" style="font-size: 13px; font-weight: 600; color: #2563eb; text-decoration: none;">
                <i class="fas fa-external-link-alt"></i> Ver Galería Pública
            </a>
        </div>

        <form action="<?= url('admin/galeria/crear') ?>" method="POST" enctype="multipart/form-data" style="display: grid; gap: 16px;">
            <div>
                <label class="modern-label">Título *</label>
                <input type="text" name="titulo" id="inputTitulo" class="modern-input" required maxlength="255" placeholder="Ej. Ceremonia de Bienvenida 2026">
            </div>

            <div>
                <label class="modern-label">Descripción</label>
                <textarea name="descripcion" id="inputDescripcion" class="modern-input" rows="3" placeholder="Escribe una descripción para la publicación..."></textarea>
            </div>

            <div>
                <label class="modern-label">Imágenes * (puedes seleccionar varias)</label>
                <div class="drop-zone" id="dropZone">
                    <input type="file" name="imagenes[]" id="inputImagen" accept="image/*" multiple required style="display: none;">
                    <div class="drop-zone-icon"><i class="fas fa-images"></i></div>
                    <div class="drop-zone-text">Arrastra y suelta tus imágenes aquí</div>
                    <div class="drop-zone-sub">o haz clic para seleccionar una o varias (JPG, PNG, WEBP, GIF)</div>
                    <div class="drop-zone-file" id="dropZoneFile">
                        <span id="dropZoneFileName"></span>
                        <button type="button" id="clearImageBtn" style="background: none; border: none; color: #991b1b; cursor: pointer; font-weight: 700;">✕</button>
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" class="btn-publish">
                    <i class="fas fa-paper-plane"></i> Publicar en Galería
                </button>
            </div>
        </form>
    </div>

    <!-- Vista Previa en Vivo -->
    <div class="modern-card">
        <div class="modern-card-header">
            <h2><i class="fas fa-eye" style="color: #8b1e3f;"></i> Vista Previa</h2>
            <span style="font-size: 12px; color: #64748b; background: #f1f5f9; padding: 4px 10px; border-radius: 999px;">Estilo Facebook</span>
        </div>

        <div class="preview-fb-card">
            <div class="preview-fb-header">
                <div class="preview-fb-avatar">ACIP</div>
                <div>
                    <div style="font-weight: 700; font-size: 14px; color: #0f172a;">
                        IESTP ACIP - Juanjui <i class="fas fa-check-circle" style="color: #1877f2; font-size: 12px;"></i>
                    </div>
                    <div style="font-size: 11.5px; color: #64748b;">Justo ahora · Público</div>
                </div>
            </div>

            <div class="preview-fb-body">
                <strong id="previewTitulo" style="display: block; margin-bottom: 4px;">Título de la publicación</strong>
                <span id="previewDescripcion" style="color: #475569;">Aquí aparecerá la descripción de tu publicación...</span>
            </div>

            <div class="preview-fb-media" id="previewMediaBox" style="flex-wrap: wrap; gap: 4px;">
                <div class="preview-fb-placeholder" id="previewPlaceholder">
                    <i class="far fa-image fa-2x" style="margin-bottom: 8px; display: block;"></i>
                    Las imágenes aparecerán aquí
                </div>
            </div>

            <div class="preview-fb-actions">
                <span><i class="far fa-thumbs-up"></i> Me gusta</span>
                <span><i class="far fa-comment"></i> Comentar</span>
                <span><i class="fas fa-share"></i> Compartir</span>
            </div>
        </div>
    </div>
</div>

<!-- Publicaciones Existentes -->
<div class="modern-card">
    <div class="modern-card-header">
        <h2><i class="fas fa-photo-video" style="color: #2563eb;"></i> Publicaciones (<?= count($posts) ?>)</h2>
    </div>

    <?php if (empty($posts)): ?>
        <p style="color: #64748b; text-align: center; padding: 24px 0;">Aún no hay publicaciones en la galería.</p>
    <?php else: ?>
        <div class="posts-grid">
            <?php foreach ($posts as $post): ?>
                <?php
                $imagenes = json_decode($post['imagen'], true);
                if (!is_array($imagenes)) $imagenes = [$post['imagen']];
                $firstImg = $imagenes[0] ?? '';
                $imgCount = count($imagenes);
                ?>
                <div class="post-item-card">
                    <div style="position: relative;">
                        <img src="<?= url('uploads/galeria/' . e($firstImg)) ?>" alt="<?= e($post['titulo']) ?>" style="width: 100%; height: 180px; object-fit: cover; display: block;">
                        <?php if ($imgCount > 1): ?>
                            <span style="position: absolute; top: 10px; right: 10px; background: rgba(15,23,42,0.78); color: #fff; font-size: 11px; font-weight: 700; padding: 4px 9px; border-radius: 999px;">
                                <i class="fas fa-images"></i> <?= $imgCount ?> fotos
                            </span>
                        <?php endif; ?>
                    </div>
                    <div style="padding: 14px; flex: 1; display: flex; flex-direction: column;">
                        <h3 style="margin: 0 0 6px; font-size: 1rem; color: #0f172a;"><?= e($post['titulo']) ?></h3>
                        <p style="font-size: 12.5px; color: #64748b; margin: 0 0 12px; flex: 1;"><?= e(mb_substr($post['descripcion'] ?? '', 0, 90)) ?></p>
                        <div style="font-size: 12px; color: #475569; margin-bottom: 12px; display: flex; gap: 12px;">
                            <span>👍 <?= (int)$post['total_reacciones'] ?></span>
                            <span>💬 <?= (int)$post['total_comentarios'] ?></span>
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <form action="<?= url('admin/galeria/toggle/' . $post['id']) ?>" method="POST" style="flex: 1;">
                                <button type="submit" style="width: 100%; padding: 7px 10px; border-radius: 8px; border: none; cursor: pointer; font-size: 12px; font-weight: 600; background: <?= $post['activo'] ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $post['activo'] ? '#166534' : '#475569' ?>;">
                                    <?= $post['activo'] ? 'Activo' : 'Oculto' ?>
                                </button>
                            </form>
                            <form action="<?= url('admin/galeria/eliminar/' . $post['id']) ?>" method="POST" onsubmit="return confirm('¿Eliminar esta publicación?');">
                                <button type="submit" style="padding: 7px 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 12px; font-weight: 600; background: #fee2e2; color: #991b1b;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
(function() {
    const dropZone = document.getElementById('dropZone');
    const inputImagen = document.getElementById('inputImagen');
    const dropZoneFile = document.getElementById('dropZoneFile');
    const dropZoneFileName = document.getElementById('dropZoneFileName');
    const clearImageBtn = document.getElementById('clearImageBtn');

    const inputTitulo = document.getElementById('inputTitulo');
    const inputDescripcion = document.getElementById('inputDescripcion');
    const previewTitulo = document.getElementById('previewTitulo');
    const previewDescripcion = document.getElementById('previewDescripcion');
    const previewMediaBox = document.getElementById('previewMediaBox');
    const previewPlaceholder = document.getElementById('previewPlaceholder');

    inputTitulo.addEventListener('input', () => {
        previewTitulo.textContent = inputTitulo.value.trim() || 'Título de la publicación';
    });

    inputDescripcion.addEventListener('input', () => {
        previewDescripcion.textContent = inputDescripcion.value.trim() || 'Aquí aparecerá la descripción de tu publicación...';
    });

    function handleFiles(fileList) {
        const files = Array.from(fileList).filter(f => f.type.startsWith('image/'));
        if (files.length === 0) return;

        dropZoneFileName.textContent = files.length === 1
            ? files[0].name
            : `${files.length} imágenes seleccionadas`;
        dropZoneFile.style.display = 'flex';

        previewMediaBox.querySelectorAll('img.preview-thumb').forEach(el => el.remove());
        previewPlaceholder.style.display = 'none';

        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = (e) => {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'preview-thumb';
                img.style.display = 'block';
                img.style.width = files.length === 1 ? '100%' : 'calc(50% - 2px)';
                img.style.height = files.length === 1 ? '280px' : '150px';
                img.style.objectFit = 'cover';
                previewMediaBox.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    }

    dropZone.addEventListener('click', (e) => {
        if (e.target !== clearImageBtn) inputImagen.click();
    });

    inputImagen.addEventListener('change', () => {
        if (inputImagen.files.length > 0) handleFiles(inputImagen.files);
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('drag-over');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('drag-over');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        if (e.dataTransfer.files.length > 0) {
            inputImagen.files = e.dataTransfer.files;
            handleFiles(e.dataTransfer.files);
        }
    });

    clearImageBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        inputImagen.value = '';
        dropZoneFile.style.display = 'none';
        previewMediaBox.querySelectorAll('img.preview-thumb').forEach(el => el.remove());
        previewPlaceholder.style.display = 'block';
    });
})();
</script>

<?php
$content = ob_get_clean();
require APP_PATH . '/Views/layouts/admin.php';
?>
