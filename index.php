<?php
// بيانات تجريبية مؤقتة لأن قاعدة البيانات فارغة حالياً
$programmes = [
    ['heure' => '09:00 - 09:30', 'titre' => 'استقبال الضيوف والافتتاح الرسمي', 'intervenant' => 'اللجنة التنظيمية'],
    ['heure' => '09:30 - 10:00', 'titre' => 'الكلمات الافتتاحية للهيئة الرسمية', 'intervenant' => 'مدير الجامعة وعميد الكلية'],
    ['heure' => '10:00 - 10:45', 'titre' => 'المداخلة الأولى: الإعلام الصحي والتوعية المجتمعية', 'intervenant' => 'رئيسة المداخلة 1'],
    ['heure' => '10:45 - 11:30', 'titre' => 'المداخلة الثانية: المرافقة النفسية والوقاية الصحية', 'intervenant' => 'رئيسة المداخلة 2'],
    ['heure' => '11:30 - 12:00', 'titre' => 'فقرة الإهداءات وعرض الإصدارات العلمية', 'intervenant' => 'الأساتذة المشاركون'],
    ['heure' => '12:00 - 12:30', 'titre' => 'فقرة الإشهادات والتكريمات والاختتام', 'intervenant' => 'الهيئة المنظمة']
];

$officiels = [
    ['nom' => 'السيد مدير الجامعة', 'role_titre' => 'مدير جامعة الجيلالي اليابس', 'sujet_intervention' => '', 'photo' => 'recteur.jpg'],
    ['nom' => 'السيد عميد الكلية', 'role_titre' => 'عميد كلية العلوم الإنسانية والاجتماعية', 'sujet_intervention' => '', 'photo' => 'doyen.jpg'],
    ['nom' => 'الدكتورة المنسقة', 'role_titre' => 'منسقة التظاهرة', 'sujet_intervention' => 'التنسيق والإشراف العام', 'photo' => 'coordinatrice.jpg']
];

$intervenants = [
    ['nom' => 'رئيسة المداخلة 1', 'role_titre' => 'المداخلة الأولى', 'sujet_intervention' => 'دور الإعلام في التوعية بسرطان الثدي والبروستات والسكري', 'photo' => 'int1.jpg'],
    ['nom' => 'رئيسة المداخلة 2', 'role_titre' => 'المداخلة الثانية', 'sujet_intervention' => 'الدعم النفسي والمرافقة العلاجية', 'photo' => 'int2.jpg']
];

$dedicaces = [
    ['nom_prof' => 'الأستاذ(ة) 1', 'titre_livre' => 'عنوان الكتاب المنشور الأول', 'description' => 'نبذة مختصرة حول الإصدار العلمي.', 'photo_prof' => 'prof1.jpg', 'photo_livre' => 'livre1.jpg'],
    ['nom_prof' => 'الأستاذ(ة) 2', 'titre_livre' => 'عنوان الكتاب المنشور الثاني', 'description' => 'نبذة مختصرة حول الإصدار العلمي.', 'photo_prof' => 'prof2.jpg', 'photo_livre' => 'livre2.jpg'],
    ['nom_prof' => 'الأستاذ(ة) 3', 'titre_livre' => 'عنوان الكتاب المنشور الثالث', 'description' => 'نبذة مختصرة حول الإصدار العلمي.', 'photo_prof' => 'prof3.jpg', 'photo_livre' => 'livre3.jpg']
];

