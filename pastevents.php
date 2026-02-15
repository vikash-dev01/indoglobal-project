<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Indo Global Cultural Forum</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flag-icon-css/css/flag-icon.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
            line-height: 1.6;
            background: url(index_files/croud.png);
        }

        /* Header and Navigation */
        header {
            background: linear-gradient(to right, #00264d, #004080);
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .logo {
            display: flex;
            align-items: center;
        }

        .logo img {
            height: 50px;
            margin-right: 10px;
        }

        .logo-text {
            font-family: 'Playfair Display', serif;
        }

        .logo-text h1 {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        .logo-text span {
            color: #FFC107;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 25px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        nav ul li a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background: #FFC107;
            left: 0;
            bottom: -5px;
            transition: width 0.3s;
        }

        nav ul li a:hover:after {
            width: 100%;
        }

        nav ul li a:hover {
            color: #FFC107;
        }

        /* Full-screen Slider */
        .slider-container {
            height: 100vh;
            width: 100%;
            position: relative;
            overflow: hidden;
            margin-top: 80px;
            background: url(index_files/painter.png);
        }

        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .slide.active {
            opacity: 1;
        }

        .slide img {
            max-width: 100%;
            max-height: 100%;
            width: auto;
            height: auto;
            object-fit: contain;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
            border-radius: 5px;
        }

        .slider-controls {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            z-index: 10;
        }

        .slider-controls button {
            background: rgba(0, 38, 77, 0.7);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
        }

        .slider-controls button:hover {
            background: rgba(0, 64, 128, 0.9);
            transform: scale(1.1);
        }

        .slide-indicators {
            position: absolute;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            z-index: 10;
        }

        .indicator {
            width: 15px;
            height: 15px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .indicator.active {
            background: white;
            transform: scale(1.2);
        }

        /* Main Content with Background Images */
        .main-content {
            padding: 60px 5%;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: #00264d;
            position: relative;
            display: inline-block;
            padding-bottom: 15px;
        }

        .section-title h2:after {
            content: '';
            position: absolute;
            width: 60%;
            height: 3px;
            background: #FFC107;
            bottom: 0;
            left: 20%;
        }

        /* About Section with Background */
        .about {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                        url('https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            padding: 80px 5%;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .about-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .about-content p {
            font-size: 1.1rem;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #FFC107;
            color: #00264d;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn:hover {
            background: #ffd54f;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Events Section */
        .events {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-bottom: 60px;
        }

        .event-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-10px);
        }

        .event-img {
            height: 200px;
            background-size: cover;
            background-position: center;
        }

        .event-content {
            padding: 25px;
        }

        .event-content h3 {
            color: #00264d;
            margin-bottom: 15px;
        }

        .event-content p {
            color: #666;
            margin-bottom: 20px;
        }

        /* News Section with Background */
        .news {
            background: linear-gradient(rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.9)), 
                        url('https://images.unsplash.com/photo-1516306580123-e6e52b1b7b5f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            padding: 80px 5%;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .news-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .news-img {
            height: 180px;
            background-size: cover;
            background-position: center;
        }

        .news-content {
            padding: 25px;
        }

        .news-content h3 {
            color: #00264d;
            margin-bottom: 15px;
        }

        .read-more {
            color: #00264d;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            margin-top: 15px;
        }

        .read-more i {
            margin-left: 5px;
            transition: transform 0.3s ease;
        }

        .read-more:hover i {
            transform: translateX(5px);
        }

        /* New Detailed About Section */
        .detailed-about {
            background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)), 
                        url('https://images.unsplash.com/photo-1518998053901-5348d3961a04?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            padding: 80px 5%;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .detailed-about-content {
            max-width: 1000px;
            margin: 0 auto;
        }

        .detailed-about-content p {
            font-size: 1.1rem;
            margin-bottom: 20px;
            text-align: justify;
        }

        /* Support Us Section */
        .support-us {
            background: linear-gradient(rgba(255, 249, 196, 0.95), rgba(255, 249, 196, 0.95)), 
                        url('https://images.unsplash.com/photo-1579621970563-ebec7560ff3e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            padding: 80px 5%;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .support-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .bank-info {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .bank-info h3 {
            color: #00264d;
            margin-bottom: 20px;
            text-align: center;
        }

        .bank-details {
            margin-bottom: 15px;
        }

        .bank-details p {
            margin-bottom: 8px;
            font-size: 1.1rem;
        }

        .bank-details strong {
            color: #00264d;
        }

        .donation-link {
            text-align: center;
            margin: 25px 0;
        }

        .donation-link a {
            display: inline-block;
            background: #00264d;
            color: white;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .donation-link a:hover {
            background: #004080;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .support-message {
            text-align: center;
            font-style: italic;
            margin-top: 30px;
            font-size: 1.2rem;
            color: #00264d;
        }

        /* Video Section with Yellow Background */
        .video-section {
            background-color: #FFEB3B;
            padding: 80px 5%;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            height: 0;
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        .video-placeholder {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #00264d;
            color: white;
            font-size: 1.2rem;
            text-align: center;
            padding: 20px;
            border-radius: 10px;
            cursor: pointer;
        }

        .video-placeholder:hover {
            background: #003366;
        }

        /* Photo Album Section */
        .photo-album {
            padding: 80px 5%;
            background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)), 
                        url('https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .photo-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .photo-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .photo-card:hover {
            transform: translateY(-5px);
        }

        .photo-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        /* PDF Album Section */
        .pdf-album {
            padding: 80px 5%;
            background: linear-gradient(rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.95)), 
                        url('https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=800&q=80') center/cover fixed;
            border-radius: 10px;
            margin-bottom: 60px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .pdf-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .pdf-card {
            text-align: center;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .pdf-card:hover {
            transform: translateY(-5px);
        }

        .pdf-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .pdf-card a {
            color: #00264d;
            text-decoration: none;
            font-weight: 600;
        }

        .pdf-card a:hover {
            text-decoration: underline;
        }

        /* Modal */
        .modal-content {
            border-radius: 10px;
            border: none;
        }

        .modal-header {
            background: #00264d;
            color: white;
            border-bottom: none;
            border-radius: 10px 10px 0 0;
        }

        .modal-title {
            font-weight: 600;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-footer {
            border-top: none;
            padding: 20px 30px;
        }

        /* Footer */
        footer {
            background: #00264d;
            color: white;
            padding: 60px 5% 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-column h3:after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: #FFC107;
            bottom: 0;
            left: 0;
        }

        .footer-column p {
            margin-bottom: 20px;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 12px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #FFC107;
        }

        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            color: white;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: #FFC107;
            color: #00264d;
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            nav ul {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
                font-size: 1.5rem;
                color: white;
                background: none;
                border: none;
                cursor: pointer;
            }
        }

        @media (max-width: 768px) {
            .section-title h2 {
                font-size: 2rem;
            }
            
            .slider-controls button {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
            
            .slide-indicators {
                bottom: 80px;
            }
            
            .bank-details p {
                font-size: 1rem;
            }
            
            .logo-text h1 {
                font-size: 1.5rem;
            }
            
            .logo img {
                height: 40px;
            }
            
            .photo-grid, .pdf-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            }
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
        }

        @media (max-width: 992px) {
            .mobile-menu-btn {
                display: block;
                font-size: 1.5rem;
                color: white;
                background: none;
                border: none;
                cursor: pointer;
            }
            
            nav.active ul {
                display: flex;
                flex-direction: column;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: #00264d;
                padding: 20px;
                box-shadow: 0 5px 10px rgba(0, 0, 0, 0.2);
            }
            
            nav.active ul li {
                margin: 15px 0;
            }
        }
        
        /* Scroll to Top Button */
        .scroll-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: #00264d;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
            visibility: hidden;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .scroll-to-top.visible {
            opacity: 1;
            visibility: visible;
        }
        
        .scroll-to-top:hover {
            background: #004080;
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <!-- Header and Navigation -->
    <header>
        <div class="logo">
            <img src="index_files/logo.png" alt="Indo Global Cultural Forum Logo">
            <div class="logo-text">
                <h1>Indo <span>Global</span></h1>
                <p>Cultural Forum</p>
            </div>
        </div>
        
        <nav id="nav">
            <button class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </button>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="galary.htm">Gallery</a></li>
                <li><a href="upcoming ivent.html">Upcoming Events</a></li>
                <li><a href="classes.html">Past Events</a></li>
                <li><a href="PAPIA GHOSHAL ALL IN ONE (1)_removed.pdf">C.V</a></li>
                <li><a href="contact.html">Contact Us</a></li>
            </ul>
        </nav>
    </header>

    <!-- Full-screen Image Slider -->
    <div class="slider-container">
        <div class="slide active">
            <img src="about us_files/7.118daefa5f2f1ac2a980.jpg" alt="Indonesian Art">
        </div>
        
        <div class="slide">
            <img src="about us_files/1.e98a2fa18d74f953c35d.jpg" alt="Indonesian Art">
        </div>
        
        <div class="slide">
            <img src="about us_files/8.8886c802bed36f921484.jpg" alt="Indonesian Art">
        </div>
        
        <div class="slide">
            <img src="about us_files/9.6208409a86db95c31c50.jpg" alt="Indonesian Temple">
        </div>
         <div class="slide">
            <img src="about us_files/8.b0006fc87a573a0c4d34.jpg" alt="Indonesian Temple">
        </div>
        
        <div class="slide-indicators">
            <div class="indicator active" data-index="0"></div>
            <div class="indicator" data-index="1"></div>
            <div class="indicator" data-index="2"></div>
            <div class="indicator" data-index="3"></div>
        </div>
        
        <div class="slider-controls">
            <button id="prev-btn"><i class="fas fa-chevron-left"></i></button>
            <button id="next-btn"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- About Section with Background -->
        <section class="about">
            <div class="section-title">
                <h2>About Indo Global Cultural Forum</h2>
            </div>
            <div class="about-content">
                <p>About The Indo-Global Cultural Forum Indo Global Cultural Forum stands as a beacon of inspiration and dedication, committed to fostering and preserving the rich tapestry of art and culture across the globe. With an unwavering vision, the forum serves as a platform to uplift and celebrate the boundless creativity of fine artists, artisans, authors, poets, musicians, singers, independent filmmakers, theatre practitioners, and spiritual leaders, among others. The forum also collaborates with like-minded cultural institutions, charity organizations, and practitioners of ancient disciplines such as yoga and spirituality, who continue to enlighten and enrich society through their profound contributions. At the heart of this initiative lies a core belief: art and culture are bridges that unite humanity, transcending borders and creating meaningful connections. The forum not only seeks to promote these gifted individuals but also aims to learn from their vast reservoirs of wisdom. By facilitating knowledge-sharing through curated workshops, exhibitions, performances, and interactive events, the Indo Global Cultural Forum aspires to inspire, educate, and empower a global audience. The driving force behind this noble endeavor is none other than Ms. Papia Ghoshal, the visionary founder and director, whose tireless efforts in the realm of arts span over three decades. Her passionate commitment to nurturing talent began long before the inception of the forum. Over the years, she has meticulously curated numerous cultural events, providing a platform for emerging and established artists alike. With the support of her esteemed literary publication, "The London Miscellany," first founded in 1825, Ms. Ghoshal continues to weave the legacy of this historic magazine into the fabric of contemporary cultural discourse. Today, through the collaborative efforts of the Indo Global Cultural Forum , Ms. Ghoshal envisions an even more ambitious future — a future where the rich heritage of global art and culture is made accessible to all. By sharing the stories, skills, and unparalleled expertise of these exceptionally talented and uniquely gifted individuals, the forum aims to leave an indelible mark on the cultural landscape of the world. It is this profound mission that drives the forum to continuously curate impactful events and initiatives that ignite creativity, inspire innovation, and celebrate the timeless essence of human expression. her magazine In essence, the Indo Global Cultural Forum is more than just an organization; it is a cultural renaissance movement — a living tribute to the power of art to uplift, unite, and transform humanity. Through its unwavering commitment to preserving the legacies of the past while nurturing the potential of the present, the forum invites the world to partake in this glorious journey of artistic discovery and cultural enlightenment. "The London Miscellany', first founded in 1825. Currently, with the helping hands of Indo Global Cultural Forum, she visualises a much higher goal to support the global audience by sharing the knowledge of these amazing, rare, uniquely skillful talented artists from all over the world. </p>
                <a href="about.html" class="btn">Discover More</a>
            </div>
        </section>

        <!-- New Detailed About Section -->
        <section class="detailed-about">
            <div class="section-title">
                <h2>Our Mission & Vision</h2>
            </div>
            <div class="detailed-about-content">
                <p>Indo-Global Cultural Forum stands as a beacon of inspiration and dedication, committed to fostering and preserving the rich tapestry of art and culture across the globe. At the heart of this initiative lies a core belief: art and culture are bridges that unite humanity, transcending borders and creating meaningful connections. The driving force behind this noble endeavour is Ms Papia Ghoshal, the visionary founder and director of this charity organisation, solely dedicated to supporting artists from all spheres.</p>
                
                <p>In essence, the Indo-Global Cultural Forum is more than just an organisation; it is a cultural renaissance movement, a living tribute to the power of art to uplift, unite, and transform humanity. Its primary focus is to promote and support fine artists, dancers, artisans, authors, poets, musicians, singers, independent filmmakers, film technicians, theatre activists, yoga teachers, chefs making delicious art of living through the stomach, tea, coffee, breweries and wine makers, spiritual masters, and other institutions linked to promote art and culture.</p>
                
                <p>The aim is not only to inspire these artists by providing them with prestigious platforms to showcase their expertise but also to learn from their remarkable talents, encouraging them to share their experiences through workshops. Over the years, the Forum, as well as Ms Ghoshal, as a well-known philanthropist, has organised numerous cultural programs. Artist Papia Ghoshal has been passionately serving this community for the past 30 years through her individual efforts, curating and executing various festivals in collaboration with The London Miscellany, the art & literary magazine, founded in 1825.</p>
                
                <p>She now envisions a greater mission: to connect and support a global audience by sharing the knowledge and brilliance of rare, uniquely skilled, and talented artists from around the world. She takes the opportunity to thank all the companies and kind-hearted art lovers who have come forward to inspire Indo-Global Cultural Forum to achieve this goal to make this world a positive place through the beauty of art and music.</p>
            </div>
        </section>

        <!-- Support Us Section -->
        <section class="support-us">
            <div class="section-title">
                <h2>Support Our Mission</h2>
            </div>
            <div class="support-content">
                <div class="bank-info">
                    <h3>Support our efforts to support artists</h3>
                    <div class="bank-details">
                        <p><strong>Company Charity Number:</strong> 92574314</p>
                        <p><strong>International Bank A/C Number:</strong> GB21HBUK40182292574314</p>
                        <p><strong>Branch Identifier Code:</strong> HBUKGB4167F</p>
                        <p><strong>Sort Code:</strong> 40-18-22</p>
                        <p><strong>Account Number:</strong> 92574314</p>
                    </div>
                    
                    <div class="donation-link">
                        <a href="https://buy.stripe.com/6oUcN431x8aN5iIahUcV202" target="_blank">Kindly use this link </a>
                    </div>
                    
                    <p class="support-message">Artists need support while they are still alive. Thanks for your kindness and support.</p>
                </div>
            </div>
        </section>

        <!-- Photo Album Section -->
        <section class="photo-album">
            <div class="section-title">
                <h2>Photo Album</h2>
            </div>
            <div class="photo-grid">
                <div class="photo-card">
                    <img src="past events/ART PRAGUE 2013.jpg" alt="ART PRAGUE 2013">
                </div>
                <div class="photo-card">
                    <img src="past events/BHUTAN Tantra, the space 2.jpg" alt="BHUTAN Tantra, the space 2">
                </div>
              <div class="photo-card">
                    <img src="past events/BHUTAN Tantra, the space.jpg" alt="BHUTAN Tantra, the space">
              </div>
                
                <div class="photo-card">
                  <img src="past events/Galerie Lapidarium - Passions of.jpg" alt="Galerie Lapidarium - Passions of">
                </div>
                <div class="photo-card">
                  <img src="past events/ICCR, Tantra, Shunya.jpg" alt="ICCR, Tantra, Shunya">
                </div>
              <div class="photo-card">
                <img src="past events/INCITE, The Phoenix Club, Poetry.jpg" alt="INCITE, The Phoenix Club, Poetry">
              </div>
                
                <div class="photo-card">
                  <img src="past events/London Miscellany Invitation Car.jpg" alt="London Miscellany Invitation">
                </div>
                <div class="photo-card"></div>
                <div class="photo-card">
                  <img src="past events/Papia Ghoshal - Observation.jpg" alt="Papia Ghoshal - Observation">
                </div>
                <div class="photo-card">
                  <img src="past events/Sri Lanka Goethe Institut.jpg" alt="Sri Lanka Goethe Institut">
                </div>
              <div class="photo-card">
                <img src="past events/The Foer, Indian Embassy, Berlin.jpg" alt="The Foer, Indian Embassy, Berlin">
              </div>
            </div>
        </section>

        <!-- PDF Album Section -->
        <section class="pdf-album">
            <div class="section-title">
                <h2>PDF Album</h2>
            </div>
            <div class="pdf-grid">
                <div class="pdf-card">
                    <a href="past events/by SMB Group PR.pdf"><br>
                    PRESS RELEASE PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/Galerie Lapidarium - Passions of India 2007.pdf"><br>
                    THE EMBASSY OF INDIA PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/Gallery Lapidarium - Z_ena v poezii 2007.pdf"><br> 
                    Ramova street, Prague PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/ICCR Indian Council For Cultural Relations.pdf">                    Indian Council For Cultural Relations PDF                  </a>              </div>
                <div class="pdf-card">
                    <a href="past events/LONDON NEHRU CENTRE Tanntra the void.pdf"><br>
                    London Miscellany Exibition PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/Miroslav Klivar.pdf"><br>
                    The art of feelings PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/The Upper Gallery LONDON, PASSIONS OF INDIA.pdf"><br>
                    TRESP and TRESPASS MAGAZINE PDF
                  </a>
              </div>
                <div class="pdf-card">
                    <a href="past events/Upper Gallery, London 2007.pdf"><br>
                    PRESS RELEASE PDF
                  </a>
              </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-column">
                <h3>Get In Touch</h3>
                <p><i class="fas fa-map-marker-alt"></i> Suite 310e Sterling House, East Wing, Langston Road, Loughton, Essex, United Kingdom, IG10 3TS</p>
                <p><i class="fas fa-map-marker-alt"></i> Elišky Přemyslovny 414 Zbraslav. Prague 156 00</p>
                <p><i class="fas fa-map-marker-alt"></i> Golf Gardens Park 60/128 H.P. Dutta Lane Kolkata 700033</p>
                <p><i class="fas fa-phone-alt"></i> +44 773 196 0544</p>
                <p><i class="fas fa-envelope"></i> papiaghoshal@gmail.com</p>
                <div class="social-links">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            
            <div class="footer-column">
                <h3>Quick Links</h3>
                <ul class="footer-links">
                    <li><a href="index.html">Home</a></li>
                    <li><a href="about.html">About Us</a></li>
                    <li><a href="galary.htm">Gallery</a></li>
                    <li><a href="upcoming ivent.html">Upcoming Events</a></li>
                    <li><a href="classes.html">Past Events</a></li>
                    <li><a href="DOC-20240824-WA0005..pdf.pdf">C.V</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                </ul>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2023 Indo Global Cultural Forum. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <div class="scroll-to-top" id="scrollToTop">
        <i class="fas fa-arrow-up"></i>
    </div>

    <!-- Bootstrap JS for Modal -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Slider functionality
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const indicators = document.querySelectorAll('.indicator');
            const prevBtn = document.getElementById('prev-btn');
            const nextBtn = document.getElementById('next-btn');
            let currentSlide = 0;
            let slideInterval;

            // Function to show a specific slide
            function showSlide(n) {
                slides.forEach(slide => slide.classList.remove('active'));
                indicators.forEach(indicator => indicator.classList.remove('active'));
                
                currentSlide = (n + slides.length) % slides.length;
                
                slides[currentSlide].classList.add('active');
                indicators[currentSlide].classList.add('active');
            }

            // Function to go to next slide
            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            // Function to go to previous slide
            function prevSlide() {
                showSlide(currentSlide - 1);
            }

            // Start auto sliding
            function startSlideShow() {
                slideInterval = setInterval(nextSlide, 5000);
            }

            // Stop auto sliding
            function stopSlideShow() {
                clearInterval(slideInterval);
            }

            // Event listeners for buttons
            nextBtn.addEventListener('click', function() {
                stopSlideShow();
                nextSlide();
                startSlideShow();
            });

            prevBtn.addEventListener('click', function() {
                stopSlideShow();
                prevSlide();
                startSlideShow();
            });

            // Event listeners for indicators
            indicators.forEach(indicator => {
                indicator.addEventListener('click', function() {
                    stopSlideShow();
                    const slideIndex = parseInt(this.getAttribute('data-index'));
                    showSlide(slideIndex);
                    startSlideShow();
                });
            });

            // Pause slideshow when user hovers over slider
            const sliderContainer = document.querySelector('.slider-container');
            sliderContainer.addEventListener('mouseenter', stopSlideShow);
            sliderContainer.addEventListener('mouseleave', startSlideShow);

            // Start the slideshow
            startSlideShow();
            
            // Mobile menu toggle
            const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
            const nav = document.getElementById('nav');
            
            mobileMenuBtn.addEventListener('click', function() {
                nav.classList.toggle('active');
            });

            // Scroll to top functionality
            const scrollToTopBtn = document.getElementById('scrollToTop');
            
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    scrollToTopBtn.classList.add('visible');
                } else {
                    scrollToTopBtn.classList.remove('visible');
                }
            });
            
            scrollToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html>