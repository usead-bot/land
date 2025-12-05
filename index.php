<?php
    // إعدادات بسيطة تقدر تعدلها من هنا
    $siteTitle = "My Awesome Product";
    $tagline   = "Landing page بسيطة ونظيفة بلغة PHP و HTML و CSS";
    $ctaText   = "جربه الآن";
    $brandName = "MyBrand";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $siteTitle; ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- خط من Google (اختياري، يشتغل فقط لو متصل بالانترنت) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Cairo", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #050816;
            color: #f9fafb;
            line-height: 1.6;
        }

        .page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            backdrop-filter: blur(8px);
            background: rgba(15, 23, 42, 0.65);
            border-bottom: 1px solid rgba(148, 163, 184, 0.2);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .logo {
            font-weight: 700;
            letter-spacing: 0.05em;
            font-size: 1.2rem;
        }

        .logo span {
            padding: 0.2rem 0.6rem;
            border-radius: 999px;
            border: 1px solid rgba(96, 165, 250, 0.7);
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        .nav-links {
            display: flex;
            gap: 1.5rem;
            font-size: 0.95rem;
        }

        .nav-links a {
            text-decoration: none;
            color: #e5e7eb;
            opacity: 0.8;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .nav-links a:hover {
            opacity: 1;
            transform: translateY(-1px);
        }

        main {
            flex: 1;
        }

        .hero {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 2rem;
            padding: 4rem 8vw 3rem;
            align-items: center;
        }

        @media (max-width: 900px) {
            .hero {
                grid-template-columns: 1fr;
                padding: 3rem 1.5rem 2rem;
            }
        }

        .hero-text h1 {
            font-size: clamp(2.2rem, 4vw, 3rem);
            margin-bottom: 1rem;
        }

        .hero-text h1 span {
            background: linear-gradient(135deg, #38bdf8, #818cf8, #a855f7);
            -webkit-background-clip: text;
            color: transparent;
        }

        .hero-text p {
            color: #cbd5f5;
            max-width: 30rem;
            font-size: 0.98rem;
            margin-bottom: 1.5rem;
        }

        .hero-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }

        .badge {
            padding: 0.2rem 0.7rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.3);
            font-size: 0.75rem;
            color: #e5e7eb;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }

        .btn-primary {
            padding: 0.8rem 1.5rem;
            border-radius: 999px;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 600;
            background: linear-gradient(135deg, #2563eb, #4f46e5, #7c3aed);
            color: #f9fafb;
            box-shadow: 0 18px 45px rgba(37, 99, 235, 0.35);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 24px 60px rgba(37, 99, 235, 0.5);
        }

        .btn-secondary {
            padding: 0.75rem 1.3rem;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.5);
            background: transparent;
            color: #e5e7eb;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .btn-secondary:hover {
            background: rgba(15, 23, 42, 0.85);
            border-color: rgba(148, 163, 184, 0.8);
        }

        .hero-note {
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .hero-visual {
            position: relative;
            min-height: 260px;
        }

        .glass-card {
            position: relative;
            border-radius: 1.5rem;
            padding: 1.5rem;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.15), transparent 60%),
                        radial-gradient(circle at bottom, rgba(168, 85, 247, 0.12), transparent 60%),
                        rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.5);
            box-shadow: 0 18px 60px rgba(15, 23, 42, 0.85);
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.2rem 0.8rem;
            border-radius: 999px;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(55, 65, 81, 0.9);
            font-size: 0.75rem;
            color: #e5e7eb;
            margin-bottom: 1rem;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: #22c55e;
            box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.2);
        }

        .metric-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            margin-bottom: 0.4rem;
        }

        .metric-row span.label {
            font-size: 0.8rem;
            color: #9ca3af;
        }

        .metric-row span.value {
            font-weight: 600;
            font-size: 1.1rem;
        }

        .metric-row span.sub {
            font-size: 0.75rem;
            color: #22c55e;
        }

        .divider {
            border-top: 1px dashed rgba(148, 163, 184, 0.4);
            margin: 1rem 0;
        }

        .mini-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.75rem;
            font-size: 0.78rem;
        }

        .mini-item {
            padding: 0.7rem;
            border-radius: 0.9rem;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(51, 65, 85, 0.9);
        }

        .mini-item strong {
            display: block;
            margin-bottom: 0.2rem;
        }

        .glow-orb {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 999px;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.16), transparent 70%);
            top: -30px;
            left: -60px;
            opacity: 0.9;
            pointer-events: none;
            filter: blur(1px);
        }

        .features {
            padding: 2.5rem 8vw 3rem;
        }

        @media (max-width: 900px) {
            .features {
                padding: 2rem 1.5rem 3rem;
            }
        }

        .features-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .features-header h2 {
            font-size: 1.6rem;
            margin-bottom: 0.5rem;
        }

        .features-header p {
            color: #9ca3af;
            font-size: 0.9rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1.5rem;
        }

        @media (max-width: 900px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        .feature-card {
            padding: 1.3rem;
            border-radius: 1.2rem;
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(51, 65, 85, 0.9);
            box-shadow: 0 14px 40px rgba(15, 23, 42, 0.9);
            font-size: 0.9rem;
        }

        .feature-title {
            font-weight: 600;
            margin-bottom: 0.4rem;
            font-size: 0.98rem;
        }

        .feature-tag {
            font-size: 0.7rem;
            color: #a5b4fc;
            margin-bottom: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .feature-card p {
            color: #cbd5f5;
        }

        .contact-section {
            padding: 2.5rem 8vw 3rem;
            display: grid;
            grid-template-columns: minmax(0, 1.3fr) minmax(0, 1fr);
            gap: 2rem;
            align-items: flex-start;
        }

        @media (max-width: 900px) {
            .contact-section {
                grid-template-columns: 1fr;
                padding: 2rem 1.5rem 3rem;
            }
        }

        .contact-section h3 {
            font-size: 1.3rem;
            margin-bottom: 0.5rem;
        }

        .contact-section p {
            color: #9ca3af;
            font-size: 0.9rem;
            margin-bottom: 1.4rem;
        }

        form {
            display: grid;
            gap: 0.9rem;
        }

        label {
            font-size: 0.85rem;
            margin-bottom: 0.15rem;
            display: block;
        }

        input, textarea {
            width: 100%;
            padding: 0.7rem 0.8rem;
            border-radius: 0.7rem;
            border: 1px solid rgba(55, 65, 81, 0.9);
            background: rgba(15, 23, 42, 0.8);
            color: #e5e7eb;
            font-family: inherit;
            font-size: 0.9rem;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #60a5fa;
            box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.6);
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        .contact-note {
            font-size: 0.8rem;
            color: #6b7280;
        }

        footer {
            padding: 1rem 8vw 1.4rem;
            border-top: 1px solid rgba(31, 41, 55, 0.9);
            font-size: 0.8rem;
            color: #9ca3af;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.7rem;
        }

        @media (max-width: 900px) {
            footer {
                padding: 1rem 1.5rem 1.6rem;
            }
        }

        .footer-links {
            display: flex;
            gap: 0.9rem;
        }

        .footer-links a {
            text-decoration: none;
            color: #9ca3af;
            font-size: 0.8rem;
        }

        .footer-links a:hover {
            color: #e5e7eb;
        }
    </style>
</head>
<body>
<div class="page">

    <header>
        <div class="logo">
            <span>Beta</span><?php echo $brandName; ?>
        </div>
        <nav class="nav-links">
            <a href="#features">المميزات</a>
            <a href="#contact">تواصل</a>
            <a href="#hero">الرئيسية</a>
        </nav>
    </header>

    <main>
        <section id="hero" class="hero">
            <div class="hero-text">
                <h1>
                    <?php echo $siteTitle; ?><br>
                    <span>لاندنك جاهزة للتعديل والرفع على GitHub</span>
                </h1>
                <p>
                    هذه صفحة هبوط بسيطة مبنية بـ PHP و HTML و CSS، تقدر تغيّر النصوص، الألوان،
                    وتضيف أي سكربتات أو روابط حسب المشروع مالك بدون ما تعقّد نفسك.
                </p>

                <div class="hero-badges">
                    <div class="badge">ملف واحد فقط (index.php)</div>
                    <div class="badge">تصميم متجاوب للجوال والكمبيوتر</div>
                    <div class="badge">جاهزة للرفع على GitHub</div>
                </div>

                <div class="hero-actions">
                    <button class="btn-primary">
                        <?php echo $ctaText; ?>
                    </button>
                    <button class="btn-secondary" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">
                        تواصل معنا
                    </button>
                    <span class="hero-note">بدّل النصوص من أعلى الملف (الـ PHP variables)</span>
                </div>
            </div>

            <div class="hero-visual">
                <div class="glow-orb"></div>
                <div class="glass-card">
                    <div class="status-pill">
                        <span class="status-dot"></span>
                        Production · Online
                    </div>

                    <div class="metric-row">
                        <span class="label">زوار آخر ٢٤ ساعة</span>
                        <span class="value">3,245</span>
                    </div>
                    <div class="metric-row">
                        <span class="label">تحويلات (Conversion)</span>
                        <span class="value">12.4%</span>
                        <span class="sub">+3.1%</span>
                    </div>

                    <div class="divider"></div>

                    <div class="mini-grid">
                        <div class="mini-item">
                            <strong>وقت التحميل</strong>
                            <span>0.3 ثانية</span>
                        </div>
                        <div class="mini-item">
                            <strong>الملفات</strong>
                            <span>index.php فقط</span>
                        </div>
                        <div class="mini-item">
                            <strong>مناسب لـ</strong>
                            <span>مشاريع بسيطة، بورتفوليو، منتجات</span>
                        </div>
                        <div class="mini-item">
                            <strong>تكامل</strong>
                            <span>تقدر تربطه بأي Backend أو API</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="features" class="features">
            <div class="features-header">
                <h2>ليش هاللاندنك تفيدك؟</h2>
                <p>بداية بسيطة ونظيفة، تعدّل عليها بسرعة، وترفعها لأي سيرفر يدعم PHP أو تخليها ككود على GitHub.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-tag">Structure</div>
                    <div class="feature-title">كود مرتب</div>
                    <p>
                        تقسيم واضح للأقسام (Hero, Features, Contact, Footer)، تقدر تضيف أقسام ثانية بدون ما تخرب التنسيق.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-tag">Customization</div>
                    <div class="feature-title">تعديل سريع</div>
                    <p>
                        العنوان، الشعار، والنصوص الرئيسية متغيّرات PHP في أعلى الملف. تغيّرها سطرين وتكون مهيئة لمشروع مختلف.
                    </p>
                </div>

                <div class="feature-card">
                    <div class="feature-tag">Deploy</div>
                    <div class="feature-title">جاهزة للنشر</div>
                    <p>
                        ارفعها على GitHub ككود، أو على سيرفر shared hosting لـ PHP، أو أي VPS. ما تحتاج إعدادات معقدة.
                    </p>
                </div>
            </div>
        </section>

        <section id="contact" class="contact-section">
            <div>
                <h3>خلي نسمع منك</h3>
                <p>
                    هذا فورم بسيط كتجهيز. حالياً ما يرسل بريد فعلياً، لكن تقدر تربطه بـ PHP mail() أو API مثل
                    Formspree أو غيره حسب حاجتك.
                </p>

                <form method="post" action="#">
                    <div>
                        <label for="name">الاسم</label>
                        <input type="text" id="name" name="name" placeholder="اسمك الكامل">
                    </div>
                    <div>
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" placeholder="example@mail.com">
                    </div>
                    <div>
                        <label for="message">رسالتك</label>
                        <textarea id="message" name="message" placeholder="أكتب باختصار شنو تحتاج..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary">إرسال</button>
                    <p class="contact-note">
                        ملاحظة: الفعل الحقيقي للفورم لازم أنت تضيفه في PHP (معالجة البيانات / إرسال الإيميل).
                    </p>
                </form>
            </div>

            <div>
                <h3>معلومات سريعة</h3>
                <p>
                    إذا تريد تستخدم الصفحة كمثال في GitHub، خلّي ملف <strong>README.md</strong> تشرح بيه مشروعك،
                    وارفُق سكرينشوت من الصفحة.
                </p>
                <ul style="font-size:0.9rem;color:#cbd5f5;list-style:disc;padding-right:1.1rem;">
                    <li>اسم الملف الرئيسي: <strong>index.php</strong></li>
                    <li>ما تحتاج إطار عمل (Framework) – كود خام (Vanilla)</li>
                    <li>يدعم RTL بشكل افتراضي (اللغة العربية)</li>
                </ul>
            </div>
        </section>
    </main>

    <footer>
        <span>© <?php echo date("Y"); ?> <?php echo $brandName; ?> — صفحة هبوط بسيطة بلغة PHP.</span>
        <div class="footer-links">
            <a href="#hero">الرئيسية</a>
            <a href="#features">المميزات</a>
            <a href="#contact">تواصل</a>
        </div>
    </footer>
</div>
</body>
</html>
