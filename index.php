<?php
session_start();

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: browse.php');
    exit();
}

require_once 'includes/db.php';
require_once 'includes/auth-functions.php';

$error = '';
$success = '';

// Handle authentication only if it's the auth.php page
if (basename($_SERVER['PHP_SELF']) == 'auth.php') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['login'])) {
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            
            $user = loginUser($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['subscription'] = $user['subscription_type'];
                
                header('Location: browse.php');
                exit();
            } else {
                $error = 'Invalid email or password';
            }
        }
        
        if (isset($_POST['register'])) {
            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($password !== $confirm_password) {
                $error = 'Passwords do not match';
            } elseif (registerUser($username, $email, $password)) {
                $success = 'Registration successful! Please login.';
            } else {
                $error = 'Registration failed. Email or username might already exist.';
            }
        }
    }
}

// Get current page to determine which layout to show
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php 
        if ($current_page == 'index.php' || $current_page == '') {
            echo 'Netflix Pakistan - Watch TV Shows Online, Watch Movies Online';
        } else {
            echo 'Netflix';
        }
        ?>
    </title>
    <link rel="icon" href="https://assets.nflxext.com/us/ffe/siteui/common/icons/nficon2016.ico">
    <style>
        /* Netflix Global Styles */
        :root {
            --netflix-red: #e50914;
            --netflix-red-dark: #b20710;
            --netflix-black: #000000;
            --netflix-dark: #141414;
            --netflix-gray: #303030;
            --netflix-light-gray: #757575;
            --netflix-white: #ffffff;
            --black-transparent: rgba(0, 0, 0, 0.75);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            color: var(--netflix-white);
            line-height: 1.6;
            overflow-x: hidden;
            background-color: var(--netflix-black);
        }
        
        /* Netflix Logo */
        .netflix-logo {
            fill: var(--netflix-red);
        }
        
        /* Common Button Styles */
        .netflix-btn {
            background: var(--netflix-red);
            color: var(--netflix-white);
            border: none;
            border-radius: 5px;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
            text-decoration: none;
        }
        
        .netflix-btn:hover {
            background: var(--netflix-red-dark);
        }
        
        /* Language Selector */
        .language-selector {
            background: transparent;
            color: var(--netflix-white);
            border: 1px solid var(--netflix-light-gray);
            padding: 8px 16px;
            border-radius: 2px;
            font-size: 16px;
            cursor: pointer;
        }
        
        /* ===== HOMEPAGE STYLES ===== */
        <?php if ($current_page == 'index.php' || $current_page == ''): ?>
        body.homepage {
            background: 
                linear-gradient(to bottom, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.8) 100%),
                url('https://assets.nflxext.com/ffe/siteui/vlv3/9d3533b2-0e2b-40b2-95e0-ecd7979cc88b/a3873901-5b7c-46eb-b9fa-12fea5197bd3/IN-en-20240311-popsignuptwoweeks-perspective_alpha_website_large.jpg');
            min-height: 100vh;
        }
        
        /* Netflix Header */
        .netflix-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 28px 56px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            background: linear-gradient(to bottom, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
            transition: all 0.3s ease;
        }
        
        .netflix-header.scrolled {
            background: var(--netflix-black);
            padding: 20px 56px;
        }
        
        .netflix-header .logo-container {
            width: 148px;
            height: 40px;
        }
        
        .netflix-header .netflix-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .header-buttons {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .signin-btn {
            padding: 10px 20px;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
        }
        
        /* Netflix Hero Section */
        .netflix-hero {
            position: relative;
            min-height: 700px;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
            margin-top: 0;
        }
        
        .hero-content {
            max-width: 950px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            padding: 150px 0 100px;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.1;
            text-shadow: 0 1px 2px rgba(0,0,0,.75);
        }
        
        .hero-subtitle {
            font-size: 1.625rem;
            font-weight: 400;
            margin-bottom: 30px;
            text-shadow: 0 1px 2px rgba(0,0,0,.75);
        }
        
        .hero-description {
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 30px;
            text-shadow: 0 1px 2px rgba(0,0,0,.75);
        }
        
        /* Email Form */
        .email-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 950px;
            margin: 0 auto;
        }
        
        .email-form h3 {
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 20px;
            text-shadow: 0 1px 2px rgba(0,0,0,.75);
        }
        
        .form-group {
            display: flex;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            gap: 0;
        }
        
        .email-input {
            flex: 1;
            height: 60px;
            padding: 10px 20px;
            font-size: 16px;
            border: 1px solid var(--netflix-light-gray);
            border-right: none;
            border-radius: 2px 0 0 2px;
            background: rgba(0,0,0,0.7);
            color: var(--netflix-white);
            outline: none;
            min-width: 0;
        }
        
        .email-input:focus {
            border-color: var(--netflix-white);
        }
        
        .email-input::placeholder {
            color: var(--netflix-light-gray);
        }
        
        .get-started-btn {
            height: 60px;
            padding: 0 30px;
            background: var(--netflix-red);
            color: var(--netflix-white);
            border: none;
            border-radius: 0 2px 2px 0;
            font-size: 1.625rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            white-space: nowrap;
        }
        
        .get-started-btn:hover {
            background: var(--netflix-red-dark);
        }
        
        .get-started-btn .arrow {
            font-size: 1.2rem;
        }
        
        /* Features Sections */
        .features {
            padding: 70px 45px;
            border-top: 8px solid #222;
            background: var(--netflix-black);
            position: relative;
            z-index: 2;
        }
        
        .feature-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
        }
        
        .feature-container.reverse {
            flex-direction: row-reverse;
        }
        
        .feature-text {
            flex: 1;
        }
        
        .feature-title {
            font-size: 3.125rem;
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.1;
        }
        
        .feature-description {
            font-size: 1.625rem;
            font-weight: 400;
        }
        
        .feature-image {
            flex: 1;
            position: relative;
        }
        
        .feature-image img {
            width: 100%;
            height: auto;
            display: block;
        }
        
        /* FAQ Section */
        .faq-section {
            padding: 70px 45px;
            border-top: 8px solid #222;
            background: var(--netflix-black);
            position: relative;
            z-index: 2;
        }
        
        .faq-title {
            font-size: 3.125rem;
            font-weight: 900;
            text-align: center;
            margin-bottom: 40px;
        }
        
        .faq-list {
            max-width: 815px;
            margin: 0 auto 60px;
        }
        
        .faq-item {
            margin-bottom: 8px;
            background: var(--netflix-gray);
            transition: background 0.2s;
        }
        
        .faq-question {
            padding: 24px;
            font-size: 1.625rem;
            font-weight: 400;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            user-select: none;
        }
        
        .faq-question:hover {
            background: #414141;
        }
        
        .faq-question::after {
            content: '+';
            font-size: 3rem;
            font-weight: 300;
            transition: transform 0.2s;
        }
        
        .faq-item.active .faq-question::after {
            transform: rotate(45deg);
        }
        
        .faq-answer {
            padding: 24px;
            font-size: 1.625rem;
            font-weight: 400;
            display: none;
            border-top: 1px solid var(--netflix-black);
            background: var(--netflix-gray);
        }
        
        .faq-item.active .faq-answer {
            display: block;
        }
        
        /* Footer */
        .netflix-footer {
            padding: 70px 45px;
            border-top: 8px solid #222;
            color: var(--netflix-light-gray);
            background: var(--netflix-black);
            position: relative;
            z-index: 2;
        }
        
        .footer-content {
            max-width: 1100px;
            margin: 0 auto;
        }
        
        .footer-top {
            margin-bottom: 30px;
        }
        
        .footer-top a {
            color: var(--netflix-light-gray);
            text-decoration: none;
        }
        
        .footer-top a:hover {
            text-decoration: underline;
        }
        
        .footer-links {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 30px;
        }
        
        .footer-links a {
            color: var(--netflix-light-gray);
            text-decoration: none;
            font-size: 13px;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        .language-selector-footer {
            margin-bottom: 30px;
        }
        
        .copyright {
            font-size: 13px;
            color: var(--netflix-light-gray);
        }
        
        /* Responsive Homepage */
        @media (max-width: 950px) {
            .hero-title {
                font-size: 3.125rem;
            }
            
            .hero-subtitle {
                font-size: 1.25rem;
            }
            
            .hero-description {
                font-size: 1.1rem;
            }
            
            .form-group {
                flex-direction: column;
                gap: 15px;
                align-items: center;
            }
            
            .email-input,
            .get-started-btn {
                width: 100%;
                max-width: 500px;
                height: 48px;
                border-radius: 2px;
            }
            
            .email-input {
                border-right: 1px solid var(--netflix-light-gray);
            }
            
            .get-started-btn {
                font-size: 1.125rem;
                justify-content: center;
                max-width: 200px;
            }
            
            .hero-content {
                padding: 120px 0 80px;
            }
        }
        
        @media (max-width: 768px) {
            .netflix-header {
                padding: 20px;
            }
            
            .netflix-header .logo-container {
                width: 108px;
                height: 32px;
            }
            
            .feature-container {
                flex-direction: column;
                text-align: center;
                gap: 30px;
            }
            
            .feature-title {
                font-size: 2.5rem;
            }
            
            .feature-description {
                font-size: 1.25rem;
            }
            
            .footer-links {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.125rem;
            }
        }
        
        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1.125rem;
            }
            
            .hero-description {
                font-size: 1rem;
                padding: 0 10px;
            }
            
            .feature-title {
                font-size: 1.625rem;
            }
            
            .feature-description {
                font-size: 1.125rem;
            }
            
            .faq-title {
                font-size: 1.625rem;
            }
            
            .faq-question {
                font-size: 1.125rem;
                padding: 16px;
            }
            
            .faq-answer {
                font-size: 1.125rem;
                padding: 16px;
            }
            
            .features,
            .faq-section,
            .netflix-footer {
                padding: 40px 20px;
            }
            
            .get-started-btn {
                font-size: 1rem;
                padding: 0 20px;
            }
        }
        <?php endif; ?>
        
        /* ===== LOGIN PAGE STYLES ===== */
        <?php if ($current_page == 'auth.php'): ?>
        body.login-page {
            background: 
                linear-gradient(to bottom, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.5) 100%),
                url('https://assets.nflxext.com/ffe/siteui/vlv3/9d3533b2-0e2b-40b2-95e0-ecd7979cc88b/a3873901-5b7c-46eb-b9fa-12fea5197bd3/IN-en-20240311-popsignuptwoweeks-perspective_alpha_website_large.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            position: relative;
        }
        
        body.login-page::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(
                to top,
                rgba(0, 0, 0, 0.8) 0,
                rgba(0, 0, 0, 0) 60%,
                rgba(0, 0, 0, 0.8) 100%
            );
            z-index: -1;
        }
        
        /* Login Header */
        .login-header {
            padding: 20px 50px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        .login-header a {
            display: inline-block;
            width: 166px;
            height: 45px;
        }
        
        .login-header .netflix-logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        /* Auth Box */
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            position: relative;
            z-index: 1;
        }
        
        .auth-container {
            width: 100%;
            max-width: 450px;
            background: var(--black-transparent);
            border-radius: 4px;
            padding: 60px 68px 40px;
            min-height: 660px;
            margin-top: 50px;
        }
        
        /* Form Styling */
        .auth-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 28px;
            color: var(--netflix-white);
        }
        
        .form-group {
            margin-bottom: 16px;
            position: relative;
        }
        
        .form-input {
            width: 100%;
            height: 50px;
            padding: 16px 20px 0;
            font-size: 16px;
            background: var(--netflix-gray);
            border: none;
            border-radius: 4px;
            color: var(--netflix-white);
            outline: none;
        }
        
        .form-input:focus {
            background: #454545;
        }
        
        .form-input::placeholder {
            color: var(--netflix-light-gray);
        }
        
        /* Error Messages */
        .error-message {
            background: #e87c03;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid #e87c03;
        }
        
        .success-message {
            background: #2ecc71;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid #2ecc71;
        }
        
        /* Sign In Button */
        .signin-button {
            width: 100%;
            height: 50px;
            background: var(--netflix-red);
            color: var(--netflix-white);
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 700;
            margin: 24px 0 12px;
            cursor: pointer;
        }
        
        /* Helper Links */
        .helper-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            font-size: 13px;
            color: var(--netflix-light-gray);
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
        }
        
        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--netflix-light-gray);
        }
        
        .need-help {
            color: var(--netflix-light-gray);
            text-decoration: none;
        }
        
        .need-help:hover {
            text-decoration: underline;
        }
        
        /* Sign Up Link */
        .signup-prompt {
            margin-top: 16px;
            color: var(--netflix-light-gray);
            font-size: 16px;
        }
        
        .signup-link {
            color: var(--netflix-white);
            text-decoration: none;
            font-weight: 500;
        }
        
        .signup-link:hover {
            text-decoration: underline;
        }
        
        /* Registration Form */
        .registration-form {
            display: none;
        }
        
        .back-to-login {
            margin-top: 20px;
            color: var(--netflix-light-gray);
            text-align: center;
            font-size: 16px;
        }
        
        .back-to-login a {
            color: var(--netflix-white);
            text-decoration: none;
        }
        
        /* Login Footer */
        .auth-footer {
            margin-top: 60px;
            padding: 0 20px;
            color: var(--netflix-light-gray);
            font-size: 13px;
        }
        
        .auth-footer .footer-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 1000px;
            margin: 30px auto 0;
        }
        
        .auth-footer .footer-links a {
            color: var(--netflix-light-gray);
            text-decoration: none;
        }
        
        .auth-footer .footer-links a:hover {
            text-decoration: underline;
            color: var(--netflix-white);
        }
        
        /* Responsive Login */
        @media (max-width: 740px) {
            .auth-container {
                padding: 40px 20px;
                min-height: auto;
                background: var(--black-transparent);
            }
            
            .login-header {
                padding: 20px;
            }
            
            .login-header a {
                width: 120px;
                height: 32px;
            }
        }
        
        @media (max-width: 500px) {
            .auth-container {
                padding: 30px 15px;
                margin-top: 30px;
            }
            
            .auth-title {
                font-size: 24px;
            }
            
            .form-input {
                height: 44px;
                font-size: 14px;
            }
            
            .signin-button {
                height: 44px;
                font-size: 14px;
            }
            
            .auth-footer .footer-links {
                grid-template-columns: 1fr;
            }
        }
        <?php endif; ?>
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="<?php echo $current_page == 'auth.php' ? 'login-page' : 'homepage'; ?>">
    
    <?php if ($current_page == 'index.php' || $current_page == ''): ?>
        <!-- ===== HOMEPAGE LAYOUT ===== -->
        <header class="netflix-header" id="header">
            <div class="logo-container">
                <img class="netflix-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Netflix_2015_logo.svg/1920px-Netflix_2015_logo.svg.png" alt="Netflix">
            </div>
            
            <div class="header-buttons">
                <select class="language-selector">
                    <option value="en">English</option>
                    <option value="hi">اردو</option>
                </select>
                <a href="auth.php" class="netflix-btn signin-btn">Sign In</a>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="netflix-hero">
            <div class="hero-content">
                <h1 class="hero-title fade-in">Unlimited movies, TV shows, and more</h1>
                <p class="hero-subtitle fade-in">Starts at pkr 250. Cancel anytime.</p>
                <p class="hero-description fade-in">Ready to watch? Enter your email to create or restart your membership.</p>
                
                <div class="email-form fade-in">
                    <div class="form-group">
                        <input type="email" class="email-input" placeholder="Email address" required id="homepageEmail">
                        <button class="get-started-btn" id="homepageGetStarted">
                            Get Started
                            <span class="arrow">›</span>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Sections -->
        <section class="features">
            <div class="feature-container">
                <div class="feature-text">
                    <h2 class="feature-title">Enjoy on your TV</h2>
                    <p class="feature-description">Watch on smart TVs, PlayStation, Xbox, Chromecast, Apple TV, Blu-ray players and more.</p>
                </div>
                <div class="feature-image">
                    <img src="./asets/netflix back.jpg" alt="TV">
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feature-container reverse">
                <div class="feature-text">
                    <h2 class="feature-title">Download your shows to watch offline</h2>
                    <p class="feature-description">Save your favourites easily and always have something to watch.</p>
                </div>
                <div class="feature-image">
                    <img src="https://assets.nflxext.com/ffe/siteui/acquisition/ourStory/fuji/desktop/mobile-0819.jpg" alt="Mobile">
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feature-container">
                <div class="feature-text">
                    <h2 class="feature-title">Watch everywhere</h2>
                    <p class="feature-description">Stream unlimited movies and TV shows on your phone, tablet, laptop, and TV.</p>
                </div>
                <div class="feature-image">
                    <img src="https://assets.nflxext.com/ffe/siteui/acquisition/ourStory/fuji/desktop/device-pile-in.png" alt="Devices">
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feature-container reverse">
                <div class="feature-text">
                    <h2 class="feature-title">Create profiles for kids</h2>
                    <p class="feature-description">Send children on adventures with their favourite characters in a space made just for them—free with your membership.</p>
                </div>
                <div class="feature-image">
                    <img src="https://occ-0-4344-2164.1.nflxso.net/dnm/api/v6/19OhWN2dO19C9txTON9tvTFtefw/AAAABVr8nYuAg0xDpXDv0VI9HUoH7r2aGp4TKRCsKNQrMwxzTtr-NlwOHeS8bCI2oeZddmu3nMYr3j9MjYhHyjBASb1FaOGYZNYvPBCL.png?r=54d" alt="Kids">
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section class="faq-section">
            <h2 class="faq-title">Frequently Asked Questions</h2>
            <div class="faq-list">
                <div class="faq-item">
                    <div class="faq-question">What is Netflix?</div>
                    <div class="faq-answer">
                        Netflix is a streaming service that offers a wide variety of award-winning TV shows, movies, anime, documentaries and more – on thousands of internet-connected devices.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">How much does Netflix cost?</div>
                    <div class="faq-answer">
                        Watch Netflix on your smartphone, tablet, Smart TV, laptop, or streaming device, all for one fixed monthly fee. Plans range from pkr 250 to pkr 1,000 a month.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">Where can I watch?</div>
                    <div class="faq-answer">
                        Watch anywhere, anytime. Sign in with your Netflix account to watch instantly on the web at netflix.com.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">How do I cancel?</div>
                    <div class="faq-answer">
                        Netflix is flexible. There are no annoying contracts and no commitments. You can easily cancel your account online in two clicks.
                    </div>
                </div>
            </div>
            
            <div class="email-form">
                <h3>Ready to watch? Enter your email to create or restart your membership.</h3>
                <div class="form-group">
                    <input type="email" class="email-input" placeholder="Email address" required id="faqEmail">
                    <button class="get-started-btn" id="faqGetStarted">
                        Get Started
                        <span class="arrow">›</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="netflix-footer">
            <div class="footer-content">
                <div class="footer-top">
                    <p>Questions? Call <a href="tel:000-800-919-1694">000-800-919-1694</a></p>
                </div>
                
                <div class="footer-links">
                    <a href="#">FAQ</a>
                    <a href="#">Help Centre</a>
                    <a href="#">Account</a>
                    <a href="#">Media Centre</a>
                    <a href="#">Investor Relations</a>
                    <a href="#">Jobs</a>
                    <a href="#">Ways to Watch</a>
                    <a href="#">Terms of Use</a>
                    <a href="#">Privacy</a>
                    <a href="#">Cookie Preferences</a>
                    <a href="#">Corporate Information</a>
                    <a href="#">Contact Us</a>
                    <a href="#">Speed Test</a>
                    <a href="#">Legal Notices</a>
                    <a href="#">Only on Netflix</a>
                </div>
                
                <div class="language-selector-footer">
                    <select class="language-selector">
                        <option value="en">English</option>
                        <option value="hi">اردو</option>
                    </select>
                </div>
                
                <div class="copyright">
                    Netflix Pakistan © <?php echo date('Y'); ?>
                </div>
            </div>
        </footer>

    <?php elseif ($current_page == 'auth.php'): ?>
        <!-- ===== LOGIN PAGE LAYOUT ===== -->
        <div class="login-header">
            <a href="index.php">
                <img class="netflix-logo" src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Netflix_2015_logo.svg/1920px-Netflix_2015_logo.svg.png" alt="Netflix">
            </a>
        </div>
        
        <div class="auth-wrapper">
            <div class="auth-container">
                <h1 class="auth-title">Sign In</h1>
                
                <?php if (isset($error) && $error): ?>
                    <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <?php if (isset($success) && $success): ?>
                    <div class="success-message"><?php echo htmlspecialchars($success); ?></div>
                <?php endif; ?>
                
                <form method="POST" action="" id="loginForm">
                    <div class="form-group">
                        <input type="email" name="email" class="form-input" placeholder="Email or phone number" required value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <input type="password" name="password" class="form-input" placeholder="Password" required>
                    </div>
                    
                    <button type="submit" name="login" class="signin-button">Sign In</button>
                    
                    <div class="helper-links">
                        <label class="remember-me">
                            <input type="checkbox" id="remember">
                            <span>Remember me</span>
                        </label>
                        <a href="#" class="need-help">Need help?</a>
                    </div>
                </form>
                
                <div class="signup-prompt">
                    <p>New to Netflix? <a href="#" class="signup-link" id="showSignup">Sign up now</a></p>
                </div>
                
                <!-- Registration Form -->
                <div class="registration-form" id="registrationForm">
                    <h2 class="auth-title">Create Account</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <input type="text" name="username" class="form-input" placeholder="Username" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-input" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" class="form-input" placeholder="Password" required>
                        </div>
                        <div class="form-group">
                            <input type="password" name="confirm_password" class="form-input" placeholder="Confirm Password" required>
                        </div>
                        <button type="submit" name="register" class="signin-button">Sign Up</button>
                    </form>
                    <div class="back-to-login">
                        <p>Already have an account? <a href="#" class="signup-link" id="showLogin">Sign in</a></p>
                    </div>
                </div>
                
                <div class="auth-footer">
                    <p>Questions? Call 1-800-NETFLIX</p>
                    <div class="footer-links">
                        <a href="#">FAQ</a>
                        <a href="#">Help Center</a>
                        <a href="#">Terms of Use</a>
                        <a href="#">Privacy</a>
                        <a href="#">Cookie Preferences</a>
                        <a href="#">Corporate Information</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <script>
    <?php if ($current_page == 'index.php' || $current_page == ''): ?>
        // Homepage Scripts
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.getElementById('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // FAQ accordion functionality
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const item = this.parentElement;
                item.classList.toggle('active');
                
                // Close other FAQ items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
            });
        });

        // Email form submission - Homepage Hero
        document.getElementById('homepageGetStarted')?.addEventListener('click', function() {
            const emailInput = document.getElementById('homepageEmail');
            const email = emailInput.value.trim();
            
            if (!email) {
                emailInput.style.borderColor = '#e50914';
                emailInput.focus();
                return;
            }
            
            if (!isValidEmail(email)) {
                emailInput.style.borderColor = '#e50914';
                emailInput.focus();
                return;
            }
            
            // Redirect to signup with email
            window.location.href = `auth.php?email=${encodeURIComponent(email)}`;
        });

        // Email form submission - FAQ Section
        document.getElementById('faqGetStarted')?.addEventListener('click', function() {
            const emailInput = document.getElementById('faqEmail');
            const email = emailInput.value.trim();
            
            if (!email) {
                emailInput.style.borderColor = '#e50914';
                emailInput.focus();
                return;
            }
            
            if (!isValidEmail(email)) {
                emailInput.style.borderColor = '#e50914';
                emailInput.focus();
                return;
            }
            
            // Redirect to signup with email
            window.location.href = `auth.php?email=${encodeURIComponent(email)}`;
        });

        // Clear error on input
        document.querySelectorAll('.email-input').forEach(input => {
            input.addEventListener('input', function() {
                this.style.borderColor = '#757575';
            });
        });

        // Language selector
        document.querySelectorAll('.language-selector').forEach(selector => {
            selector.addEventListener('change', function() {
                console.log('Language changed to:', this.value);
            });
        });

    <?php elseif ($current_page == 'auth.php'): ?>
        // Login Page Scripts
        document.addEventListener('DOMContentLoaded', function() {
            const showSignup = document.getElementById('showSignup');
            const showLogin = document.getElementById('showLogin');
            const loginForm = document.getElementById('loginForm');
            const registrationForm = document.getElementById('registrationForm');
            
            // Form toggle functionality
            if (showSignup) {
                showSignup.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (loginForm) loginForm.style.display = 'none';
                    if (registrationForm) {
                        registrationForm.style.display = 'block';
                    }
                });
            }
            
            if (showLogin) {
                showLogin.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (registrationForm) registrationForm.style.display = 'none';
                    if (loginForm) loginForm.style.display = 'block';
                });
            }
            
            // Form validation
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const inputs = this.querySelectorAll('input[required]');
                    let valid = true;
                    
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
                            input.style.border = '1px solid #e87c03';
                            valid = false;
                        } else {
                            input.style.border = 'none';
                        }
                    });
                    
                    // Password match validation for registration
                    if (form.querySelector('input[name="confirm_password"]')) {
                        const password = form.querySelector('input[name="password"]');
                        const confirmPassword = form.querySelector('input[name="confirm_password"]');
                        
                        if (password && confirmPassword && password.value !== confirmPassword.value) {
                            confirmPassword.style.border = '1px solid #e87c03';
                            valid = false;
                            alert('Passwords do not match');
                        }
                    }
                    
                    if (!valid) {
                        e.preventDefault();
                    }
                });
            });
            
            // Real-time input validation
            document.querySelectorAll('.form-input').forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.border = 'none';
                    }
                });
            });
        });
    <?php endif; ?>

    // Common Functions
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Animate elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);

    // Observe all feature sections
    document.querySelectorAll('.feature-container, .faq-item').forEach(el => {
        if (el) observer.observe(el);
    });
    </script>
</body>
</html>