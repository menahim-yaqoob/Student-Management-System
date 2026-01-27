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
$isRegistration = false;
$prefilled_email = '';

// Handle authentication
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
        $isRegistration = true;
        $username = trim($_POST['username']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Enhanced validation
        if (empty($username) || empty($email) || empty($password)) {
            $error = 'All fields are required';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address';
        } elseif (registerUser($username, $email, $password)) {
            $success = 'Registration successful! Please login.';
            $isRegistration = false; // Switch back to login form
        } else {
            $error = 'Registration failed. Email or username might already exist.';
        }
    }
}

// Check for email parameter from homepage
if (isset($_GET['email'])) {
    $prefilled_email = htmlspecialchars($_GET['email']);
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
            echo 'Netflix India - Watch TV Shows Online, Watch Movies Online';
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
            border-radius: 3px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .netflix-btn:hover {
            background: var(--netflix-red-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 9, 20, 0.3);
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
            transition: all 0.3s ease;
        }
        
        .language-selector:hover {
            border-color: var(--netflix-white);
        }
        
        /* ===== HOMEPAGE STYLES ===== */
        <?php if ($current_page == 'index.php' || $current_page == ''): ?>
        body.homepage {
            background: var(--netflix-black);
        }
        
        /* Netflix Header */
        .netflix-header {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding: 28px 56px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 10;
            background: linear-gradient(to bottom, rgba(0,0,0,0.7) 10%, transparent);
            transition: all 0.3s ease;
        }
        
        .netflix-header.scrolled {
            background: var(--netflix-black);
            position: fixed;
            padding: 20px 56px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
        }
        
        .netflix-header .logo-container img {
            width: 148px;
            height: 40px;
            transition: transform 0.3s ease;
        }
        
        .netflix-header .logo-container img:hover {
            transform: scale(1.05);
        }
        
        .header-buttons {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        
        .signin-btn {
            padding: 8px 16px;
            font-size: 16px;
        }
        
        /* Netflix Hero Section */
        .netflix-hero {
            position: relative;
            height: 100vh;
            min-height: 700px;
            background: 
                linear-gradient(to top, rgba(0,0,0,0.8) 0, rgba(0,0,0,0) 60%, rgba(0,0,0,0.8) 100%),
                url('https://assets.nflxext.com/ffe/siteui/vlv3/9c5457b8-9ab0-4a04-9fc1-e608d5670f1a/710b74e0-7158-408e-8d9b-23c219dee5df/IN-en-20210719-popsignuptwoweeks-perspective_alpha_website_large.jpg');
            background-size: cover;
            background-position: center center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 0 20px;
        }
        
        .hero-content {
            max-width: 950px;
            padding: 75px 0;
            margin: 0 auto;
            position: relative;
            z-index: 1;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 900;
            margin-bottom: 20px;
            line-height: 1.1;
            animation: fadeInUp 0.8s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.625rem;
            font-weight: 400;
            margin-bottom: 30px;
            animation: fadeInUp 0.8s ease-out 0.2s both;
        }
        
        .hero-description {
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 20px;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }
        
        /* Email Form */
        .email-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            max-width: 950px;
            margin: 0 auto;
            animation: fadeInUp 0.8s ease-out 0.6s both;
        }
        
        .email-form h3 {
            font-size: 1.2rem;
            font-weight: 400;
            margin-bottom: 20px;
        }
        
        .form-group {
            display: flex;
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .email-input {
            flex: 1;
            height: 60px;
            padding: 10px 20px;
            font-size: 16px;
            border: 1px solid var(--netflix-light-gray);
            border-radius: 2px;
            background: rgba(0,0,0,0.7);
            color: var(--netflix-white);
            outline: none;
            transition: all 0.3s ease;
        }
        
        .email-input:focus {
            border-color: var(--netflix-white);
            box-shadow: 0 0 0 2px rgba(229, 9, 20, 0.2);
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
            border-radius: 2px;
            font-size: 1.625rem;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }
        
        .get-started-btn:hover {
            background: var(--netflix-red-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 9, 20, 0.3);
        }
        
        .get-started-btn .arrow {
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }
        
        .get-started-btn:hover .arrow {
            transform: translateX(5px);
        }
        
        /* Features Sections */
        .features {
            padding: 70px 45px;
            border-top: 8px solid #222;
            background: var(--netflix-black);
        }
        
        .feature-container {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 50px;
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }
        
        .feature-container.visible {
            opacity: 1;
            transform: translateY(0);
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
            overflow: hidden;
            border-radius: 4px;
        }
        
        .feature-image img {
            width: 100%;
            height: auto;
            display: block;
            transition: transform 0.5s ease;
        }
        
        .feature-image:hover img {
            transform: scale(1.05);
        }
        
        /* FAQ Section */
        .faq-section {
            padding: 70px 45px;
            border-top: 8px solid #222;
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
            transition: all 0.3s ease;
        }
        
        .faq-item:hover {
            background: #3a3a3a;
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
        
        .faq-question::after {
            content: '+';
            font-size: 3rem;
            font-weight: 300;
            transition: transform 0.3s ease;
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
            animation: slideDown 0.3s ease-out;
        }
        
        .faq-item.active .faq-answer {
            display: block;
        }
        
        /* Footer */
        .netflix-footer {
            padding: 70px 45px;
            border-top: 8px solid #222;
            color: var(--netflix-light-gray);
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
            transition: color 0.3s ease;
        }
        
        .footer-top a:hover {
            color: var(--netflix-white);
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
            transition: all 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--netflix-white);
            text-decoration: underline;
            transform: translateX(5px);
        }
        
        .language-selector-footer {
            margin-bottom: 30px;
        }
        
        .copyright {
            font-size: 13px;
            color: var(--netflix-light-gray);
        }
        
        /* Responsive Homepage */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.5rem;
            }
            
            .feature-title {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 950px) {
            .hero-title {
                font-size: 3.125rem;
            }
            
            .hero-subtitle {
                font-size: 1.25rem;
            }
            
            .form-group {
                flex-direction: column;
                gap: 15px;
            }
            
            .email-input,
            .get-started-btn {
                width: 100%;
                max-width: 500px;
                height: 48px;
            }
            
            .get-started-btn {
                font-size: 1.125rem;
                justify-content: center;
            }
            
            .feature-container {
                flex-direction: column;
                text-align: center;
                gap: 30px;
            }
        }
        
        @media (max-width: 768px) {
            .netflix-header {
                padding: 20px;
            }
            
            .netflix-header .logo-container img {
                width: 108px;
                height: 32px;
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
            
            .hero-content {
                padding: 50px 0;
            }
        }
        
        @media (max-width: 576px) {
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.125rem;
            }
            
            .hero-description {
                font-size: 1rem;
            }
            
            .features,
            .faq-section,
            .netflix-footer {
                padding: 40px 20px;
            }
            
            .feature-title {
                font-size: 1.8rem;
            }
            
            .feature-description {
                font-size: 1.1rem;
            }
            
            .faq-title {
                font-size: 1.8rem;
            }
            
            .faq-question {
                font-size: 1.125rem;
                padding: 16px;
            }
            
            .faq-answer {
                font-size: 1.125rem;
                padding: 16px;
            }
            
            .get-started-btn {
                font-size: 1rem;
                padding: 0 20px;
            }
        }
        
        @media (max-width: 400px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .header-buttons {
                gap: 10px;
            }
            
            .signin-btn {
                padding: 6px 12px;
                font-size: 14px;
            }
            
            .language-selector {
                padding: 6px 10px;
                font-size: 14px;
            }
        }
        <?php endif; ?>
        
        /* ===== LOGIN PAGE STYLES ===== */
        <?php if ($current_page == 'auth.php'): ?>
        body.login-page {
            background: 
                linear-gradient(to bottom, rgba(0,0,0,0.5) 0%, rgba(0,0,0,0.5) 100%),
                url('https://assets.nflxext.com/ffe/siteui/vlv3/9c5457b8-9ab0-4a04-9fc1-e608d5670f1a/710b74e0-7158-408e-8d9b-23c219dee5df/IN-en-20210719-popsignuptwoweeks-perspective_alpha_website_small.jpg') no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
            position: relative;
            animation: fadeIn 0.8s ease-out;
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
            animation: slideDown 0.5s ease-out;
        }
        
        .login-header a {
            display: inline-block;
        }
        
        .login-header .netflix-logo {
            width: 166px;
            height: 45px;
            transition: transform 0.3s ease;
        }
        
        .login-header .netflix-logo:hover {
            transform: scale(1.05);
        }
        
        /* Auth Box */
        .auth-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .auth-container {
            width: 100%;
            max-width: 450px;
            background: var(--black-transparent);
            border-radius: 4px;
            padding: 60px 68px 40px;
            min-height: 660px;
            animation: fadeInUp 0.8s ease-out;
            box-shadow: 0 16px 32px rgba(0, 0, 0, 0.5);
            transition: all 0.3s ease;
        }
        
        /* Form Styling */
        .auth-title {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 28px;
            color: var(--netflix-white);
            animation: fadeInUp 0.6s ease-out 0.2s both;
        }
        
        .form-group {
            margin-bottom: 16px;
            position: relative;
            animation: fadeInUp 0.6s ease-out 0.3s both;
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
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            background: #454545;
            box-shadow: 0 0 0 2px rgba(229, 9, 20, 0.2);
            animation: pulse 0.3s ease;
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
            animation: shake 0.5s ease, fadeIn 0.3s ease;
        }
        
        .success-message {
            background: #2ecc71;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid #2ecc71;
            animation: fadeIn 0.3s ease;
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
            transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out 0.4s both;
        }
        
        .signin-button:hover {
            background: var(--netflix-red-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 9, 20, 0.3);
        }
        
        /* Helper Links */
        .helper-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
            font-size: 13px;
            color: var(--netflix-light-gray);
            animation: fadeInUp 0.6s ease-out 0.5s both;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: color 0.3s ease;
        }
        
        .remember-me:hover {
            color: var(--netflix-white);
        }
        
        .remember-me input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--netflix-light-gray);
            cursor: pointer;
        }
        
        .need-help {
            color: var(--netflix-light-gray);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .need-help:hover {
            color: var(--netflix-white);
            text-decoration: underline;
        }
        
        /* Sign Up Link */
        .signup-prompt {
            margin-top: 16px;
            color: var(--netflix-light-gray);
            font-size: 16px;
            animation: fadeInUp 0.6s ease-out 0.6s both;
        }
        
        .signup-link {
            color: var(--netflix-white);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .signup-link:hover {
            text-decoration: underline;
            transform: translateX(5px);
        }
        
        /* Registration Form */
        .registration-form {
            display: none;
            animation: slideInFromRight 0.5s ease-out;
        }
        
        .back-to-login {
            margin-top: 20px;
            color: var(--netflix-light-gray);
            text-align: center;
            font-size: 16px;
            animation: fadeIn 0.5s ease-out;
        }
        
        .back-to-login a {
            color: var(--netflix-white);
            text-decoration: none;
            transition: all 0.3s ease;
        }
        
        .back-to-login a:hover {
            text-decoration: underline;
            transform: translateX(-5px);
        }
        
        /* Login Footer */
        .auth-footer {
            margin-top: 60px;
            padding: 0 20px;
            color: var(--netflix-light-gray);
            font-size: 13px;
            animation: fadeInUp 0.6s ease-out 0.7s both;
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
            transition: all 0.3s ease;
        }
        
        .auth-footer .footer-links a:hover {
            text-decoration: underline;
            color: var(--netflix-white);
            transform: translateY(-2px);
        }
        
        /* Password error */
        .password-error {
            margin-top: 5px;
            font-size: 12px;
            color: #e87c03;
            animation: shake 0.5s ease;
        }
        
        /* Enhanced Responsive Login */
        @media (max-width: 1200px) {
            .auth-container {
                max-width: 400px;
                padding: 50px 48px 40px;
            }
        }
        
        @media (max-width: 992px) {
            .auth-container {
                margin-top: 80px;
                padding: 40px 32px;
            }
            
            .login-header {
                padding: 20px 30px;
            }
        }
        
        @media (max-width: 768px) {
            .auth-container {
                width: 90%;
                min-height: 500px;
                margin-top: 60px;
                padding: 40px 20px;
            }
            
            .auth-title {
                font-size: 28px;
            }
            
            .login-header {
                padding: 15px 20px;
            }
            
            .login-header .netflix-logo {
                width: 120px;
                height: 35px;
            }
        }
        
        @media (max-width: 576px) {
            body.login-page {
                background: var(--netflix-black);
            }
            
            body.login-page::before {
                display: none;
            }
            
            .auth-container {
                width: 95%;
                margin: 40px auto;
                padding: 30px 15px;
                border-radius: 0;
                background: var(--netflix-black);
                box-shadow: none;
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
                margin: 20px 0 10px;
            }
            
            .helper-links {
                flex-direction: column;
                gap: 10px;
                align-items: flex-start;
            }
            
            .auth-footer {
                margin-top: 40px;
                font-size: 12px;
            }
            
            .auth-footer .footer-links {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }
        
        @media (min-width: 577px) and (max-width: 768px) {
            .auth-container {
                width: 85%;
                margin: 80px auto;
            }
        }
        
        /* Touch Device Optimization */
        @media (hover: none) and (pointer: coarse) {
            .form-input,
            .signin-button,
            .netflix-btn {
                min-height: 48px;
            }
            
            .signup-link,
            .need-help {
                padding: 10px 0;
            }
            
            .faq-question {
                padding: 20px;
            }
        }
        <?php endif; ?>
        
        /* Enhanced Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes slideInFromRight {
            from { opacity: 0; transform: translateX(100px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideInFromLeft {
            from { opacity: 0; transform: translateX(-100px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        .slide-in-right {
            animation: slideInFromRight 0.5s ease-out;
        }
        
        .slide-in-left {
            animation: slideInFromLeft 0.5s ease-out;
        }
    </style>
</head>
<body class="<?php echo $current_page == 'auth.php' ? 'login-page' : 'homepage'; ?>">
    
    <?php if ($current_page == 'index.php' || $current_page == ''): ?>
        <!-- ===== HOMEPAGE LAYOUT ===== -->
        <header class="netflix-header" id="header">
            <div class="logo-container">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Netflix_2015_logo.svg/1920px-Netflix_2015_logo.svg.png" 
                     alt="Netflix Logo" 
                     class="netflix-logo">
            </div>
            
            <div class="header-buttons">
                <select class="language-selector">
                    <option value="en">English</option>
                    <option value="hi">हिन्दी</option>
                </select>
                <a href="auth.php" class="netflix-btn signin-btn">Sign In</a>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="netflix-hero">
            <div class="hero-content">
                <h1 class="hero-title">Unlimited movies, TV shows, and more</h1>
                <p class="hero-subtitle">Starts at ₹ 149. Cancel anytime.</p>
                <p class="hero-description">Ready to watch? Enter your email to create or restart your membership.</p>
                
                <div class="email-form">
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
                    <img src="https://assets.nflxext.com/ffe/siteui/acquisition/ourStory/fuji/desktop/tv.png" alt="TV">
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
                        Watch Netflix on your smartphone, tablet, Smart TV, laptop, or streaming device, all for one fixed monthly fee. Plans range from ₹ 149 to ₹ 649 a month.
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
                        <option value="hi">हिन्दी</option>
                    </select>
                </div>
                
                <div class="copyright">
                    Netflix India © <?php echo date('Y'); ?>
                </div>
            </div>
        </footer>

    <?php elseif ($current_page == 'auth.php'): ?>
        <!-- ===== LOGIN PAGE LAYOUT ===== -->
        <div class="login-header">
            <a href="index.php">
                <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/0/08/Netflix_2015_logo.svg/800px-Netflix_2015_logo.svg.png" 
                     alt="Netflix Logo" 
                     class="netflix-logo">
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
                        <input type="email" name="email" class="form-input" placeholder="Email or phone number" required 
                               value="<?php echo $prefilled_email ?: ''; ?>">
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

        // FAQ accordion functionality with animation
        document.querySelectorAll('.faq-question').forEach(question => {
            question.addEventListener('click', function() {
                const item = this.parentElement;
                const isActive = item.classList.contains('active');
                
                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(otherItem => {
                    otherItem.classList.remove('active');
                });
                
                // Open clicked item if it wasn't active
                if (!isActive) {
                    item.classList.add('active');
                }
            });
        });

        // Scroll animation for feature sections
        const featureObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.feature-container').forEach(el => {
            featureObserver.observe(el);
        });

        // Email form submission - Homepage Hero
        document.getElementById('homepageGetStarted')?.addEventListener('click', function() {
            const emailInput = document.getElementById('homepageEmail');
            const email = emailInput.value.trim();
            
            if (!email) {
                emailInput.style.borderColor = '#e50914';
                emailInput.style.animation = 'shake 0.5s ease';
                emailInput.focus();
                return;
            }
            
            if (!isValidEmail(email)) {
                emailInput.style.borderColor = '#e50914';
                emailInput.style.animation = 'shake 0.5s ease';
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
                emailInput.style.animation = 'shake 0.5s ease';
                emailInput.focus();
                return;
            }
            
            if (!isValidEmail(email)) {
                emailInput.style.borderColor = '#e50914';
                emailInput.style.animation = 'shake 0.5s ease';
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
                this.style.animation = '';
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
            const authContainer = document.querySelector('.auth-container');
            
            // Check if we should show registration form (from PHP or URL parameter)
            <?php if ($isRegistration || (isset($_GET['action']) && $_GET['action'] == 'signup')): ?>
                if (loginForm) loginForm.style.display = 'none';
                if (registrationForm) {
                    registrationForm.style.display = 'block';
                    registrationForm.style.animation = 'slideInFromRight 0.5s ease-out';
                }
            <?php endif; ?>
            
            // Enhanced form toggle functionality with animations
            if (showSignup) {
                showSignup.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (loginForm && registrationForm) {
                        // Animate login form out
                        loginForm.style.opacity = '0';
                        loginForm.style.transform = 'translateX(-100px)';
                        loginForm.style.transition = 'all 0.3s ease';
                        
                        setTimeout(() => {
                            loginForm.style.display = 'none';
                            registrationForm.style.display = 'block';
                            registrationForm.style.opacity = '0';
                            registrationForm.style.transform = 'translateX(100px)';
                            
                            // Animate registration form in
                            setTimeout(() => {
                                registrationForm.style.opacity = '1';
                                registrationForm.style.transform = 'translateX(0)';
                                registrationForm.style.transition = 'all 0.5s ease';
                            }, 50);
                        }, 300);
                    }
                });
            }
            
            if (showLogin) {
                showLogin.addEventListener('click', function(e) {
                    e.preventDefault();
                    if (loginForm && registrationForm) {
                        // Animate registration form out
                        registrationForm.style.opacity = '0';
                        registrationForm.style.transform = 'translateX(100px)';
                        registrationForm.style.transition = 'all 0.3s ease';
                        
                        setTimeout(() => {
                            registrationForm.style.display = 'none';
                            loginForm.style.display = 'block';
                            loginForm.style.opacity = '0';
                            loginForm.style.transform = 'translateX(-100px)';
                            
                            // Animate login form in
                            setTimeout(() => {
                                loginForm.style.opacity = '1';
                                loginForm.style.transform = 'translateX(0)';
                                loginForm.style.transition = 'all 0.5s ease';
                            }, 50);
                        }, 300);
                    }
                });
            }
            
            // Enhanced form validation
            const forms = document.querySelectorAll('form');
            forms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    let valid = true;
                    const inputs = this.querySelectorAll('input[required]');
                    
                    // Clear previous password errors
                    const prevError = form.querySelector('.password-error');
                    if (prevError) prevError.remove();
                    
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
                            input.style.border = '2px solid #e87c03';
                            input.style.animation = 'shake 0.5s ease';
                            valid = false;
                            
                            setTimeout(() => {
                                input.style.animation = '';
                            }, 500);
                        } else {
                            input.style.border = 'none';
                        }
                    });
                    
                    // Password match validation for registration
                    if (form.querySelector('input[name="confirm_password"]')) {
                        const password = form.querySelector('input[name="password"]');
                        const confirmPassword = form.querySelector('input[name="confirm_password"]');
                        
                        if (password && confirmPassword && password.value !== confirmPassword.value) {
                            confirmPassword.style.border = '2px solid #e87c03';
                            confirmPassword.style.animation = 'shake 0.5s ease';
                            valid = false;
                            
                            // Show error message
                            if (!document.querySelector('.password-error')) {
                                const errorDiv = document.createElement('div');
                                errorDiv.className = 'error-message password-error';
                                errorDiv.textContent = 'Passwords do not match';
                                confirmPassword.parentNode.insertBefore(errorDiv, confirmPassword.nextSibling);
                            }
                            
                            setTimeout(() => {
                                confirmPassword.style.animation = '';
                            }, 500);
                        }
                    }
                    
                    if (!valid) {
                        e.preventDefault();
                    }
                });
            });
            
            // Real-time input validation with animation
            document.querySelectorAll('.form-input').forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.border = 'none';
                        this.style.boxShadow = '0 0 0 2px rgba(229, 9, 20, 0.2)';
                    }
                    
                    // Remove password error message
                    if (this.name === 'confirm_password' || this.name === 'password') {
                        const errorDiv = this.parentNode.querySelector('.password-error');
                        if (errorDiv) {
                            errorDiv.remove();
                        }
                    }
                });
                
                input.addEventListener('blur', function() {
                    this.style.boxShadow = 'none';
                });
            });
            
            // Add focus animation to form inputs
            document.querySelectorAll('.form-input').forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.animation = 'pulse 0.3s ease';
                });
            });
        });
    <?php endif; ?>

    // Common Functions
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    // Animate elements on scroll for homepage
    <?php if ($current_page == 'index.php' || $current_page == ''): ?>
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

    // Observe all feature sections and FAQ items
    document.querySelectorAll('.feature-container, .faq-item, .footer-links a').forEach(el => {
        if (el) observer.observe(el);
    });
    <?php endif; ?>
    </script>
</body>
</html>