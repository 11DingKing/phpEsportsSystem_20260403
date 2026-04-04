<?php
/**
 * 搜索 API 接口
 */

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
    $matchType = isset($_GET['match_type']) ? trim($_GET['match_type']) : '';
    $timeRange = isset($_GET['time_range']) ? trim($_GET['time_range']) : '';
    $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 50;

    $sql = "
        SELECT 
            p.player_id,
            p.player_name,
            p.nickname,
            t.team_id,
            t.team_name,
            t.email AS team_email,
            COUNT(m.match_id) AS match_count,
            SUM(m.is_champion) AS champion_count,
            ROUND(AVG(m.score), 0) AS avg_score,
            MAX(m.match_date) AS last_match_date
        FROM players p
        INNER JOIN teams t ON p.team_id = t.team_id
        INNER JOIN matches m ON p.player_id = m.player_id
        WHERE 1=1
    ";

    $params = [];

    if (!empty($keyword)) {
        $likeKeyword = '%' . $keyword . '%';
        $sql .= " AND (
            p.player_name LIKE ? 
            OR p.nickname LIKE ? 
            OR t.team_name LIKE ?
        )";
        $params[] = $likeKeyword;
        $params[] = $likeKeyword;
        $params[] = $likeKeyword;
    }

    if (!empty($timeRange)) {
        $now = date('Y-m-d');
        switch ($timeRange) {
            case 'week':
                $sql .= " AND m.match_date >= DATE_SUB(?, INTERVAL 7 DAY)";
                $params[] = $now;
                break;
            case 'month':
                $sql .= " AND m.match_date >= DATE_SUB(?, INTERVAL 1 MONTH)";
                $params[] = $now;
                break;
            case 'quarter':
                $sql .= " AND m.match_date >= DATE_SUB(?, INTERVAL 3 MONTH)";
                $params[] = $now;
                break;
            case 'year':
                $sql .= " AND m.match_date >= DATE_SUB(?, INTERVAL 1 YEAR)";
                $params[] = $now;
                break;
        }
    }

    $sql .= "
        GROUP BY p.player_id, p.player_name, p.nickname, t.team_id, t.team_name, t.email
        HAVING COUNT(m.match_id) > 1
        ORDER BY avg_score DESC
        LIMIT ?
    ";
    $params[] = $limit;

    $results = db()->fetchAll($sql, $params);

    $response = [
        'success' => true,
        'data' => $results,
        'total' => count($results),
        'filters' => [
            'keyword' => $keyword,
            'match_type' => $matchType,
            'time_range' => $timeRange
        ]
    ];

    echo json_encode($response, JSON_UNESCAPED_UNICODE);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => '搜索失败: ' . $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
