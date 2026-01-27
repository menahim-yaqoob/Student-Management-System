<?php
function getTrendingContent($limit = 10) {
    global $db;
    
    // Get trending movies and shows (based on watch history in last 7 days)
    $sql = "
        SELECT 
            m.id,
            m.title,
            m.description,
            m.thumbnail_url,
            m.rating,
            m.release_year as year,
            'movie' as type,
            COUNT(wh.id) as watch_count
        FROM movies m
        LEFT JOIN watch_history wh ON m.id = wh.content_id AND wh.content_type = 'movie'
        WHERE wh.watched_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY m.id
        UNION ALL
        SELECT 
            t.id,
            t.title,
            t.description,
            t.thumbnail_url,
            t.rating,
            t.start_year as year,
            'tv_show' as type,
            COUNT(wh.id) as watch_count
        FROM tv_shows t
        LEFT JOIN watch_history wh ON t.id = wh.content_id AND wh.content_type = 'tv_show'
        WHERE wh.watched_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
        GROUP BY t.id
        ORDER BY watch_count DESC, rating DESC
        LIMIT ?
    ";
    
    $result = $db->query($sql, [$limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getFeaturedContent($limit = 5) {
    global $db;
    
    $sql = "
        (SELECT id, title, description, thumbnail_url, video_url, trailer_url, 'movie' as type 
         FROM movies WHERE featured = 1 LIMIT ?)
        UNION ALL
        (SELECT id, title, description, thumbnail_url, NULL as video_url, trailer_url, 'tv_show' as type 
         FROM tv_shows WHERE featured = 1 LIMIT ?)
        ORDER BY RAND()
        LIMIT ?
    ";
    
    $result = $db->query($sql, [$limit, $limit, $limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getContinueWatching($user_id, $limit = 10) {
    global $db;
    
    $sql = "
        SELECT 
            wh.content_id,
            wh.content_type,
            wh.progress,
            CASE 
                WHEN wh.content_type = 'movie' THEN m.title
                WHEN wh.content_type = 'tv_show' THEN t.title
            END as title,
            CASE 
                WHEN wh.content_type = 'movie' THEN m.thumbnail_url
                WHEN wh.content_type = 'tv_show' THEN t.thumbnail_url
            END as thumbnail_url,
            CASE 
                WHEN wh.content_type = 'movie' THEN m.duration
                WHEN wh.content_type = 'tv_show' THEN e.duration
            END as duration
        FROM watch_history wh
        LEFT JOIN movies m ON wh.content_type = 'movie' AND wh.content_id = m.id
        LEFT JOIN tv_shows t ON wh.content_type = 'tv_show' AND wh.content_id = t.id
        LEFT JOIN episodes e ON wh.content_type = 'tv_show' AND e.tv_show_id = t.id
        WHERE wh.user_id = ? 
        AND wh.progress > 0
        ORDER BY wh.watched_at DESC
        LIMIT ?
    ";
    
    $result = $db->query($sql, [$user_id, $limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getMyList($user_id, $limit = 10) {
    global $db;
    
    $sql = "
        SELECT 
            ml.content_id,
            ml.content_type,
            CASE 
                WHEN ml.content_type = 'movie' THEN m.title
                WHEN ml.content_type = 'tv_show' THEN t.title
            END as title,
            CASE 
                WHEN ml.content_type = 'movie' THEN m.thumbnail_url
                WHEN ml.content_type = 'tv_show' THEN t.thumbnail_url
            END as thumbnail_url
        FROM my_list ml
        LEFT JOIN movies m ON ml.content_type = 'movie' AND ml.content_id = m.id
        LEFT JOIN tv_shows t ON ml.content_type = 'tv_show' AND ml.content_id = t.id
        WHERE ml.user_id = ?
        ORDER BY ml.added_at DESC
        LIMIT ?
    ";
    
    $result = $db->query($sql, [$user_id, $limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getRecommendedContent($user_id, $limit = 10) {
    global $db;
    
    // Get user's watched categories and recommend similar content
    $sql = "
        SELECT 
            c.id,
            c.title,
            c.description,
            c.thumbnail_url,
            c.rating,
            'movie' as type
        FROM movies c
        WHERE c.id NOT IN (
            SELECT content_id 
            FROM watch_history 
            WHERE user_id = ? AND content_type = 'movie'
        )
        AND EXISTS (
            SELECT 1 
            FROM content_categories cc
            JOIN watch_history wh ON wh.content_id = cc.content_id 
                AND wh.content_type = cc.content_type
            WHERE wh.user_id = ?
            AND cc.category_id IN (
                SELECT category_id 
                FROM content_categories 
                WHERE content_id = c.id AND content_type = 'movie'
            )
        )
        ORDER BY c.rating DESC, RAND()
        LIMIT ?
    ";
    
    $result = $db->query($sql, [$user_id, $user_id, $limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getAllCategories() {
    global $db;
    
    $sql = "SELECT * FROM categories ORDER BY name";
    $result = $db->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function getContentByCategory($category_id, $limit = 10) {
    global $db;
    
    $sql = "
        (SELECT 
            m.id,
            m.title,
            m.description,
            m.thumbnail_url,
            m.rating,
            'movie' as type
        FROM movies m
        JOIN content_categories cc ON m.id = cc.content_id AND cc.content_type = 'movie'
        WHERE cc.category_id = ?
        LIMIT ?)
        UNION ALL
        (SELECT 
            t.id,
            t.title,
            t.description,
            t.thumbnail_url,
            t.rating,
            'tv_show' as type
        FROM tv_shows t
        JOIN content_categories cc ON t.id = cc.content_id AND cc.content_type = 'tv_show'
        WHERE cc.category_id = ?
        LIMIT ?)
        ORDER BY rating DESC
    ";
    
    $result = $db->query($sql, [$category_id, $limit, $category_id, $limit]);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function searchContent($query, $type = null, $limit = 20) {
    global $db;
    
    $search_query = "%" . $db->escape($query) . "%";
    $params = [$search_query, $search_query];
    
    $type_condition = "";
    if ($type) {
        $type_condition = " AND type = ?";
        $params[] = $type;
    }
    
    $sql = "
        (SELECT id, title, description, thumbnail_url, rating, 'movie' as type 
         FROM movies 
         WHERE title LIKE ? OR description LIKE ?)
        UNION ALL
        (SELECT id, title, description, thumbnail_url, rating, 'tv_show' as type 
         FROM tv_shows 
         WHERE title LIKE ? OR description LIKE ?)
        {$type_condition}
        ORDER BY 
            CASE 
                WHEN title LIKE ? THEN 1
                WHEN description LIKE ? THEN 2
                ELSE 3
            END,
            rating DESC
        LIMIT ?
    ";
    
    $params[] = $search_query;
    $params[] = $search_query;
    $params[] = $limit;
    
    $result = $db->query($sql, $params);
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>