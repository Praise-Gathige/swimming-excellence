<?php
session_start();

$strokes = [
    ['name' => 'Freestyle', 'subtitle' => 'Front Crawl', 'highlight' => 'Fastest stroke', 'detail' => 'Used in 6 Olympic distances from 50m to 1500m.', 'record' => '50m WR: 20.91s (César Cielo)', 'tip' => 'Rotate your hips and keep a high elbow catch.', 'icon' => '🏊‍♂️'],
    ['name' => 'Backstroke', 'subtitle' => 'Back-facing race', 'highlight' => 'Unique start in the water', 'detail' => 'Swim on your back with a strong, steady kick.', 'record' => '100m WR: 51.60s (Thomas Ceccon)', 'tip' => 'Enter pinky-first and keep hips high.', 'icon' => '🏊‍♂️'],
    ['name' => 'Breaststroke', 'subtitle' => 'Powerful glide', 'highlight' => 'Most technical stroke', 'detail' => 'Perfect timing of kick, pull, breathe, glide.', 'record' => '100m WR: 56.88s (Ilya Shymanovich)', 'tip' => 'Focus on a strong streamline after every glide.', 'icon' => '🏊‍♀️'],
    ['name' => 'Butterfly', 'subtitle' => 'Dolphin rhythm', 'highlight' => 'Most demanding stroke', 'detail' => 'Two-arm pull and dolphin kick create the fly wave.', 'record' => '100m WR: 49.45s (Caeleb Dressel)', 'tip' => 'Keep your core tight and kick from the hips.', 'icon' => '🏊‍♂️']
];

