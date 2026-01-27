CREATE DATABASE IF NOT EXISTS netflix_clone;
USE netflix_clone;

-- Users table
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    profile_picture VARCHAR(255) DEFAULT 'default.png',
    subscription_type ENUM('basic', 'standard', 'premium') DEFAULT 'basic',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Movies table
CREATE TABLE movies (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    release_year YEAR,
    duration INT, -- in minutes
    thumbnail_url VARCHAR(255),
    video_url VARCHAR(255),
    trailer_url VARCHAR(255),
    rating DECIMAL(3,1),
    age_rating VARCHAR(10),
    genre VARCHAR(100),
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TV Shows table
CREATE TABLE tv_shows (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    start_year YEAR,
    end_year YEAR NULL,
    thumbnail_url VARCHAR(255),
    trailer_url VARCHAR(255),
    rating DECIMAL(3,1),
    age_rating VARCHAR(10),
    genre VARCHAR(100),
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Episodes table
CREATE TABLE episodes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tv_show_id INT,
    season_number INT,
    episode_number INT,
    title VARCHAR(255),
    description TEXT,
    duration INT,
    video_url VARCHAR(255),
    thumbnail_url VARCHAR(255),
    release_date DATE,
    FOREIGN KEY (tv_show_id) REFERENCES tv_shows(id) ON DELETE CASCADE
);

-- Watch history
CREATE TABLE watch_history (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    content_id INT,
    content_type ENUM('movie', 'tv_show'),
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    progress INT DEFAULT 0, -- in seconds
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- My List
CREATE TABLE my_list (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    content_id INT,
    content_type ENUM('movie', 'tv_show'),
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_list (user_id, content_id, content_type)
);

-- Categories
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) UNIQUE NOT NULL
);

-- Content categories relationship
CREATE TABLE content_categories (
    content_id INT,
    category_id INT,
    content_type ENUM('movie', 'tv_show'),
    PRIMARY KEY (content_id, category_id, content_type),
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);