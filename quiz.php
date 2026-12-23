<?php
require_once 'includes/auth.php';
require_once 'includes/language.php';
require_once 'includes/quiz_data.php';

$isKurdish = ($currentLang === 'ku');
$questions = getQuizQuestions();
$errors    = [];

// Clear previous demo answers when retaking
if (isset($_GET['retake'])) {
    unset($_SESSION['quiz_demo_answers']);
    header('Location: quiz.php');
    exit;
}

// Handle quiz submission (Post-Redirect-Get)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrf(postValue('csrf_token'))) {
        $errors[] = $isKurdish
            ? 'ماوەی دانیشتنەکەت تەواو بووە. تکایە دووبارە هەوڵ بدەرەوە.'
            : 'Your session expired. Please try again.';
    } else {
        $submitted = $_POST['q'] ?? [];
        $clean     = [];

        if (is_array($submitted)) {
            foreach ($questions as $q) {
                $qid = $q['id'];
                $val = $submitted[$qid] ?? null;
                if (is_string($val) && ctype_digit($val) && (int)$val >= 1 && (int)$val <= 5) {
                    $clean[$qid] = (int)$val;
                }
            }
        }

        if (count($clean) !== count($questions)) {
            $errors[] = $isKurdish
                ? 'تکایە وەڵامی هەموو پرسیارەکان بدەرەوە پێش بینینی ئەنجامەکان.'
                : 'Please answer all questions before viewing your results.';
        } else {
            $_SESSION['quiz_demo_answers'] = $clean;
            header('Location: quiz.php?result=1');
            exit;
        }
    }
}

$showResult = isset($_GET['result']) && !empty($_SESSION['quiz_demo_answers']);
$resultData = $showResult
    ? calculateQuizMatches($_SESSION['quiz_demo_answers'], $isKurdish)
    : null;

$scaleLabels = $isKurdish
    ? [
        1 => 'بە هیچ شێوەیەک ڕازی نیم',
        2 => 'ڕازی نیم',
        3 => 'بێلایەن',
        4 => 'ڕازیم',
        5 => 'بە تەواوی ڕازیم',
    ]
    : [
        1 => 'Strongly disagree',
        2 => 'Disagree',
        3 => 'Neutral',
        4 => 'Agree',
        5 => 'Strongly agree',
    ];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<link rel="stylesheet" href="assests/css/quiz.css">

