<?php
require_once 'config/dbcon.php';
require_once 'includes/auth.php';
require_once 'includes/language.php';

$isKurdish = ($direction === 'rtl');
$errors    = [];
$sent      = isset($_GET['sent']);
$formData  = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

$subjectLabels = [
    'general'    => 'General inquiry',
    'university' => 'University information',
    'program'    => 'Study programs',
    'feedback'   => 'Feedback',
    'technical'  => 'Technical issue',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'name'    => trim(postValue('name')),
        'email'   => trim(postValue('email')),
        'subject' => trim(postValue('subject')),
        'message' => trim(postValue('message')),
    ];

    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = $isKurdish
            ? 'ماوەی دانیشتنەکەت تەواو بووە. تکایە دووبارە هەوڵ بدەرەوە.'
            : 'Your session expired. Please try again.';
    } else {
        if ($formData['name'] === '' || mb_strlen($formData['name']) > 150) {
            $errors[] = $isKurdish
                ? 'تکایە ناوی تەواوت بنووسە.'
                : 'Please enter your full name.';
        }
        if (!filter_var($formData['email'], FILTER_VALIDATE_EMAIL) || strlen($formData['email']) > 150) {
            $errors[] = $isKurdish
                ? 'تکایە ئیمەیڵێکی دروست بنووسە.'
                : 'Please enter a valid email address.';
        }
        if ($formData['message'] === '') {
            $errors[] = $isKurdish
                ? 'تکایە نامەکەت بنووسە.'
                : 'Please enter your message.';
        }

        if (!$errors) {
            $fullMessage = $formData['message'];
            if (isset($subjectLabels[$formData['subject']])) {
                $fullMessage = '[' . $subjectLabels[$formData['subject']] . "] \n" . $fullMessage;
            }

            try {
                $q = $dbh->prepare(
                    'INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)'
                );
                $q->execute([$formData['name'], $formData['email'], $fullMessage]);
                header('Location: contact.php?sent=1');
                exit;
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = $isKurdish
                    ? 'نامەکە نەنێردرا. تکایە دواتر هەوڵ بدەرەوە.'
                    : 'Your message could not be sent. Please try again later.';
            }
        }
    }
}

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="cp-page">

    <!-- HERO SECTION -->
    <section class="cp-hero">
        <div class="cp-container">

            <span class="cp-eyebrow">
                <?= $isKurdish
                    ? 'لەگەڵمان بە'
                    : 'GET IN TOUCH' ?>
            </span>

            <h1>
                <?= $isKurdish
                    ? 'پەیوەندیمان پێوە بکە'
                    : 'Contact us' ?>
            </h1>

            <p>
                <?= $isKurdish
                    ? 'پرسیار یان پێشنیارت هەیە؟ ئێمە لێرەین بۆ یارمەتیدانت.'
                    : 'Have a question or suggestion? We are here to help.' ?>
            </p>

        </div>
    </section>

    <section class="cp-body">
        <div class="cp-container">

            <div class="cp-grid">

                <!-- CONTACT FORM -->
                <article class="cp-card">

                    <div class="cp-heading">
                        <div class="cp-icon">
                            <i data-lucide="message-square"></i>
                        </div>

                        <div>
                            <h2>
                                <?= $isKurdish
                                    ? 'نامەیەک بنێرە'
                                    : 'Send us a message' ?>
                            </h2>

                            <p>
                                <?= $isKurdish
                                    ? 'فۆرمەکەی خوارەوە پڕ بکەرەوە.'
                                    : 'Fill in the form below.' ?>
                            </p>
                        </div>
                    </div>

                    <?php if ($sent): ?>
                        <div class="cp-alert cp-alert-success" role="status"
                             style="padding:14px 16px;border-radius:12px;background:#e8f7ee;color:#15803d;border:1px solid #bbe5c9;margin-bottom:18px;font-weight:500;">
                            <?= $isKurdish
                                ? 'سوپاس! نامەکەت بە سەرکەوتوویی نێردرا.'
                                : 'Thank you! Your message has been sent successfully.' ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($errors): ?>
                        <div class="cp-alert cp-alert-error" role="alert"
                             style="padding:14px 16px;border-radius:12px;background:#fdecec;color:#b91c1c;border:1px solid #f6c7c7;margin-bottom:18px;font-weight:500;">
                            <ul style="list-style:none;margin:0;padding:0;">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form class="cp-form" method="post" action="contact.php">

                        <?= csrfField() ?>

                        <div class="cp-form-row">

                            <div class="cp-field">
                                <label for="contact-name">
                                    <?= $isKurdish
                                        ? 'ناوی تەواو'
                                        : 'Full name' ?>
                                </label>

                                <input type="text"
                                       id="contact-name"
                                       name="name"
                                       autocomplete="name"
                                       maxlength="150"
                                       value="<?= htmlspecialchars($formData['name'], ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                            </div>

                            <div class="cp-field">
                                <label for="contact-email">
                                    <?= $isKurdish
                                        ? 'ئیمەیڵ'
                                        : 'Email address' ?>
                                </label>

                                <input type="email"
                                       id="contact-email"
                                       name="email"
                                       autocomplete="email"
                                       maxlength="150"
                                       value="<?= htmlspecialchars($formData['email'], ENT_QUOTES, 'UTF-8') ?>"
                                       required>
                            </div>

                        </div>

                        <div class="cp-field">

                            <label for="contact-subject">
                                <?= $isKurdish
                                    ? 'بابەت'
                                    : 'Subject' ?>
                            </label>

                            <select id="contact-subject"
                                    name="subject"
                                    required>

                                <option value="">
                                    <?= $isKurdish
                                        ? 'بابەتێک هەڵبژێرە'
                                        : 'Select a subject' ?>
                                </option>

                                <option value="general" <?= $formData['subject'] === 'general' ? 'selected' : '' ?>>
                                    <?= $isKurdish
                                        ? 'پرسیاری گشتی'
                                        : 'General inquiry' ?>
                                </option>

                                <option value="university" <?= $formData['subject'] === 'university' ? 'selected' : '' ?>>
                                    <?= $isKurdish
                                        ? 'زانیاری زانکۆ'
                                        : 'University information' ?>
                                </option>

                                <option value="program" <?= $formData['subject'] === 'program' ? 'selected' : '' ?>>
                                    <?= $isKurdish
                                        ? 'بەرنامەکانی خوێندن'
                                        : 'Study programs' ?>
                                </option>

                                <option value="feedback" <?= $formData['subject'] === 'feedback' ? 'selected' : '' ?>>
                                    <?= $isKurdish
                                        ? 'پێشنیار'
                                        : 'Feedback' ?>
                                </option>

                                <option value="technical" <?= $formData['subject'] === 'technical' ? 'selected' : '' ?>>
                                    <?= $isKurdish
                                        ? 'کێشەی تەکنیکی'
                                        : 'Technical issue' ?>
                                </option>

                            </select>

                        </div>

                        <div class="cp-field">

                            <label for="contact-message">
                                <?= $isKurdish
                                    ? 'نامە'
                                    : 'Message' ?>
                            </label>

                            <textarea id="contact-message"
                                      name="message"
                                      rows="6"
                                      required><?= htmlspecialchars($formData['message'], ENT_QUOTES, 'UTF-8') ?></textarea>

                        </div>

                        <button type="submit"
                                class="cp-submit">

                            <i data-lucide="send"></i>

                            <?= $isKurdish
                                ? 'ناردنی نامە'
                                : 'Send message' ?>

                        </button>

                    </form>

                </article>

                <!-- CONTACT INFORMATION -->
                <aside class="cp-sidebar">

                    <article class="cp-card">

                        <h2>
                            <?= $isKurdish
                                ? 'زانیاری پەیوەندی'
                                : 'Contact information' ?>
                        </h2>

                        <div class="cp-contact-item">

                            <div class="cp-icon">
                                <i data-lucide="map-pin"></i>
                            </div>

                            <div>
                                <h3>
                                    <?= $isKurdish
                                        ? 'شوێن'
                                        : 'Location' ?>
                                </h3>

                                <p>
                                    <?= $isKurdish
                                        ? 'سلێمانی، هەرێمی کوردستان، عێراق'
                                        : 'Sulaimani, Kurdistan Region, Iraq' ?>
                                </p>
                            </div>

                        </div>

                        <div class="cp-contact-item">

                            <div class="cp-icon">
                                <i data-lucide="mail"></i>
                            </div>

                            <div>
                                <h3>
                                    <?= $isKurdish
                                        ? 'ئیمەیڵ'
                                        : 'Email' ?>
                                </h3>

                                <p>
                                    <?= $isKurdish
                                        ? 'بە زوویی بەردەست دەبێت'
                                        : 'Coming soon' ?>
                                </p>
                            </div>

                        </div>

                    </article>

                    <article class="cp-card">

                        <div class="cp-icon">
                            <i data-lucide="graduation-cap"></i>
                        </div>

                        <h2>
                            <?= $isKurdish
                                ? 'بەدوای زانیاری زانکۆدا دەگەڕێیت؟'
                                : 'Looking for university information?' ?>
                        </h2>

                        <p>
                            <?= $isKurdish
                                ? 'زانکۆ و بەشەکانی خوێندن بناسە.'
                                : 'Explore universities and discover available study programs.' ?>
                        </p>

                        <a class="cp-link"
                           href="universities.php">

                            <?= $isKurdish
                                ? 'ناسینی زانکۆکان'
                                : 'Explore universities' ?>

                            <i data-lucide="arrow-right"></i>
                        </a>

                        <a class="cp-link"
                           href="majors.php">

                            <?= $isKurdish
                                ? 'ناسینی بەشەکان'
                                : 'Explore majors' ?>

                            <i data-lucide="arrow-right"></i>
                        </a>

                    </article>

                </aside>

            </div>

            <!-- FAQ SECTION -->
            <section class="cp-faq">

                <h2>
                    <?= $isKurdish
                        ? 'پرسیارە باوەکان'
                        : 'Frequently asked questions' ?>
                </h2>

                <details>
                    <summary>
                        <?= $isKurdish
                            ? 'ئایا ئەم پلاتفۆرمە بەخۆڕاییە؟'
                            : 'Is this platform free to use?' ?>
                    </summary>

                    <p>
                        <?= $isKurdish
                            ? 'بەڵێ، دەتوانیت بەخۆڕایی زانیاری زانکۆکان ببینیت.'
                            : 'Yes. You can explore university information and study programs for free.' ?>
                    </p>
                </details>

                <details>
                    <summary>
                        <?= $isKurdish
                            ? 'چۆن بەشێکی خوێندن بدۆزمەوە؟'
                            : 'How can I find a study program?' ?>
                    </summary>

                    <p>
                        <?= $isKurdish
                            ? 'لە پەڕەی بەشەکان گەڕان و فلتەرەکان بەکاربهێنە.'
                            : 'Visit the Majors page and use the search and filtering options.' ?>
                    </p>
                </details>

                <details>
                    <summary>
                        <?= $isKurdish
                            ? 'ئایا پلاتفۆرمەکە بە زمانی کوردی بەردەستە؟'
                            : 'Is the platform available in Kurdish?' ?>
                    </summary>

                    <p>
                        <?= $isKurdish
                            ? 'بەڵێ، دەتوانیت لە نێوان کوردی و ئینگلیزیدا زمان بگۆڕیت.'
                            : 'Yes. You can switch the interface between Kurdish and English using the language selector.' ?>
                    </p>
                </details>

            </section>

        </div>
    </section>

</main>

<?php include 'includes/footer.php'; ?>

</body>
</html>