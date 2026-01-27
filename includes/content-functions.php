<?php
// Sample content functions - replace with your actual database queries

function getTrendingContent($limit = 10) {
    // Return sample data for testing
    return [
        [
            'id' => 1,
            'title' => 'Stranger Things',
            'description' => 'When a young boy vanishes, a small town uncovers a mystery involving secret experiments.',
            'thumbnail_url' => 'https://image.tmdb.org/t/p/w500/x2LSRK2Cm7MZhjluni1msVJ3wDF.jpg',
            'type' => 'tv_show'
        ],
        // Add more sample items...
    ];
}

function getContinueWatching($user_id, $limit = 10) {
    return [];
}

function getMyList($user_id, $limit = 10) {
    return [];
}

function getRecommendedContent($user_id, $limit = 10) {
    return [];
}

function getAllCategories() {
    return [
        ['id' => 1, 'name' => 'Popular on Netflix', 'slug' => 'popular'],
        ['id' => 2, 'name' => 'Action Movies', 'slug' => 'action'],
        ['id' => 3, 'name' => 'Comedies', 'slug' => 'comedy'],
    ];
}

function getContentByCategory($category_id, $limit = 10) {
    // Return sample content for the category
    return [
        [
            'id' => $category_id * 10 + 1,
            'title' => 'Sample Movie ' . $category_id,
            'description' => 'This is a sample movie description.',
            'thumbnail_url' => 'https://image.tmdb.org/t/p/w500/6MKr3KgOLmzOP6MSuZERO41Lpkt.jpg',
            'type' => 'movie'
        ],
        // Add more...
    ];
}

function getFeaturedContent($limit = 1) {
    return [
        [
            'id' => 1,
            'title' => 'The Witcher',
            'description' => 'Geralt of Rivia, a mutated monster-hunter for hire, journeys toward his destiny in a turbulent world where people often prove more wicked than beasts.',
            'thumbnail_url' => 'https://image.tmdb.org/t/p/w500/7vjaCdMw15FEbXyLQTVa04URsPm.jpg',
            'video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
            'type' => 'tv_show'
        ]
    ];
}
?>