$hommages = [
    [
        'nom_honore' => 'الشخص المُكَرَّم 1',
        'qualite_honore' => 'الصفة / المجال',
        'photo_honore' => 'h1.jpg',
        'nom_remettant' => 'الشخص الذي يُكَرِّم 1',
        'qualite_remettant' => 'الصفة / الهيئة',
        'photo_remettant' => 'r1.jpg'
    ],
    [
        'nom_honore' => 'الشخص المُكَرَّم 2',
        'qualite_honore' => 'الصفة / المجال',
        'photo_honore' => 'h2.jpg',
        'nom_remettant' => 'الشخص الذي يُكَرِّم 2',
        'qualite_remettant' => 'الصفة / الهيئة',
        'photo_remettant' => 'r2.jpg'
    ]
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>حدث 01 ديسمبر 2026</title>
    <style>
        :root {
            --white: #ffffff;
            --bg-light: #f8fafc;
            --blue-primary: #1e6091;
            --blue-soft: #e0f2fe;
            --pink-primary: #d81b60;
            --pink-soft: #fce4ec;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: rgba(255, 255, 255, 0.65);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            background: linear-gradient(135deg, var(--blue-soft) 0%, var(--white) 50%, var(--pink-soft) 100%);
            min-height: 100vh;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        .logos-header {
            background: var(--glass-bg);
            backdrop-filter: blur(12px);
            border-bottom: 2px solid var(--glass-border);
            padding: 12px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            flex-wrap: wrap;
            gap: 15px;
        }

        .logos-group { display: flex; align-items: center; gap: 22px; }
        .logo-box { display: flex; flex-direction: column; align-items: center; text-align: center; }
        .logo-box img { height: 65px; width: auto; object-fit: contain; transition: transform 0.3s; }
        .logo-box img:hover { transform: scale(1.06); }
        .logo-box span { font-size: 0.78rem; font-weight: 700; color: var(--blue-primary); margin-top: 4px; }

        .center-badge {
            background: linear-gradient(90deg, var(--blue-soft), var(--pink-soft));
            border: 1px solid rgba(216, 27, 96, 0.25);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 800;
            color: var(--pink-primary);
            font-size: 0.95rem;
        }

        .nav-tabs {
            display: flex;
            justify-content: center;
            gap: 12px;
            padding: 18px;
            flex-wrap: wrap;
        }

        .tab-btn {
            background: var(--white);
            border: 2px solid transparent;
            padding: 12px 24px;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 700;
            color: var(--text-dark);
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }

        .tab-btn:hover { transform: translateY(-2px); border-color: var(--blue-primary); }
        .tab-btn.active {
            background: linear-gradient(90deg, var(--blue-primary), var(--pink-primary));
            color: var(--white);
            box-shadow: 0 6px 18px rgba(216, 27, 96, 0.25);
        }

        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-card {
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            padding: 55px 35px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(30, 96, 145, 0.1);
            border: 1px solid var(--white);
            margin-top: 15px;
        }

        .event-date {
            display: inline-block;
            background: var(--pink-soft);
            color: var(--pink-primary);
            padding: 8px 22px;
            border-radius: 30px;
            font-weight: 800;
            font-size: 1.1rem;
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: 2.5rem;
            color: var(--blue-primary);
            margin-bottom: 15px;
            line-height: 1.4;
        }

        .hero-subtitle {
            font-size: 1.25rem;
            color: var(--text-muted);
            max-width: 820px;
            margin: 0 auto 28px;
            line-height: 1.7;
        }

        .ribbons-badges {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 38px;
            flex-wrap: wrap;
        }

        .badge-pink { background: var(--pink-soft); color: var(--pink-primary); padding: 10px 20px; border-radius: 12px; font-weight: bold; }
        .badge-blue { background: var(--blue-soft); color: var(--blue-primary); padding: 10px 20px; border-radius: 12px; font-weight: bold; }

        .cta-btn {
            background: linear-gradient(90deg, var(--blue-primary), var(--pink-primary));
            color: var(--white);
            border: none;
            padding: 16px 42px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 10px 25px rgba(30, 96, 145, 0.3);
            transition: transform 0.3s;
        }
        .cta-btn:hover { transform: scale(1.05); }

        .section-title {
            text-align: center;
            font-size: 2rem;
            color: var(--blue-primary);
            margin-bottom: 30px;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--blue-primary), var(--pink-primary));
            margin: 10px auto 0;
            border-radius: 2px;
        }

        .timeline { display: flex; flex-direction: column; gap: 15px; max-width: 900px; margin: 0 auto; }
        .timeline-item {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 25px;
            display: flex;
            align-items: center;
            gap: 25px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.04);
            border-right: 6px solid var(--blue-primary);
        }
        .timeline-item:nth-child(even) { border-right-color: var(--pink-primary); }
        .time-badge {
            background: var(--blue-soft);
            color: var(--blue-primary);
            font-weight: 800;
            padding: 10px 16px;
            border-radius: 12px;
            min-width: 140px;
            text-align: center;
        }
        .timeline-item:nth-child(even) .time-badge { background: var(--pink-soft); color: var(--pink-primary); }
        .prog-details h3 { font-size: 1.2rem; margin-bottom: 5px; color: var(--text-dark); }
        .prog-details p { color: var(--text-muted); font-weight: 600; }

        .sub-heading {
            font-size: 1.4rem;
            color: var(--pink-primary);
            margin: 25px 0 15px;
            border-right: 4px solid var(--pink-primary);
            padding-right: 12px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
        }
        .person-card {
            background: var(--white);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 8px 20px rgba(0,0,0,0.05);
            border-top: 5px solid var(--blue-primary);
            transition: transform 0.3s;
        }
        .person-card:hover { transform: translateY(-5px); }
        .person-card.speaker { border-top-color: var(--pink-primary); }
        .person-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--blue-soft);
            margin-bottom: 15px;
            background: #e2e8f0;
        }
        .speaker .person-img { border-color: var(--pink-soft); }
        .person-name { font-size: 1.25rem; font-weight: 800; color: var(--text-dark); margin-bottom: 5px; }
        .person-role { color: var(--blue-primary); font-weight: 700; font-size: 0.95rem; margin-bottom: 10px; }
        .speaker .person-role { color: var(--pink-primary); }
        .person-topic {
            background: var(--bg-light);
            padding: 10px;
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 600;
        }

        .book-card {
            background: var(--white);
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }
        .book-images { display: flex; align-items: center; justify-content: center; gap: 15px; margin-bottom: 15px; }
        .book-cover { width: 95px; height: 130px; object-fit: cover; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.15); background: #cbd5e1; }
        .book-title { font-size: 1.15rem; color: var(--pink-primary); font-weight: 800; margin: 8px 0; }

        .hommage-stage {
            background: var(--white);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.08);
            text-align: center;
        }
        .hommage-slide { display: none; }
        .hommage-slide.active { display: block; animation: fadeIn 0.4s ease; }

        .duo-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
            margin: 30px 0;
        }
        .duo-person { flex: 1; min-width: 250px; }
        .duo-img {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            object-fit: cover;
            border: 5px solid var(--pink-primary);
            margin-bottom: 15px;
            background: #e2e8f0;
        }
        .duo-person.remettant .duo-img { border-color: var(--blue-primary); }
        .duo-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .honore .duo-badge { background: var(--pink-soft); color: var(--pink-primary); }
        .remettant .duo-badge { background: var(--blue-soft); color: var(--blue-primary); }

        .hommage-medal { font-size: 3rem; }
        .slider-controls { display: flex; justify-content: center; gap: 20px; margin-top: 25px; }
        .nav-slide-btn {
            background: var(--blue-primary);
            color: var(--white);
            border: none;
            padding: 12px 28px;
            border-radius: 30px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
        }
        .nav-slide-btn:hover { background: var(--pink-primary); }
    </style>
