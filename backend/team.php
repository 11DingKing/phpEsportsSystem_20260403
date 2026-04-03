<?php
/**
 * 团队详情页 - 电子竞技比赛系统
 */

require_once __DIR__ . '/includes/functions.php';

$teamId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$team = null;
$players = [];

if ($teamId > 0) {
    $team = getTeamById($teamId);
    if ($team) {
        $players = getTeamPlayers($teamId);
    }
}

if (!$team) {
    header('HTTP/1.0 404 Not Found');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $team ? e($team['team_name']) . ' - ' : '未找到 - ' ?><?= e(SITE_NAME) ?></title>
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
                <a href="index.php" class="nav-link">首页</a>
            </div>
        </div>
    </nav>

    <?php if ($team): ?>
    <!-- 团队详情 -->
    <section class="team-detail">
        <div class="container">
            <!-- 返回链接 -->
            <a href="index.php" class="back-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="19" y1="12" x2="5" y2="12"></line>
                    <polyline points="12 19 5 12 12 5"></polyline>
                </svg>
                返回排行榜
            </a>

            <!-- 团队卡片 -->
            <div class="team-card">
                <div class="team-header">
                    <div class="team-avatar">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                            <circle cx="9" cy="7" r="4"></circle>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                            <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                    <div class="team-title">
                        <h1><?= e($team['team_name']) ?></h1>
                        <?php if ($team['founded_year']): ?>
                        <span class="team-year">成立于 <?= $team['founded_year'] ?> 年</span>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="team-contact">
                    <h3 class="contact-title">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                        联系方式
                    </h3>
                    <div class="contact-list">
                        <div class="contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
                                <polyline points="22,6 12,13 2,6"></polyline>
                            </svg>
                            <a href="mailto:<?= e($team['email']) ?>" class="contact-link">
                                <?= e($team['email']) ?>
                            </a>
                        </div>
                        <?php if ($team['phone']): ?>
                        <div class="contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                            </svg>
                            <a href="tel:<?= e($team['phone']) ?>" class="contact-link">
                                <?= e($team['phone']) ?>
                            </a>
                        </div>
                        <?php endif; ?>
                        <?php if ($team['address']): ?>
                        <div class="contact-item">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span class="contact-text"><?= e($team['address']) ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- 战队成员 -->
            <?php if (!empty($players)): ?>
            <div class="team-members">
                <h2 class="members-title">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    战队成员 (<?= count($players) ?>)
                </h2>
                <div class="members-grid">
                    <?php foreach ($players as $player): ?>
                    <div class="member-card">
                        <div class="member-avatar">
                            <?= mb_substr($player['player_name'], 0, 1) ?>
                        </div>
                        <div class="member-info">
                            <div class="member-name"><?= e($player['player_name']) ?></div>
                            <div class="member-nickname"><?= e($player['nickname']) ?></div>
                        </div>
                        <div class="member-stats">
                            <?php if ($player['avg_score']): ?>
                            <div class="member-stat">
                                <span class="stat-value"><?= formatNumber($player['avg_score']) ?></span>
                                <span class="stat-label">平均分</span>
                            </div>
                            <?php endif; ?>
                            <?php if ($player['champion_count'] > 0): ?>
                            <div class="member-stat">
                                <span class="stat-value champion"><?= $player['champion_count'] ?></span>
                                <span class="stat-label">冠军</span>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </section>

    <?php else: ?>
    <!-- 404 页面 -->
    <section class="error-page">
        <div class="container">
            <div class="error-content">
                <h1 class="error-code">404</h1>
                <p class="error-message">未找到该战队</p>
                <a href="index.php" class="btn-primary">返回首页</a>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All Rights Reserved.</p>
        </div>
    </footer>
</body>
</html>
