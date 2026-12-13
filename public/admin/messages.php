<?php
/**
 * Admin – Messages sent with the form on the Contact page.
 * The admin can mark a message as read / unread or delete it.
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/bootstrap.php';

requireRole('admin');

$pdo = getPDO();
$errors = [];

if (isPostRequest()) {
    verifyCsrfToken();

    $action = (string) ($_POST['action'] ?? '');
    $messageId = validPositiveId($_POST['message_id'] ?? null);

    if ($messageId === null) {
        $errors[] = 'Invalid message.';
    } elseif ($action === 'toggle_read') {
        $update = $pdo->prepare('UPDATE contact_messages SET is_read = 1 - is_read WHERE message_id = ?');
        $update->execute([$messageId]);

        if ($update->rowCount() === 1) {
            setFlash('success', 'Message updated.');
            redirect(url('/admin/messages.php'));
        }

        $errors[] = 'Message not found.';
    } elseif ($action === 'delete') {
        $delete = $pdo->prepare('DELETE FROM contact_messages WHERE message_id = ?');
        $delete->execute([$messageId]);

        if ($delete->rowCount() === 1) {
            setFlash('success', 'Message deleted.');
            redirect(url('/admin/messages.php'));
        }

        $errors[] = 'Message not found.';
    } else {
        $errors[] = 'Invalid action.';
    }
}

// All messages: unread first, newest first
$messages = [];

try {
    $messages = $pdo->query(
        'SELECT message_id, user_id, full_name, email, subject, message, is_read, created_at
         FROM contact_messages
         ORDER BY is_read ASC, created_at DESC, message_id DESC'
    )->fetchAll();
} catch (PDOException $exception) {
    // Usually means the database was created before the Contact form existed.
    error_log('AUTOCARE admin messages: ' . $exception->getMessage());
    $errors[] = 'The contact_messages table is missing. In phpMyAdmin, import database/migrations/001_add_contact_messages.sql.';
}

$unreadCount = 0;
foreach ($messages as $message) {
    if ((int) $message['is_read'] === 0) {
        $unreadCount++;
    }
}

render('admin/messages', [
    'pageTitle' => 'Messages',
    'styles' => ['messages.css'],
    'errors' => $errors,
    'messages' => $messages,
    'unreadCount' => $unreadCount,
]);