<main class="qz-page">

    <!-- HERO -->
    <section class="qz-hero">
        <div class="container">
            <span class="qz-demo-badge">
                <i data-lucide="sparkles"></i>
                <?= $isKurdish ? 'تاقیکردنەوەی نموونەیی (Demo)' : 'Feature Preview · Demo' ?>
            </span>

            <h1>
                <?= $isKurdish ? 'بەشی گونجاو بۆ خۆت بدۆزەوە' : 'Find Your Ideal Major' ?>
            </h1>

            <p>
                <?= $isKurdish
                    ? 'وەڵامی ١٠ پرسیاری خێرا بدەرەوە تا بزانیت کام بەشانی خوێندن لەگەڵ حەز و تواناکانت دەگونجێن.'
                    : 'Answer 10 quick statements about your interests and strengths to see which university majors fit you best.' ?>
            </p>
        </div>
    </section>

    <section class="qz-body">
        <div class="container qz-container">

            <?php if ($showResult && $resultData): ?>

                <!-- ==================== RESULTS VIEW ==================== -->
                <?php
                $matches   = $resultData['matches'];
                $topFive   = array_slice($matches, 0, 5);
                $remaining = array_slice($matches, 5);
                ?>

                <div class="qz-results-head">
                    <div>
                        <h2><?= $isKurdish ? 'باشترین بەشەکان بۆ تۆ' : 'Your top major matches' ?></h2>
                        <p class="qz-muted">
                            <?= $isKurdish
                                ? 'ئەم ڕێژانە بەپێی وەڵامەکانت هەژمارکراون و تەنها وەک ڕێبەرێکی سەرەتایی وان.'
                                : 'Match percentages are calculated from your answers and are meant as a guide, not a final decision.' ?>
                        </p>
                    </div>
                    <a href="quiz.php?retake=1" class="qz-btn qz-btn-light">
                        <i data-lucide="rotate-ccw"></i>
                        <?= $isKurdish ? 'دووبارەکردنەوە' : 'Retake quiz' ?>
                    </a>
                </div>

                <?php if ($resultData['isEven']): ?>
                    <div class="qz-notice" role="status">
                        <i data-lucide="info"></i>
                        <span>
                            <?= $isKurdish
                                ? 'وەڵامەکانت زۆر نزیک بوون لە یەکتر، بۆیە ئەنجامەکانی خوارەوە تەنها ڕێبەرێکی گشتین.'
                                : 'Your answers were very even across all areas, so the results below are only a rough guide.' ?>
                        </span>
                    </div>
                <?php endif; ?>

                <div class="qz-results-list">
                    <?php foreach ($topFive as $index => $item): ?>
                        <?php $rank = $index + 1; ?>
                        <article class="qz-result-card <?= $rank === 1 ? 'is-top' : '' ?>">

                            <div class="qz-result-top">
                                <div class="qz-result-title-wrap">
                                    <span class="qz-rank">#<?= $rank ?></span>
                                    <div>
                                        <h3><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                        <p class="qz-result-desc"><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                </div>

                                <div class="qz-score">
                                    <strong><?= (int)$item['percent'] ?>%</strong>
                                    <small><?= $isKurdish ? 'گونجان' : 'match' ?></small>
                                </div>
                            </div>

                            <div class="qz-bar" aria-hidden="true">
                                <span style="width: <?= (int)$item['percent'] ?>%"></span>
                            </div>

                            <?php if (!empty($item['strengths'])): ?>
                                <div class="qz-reasons">
                                    <h4>
                                        <i data-lucide="check-circle-2"></i>
                                        <?= $isKurdish ? 'بۆچی لەگەڵت دەگونجێت:' : 'Why it matches you:' ?>
                                    </h4>
                                    <ol>
                                        <?php foreach ($item['strengths'] as $reason): ?>
                                            <li><?= htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') ?></li>
                                        <?php endforeach; ?>
                                    </ol>
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($item['caution'])): ?>
                                <p class="qz-caution">
                                    <i data-lucide="alert-circle"></i>
                                    <span>
                                        <?= $isKurdish
                                            ? 'تێبینی: ئەم بەشە پشت بە ' . htmlspecialchars($item['caution'], ENT_QUOTES, 'UTF-8') . ' دەبەستێت، کە تۆ نمرەی کەمت پێدا.'
                                            : 'Heads-up: This major also relies on ' . htmlspecialchars($item['caution'], ENT_QUOTES, 'UTF-8') . ', which you rated lower.' ?>
                                    </span>
                                </p>
                            <?php endif; ?>

                            <div class="qz-result-footer">
                                <a class="qz-browse-link"
                                   href="majors.php?search=<?= rawurlencode($item['search_term']) ?>">
                                    <span><?= $isKurdish ? 'بینینی ئەم بەشە لە زانکۆکانی سلێمانی' : 'Browse this major in Sulaimani' ?></span>
                                    <i data-lucide="arrow-up-right"></i>
                                </a>
                            </div>

                        </article>
                    <?php endforeach; ?>
                </div>

                <?php if (!empty($remaining)): ?>
                    <div class="qz-more-wrap">
                        <button type="button" class="qz-btn qz-btn-light" id="qzToggleMore" aria-expanded="false">
                            <i data-lucide="chevron-down"></i>
                            <span><?= $isKurdish ? 'بینینی بەشەکانی تر' : 'Show all other majors' ?> (<?= count($remaining) ?>)</span>
                        </button>
                    </div>

                    <div class="qz-results-list qz-more-list" id="qzMoreList" hidden>
                        <?php foreach ($remaining as $index => $item): ?>
                            <article class="qz-result-card qz-result-compact">
                                <div class="qz-result-top">
                                    <div class="qz-result-title-wrap">
                                        <span class="qz-rank">#<?= $index + 6 ?></span>
                                        <div>
                                            <h3><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                            <p class="qz-result-desc"><?= htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8') ?></p>
                                        </div>
                                    </div>
                                    <div class="qz-score">
                                        <strong><?= (int)$item['percent'] ?>%</strong>
                                        <small><?= $isKurdish ? 'گونجان' : 'match' ?></small>
                                    </div>
                                </div>
                                <div class="qz-bar" aria-hidden="true">
                                    <span style="width: <?= (int)$item['percent'] ?>%"></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <p class="qz-disclaimer">
                    <i data-lucide="sparkles"></i>
                    <?= $isKurdish
                        ? 'ئەمە نموونەیەکی سەرەتاییە (Demo) بۆ پیشاندانی بیرۆکەی تاقیکردنەوەکە. لە وەشانی داهاتوودا هەموو بەشەکانی ناو داتابەیس بە ڕاستەوخۆیی پێوە دەبەسترێنەوە.'
                        : 'This is an early preview demo showcasing the major-matching concept. In the full version, results will connect directly to every major and university in the database.' ?>
                </p>

            <?php else: ?>

                <!-- ==================== QUIZ FORM VIEW ==================== -->
                <?php if ($errors): ?>
                    <div class="qz-error" role="alert">
                        <i data-lucide="alert-circle"></i>
                        <ul>
                            <?php foreach ($errors as $err): ?>
                                <li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="post" action="quiz.php" class="qz-card" id="qzForm">
                    <?= csrfField() ?>

                    <div class="qz-progress-wrap">
                        <div class="qz-progress-meta">
                            <span id="qzStepText">
                                <?= $isKurdish
                                    ? 'پرسیاری ١ لە ' . count($questions)
                                    : 'Question 1 of ' . count($questions) ?>
                            </span>
                            <span id="qzTimeHint" class="qz-muted">
                                <i data-lucide="clock"></i>
                                <?= $isKurdish ? 'کەمتر لە خولەکێک' : 'Under 1 minute' ?>
                            </span>
                        </div>
                        <div class="qz-progress-track">
                            <div class="qz-progress-fill" id="qzProgressFill" style="width: 10%"></div>
                        </div>
                    </div>

                    <div class="qz-questions" id="qzQuestions">
                        <?php foreach ($questions as $idx => $q): ?>
                            <fieldset class="qz-step <?= $idx === 0 ? 'is-active' : '' ?>" data-step="<?= $idx ?>">
                                <legend class="qz-question-text">
                                    <?= htmlspecialchars($isKurdish ? $q['ku'] : $q['en'], ENT_QUOTES, 'UTF-8') ?>
                                </legend>

                                <div class="qz-scale" role="radiogroup">
                                    <?php foreach ($scaleLabels as $val => $label): ?>
                                        <label class="qz-option">
                                            <input type="radio"
                                                   name="q[<?= (int)$q['id'] ?>]"
                                                   value="<?= (int)$val ?>"
                                                   required>
                                            <span class="qz-option-num"><?= (int)$val ?></span>
                                            <span class="qz-option-label"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>
                        <?php endforeach; ?>
                    </div>

                    <div class="qz-nav">
                        <button type="button" class="qz-btn qz-btn-light" id="qzPrev" disabled>
                            <i data-lucide="arrow-left"></i>
                            <span><?= $isKurdish ? 'پێشوو' : 'Back' ?></span>
                        </button>

                        <button type="button" class="qz-btn qz-btn-primary" id="qzNext">
                            <span><?= $isKurdish ? 'دواتر' : 'Next' ?></span>
                            <i data-lucide="arrow-right"></i>
                        </button>

                        <button type="submit" class="qz-btn qz-btn-primary" id="qzSubmit" hidden>
                            <i data-lucide="sparkles"></i>
                            <span><?= $isKurdish ? 'بینینی ئەنجامەکان' : 'See my matches' ?></span>
                        </button>
                    </div>
                </form>

            <?php endif; ?>

        </div>
    </section>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Results page: toggle remaining majors
    var toggleBtn = document.getElementById('qzToggleMore');
    var moreList  = document.getElementById('qzMoreList');
    if (toggleBtn && moreList) {
        toggleBtn.addEventListener('click', function () {
            var expanded = toggleBtn.getAttribute('aria-expanded') === 'true';
            moreList.hidden = expanded;
            toggleBtn.setAttribute('aria-expanded', String(!expanded));
            toggleBtn.classList.toggle('is-open', !expanded);
        });
    }

    // Quiz stepper
    var form = document.getElementById('qzForm');
    if (!form) return;

    var steps    = Array.from(form.querySelectorAll('.qz-step'));
    var prevBtn  = document.getElementById('qzPrev');
    var nextBtn  = document.getElementById('qzNext');
    var submitEl = document.getElementById('qzSubmit');
    var stepText = document.getElementById('qzStepText');
    var fill     = document.getElementById('qzProgressFill');
    var isKu     = <?= $isKurdish ? 'true' : 'false' ?>;
    var current  = 0;

    function renderStep() {
        steps.forEach(function (el, idx) {
            el.classList.toggle('is-active', idx === current);
        });
        var num   = current + 1;
        var total = steps.length;
        stepText.textContent = isKu
            ? 'پرسیاری ' + num + ' لە ' + total
            : 'Question ' + num + ' of ' + total;
        fill.style.width = ((num / total) * 100) + '%';

        prevBtn.disabled = current === 0;
        var isLast = current === total - 1;
        nextBtn.hidden  = isLast;
        submitEl.hidden = !isLast;
    }

    function currentAnswered() {
        return !!steps[current].querySelector('input[type="radio"]:checked');
    }

    steps.forEach(function (step, idx) {
        step.querySelectorAll('input[type="radio"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (idx < steps.length - 1) {
                    setTimeout(function () {
                        if (current === idx) {
                            current++;
                            renderStep();
                        }
                    }, 220);
                }
            });
        });
    });

    prevBtn.addEventListener('click', function () {
        if (current > 0) {
            current--;
            renderStep();
        }
    });

    nextBtn.addEventListener('click', function () {
        if (!currentAnswered()) {
            steps[current].classList.add('qz-shake');
            setTimeout(function () { steps[current].classList.remove('qz-shake'); }, 350);
            return;
        }
        if (current < steps.length - 1) {
            current++;
            renderStep();
        }
    });

    renderStep();
});
</script>

<?php include 'includes/footer.php'; ?>
</body>
</html>