</head>
<body>

    <header class="logos-header">
        <div class="logos-group">
            <div class="logo-box">
                <img src="logos/univ.png" alt="جامعة الجيلالي اليابس">
                <span>جامعة الجيلالي اليابس</span>
            </div>
            <div class="logo-box">
                <img src="logos/fac.png" alt="كلية العلوم الإنسانية">
                <span>كلية العلوم الإنسانية</span>
            </div>
        </div>

        <div class="center-badge">
            01 ديسمبر 2026
        </div>

        <div class="logos-group">
            <div class="logo-box">
                <img src="logos/sic.png" alt="نادي الإعلام والاتصال">
                <span>نادي الإعلام والاتصال</span>
            </div>
            <div class="logo-box">
                <img src="logos/psy.png" alt="نادي المساعدة النفسية">
                <span>نادي المساعدة النفسية</span>
            </div>
        </div>
    </header>

    <nav class="nav-tabs">
        <button class="tab-btn active" onclick="openTab('accueil', this)">الرئيسية</button>
        <button class="tab-btn" onclick="openTab('programme', this)">برنامج الحدث</button>
        <button class="tab-btn" onclick="openTab('intervenants', this)">الهيئة والمتدخلون</button>
        <button class="tab-btn" onclick="openTab('dedicaces', this)">فقرة الإهداءات</button>
        <button class="tab-btn" onclick="openTab('hommages', this)">فقرة الإشهادات والتكريم</button>
    </nav>

    <main class="container">

        <section id="accueil" class="tab-content active">
            <div class="hero-card">
                <span class="event-date">📅 01 ديسمبر 2026</span>
                <h1 class="hero-title">ملتقى: الإعلام، علم النفس والطب</h1>
                <p class="hero-subtitle">
                    حدث يجمع بين الإعلام، علم النفس، والطب بمناسبة التوعية بسرطان الثدي، سرطان البروستات، وداء السكري.
                </p>
                <div class="ribbons-badges">
                    <span class="badge-pink">🎀 سرطان الثدي</span>
                    <span class="badge-blue">🎗️ سرطان البروستات</span>
                    <span class="badge-blue">💧 داء السكري</span>
                </div>
                <button class="cta-btn" onclick="openTab('programme', document.querySelectorAll('.tab-btn')[1])">
                    برنامج الحدث ⬅
                </button>
            </div>
        </section>

        <section id="programme" class="tab-content">
            <h2 class="section-title">برنامج الحدث</h2>
            <div class="timeline">
                <?php foreach ($programmes as $prog): ?>
                    <div class="timeline-item">
                        <div class="time-badge"><?= htmlspecialchars($prog['heure']) ?></div>
                        <div class="prog-details">
                            <h3><?= htmlspecialchars($prog['titre']) ?></h3>
                            <?php if (!empty($prog['intervenant'])): ?>
                                <p>👤 <?= htmlspecialchars($prog['intervenant']) ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="intervenants" class="tab-content">
            <h2 class="section-title">الهيئة المؤطرة والمتدخلون</h2>

            <h3 class="sub-heading">الهيئة الرسمية والتنظيمية</h3>
            <div class="cards-grid">
                <?php foreach ($officiels as $off): ?>
                    <div class="person-card">
                        <img src="images/<?= htmlspecialchars($off['photo']) ?>" alt="<?= htmlspecialchars($off['nom']) ?>" class="person-img">
                        <div class="person-name"><?= htmlspecialchars($off['nom']) ?></div>
                        <div class="person-role"><?= htmlspecialchars($off['role_titre']) ?></div>
                        <?php if (!empty($off['sujet_intervention'])): ?>
                            <div class="person-topic"><?= htmlspecialchars($off['sujet_intervention']) ?></div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <h3 class="sub-heading">المتدخلون والمداخلات</h3>
            <div class="cards-grid">
                <?php foreach ($intervenants as $int): ?>
                    <div class="person-card speaker">
                        <img src="images/<?= htmlspecialchars($int['photo']) ?>" alt="<?= htmlspecialchars($int['nom']) ?>" class="person-img">
                        <div class="person-name"><?= htmlspecialchars($int['nom']) ?></div>
                        <div class="person-role"><?= htmlspecialchars($int['role_titre']) ?></div>
                        <div class="person-topic"><?= htmlspecialchars($int['sujet_intervention']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="dedicaces" class="tab-content">
            <h2 class="section-title">فقرة الإهداءات</h2>
            <div class="cards-grid">
                <?php foreach ($dedicaces as $ded): ?>
                    <div class="book-card">
                        <div class="book-images">
                            <img src="images/<?= htmlspecialchars($ded['photo_prof']) ?>" alt="الأستاذ" class="person-img" style="margin:0;">
                            <img src="images/<?= htmlspecialchars($ded['photo_livre']) ?>" alt="الكتاب" class="book-cover">
                        </div>
                        <div class="person-name"><?= htmlspecialchars($ded['nom_prof']) ?></div>
                        <div class="book-title"><?= htmlspecialchars($ded['titre_livre']) ?></div>
                        <p style="color: var(--text-muted); font-size: 0.95rem;"><?= htmlspecialchars($ded['description']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="hommages" class="tab-content">
            <h2 class="section-title">فقرة الإشهادات والتكريمات</h2>
            <div class="hommage-stage">
                <?php foreach ($hommages as $index => $hom): ?>
                    <div class="hommage-slide <?= $index === 0 ? 'active' : '' ?>">
                        <div class="duo-container">
                            <div class="duo-person honore">
                                <span class="duo-badge">المُكَرَّم(ة)</span><br>
                                <img src="images/<?= htmlspecialchars($hom['photo_honore']) ?>" alt="المكرم" class="duo-img">
                                <div class="person-name"><?= htmlspecialchars($hom['nom_honore']) ?></div>
                                <div class="person-role" style="color: var(--pink-primary);"><?= htmlspecialchars($hom['qualite_honore']) ?></div>
                            </div>

                            <div class="hommage-medal">🏆</div>

                            <div class="duo-person remettant">
                                <span class="duo-badge">يُسَلِّم التكريم</span><br>
                                <img src="images/<?= htmlspecialchars($hom['photo_remettant']) ?>" alt="المكرم" class="duo-img">
                                <div class="person-name"><?= htmlspecialchars($hom['nom_remettant']) ?></div>
                                <div class="person-role"><?= htmlspecialchars($hom['qualite_remettant']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="slider-controls">
                    <button class="nav-slide-btn" onclick="changeSlide(-1)">⬅ السابق</button>
                    <button class="nav-slide-btn" onclick="changeSlide(1)">التالي ➡</button>
                </div>
            </div>
        </section>

    </main>

    <script>
        function openTab(tabId, btnElement) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));

            document.getElementById(tabId).classList.add('active');
            if (btnElement) btnElement.classList.add('active');
        }

        let currentSlide = 0;
        const slides = document.querySelectorAll('.hommage-slide');

        function changeSlide(direction) {
            if (slides.length === 0) return;
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + direction + slides.length) % slides.length;
            slides[currentSlide].classList.add('active');
        }
    </script>
</body>
</html>