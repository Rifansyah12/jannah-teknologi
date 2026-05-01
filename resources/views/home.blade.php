<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Jannah Digital Teknologi - Digital Innovation</title>
    
    <!-- CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            background: linear-gradient(135deg, #0a0a2a, #1a1a4a, #0f0c29);
            color: #fff;
            position: relative;
            min-height: 100vh;
        }

        /* Stars Container */
        .stars-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        /* Static Stars */
        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            animation: twinkle 3s infinite alternate;
        }

        @keyframes twinkle {
            0% { opacity: 0.3; transform: scale(1); }
            100% { opacity: 1; transform: scale(1.2); }
        }

        /* Shooting Stars */
        .shooting-star {
            position: absolute;
            width: 3px;
            height: 3px;
            background: linear-gradient(135deg, #ffffff, #ffdd00, #ffaa00);
            border-radius: 50%;
            box-shadow: 0 0 10px rgba(255,255,255,0.8), 0 0 20px rgba(255,221,0,0.5);
            opacity: 0;
            pointer-events: none;
            z-index: 1;
        }

        .shooting-star::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 100px;
            height: 2px;
            background: linear-gradient(90deg, rgba(255,255,255,0.8), rgba(255,221,0,0.4), transparent);
            transform: translateY(-50%);
            border-radius: 2px;
        }

        .shooting-star::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            width: 150px;
            height: 1px;
            background: linear-gradient(90deg, rgba(255,255,255,0.4), rgba(255,221,0,0.2), transparent);
            transform: translateY(-50%);
            filter: blur(2px);
        }

        .shooting-star.small { width: 2px; height: 2px; }
        .shooting-star.small::before { width: 60px; height: 1px; }
        .shooting-star.small::after { width: 100px; }

        .shooting-star.medium { width: 3px; height: 3px; }
        .shooting-star.medium::before { width: 120px; height: 2px; }
        .shooting-star.medium::after { width: 180px; }

        .shooting-star.large { width: 5px; height: 5px; }
        .shooting-star.large::before { width: 180px; height: 3px; }
        .shooting-star.large::after { width: 250px; }

        @keyframes shootStar {
            0% { transform: translateX(0) translateY(0) rotate(25deg); opacity: 1; }
            30% { opacity: 1; }
            100% { transform: translateX(-500px) translateY(300px) rotate(25deg); opacity: 0; }
        }

        @keyframes shootStarDiagonal {
            0% { transform: translateX(0) translateY(0) rotate(-20deg); opacity: 1; }
            30% { opacity: 1; }
            100% { transform: translateX(400px) translateY(300px) rotate(-20deg); opacity: 0; }
        }

        /* Premium Modal Styles - Modern & Elegant */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(20px);
            animation: modalOverlayFade 0.3s ease;
        }
        
        @keyframes modalOverlayFade {
            from { opacity: 0; backdrop-filter: blur(0px); }
            to { opacity: 1; backdrop-filter: blur(20px); }
        }
        
        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 550px;
            background: linear-gradient(135deg, rgba(20, 15, 45, 0.98), rgba(30, 25, 55, 0.98));
            backdrop-filter: blur(30px);
            border: 1px solid rgba(0, 242, 254, 0.3);
            border-radius: 32px;
            padding: 0;
            overflow: hidden;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(0, 242, 254, 0.1);
            animation: modalContentPop 0.4s cubic-bezier(0.34, 1.2, 0.64, 1);
        }
        
        @keyframes modalContentPop {
            from {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1);
            }
        }
        
        .modal-large {
            max-width: 650px;
        }
        
        /* Modal Header */
        .modal-header {
            position: relative;
            padding: 30px 30px 0 30px;
            text-align: center;
        }
        
        .modal-close {
            position: absolute;
            right: 20px;
            top: 20px;
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s;
            z-index: 10;
            font-size: 20px;
            color: rgba(255,255,255,0.7);
        }
        
        .modal-close:hover {
            background: rgba(0, 242, 254, 0.3);
            color: #00f2fe;
            transform: rotate(90deg);
        }
        
        .modal-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            background: linear-gradient(135deg, rgba(0, 242, 254, 0.2), rgba(102, 126, 234, 0.2));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid rgba(0, 242, 254, 0.5);
        }
        
        .modal-icon i {
            font-size: 40px;
            background: linear-gradient(135deg, #00f2fe, #667eea);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        /* Modal Image */
        .modal-image-wrapper {
            position: relative;
            width: 100%;
            height: 260px;
            overflow: hidden;
        }
        
        .modal-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }
        
        .modal-image-wrapper:hover .modal-image {
            transform: scale(1.05);
        }
        
        .modal-image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 100px;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
        }
        
        /* Modal Profile Image */
        .modal-profile-wrapper {
            text-align: center;
            padding: 30px 30px 0 30px;
            margin-top: 20px;
        }
        
        .modal-profile-image {
            width: 130px;
            height: 130px;
            margin: 0 auto;
            position: relative;
        }
        
        .modal-profile-image img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #00f2fe;
            box-shadow: 0 0 30px rgba(0, 242, 254, 0.4);
        }
        
        .profile-status {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 20px;
            height: 20px;
            background: #00f2fe;
            border-radius: 50%;
            border: 2px solid #1a1a4a;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.2); opacity: 0.7; }
        }
        
        /* Modal Body */
        .modal-body {
            padding: 25px 30px 35px 30px;
        }
        
        .modal-title {
            font-size: 1.8rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #ffffff, #00f2fe);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.5px;
        }
        
        .modal-badge {
            display: inline-block;
            padding: 6px 20px;
            background: linear-gradient(135deg, rgba(0, 242, 254, 0.15), rgba(102, 126, 234, 0.15));
            border: 1px solid rgba(0, 242, 254, 0.4);
            border-radius: 50px;
            font-size: 0.85rem;
            color: #00f2fe;
            margin-bottom: 20px;
            text-align: center;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
            font-weight: 500;
            backdrop-filter: blur(5px);
        }
        
        .modal-description {
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.7;
            margin-bottom: 20px;
            text-align: center;
            font-size: 0.95rem;
        }
        
        .modal-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(0, 242, 254, 0.5), rgba(102, 126, 234, 0.5), transparent);
            margin: 20px 0;
        }
        
        /* Modal Info Grid */
        .modal-info-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }
        
        .info-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 12px 18px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: all 0.3s;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .info-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(0, 242, 254, 0.2);
            transform: translateX(5px);
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, rgba(0, 242, 254, 0.15), rgba(102, 126, 234, 0.15));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .info-icon i {
            font-size: 18px;
            color: #00f2fe;
        }
        
        .info-content {
            flex: 1;
        }
        
        .info-label {
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        
        .info-value {
            font-size: 0.95rem;
            color: rgba(255, 255, 255, 0.9);
            font-weight: 500;
        }
        
        .info-value a {
            color: #00f2fe;
            text-decoration: none;
        }
        
        .info-value a:hover {
            text-decoration: underline;
        }
        
        /* Modal Social Links */
        .modal-social-links {
            display: flex;
            gap: 15px;
            margin-top: 25px;
            justify-content: center;
        }
        
        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 24px;
            background: linear-gradient(135deg, rgba(0, 242, 254, 0.1), rgba(102, 126, 234, 0.1));
            border: 1px solid rgba(0, 242, 254, 0.3);
            border-radius: 50px;
            color: #00f2fe;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .social-btn:hover {
            background: linear-gradient(135deg, #00f2fe, #667eea);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 242, 254, 0.3);
            border-color: transparent;
        }
        
        /* Make sure content is above stars */
        .navbar,
        .hero-section,
        .services-section,
        .portfolio-section,
        .features-section,
        .contact-section,
        footer {
            position: relative;
            z-index: 2;
        }

        /* Navbar Styles */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 20px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.3s ease;
            background: rgba(15, 12, 41, 0.95);
            backdrop-filter: blur(10px);
        }

        .navbar.scrolled {
            padding: 15px 5%;
            background: rgba(15, 12, 41, 0.98);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            list-style: none;
        }

        .nav-links a {
            color: #fff;
            text-decoration: none;
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a:hover {
            color: #00f2fe;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.3s;
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .menu-toggle {
            display: none;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 100px 5% 50px;
            position: relative;
            overflow: hidden;
        }

        .hero-content {
            flex: 1;
            z-index: 2;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 20px;
            background: rgba(0, 242, 254, 0.1);
            border: 1px solid #00f2fe;
            border-radius: 50px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .hero-title {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 20px;
            line-height: 1.2;
        }

        .hero-title span {
            display: block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-description {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.8);
            margin-bottom: 30px;
            max-width: 500px;
        }

        .hero-stats {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #00f2fe;
            display: block;
        }

        .stat-label {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.7);
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
        }

        .btn-primary, .btn-secondary {
            padding: 12px 30px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #fff;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .btn-secondary {
            border: 2px solid #00f2fe;
            color: #00f2fe;
        }

        .btn-secondary:hover {
            background: #00f2fe;
            color: #000;
        }

        /* Hero Visual */
        .hero-visual {
            flex: 1;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .cube {
            width: 400px;
            height: 400px;
            position: relative;
            transform-style: preserve-3d;
            animation: rotate 20s linear infinite;
        }

        .cube-face {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(102,126,234,0.3), rgba(118,75,162,0.3));
            border: 2px solid rgba(0,242,254,0.5);
            border-radius: 30px;
            backdrop-filter: blur(10px);
        }

        .cube-face.front { transform: translateZ(200px); }
        .cube-face.back { transform: rotateY(180deg) translateZ(200px); }
        .cube-face.right { transform: rotateY(90deg) translateZ(200px); }
        .cube-face.left { transform: rotateY(-90deg) translateZ(200px); }
        .cube-face.top { transform: rotateX(90deg) translateZ(200px); }
        .cube-face.bottom { transform: rotateX(-90deg) translateZ(200px); }

        @keyframes rotate {
            0% { transform: rotateX(0) rotateY(0); }
            100% { transform: rotateX(360deg) rotateY(360deg); }
        }

        .tech-stack {
            position: absolute;
            bottom: 50px;
            right: 50px;
            display: flex;
            gap: 15px;
        }

        .tech-item {
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            backdrop-filter: blur(10px);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        /* Services Section */
        .services-section {
            padding: 80px 5%;
            background: linear-gradient(135deg, #0f0c29, #1a1640);
        }

        .section-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-subtitle {
            color: #00f2fe;
            font-size: 0.9rem;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        .section-title {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .section-title span {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .service-card {
            background: rgba(255,255,255,0.05);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            transition: all 0.3s;
        }

        .service-card:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.1);
        }

        .service-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 25px;
        }

        .service-title {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .service-description {
            color: rgba(255,255,255,0.7);
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .service-link {
            color: #00f2fe;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: gap 0.3s;
        }

        .service-link:hover {
            gap: 15px;
        }

        /* Portfolio Section */
        .portfolio-section {
            padding: 80px 5%;
            background: linear-gradient(135deg, #1a1640, #0f0c29);
        }

        .portfolio-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }

        .portfolio-item {
            position: relative;
            height: 300px;
            border-radius: 15px;
            overflow: hidden;
            cursor: pointer;
        }

        .portfolio-image {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            transition: transform 0.3s;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .portfolio-item:hover .portfolio-image {
            transform: scale(1.1);
        }

        .portfolio-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            padding: 30px;
            transform: translateY(100%);
            transition: transform 0.3s;
        }

        .portfolio-item:hover .portfolio-overlay {
            transform: translateY(0);
        }

        .portfolio-title {
            font-size: 1.3rem;
            margin-bottom: 5px;
        }

        .portfolio-category {
            color: #00f2fe;
            font-size: 0.9rem;
        }

        /* Features Section (Team) */
        .features-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            padding: 80px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .feature-item {
            text-align: center;
            padding: 30px;
            background: rgba(255,255,255,0.05);
            border-radius: 20px;
            transition: all 0.3s;
            cursor: pointer;
        }

        .feature-item:hover {
            transform: translateY(-10px);
            background: rgba(255,255,255,0.1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 35px;
            margin: 0 auto 20px;
        }

        .feature-icon img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .feature-title {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        .feature-description {
            color: rgba(255,255,255,0.7);
        }

        /* Contact Section */
        .contact-section {
            padding: 80px 5%;
            background: linear-gradient(135deg, #0f0c29, #1a1640);
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            background: rgba(255,255,255,0.05);
            border-radius: 30px;
            padding: 50px;
        }

        .contact-info h3 {
            font-size: 2rem;
            margin-bottom: 20px;
        }

        .contact-info h3 span {
            color: #00f2fe;
        }

        .contact-info p {
            color: rgba(255,255,255,0.7);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .contact-details {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .contact-detail {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .detail-icon {
            width: 50px;
            height: 50px;
            background: rgba(0,242,254,0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #00f2fe;
        }

        .detail-text h4 {
            margin-bottom: 5px;
        }

        .detail-text p {
            margin: 0;
            color: rgba(255,255,255,0.7);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-control {
            width: 100%;
            padding: 15px 20px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            transition: all 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: #00f2fe;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.5);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        /* Portfolio Placeholder */
        .portfolio-placeholder {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px;
            background: rgba(255,255,255,0.05);
            border-radius: 15px;
        }
        
        .portfolio-placeholder i {
            font-size: 4rem;
            color: #00f2fe;
            margin-bottom: 15px;
        }
        
        .portfolio-placeholder p {
            color: rgba(255,255,255,0.7);
            font-size: 1.1rem;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 30px;
            background: rgba(0,0,0,0.3);
            color: rgba(255,255,255,0.6);
            position: relative;
            z-index: 2;
        }

        /* Responsive */
        @media (max-width: 968px) {
            .hero-section {
                flex-direction: column;
                text-align: center;
            }

            .hero-description {
                margin-left: auto;
                margin-right: auto;
            }

            .hero-stats {
                justify-content: center;
            }

            .hero-buttons {
                justify-content: center;
            }

            .hero-visual {
                margin-top: 50px;
            }

            .cube {
                width: 300px;
                height: 300px;
            }

            .cube-face.front { transform: translateZ(150px); }
            .cube-face.back { transform: rotateY(180deg) translateZ(150px); }
            .cube-face.right { transform: rotateY(90deg) translateZ(150px); }
            .cube-face.left { transform: rotateY(-90deg) translateZ(150px); }
            .cube-face.top { transform: rotateX(90deg) translateZ(150px); }
            .cube-face.bottom { transform: rotateX(-90deg) translateZ(150px); }

            .contact-container {
                grid-template-columns: 1fr;
                padding: 30px;
            }
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .menu-toggle {
                display: block;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .services-grid,
            .portfolio-grid,
            .features-section {
                grid-template-columns: 1fr;
            }

            .tech-stack {
                bottom: -30px;
                right: 20px;
            }

            .tech-item {
                width: 40px;
                height: 40px;
                font-size: 20px;
            }

            /* Modal responsive */
            .modal-content {
                width: 92%;
                max-width: 92%;
            }
            
            .modal-large {
                max-width: 92%;
            }
            
            .modal-title {
                font-size: 1.5rem;
            }
            
            .modal-image-wrapper {
                height: 200px;
            }
            
            .modal-profile-image {
                width: 100px;
                height: 100px;
            }
            
            .modal-body {
                padding: 20px 22px 28px 22px;
            }
            
            .info-card {
                padding: 10px 14px;
            }
            
            .info-icon {
                width: 35px;
                height: 35px;
            }
            
            .info-value {
                font-size: 0.85rem;
            }
            
            .social-btn {
                padding: 8px 18px;
                font-size: 0.85rem;
            }
        }

        @media (max-width: 480px) {
            .modal-body {
                padding: 18px 18px 22px 18px;
            }
            
            .modal-title {
                font-size: 1.3rem;
            }
            
            .modal-badge {
                font-size: 0.75rem;
                padding: 4px 15px;
            }
            
            .modal-description {
                font-size: 0.85rem;
            }
            
            .info-card {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
            
            .info-icon {
                margin: 0 auto;
            }
            
            .modal-social-links {
                flex-direction: column;
                align-items: center;
            }
            
            .social-btn {
                width: 100%;
                justify-content: center;
            }
            
            .modal-icon {
                width: 60px;
                height: 60px;
            }
            
            .modal-icon i {
                font-size: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Stars Container -->
    <div class="stars-container" id="starsContainer"></div>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="logo">Jannah Digital</div>
        <div class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </div>
        <ul class="nav-links" id="navLinks">
            <li><a href="#home">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#portfolio">Portfolio</a></li>
            <li><a href="#contact">Contact</a></li>

            <!-- LOGIN BUTTON -->
            <li>
                <a href="{{ route('login') }}" class="px-4 py-2 rounded-full border border-cyan-400 text-cyan-400 hover:bg-cyan-400 hover:text-black transition">
                    Login
                </a>
            </li>
        </ul>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-crown"></i> Top Digital Agency 2024
            </div>
            <h1 class="hero-title">
                <span>Jannah Digital</span>
                <span>Teknologi 🚀</span>
            </h1>
            <p class="hero-description">
                Web Development Agency from Indonesia. Transform your business ideas into powerful web applications with JD Technology. We create innovative solutions that drive growth and engagement.
            </p>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">{{ $portfolios->count() }}+</span>
                    <span class="stat-label">Projects</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">98%</span>
                    <span class="stat-label">Satisfaction</span>
                </div>
                <div class="stat-item">
                    <span class="stat-number">{{ $teams->count() }}</span>
                    <span class="stat-label">Experts</span>
                </div>
            </div>
            <div class="hero-buttons">
                <a href="#contact" class="btn-primary">
                    Start Project <i class="fas fa-arrow-right"></i>
                </a>
                <a href="#portfolio" class="btn-secondary">
                    View Portfolio <i class="fas fa-play"></i>
                </a>
            </div>
        </div>
        <div class="hero-visual">
            <div class="cube">
                <div class="cube-face front"></div>
                <div class="cube-face back"></div>
                <div class="cube-face right"></div>
                <div class="cube-face left"></div>
                <div class="cube-face top"></div>
                <div class="cube-face bottom"></div>
            </div>
            <div class="tech-stack">
                <div class="tech-item"><i class="fab fa-laravel"></i></div>
                <div class="tech-item"><i class="fab fa-react"></i></div>
                <div class="tech-item"><i class="fab fa-vuejs"></i></div>
                <div class="tech-item"><i class="fab fa-node"></i></div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="services-section">
        <div class="section-header">
            <div class="section-subtitle">WHAT WE DO BEST</div>
            <h2 class="section-title">Our <span>Services</span></h2>
            <p style="color: rgba(255,255,255,0.6);">Comprehensive digital solutions tailored to your needs</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-globe"></i>
                </div>
                <h3 class="service-title">Web Development</h3>
                <p class="service-description">
                    Custom websites and web applications built with Laravel, React, and modern technologies.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('Web Development', 'Custom websites and web applications built with Laravel, React, and modern technologies. Fast, secure, and scalable solutions.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-mobile-alt"></i>
                </div>
                <h3 class="service-title">Mobile Responsive</h3>
                <p class="service-description">
                    Fully responsive design that works perfectly on all devices with optimal user experience.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('Mobile Responsive', 'Fully responsive design that works perfectly on all devices - desktop, tablet, and mobile with optimal user experience.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-cloud"></i>
                </div>
                <h3 class="service-title">Cloud Solutions</h3>
                <p class="service-description">
                    Scalable cloud infrastructure and management services on AWS, Google Cloud, and Azure.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('Cloud Solutions', 'Scalable cloud infrastructure, deployment, and management services on AWS, Google Cloud, and Azure platforms.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3 class="service-title">SEO Optimization</h3>
                <p class="service-description">
                    Boost your website ranking on search engines with proven SEO strategies.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('SEO Optimization', 'Boost your website ranking on search engines with our proven SEO strategies and techniques.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="service-title">E-Commerce</h3>
                <p class="service-description">
                    Full-featured online stores with secure payment gateways and inventory management.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('E-Commerce', 'Full-featured online stores with secure payment gateways, inventory management, and marketing tools.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="service-title">24/7 Support</h3>
                <p class="service-description">
                    Round-the-clock technical support and maintenance for all your digital products.
                </p>
                <a href="#" class="service-link" onclick="openServiceModal('24/7 Support', 'Round-the-clock technical support and maintenance for all your digital products.'); return false;">
                    Learn More <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio-section">
        <div class="section-header">
            <div class="section-subtitle">OUR WORK</div>
            <h2 class="section-title">Featured <span>Projects</span></h2>
            <p style="color: rgba(255,255,255,0.6);">Real solutions for real businesses</p>
        </div>

        <div class="portfolio-grid">
            @forelse($portfolios as $portfolio)
            <div class="portfolio-item" onclick="openPortfolioModal(
                '{{ addslashes($portfolio->title) }}', 
                '{{ addslashes($portfolio->category ?? 'Web Development') }}', 
                '{{ addslashes($portfolio->description ?? 'No description available') }}',
                '{{ $portfolio->image ? Storage::url($portfolio->image) : '' }}',
                '{{ addslashes($portfolio->technologies ?? '') }}',
                '{{ addslashes($portfolio->client ?? '') }}',
                '{{ addslashes($portfolio->project_url ?? '') }}'
            )">
                <div class="portfolio-image">
                    @if($portfolio->image)
                        <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->title }}">
                    @else
                        <i class="fas fa-code"></i>
                    @endif
                </div>
                <div class="portfolio-overlay">
                    <h3 class="portfolio-title">{{ $portfolio->title }}</h3>
                    <p class="portfolio-category">{{ $portfolio->category ?? 'Web Development' }}</p>
                </div>
            </div>
            @empty
            <div class="portfolio-placeholder">
                <i class="fas fa-folder-open"></i>
                <p>Portfolio data will be added soon</p>
            </div>
            @endforelse
        </div>
    </section>

    <!-- Team Section -->
    <section class="features-section">
        @forelse($teams as $team)
        <div class="feature-item" onclick="openTeamModal(
            '{{ addslashes($team->name) }}', 
            '{{ addslashes($team->profile->position ?? 'Developer') }}', 
            '{{ $team->email ?? 'N/A' }}',
            '{{ $team->profile && $team->profile->photo ? Storage::url($team->profile->photo) : '' }}',
            '{{ addslashes($team->profile->bio ?? 'No bio available') }}',
            '{{ addslashes($team->profile->skills ?? '') }}',
            '{{ addslashes($team->profile->github ?? '') }}',
            '{{ addslashes($team->profile->linkedin ?? '') }}'
        )">
            <div class="feature-icon">
                @if($team->profile && $team->profile->photo)
                    <img src="{{ Storage::url($team->profile->photo) }}">
                @else
                    <i class="fas fa-user"></i>
                @endif
            </div>
            <h3 class="feature-title">{{ $team->name }}</h3>
            <p class="feature-description">{{ $team->profile->position ?? 'Team Member' }}</p>
        </div>
        @empty
        <div class="feature-item">
            <div class="feature-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3 class="feature-title">Our Team</h3>
            <p class="feature-description">Team data will be added soon</p>
        </div>
        @endforelse
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section">
        <div class="contact-container">
            <div class="contact-info">
                <h3>Let's <span>Create</span> Something Amazing</h3>
                <p>Ready to start your project? Get in touch with us for a free consultation. We'll help you turn your ideas into reality.</p>
                
                <div class="contact-details">
                    <div class="contact-detail">
                        <div class="detail-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="detail-text">
                            <h4>Visit Us</h4>
                            <p>Jakarta, Indonesia</p>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="detail-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="detail-text">
                            <h4>Call Us</h4>
                            <p>+62 812 3456 7890</p>
                        </div>
                    </div>
                    <div class="contact-detail">
                        <div class="detail-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="detail-text">
                            <h4>Email Us</h4>
                            <p>hello@jannahdigital.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <form class="contact-form" id="contactForm">
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Your Name" required>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control" placeholder="Email Address" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" placeholder="Subject">
                </div>
                <div class="form-group">
                    <textarea class="form-control" placeholder="Tell us about your project..." required></textarea>
                </div>
                <button type="submit" class="btn-submit">
                    Send Message <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </section>

    <!-- Service Modal -->
    <div id="serviceModal" class="modal">
        <div class="modal-content">
            <div class="modal-close" onclick="closeServiceModal()">&times;</div>
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3 id="serviceModalTitle" class="modal-title"></h3>
            </div>
            <div class="modal-body">
                <p id="serviceModalDesc" class="modal-description"></p>
            </div>
        </div>
    </div>

    <!-- Portfolio Modal -->
    <div id="portfolioModal" class="modal">
        <div class="modal-content modal-large">
            <div class="modal-close" onclick="closePortfolioModal()">&times;</div>
            <div class="modal-image-wrapper">
                <img id="portfolioModalImg" class="modal-image" src="" alt="Portfolio Image">
                <div class="modal-image-overlay"></div>
            </div>
            <div class="modal-body">
                <h3 id="portfolioModalTitle" class="modal-title"></h3>
                <div class="modal-badge" id="portfolioModalCategory"></div>
                <p id="portfolioModalDesc" class="modal-description"></p>
                <div class="modal-divider"></div>
                <div class="modal-info-grid">
                    <div class="info-card" id="portfolioTechnologiesRow" style="display: none;">
                        <div class="info-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">TECHNOLOGIES</div>
                            <div class="info-value" id="portfolioTechnologies"></div>
                        </div>
                    </div>
                    <div class="info-card" id="portfolioClientRow" style="display: none;">
                        <div class="info-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">CLIENT</div>
                            <div class="info-value" id="portfolioClient"></div>
                        </div>
                    </div>
                    <div class="info-card" id="portfolioUrlRow" style="display: none;">
                        <div class="info-icon">
                            <i class="fas fa-external-link-alt"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">PROJECT URL</div>
                            <div class="info-value"><a href="#" id="portfolioUrl" target="_blank">View Live Project →</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Modal -->
    <div id="teamModal" class="modal">
        <div class="modal-content">
            <div class="modal-close" onclick="closeTeamModal()">&times;</div>
            <div class="modal-profile-wrapper">
                <div class="modal-profile-image">
                    <img id="teamModalImg" src="" alt="Team Member Photo">
                    <div class="profile-status"></div>
                </div>
                <h3 id="teamModalName" class="modal-title"></h3>
                <div class="modal-badge" id="teamModalPosition"></div>
            </div>
            <div class="modal-body">
                <p id="teamModalBio" class="modal-description"></p>
                <div class="modal-divider"></div>
                <div class="modal-info-grid">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">EMAIL</div>
                            <div class="info-value" id="teamModalEmail"></div>
                        </div>
                    </div>
                    <div class="info-card" id="teamSkillsRow" style="display: none;">
                        <div class="info-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="info-content">
                            <div class="info-label">SKILLS</div>
                            <div class="info-value" id="teamModalSkills"></div>
                        </div>
                    </div>
                </div>
                <div class="modal-social-links" id="teamSocialLinks" style="display: none;">
                    <a href="#" id="teamGithubLink" target="_blank" class="social-btn"><i class="fab fa-github"></i> GitHub</a>
                    <a href="#" id="teamLinkedinLink" target="_blank" class="social-btn"><i class="fab fa-linkedin"></i> LinkedIn</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Jannah Digital Teknologi. All rights reserved.</p>
    </footer>

    <script>
        // Create static stars
        function createStars() {
            const starsContainer = document.getElementById('starsContainer');
            if (!starsContainer) return;
            
            const numberOfStars = 250;
            
            for (let i = 0; i < numberOfStars; i++) {
                const star = document.createElement('div');
                star.classList.add('star');
                
                const size = Math.random() * 2 + 1;
                star.style.width = size + 'px';
                star.style.height = size + 'px';
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 5 + 's';
                star.style.animationDuration = (Math.random() * 2 + 2) + 's';
                
                starsContainer.appendChild(star);
            }
        }

        // Create shooting star
        function createShootingStar() {
            const starsContainer = document.getElementById('starsContainer');
            if (!starsContainer) return;
            
            const shootingStar = document.createElement('div');
            shootingStar.classList.add('shooting-star');
            
            const sizes = ['small', 'medium', 'large'];
            const randomSize = sizes[Math.floor(Math.random() * sizes.length)];
            shootingStar.classList.add(randomSize);
            
            const startX = Math.random() * 80 + 10;
            const startY = Math.random() * 30;
            shootingStar.style.left = startX + '%';
            shootingStar.style.top = startY + '%';
            
            const duration = 1 + Math.random() * 1.5;
            const isRightToLeft = Math.random() > 0.5;
            
            if (isRightToLeft) {
                shootingStar.style.animation = `shootStar ${duration}s ease-out forwards`;
            } else {
                shootingStar.style.animation = `shootStarDiagonal ${duration}s ease-out forwards`;
            }
            
            const delay = Math.random() * 15;
            shootingStar.style.animationDelay = delay + 's';
            
            starsContainer.appendChild(shootingStar);
            
            setTimeout(() => {
                if (shootingStar && shootingStar.parentNode) {
                    shootingStar.remove();
                }
            }, (delay + duration) * 1000);
        }

        // Start shooting stars
        function startShootingStars() {
            setInterval(() => {
                createShootingStar();
            }, 4000);
            
            setInterval(() => {
                if (Math.random() > 0.8) {
                    setTimeout(() => createShootingStar(), 100);
                    setTimeout(() => createShootingStar(), 300);
                }
            }, 10000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', () => {
            createStars();
            startShootingStars();
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Mobile menu toggle
        const menuToggle = document.getElementById('menuToggle');
        const navLinks = document.getElementById('navLinks');

        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                if (navLinks.style.display === 'flex') {
                    navLinks.style.display = 'none';
                } else {
                    navLinks.style.display = 'flex';
                    navLinks.style.flexDirection = 'column';
                    navLinks.style.position = 'absolute';
                    navLinks.style.top = '80px';
                    navLinks.style.left = '0';
                    navLinks.style.width = '100%';
                    navLinks.style.backgroundColor = 'rgba(15, 12, 41, 0.95)';
                    navLinks.style.padding = '20px';
                    navLinks.style.gap = '15px';
                    navLinks.style.zIndex = '999';
                }
            });
        }

        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                    if (navLinks.style.display === 'flex') {
                        navLinks.style.display = 'none';
                    }
                }
            });
        });

        // Modal Functions
        function openServiceModal(title, description) {
            document.getElementById('serviceModalTitle').innerText = title;
            document.getElementById('serviceModalDesc').innerText = description;
            document.getElementById('serviceModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeServiceModal() {
            document.getElementById('serviceModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function openPortfolioModal(title, category, description, imageUrl, technologies, client, projectUrl) {
            document.getElementById('portfolioModalTitle').innerText = title;
            document.getElementById('portfolioModalCategory').innerText = category;
            document.getElementById('portfolioModalDesc').innerText = description;
            
            const modalImg = document.getElementById('portfolioModalImg');
            if (imageUrl && imageUrl !== '') {
                modalImg.src = imageUrl;
            } else {
                modalImg.src = 'https://placehold.co/600x400/667eea/white?text=' + encodeURIComponent(title);
            }
            
            const techRow = document.getElementById('portfolioTechnologiesRow');
            if (technologies && technologies.trim() !== '') {
                document.getElementById('portfolioTechnologies').innerHTML = technologies;
                techRow.style.display = 'flex';
            } else {
                techRow.style.display = 'none';
            }
            
            const clientRow = document.getElementById('portfolioClientRow');
            if (client && client.trim() !== '') {
                document.getElementById('portfolioClient').innerHTML = client;
                clientRow.style.display = 'flex';
            } else {
                clientRow.style.display = 'none';
            }
            
            const urlRow = document.getElementById('portfolioUrlRow');
            if (projectUrl && projectUrl.trim() !== '') {
                const urlLink = document.getElementById('portfolioUrl');
                urlLink.href = projectUrl;
                urlRow.style.display = 'flex';
            } else {
                urlRow.style.display = 'none';
            }
            
            document.getElementById('portfolioModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closePortfolioModal() {
            document.getElementById('portfolioModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        function openTeamModal(name, position, email, photoUrl, bio, skills, github, linkedin) {
            document.getElementById('teamModalName').innerText = name;
            document.getElementById('teamModalPosition').innerText = position;
            document.getElementById('teamModalEmail').innerHTML = email;
            
            if (bio && bio.trim() !== '') {
                document.getElementById('teamModalBio').innerHTML = bio;
            } else {
                document.getElementById('teamModalBio').innerHTML = 'No bio available';
            }
            
            const modalImg = document.getElementById('teamModalImg');
            if (photoUrl && photoUrl !== '') {
                modalImg.src = photoUrl;
            } else {
                modalImg.src = 'https://ui-avatars.com/api/?name=' + encodeURIComponent(name) + '&background=00f2fe&color=fff&size=130';
            }
            
            const skillsRow = document.getElementById('teamSkillsRow');
            if (skills && skills.trim() !== '') {
                document.getElementById('teamModalSkills').innerHTML = skills;
                skillsRow.style.display = 'flex';
            } else {
                skillsRow.style.display = 'none';
            }
            
            const socialDiv = document.getElementById('teamSocialLinks');
            const githubLink = document.getElementById('teamGithubLink');
            const linkedinLink = document.getElementById('teamLinkedinLink');
            
            let hasSocial = false;
            
            if (github && github.trim() !== '') {
                githubLink.href = github;
                githubLink.style.display = 'inline-flex';
                hasSocial = true;
            } else {
                githubLink.style.display = 'none';
            }
            
            if (linkedin && linkedin.trim() !== '') {
                linkedinLink.href = linkedin;
                linkedinLink.style.display = 'inline-flex';
                hasSocial = true;
            } else {
                linkedinLink.style.display = 'none';
            }
            
            socialDiv.style.display = hasSocial ? 'flex' : 'none';
            
            document.getElementById('teamModal').style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function closeTeamModal() {
            document.getElementById('teamModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
                document.body.style.overflow = 'auto';
            }
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.modal').forEach(modal => {
                    if (modal.style.display === 'block') {
                        modal.style.display = 'none';
                        document.body.style.overflow = 'auto';
                    }
                });
            }
        });

        // Form submission
        const contactForm = document.getElementById('contactForm');
        if (contactForm) {
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const inputs = this.querySelectorAll('input[required], textarea[required]');
                let isValid = true;
                
                inputs.forEach(input => {
                    if (!input.value.trim()) {
                        isValid = false;
                        input.style.borderColor = '#ff4444';
                        
                        setTimeout(() => {
                            input.style.borderColor = 'rgba(0,242,254,0.2)';
                        }, 3000);
                    }
                });
                
                if (isValid) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
                    submitBtn.disabled = true;
                    
                    setTimeout(() => {
                        const successMessage = document.createElement('div');
                        successMessage.className = 'success-message';
                        successMessage.innerHTML = '<i class="fas fa-check-circle"></i> Thank you! We\'ll contact you soon.';
                        successMessage.style.cssText = `
                            margin-top: 20px;
                            padding: 15px;
                            background: rgba(0,242,254,0.1);
                            border: 1px solid #00f2fe;
                            border-radius: 12px;
                            color: #00f2fe;
                            text-align: center;
                        `;
                        
                        this.appendChild(successMessage);
                        this.reset();
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                        
                        setTimeout(() => {
                            successMessage.remove();
                        }, 5000);
                    }, 2000);
                }
            });
        }
    </script>
</body>
</html>