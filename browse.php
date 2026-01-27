<?php
session_start();

// Debug: Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

require_once 'includes/db.php';
require_once 'includes/auth-functions.php';

// Check if content functions file exists
$content_functions_path = 'includes/content-functions.php';
if (!file_exists($content_functions_path)) {
    die("Error: Content functions file not found. Please create includes/content-functions.php");
}
require_once $content_functions_path;

// Get user data
$user_id = $_SESSION['user_id'];

// Get content for different categories (with fallbacks if functions don't exist)
$trending = function_exists('getTrendingContent') ? getTrendingContent(10) : [];
$continue_watching = function_exists('getContinueWatching') ? getContinueWatching($user_id, 10) : [];
$my_list = function_exists('getMyList') ? getMyList($user_id, 10) : [];
$recommended = function_exists('getRecommendedContent') ? getRecommendedContent($user_id, 10) : [];
$categories = function_exists('getAllCategories') ? getAllCategories() : [];

// Get featured content for hero section
$featured = function_exists('getFeaturedContent') ? getFeaturedContent(1) : [];

// Define pricing structure
$pricing = [
    'movies' => [
        ['title' => 'Premium Movie (2 hours)', 'duration' => 120, 'price' => 4.99, 'quality' => '4K Ultra HD'],
        ['title' => 'Standard Movie (1.5 hours)', 'duration' => 90, 'price' => 3.49, 'quality' => 'HD'],
        ['title' => 'Basic Movie (1 hour)', 'duration' => 60, 'price' => 2.49, 'quality' => 'SD']
    ],
    'seasons' => [
        ['title' => 'Full Season (10 episodes)', 'episodes' => 10, 'price' => 9.99, 'duration_per_episode' => 45],
        ['title' => 'Mid Season (8 episodes)', 'episodes' => 8, 'price' => 7.99, 'duration_per_episode' => 45],
        ['title' => 'Mini Series (6 episodes)', 'episodes' => 6, 'price' => 5.99, 'duration_per_episode' => 45]
    ]
];

// Calculate totals
$movie_total = array_sum(array_column($pricing['movies'], 'price'));
$season_total = array_sum(array_column($pricing['seasons'], 'price'));
$grand_total = $movie_total + $season_total;

// Get user profiles (simulated)
$user_profiles = [
    ['id' => 1, 'name' => 'Main Profile', 'avatar' => 'profile1.png', 'is_kid' => false, 'active' => true],
    ['id' => 2, 'name' => 'Kids Profile', 'avatar' => 'profile2.png', 'is_kid' => true, 'active' => false],
    ['id' => 3, 'name' => 'Guest Profile', 'avatar' => 'profile3.png', 'is_kid' => false, 'active' => false]
];

