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
        'nom_honore' => 'الشخص المُكَرَّم 1',
        'qualite_honore' => 'الصفة / المجال',
        'photo_honore' => 'h1.jpg',
        'nom_remettant' => 'الشخص الذي يُكَرِّم 1',
        'qualite_remettant' => 'الصفة / الهيئة',
        'photo_remettant' => 'r1.jpg'
    ],
    [
        'nom_honore' => 'الشخص المُكَرَّم 2',
        'qualite_honore' => 'الصفة / المجال',
        'photo_honore' => 'h2.jpg',
        'nom_remettant' => 'الشخص الذي يُكَرِّم 2',
        'qualite_remettant' => 'الصفة / الهيئة',
        'photo_remettant' => 'r2.jpg'
    ]
];
?>