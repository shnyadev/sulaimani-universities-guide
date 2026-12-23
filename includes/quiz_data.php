<?php
// =====================================================================
// MAJOR-MATCHING QUIZ DEMO — DATA & SCORING ENGINE
// Self-contained prototype (no database tables required yet).
// Implements the weighted-scoring algorithm from the project spec:
//   - 10 traits, 10 quick statements (1–5 scale)
//   - Relative normalization + even-answers check
//   - Match percentages + "Because..." strength & caution reasons
// =====================================================================

function getQuizTraits(): array
{
    return [
        'logic' => [
            'en'          => 'Problem-solving & logic',
            'ku'          => 'چارەسەرکردنی کێشە و لۆژیک',
            'strength_en' => 'You enjoy solving problems and thinking logically',
            'strength_ku' => 'حەزت لە چارەسەرکردنی کێشە و بیرکردنەوەی لۆژیکییە',
            'caution_en'  => 'analytical problem-solving and logic',
            'caution_ku'  => 'بیرکردنەوەی لۆژیکی و چارەسەرکردنی کێشە',
        ],
        'math' => [
            'en'          => 'Numbers & math',
            'ku'          => 'ژمارە و بیرکاری',
            'strength_en' => 'You are comfortable working with numbers and calculations',
            'strength_ku' => 'ئاسوودەیت لە کارکردن لەگەڵ ژمارە و حساباتدا',
            'caution_en'  => 'mathematics and calculations',
            'caution_ku'  => 'بیرکاری و حسابات',
        ],
        'tech' => [
            'en'          => 'Technology & computers',
            'ku'          => 'تەکنەلۆژیا و کۆمپیوتەر',
            'strength_en' => 'You like working with computers, software, and technology',
            'strength_ku' => 'حەزت لە کارکردن لەگەڵ کۆمپیوتەر و تەکنەلۆژیایە',
            'caution_en'  => 'working closely with computers and technology',
            'caution_ku'  => 'کارکردنی بەردەوام لەگەڵ کۆمپیوتەر و تەکنەلۆژیا',
        ],
        'building' => [
            'en'          => 'Hands-on building',
            'ku'          => 'کاری دەستی و دروستکردن',
            'strength_en' => 'You enjoy hands-on work, building, and seeing real-world results',
            'strength_ku' => 'حەزت لە کاری پراکتیکی و دروستکردنی شتەکانە',
            'caution_en'  => 'hands-on practical and technical work',
            'caution_ku'  => 'کاری پراکتیکی و تەکنیکی',
        ],
        'biology' => [
            'en'          => 'Health & life sciences',
            'ku'          => 'تەندروستی و زانستە زیندووەکان',
            'strength_en' => 'You are interested in biology, health, and how the human body works',
            'strength_ku' => 'ئارەزووت بۆ زیندەزانی و تەندروستی و لەشی مرۆڤ هەیە',
            'caution_en'  => 'biology and medical sciences',
            'caution_ku'  => 'زیندەزانی و زانستە پزیشکییەکان',
        ],
        'helping' => [
            'en'          => 'Caring & helping people',
            'ku'          => 'یارمەتیدان و خزمەتکردنی خەڵک',
            'strength_en' => 'You care deeply about helping and supporting other people',
            'strength_ku' => 'گرنگییەکی زۆر بە یارمەتیدان و خزمەتکردنی خەڵک دەدەیت',
            'caution_en'  => 'direct daily care and helping people',
            'caution_ku'  => 'چاودێریکردن و یارمەتیدانی ڕاستەوخۆی خەڵک',
        ],
        'communication' => [
            'en'          => 'Communication & languages',
            'ku'          => 'پەیوەندی و زمانەکان',
            'strength_en' => 'You enjoy speaking, writing, debating, and explaining ideas',
            'strength_ku' => 'حەزت لە قسەکردن، نووسین، زمانەکان و ڕوونکردنەوەی بیرۆکەکانە',
            'caution_en'  => 'strong reading, writing, and speaking skills',
            'caution_ku'  => 'توانای بەهێزی قسەکردن و نووسین و خوێندنەوە',
        ],
        'creativity' => [
            'en'          => 'Design & creativity',
            'ku'          => 'دیزاین و داهێنان',
            'strength_en' => 'You enjoy designing, imagining new ideas, and visual creativity',
            'strength_ku' => 'حەزت لە دیزاین، هونەر و داهێنانی بیرۆکەی نوێیە',
            'caution_en'  => 'visual design and creative thinking',
            'caution_ku'  => 'دیزاین و بیرکردنەوەی داهێنەرانە',
        ],
        'business' => [
            'en'          => 'Leadership & business',
            'ku'          => 'سەرکردایەتی و بازرگانی',
            'strength_en' => 'You like leading teams, organizing projects, and understanding business',
            'strength_ku' => 'حەزت لە سەرکردایەتی، ڕێکخستنی پڕۆژە و کاروباری بازرگانییە',
            'caution_en'  => 'management, planning, and business strategy',
            'caution_ku'  => 'بەڕێوەبردن، پلاندانان و بازرگانی',
        ],
        'research' => [
            'en'          => 'Curiosity & research',
            'ku'          => 'کۆڵینەوە و توێژینەوە',
            'strength_en' => 'You are curious and enjoy reading deeply to understand how things work',
            'strength_ku' => 'کونجکۆڵیت و حەزت لە خوێندنەوە و توێژینەوەیە بۆ تێگەیشتن لە شتەکان',
            'caution_en'  => 'deep reading, studying, and research',
            'caution_ku'  => 'خوێندنەوەی قووڵ و توێژینەوە',
        ],
    ];
}