// Account details
$account_details = [
    'plan' => 'Premium',
    'next_billing' => date('Y-m-d', strtotime('+30 days')),
    'payment_method' => 'Visa **** 1234',
    'email' => $_SESSION['email'] ?? 'user@example.com',
    'status' => 'Active'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Netflix - Browse</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Netflix Browse Page Styles */
        :root {
            --netflix-red: #e50914;
            --netflix-red-dark: #b20710;
            --netflix-black: #000000;
            --netflix-dark: #141414;
            --netflix-gray: #303030;
            --netflix-light-gray: #757575;
            --netflix-white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: var(--netflix-dark);
            color: var(--netflix-white);
            overflow-x: hidden;
        }
        
        /* Navigation */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            transition: all 0.3s ease;
            background: linear-gradient(to bottom, rgba(0,0,0,0.7) 10%, transparent);
        }
        
        .navbar.scrolled {
            background-color: var(--netflix-dark);
        }
        
        .nav-left {
            display: flex;
            align-items: center;
            gap: 40px;
        }
        
        .logo {
            display: block;
            width: 120px;
            height: 40px;
        }
        
        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .nav-links {
            display: flex;
            list-style: none;
            gap: 20px;
        }
        
        .nav-links a {
            color: var(--netflix-white);
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .nav-links a:hover {
            color: #b3b3b3;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-input {
            background: rgba(0,0,0,0.75);
            border: 1px solid var(--netflix-white);
            color: var(--netflix-white);
            padding: 5px 10px;
            width: 200px;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .profile-dropdown {
            position: relative;
            cursor: pointer;
        }
        
        .profile-img {
            width: 32px;
            height: 32px;
            border-radius: 4px;
            object-fit: cover;
            background: var(--netflix-gray);
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: var(--netflix-black);
            border: 1px solid var(--netflix-gray);
            border-radius: 4px;
            padding: 10px 0;
            min-width: 200px;
            display: none;
        }
        
        .profile-dropdown:hover .dropdown-menu {
            display: block;
        }
        
        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: var(--netflix-white);
            text-decoration: none;
            font-size: 13px;
        }
        
        .dropdown-menu a:hover {
            background: var(--netflix-gray);
        }
        
        /* Enhanced Dropdown with Profile Management */
        .profile-manager {
            padding: 10px;
        }
        
        .profile-list {
            display: flex;
            gap: 10px;
            margin: 10px 0;
        }
        
        .profile-icon {
            width: 40px;
            height: 40px;
            border-radius: 4px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
        }
        
        .profile-icon.active {
            border-color: var(--netflix-white);
        }
        
        .profile-icon:hover {
            border-color: var(--netflix-red);
        }
        
        .manage-profiles-btn {
            width: 100%;
            padding: 8px;
            background: var(--netflix-gray);
            color: var(--netflix-white);
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }
        
        /* Hero Section with Animated Carousel */
        .hero {
            position: relative;
            height: 80vh;
            min-height: 500px;
            background: linear-gradient(to top, var(--netflix-dark) 0%, transparent 50%, var(--netflix-dark) 100%);
            overflow: hidden;
        }
        
        .hero-carousel {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .carousel-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            background-size: cover;
            background-position: center;
        }
        
        .carousel-slide.active {
            opacity: 1;
        }
        
        .hero-content {
            position: absolute;
            bottom: 30%;
            left: 50px;
            max-width: 600px;
            z-index: 2;
        }
        
        .hero-title {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
            animation: slideInLeft 1s ease-out;
        }
        
        .hero-description {
            font-size: 1.2rem;
            margin-bottom: 20px;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.5);
            animation: fadeIn 1.5s ease-out;
        }
        
        .hero-buttons {
            display: flex;
            gap: 10px;
            animation: slideInUp 1s ease-out;
        }
        
        .btn {
            padding: 10px 25px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }
        
        .btn-primary {
            background-color: var(--netflix-white);
            color: var(--netflix-black);
        }
        
        .btn-primary:hover {
            background-color: rgba(255,255,255,0.75);
        }
        
        .btn-secondary {
            background-color: rgba(109, 109, 110, 0.7);
            color: var(--netflix-white);
        }
        
        .btn-secondary:hover {
            background-color: rgba(109, 109, 110, 0.4);
        }
        
        /* Pricing Section */
        .pricing-section {
            background: var(--netflix-black);
            padding: 40px 50px;
            margin: 30px 50px;
            border-radius: 8px;
            border: 1px solid var(--netflix-gray);
        }
        
        .pricing-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            margin-bottom: 30px;
        }
        
        .pricing-category h3 {
            margin-bottom: 15px;
            color: var(--netflix-red);
        }
        
        .pricing-item {
            background: var(--netflix-dark);
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 10px;
            border-left: 4px solid var(--netflix-red);
        }
        
        .price-details {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .price {
            font-weight: bold;
            color: var(--netflix-red);
        }
        
        .pricing-totals {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid var(--netflix-gray);
        }
        
        .total-box {
            text-align: center;
            padding: 20px;
            background: var(--netflix-dark);
            border-radius: 4px;
        }
        
        .total-amount {
            font-size: 2rem;
            font-weight: bold;
            color: var(--netflix-red);
            margin: 10px 0;
        }
        
        /* Enhanced Content Sections */
        .main-content {
            padding: 20px 50px 50px;
        }
        
        .content-section {
            margin-bottom: 50px;
        }
        
        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        
        .content-row {
            display: flex;
            overflow-x: auto;
            gap: 10px;
            padding: 10px 0;
            scrollbar-width: none;
        }
        
        .content-row::-webkit-scrollbar {
            display: none;
        }
        
        .content-item {
            flex: 0 0 auto;
            width: 220px;
            transition: transform 0.3s ease;
            position: relative;
            cursor: pointer;
        }
        
        .content-item:hover {
            transform: scale(1.1);
            z-index: 10;
        }
        
        .content-item img {
            width: 100%;
            height: 125px;
            object-fit: cover;
            border-radius: 4px;
        }
        
        .content-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, transparent 100%);
            padding: 20px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .content-item:hover .content-info {
            opacity: 1;
        }
        
        .content-info h3 {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .content-info p {
            font-size: 12px;
            color: #b3b3b3;
        }
        
        /* Enhanced Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.95);
            z-index: 2000;
        }
        
        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 90%;
            max-width: 900px;
            background-color: var(--netflix-dark);
            border-radius: 8px;
            overflow: hidden;
            animation: modalFadeIn 0.3s ease-out;
        }
        
        /* Animations */
        @keyframes slideInLeft {
            from { transform: translateX(-100px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideInUp {
            from { transform: translateY(50px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes modalFadeIn {
            from { opacity: 0; transform: translate(-50%, -40%); }
            to { opacity: 1; transform: translate(-50%, -50%); }
        }
        
        /* Profile Management Modal */
        .profile-modal-content {
            max-width: 800px;
            padding: 40px;
        }
        
        .profiles-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        
        .profile-card {
            text-align: center;
            cursor: pointer;
            transition: transform 0.3s ease;
        }
        
        .profile-card:hover {
            transform: scale(1.05);
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 4px;
            object-fit: cover;
            margin-bottom: 10px;
            border: 3px solid transparent;
        }
        
        .profile-card:hover .profile-avatar {
            border-color: var(--netflix-red);
        }
        
        .profile-name {
            font-size: 16px;
            color: var(--netflix-white);
        }
        
        /* Account Management Section */
        .account-section {
            background: var(--netflix-black);
            padding: 30px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .account-info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .info-item {
            padding: 15px;
            background: var(--netflix-dark);
            border-radius: 4px;
        }
        
        .info-label {
            color: var(--netflix-light-gray);
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Footer */
        .footer {
            padding: 50px;
            background-color: var(--netflix-black);
        }
        
        .footer-links {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin: 30px 0;
        }
        
        .footer-links a {
            color: var(--netflix-light-gray);
            text-decoration: none;
            font-size: 13px;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .navbar {
                padding: 20px;
            }
            
            .nav-left {
                gap: 20px;
            }
            
            .nav-links {
                display: none;
            }
            
            .search-input {
                width: 150px;
            }
            
            .hero-content {
                left: 20px;
                max-width: 90%;
            }
            
            .hero-title {
                font-size: 2rem;
            }
            
            .main-content {
                padding: 20px;
            }
            
            .pricing-section {
                margin: 20px;
                padding: 20px;
            }
            
            .pricing-grid {
                grid-template-columns: 1fr;
            }
            
            .pricing-totals {
                grid-template-columns: 1fr;
            }
            
            .profiles-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .account-info-grid {
                grid-template-columns: 1fr;
            }
            
            .content-item {
                width: 160px;
            }
            
            .footer-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        /* Loading */
        .loading {
            display: inline-block;
            width: 50px;
            height: 50px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: var(--netflix-red);
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Placeholder for missing images */
        .placeholder-img {
            width: 100%;
            height: 125px;
            background: linear-gradient(45deg, var(--netflix-gray), #404040);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--netflix-light-gray);
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-left">
            <a href="browse.php" class="logo">
                <img src="https://upload.wikimedia.org/wikipedia/commons/0/08/Netflix_2015_logo.svg" alt="Netflix Logo">
            </a>
            <ul class="nav-links">
                <li><a href="browse.php">Home</a></li>
                <li><a href="search.php">TV Shows</a></li>
                <li><a href="search.php?type=movie">Movies</a></li>
                <li><a href="my-list.php">My List</a></li>
                <li><a href="#" onclick="showPricing()">Pricing</a></li>
            </ul>
        </div>
        <div class="nav-right">
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Search...">
            </div>
            <div class="profile-dropdown">
                <img src="assets/images/profiles/<?php echo $_SESSION['profile_picture'] ?? 'default.png'; ?>" 
                     alt="Profile" class="profile-img">
                <div class="dropdown-menu">
                    <div class="profile-manager">
                        <strong>Switch Profiles:</strong>
                        <div class="profile-list">
                            <?php foreach ($user_profiles as $profile): ?>
                            <img src="assets/images/profiles/<?php echo $profile['avatar']; ?>" 
                                 alt="<?php echo $profile['name']; ?>"
                                 class="profile-icon <?php echo $profile['active'] ? 'active' : ''; ?>"
                                 onclick="switchProfile(<?php echo $profile['id']; ?>)"
                                 title="<?php echo $profile['name']; ?>">
                            <?php endforeach; ?>
                        </div>
                        <button class="manage-profiles-btn" onclick="showProfileManager()">
                            <i class="fas fa-user-cog"></i> Manage Profiles
                        </button>
                    </div>
                    <a href="#" onclick="showAccountManager()">
                        <i class="fas fa-user-circle"></i> Account
                    </a>
                    <a href="#">
                        <i class="fas fa-question-circle"></i> Help Center
                    </a>
                    <a href="logout.php">
                        <i class="fas fa-sign-out-alt"></i> Sign out
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section with Animated Carousel -->
    <section class="hero">
        <div class="hero-carousel" id="heroCarousel">
            <!-- Carousel slides will be populated by JavaScript -->
        </div>
        <?php if (!empty($featured)): 
            $item = $featured[0];
        ?>
        <div class="hero-content">
            <h1 class="hero-title"><?php echo htmlspecialchars($item['title']); ?></h1>
            <p class="hero-description"><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 200) . '...'); ?></p>
            <div class="hero-buttons">
                <button class="btn btn-primary" onclick="playVideo('<?php echo htmlspecialchars($item['video_url'] ?? $item['trailer_url'] ?? ''); ?>')">
                    <span>▶</span> Play
                </button>
                <button class="btn btn-secondary" onclick="addToMyList(<?php echo $item['id']; ?>, '<?php echo $item['type']; ?>')">
                    <span>+</span> My List
                </button>
                <button class="btn btn-secondary" onclick="showDetails(<?php echo $item['id']; ?>, '<?php echo $item['type']; ?>')">
                    <i class="fas fa-info-circle"></i> Info
                </button>
            </div>
        </div>
        <?php else: ?>
        <!-- Fallback hero if no featured content -->
        <div class="hero-content">
            <h1 class="hero-title">Welcome to Netflix</h1>
            <p class="hero-description">Start watching your favorite movies and TV shows.</p>
            <div class="hero-buttons">
                <button class="btn btn-primary" onclick="window.location.href='search.php'">
                    <span>▶</span> Browse Content
                </button>
            </div>
        </div>
        <?php endif; ?>
    </section>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Continue Watching -->
        <?php if (!empty($continue_watching)): ?>
        <section class="content-section" id="continue-watching">
            <h2 class="section-title">Continue Watching</h2>
            <div class="content-row">
                <?php foreach ($continue_watching as $item): ?>
                <div class="content-item" onclick="showDetails(<?php echo $item['content_id']; ?>, '<?php echo $item['content_type']; ?>')">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="placeholder-img">No Image</div>
                    <?php endif; ?>
                    <div class="content-info">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <?php if (isset($item['progress']) && isset($item['duration']) && $item['duration'] > 0): ?>
                        <div class="progress-bar">
                            <div class="progress" style="width: <?php echo min(100, ($item['progress'] / $item['duration']) * 100); ?>%"></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Pricing Section -->
        <section class="pricing-section" id="pricingSection" style="display: none;">
            <div class="pricing-header">
                <h2>Content Pricing</h2>
                <button class="btn btn-primary" onclick="hidePricing()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
            
            <div class="pricing-grid">
                <div class="pricing-category">
                    <h3><i class="fas fa-film"></i> Movies</h3>
                    <?php foreach ($pricing['movies'] as $movie): ?>
                    <div class="pricing-item">
                        <h4><?php echo htmlspecialchars($movie['title']); ?></h4>
                        <div class="price-details">
                            <span>Duration: <?php echo floor($movie['duration']/60); ?>h <?php echo $movie['duration']%60; ?>m</span>
                            <span class="price">$<?php echo number_format($movie['price'], 2); ?></span>
                        </div>
                        <small><?php echo htmlspecialchars($movie['quality']); ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="pricing-category">
                    <h3><i class="fas fa-tv"></i> TV Seasons</h3>
                    <?php foreach ($pricing['seasons'] as $season): ?>
                    <div class="pricing-item">
                        <h4><?php echo htmlspecialchars($season['title']); ?></h4>
                        <div class="price-details">
                            <span><?php echo $season['episodes']; ?> episodes × <?php echo $season['duration_per_episode']; ?>m</span>
                            <span class="price">$<?php echo number_format($season['price'], 2); ?></span>
                        </div>
                        <small>Total: <?php echo $season['episodes'] * $season['duration_per_episode']; ?> minutes</small>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <div class="pricing-totals">
                <div class="total-box">
                    <h4>Movie Total</h4>
                    <div class="total-amount">$<?php echo number_format($movie_total, 2); ?></div>
                    <small>3 movies</small>
                </div>
                <div class="total-box">
                    <h4>Season Total</h4>
                    <div class="total-amount">$<?php echo number_format($season_total, 2); ?></div>
                    <small>3 seasons</small>
                </div>
                <div class="total-box">
                    <h4>Grand Total</h4>
                    <div class="total-amount">$<?php echo number_format($grand_total, 2); ?></div>
                    <small>All content</small>
                </div>
            </div>
        </section>

        <!-- Trending Now -->
        <?php if (!empty($trending)): ?>
        <section class="content-section" id="trending">
            <h2 class="section-title">Trending Now</h2>
            <div class="content-row">
                <?php foreach ($trending as $item): ?>
                <div class="content-item" onclick="showDetails(<?php echo $item['id']; ?>, '<?php echo $item['type']; ?>')">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="placeholder-img">No Image</div>
                    <?php endif; ?>
                    <div class="content-info">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 100) . '...'); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- My List -->
        <?php if (!empty($my_list)): ?>
        <section class="content-section" id="my-list">
            <h2 class="section-title">My List</h2>
            <div class="content-row">
                <?php foreach ($my_list as $item): ?>
                <div class="content-item" onclick="showDetails(<?php echo $item['content_id']; ?>, '<?php echo $item['content_type']; ?>')">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="placeholder-img">No Image</div>
                    <?php endif; ?>
                    <div class="content-info">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <button class="btn-remove" onclick="removeFromMyList(event, <?php echo $item['content_id']; ?>, '<?php echo $item['content_type']; ?>')">
                            Remove
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <!-- Categories -->
        <?php if (!empty($categories)): 
            foreach ($categories as $category): 
                $category_content = function_exists('getContentByCategory') ? getContentByCategory($category['id'], 10) : [];
                if (!empty($category_content)):
        ?>
        <section class="content-section" id="category-<?php echo htmlspecialchars($category['slug'] ?? $category['id']); ?>">
            <h2 class="section-title"><?php echo htmlspecialchars($category['name']); ?></h2>
            <div class="content-row">
                <?php foreach ($category_content as $item): ?>
                <div class="content-item" onclick="showDetails(<?php echo $item['id']; ?>, '<?php echo $item['type']; ?>')">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="placeholder-img">No Image</div>
                    <?php endif; ?>
                    <div class="content-info">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 100) . '...'); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php 
                endif;
            endforeach;
        endif; ?>
        
        <!-- Recommended -->
        <?php if (!empty($recommended)): ?>
        <section class="content-section" id="recommended">
            <h2 class="section-title">Recommended For You</h2>
            <div class="content-row">
                <?php foreach ($recommended as $item): ?>
                <div class="content-item" onclick="showDetails(<?php echo $item['id']; ?>, '<?php echo $item['type']; ?>')">
                    <?php if (!empty($item['thumbnail_url'])): ?>
                        <img src="<?php echo htmlspecialchars($item['thumbnail_url']); ?>" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <?php else: ?>
                        <div class="placeholder-img">No Image</div>
                    <?php endif; ?>
                    <div class="content-info">
                        <h3><?php echo htmlspecialchars($item['title']); ?></h3>
                        <p><?php echo htmlspecialchars(substr($item['description'] ?? '', 0, 100) . '...'); ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <?php endif; ?>
    </main>

    <!-- Modals -->
    <div id="videoModal" class="modal">
        <div class="modal-content">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <div id="modal-body"></div>
        </div>
    </div>

    <div id="profileModal" class="modal">
        <div class="modal-content profile-modal-content">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <h2>Manage Profiles</h2>
            <div class="profiles-grid">
                <?php foreach ($user_profiles as $profile): ?>
                <div class="profile-card" onclick="selectProfile(<?php echo $profile['id']; ?>)">
                    <img src="assets/images/profiles/<?php echo $profile['avatar']; ?>" 
                         alt="<?php echo $profile['name']; ?>"
                         class="profile-avatar">
                    <div class="profile-name"><?php echo htmlspecialchars($profile['name']); ?></div>
                    <?php if ($profile['is_kid']): ?>
                    <small><i class="fas fa-child"></i> Kids Profile</small>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
                <div class="profile-card" onclick="addNewProfile()">
                    <div class="profile-avatar" style="background: var(--netflix-gray); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-plus" style="font-size: 40px;"></i>
                    </div>
                    <div class="profile-name">Add Profile</div>
                </div>
            </div>
            <div style="text-align: center; margin-top: 30px;">
                <button class="btn btn-primary" onclick="closeModal()">Done</button>
            </div>
        </div>
    </div>

    <div id="accountModal" class="modal">
        <div class="modal-content profile-modal-content">
            <button class="modal-close" onclick="closeModal()">&times;</button>
            <h2>Account Management</h2>
            
            <div class="account-section">
                <h3>Account Information</h3>
                <div class="account-info-grid">
                    <div class="info-item">
                        <div class="info-label">Current Plan</div>
                        <div class="info-value"><?php echo htmlspecialchars($account_details['plan']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Next Billing Date</div>
                        <div class="info-value"><?php echo htmlspecialchars($account_details['next_billing']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Payment Method</div>
                        <div class="info-value"><?php echo htmlspecialchars($account_details['payment_method']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Account Status</div>
                        <div class="info-value" style="color: #46d246;"><?php echo htmlspecialchars($account_details['status']); ?></div>
                    </div>
                </div>
            </div>
            
            <div class="account-section">
                <h3>Profile Information</h3>
                <div class="account-info-grid">
                    <div class="info-item">
                        <div class="info-label">Email Address</div>
                        <div class="info-value"><?php echo htmlspecialchars($account_details['email']); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Active Profile</div>
                        <div class="info-value">
                            <?php 
                            foreach ($user_profiles as $profile) {
                                if ($profile['active']) {
                                    echo htmlspecialchars($profile['name']);
                                    break;
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="text-align: center; margin-top: 30px;">
                <button class="btn btn-primary" onclick="changePlan()">
                    <i class="fas fa-sync-alt"></i> Change Plan
                </button>
                <button class="btn btn-secondary" onclick="updatePayment()">
                    <i class="fas fa-credit-card"></i> Update Payment
                </button>
                <button class="btn btn-secondary" onclick="closeModal()">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-links">
            <a href="#">Audio and Subtitles</a>
            <a href="#">Audio Description</a>
            <a href="#">Help Center</a>
            <a href="#">Gift Cards</a>
            <a href="#">Media Center</a>
            <a href="#">Investor Relations</a>
            <a href="#">Jobs</a>
            <a href="#">Terms of Use</a>
            <a href="#">Privacy</a>
            <a href="#">Legal Notices</a>
            <a href="#">Cookie Preferences</a>
            <a href="#">Corporate Information</a>
            <a href="#">Contact Us</a>
        </div>
        <p>© <?php echo date('Y'); ?> Netflix Clone</p>
    </footer>

    <script>
    // Navigation scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        if (window.scrollY > 100) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Animated Carousel
    const carouselImages = [
        'https://images.unsplash.com/photo-1536440136628-849c177e76a1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
        'https://images.unsplash.com/photo-1517604931442-7e0c8ed2963c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
        'https://images.unsplash.com/photo-1626814026160-2237a95fc5a0?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80',
        'https://images.unsplash.com/photo-1574267432553-4b4628081c31?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80'
    ];
    
    let currentSlide = 0;
    
    function initCarousel() {
        const carousel = document.getElementById('heroCarousel');
        if (!carousel) return;
        
        carouselImages.forEach((img, index) => {
            const slide = document.createElement('div');
            slide.className = `carousel-slide ${index === 0 ? 'active' : ''}`;
            slide.style.backgroundImage = `url('${img}')`;
            slide.style.animationDelay = `${index * 0.5}s`;
            carousel.appendChild(slide);
        });
        
        // Auto rotate carousel
        setInterval(() => {
            const slides = document.querySelectorAll('.carousel-slide');
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }, 5000);
    }
    
    // Content row horizontal scrolling with mouse drag
    document.querySelectorAll('.content-row').forEach(row => {
        let isDown = false;
        let startX;
        let scrollLeft;
        
        row.addEventListener('mousedown', (e) => {
            isDown = true;
            startX = e.pageX - row.offsetLeft;
            scrollLeft = row.scrollLeft;
        });
        
        row.addEventListener('mouseleave', () => {
            isDown = false;
        });
        
        row.addEventListener('mouseup', () => {
            isDown = false;
        });
        
        row.addEventListener('mousemove', (e) => {
            if (!isDown) return;
            e.preventDefault();
            const x = e.pageX - row.offsetLeft;
            const walk = (x - startX) * 2;
            row.scrollLeft = scrollLeft - walk;
        });
    });
    
    // Modal functions
    function showDetails(contentId, contentType) {
        const modal = document.getElementById('videoModal');
        const modalBody = document.getElementById('modal-body');
        
        modalBody.innerHTML = `
            <div style="padding: 20px;">
                <h2>Content Details</h2>
                <p>Content ID: ${contentId}</p>
                <p>Type: ${contentType}</p>
                <div style="display: flex; gap: 20px; margin: 20px 0;">
                    <button onclick="playVideo('https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4')" 
                            class="btn btn-primary">
                        <i class="fas fa-play"></i> Play Demo
                    </button>
                    <button onclick="addToMyList(${contentId}, '${contentType}')" 
                            class="btn btn-secondary">
                        <i class="fas fa-plus"></i> Add to My List
                    </button>
                </div>
                <p>This modal would show detailed information about the content, including description, cast, and related content.</p>
            </div>
        `;
        modal.style.display = 'block';
    }
    
    function closeModal() {
        document.getElementById('videoModal').style.display = 'none';
        document.getElementById('profileModal').style.display = 'none';
        document.getElementById('accountModal').style.display = 'none';
    }
    
    // Close modal when clicking outside
    window.onclick = function(event) {
        const modals = ['videoModal', 'profileModal', 'accountModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        });
    }
    
    function playVideo(videoUrl) {
        if (!videoUrl) {
            alert('Video URL not available');
            return;
        }
        
        const modal = document.getElementById('videoModal');
        const modalBody = document.getElementById('modal-body');
        
        modalBody.innerHTML = `
            <video controls autoplay style="width: 100%; height: 500px;">
                <source src="${videoUrl}" type="video/mp4">
                Your browser does not support the video tag.
            </video>
            <div style="padding: 20px; background: var(--netflix-dark);">
                <button onclick="showDetails(1, 'movie')" class="btn btn-secondary" style="margin-top: 10px;">
                    <i class="fas fa-info-circle"></i> More Info
                </button>
            </div>
        `;
        modal.style.display = 'block';
    }
    
    // Profile Management
    function switchProfile(profileId) {
        alert(`Switching to profile ${profileId}`);
        // In real app, make AJAX call to switch profile
        location.reload();
    }
    
    function showProfileManager() {
        document.getElementById('profileModal').style.display = 'block';
    }
    
    function showAccountManager() {
        document.getElementById('accountModal').style.display = 'block';
    }
    
    function selectProfile(profileId) {
        alert(`Selected profile ${profileId}`);
        // Update active profile
        document.querySelectorAll('.profile-avatar').forEach(img => {
            img.style.borderColor = 'transparent';
        });
        event.target.closest('.profile-card').querySelector('.profile-avatar').style.borderColor = 'var(--netflix-red)';
    }
    
    function addNewProfile() {
        const name = prompt('Enter profile name:');
        if (name) {
            const isKid = confirm('Is this a kids profile?');
            alert(`Creating ${isKid ? 'kids' : 'regular'} profile: ${name}`);
            // In real app, make AJAX call to create profile
        }
    }
    
    // Account Management
    function changePlan() {
        alert('Redirecting to plan change page...');
        // In real app, redirect to plan management page
    }
    
    function updatePayment() {
        alert('Opening payment update form...');
        // In real app, show payment form
    }
    
    // Pricing Section
    function showPricing() {
        document.getElementById('pricingSection').style.display = 'block';
        document.getElementById('pricingSection').scrollIntoView({ behavior: 'smooth' });
    }
    
    function hidePricing() {
        document.getElementById('pricingSection').style.display = 'none';
    }
    
    // Content Management
    function addToMyList(contentId, contentType) {
        // Simulate API call
        showNotification(`Added content ${contentId} (${contentType}) to My List`, 'success');
        
        // In a real app, make an AJAX call here
        // fetch('api/add-to-list.php', { method: 'POST', body: JSON.stringify({contentId, contentType}) })
    }
    
    function removeFromMyList(event, contentId, contentType) {
        event.stopPropagation();
        
        // Remove from DOM
        const item = event.target.closest('.content-item');
        if (item) {
            item.style.opacity = '0';
            setTimeout(() => item.remove(), 300);
        }
        
        showNotification(`Removed content ${contentId} from My List`, 'warning');
        
        // In a real app, make an AJAX call here
        // fetch('api/remove-from-list.php', { method: 'POST', body: JSON.stringify({contentId, contentType}) })
    }
    
    // Notification System
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 25px;
            background: ${type === 'success' ? '#46d246' : type === 'warning' ? '#ff9800' : 'var(--netflix-gray)'};
            color: white;
            border-radius: 4px;
            z-index: 3000;
            animation: slideInRight 0.3s ease-out;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        `;
        notification.textContent = message;
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
    
    // Add animation keyframes for notification
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);
    
    // Search functionality
    document.querySelector('.search-input')?.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            const query = this.value.trim();
            if (query) {
                window.location.href = `search.php?q=${encodeURIComponent(query)}`;
            }
        }
    });
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Enhanced Netflix Browse Page Loaded');
        
        // Initialize carousel
        initCarousel();
        
        // Add fade-in animation to content sections
        const sections = document.querySelectorAll('.content-section');
        sections.forEach((section, index) => {
            section.style.animationDelay = `${index * 0.1}s`;
            section.style.animation = 'fadeIn 0.5s ease-out';
        });
        
        // Add hover effects to pricing items
        document.querySelectorAll('.pricing-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateX(10px)';
                this.style.boxShadow = '0 5px 15px rgba(229, 9, 20, 0.3)';
            });
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateX(0)';
                this.style.boxShadow = 'none';
            });
        });
    });
    </script>
</body>
</html>