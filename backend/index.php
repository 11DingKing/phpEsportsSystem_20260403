<?php
/**
 * 首页 - 电子竞技比赛系统
 */

require_once __DIR__ . '/includes/functions.php';

$stats = getStatistics();
$topPlayers = getTopPlayers(10);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(SITE_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@300;400;500;600;700&family=Russo+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- 导航栏 -->
    <nav class="navbar">
        <div class="container">
            <a href="index.php" class="logo">
                <svg class="logo-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polygon points="12 2 22 8.5 22 15.5 12 22 2 15.5 2 8.5 12 2"></polygon>
                    <line x1="12" y1="22" x2="12" y2="15.5"></line>
                    <polyline points="22 8.5 12 15.5 2 8.5"></polyline>
                </svg>
                <span>ESPORTS</span>
            </a>
            <div class="nav-links">
                <a href="index.php" class="nav-link active">首页</a>
            </div>
        </div>
    </nav>

    <!-- Hero 区域 -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="title-accent">电子竞技</span>
                    <br>比赛系统
                </h1>
                <p class="hero-subtitle">
                    欢迎来到电子竞技比赛系统！今年 
                    <span class="highlight"><?= $stats['team_count'] ?></span> 战队在 
                    <span class="highlight"><?= $stats['event_count'] ?></span> 赛事中输入了 
                    <span class="highlight"><?= $stats['player_count'] ?></span> 玩家！
                </p>
            </div>

            <!-- 统计卡片 -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="stat-number"><?= $stats['team_count'] ?></div>
                    <div class="stat-label">战队数量</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </div>
                    <div class="stat-number"><?= $stats['player_count'] ?></div>
                    <div class="stat-label">玩家数量</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon>
                        </svg>
                    </div>
                    <div class="stat-number"><?= $stats['event_count'] ?></div>
                    <div class="stat-label">赛事数量</div>
                </div>
            </div>
        </div>
    </section>

    <!-- 排行榜区域 -->
    <section class="leaderboard">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">
                    <svg class="section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8.21 13.89L7 23l5-3 5 3-1.21-9.12"></path>
                        <path d="M12 2a4 4 0 0 1 4 4c0 1.95-2 5-4 7-2-2-4-5.05-4-7a4 4 0 0 1 4-4z"></path>
                    </svg>
                    TOP 10 玩家排行榜
                </h2>
                <p class="section-desc">按平均分数排名（参加2场以上比赛的玩家）</p>
            </div>

            <div class="table-wrapper">
                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th class="th-rank">排名</th>
                            <th class="th-player">玩家</th>
                            <th class="th-team">战队</th>
                            <th class="th-champion">冠军数</th>
                            <th class="th-score">平均分数</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($topPlayers as $index => $player): ?>
                        <tr class="player-row" data-rank="<?= $index + 1 ?>">
                            <td class="td-rank">
                                <?= getRankIcon($index + 1) ?>
                            </td>
                            <td class="td-player">
                                <div class="player-info">
                                    <span class="player-name"><?= e($player['player_name']) ?></span>
                                    <span class="player-nickname"><?= e($player['nickname']) ?></span>
                                </div>
                            </td>
                            <td class="td-team">
                                <div class="team-cell">
                                    <a href="team.php?id=<?= $player['team_id'] ?>" class="team-link">
                                        <?= e($player['team_name']) ?>
                                    </a>
                                    <a href="mailto:<?= e($player['team_email']) ?>" class="team-email" title="发送邮件">
                                        <?= e($player['team_email']) ?>
                                    </a>
                                </div>
                            </td>
                            <td class="td-champion">
                                <span class="champion-badge"><?= $player['champion_count'] ?></span>
                            </td>
                            <td class="td-score">
                                <span class="score-value"><?= formatNumber($player['avg_score']) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