$legends = [
    ['name' => 'Michael Phelps', 'desc' => '28 Olympic gold medals, 23 world records.', 'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRFLla1jugbJ9hSc7eNx4-ST32m2R48OSz5DQ&s'],
    ['name' => 'Katie Ledecky', 'desc' => 'Distance queen with 15 Olympic medals.', 'img' => 'https://img.olympics.com/images/image/private/t_1-1_300/f_auto/primary/hyxt20b6mgrfrkm2tc3y'],
    ['name' => 'Ian Thorpe', 'desc' => 'The "Thorpedo" dominated 200m and 400m freestyle.', 'img' => 'https://img.olympics.com/images/image/private/t_1-1_300/f_auto/primary/edd3ahvkz2xc6tnqbdig'],
    ['name' => 'Florent Manaudou', 'desc' => '2012 Olympic 50m freestyle gold medalist.', 'img' => 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR_D1081eOUnFz5iMIXher3eYCCUn23A4z-zg&s']
];

$timeline = [
    ['year' => '1896', 'event' => 'Athens Olympics introduces swimming'],
    ['year' => '1908', 'event' => 'Women compete in Olympic swimming'],
    ['year' => '1972', 'event' => 'Mark Spitz wins 7 gold medals'],
    ['year' => '2008', 'event' => 'Michael Phelps wins 8 golds in Beijing']
];

$records = [
    ['stroke' => 'Freestyle', 'dist' => '100m', 'time' => '46.86s', 'holder' => 'David Popovici'],
    ['stroke' => 'Backstroke', 'dist' => '100m', 'time' => '51.60s', 'holder' => 'Thomas Ceccon'],
    ['stroke' => 'Breaststroke', 'dist' => '100m', 'time' => '56.88s', 'holder' => 'Ilya Shymanovich'],
    ['stroke' => 'Butterfly', 'dist' => '100m', 'time' => '49.45s', 'holder' => 'Caeleb Dressel']
];

$tips = [
    'Drill your stroke every practice.',
    'Build strong core and hip mobility.',
    'Practice bilateral breathing for balance.',
    'Stay consistent with your training schedule.'
];

$dailyTip = $tips[abs(crc32(date('Y-m-d'))) % count($tips)];

$pbMessage = '';
$formData = ['stroke' => '', 'distance' => '', 'time' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['stroke'] = trim($_POST['stroke'] ?? '');
    $formData['distance'] = trim($_POST['distance'] ?? '');
    $formData['time'] = trim($_POST['time'] ?? '');

    if ($formData['stroke'] && $formData['distance'] && $formData['time']) {
        $isOverwrite = isset($_SESSION['personal_best']);
        $_SESSION['personal_best'] = [
            'stroke' => htmlspecialchars($formData['stroke']),
            'distance' => htmlspecialchars($formData['distance']),
            'time' => htmlspecialchars($formData['time']),
            'date' => date('Y-m-d')
        ];
        $pbMessage = $isOverwrite ? '✅ Updated!' : '🎉 Recorded!';
        $formData = ['stroke' => '', 'distance' => '', 'time' => ''];
    } else {
        $pbMessage = '⚠️ Please fill in all fields.';
    }
}

$personalBest = $_SESSION['personal_best'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Swimming Excellence</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- TODO: Maybe add a search feature later -->
    
    <nav class="top-nav">
        <div class="nav-brand">🏊 Swimming Excellence</div>
        <ul class="nav-links">
            <li><a href="#home">Home</a></li>
            <li><a href="#strokes">Strokes</a></li>
            <li><a href="#legends">Legends</a></li>
            <li><a href="#records">Records</a></li>
            <li><a href="#history">History</a></li>
            <li><a href="#tips">Tips</a></li>
            <li><a href="#personal">Personal Best</a></li>
        </ul>
    </nav>

    <header id="home" class="hero">
        <div class="hero-copy">
            <p class="eyebrow">Swim Smarter, Train Stronger</p>
            <h1>Master the Sport of Swimming</h1>
            <p>Discover the history, legends, world records, and training tips that make great swimmers great.</p>
            <div class="hero-counters">
                <div><strong><?php echo count($strokes); ?></strong><span>Competition strokes</span></div>
                <div><strong>23</strong><span>Olympic events</span></div>
                <div><strong>~49s</strong><span>Fastest 100m fly</span></div>
            </div>
            <a class="primary-btn" href="#strokes">Explore Strokes →</a>
        </div>
    </header>

    <section id="strokes" class="section-section">
        <div class="section-header">
            <h2>Competition Strokes</h2>
            <p>Master the four competitive swimming strokes used in Olympic racing.</p>
        </div>
        <div class="grid strokes-grid">
            <?php foreach ($strokes as $s): ?>
            <article class="stroke-card reveal">
                <div class="stroke-header">
                    <span class="stroke-icon"><?php echo $s['icon']; ?></span>
                    <div>
                        <h3><?php echo $s['name']; ?></h3>
                        <p class="stroke-subtitle"><?php echo $s['subtitle']; ?></p>
                    </div>
                </div>
                <div class="stroke-highlight"><strong>✨ <?php echo $s['highlight']; ?></strong></div>
                <p class="stroke-detail"><?php echo $s['detail']; ?></p>
                <div class="stroke-record">
                    <span class="record-label">World Record:</span>
                    <span><?php echo $s['record']; ?></span>
                </div>
                <div class="stroke-tip">
                    <span class="tip-label">💡 Pro Tip:</span>
                    <span><?php echo $s['tip']; ?></span>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="about" class="section-section">
        <div class="section-header">
            <h2>Why Swimming Matters</h2>
        </div>
        <div class="about-grid grid">
            <article class="tip-card reveal"><h3>🏋️ Full Body</h3><p>Water resistance targets every muscle group.</p></article>
            <article class="tip-card reveal"><h3>🎯 Low Impact</h3><p>Easy on joints, great for recovery.</p></article>
        </div>
    </section>

    <section id="legends" class="section-section">
        <div class="section-header">
            <h2>Legends of the Sport</h2>
            <p>Swimmers who rewrote history.</p>
        </div>
        <div class="grid cards-grid">
            <?php foreach ($legends as $l): ?>
            <article class="card legend-card reveal">
                <img src="<?php echo $l['img']; ?>" alt="<?php echo $l['name']; ?>" loading="lazy">
                <div class="card-body">
                    <h3><?php echo $l['name']; ?></h3>
                    <p><?php echo $l['desc']; ?></p>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="records" class="section-section">
        <div class="section-header">
            <h2>World Records</h2>
            <p>Current marks in swimming.</p>
        </div>
        <div class="grid record-grid">
            <?php foreach ($records as $r): ?>
            <article class="record-card reveal">
                <p class="record-stroke"><?php echo $r['stroke']; ?></p>
                <h3><?php echo $r['dist']; ?></h3>
                <p class="record-time"><strong><?php echo $r['time']; ?></strong></p>
                <p class="record-holder"><?php echo $r['holder']; ?></p>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="history" class="section-section">
        <div class="timeline-wrapper">
            <div class="section-header">
                <h2>Swimming History</h2>
                <p>Key moments in the sport.</p>
            </div>
            <div class="timeline">
                <?php foreach ($timeline as $t): ?>
                <div class="timeline-item reveal">
                    <span class="timeline-year"><?php echo $t['year']; ?></span>
                    <p><?php echo $t['event']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="tips" class="section-section">
        <div class="section-header">
            <h2>Training Tips</h2>
            <div class="daily-tip">
                <h3>📅 Daily Tip</h3>
                <p><?php echo $dailyTip; ?></p>
            </div>
        </div>
        <div class="grid tips-grid">
            <?php foreach ($tips as $tip): ?>
            <article class="tip-card reveal"><h3>💪 Tip</h3><p><?php echo $tip; ?></p></article>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="personal" class="section-section personal-section">
        <div class="challenge-panel reveal">
            <h2>Track Your Personal Best</h2>
            <?php if ($pbMessage): ?><div class="notice"><?php echo $pbMessage; ?></div><?php endif; ?>
            <form method="post" class="challenge-form">
                <label><span>Stroke</span>
                    <select name="stroke" required>
                        <option value="">Select</option>
                        <?php foreach ($strokes as $s): ?>
                        <option value="<?php echo $s['name']; ?>" <?php echo $formData['stroke'] === $s['name'] ? 'selected' : ''; ?>><?php echo $s['name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label><span>Distance</span><input type="text" name="distance" placeholder="e.g., 100m" value="<?php echo $formData['distance']; ?>" required></label>
                <label><span>Time (e.g., 1:30 for min:sec or 90 for sec)</span><input type="text" name="time" placeholder="1:05" value="<?php echo $formData['time']; ?>" required></label>                <button type="submit" class="primary-btn"><?php echo $personalBest ? 'Update' : 'Record'; ?></button>
            </form>
            <?php if ($personalBest): ?>
                <div class="pb-display">
                    <h3>🏆 Your PB</h3>
                    <p><strong><?php echo $personalBest['stroke']; ?> - <?php echo $personalBest['distance']; ?>:</strong> <?php echo $personalBest['time']; ?></p>
                </div>
            <?php endif; ?>
        </div>
        <aside class="challenge-sidebar reveal">
            <div class="pace-calculator">
                <h4>📊 Pace Calculator</h4>
                <label>Time (min:sec)<input type="text" id="calc-time" placeholder="e.g., 2:30"></label>
                <label>Distance (m)<input type="number" id="calc-distance" placeholder="e.g., 400"></label>
                <button id="calc-btn" class="primary-btn">Calculate</button>
                <p id="pace-result"></p>
            </div>
        </aside>
    </section>

    <footer class="footer">
        <p>© <?php echo date('Y'); ?> Swimming Excellence</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>