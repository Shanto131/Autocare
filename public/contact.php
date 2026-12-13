<?php
/**
 * Contact page (public).
 * Shows the workshop's contact details and a form. Sent messages are saved in
 * the database and the administrator reads them on admin/messages.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

$user = currentUser();
$errors = [];

// Values shown in the form. Logged-in users get their name and email filled in.
$form = [
    'name' => $user['full_name'] ?? '',
    'email' => $user['email'] ?? '',
    'subject' => '',
    'message' => '',
];

if (isPostRequest()) {
    verifyCsrfToken();

    $form = [
        'name' => postString('name', 100),
        'email' => strtolower(postString('email', 150)),
        'subject' => postString('subject', 150),
        'message' => postString('message', 2000),
    ];

    if (mb_strlen($form['name'], 'UTF-8') < 2) {
        $errors[] = 'Please enter your name (at least 2 characters).';
    }

    if (!validEmail($form['email'])) {
        $errors[] = 'Please enter a valid email address so we can reply.';
    }

    if ($form['subject'] === '') {
        $errors[] = 'Please enter a subject (maximum 150 characters).';
    }

    if (mb_strlen($form['message'], 'UTF-8') < 10) {
        $errors[] = 'Please write a message of 10 to 2000 characters.';
    }

    if (!$errors) {
        try {
            $insert = getPDO()->prepare(
                'INSERT INTO contact_messages (user_id, full_name, email, subject, message)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $insert->execute([
                $user['user_id'] ?? null,
                $form['name'],
                $form['email'],
                $form['subject'],
                $form['message'],
            ]);

            setFlash('success', 'Thank you. Your message has been sent and we will reply by email.');
            redirect(url('/contact.php'));
        } catch (PDOException $exception) {
            error_log('AUTOCARE contact form: ' . $exception->getMessage());
            $errors[] = 'Your message could not be sent. Please try again later.';
        }
    }
}

render('public/contact', [
    'pageTitle' => 'Contact',
    'styles' => ['contact.css'],
    'scripts' => ['contact.js'],
    'form' => $form,
    'errors' => $errors,
]);
