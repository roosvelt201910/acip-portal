<?php ob_start(); ?>

<style>
.fb-gallery-page {
    background: #f0f2f5;
    min-height: 80vh;
    padding: 40px 0 70px;
}

.fb-gallery-header {
    text-align: center;
    margin-bottom: 35px;
}

.fb-gallery-header h1 {
    font-size: 2.2rem;
    font-weight: 800;
    color: var(--color-primary-dark, #1e293b);
    margin-bottom: 8px;
}

.fb-gallery-header p {
    color: #65676b;
    font-size: 1.05rem;
}

.fb-feed-container {
    max-width: 680px;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.fb-post-card {
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.12);
    overflow: visible;
    transition: box-shadow 0.25s ease;
}

.fb-post-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px 16px 10px;
}

.fb-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: linear-gradient(135deg, #8b1e3f, #b91c1c);
    color: #fff;
    font-weight: 800;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.fb-author-info h3 {
    font-size: 15px;
    font-weight: 700;
    color: #050505;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}

.fb-verified {
    color: #1877f2;
    font-size: 14px;
}

.fb-post-meta {
    font-size: 12.5px;
    color: #65676b;
    margin-top: 2px;
}

.fb-post-text {
    padding: 4px 16px 12px;
    font-size: 15px;
    line-height: 1.45;
    color: #050505;
}

.fb-post-text strong {
    display: block;
    margin-bottom: 4px;
    font-size: 16px;
}

.fb-post-media {
    background: #000;
    cursor: pointer;
    overflow: hidden;
    max-height: 560px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.fb-post-media img {
    width: 100%;
    max-height: 560px;
    object-fit: cover;
    display: block;
    transition: transform 0.35s ease;
}

.fb-post-media:hover img {
    transform: scale(1.015);
}

.fb-stats-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 16px;
    font-size: 13.5px;
    color: #65676b;
    border-bottom: 1px solid #ced0d4;
    margin: 0 16px;
}

.fb-reactions-summary {
    display: flex;
    align-items: center;
    gap: 6px;
}

.fb-emoji-stack {
    display: flex;
    align-items: center;
}

.fb-emoji-stack span {
    font-size: 16px;
    margin-left: -3px;
    background: #fff;
    border-radius: 50%;
    line-height: 1;
}

.fb-emoji-stack span:first-child {
    margin-left: 0;
}

.fb-actions-bar {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    padding: 4px 12px;
    border-bottom: 1px solid #ced0d4;
    margin: 0 16px;
    position: relative;
}

.fb-action-wrapper {
    position: relative;
}

.fb-action-btn {
    width: 100%;
    background: transparent;
    border: none;
    padding: 8px 6px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: 600;
    color: #65676b;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background 0.2s ease, color 0.2s ease;
}

.fb-action-btn:hover {
    background: #f2f2f2;
}

.fb-action-btn.reacted-like { color: #1877f2; }
.fb-action-btn.reacted-love { color: #f33e58; }
.fb-action-btn.reacted-care,
.fb-action-btn.reacted-haha,
.fb-action-btn.reacted-wow,
.fb-action-btn.reacted-sad { color: #f7b125; }
.fb-action-btn.reacted-angry { color: #e9710f; }

/* Floating Reaction Picker */
.fb-reaction-picker {
    position: absolute;
    bottom: 100%;
    left: 0;
    background: #fff;
    border-radius: 50px;
    padding: 6px 10px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
    display: flex;
    gap: 6px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px) scale(0.95);
    transition: all 0.2s cubic-bezier(0.22, 1, 0.36, 1);
    z-index: 30;
    margin-bottom: 6px;
}

.fb-action-wrapper:hover .fb-reaction-picker,
.fb-reaction-picker.open {
    opacity: 1;
    visibility: visible;
    transform: translateY(0) scale(1);
}

.fb-react-option {
    font-size: 26px;
    background: none;
    border: none;
    cursor: pointer;
    padding: 2px;
    line-height: 1;
    transition: transform 0.18s ease;
    position: relative;
}

.fb-react-option:hover {
    transform: scale(1.35) translateY(-4px);
}

/* Comments Section */
.fb-comments-section {
    padding: 12px 16px 16px;
}

.fb-comments-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 14px;
}

.fb-comment-item {
    display: flex;
    gap: 8px;
    align-items: flex-start;
}

.fb-comment-item.is-reply {
    margin-left: 40px;
}

.fb-comment-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #e4e6eb;
    color: #050505;
    font-weight: 700;
    font-size: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.fb-comment-bubble {
    background: #f0f2f5;
    border-radius: 16px;
    padding: 8px 12px;
    max-width: 100%;
}

.fb-comment-author {
    font-size: 13px;
    font-weight: 700;
    color: #050505;
}

.fb-comment-text {
    font-size: 14px;
    color: #050505;
    margin-top: 2px;
    word-break: break-word;
}

.fb-comment-meta {
    display: flex;
    gap: 12px;
    font-size: 12px;
    color: #65676b;
    padding-left: 12px;
    margin-top: 3px;
}

.fb-reply-btn {
    background: none;
    border: none;
    padding: 0;
    font-size: 12px;
    font-weight: 700;
    color: #65676b;
    cursor: pointer;
}

.fb-reply-btn:hover {
    text-decoration: underline;
}

/* Comment Form + Antibot */
.fb-comment-form {
    display: flex;
    flex-direction: column;
    gap: 8px;
    background: #f8f9fa;
    padding: 12px;
    border-radius: 12px;
    border: 1px solid #e4e6eb;
}

.fb-form-row {
    display: flex;
    gap: 8px;
}

.fb-input {
    width: 100%;
    border: 1px solid #ccd0d5;
    border-radius: 20px;
    padding: 8px 14px;
    font-size: 14px;
    background: #fff;
    outline: none;
    transition: border-color 0.2s;
}

.fb-input:focus {
    border-color: #1877f2;
}

.fb-antibot-box {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
    background: #eef3f8;
    padding: 8px 12px;
    border-radius: 10px;
    font-size: 13px;
    color: #1e293b;
}

.fb-antibot-left {
    display: flex;
    align-items: center;
    gap: 8px;
}

.fb-captcha-badge {
    background: #1877f2;
    color: #fff;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 6px;
    font-size: 13px;
}

.fb-captcha-input {
    width: 70px;
    border: 1px solid #ccd0d5;
    border-radius: 8px;
    padding: 5px 8px;
    text-align: center;
    font-weight: 700;
}

.fb-refresh-captcha {
    background: none;
    border: none;
    color: #1877f2;
    cursor: pointer;
    font-size: 14px;
    padding: 4px;
}

.fb-submit-btn {
    background: #1877f2;
    color: #fff;
    border: none;
    border-radius: 20px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 13.5px;
    cursor: pointer;
    transition: background 0.2s;
}

.fb-submit-btn:hover {
    background: #166fe5;
}

.fb-honeypot {
    position: absolute;
    left: -9999px;
    opacity: 0;
    height: 0;
    width: 0;
}

.fb-reply-indicator {
    font-size: 12px;
    color: #1877f2;
    display: none;
    align-items: center;
    justify-content: space-between;
}

/* Lightbox Modal */
.fb-lightbox {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.92);
    z-index: 9999;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.fb-lightbox.open {
    display: flex;
}

.fb-lightbox-close {
    position: absolute;
    top: 18px;
    right: 22px;
    background: rgba(255, 255, 255, 0.15);
    color: #fff;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    font-size: 20px;
    cursor: pointer;
}

.fb-lightbox img {
    max-width: 92vw;
    max-height: 88vh;
    border-radius: 8px;
    object-fit: contain;
}

.fb-empty-state {
    background: #fff;
    border-radius: 12px;
    padding: 50px 20px;
    text-align: center;
    color: #65676b;
}
</style>

<section class="fb-gallery-page">
    <div class="container">
        <div class="fb-gallery-header">
            <h1><i class="fas fa-images"></i> Galería Institucional</h1>
            <p>Comparte, reacciona y comenta los momentos más destacados de nuestra comunidad ACIP</p>
        </div>

        <div class="fb-feed-container">
            <?php if (empty($posts)): ?>
                <div class="fb-empty-state">
                    <i class="fas fa-camera-retro fa-3x" style="margin-bottom: 14px; color: #94a3b8;"></i>
                    <h3>Aún no hay publicaciones en la galería</h3>
                    <p>Pronto compartiremos fotos y momentos de nuestras actividades institucionales.</p>
                </div>
            <?php else: ?>
                <?php
                $emojiMap = [
                    'like' => ['emoji' => '👍', 'label' => 'Me gusta'],
                    'love' => ['emoji' => '❤️', 'label' => 'Me encanta'],
                    'care' => ['emoji' => '🥰', 'label' => 'Me importa'],
                    'haha' => ['emoji' => '😆', 'label' => 'Me divierte'],
                    'wow'  => ['emoji' => '😮', 'label' => 'Me asombra'],
                    'sad'  => ['emoji' => '😢', 'label' => 'Me entristece'],
                    'angry'=> ['emoji' => '😡', 'label' => 'Me enoja'],
                ];
                ?>
                <?php foreach ($posts as $post): ?>
                    <?php
                    $postId = (int)$post['id'];
                    $myReaction = $post['my_reaction'];
                    $btnLabel = $myReaction ? $emojiMap[$myReaction]['emoji'] . ' ' . $emojiMap[$myReaction]['label'] : '<i class="far fa-thumbs-up"></i> Me gusta';
                    $btnClass = $myReaction ? 'reacted-' . $myReaction : '';
                    ?>
                    <article class="fb-post-card" data-post-id="<?= $postId ?>">
                        <div class="fb-post-header">
                            <div class="fb-avatar">ACIP</div>
                            <div class="fb-author-info">
                                <h3>IESTP ACIP - Juanjui <i class="fas fa-check-circle fb-verified" title="Cuenta Institucional Verificada"></i></h3>
                                <div class="fb-post-meta">
                                    <i class="far fa-clock"></i> <?= date('d/m/Y H:i', strtotime($post['fecha_publicacion'])) ?> · <i class="fas fa-globe-americas"></i> Público
                                </div>
                            </div>
                        </div>

                        <div class="fb-post-text">
                            <strong><?= e($post['titulo']) ?></strong>
                            <?php if (!empty($post['descripcion'])): ?>
                                <?= nl2br(e($post['descripcion'])) ?>
                            <?php endif; ?>
                        </div>

                        <?php
                        $imagenes = json_decode($post['imagen'], true);
                        if (!is_array($imagenes)) $imagenes = [$post['imagen']];
                        $imgCount = count($imagenes);
                        $gridCols = $imgCount === 1 ? '1fr' : '1fr 1fr';
                        ?>
                        <div class="fb-post-media" style="display: grid; grid-template-columns: <?= $gridCols ?>; gap: 3px; background: #e4e6eb; max-height: none;">
                            <?php
                            $allUrls = array_map(fn($im) => url('uploads/galeria/' . $im), $imagenes);
                            $urlsJson = htmlspecialchars(json_encode($allUrls), ENT_QUOTES, 'UTF-8');
                            ?>
                            <?php foreach (array_slice($imagenes, 0, 4) as $idx => $img): ?>
                                <div style="position: relative; overflow: hidden; cursor: pointer; <?= ($imgCount === 3 && $idx === 0) ? 'grid-column: span 2;' : '' ?>" onclick="openFbLightbox(<?= $urlsJson ?>, <?= $idx ?>)">
                                    <img src="<?= url('uploads/galeria/' . e($img)) ?>" alt="<?= e($post['titulo']) ?>" loading="lazy" style="width: 100%; height: <?= $imgCount === 1 ? '460px' : '240px' ?>; object-fit: cover; display: block;">
                                    <?php if ($idx === 3 && $imgCount > 4): ?>
                                        <div style="position: absolute; inset: 0; background: rgba(0,0,0,0.55); color: #fff; font-size: 28px; font-weight: 800; display: flex; align-items: center; justify-content: center;">
                                            +<?= $imgCount - 4 ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="fb-stats-bar">
                            <div class="fb-reactions-summary" id="reactions-summary-<?= $postId ?>">
                                <div class="fb-emoji-stack" id="emoji-stack-<?= $postId ?>">
                                    <?php
                                    foreach ($emojiMap as $key => $info) {
                                        if (($post['reactions'][$key] ?? 0) > 0) {
                                            echo '<span>' . $info['emoji'] . '</span>';
                                        }
                                    }
                                    ?>
                                </div>
                                <span class="fb-reactions-count" id="reactions-count-<?= $postId ?>">
                                    <?= $post['total_reactions'] > 0 ? $post['total_reactions'] : 'Sé el primero en reaccionar' ?>
                                </span>
                            </div>
                            <div class="fb-comments-count" id="comments-count-<?= $postId ?>">
                                <?= $post['total_comments'] ?> comentarios
                            </div>
                        </div>

                        <div class="fb-actions-bar">
                            <div class="fb-action-wrapper">
                                <div class="fb-reaction-picker">
                                    <?php foreach ($emojiMap as $key => $info): ?>
                                        <button type="button" class="fb-react-option" title="<?= $info['label'] ?>" onclick="sendReaction(<?= $postId ?>, '<?= $key ?>')"><?= $info['emoji'] ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="fb-action-btn <?= $btnClass ?>" id="react-btn-<?= $postId ?>" onclick="sendReaction(<?= $postId ?>, '<?= $myReaction ?: 'like' ?>')">
                                    <?= $btnLabel ?>
                                </button>
                            </div>

                            <button type="button" class="fb-action-btn" onclick="focusCommentInput(<?= $postId ?>)">
                                <i class="far fa-comment"></i> Comentar
                            </button>

                            <button type="button" class="fb-action-btn" onclick="shareGalleryPost(<?= $postId ?>)">
                                <i class="fas fa-share"></i> Compartir
                            </button>
                        </div>

                        <div class="fb-comments-section">
                            <div class="fb-comments-list" id="comments-list-<?= $postId ?>">
                                <?php foreach ($post['comments'] as $comment): ?>
                                    <?php $initials = mb_strtoupper(mb_substr($comment['autor_nombre'], 0, 2)); ?>
                                    <div class="fb-comment-item <?= !empty($comment['parent_id']) ? 'is-reply' : '' ?>">
                                        <div class="fb-comment-avatar"><?= e($initials) ?></div>
                                        <div>
                                            <div class="fb-comment-bubble">
                                                <div class="fb-comment-author"><?= e($comment['autor_nombre']) ?></div>
                                                <div class="fb-comment-text"><?= nl2br(e($comment['contenido'])) ?></div>
                                            </div>
                                            <div class="fb-comment-meta">
                                                <span><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                                                <button type="button" class="fb-reply-btn" onclick="replyToComment(<?= $postId ?>, <?= (int)$comment['id'] ?>, '<?= e($comment['autor_nombre']) ?>')">Responder</button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <form class="fb-comment-form" onsubmit="submitGalleryComment(event, <?= $postId ?>)">
                                <input type="text" name="website" class="fb-honeypot" tabindex="-1" autocomplete="off">
                                <input type="hidden" name="post_id" value="<?= $postId ?>">
                                <input type="hidden" name="parent_id" id="parent-id-<?= $postId ?>" value="">

                                <div class="fb-reply-indicator" id="reply-indicator-<?= $postId ?>">
                                    <span>Respondiendo a <strong id="reply-author-<?= $postId ?>"></strong></span>
                                    <button type="button" class="fb-reply-btn" onclick="cancelReply(<?= $postId ?>)">Cancelar</button>
                                </div>

                                <div class="fb-form-row">
                                    <input type="text" name="autor_nombre" class="fb-input" placeholder="Tu nombre..." required maxlength="100" style="max-width: 200px;">
                                    <input type="text" name="contenido" id="comment-input-<?= $postId ?>" class="fb-input" placeholder="Escribe un comentario..." required maxlength="1000">
                                </div>

                                <div class="fb-antibot-box">
                                    <div class="fb-antibot-left">
                                        <i class="fas fa-shield-alt" style="color: #1877f2;"></i>
                                        <span>Antibot: ¿Cuánto es <span class="fb-captcha-badge js-captcha-question"><?= e($captchaQuestion) ?></span>?</span>
                                        <input type="number" name="captcha_answer" class="fb-captcha-input" placeholder="?" required>
                                        <button type="button" class="fb-refresh-captcha" title="Nueva operación" onclick="refreshGalleryCaptcha()">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </div>
                                    <button type="submit" class="fb-submit-btn"><i class="fas fa-paper-plane"></i> Publicar</button>
                                </div>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div class="fb-lightbox" id="fbLightbox" onclick="if(event.target === this) closeFbLightbox()">
    <button type="button" class="fb-lightbox-close" onclick="closeFbLightbox()"><i class="fas fa-times"></i></button>
    <button type="button" id="fbLightboxPrev" onclick="prevFbPhoto(event)" style="position: absolute; left: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.18); color: #fff; border: none; width: 48px; height: 48px; border-radius: 50%; font-size: 20px; cursor: pointer; display: none;"><i class="fas fa-chevron-left"></i></button>
    <img id="fbLightboxImg" src="" alt="Vista ampliada">
    <button type="button" id="fbLightboxNext" onclick="nextFbPhoto(event)" style="position: absolute; right: 20px; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.18); color: #fff; border: none; width: 48px; height: 48px; border-radius: 50%; font-size: 20px; cursor: pointer; display: none;"><i class="fas fa-chevron-right"></i></button>
    <div id="fbLightboxCounter" style="position: absolute; bottom: 20px; left: 50%; transform: translateX(-50%); color: #fff; background: rgba(0,0,0,0.6); padding: 4px 14px; border-radius: 999px; font-size: 13px; font-weight: 600; display: none;"></div>
</div>

<script>
const fbEmojiMap = {
    like:  { emoji: '👍', label: 'Me gusta' },
    love:  { emoji: '❤️', label: 'Me encanta' },
    care:  { emoji: '🥰', label: 'Me importa' },
    haha:  { emoji: '😆', label: 'Me divierte' },
    wow:   { emoji: '😮', label: 'Me asombra' },
    sad:   { emoji: '😢', label: 'Me entristece' },
    angry: { emoji: '😡', label: 'Me enoja' }
};

let fbLightboxImages = [];
let fbLightboxIndex = 0;

function updateFbLightbox() {
    document.getElementById('fbLightboxImg').src = fbLightboxImages[fbLightboxIndex];
    const hasMany = fbLightboxImages.length > 1;
    document.getElementById('fbLightboxPrev').style.display = hasMany ? 'block' : 'none';
    document.getElementById('fbLightboxNext').style.display = hasMany ? 'block' : 'none';
    const counter = document.getElementById('fbLightboxCounter');
    counter.style.display = hasMany ? 'block' : 'none';
    counter.textContent = (fbLightboxIndex + 1) + ' / ' + fbLightboxImages.length;
}

function openFbLightbox(images, startIndex = 0) {
    fbLightboxImages = Array.isArray(images) ? images : [images];
    fbLightboxIndex = startIndex;
    updateFbLightbox();
    document.getElementById('fbLightbox').classList.add('open');
}

function prevFbPhoto(e) {
    if (e) e.stopPropagation();
    if (fbLightboxImages.length <= 1) return;
    fbLightboxIndex = (fbLightboxIndex - 1 + fbLightboxImages.length) % fbLightboxImages.length;
    updateFbLightbox();
}

function nextFbPhoto(e) {
    if (e) e.stopPropagation();
    if (fbLightboxImages.length <= 1) return;
    fbLightboxIndex = (fbLightboxIndex + 1) % fbLightboxImages.length;
    updateFbLightbox();
}

function closeFbLightbox() {
    document.getElementById('fbLightbox').classList.remove('open');
}

document.addEventListener('keydown', (e) => {
    const lb = document.getElementById('fbLightbox');
    if (!lb.classList.contains('open')) return;
    if (e.key === 'Escape') closeFbLightbox();
    if (e.key === 'ArrowLeft') prevFbPhoto();
    if (e.key === 'ArrowRight') nextFbPhoto();
});

function focusCommentInput(postId) {
    const input = document.getElementById('comment-input-' + postId);
    if (input) input.focus();
}

function replyToComment(postId, commentId, authorName) {
    document.getElementById('parent-id-' + postId).value = commentId;
    document.getElementById('reply-author-' + postId).textContent = authorName;
    document.getElementById('reply-indicator-' + postId).style.display = 'flex';
    focusCommentInput(postId);
}

function cancelReply(postId) {
    document.getElementById('parent-id-' + postId).value = '';
    document.getElementById('reply-indicator-' + postId).style.display = 'none';
}

function shareGalleryPost(postId) {
    const url = window.location.href.split('#')[0] + '#post-' + postId;
    if (navigator.share) {
        navigator.share({ title: 'Galería ACIP', url: url }).catch(() => {});
    } else if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(() => {
            alert('¡Enlace copiado al portapapeles!');
        });
    }
}

async function sendReaction(postId, tipo) {
    const formData = new FormData();
    formData.append('post_id', postId);
    formData.append('tipo', tipo);

    try {
        const res = await fetch('<?= url('galeria/reaccionar') ?>', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();
        if (!data.success) return;

        const btn = document.getElementById('react-btn-' + postId);
        btn.className = 'fb-action-btn';
        if (data.my_reaction && fbEmojiMap[data.my_reaction]) {
            const info = fbEmojiMap[data.my_reaction];
            btn.classList.add('reacted-' + data.my_reaction);
            btn.innerHTML = info.emoji + ' ' + info.label;
            btn.setAttribute('onclick', `sendReaction(${postId}, '${data.my_reaction}')`);
        } else {
            btn.innerHTML = '<i class="far fa-thumbs-up"></i> Me gusta';
            btn.setAttribute('onclick', `sendReaction(${postId}, 'like')`);
        }

        const stack = document.getElementById('emoji-stack-' + postId);
        stack.innerHTML = '';
        Object.keys(fbEmojiMap).forEach(key => {
            if ((data.reactions[key] || 0) > 0) {
                const span = document.createElement('span');
                span.textContent = fbEmojiMap[key].emoji;
                stack.appendChild(span);
            }
        });

        const countEl = document.getElementById('reactions-count-' + postId);
        countEl.textContent = data.total_reactions > 0 ? data.total_reactions : 'Sé el primero en reaccionar';
    } catch (err) {
        console.error(err);
    }
}

async function refreshGalleryCaptcha() {
    try {
        const res = await fetch('<?= url('galeria/captcha') ?>');
        const data = await res.json();
        if (data.success) {
            document.querySelectorAll('.js-captcha-question').forEach(el => {
                el.textContent = data.question;
            });
        }
    } catch (err) {
        console.error(err);
    }
}

async function submitGalleryComment(e, postId) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);

    try {
        const res = await fetch('<?= url('galeria/comentar') ?>', {
            method: 'POST',
            body: formData
        });
        const data = await res.json();

        if (data.new_question) {
            document.querySelectorAll('.js-captcha-question').forEach(el => {
                el.textContent = data.new_question;
            });
        }

        if (!data.success) {
            alert(data.message || 'No se pudo publicar el comentario.');
            return;
        }

        const list = document.getElementById('comments-list-' + postId);
        const initials = data.comment.autor_nombre.substring(0, 2).toUpperCase();
        const replyClass = data.comment.parent_id ? 'is-reply' : '';

        const item = document.createElement('div');
        item.className = 'fb-comment-item ' + replyClass;
        item.innerHTML = `
            <div class="fb-comment-avatar">${initials}</div>
            <div>
                <div class="fb-comment-bubble">
                    <div class="fb-comment-author">${data.comment.autor_nombre}</div>
                    <div class="fb-comment-text">${data.comment.contenido}</div>
                </div>
                <div class="fb-comment-meta">
                    <span>${data.comment.created_at}</span>
                </div>
            </div>
        `;
        list.appendChild(item);

        const countEl = document.getElementById('comments-count-' + postId);
        const currentCount = parseInt(countEl.textContent) || 0;
        countEl.textContent = (currentCount + 1) + ' comentarios';

        form.querySelector('input[name="contenido"]').value = '';
        form.querySelector('input[name="captcha_answer"]').value = '';
        cancelReply(postId);
    } catch (err) {
        console.error(err);
        alert('Error de conexión al publicar el comentario.');
    }
}
</script>

<?php
$content = ob_get_clean();
require APP_PATH . '/Views/layouts/main.php';
?>
