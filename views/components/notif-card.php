<?php
    $actionUrl = route('notifikasi.read', $notif->id);
    if ($notif->is_read && $notif->target_url) {
        $actionUrl = $notif->target_url;
    }
?>
<a href="<?= e($notif->target_url ? '#' : 'javascript:void(0)') ?>"
    onclick="event.preventDefault(); document.getElementById('notif-form-<?= e($notif->id) ?>').submit();"
    class="notif-card <?= e($notif->is_read ? 'read' : '') ?>">

    <div class="notif-avatar">
        <?php if ($notif->sender && $notif->sender->avatar): ?>
            <img src="<?= e(asset($notif->sender->avatar)) ?>" style="width:100%; height:100%; object-fit:cover;">
        <?php else: ?>
            <?= e($notif->sender ? strtoupper(substr($notif->sender->name, 0, 1)) : '!') ?>
        <?php endif; ?>
    </div>

    <div class="notif-body">
        <div class="notif-title"><?= e($notif->title) ?></div>
        <div class="notif-msg"><?= e(Str::limit($notif->message, 80)) ?></div>
    </div>

    <div class="notif-meta">
        <div><?= e($notif->created_at->diffForHumans()) ?></div>
        <?php if (!$notif->is_read): ?>
            <div class="notif-unread-dot"></div>
        <?php endif; ?>
    </div>

    <form id="notif-form-<?= e($notif->id) ?>" action="<?= e(route('notifikasi.read', $notif->id)) ?>" method="POST"
        style="display: none;">
        <?= csrf_field() ?>
        <?= method_field('PATCH') ?>
    </form>
</a>