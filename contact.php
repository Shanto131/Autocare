<?php
/**
 * Contact page.
 *
 * @var array    $form   Values of the form fields (name, email, subject, message)
 * @var string[] $errors Validation errors
 */

$user = currentUser();
?>
<div class="row justify-content-center">
    <div class="col-xl-10">
        <p class="section-eyebrow mb-2">GET SUPPORT</p>
        <h1 class="section-title">Contact AUTOCARE</h1>
        <p class="text-secondary mb-4">
            Questions about a booking, a repair or your account? Send us a message and we will reply by email.
        </p>

        <div class="row g-4">
            <!-- Contact details -->
            <div class="col-lg-5">
                <section class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-4">Workshop details</h2>

                        <dl class="contact-details mb-0">
                            <dt>Email</dt>
                            <dd><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></dd>

                            <dt>Opening hours</dt>
                            <dd>
                                Monday – Friday: 08:00 – 18:00<br>
                                Saturday: 09:00 – 14:00<br>
                                Sunday: closed
                            </dd>

                            <dt>Your appointments</dt>
                            <dd class="mb-0">
                                To book, follow or cancel an appointment, use your customer dashboard.
                                <?php if ($user === null): ?>
                                    <a href="<?= e(url('/login.php')) ?>">Log in</a>
                                <?php else: ?>
                                    <a href="<?= e(dashboardPathForRole($user['role'])) ?>">Go to your dashboard</a>
                                <?php endif; ?>
                            </dd>
                        </dl>
                    </div>
                </section>
            </div>

            <!-- Message form -->
            <div class="col-lg-7">
                <section class="card h-100">
                    <div class="card-body p-4">
                        <h2 class="h5 mb-4">Send us a message</h2>

                        <?php partial('partials/form-errors', ['errors' => $errors]); ?>

                        <form method="post" action="<?= e(url('/contact.php')) ?>" novalidate>
                            <?= csrfField() ?>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Your name</label>
                                    <input class="form-control" id="name" name="name" type="text" maxlength="100"
                                           autocomplete="name" required value="<?= e($form['name']) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input class="form-control" id="email" name="email" type="email" maxlength="150"
                                           autocomplete="email" required value="<?= e($form['email']) ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="subject">Subject</label>
                                    <input class="form-control" id="subject" name="subject" type="text" maxlength="150"
                                           required value="<?= e($form['subject']) ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea class="form-control" id="message" name="message" rows="6" minlength="10"
                                              maxlength="2000" required><?= e($form['message']) ?></textarea>
                                    <div class="form-text message-counter" id="message-counter" aria-live="polite"></div>
                                </div>
                            </div>

                            <button class="btn btn-autocare mt-4" type="submit">Send message</button>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </div>
</div>
