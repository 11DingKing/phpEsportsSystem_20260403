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

            <!-- 搜索和筛选区域 -->
            <div class="search-container">
                <div class="search-wrapper">
                    <div class="search-input-wrapper">
                        <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" id="searchInput" class="search-input" placeholder="搜索玩家名字或战队名字...">
                        <button id="clearSearch" class="clear-btn" style="display: none;">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                        <div id="searchHistory" class="search-history" style="display: none;">
                            <div class="history-header">
                                <span>搜索历史</span>
                                <button id="clearHistory" class="clear-history-btn">清除</button>
                            </div>
                            <div id="historyList" class="history-list"></div>
                        </div>
                    </div>
                </div>

                <div class="filters-wrapper">
                    <div class="filter-group">
                        <label class="filter-label">时间范围</label>
                        <select id="timeRangeFilter" class="filter-select">
                            <option value="">全部时间</option>
                            <option value="week">最近一周</option>
                            <option value="month">最近一月</option>
                            <option value="quarter">最近三月</option>
                            <option value="year">最近一年</option>
                        </select>
                    </div>
                    <button id="resetFilters" class="reset-btn">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path>
                            <path d="M3 3v5h5"></path>
                        </svg>
                        重置
                    </button>
                </div>
            </div>

            <!-- 搜索状态提示 -->
            <div id="searchStatus" class="search-status" style="display: none;">
                <div class="loading-spinner"></div>
                <span>搜索中...</span>
            </div>

            <!-- 搜索结果提示 -->
            <div id="searchResultInfo" class="search-result-info" style="display: none;"></div>

            <!-- 表格容器 -->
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
                    <tbody id="playerTableBody">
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

            <!-- 无结果提示 -->
            <div id="noResults" class="no-results" style="display: none;">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="M21 21l-4.35-4.35"></path>
                    <path d="M8 11h6"></path>
                </svg>
                <p>没有找到匹配的玩家或战队</p>
                <p class="no-results-hint">尝试使用其他关键词搜索</p>
            </div>
        </div>
    </section>

    <!-- 页脚 -->
    <footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
    (function() {
        'use strict';

        const SEARCH_HISTORY_KEY = 'esports_search_history';
        const DEBOUNCE_DELAY = 300;
        const MAX_HISTORY_ITEMS = 5;

        const searchInput = document.getElementById('searchInput');
        const clearSearchBtn = document.getElementById('clearSearch');
        const searchHistory = document.getElementById('searchHistory');
        const historyList = document.getElementById('historyList');
        const clearHistoryBtn = document.getElementById('clearHistory');
        const timeRangeFilter = document.getElementById('timeRangeFilter');
        const resetFiltersBtn = document.getElementById('resetFilters');
        const playerTableBody = document.getElementById('playerTableBody');
        const searchStatus = document.getElementById('searchStatus');
        const searchResultInfo = document.getElementById('searchResultInfo');
        const noResults = document.getElementById('noResults');

        let debounceTimer = null;
        let currentKeyword = '';
        let originalPlayers = [];

        function init() {
            saveOriginalPlayers();
            bindEvents();
        }

        function saveOriginalPlayers() {
            const rows = playerTableBody.querySelectorAll('.player-row');
            originalPlayers = Array.from(rows).map(row => ({
                rank: parseInt(row.dataset.rank),
                player_name: row.querySelector('.player-name').textContent,
                nickname: row.querySelector('.player-nickname').textContent,
                team_name: row.querySelector('.team-link').textContent,
                team_email: row.querySelector('.team-email').textContent,
                team_id: row.querySelector('.team-link').href.match(/id=(\d+)/)?.[1] || 0,
                champion_count: parseInt(row.querySelector('.champion-badge').textContent),
                avg_score: parseInt(row.querySelector('.score-value').textContent.replace(/,/g, ''))
            }));
        }

        function bindEvents() {
            searchInput.addEventListener('input', handleInput);
            searchInput.addEventListener('focus', handleFocus);
            searchInput.addEventListener('blur', handleBlur);
            clearSearchBtn.addEventListener('click', clearSearch);
            clearHistoryBtn.addEventListener('click', clearHistory);
            timeRangeFilter.addEventListener('change', handleFilterChange);
            resetFiltersBtn.addEventListener('click', resetFilters);

            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchHistory.contains(e.target)) {
                    hideSearchHistory();
                }
            });
        }

        function handleInput(e) {
            const value = e.target.value.trim();
            clearSearchBtn.style.display = value ? 'block' : 'none';

            if (debounceTimer) {
                clearTimeout(debounceTimer);
            }

            if (value === currentKeyword) return;

            if (value === '') {
                resetToOriginal();
                currentKeyword = '';
                return;
            }

            debounceTimer = setTimeout(() => {
                performSearch(value);
            }, DEBOUNCE_DELAY);
        }

        function handleFocus() {
            const history = getSearchHistory();
            if (history.length > 0) {
                renderHistory(history);
                showSearchHistory();
            }
        }

        function handleBlur() {
            setTimeout(() => {
                if (!searchHistory.matches(':hover')) {
                    hideSearchHistory();
                }
            }, 200);
        }

        async function performSearch(keyword) {
            currentKeyword = keyword;
            showSearchStatus();

            const timeRange = timeRangeFilter.value;
            const params = new URLSearchParams();
            if (keyword) {
                params.append('keyword', keyword);
            }
            if (timeRange) {
                params.append('time_range', timeRange);
            }

            try {
                const response = await fetch('api/search.php?' + params.toString());
                const data = await response.json();

                hideSearchStatus();

                if (data.success) {
                    renderResults(data.data, keyword);
                    if (keyword) {
                        addToHistory(keyword);
                    }
                } else {
                    showError(data.error);
                }
            } catch (error) {
                hideSearchStatus();
                console.error('Search error:', error);
                fallbackSearch(keyword, timeRange);
            }
        }

        function fallbackSearch(keyword, timeRange) {
            const lowerKeyword = keyword.toLowerCase();
            const filtered = originalPlayers.filter(player => {
                const matchKeyword = player.player_name.toLowerCase().includes(lowerKeyword) ||
                    player.nickname.toLowerCase().includes(lowerKeyword) ||
                    player.team_name.toLowerCase().includes(lowerKeyword);
                return matchKeyword;
            });
            renderResults(filtered, keyword);
        }

        function renderResults(players, keyword) {
            if (players.length === 0) {
                playerTableBody.innerHTML = '';
                noResults.style.display = 'flex';
                searchResultInfo.style.display = 'none';
                return;
            }

            noResults.style.display = 'none';

            const timeRange = timeRangeFilter.value;
            if (keyword || timeRange) {
                searchResultInfo.innerHTML = `找到 <span class="result-count">${players.length}</span> 条匹配结果`;
                searchResultInfo.style.display = 'block';
            } else {
                searchResultInfo.style.display = 'none';
            }

            playerTableBody.innerHTML = players.map((player, index) => {
                const rank = player.rank || (index + 1);
                const playerName = highlightText(player.player_name, keyword);
                const nickname = highlightText(player.nickname, keyword);
                const teamName = highlightText(player.team_name, keyword);

                return `
                    <tr class="player-row" data-rank="${rank}">
                        <td class="td-rank">
                            ${getRankIconHtml(rank)}
                        </td>
                        <td class="td-player">
                            <div class="player-info">
                                <span class="player-name">${playerName}</span>
                                <span class="player-nickname">${nickname}</span>
                            </div>
                        </td>
                        <td class="td-team">
                            <div class="team-cell">
                                <a href="team.php?id=${player.team_id}" class="team-link">${teamName}</a>
                                <a href="mailto:${player.team_email}" class="team-email" title="发送邮件">
                                    ${player.team_email}
                                </a>
                            </div>
                        </td>
                        <td class="td-champion">
                            <span class="champion-badge">${player.champion_count}</span>
                        </td>
                        <td class="td-score">
                            <span class="score-value">${formatNumber(player.avg_score)}</span>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function highlightText(text, keyword) {
            if (!keyword) return escapeHtml(text);
            
            const escapedKeyword = escapeRegex(keyword);
            const regex = new RegExp(`(${escapedKeyword})`, 'gi');
            const parts = text.split(regex);
            
            return parts.map(part => {
                if (part.toLowerCase() === keyword.toLowerCase()) {
                    return `<span class="highlight-text">${escapeHtml(part)}</span>`;
                }
                return escapeHtml(part);
            }).join('');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        function escapeRegex(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }

        function getRankIconHtml(rank) {
            const icons = {
                1: '<span class="rank-icon rank-gold">1</span>',
                2: '<span class="rank-icon rank-silver">2</span>',
                3: '<span class="rank-icon rank-bronze">3</span>',
            };
            return icons[rank] || '<span class="rank-icon">' + rank + '</span>';
        }

        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }

        function resetToOriginal() {
            renderResults(originalPlayers, '');
            searchResultInfo.style.display = 'none';
            noResults.style.display = 'none';
        }

        function clearSearch() {
            searchInput.value = '';
            clearSearchBtn.style.display = 'none';
            currentKeyword = '';
            resetToOriginal();
            searchInput.focus();
        }

        function handleFilterChange() {
            const timeRange = timeRangeFilter.value;
            if (currentKeyword || timeRange) {
                performSearch(currentKeyword);
            } else {
                resetToOriginal();
            }
        }

        function resetFilters() {
            searchInput.value = '';
            clearSearchBtn.style.display = 'none';
            timeRangeFilter.value = '';
            currentKeyword = '';
            resetToOriginal();
        }

        function showSearchStatus() {
            searchStatus.style.display = 'flex';
        }

        function hideSearchStatus() {
            searchStatus.style.display = 'none';
        }

        function showError(message) {
            console.error('Search error:', message);
        }

        function showSearchHistory() {
            searchHistory.style.display = 'block';
        }

        function hideSearchHistory() {
            searchHistory.style.display = 'none';
        }

        function getSearchHistory() {
            try {
                const history = localStorage.getItem(SEARCH_HISTORY_KEY);
                return history ? JSON.parse(history) : [];
            } catch (e) {
                return [];
            }
        }

        function saveSearchHistory(history) {
            try {
                localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(history));
            } catch (e) {
                console.warn('Failed to save search history:', e);
            }
        }

        function addToHistory(keyword) {
            if (!keyword.trim()) return;

            let history = getSearchHistory();
            history = history.filter(item => item.toLowerCase() !== keyword.toLowerCase());
            history.unshift(keyword);
            history = history.slice(0, MAX_HISTORY_ITEMS);
            saveSearchHistory(history);
        }

        function renderHistory(history) {
            if (history.length === 0) {
                hideSearchHistory();
                return;
            }

            historyList.innerHTML = history.map((item, index) => `
                <div class="history-item" data-keyword="${escapeHtml(item)}">
                    <svg class="history-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"></circle>
                        <polyline points="12,6 12,12 16,14"></polyline>
                    </svg>
                    <span class="history-text">${escapeHtml(item)}</span>
                </div>
            `).join('');

            historyList.querySelectorAll('.history-item').forEach(item => {
                item.addEventListener('click', function() {
                    const keyword = this.dataset.keyword;
                    searchInput.value = keyword;
                    clearSearchBtn.style.display = 'block';
                    hideSearchHistory();
                    performSearch(keyword);
                });
            });
        }

        function clearHistory() {
            saveSearchHistory([]);
            hideSearchHistory();
        }

        init();
    })();
    </script>
</body>
</html>