// 10 quick, mixed-order statements (each maps to 1 primary trait + optional secondary trait)
function getQuizQuestions(): array
{
    return [
        [
            'id'     => 1,
            'en'     => 'I enjoy solving puzzles, riddles, or step-by-step logic problems.',
            'ku'     => 'حەزم لە چارەسەرکردنی مەتەڵ و کێشە لۆژیکییەکانە هەنگاو بە هەنگاو.',
            'traits' => ['logic' => 3],
        ],
        [
            'id'     => 2,
            'en'     => 'I am interested in how the human body works and how illnesses are treated.',
            'ku'     => 'ئارەزووم هەیە بزانم لەشی مرۆڤ چۆن کاردەکات و نەخۆشییەکان چۆن چارەسەر دەکرێن.',
            'traits' => ['biology' => 3, 'research' => 1],
        ],
        [
            'id'     => 3,
            'en'     => 'I enjoy sketching, designing visuals, or coming up with creative ideas.',
            'ku'     => 'حەزم لە وێنەکێشان، دیزاینکردن یان داهێنانی بیرۆکەی نوێیە.',
            'traits' => ['creativity' => 3],
        ],
        [
            'id'     => 4,
            'en'     => 'I feel comfortable working with numbers, formulas, and calculations.',
            'ku'     => 'ئاسوودەم لە کارکردن لەگەڵ ژمارە و هاوکێشە و حساباتدا.',
            'traits' => ['math' => 3, 'logic' => 1],
        ],
        [
            'id'     => 5,
            'en'     => 'I get satisfaction from directly helping, caring for, and supporting people.',
            'ku'     => 'دڵخۆش دەبم کاتێک بە ڕاستەوخۆیی یارمەتی خەڵک دەدەم و گرنگییان پێدەدەم.',
            'traits' => ['helping' => 3],
        ],
        [
            'id'     => 6,
            'en'     => 'I enjoy exploring software, computers, apps, or electronic devices.',
            'ku'     => 'حەزم لە کارکردن لەگەڵ کۆمپیوتەر، بەرنامەسازی و ئامێرە ئەلیکترۆنییەکانە.',
            'traits' => ['tech' => 3, 'logic' => 1],
        ],
        [
            'id'     => 7,
            'en'     => 'I like leading a group, organizing tasks, or thinking about how businesses grow.',
            'ku'     => 'حەزم لە سەرکردایەتیکردنی گرووپ، ڕێکخستنی کارەکان و بیرکردنەوە لە گەشەی بازرگانییە.',
            'traits' => ['business' => 3, 'communication' => 1],
        ],
        [
            'id'     => 8,
            'en'     => 'I prefer hands-on work where I can build, fix, or create real physical things.',
            'ku'     => 'حەزم لە کاری پراکتیکییە کە تێیدا شتەکان دروست بکەم یان چاکیان بکەمەوە.',
            'traits' => ['building' => 3],
        ],
        [
            'id'     => 9,
            'en'     => 'I enjoy writing, presenting ideas, learning languages, or persuading others.',
            'ku'     => 'حەزم لە نووسین، پێشکەشکردنی بیرۆکە، فێربوونی زمان و گفتوگۆکردنە.',
            'traits' => ['communication' => 3],
        ],
        [
            'id'     => 10,
            'en'     => 'I like reading deeply and investigating why things happen the way they do.',
            'ku'     => 'حەزم لە خوێندنەوەی قووڵ و کۆڵینەوەیە بۆ ئەوەی بزانم شتەکان بۆچی بەم شێوەیە ڕوودەدەن.',
            'traits' => ['research' => 3, 'logic' => 1],
        ],
    ];
}

