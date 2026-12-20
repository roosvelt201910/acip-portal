<?php ob_start(); ?>

<div class="admin-card" style="background: #fff; border-radius: 12px; padding: 24px; margin-bottom: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px;">
        <h2 style="margin: 0; font-size: 1.25rem;"><i class="fas fa-plus-circle"></i> Nueva Publicación en Galería</h2>
        <a href="<?= url('galeria') ?>" target="_blank" class="btn btn-secondary" style="padding: 8px 14px; font-size: 13px;">
            <i class="fas fa-external-link-alt"></i> Ver Galería Pública
        </a>
    </div>

    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success" style="padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 8px; margin-bottom: 14px;">
            <?= e($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger" style="padding: 10px 14px; background: #fee2e2; color: #991b1b; border-radius: 8px; margin-bottom: 14px;">
            <?= e($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="<?= url('admin/galeria/crear') ?>" method="POST" enctype="multipart/form-data" style="display: grid; gap: 14px;">
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Título *</label>
            <input type="text" name="titulo" required maxlength="255" placeholder="Ej. Ceremonia de Bienvenida 2026" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
        </div>
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Descripción</label>
            <textarea name="descripcion" rows="3" placeholder="Escribe una descripción para la publicación..." style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;"></textarea>
        </div>
        <div>
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Imagen *</label>
            <input type="file" name="imagen" accept="image/*" required style="width: 100%; padding: 8px; border: 1px dashed #94a3b8; border-radius: 8px;">
        </div>
        <div>
            <button type="submit" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; font-weight: 600;">
                <i class="fas fa-upload"></i> Publicar en Galería
            </button>
        </div>
    </form>
</div>

<div class="admin-card" style="background: #fff; border-radius: 12px; padding: 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.06);">
    <h2 style="margin: 0 0 18px; font-size: 1.25rem;"><i class="fas fa-images"></i> Publicaciones (<?= count($posts) ?>)</h2>

    <?php if (empty($posts)): ?>
        <p style="color: #64748b;">Aún no hay publicaciones en la galería.</p>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 18px;">
            <?php foreach ($posts as $post): ?>
                <div style="border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; display: flex; flex-direction: column;">
                    <img src="<?= url('uploads/galeria/' . e($post['imagen'])) ?>" alt="<?= e($post['titulo']) ?>" style="width: 100%; height: 180px; object-fit: cover;">
                    <div style="padding: 14px; flex: 1; display: flex; flex-direction: column;">
                        <h3 style="margin: 0 0 6px; font-size: 1rem;"><?= e($post['titulo']) ?></h3>
                        <p style="font-size: 12.5px; color: #64748b; margin: 0 0 10px; flex: 1;"><?= e(mb_substr($post['descripcion'] ?? '', 0, 90)) ?></p>
                        <div style="font-size: 12px; color: #475569; margin-bottom: 12px;">
                            👍 <?= (int)$post['total_reacciones'] ?> reacciones · 💬 <?= (int)$post['total_comentarios'] ?> comentarios
                        </div>
                        <div style="display: flex; gap: 8px;">
                            <form action="<?= url('admin/galeria/toggle/' . $post['id']) ?>" method="POST" style="flex: 1;">
                                <button type="submit" style="width: 100%; padding: 6px 10px; border-radius: 6px; border: none; cursor: pointer; font-size: 12px; font-weight: 600; background: <?= $post['activo'] ? '#dcfce7' : '#f1f5f9' ?>; color: <?= $post['activo'] ? '#166534' : '#475569' ?>;">
                                    <?= $post['activo'] ? 'Activo' : 'Oculto' ?>
                                </button>
                            </form>
                            <form action="<?= url('admin/galeria/eliminar/' . $post['id']) ?>" method="POST" onsubmit="return confirm('¿Eliminar esta publicación?');">
                                <button type="submit" style="padding: 6px 12px; border-radius: 6px; border: none; cursor: pointer; font-size: 12px; font-weight: 600; background: #fee2e2; color: #991b1b;">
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

<?php
$content = ob_get_clean();
require APP_PATH . '/Views/layouts/admin.php';
?>
