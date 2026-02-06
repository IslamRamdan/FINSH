<!DOCTYPE html>
<html lang="ar" dir="rtl" id="mainHtml">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FINSH | عالم التشطيبات</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&family=Poppins:wght@400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>

<body>



    <header class="main-header">
        <div class="container navbar">
            <div class="logo-area">
                <img src="images/logo.png" alt="Logo" class="nav-logo">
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
                                <a href="/marble-alt.html">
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
    <section id="blogs" class="blogs-section reveal">
        <div class="container">

            <h2 class="section-title lang-ar">أحدث المدونات</h2>
            <h2 class="section-title lang-en">Latest Blogs</h2>

            <div class="blogs-grid">

                @foreach ($blogs as $blog)
                    <div class="blog-card">

                        <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog">

                        <div class="blog-content">
                            <h3 class="lang-ar">{{ $blog->title_er }}</h3>
                            <h3 class="lang-en">{{ $blog->title_en }}</h3>

                            <p class="lang-ar">
                                {{ Str::limit(strip_tags($blog->content_er), 100) }}
                            </p>
                            <p class="lang-en">
                                {{ Str::limit(strip_tags($blog->content_en), 100) }}
                            </p>

                            <a href="{{ route('blog.show', $blog->id) }}" class="read-more lang-ar">اقرأ المزيد</a>

                            <a href="{{ route('blog.show', $blog->id) }}" class="read-more lang-en">Read More</a>
                        </div>

                    </div>
                @endforeach

            </div>

            <div class="pagination-wrapper">
                {{ $blogs->links('pagination::bootstrap-4') }}
            </div>

            <style>
                .pagination-wrapper {
                    margin: 60px 0 30px;
                    display: flex;
                    justify-content: center;
                }

                /* حل مشكلة RTL */
                .pagination {
                    direction: ltr;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                    padding: 10px 16px;
                    background: #fff;
                    border-radius: 50px;
                    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
                }

                /* الزر */
                .pagination .page-item {
                    list-style: none;
                }

                .pagination .page-link {
                    border: none;
                    width: 44px;
                    height: 44px;
                    border-radius: 50%;
                    background: #f1f5f9;
                    color: #1f2937;
                    font-weight: 600;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    transition: all .25s ease;
                }

                /* Hover */
                .pagination .page-link:hover {
                    background: #0a58ca;
                    color: #fff;
                    transform: translateY(-2px);
                }

                /* Active */
                .pagination .page-item.active .page-link {
                    background: linear-gradient(135deg, #0a58ca, #084298);
                    color: #fff;
                    box-shadow: 0 6px 15px rgba(10, 88, 202, 0.4);
                }

                /* Disabled */
                .pagination .page-item.disabled .page-link {
                    opacity: .4;
                    cursor: not-allowed;
                }
            </style>
        </div>
    </section>

    <style>
        .blogs-section {
            padding: 80px 0;
            background: #f9f9f9;
            text-align: center;
        }

        .blogs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .blog-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
            transition: transform .3s ease;
        }

        .blog-card:hover {
            transform: translateY(-8px);
        }

        .blog-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .blog-content {
            padding: 20px;
        }

        .blog-content h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .blog-content p {
            font-size: 14px;
            opacity: .8;
            margin-bottom: 15px;
        }

        .read-more {
            color: #0a58ca;
            font-weight: bold;
            text-decoration: none;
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

    <script src="script.js"></script>
</body>

</html>