// Sample major profiles (0–5 importance weights per trait)
function getQuizMajorProfiles(): array
{
    return [
        [
            'name_en'     => 'Computer Engineering',
            'name_ku'     => 'ئەندازیاری کۆمپیوتەر',
            'search_term' => 'Computer',
            'desc_en'     => 'Design hardware, software, and smart systems that power modern technology.',
            'desc_ku'     => 'دیزاینکردنی هاردوێر، سۆفتوێر و سیستەمە زیرەکەکانی تەکنەلۆژیای سەردەم.',
            'weights'     => ['logic' => 5, 'math' => 5, 'tech' => 5, 'building' => 3, 'creativity' => 2, 'research' => 2],
        ],
        [
            'name_en'     => 'Information Technology',
            'name_ku'     => 'تەکنەلۆژیای زانیاری (IT)',
            'search_term' => 'Information Technology',
            'desc_en'     => 'Build web apps, manage networks, and solve practical digital problems for organizations.',
            'desc_ku'     => 'دروستکردنی بەرنامە و وێبسایت، بەڕێوەبردنی تۆڕەکان و چارەسەرکردنی کێشە دیجیتاڵییەکان.',
            'weights'     => ['tech' => 5, 'logic' => 4, 'math' => 3, 'communication' => 3, 'business' => 2, 'building' => 2],
        ],
        [
            'name_en'     => 'Medicine',
            'name_ku'     => 'پزیشکی گشتی',
            'search_term' => 'Medicine',
            'desc_en'     => 'Diagnose, treat, and prevent diseases while caring directly for patients.',
            'desc_ku'     => 'دەستنیشانکردن و چارەسەرکردنی نەخۆشییەکان و گرنگیدانی ڕاستەوخۆ بە نەخۆشەکان.',
            'weights'     => ['biology' => 5, 'helping' => 5, 'research' => 4, 'logic' => 4, 'communication' => 3],
        ],
        [
            'name_en'     => 'Pharmacy',
            'name_ku'     => 'دەرمانسازی',
            'search_term' => 'Pharmacy',
            'desc_en'     => 'Study medicines, chemistry, and patient health to ensure safe and effective treatment.',
            'desc_ku'     => 'خوێندنی دەرمان، کیمیا و تەندروستی بۆ دڵنیابوون لە چارەسەری سەلامەت و کاریگەر.',
            'weights'     => ['biology' => 5, 'research' => 4, 'math' => 3, 'helping' => 4, 'logic' => 3],
        ],
        [
            'name_en'     => 'Civil Engineering',
            'name_ku'     => 'ئەندازیاری شارستانی',
            'search_term' => 'Civil',
            'desc_en'     => 'Plan, design, and build bridges, roads, and buildings that shape cities.',
            'desc_ku'     => 'پلاندانان، دیزاین و دروستکردنی باڵەخانە و پرد و ڕێگاوبانەکان.',
            'weights'     => ['math' => 5, 'building' => 5, 'logic' => 4, 'creativity' => 2, 'business' => 2],
        ],
        [
            'name_en'     => 'Architecture',
            'name_ku'     => 'ئەندازیاری تەلارسازی',
            'search_term' => 'Architecture',
            'desc_en'     => 'Combine art, space, and engineering to design functional and inspiring buildings.',
            'desc_ku'     => 'تێکەڵکردنی هونەر و ئەندازیاری بۆ دیزاینکردنی باڵەخانەی جوان و گونجاو.',
            'weights'     => ['creativity' => 5, 'building' => 4, 'math' => 3, 'communication' => 3, 'logic' => 3],
        ],
        [
            'name_en'     => 'Business Administration',
            'name_ku'     => 'کارگێڕی کار',
            'search_term' => 'Business',
            'desc_en'     => 'Lead teams, manage finances, and build strategies to grow companies and startups.',
            'desc_ku'     => 'سەرکردایەتیکردنی تیمەکان، بەڕێوەبردنی دارایی و پلاندانان بۆ گەشەپێدانی کۆمپانیاکان.',
            'weights'     => ['business' => 5, 'communication' => 4, 'math' => 3, 'logic' => 3, 'creativity' => 2],
        ],
        [
            'name_en'     => 'Law',
            'name_ku'     => 'یاسا',
            'search_term' => 'Law',
            'desc_en'     => 'Interpret legal systems, defend rights, and build persuasive logical arguments.',
            'desc_ku'     => 'تێگەیشتن لە یاسا، بەرگریکردن لە مافەکان و بنیاتنانی بەڵگەی لۆژیکی.',
            'weights'     => ['communication' => 5, 'research' => 5, 'logic' => 4, 'helping' => 3, 'business' => 2],
        ],
        [
            'name_en'     => 'Nursing',
            'name_ku'     => 'پەرستاری',
            'search_term' => 'Nursing',
            'desc_en'     => 'Provide compassionate, hands-on clinical care to patients and families every day.',
            'desc_ku'     => 'پێشکەشکردنی چاودێری تەندروستی و یارمەتیدانی ڕاستەوخۆی نەخۆشەکان.',
            'weights'     => ['helping' => 5, 'biology' => 4, 'communication' => 4, 'building' => 2, 'research' => 2],
        ],
        [
            'name_en'     => 'English Literature & Languages',
            'name_ku'     => 'زمانی ئینگلیزی و ئەدەبیات',
            'search_term' => 'English',
            'desc_en'     => 'Master communication, translation, teaching, and critical reading across cultures.',
            'desc_ku'     => 'شارەزابوون لە زمان، وەرگێڕان، وانەوتنەوە و خوێندنەوەی ئەدەبی و کولتووری.',
            'weights'     => ['communication' => 5, 'creativity' => 4, 'research' => 4, 'helping' => 2],
        ],
    ];
}

