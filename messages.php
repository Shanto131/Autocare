<?php
/**
 * Admin – Messages from the Contact page.
 *
 * @var string[] $errors
 * @var array    $messages
 * @var int      $unreadCount
 */
?>
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h1 class="section-title">Messages</h1>
        <p class="text-secondary mb-0">Messages sent with the form on the Contact page.</p>
    </div>
    <span class="text-secondary small"><?= e($unreadCount) ?> unread of <?= e(count($messages)) ?></span>
</div>

<?php partial('partials/form-errors', ['errors' => $errors]); ?>

<?php if ($messages): ?>
    <div class="d-flex flex-column gap-3">
        <?php foreach ($messages as $message): ?>
            <?php $isUnread = (int) $message['is_read'] === 0; ?>
            <article class="card message-card <?= $isUnread ? 'is-unread' : '' ?>">
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2">
                        <h2 class="h5 mb-0">
                            <?= e($message['subject']) ?>
                            <?php if ($isUnread): ?>
                                <span class="badge text-bg-warning align-middle ms-1">New</span>
                            <?php endif; ?>
                        </h2>
                        <span class="small text-secondary"><?= e(formatDate($message['created_at'])) ?></span>
                    </div>

                    <p class="small text-secondary mb-3">
                        From <strong><?= e($message['full_name']) ?></strong>
                        &lt;<a href="mailto:<?= e($message['email']) ?>"><?= e($message['email']) ?></a>&gt;
                        <?= $message['user_id'] !== null ? '· registered user' : '· visitor' ?>
                    </p>

                    <p class="message-text"><?= nl2br(e($message['message'])) ?></p>

                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-outline-secondary btn-sm"
                           href="mailto:<?= e($message['email']) ?>?subject=<?= e(rawurlencode('Re: ' . $message['subject'])) ?>">Reply by email</a>

                        <form method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="toggle_read">
                            <input type="hidden" name="message_id" value="<?= e($message['message_id']) ?>">
                            <button class="btn btn-outline-success btn-sm"><?= $isUnread ? 'Mark as read' : 'Mark as unread' ?></button>
                        </form>

                        <form method="post" data-confirm="Delete this message?">
                            <?= csrfField() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="message_id" value="<?= e($message['message_id']) ?>">
                            <button class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php elseif (!$errors): ?>
    <div class="alert alert-info">No messages yet.</div>
<?php endif; ?>
