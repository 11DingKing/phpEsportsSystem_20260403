<?php
/**
 * 公共函数库
 */

require_once __DIR__ . '/db.php';

/**
 * 获取统计数据：战队数量、玩家数量、赛事数量
 */
function getStatistics(): array {
    $db = db();
    
    return [
        'team_count' => (int) $db->fetchColumn('SELECT COUNT(*) FROM teams'),
        'player_count' => (int) $db->fetchColumn('SELECT COUNT(*) FROM players'),
        'event_count' => (int) $db->fetchColumn('SELECT COUNT(*) FROM events'),
    ];
}

/**
 * 获取前十名玩家（按平均分数排序，需参加2场以上比赛）
 */
function getTopPlayers(int $limit = 10): array {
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
            ROUND(AVG(m.score), 0) AS avg_score
        FROM players p
        INNER JOIN teams t ON p.team_id = t.team_id
        INNER JOIN matches m ON p.player_id = m.player_id
        GROUP BY p.player_id, p.player_name, p.nickname, t.team_id, t.team_name, t.email
        HAVING COUNT(m.match_id) > 1
        ORDER BY avg_score DESC
        LIMIT :limit
    ";
    
    return db()->fetchAll($sql, ['limit' => $limit]);
}

/**
 * 根据ID获取战队详情
 */
function getTeamById(int $teamId): ?array {
    $sql = "SELECT * FROM teams WHERE team_id = :team_id";
    return db()->fetchOne($sql, ['team_id' => $teamId]);
}

/**
 * 获取战队的所有玩家
 */
function getTeamPlayers(int $teamId): array {
    $sql = "
        SELECT 
            p.*,
            COUNT(m.match_id) AS match_count,
            SUM(m.is_champion) AS champion_count,
            ROUND(AVG(m.score), 0) AS avg_score
        FROM players p
        LEFT JOIN matches m ON p.player_id = m.player_id
        WHERE p.team_id = :team_id
        GROUP BY p.player_id
        ORDER BY avg_score DESC
    ";
    return db()->fetchAll($sql, ['team_id' => $teamId]);
}

/**
 * HTML 转义输出
 */
function e(string $string): string {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * 格式化数字（千位分隔）
 */
function formatNumber($number): string {
    return number_format((float) $number, 0, '.', ',');
}

/**
 * 获取排名图标
 */
function getRankIcon(int $rank): string {
    $icons = [
        1 => '<span class="rank-icon rank-gold">1</span>',
        2 => '<span class="rank-icon rank-silver">2</span>',
        3 => '<span class="rank-icon rank-bronze">3</span>',
    ];
    return $icons[$rank] ?? '<span class="rank-icon">' . $rank . '</span>';
}
