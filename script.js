let currentLang = 'ar';
let currentSlide = 0;

function renderAllSections(lang) {
    if (!window.EVENT_LANGS || !window.EVENT_LANGS[lang]) return;
    const dict = window.EVENT_LANGS[lang];

    document.documentElement.lang = dict.lang;
    document.documentElement.dir = dict.dir;
    document.title = dict.page_title;

    // تحديث النصوص الثابتة
    document.querySelectorAll('[data-i18n]').forEach(el => {
        const key = el.getAttribute('data-i18n');
        if (dict[key] !== undefined) {
            el.textContent = dict[key];
        }
    });

    // 1. برنامج الحدث
    const progContainer = document.getElementById('programme-list');
    if (progContainer) {
        progContainer.innerHTML = (dict.programmes || []).map(prog => `
            <div class="timeline-item">
                <div class="time-badge">${prog.heure}</div>
                <div class="prog-details">
                    <h3>${prog.titre}</h3>
                    ${prog.intervenant ? `<p>👤 ${prog.intervenant}</p>` : ''}
                </div>
            </div>
        `).join('');
    }

    // 2. الهيئة الرسمية
    const offContainer = document.getElementById('officiels-grid');
    if (offContainer) {
        offContainer.innerHTML = (dict.officiels || []).map(off => `
            <div class="person-card">
                <img src="images/${off.photo}" alt="${off.nom}" class="person-img">
                <div class="person-name">${off.nom}</div>
                <div class="person-role">${off.role_titre}</div>
                ${off.sujet_intervention ? `<div class="person-topic">${off.sujet_intervention}</div>` : ''}
            </div>
        `).join('');
    }

    // 3. المتدخلون
    const intContainer = document.getElementById('intervenants-grid');
    if (intContainer) {
        intContainer.innerHTML = (dict.intervenants || []).map(int => `
            <div class="person-card speaker">
                <img src="images/${int.photo}" alt="${int.nom}" class="person-img">
                <div class="person-name">${int.nom}</div>
                <div class="person-role">${int.role_titre}</div>
                <div class="person-topic">${int.sujet_intervention}</div>
            </div>
        `).join('');
    }

    // 4. الإهداءات
    const dedContainer = document.getElementById('dedicaces-grid');
    if (dedContainer) {
        dedContainer.innerHTML = (dict.dedicaces || []).map(ded => `
            <div class="book-card">
                <div class="book-images">
                    <img src="images/${ded.photo_prof}" alt="${ded.nom_prof}" class="person-img" style="margin:0;">
                    <img src="images/${ded.photo_livre}" alt="${ded.titre_livre}" class="book-cover">
                </div>
                <div class="person-name">${ded.nom_prof}</div>
                <div class="book-title">${ded.titre_livre}</div>
                <p style="color: var(--text-muted); font-size: 0.95rem;">${ded.description}</p>
            </div>
        `).join('');
    }

    // 5. الإشهادات والتكريمات
    const homContainer = document.getElementById('hommages-slides');
    const homList = dict.hommages || [];
    if (homContainer) {
        if (currentSlide >= homList.length) currentSlide = 0;
        homContainer.innerHTML = homList.map((hom, index) => `
            <div class="hommage-slide ${index === currentSlide ? 'active' : ''}">
                <div class="duo-container">
                    <div class="duo-person honore">
                        <span class="duo-badge">${dict.badge_honore}</span><br>
                        <img src="images/${hom.photo_honore}" alt="${hom.nom_honore}" class="duo-img">
                        <div class="person-name">${hom.nom_honore}</div>
                        <div class="person-role" style="color: var(--pink-primary);">${hom.qualite_honore}</div>
                    </div>

                    <div class="hommage-medal">🏆</div>

                    <div class="duo-person remettant">
                        <span class="duo-badge">${dict.badge_remettant}</span><br>
                        <img src="images/${hom.photo_remettant}" alt="${hom.nom_remettant}" class="duo-img">
                        <div class="person-name">${hom.nom_remettant}</div>
                        <div class="person-role">${hom.qualite_remettant}</div>
                    </div>
                </div>
            </div>
        `).join('');
    }
}

function setLang(lang, btnElement) {
    currentLang = lang;
    renderAllSections(currentLang);

    document.querySelectorAll('.lang-btn').forEach(btn => btn.classList.remove('active'));
    if (btnElement) btnElement.classList.add('active');
}

function openTab(tabId, btnElement) {
    const targetSection = document.getElementById(tabId);
    if (!targetSection) return;

    // إخفاء كل الأقسام
    document.querySelectorAll('.tab-content').forEach(tab => {
        tab.classList.remove('active');
        tab.style.display = 'none';
    });

    // إظهار القسم المطلوب
    targetSection.classList.add('active');
    targetSection.style.display = 'block';

    // تحديث حالة الأزرار
    const tabButtons = document.querySelectorAll('.nav-tabs .tab-btn');
    tabButtons.forEach(btn => btn.classList.remove('active'));

    if (btnElement) {
        btnElement.classList.add('active');
    } else {
        const tabOrder = ['accueil', 'programme', 'intervenants', 'dedicaces', 'hommages'];
        const idx = tabOrder.indexOf(tabId);
        if (idx !== -1 && tabButtons[idx]) {
            tabButtons[idx].classList.add('active');
        }
    }
}

function changeSlide(direction) {
    const slides = document.querySelectorAll('.hommage-slide');
    if (slides.length === 0) return;
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + direction + slides.length) % slides.length;
    slides[currentSlide].classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    renderAllSections(currentLang);
    // التأكد من أن الرئيسية فقط ظاهرة في البداية
    document.querySelectorAll('.tab-content').forEach((sec, index) => {
        if (index === 0) {
            sec.classList.add('active');
            sec.style.display = 'block';
        } else {
            sec.classList.remove('active');
            sec.style.display = 'none';
        }
    });
});