/**
 * Computes raw (0..1) and normalized (0..1) trait scores from answers [questionId => 1..5].
 * Returns ['raw' => [...], 'norm' => [...], 'isEven' => bool].
 */
function calculateQuizTraitScores(array $answers): array
{
    $traits    = getQuizTraits();
    $questions = getQuizQuestions();

    $rawSum    = array_fill_keys(array_keys($traits), 0.0);
    $weightSum = array_fill_keys(array_keys($traits), 0.0);

    foreach ($questions as $q) {
        $ans = (int)($answers[$q['id']] ?? 3);
        foreach ($q['traits'] as $traitCode => $weight) {
            $rawSum[$traitCode]    += ($ans - 1) * $weight;
            $weightSum[$traitCode] += $weight;
        }
    }

    $raw = [];
    foreach ($traits as $code => $_) {
        $raw[$code] = $weightSum[$code] > 0
            ? $rawSum[$code] / (4.0 * $weightSum[$code])
            : 0.5;
    }

    $minScore = min($raw);
    $maxScore = max($raw);
    $spread   = $maxScore - $minScore;
    $isEven   = $spread < 0.10;

    $norm = [];
    foreach ($raw as $code => $score) {
        $norm[$code] = $isEven ? $score : ($score - $minScore) / $spread;
    }

    return [
        'raw'    => $raw,
        'norm'   => $norm,
        'isEven' => $isEven,
    ];
}

/**
 * Ranks all major profiles by match percentage and attaches strength + caution reasons.
 */
function calculateQuizMatches(array $answers, bool $isKurdish = false): array
{
    $traits   = getQuizTraits();
    $profiles = getQuizMajorProfiles();
    $scored   = calculateQuizTraitScores($answers);
    $norm     = $scored['norm'];

    $results = [];

    foreach ($profiles as $profile) {
        $weightedSum = 0.0;
        $totalWeight = 0.0;

        $strengthCandidates = [];
        $cautionCandidates  = [];

        foreach ($profile['weights'] as $code => $weight) {
            if ($weight <= 0 || !isset($norm[$code])) {
                continue;
            }
            $studentScore = $norm[$code];
            $weightedSum += $weight * $studentScore;
            $totalWeight += $weight;

            if ($studentScore >= 0.60) {
                $strengthCandidates[] = [
                    'code'         => $code,
                    'contribution' => $weight * $studentScore,
                    'text'         => $isKurdish ? $traits[$code]['strength_ku'] : $traits[$code]['strength_en'],
                ];
            } elseif ($studentScore < 0.40 && $weight >= 3) {
                $cautionCandidates[] = [
                    'code'   => $code,
                    'weight' => $weight,
                    'text'   => $isKurdish ? $traits[$code]['caution_ku'] : $traits[$code]['caution_en'],
                ];
            }
        }

        usort($strengthCandidates, fn($a, $b) => $b['contribution'] <=> $a['contribution']);
        usort($cautionCandidates, fn($a, $b) => $b['weight'] <=> $a['weight']);

        $matchPercent = $totalWeight > 0 ? (int)round(($weightedSum / $totalWeight) * 100) : 0;
        $matchPercent = max(0, min(100, $matchPercent));

        $results[] = [
            'name'        => $isKurdish ? $profile['name_ku'] : $profile['name_en'],
            'description' => $isKurdish ? $profile['desc_ku'] : $profile['desc_en'],
            'search_term' => $profile['search_term'],
            'percent'     => $matchPercent,
            'strengths'   => array_slice(array_column($strengthCandidates, 'text'), 0, 3),
            'caution'     => $cautionCandidates[0]['text'] ?? null,
        ];
    }

    usort($results, fn($a, $b) => $b['percent'] <=> $a['percent']);

    return [
        'matches' => $results,
        'isEven'  => $scored['isEven'],
    ];
}
