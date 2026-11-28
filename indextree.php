<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>صحتك أمل | شجرة التضامن 1/12/2026</title>
  <!-- Bootstrap 5 -->
  <link id="bootstrapCss" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!-- Google Fonts: Tajawal & Plus Jakarta Sans -->
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">
  <!-- QRCode.js -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <style>
    :root {
      --blue-main: #2563eb;
      --blue-soft: #dbeafe;
      --pink-main: #e11d74;
      --pink-soft: #fce7f3;
      --white-main: #ffffff;
      --slate-dark: #0f172a;
      --slate-muted: #475569;
    }

    * {
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      margin: 0;
      color: var(--slate-dark);
      font-family: 'Tajawal', 'Plus Jakarta Sans', sans-serif;
      background:
        radial-gradient(circle at 12% 15%, rgba(37, 99, 235, 0.16) 0%, transparent 40%),
        radial-gradient(circle at 88% 18%, rgba(225, 29, 116, 0.16) 0%, transparent 40%),
        radial-gradient(circle at 50% 85%, rgba(255, 255, 255, 0.95) 0%, transparent 55%),
        linear-gradient(135deg, #f0f7ff 0%, #ffffff 48%, #fff1f7 100%);
      overflow-x: hidden;
    }

    html[lang="en"] body {
      font-family: 'Plus Jakarta Sans', 'Tajawal', sans-serif;
    }

    /* Frosted Glassmorphism Panels */
    .glass-card {
      background: rgba(255, 255, 255, 0.72);
      backdrop-filter: blur(22px) saturate(140%);
      -webkit-backdrop-filter: blur(22px) saturate(140%);
      border: 1.5px solid rgba(255, 255, 255, 0.92);
      border-radius: 28px;
      box-shadow:
        0 18px 40px rgba(15, 23, 42, 0.06),
        inset 0 1px 0 rgba(255, 255, 255, 1);
    }

    .glass-pill {
      background: rgba(255, 255, 255, 0.85);
      border: 1px solid rgba(255, 255, 255, 1);
      border-radius: 50px;
      box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
    }

    /* Top Action Buttons */
    .btn-glass-action {
      background: rgba(255, 255, 255, 0.88);
      border: 1.5px solid rgba(255, 255, 255, 1);
      color: var(--slate-dark);
      font-weight: 700;
      border-radius: 50px;
      padding: 7px 16px;
      font-size: 0.88rem;
      box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
      transition: all 0.25s ease;
    }
    .btn-glass-action:hover {
      background: var(--slate-dark);
      color: #ffffff;
      transform: translateY(-2px);
    }

    /* Stat Cards */
    .stat-card {
      background: rgba(255, 255, 255, 0.82);
      border: 1.5px solid #ffffff;
      border-radius: 20px;
      padding: 12px 10px;
      box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
      transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .stat-card:hover {
      transform: translateY(-4px);
    }

    .color-indicator {
      width: 11px;
      height: 11px;
      border-radius: 50%;
      display: inline-block;
    }
    .ind-blue { background: var(--blue-main); box-shadow: 0 0 8px rgba(37, 99, 235, 0.6); }
    .ind-pink { background: var(--pink-main); box-shadow: 0 0 8px rgba(225, 29, 116, 0.6); }
    .ind-white { background: #ffffff; border: 2px solid #94a3b8; }

    /* Progress Bar */
    .solidarity-progress {
      height: 10px;
      border-radius: 50px;
      background: rgba(148, 163, 184, 0.18);
      overflow: hidden;
      display: flex;
    }

    /* Lush Tree Stage */
    .tree-stage {
      position: relative;
      width: 100%;
      height: 540px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    @media (max-width: 576px) {
      .tree-stage {
        height: 440px;
      }
    }

    .lush-tree-svg {
      width: 100%;
      max-width: 660px;
      height: 100%;
      pointer-events: none;
      filter: drop-shadow(0 20px 30px rgba(15, 23, 42, 0.08));
    }

    /* Empty State Prompt inside Tree */
    .empty-canopy-hint {
      position: absolute;
      top: 36%;
      left: 50%;
      transform: translate(-50%, -50%);
      background: rgba(255, 255, 255, 0.85);
      backdrop-filter: blur(10px);
      border: 1.5px solid #ffffff;
      border-radius: 20px;
      padding: 12px 20px;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.07);
      z-index: 8;
      pointer-events: none;
      max-width: 280px;
    }

    /* Interactive Supporter Leaf on Tree */
    .supporter-leaf {
      position: absolute;
      width: 38px;
      height: 38px;
      cursor: pointer;
      z-index: 12;
      transform-origin: bottom left;
      animation: leafBreeze 3.6s ease-in-out infinite alternate;
      transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.3s ease;
    }
    .supporter-leaf:hover {
      transform: scale(1.38) rotate(0deg) !important;
      z-index: 35;
    }

    .leaf-shape {
      width: 100%;
      height: 100%;
      border-radius: 4px 75% 4px 75%;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      backdrop-filter: blur(6px);
      transition: all 0.3s ease;
    }
    /* Leaf Central Vein */
    .leaf-shape::after {
      content: "";
      position: absolute;
      width: 65%;
      height: 1.5px;
      background: rgba(255, 255, 255, 0.7);
      transform: rotate(-45deg);
      border-radius: 2px;
    }

    /* Leaf Color Themes */
    .leaf-blue .leaf-shape {
      background: linear-gradient(135deg, #60a5fa, #2563eb);
      border: 1.5px solid #ffffff;
      box-shadow: 0 6px 16px rgba(37, 99, 235, 0.45);
    }
    .leaf-pink .leaf-shape {
      background: linear-gradient(135deg, #f472b6, #e11d74);
      border: 1.5px solid #ffffff;
      box-shadow: 0 6px 16px rgba(225, 29, 116, 0.45);
    }
    .leaf-white .leaf-shape {
      background: linear-gradient(135deg, #ffffff, #e2e8f0);
      border: 1.5px solid #94a3b8;
      box-shadow: 0 6px 18px rgba(15, 23, 42, 0.16);
    }
    .leaf-white .leaf-shape::after {
      background: rgba(100, 116, 139, 0.45);
    }

    /* Photo indicator badge on leaf */
    .leaf-photo-dot {
      position: absolute;
      top: -3px;
      right: -3px;
      width: 13px;
      height: 13px;
      border-radius: 50%;
      background: #0f172a;
      color: #ffffff;
      font-size: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 1.5px solid #ffffff;
      z-index: 2;
    }

    @keyframes leafBreeze {
      0% { transform: rotate(-7deg) translateY(0); }
      100% { transform: rotate(7deg) translateY(-3px); }
    }

    @keyframes leafLandOnCanopy {
      0% {
        opacity: 0;
        transform: translateY(150px) scale(2.2) rotate(-45deg);
      }
      65% {
        opacity: 1;
        transform: translateY(-10px) scale(1.15) rotate(10deg);
      }
      100% {
        opacity: 1;
        transform: translateY(0) scale(1) rotate(0deg);
      }
    }
    .leaf-arriving {
      animation: leafLandOnCanopy 0.9s cubic-bezier(0.22, 1, 0.36, 1) forwards,
                 leafBreeze 3.6s ease-in-out 0.9s infinite alternate;
    }

    /* Primary CTA Button */
    .btn-add-leaf {
      background: linear-gradient(135deg, #2563eb 0%, #7c3aed 50%, #e11d74 100%);
      color: #ffffff;
      border: 2px solid rgba(255, 255, 255, 0.9);
      border-radius: 50px;
      padding: 14px 32px;
      font-weight: 800;
      font-size: 1.05rem;
      box-shadow: 0 14px 30px rgba(225, 29, 116, 0.25), 0 6px 18px rgba(37, 99, 235, 0.22);
      transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .btn-add-leaf:hover {
      transform: translateY(-3px) scale(1.02);
      color: #ffffff;
      box-shadow: 0 18px 36px rgba(225, 29, 116, 0.35), 0 8px 22px rgba(37, 99, 235, 0.3);
    }

    /* ================= UNFURLING LEAF COMPOSER MODAL ================= */
    .glass-overlay {
      position: fixed;
      inset: 0;
      background: rgba(241, 245, 249, 0.72);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      display: none;
      align-items: center;
      justify-content: center;
      z-index: 1055;
      padding: 16px;
      overflow-y: auto;
    }
    .glass-overlay.active {
      display: flex;
    }

    .leaf-composer-card {
      width: 100%;
      max-width: 490px;
      background: rgba(255, 255, 255, 0.9);
      backdrop-filter: blur(26px);
      border: 2px solid #ffffff;
      border-radius: 16px 64px 16px 64px;
      padding: 28px 26px;
      box-shadow:
        0 25px 60px rgba(15, 23, 42, 0.14),
        inset 0 0 30px rgba(255, 255, 255, 1);
      position: relative;
      transform: scale(0.2) rotate(-18deg);
      opacity: 0;
      transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1),
                  opacity 0.45s ease,
                  background 0.4s ease,
                  border-color 0.4s ease;
    }

    .leaf-composer-card.unfurled {
      transform: scale(1) rotate(0deg);
      opacity: 1;
    }

    .leaf-composer-card.flutter-away {
      transform: translateY(-360px) scale(0.12) rotate(35deg);
      opacity: 0;
      transition: transform 0.8s cubic-bezier(0.55, 0.06, 0.68, 0.19), opacity 0.65s ease;
    }

    /* Dynamic Tint based on selected solidarity color */
    .leaf-composer-card.tint-blue {
      background: linear-gradient(145deg, rgba(239, 246, 255, 0.95), rgba(255, 255, 255, 0.92));
      border-color: #93c5fd;
    }
    .leaf-composer-card.tint-pink {
      background: linear-gradient(145deg, rgba(253, 242, 248, 0.95), rgba(255, 255, 255, 0.92));
      border-color: #f9a8d4;
    }
    .leaf-composer-card.tint-white {
      background: linear-gradient(145deg, rgba(255, 255, 255, 0.98), rgba(248, 250, 252, 0.94));
      border-color: #cbd5e1;
    }

    /* Color Radio Pills */
    .leaf-color-opt input { display: none; }
    .leaf-color-opt label {
      cursor: pointer;
      padding: 8px 15px;
      border-radius: 50px;
      font-weight: 700;
      font-size: 0.85rem;
      background: #ffffff;
      border: 2px solid #e2e8f0;
      color: var(--slate-dark);
      transition: all 0.25s ease;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    .leaf-color-opt input[value="blue"]:checked + label {
      border-color: var(--blue-main);
      background: var(--blue-soft);
      color: #1e40af;
      transform: scale(1.05);
    }
    .leaf-color-opt input[value="pink"]:checked + label {
      border-color: var(--pink-main);
      background: var(--pink-soft);
      color: #9d174d;
      transform: scale(1.05);
    }
    .leaf-color-opt input[value="white"]:checked + label {
      border-color: #475569;
      background: #f1f5f9;
      color: #0f172a;
      transform: scale(1.05);
    }

    /* Photo Upload Box */
    .photo-drop-zone {
      border: 1.5px dashed #94a3b8;
      border-radius: 16px;
      padding: 10px 14px;
      background: rgba(255, 255, 255, 0.75);
      cursor: pointer;
      transition: all 0.25s ease;
    }
    .photo-drop-zone:hover {
      border-color: var(--blue-main);
      background: #ffffff;
    }

    /* Print Styles for Statistics Form */
    @media print {
      body * {
        visibility: hidden;
      }
      #printableReport, #printableReport * {
        visibility: visible;
      }
      #printableReport {
        position: fixed;
        inset: 0;
        background: #ffffff !important;
        padding: 24px !important;
        box-shadow: none !important;
      }
      .no-print {
        display: none !important;
      }
    }
  </style>
</head>
<body>

  <div class="container py-3 py-md-4">
    <!-- Top Control Bar -->
    <div class="glass-card p-3 p-md-4 mb-4">
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 pb-3 border-bottom border-white">
        <div class="d-flex align-items-center gap-2 flex-wrap">
          <span class="glass-pill px-3 py-2 fw-bold text-primary small">
            <i class="bi bi-calendar-heart-fill me-1"></i>
            <span data-i18n="eventBadge">الثلاثاء 1 ديسمبر 2026 • مبادرة صحتك أمل</span>
          </span>
        </div>

        <div class="d-flex align-items-center gap-2 flex-wrap">
          <button class="btn btn-glass-action" id="openStatsBtn">
            <i class="bi bi-file-earmark-bar-graph me-1 text-primary"></i>
            <span data-i18n="statsBtn">استمارة الإحصائيات</span>
          </button>
          <button class="btn btn-glass-action" id="openQrBtn">
            <i class="bi bi-qr-code-scan me-1 text-danger"></i>
            <span data-i18n="qrBtn">رمز QR</span>
          </button>
          <button class="btn btn-glass-action" id="langSwitchBtn">
            <i class="bi bi-translate me-1"></i>
            <span id="langSwitchText">English</span>
          </button>
        </div>
      </div>

      <!-- Title & Live Real-Time Statistics -->
      <div class="row align-items-center g-3">
        <div class="col-lg-5">
          <h1 class="h3 fw-black mb-1" data-i18n="mainTitle">شجرة الحياة والتضامن</h1>
          <p class="small text-secondary fw-semibold mb-2" data-i18n="subTitle">
            معاً للتوعية بسرطان البروستات، سرطان الثدي، وداء السكري
          </p>
          <!-- Distribution Progress Bar -->
          <div class="solidarity-progress" title="توزيع المتضامنين">
            <div id="barBlue" style="width: 0%; background: var(--blue-main); transition: width 0.6s ease;"></div>
            <div id="barPink" style="width: 0%; background: var(--pink-main); transition: width 0.6s ease;"></div>
            <div id="barWhite" style="width: 0%; background: #cbd5e1; transition: width 0.6s ease;"></div>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="row g-2 text-center">
            <div class="col-6 col-sm-3">
              <div class="stat-card">
                <div class="small text-secondary fw-bold" data-i18n="statTotal">إجمالي المتضامنين</div>
                <div class="h4 fw-black mb-0 text-dark" id="countTotal">0</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="stat-card">
                <div class="small fw-bold" style="color: var(--blue-main)">
                  <span class="color-indicator ind-blue"></span> <span data-i18n="statBlue">البروستات</span>
                </div>
                <div class="h4 fw-black mb-0" style="color: var(--blue-main)" id="countBlue">0</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="stat-card">
                <div class="small fw-bold" style="color: var(--pink-main)">
                  <span class="color-indicator ind-pink"></span> <span data-i18n="statPink">الثدي</span>
                </div>
                <div class="h4 fw-black mb-0" style="color: var(--pink-main)" id="countPink">0</div>
              </div>
            </div>
            <div class="col-6 col-sm-3">
              <div class="stat-card">
                <div class="small fw-bold text-secondary">
                  <span class="color-indicator ind-white"></span> <span data-i18n="statWhite">السكري</span>
                </div>
                <div class="h4 fw-black mb-0 text-dark" id="countWhite">0</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Full-Canopy Tree Canvas -->
    <div class="glass-card p-3 p-md-4 text-center">
      <p class="small text-secondary fw-semibold mb-1" data-i18n="treeInstruction">
        انقر على أي ورقة تضامن في الشجرة لقراءة الرسالة ومشاهدة الصورة المرفقة
      </p>

      <div class="tree-stage" id="treeStage">
        <!-- Empty State Prompt (Automatically hides once 1st real supporter joins) -->
        <div class="empty-canopy-hint" id="emptyCanopyHint">
          <div class="fw-bold text-primary small mb-1" data-i18n="emptyTitle">الشجرة بانتظار أول ورقة أمل</div>
          <div class="text-secondary" style="font-size: 0.78rem;" data-i18n="emptySub">
            كن أول متضامن يضيف ورقته ويبدأ عدّاد الحملة
          </div>
        </div>

        <!-- Lush Full-Canopy Botanical Tree SVG -->
        <svg class="lush-tree-svg" viewBox="0 0 700 540" fill="none" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <!-- Canopy Gradients -->
            <radialGradient id="canopyBase" cx="50%" cy="42%" r="55%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.98"/>
              <stop offset="68%" stop-color="#f1f5f9" stop-opacity="0.9"/>
              <stop offset="100%" stop-color="#e2e8f0" stop-opacity="0.65"/>
            </radialGradient>
            <radialGradient id="blueFoliage" cx="35%" cy="35%" r="60%">
              <stop offset="0%" stop-color="#dbeafe" stop-opacity="0.9"/>
              <stop offset="100%" stop-color="#93c5fd" stop-opacity="0.35"/>
            </radialGradient>
            <radialGradient id="pinkFoliage" cx="65%" cy="35%" r="60%">
              <stop offset="0%" stop-color="#fce7f3" stop-opacity="0.9"/>
              <stop offset="100%" stop-color="#f9a8d4" stop-opacity="0.35"/>
            </radialGradient>
            <linearGradient id="trunkWood" x1="0%" y1="0%" x2="100%" y2="0%">
              <stop offset="0%" stop-color="#64748b"/>
              <stop offset="45%" stop-color="#94a3b8"/>
              <stop offset="100%" stop-color="#475569"/>
            </linearGradient>
            <linearGradient id="groundHill" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#ffffff" stop-opacity="0.95"/>
              <stop offset="100%" stop-color="#dbeafe" stop-opacity="0.4"/>
            </linearGradient>
          </defs>

          <!-- Ground Mound -->
          <path d="M120 515 Q350 455 580 515 Z" fill="url(#groundHill)" stroke="#ffffff" stroke-width="2"/>

          <!-- Back Foliage Clusters (Depth) -->
          <circle cx="215" cy="245" r="105" fill="url(#blueFoliage)"/>
          <circle cx="485" cy="245" r="105" fill="url(#pinkFoliage)"/>
          <circle cx="350" cy="135" r="115" fill="rgba(255,255,255,0.85)"/>

          <!-- Sculpted Tree Trunk & Supporting Boughs -->
          <path d="M322 502 C328 425, 334 365, 336 295 L255 215 M364 295 L445 215 M350 285 L350 175 M378 502 C372 425, 366 365, 364 295"
                stroke="url(#trunkWood)" stroke-width="22" stroke-linecap="round" stroke-linejoin="round"/>
          <path d="M332 502 C336 420, 342 350, 350 280 C358 350, 364 420, 368 502 Z" fill="url(#trunkWood)"/>

          <!-- Main Lush Overlapping Foliage Canopy -->
          <circle cx="235" cy="215" r="95" fill="url(#canopyBase)" stroke="#ffffff" stroke-width="3"/>
          <circle cx="465" cy="215" r="95" fill="url(#canopyBase)" stroke="#ffffff" stroke-width="3"/>
          <circle cx="290" cy="155" r="100" fill="url(#canopyBase)" stroke="#ffffff" stroke-width="3"/>
          <circle cx="410" cy="155" r="100" fill="url(#canopyBase)" stroke="#ffffff" stroke-width="3"/>
          <circle cx="350" cy="215" r="118" fill="url(#canopyBase)" stroke="#ffffff" stroke-width="3.5"/>

          <!-- Decorative Botanical Leaves Embedded in Canopy -->
          <path d="M185 200 C185 182, 205 182, 205 200 C205 212, 195 218, 185 200 Z" fill="#93c5fd" opacity="0.65"/>
          <path d="M505 205 C505 187, 525 187, 525 205 C525 217, 515 223, 505 205 Z" fill="#f9a8d4" opacity="0.65"/>
          <path d="M342 95 C342 77, 362 77, 362 95 C362 107, 352 113, 342 95 Z" fill="#bfdbfe" opacity="0.7"/>
          <path d="M265 125 C265 109, 283 109, 283 125 C283 136, 274 141, 265 125 Z" fill="#fbcfe8" opacity="0.7"/>
          <path d="M425 125 C425 109, 443 109, 443 125 C443 136, 434 141, 425 125 Z" fill="#bfdbfe" opacity="0.7"/>
        </svg>

        <!-- Dynamic Supporter Leaves Layer -->
      </div>

      <div class="mt-2">
        <button class="btn btn-add-leaf" id="openComposerBtn">
          <i class="bi bi-leaf-fill me-2"></i>
          <span data-i18n="ctaAddLeaf">أضف ورقة تضامن وصورة إلى الشجرة</span>
        </button>
      </div>
    </div>
  </div>

  <!-- ================= MODAL 1: UNFURLING LEAF MESSAGE COMPOSER ================= -->
  <div class="glass-overlay" id="composerOverlay">
    <div class="leaf-composer-card tint-blue" id="leafComposerCard">
      <button type="button" class="btn-close position-absolute top-0 end-0 m-3" id="closeComposerBtn" aria-label="Close"></button>

      <div class="text-center mb-3">
        <span class="badge rounded-pill bg-white text-dark border px-3 py-2 fw-bold shadow-sm mb-2">
          🌿 <span data-i18n="leafBadge">ورقة تضامن جديدة</span>
        </span>
        <h4 class="fw-black mb-1" data-i18n="composerTitle">اكتب رسالتك وشارك بصمتك</h4>
        <p class="small text-secondary mb-0" data-i18n="composerSub">
          ستُضاف ورقتك فوراً إلى الشجرة ويُحتسب تضامنك تلقائياً
        </p>
      </div>

      <form id="solidarityForm">
        <!-- Color Selection -->
        <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
          <div class="leaf-color-opt">
            <input type="radio" name="leafColor" id="optBlue" value="blue" checked>
            <label for="optBlue"><span class="color-indicator ind-blue"></span> <span data-i18n="colorBlue">أزرق (البروستات)</span></label>
          </div>
          <div class="leaf-color-opt">
            <input type="radio" name="leafColor" id="optPink" value="pink">
            <label for="optPink"><span class="color-indicator ind-pink"></span> <span data-i18n="colorPink">وردي (الثدي)</span></label>
          </div>
          <div class="leaf-color-opt">
            <input type="radio" name="leafColor" id="optWhite" value="white">
            <label for="optWhite"><span class="color-indicator ind-white"></span> <span data-i18n="colorWhite">أبيض (السكري)</span></label>
          </div>
        </div>

        <!-- Name & Surname -->
        <div class="row g-2 mb-2">
          <div class="col-6">
            <input type="text" class="form-control rounded-4" id="supporterFirst" data-i18n-ph="phFirst" placeholder="الاسم" required>
          </div>
          <div class="col-6">
            <input type="text" class="form-control rounded-4" id="supporterLast" data-i18n-ph="phLast" placeholder="اللقب" required>
          </div>
        </div>

        <!-- Message -->
        <div class="mb-2">
          <textarea class="form-control rounded-4" id="supporterMsg" rows="3" data-i18n-ph="phMsg" placeholder="اكتب رسالة أمل وتضامن..." required></textarea>
        </div>

        <!-- Optional Photo Attachment -->
        <div class="mb-3">
          <label for="supporterPhoto" class="photo-drop-zone w-100 d-flex align-items-center justify-content-between">
            <span class="small fw-bold text-secondary">
              <i class="bi bi-image text-primary me-1"></i>
              <span data-i18n="photoLabel">إرفاق صورة تضامنية (اختياري)</span>
            </span>
            <span class="badge bg-light text-dark border" id="photoFileName" data-i18n="chooseBtn">اختر صورة</span>
          </label>
          <input type="file" id="supporterPhoto" accept="image/*" class="d-none">
          <div id="photoPreviewWrap" class="mt-2 text-center d-none">
            <img id="photoPreviewImg" src="" alt="Preview" class="rounded-4 border shadow-sm" style="max-height: 110px; object-fit: cover;">
            <button type="button" class="btn btn-sm btn-link text-danger d-block mx-auto" id="removePhotoBtn" data-i18n="removePhoto">إزالة الصورة</button>
          </div>
        </div>

        <button type="submit" class="btn btn-add-leaf w-100 py-2">
          <i class="bi bi-send-fill me-1"></i>
          <span data-i18n="submitLeafBtn">أرسل وعلّق الورقة في الشجرة</span>
        </button>
      </form>
    </div>
  </div>

  <!-- ================= MODAL 2: READ LEAF MESSAGE & PHOTO ================= -->
  <div class="glass-overlay" id="readLeafOverlay">
    <div class="glass-card p-4 text-center" style="max-width: 430px; width: 100%;">
      <div class="mb-2" id="viewLeafBadge"></div>
      <h5 class="fw-black mb-1" id="viewLeafAuthor"></h5>
      <div class="text-muted small mb-2" id="viewLeafDate"></div>
      <div id="viewLeafPhotoBox" class="mb-3 d-none">
        <img id="viewLeafPhoto" src="" alt="Supporter Photo" class="img-fluid rounded-4 border shadow-sm" style="max-height: 220px; object-fit: cover;">
      </div>
      <p class="fw-semibold text-secondary mb-3 px-2" id="viewLeafText" style="line-height: 1.75;"></p>
      <button class="btn btn-dark rounded-pill px-4" onclick="document.getElementById('readLeafOverlay').classList.remove('active')" data-i18n="closeBtn">
        إغلاق
      </button>
    </div>
  </div>

  <!-- ================= MODAL 3: OFFICIAL REAL-TIME STATISTICS FORM ================= -->
  <div class="glass-overlay" id="statsOverlay">
    <div class="glass-card p-4" id="printableReport" style="max-width: 660px; width: 100%;">
      <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
        <div>
          <span class="badge bg-primary-subtle text-primary rounded-pill mb-1" data-i18n="reportTag">استمارة إحصائية رسمية</span>
          <h4 class="fw-black mb-0" data-i18n="reportTitle">إحصائيات المتضامنين — مبادرة صحتك أمل</h4>
          <small class="text-secondary" id="reportTimestamp"></small>
        </div>
        <button type="button" class="btn-close no-print" onclick="document.getElementById('statsOverlay').classList.remove('active')"></button>
      </div>

      <!-- Summary Table -->
      <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle text-center mb-0 bg-white">
          <thead class="table-light">
            <tr>
              <th data-i18n="thCategory">فئة التضامن</th>
              <th data-i18n="thColor">اللون</th>
              <th data-i18n="thCount">عدد المتضامنين الفعلي</th>
              <th data-i18n="thPercent">النسبة المئوية</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="fw-bold" data-i18n="rowProstate">التوعية بسرطان البروستات</td>
              <td><span class="badge" style="background: var(--blue-main)" data-i18n="lblBlue">أزرق</span></td>
              <td class="fw-black" id="repBlueCount">0</td>
              <td id="repBluePct">0%</td>
            </tr>
            <tr>
              <td class="fw-bold" data-i18n="rowBreast">التوعية بسرطان الثدي</td>
              <td><span class="badge" style="background: var(--pink-main)" data-i18n="lblPink">وردي</span></td>
              <td class="fw-black" id="repPinkCount">0</td>
              <td id="repPinkPct">0%</td>
            </tr>
            <tr>
              <td class="fw-bold" data-i18n="rowDiabetes">التوعية بداء السكري</td>
              <td><span class="badge bg-light text-dark border" data-i18n="lblWhite">أبيض</span></td>
              <td class="fw-black" id="repWhiteCount">0</td>
              <td id="repWhitePct">0%</td>
            </tr>
            <tr class="table-light fw-black">
              <td colspan="2" data-i18n="rowTotal">المجموع الكلي للمتضامنين</td>
              <td id="repTotalCount">0</td>
              <td>100%</td>
            </tr>
            <tr>
              <td colspan="2" class="fw-semibold text-secondary" data-i18n="rowPhotos">عدد المشاركات المرفقة بصور</td>
              <td colspan="2" class="fw-bold" id="repPhotoCount">0</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Action Buttons -->
      <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <button class="btn btn-outline-danger btn-sm rounded-pill px-3" id="resetDataBtn">
          <i class="bi bi-arrow-counterclockwise me-1"></i>
          <span data-i18n="resetBtn">تصفير العدادات (للمنظمين)</span>
        </button>

        <div class="d-flex gap-2 flex-wrap">
          <button class="btn btn-outline-primary rounded-pill px-3 fw-bold" id="exportCsvBtn">
            <i class="bi bi-filetype-csv me-1"></i>
            <span data-i18n="csvBtn">تصدير سجل الأسماء (CSV)</span>
          </button>
          <button class="btn btn-dark rounded-pill px-4 fw-bold" onclick="window.print()">
            <i class="bi bi-printer me-1"></i>
            <span data-i18n="printBtn">طباعة / حفظ PDF</span>
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ================= MODAL 4: QR CODE SHARE ================= -->
  <div class="glass-overlay" id="qrOverlay">
    <div class="glass-card p-4 text-center" style="max-width: 390px; width: 100%;">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-bold">QR Code</span>
        <button type="button" class="btn-close" onclick="document.getElementById('qrOverlay').classList.remove('active')"></button>
      </div>
      <h5 class="fw-black mb-1" data-i18n="qrTitle">امسح الرمز للمشاركة في الشجرة</h5>
      <p class="small text-secondary mb-3" data-i18n="qrSub">
        صحتك أمل • الثلاثاء 1 ديسمبر 2026
      </p>

      <div class="bg-white p-3 rounded-4 d-inline-block border shadow-sm mb-3">
        <div id="qrcodeContainer"></div>
      </div>

      <div class="d-flex justify-content-center gap-2">
        <button class="btn btn-primary rounded-pill px-4 fw-bold" id="downloadQrBtn">
          <i class="bi bi-download me-1"></i>
          <span data-i18n="downloadQr">تحميل رمز QR</span>
        </button>
        <button class="btn btn-outline-secondary rounded-pill px-3" onclick="document.getElementById('qrOverlay').classList.remove('active')" data-i18n="closeBtn">
          إغلاق
        </button>
      </div>
    </div>
  </div>

  <script>
    // ================= 1. BILINGUAL DICTIONARY (MSA ARABIC & ENGLISH) =================
    const translations = {
      ar: {
        langBtn: "English",
        eventBadge: "الثلاثاء 1 ديسمبر 2026 • مبادرة صحتك أمل",
        statsBtn: "استمارة الإحصائيات",
        qrBtn: "رمز QR",
        mainTitle: "شجرة الحياة والتضامن",
        subTitle: "معاً للتوعية بسرطان البروستات، سرطان الثدي، وداء السكري",
        statTotal: "إجمالي المتضامنين",
        statBlue: "البروستات",
        statPink: "الثدي",
        statWhite: "السكري",
        treeInstruction: "انقر على أي ورقة تضامن في الشجرة لقراءة الرسالة ومشاهدة الصورة المرفقة",
        emptyTitle: "الشجرة بانتظار أول ورقة أمل",
        emptySub: "كن أول متضامن يضيف ورقته ويبدأ عدّاد الحملة",
        ctaAddLeaf: "أضف ورقة تضامن وصورة إلى الشجرة",
        leafBadge: "ورقة تضامن جديدة",
        composerTitle: "اكتب رسالتك وشارك بصمتك",
        composerSub: "ستُضاف ورقتك فوراً إلى الشجرة ويُحتسب تضامنك تلقائياً",
        colorBlue: "أزرق (البروستات)",
        colorPink: "وردي (الثدي)",
        colorWhite: "أبيض (السكري)",
        phFirst: "الاسم",
        phLast: "اللقب",
        phMsg: "اكتب رسالة أمل وتضامن...",
        photoLabel: "إرفاق صورة تضامنية (اختياري)",
        chooseBtn: "اختر صورة",
        removePhoto: "إزالة الصورة",
        submitLeafBtn: "أرسل وعلّق الورقة في الشجرة",
        closeBtn: "إغلاق",
        badgeBlue: "تضامن أزرق • التوعية بسرطان البروستات",
        badgePink: "تضامن وردي • التوعية بسرطان الثدي",
        badgeWhite: "تضامن أبيض • التوعية بداء السكري",
        reportTag: "استمارة إحصائية رسمية",
        reportTitle: "إحصائيات المتضامنين — مبادرة صحتك أمل",
        thCategory: "فئة التضامن",
        thColor: "اللون",
        thCount: "عدد المتضامنين الفعلي",
        thPercent: "النسبة المئوية",
        rowProstate: "التوعية بسرطان البروستات",
        rowBreast: "التوعية بسرطان الثدي",
        rowDiabetes: "التوعية بداء السكري",
        lblBlue: "أزرق",
        lblPink: "وردي",
        lblWhite: "أبيض",
        rowTotal: "المجموع الكلي للمتضامنين",
        rowPhotos: "عدد المشاركات المرفقة بصور",
        resetBtn: "تصفير العدادات (للمنظمين)",
        resetConfirm: "اضغط مرة أخرى لتأكيد تصفير جميع المشاركات",
        csvBtn: "تصدير سجل الأسماء (CSV)",
        printBtn: "طباعة / حفظ PDF",
        qrTitle: "امسح الرمز للمشاركة في الشجرة",
        qrSub: "صحتك أمل • الثلاثاء 1 ديسمبر 2026",
        downloadQr: "تحميل رمز QR"
      },
      en: {
        langBtn: "العربية",
        eventBadge: "Tuesday, Dec 1, 2026 • Your Health is Hope",
        statsBtn: "Statistics Form",
        qrBtn: "QR Code",
        mainTitle: "Tree of Life & Solidarity",
        subTitle: "Together for Prostate Cancer, Breast Cancer & Diabetes Awareness",
        statTotal: "Total Supporters",
        statBlue: "Prostate",
        statPink: "Breast",
        statWhite: "Diabetes",
        treeInstruction: "Click any solidarity leaf on the tree to read its message and view attached photos",
        emptyTitle: "The Tree Awaits Its First Leaf of Hope",
        emptySub: "Be the first supporter to add a leaf and start the campaign counter",
        ctaAddLeaf: "Add a Solidarity Leaf & Photo to the Tree",
        leafBadge: "New Solidarity Leaf",
        composerTitle: "Write Your Message & Share Your Mark",
        composerSub: "Your leaf will be added to the tree and counted automatically",
        colorBlue: "Blue (Prostate)",
        colorPink: "Pink (Breast)",
        colorWhite: "White (Diabetes)",
        phFirst: "First Name",
        phLast: "Last Name",
        phMsg: "Write a message of hope and solidarity...",
        photoLabel: "Attach a solidarity photo (optional)",
        chooseBtn: "Choose Photo",
        removePhoto: "Remove Photo",
        submitLeafBtn: "Send & Hang Leaf on the Tree",
        closeBtn: "Close",
        badgeBlue: "Blue Solidarity • Prostate Cancer Awareness",
        badgePink: "Pink Solidarity • Breast Cancer Awareness",
        badgeWhite: "White Solidarity • Diabetes Awareness",
        reportTag: "Official Statistical Form",
        reportTitle: "Supporters Statistics — Your Health is Hope",
        thCategory: "Solidarity Category",
        thColor: "Color",
        thCount: "Actual Supporters",
        thPercent: "Percentage",
        rowProstate: "Prostate Cancer Awareness",
        rowBreast: "Breast Cancer Awareness",
        rowDiabetes: "Diabetes Awareness",
        lblBlue: "Blue",
        lblPink: "Pink",
        lblWhite: "White",
        rowTotal: "Total Supporters",
        rowPhotos: "Entries with Attached Photos",
        resetBtn: "Reset Counters (Organizers)",
        resetConfirm: "Click again to confirm clearing all entries",
        csvBtn: "Export Supporters Log (CSV)",
        printBtn: "Print / Save PDF",
        qrTitle: "Scan QR Code to Join the Tree",
        qrSub: "Your Health is Hope • Tuesday, Dec 1, 2026",
        downloadQr: "Download QR Code"
      }
    };

    // Automatic browser language detection (defaults to Arabic)
    const browserLang = (navigator.language || navigator.userLanguage || "ar").toLowerCase();
    let currentLang = browserLang.startsWith("en") ? "en" : "ar";

    function applyLanguage(lang) {
      currentLang = lang;
      const htmlEl = document.documentElement;
      const bsCss = document.getElementById("bootstrapCss");

      htmlEl.lang = lang;
      htmlEl.dir = lang === "ar" ? "rtl" : "ltr";

      bsCss.href = lang === "ar"
        ? "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css"
        : "https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css";

      document.getElementById("langSwitchText").textContent = translations[lang].langBtn;

      document.querySelectorAll("[data-i18n]").forEach(el => {
        const key = el.getAttribute("data-i18n");
        if (translations[lang][key]) el.textContent = translations[lang][key];
      });

      document.querySelectorAll("[data-i18n-ph]").forEach(el => {
        const key = el.getAttribute("data-i18n-ph");
        if (translations[lang][key]) el.placeholder = translations[lang][key];
      });
    }

    document.getElementById("langSwitchBtn").addEventListener("click", () => {
      applyLanguage(currentLang === "ar" ? "en" : "ar");
    });

    // ================= 2. GENUINE SUPPORTERS DATA (STARTS AT 0) =================
    const STORAGE_KEY = "sihatuk_amal_real_supporters_2026";
    let supporters = [];

    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        supporters = JSON.parse(saved);
      }
    } catch (err) {
      supporters = [];
    }

    function saveSupporters() {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(supporters));
      } catch (e) {
        console.warn("Storage quota exceeded for large photo.");
      }
    }

    // Lush Canopy Anchor Points (Percentages inside the foliage crown)
    const canopySpots = [
      { top: "24%", left: "48%" }, { top: "29%", left: "37%" }, { top: "29%", left: "59%" },
      { top: "36%", left: "28%" }, { top: "36%", left: "48%" }, { top: "36%", left: "68%" },
      { top: "44%", left: "33%" }, { top: "44%", left: "50%" }, { top: "44%", left: "63%" },
      { top: "51%", left: "41%" }, { top: "51%", left: "55%" }, { top: "21%", left: "43%" },
      { top: "21%", left: "54%" }, { top: "39%", left: "22%" }, { top: "39%", left: "73%" }
    ];

    function updateAllStatistics() {
      const total = supporters.length;
      const blue = supporters.filter(s => s.color === "blue").length;
      const pink = supporters.filter(s => s.color === "pink").length;
      const white = supporters.filter(s => s.color === "white").length;
      const withPhotos = supporters.filter(s => Boolean(s.photo)).length;

      // Update Top Counters
      document.getElementById("countTotal").textContent = total;
      document.getElementById("countBlue").textContent = blue;
      document.getElementById("countPink").textContent = pink;
      document.getElementById("countWhite").textContent = white;

      // Toggle Empty Canopy Hint
      const emptyHint = document.getElementById("emptyCanopyHint");
      if (total > 0) {
        emptyHint.classList.add("d-none");
      } else {
        emptyHint.classList.remove("d-none");
      }

      // Calculate Real Percentages
      const pctBlue = total > 0 ? Math.round((blue / total) * 100) : 0;
      const pctPink = total > 0 ? Math.round((pink / total) * 100) : 0;
      const pctWhite = total > 0 ? Math.max(0, 100 - pctBlue - pctPink) : 0;

      document.getElementById("barBlue").style.width = `${pctBlue}%`;
      document.getElementById("barPink").style.width = `${pctPink}%`;
      document.getElementById("barWhite").style.width = `${pctWhite}%`;

      // Update Official Statistics Form Table
      document.getElementById("repBlueCount").textContent = blue;
      document.getElementById("repPinkCount").textContent = pink;
      document.getElementById("repWhiteCount").textContent = white;
      document.getElementById("repTotalCount").textContent = total;
      document.getElementById("repPhotoCount").textContent = withPhotos;

      document.getElementById("repBluePct").textContent = `${pctBlue}%`;
      document.getElementById("repPinkPct").textContent = `${pctPink}%`;
      document.getElementById("repWhitePct").textContent = `${pctWhite}%`;
    }

    function placeLeafOnCanopy(entry, index, isNew = false) {
      const spot = canopySpots[index % canopySpots.length];
      // Deterministic organic scatter so many leaves fill the crown naturally
      const jitterX = ((index * 13) % 21) - 10;
      const jitterY = ((index * 11) % 17) - 8;

      const leafEl = document.createElement("div");
      leafEl.className = `supporter-leaf leaf-${entry.color} ${isNew ? "leaf-arriving" : ""}`;
      leafEl.style.top = `calc(${spot.top} + ${jitterY}px)`;
      leafEl.style.left = `calc(${spot.left} + ${jitterX}px)`;
      leafEl.title = `${entry.firstName} ${entry.lastName}`;

      leafEl.innerHTML = `
        <div class="leaf-shape">
          ${entry.photo ? '<span class="leaf-photo-dot"><i class="bi bi-camera-fill"></i></span>' : ''}
        </div>
      `;

      leafEl.addEventListener("click", () => {
        const badgeMap = {
          blue: `<span class="badge rounded-pill px-3 py-2" style="background: var(--blue-main)">${translations[currentLang].badgeBlue}</span>`,
          pink: `<span class="badge rounded-pill px-3 py-2" style="background: var(--pink-main)">${translations[currentLang].badgePink}</span>`,
          white: `<span class="badge rounded-pill px-3 py-2 bg-light text-dark border">${translations[currentLang].badgeWhite}</span>`
        };

        document.getElementById("viewLeafBadge").innerHTML = badgeMap[entry.color];
        document.getElementById("viewLeafAuthor").textContent = `${entry.firstName} ${entry.lastName}`;
        document.getElementById("viewLeafDate").textContent = entry.timestamp || "";
        document.getElementById("viewLeafText").textContent = `"${entry.message}"`;

        const photoBox = document.getElementById("viewLeafPhotoBox");
        if (entry.photo) {
          document.getElementById("viewLeafPhoto").src = entry.photo;
          photoBox.classList.remove("d-none");
        } else {
          photoBox.classList.add("d-none");
        }

        document.getElementById("readLeafOverlay").classList.add("active");
      });

      document.getElementById("treeStage").appendChild(leafEl);
    }

    function renderAllLeaves() {
      document.querySelectorAll(".supporter-leaf").forEach(el => el.remove());
      supporters.forEach((entry, idx) => placeLeafOnCanopy(entry, idx, false));
      updateAllStatistics();
    }

    // ================= 3. COMPOSER ANIMATION & PHOTO HANDLING =================
    const composerOverlay = document.getElementById("composerOverlay");
    const leafComposerCard = document.getElementById("leafComposerCard");
    const photoInput = document.getElementById("supporterPhoto");
    let currentPhotoBase64 = "";

    // Change leaf card tint when selecting Blue / Pink / White
    document.querySelectorAll('input[name="leafColor"]').forEach(radio => {
      radio.addEventListener("change", (e) => {
        leafComposerCard.classList.remove("tint-blue", "tint-pink", "tint-white");
        leafComposerCard.classList.add(`tint-${e.target.value}`);
      });
    });

    // Compress uploaded image smoothly so localStorage stays fast
    photoInput.addEventListener("change", (e) => {
      const file = e.target.files[0];
      if (!file) return;

      document.getElementById("photoFileName").textContent = file.name.slice(0, 16);
      const reader = new FileReader();
      reader.onload = (event) => {
        const img = new Image();
        img.onload = () => {
          const canvas = document.createElement("canvas");
          const maxW = 600;
          const scale = Math.min(1, maxW / img.width);
          canvas.width = img.width * scale;
          canvas.height = img.height * scale;
          const ctx = canvas.getContext("2d");
          ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
          currentPhotoBase64 = canvas.toDataURL("image/jpeg", 0.78);

          document.getElementById("photoPreviewImg").src = currentPhotoBase64;
          document.getElementById("photoPreviewWrap").classList.remove("d-none");
        };
        img.src = event.target.result;
      };
      reader.readAsDataURL(file);
    });

    document.getElementById("removePhotoBtn").addEventListener("click", () => {
      photoInput.value = "";
      currentPhotoBase64 = "";
      document.getElementById("photoPreviewWrap").classList.add("d-none");
      document.getElementById("photoFileName").textContent = translations[currentLang].chooseBtn;
    });

    // Open Leaf Composer
    document.getElementById("openComposerBtn").addEventListener("click", () => {
      leafComposerCard.classList.remove("flutter-away", "unfurled");
      composerOverlay.classList.add("active");
      requestAnimationFrame(() => {
        setTimeout(() => leafComposerCard.classList.add("unfurled"), 40);
      });
    });

    document.getElementById("closeComposerBtn").addEventListener("click", () => {
      composerOverlay.classList.remove("active");
    });

    // Submit Supporter Leaf
    document.getElementById("solidarityForm").addEventListener("submit", (e) => {
      e.preventDefault();

      const now = new Date();
      const formattedTime = now.toLocaleString(currentLang === "ar" ? "ar-DZ" : "en-GB", {
        year: "numeric", month: "2-digit", day: "2-digit", hour: "2-digit", minute: "2-digit"
      });

      const newEntry = {
        firstName: document.getElementById("supporterFirst").value.trim(),
        lastName: document.getElementById("supporterLast").value.trim(),
        color: document.querySelector('input[name="leafColor"]:checked').value,
        message: document.getElementById("supporterMsg").value.trim(),
        photo: currentPhotoBase64 || null,
        timestamp: formattedTime
      };

      // Flutter leaf card up toward the tree
      leafComposerCard.classList.remove("unfurled");
      leafComposerCard.classList.add("flutter-away");

      setTimeout(() => {
        composerOverlay.classList.remove("active");
        supporters.push(newEntry);
        saveSupporters();
        placeLeafOnCanopy(newEntry, supporters.length - 1, true);
        updateAllStatistics();

        // Reset Form
        document.getElementById("solidarityForm").reset();
        currentPhotoBase64 = "";
        document.getElementById("photoPreviewWrap").classList.add("d-none");
        document.getElementById("photoFileName").textContent = translations[currentLang].chooseBtn;
        leafComposerCard.classList.remove("tint-pink", "tint-white");
        leafComposerCard.classList.add("tint-blue");
      }, 720);
    });

    // ================= 4. STATISTICS MODAL, CSV EXPORT & ORGANIZER RESET =================
    document.getElementById("openStatsBtn").addEventListener("click", () => {
      updateAllStatistics();
      const nowStr = new Date().toLocaleString(currentLang === "ar" ? "ar-DZ" : "en-GB");
      document.getElementById("reportTimestamp").textContent = nowStr;
      document.getElementById("statsOverlay").classList.add("active");
    });

    // Export Genuine Supporters Log to CSV (UTF-8 BOM for Arabic Excel support)
    document.getElementById("exportCsvBtn").addEventListener("click", () => {
      const headers = ["First Name", "Last Name", "Category Color", "Message", "Has Photo", "Timestamp"];
      const rows = supporters.map(s => [
        `"${s.firstName.replace(/"/g, '""')}"`,
        `"${s.lastName.replace(/"/g, '""')}"`,
        s.color,
        `"${s.message.replace(/"/g, '""')}"`,
        s.photo ? "Yes" : "No",
        `"${s.timestamp || ""}"`
      ]);

      const csvContent = "\uFEFF" + [headers.join(","), ...rows.map(r => r.join(","))].join("\n");
      const blob = new Blob([csvContent], { type: "text/csv;charset=utf-8;" });
      const url = URL.createObjectURL(blob);
      const link = document.createElement("a");
      link.href = url;
      link.download = "Solidarity_Tree_Statistics_2026-12-01.csv";
      link.click();
      URL.revokeObjectURL(url);
    });

    // Safe Two-Step Organizer Reset (No browser confirm() dialog needed)
    let resetConfirmArmed = false;
    const resetBtn = document.getElementById("resetDataBtn");
    resetBtn.addEventListener("click", () => {
      if (!resetConfirmArmed) {
        resetConfirmArmed = true;
        resetBtn.querySelector("span").textContent = translations[currentLang].resetConfirm;
        resetBtn.classList.replace("btn-outline-danger", "btn-danger");
        setTimeout(() => {
          resetConfirmArmed = false;
          resetBtn.querySelector("span").textContent = translations[currentLang].resetBtn;
          resetBtn.classList.replace("btn-danger", "btn-outline-danger");
        }, 4000);
      } else {
        supporters = [];
        localStorage.removeItem(STORAGE_KEY);
        renderAllLeaves();
        resetConfirmArmed = false;
        resetBtn.querySelector("span").textContent = translations[currentLang].resetBtn;
        resetBtn.classList.replace("btn-danger", "btn-outline-danger");
      }
    });

    // ================= 5. QR CODE GENERATOR & DOWNLOAD =================
    let qrGenerated = false;
    document.getElementById("openQrBtn").addEventListener("click", () => {
      document.getElementById("qrOverlay").classList.add("active");
      if (!qrGenerated) {
        const pageUrl = window.location.href;
        new QRCode(document.getElementById("qrcodeContainer"), {
          text: pageUrl,
          width: 190,
          height: 190,
          colorDark: "#0f172a",
          colorLight: "#ffffff",
          correctLevel: QRCode.CorrectLevel.H
        });
        qrGenerated = true;
      }
    });

    document.getElementById("downloadQrBtn").addEventListener("click", () => {
      const qrCanvas = document.querySelector("#qrcodeContainer canvas");
      if (qrCanvas) {
        const link = document.createElement("a");
        link.download = "Sihatuk_Amal_Tree_QR.png";
        link.href = qrCanvas.toDataURL("image/png");
        link.click();
      }
    });

    // Initialize Application
    applyLanguage(currentLang);
    renderAllLeaves();
  </script>
</body>
</html>