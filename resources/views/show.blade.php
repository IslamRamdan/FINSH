<!DOCTYPE html>
<html lang="ar" dir="rtl" id="mainHtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FINSH | عالم التشطيبات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>
    <header class="main-header">
        <div class="container navbar">
            <div class="logo-area">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="nav-logo">
                <div class="logo-text">
                    <h1>FINSH</h1>
                    <span class="ar-text">عالم التشطيبات</span>
                </div>
            </div>
            <div class="header-actions">


                <div class="menu-toggle" id="mobile-menu">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
            <nav id="nav-menu">
                <ul class="nav-links">
                    <li><a href="/" class="lang-ar">الرئيسية</a><a href="/" class="lang-en">Home</a>
                    </li>

                    <li class="dropdown">
                        <a href="#" class="lang-ar">خدماتنا <i class="fas fa-chevron-down"></i></a>
                        <a href="#" class="lang-en">Services <i class="fas fa-chevron-down"></i></a>
                        <ul class="dropdown-menu">
                            <li><a href="/paints.html" class="lang-ar">الدهانات والديكور</a><a href="/paints.html"
                                    class="lang-en">Paints & Decor</a></li>
                            <li><a href="/crafts.html" class="lang-ar">المايكرو اسمنت</a><a href="/microcement.html"
                                    class="lang-en">Microcement</a></li>
                            <li><a href="/ceramics.html" class="lang-ar">السيراميك والبورسلين</a><a
                                    href="/ceramics.html" class="lang-en">Ceramics</a></li>
                            <li><a href="/gypsum.html" class="lang-ar">جبس بورد وديكورات</a><a href="/gypsum.html"
                                    class="lang-en">Gypsum Board</a></li>
                            <li><a href="/plumbing-electrical.html" class="lang-ar">سباكة وكهرباء</a><a
                                    href="/plumbing-electrical.html" class="lang-en">Plumbing & Elec</a></li>
                            <li><a href="/plastering.html"><span class="lang-ar">اللياسة والمقاولات</span><span
                                        class="lang-en">Plastering</span></a></li>
                            <li><a href="/insulation.html" class="lang-ar">خدمات العزل</a><a href="/insulation.html"
                                    class="lang-en">Insulation</a></li>
                            <li>
                                <a href="marble-alt.html">
                                    <span class="lang-ar">بديل الرخام والخشب</span>
                                    <span class="lang-en">Marble & Wood Alt</span>
                                </a>
                            </li>
                            <li><a href="/finishing.html" class="lang-ar">ترميم ومقاولات</a><a href="/finishing.html"
                                    class="lang-en">Renovation</a></li>
                        </ul>
                    </li>

                    <li><a href="/store.html" class="lang-ar">المتجر</a><a href="/store.html" class="lang-en">Store</a>
                    <li><a href="{{ route('blog.index') }}" class="lang-ar">المدونات</a><a
                            href="{{ route('blog.index') }}" class="lang-en">Blogs</a>
                    </li>
                    <li><a href="/#about" class="lang-ar">من نحن</a><a href="about.html" class="lang-en">About Us</a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
    <div class="floating-actions">
        <div id="langSwitcher" class="float-btn lang-float" title="Change Language / تغيير اللغة">
            <i class="fas fa-globe"></i>
        </div>

        <a href="https://wa.me/966544028428" class="float-btn whatsapp" target="_blank">
            <i class="fab fa-whatsapp"></i>
        </a>

        <a href="tel:0544028428" class="float-btn phone">
            <i class="fas fa-phone-alt"></i>
        </a>
    </div>
    <section id="hero" class="hero">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <h2 class="lang-ar animate-fade">نحول أحلامك إلى واقع ملموس</h2>
            <h2 class="lang-en animate-fade">Turning your dreams into reality</h2>
            <p class="lang-ar">متخصصون في المايكرو اسمنت، السيراميك، الدهانات، بديل الرخام، والجبس بورد بأعلى معايير
                الجودة.</p>
            <p class="lang-en">Specialists in Microcement, Ceramics, Painting, Marble Alternatives, and Gypsum Board
                with the highest quality standards.</p>
            <div class="cta-buttons">
                <a href="tel:0544028428" class="btn btn-blue lang-ar" target="_blank"> 0544028428</a>
                <a href="tel:0544028428" class="btn btn-blue lang-en" target="_blank">0544028428</a>
                <a href="store.html" class="btn btn-outline lang-ar">تسوق الآن</a>
                <a href="store.html" class="btn btn-outline lang-en">Shop Now</a>
            </div>
        </div>
    </section>
    <section class="page-section blog-details">
        <div class="container">

            {{-- العنوان --}}
            <h1 class="blog-title lang-ar">{{ $blog->title_er }}</h1>
            <h1 class="blog-title lang-en">{{ $blog->title_en }}</h1>

            {{-- الصورة --}}
            @if ($blog->image)
                <div class="blog-image">
                    <img src="{{ asset('storage/' . $blog->image) }}" alt="{{ $blog->title_er }}">
                </div>
            @endif

            {{-- المحتوى --}}
            <div class="blog-content lang-ar">
                {!! $blog->content_er !!}
            </div>

            <div class="blog-content lang-en">
                {!! $blog->content_en !!}
            </div>

            {{-- زر الرجوع --}}
            <div class="blog-back">
                <a href="{{ route('blog.index') }}" class="back-btn lang-ar">
                    ← الرجوع إلى المدونات
                </a>
                <a href="{{ route('blog.index') }}" class="back-btn lang-en">
                    ← Back to Blogs
                </a>
            </div>

        </div>
    </section>
    <style>
        .blog-details {
            padding: 80px 0;
        }

        .blog-title {
            color: var(--heading-color);
            font-size: 34px;
            font-weight: 700;
            margin-bottom: 25px;
            line-height: 1.4;
        }

        .blog-image {
            margin-bottom: 35px;
            overflow: hidden;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        }

        .blog-image img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            transition: transform .4s ease;
        }

        .blog-image img:hover {
            transform: scale(1.05);
        }

        .blog-content {
            color: black;
            font-size: 17px;
            line-height: 2.1;
            background: rgba(255, 255, 255, 0.03);
            padding: 30px;
            border-radius: 16px;
        }

        .blog-content p {
            margin-bottom: 20px;
        }

        .blog-content h2,
        .blog-content h3,
        .blog-content h4 {
            color: #fff;
            margin: 30px 0 15px;
        }

        .blog-content ul {
            padding-inline-start: 20px;
            margin-bottom: 20px;
        }

        .blog-content li {
            margin-bottom: 10px;
        }

        /* زر الرجوع */
        .blog-back {
            margin-top: 50px;
        }

        .back-btn {
            display: inline-block;
            padding: 12px 26px;
            border-radius: 50px;
            background: linear-gradient(135deg, #0a58ca, #084298);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(10, 88, 202, 0.45);
        }

        /* RTL ضبط بسيط */
        html[dir="rtl"] .blog-title {
            text-align: right;
        }

        html[dir="rtl"] .blog-content {
            text-align: right;
        }
    </style>

    <section id="vision" class="vision-section reveal">
        <div class="container">
            <h2 class="lang-ar">نساهم في تحقيق رؤية المملكة 2030</h2>
            <h2 class="lang-en">Contributing to Saudi Vision 2030</h2>
            <p class="lang-ar">نلتزم بتطوير قطاع التشطيبات بأيدي وطنية وخبرات عالمية لتواكب النهضة العمرانية في
                المملكة.
            </p>
            <p class="lang-en">We are committed to the Saudi urban renaissance through our global expertise.</p>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container footer-content">
            <div class="legal-footer">
                <p class="lang-ar">جميع الحقوق محفوظة © 2026 لـ <strong>مؤسسة حلوه مبارك السبيعي للمقاولات</strong></p>
                <p class="lang-en">Copyright © 2026 <strong>Helwa Mubarak Al-Subaie Contracting Est.</strong></p>
                <p class="lang-ar" style="font-size: 12px; opacity: 0.7;">سجل تجاري رقم: [7049847564]</p>

            </div>

            <!-- قسم السوشيال ميديا في الفوتر -->
            <div class="footer-social">
                <a href="رابط_سناب_شات" target="_blank" title="Snapchat"><i class="fab fa-snapchat"></i></a>
                <a href="https://www.instagram.com/lmltshtyb?igsh=ZDhkb2dzMml0NGp0" target="_blank"
                    title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="رابط_تيك_توك" target="_blank" title="TikTok"><i class="fab fa-tiktok"></i></a>
            </div>
        </div>
    </footer>

    <script src="{{ asset('script.js') }}"></script>
</body>

</html>
