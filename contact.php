<?php
include 'includes/header.php';

$isKurdish = ($direction === 'rtl');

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

                    <form class="cp-form">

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

                                <option value="general">
                                    <?= $isKurdish
                                        ? 'پرسیاری گشتی'
                                        : 'General inquiry' ?>
                                </option>

                                <option value="university">
                                    <?= $isKurdish
                                        ? 'زانیاری زانکۆ'
                                        : 'University information' ?>
                                </option>

                                <option value="program">
                                    <?= $isKurdish
                                        ? 'بەرنامەکانی خوێندن'
                                        : 'Study programs' ?>
                                </option>

                                <option value="feedback">
                                    <?= $isKurdish
                                        ? 'پێشنیار'
                                        : 'Feedback' ?>
                                </option>

                                <option value="technical">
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
                                      required></textarea>

                        </div>

                        <button type="button"
                                class="cp-submit"
                                disabled>

                            <i data-lucide="send"></i>

                            <?= $isKurdish
                                ? 'ناردنی نامە'
                                : 'Send message' ?>

                        </button>

                        <p class="cp-form-note">
                            <?= $isKurdish
                                ? 'خزمەتی ناردنی نامە بە زوویی بەردەست دەبێت.'
                                : 'Message submission is not available yet.' ?>
                        </p>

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