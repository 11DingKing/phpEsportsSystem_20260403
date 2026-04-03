-- ============================================================
-- 电子竞技比赛系统 - 数据库初始化脚本
-- ============================================================

SET NAMES utf8mb4;
SET CHARACTER SET utf8mb4;

-- -----------------------------------------------------------
-- 表结构: teams (战队)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS teams (
    team_id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    founded_year INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 表结构: players (玩家)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS players (
    player_id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(100) NOT NULL,
    team_id INT NOT NULL,
    nickname VARCHAR(50) DEFAULT NULL,
    join_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 表结构: events (赛事)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    event_name VARCHAR(100) NOT NULL,
    event_date DATE DEFAULT NULL,
    prize_pool DECIMAL(12, 2) DEFAULT 0,
    location VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 表结构: matches (比赛记录/成绩)
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS matches (
    match_id INT AUTO_INCREMENT PRIMARY KEY,
    player_id INT NOT NULL,
    event_id INT NOT NULL,
    score INT NOT NULL DEFAULT 0,
    is_champion TINYINT(1) DEFAULT 0,
    match_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (player_id) REFERENCES players(player_id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------
-- 索引优化
-- -----------------------------------------------------------
CREATE INDEX idx_players_team ON players(team_id);
CREATE INDEX idx_matches_player ON matches(player_id);
CREATE INDEX idx_matches_event ON matches(event_id);
CREATE INDEX idx_matches_score ON matches(score DESC);

-- ============================================================
-- 测试数据
-- ============================================================

-- 插入战队数据
INSERT INTO teams (team_name, email, phone, address, founded_year) VALUES
('Team Alpha', 'contact@teamalpha.com', '+86-10-12345678', '北京市朝阳区电竞大厦A座', 2018),
('Team Beta', 'info@teambeta.com', '+86-21-87654321', '上海市浦东新区游戏中心', 2019),
('Team Gamma', 'support@teamgamma.com', '+86-20-11223344', '广州市天河区科技园', 2017),
('Team Delta', 'hello@teamdelta.com', '+86-755-55667788', '深圳市南山区创业路', 2020),
('Team Epsilon', 'team@epsilon.gg', '+86-28-99887766', '成都市高新区软件园', 2019),
('Team Zeta', 'contact@zetaesports.com', '+86-571-33445566', '杭州市滨江区网易大厦', 2018),
('Team Omega', 'info@omegagaming.com', '+86-25-77889900', '南京市建邺区奥体中心', 2021),
('Phoenix Rising', 'phoenix@rising.gg', '+86-29-11224455', '西安市雁塔区高新路', 2020),
('Shadow Legion', 'legion@shadow.com', '+86-23-66778899', '重庆市渝北区互联网产业园', 2019),
('Storm Breakers', 'storm@breakers.gg', '+86-27-44556677', '武汉市洪山区光谷', 2018),
('Cyber Knights', 'knights@cyber.com', '+86-24-22334455', '沈阳市和平区科技广场', 2021),
('Iron Wolves', 'wolves@iron.gg', '+86-531-88990011', '济南市历下区软件园', 2020);

-- 插入玩家数据
INSERT INTO players (player_name, team_id, nickname, join_date) VALUES
-- Team Alpha
('张伟', 1, 'CyberNinja', '2020-01-15'),
('李明', 1, 'DragonSlayer', '2020-03-20'),
('王强', 1, 'SilentStorm', '2021-06-10'),
-- Team Beta
('刘洋', 2, 'ShadowStrike', '2019-05-08'),
('陈晨', 2, 'FlashPoint', '2020-02-14'),
('杨帆', 2, 'IceBreaker', '2021-01-22'),
-- Team Gamma
('赵磊', 3, 'PhoenixRise', '2018-08-30'),
('孙浩', 3, 'ThunderBolt', '2019-11-05'),
('周杰', 3, 'NightHawk', '2020-07-18'),
-- Team Delta
('吴昊', 4, 'StormBreaker', '2020-09-12'),
('郑鹏', 4, 'BlazeFury', '2021-03-25'),
('冯涛', 4, 'SteelWall', '2021-08-08'),
-- Team Epsilon
('马超', 5, 'IronWolf', '2019-12-01'),
('黄勇', 5, 'SwiftBlade', '2020-04-16'),
('林峰', 5, 'DarkMatter', '2021-02-28'),
-- Team Zeta
('许强', 6, 'VoidWalker', '2018-10-22'),
('韩雷', 6, 'CrimsonTide', '2019-07-14'),
('曹明', 6, 'GhostRider', '2020-11-30'),
-- Team Omega
('邓辉', 7, 'NovaFlare', '2021-04-05'),
('田野', 7, 'CosmicDust', '2021-06-20'),
-- Phoenix Rising
('蒋伟', 8, 'AshPhoenix', '2020-08-15'),
('沈洋', 8, 'BurningWing', '2021-01-10'),
-- Shadow Legion
('钟磊', 9, 'ShadowMaster', '2019-09-28'),
('彭涛', 9, 'DarkLord', '2020-05-12'),
-- Storm Breakers
('曾浩', 10, 'ThunderStrike', '2018-11-08'),
('谭杰', 10, 'LightningBolt', '2019-04-22'),
('廖明', 10, 'WindRider', '2020-10-05'),
-- Cyber Knights
('侯磊', 11, 'PixelKnight', '2021-05-18'),
('龚涛', 11, 'DataStream', '2021-09-02'),
-- Iron Wolves
('段伟', 12, 'AlphaWolf', '2020-07-25'),
('雷洋', 12, 'SteelFang', '2021-02-14');

-- 插入赛事数据
INSERT INTO events (event_name, event_date, prize_pool, location) VALUES
('春季邀请赛 2024', '2024-03-15', 500000.00, '北京'),
('夏季联赛 2024', '2024-06-20', 800000.00, '上海'),
('秋季锦标赛 2024', '2024-09-10', 1000000.00, '广州'),
('冬季总决赛 2024', '2024-12-05', 1500000.00, '深圳'),
('全国电竞精英赛', '2024-04-25', 600000.00, '成都'),
('国际大师杯', '2024-07-30', 2000000.00, '杭州'),
('新秀挑战赛', '2024-05-18', 300000.00, '南京'),
('传奇对决赛', '2024-10-22', 1200000.00, '西安');

-- 插入比赛记录数据 (确保部分玩家有多场比赛)
INSERT INTO matches (player_id, event_id, score, is_champion, match_date) VALUES
-- 春季邀请赛
(1, 1, 2850, 1, '2024-03-15'),
(4, 1, 2720, 0, '2024-03-15'),
(7, 1, 2680, 0, '2024-03-15'),
(10, 1, 2550, 0, '2024-03-15'),
(13, 1, 2480, 0, '2024-03-15'),
(16, 1, 2420, 0, '2024-03-15'),
(2, 1, 2380, 0, '2024-03-15'),
(5, 1, 2350, 0, '2024-03-15'),

-- 夏季联赛
(1, 2, 2920, 1, '2024-06-20'),
(7, 2, 2850, 0, '2024-06-20'),
(4, 2, 2780, 0, '2024-06-20'),
(13, 2, 2720, 0, '2024-06-20'),
(10, 2, 2650, 0, '2024-06-20'),
(19, 2, 2580, 0, '2024-06-20'),
(22, 2, 2520, 0, '2024-06-20'),
(25, 2, 2480, 0, '2024-06-20'),

-- 秋季锦标赛
(7, 3, 2980, 1, '2024-09-10'),
(1, 3, 2890, 0, '2024-09-10'),
(4, 3, 2820, 0, '2024-09-10'),
(10, 3, 2750, 0, '2024-09-10'),
(16, 3, 2680, 0, '2024-09-10'),
(13, 3, 2620, 0, '2024-09-10'),
(8, 3, 2550, 0, '2024-09-10'),
(11, 3, 2490, 0, '2024-09-10'),

-- 冬季总决赛
(4, 4, 3050, 1, '2024-12-05'),
(1, 4, 2980, 0, '2024-12-05'),
(7, 4, 2920, 0, '2024-12-05'),
(10, 4, 2850, 0, '2024-12-05'),
(13, 4, 2780, 0, '2024-12-05'),
(25, 4, 2720, 0, '2024-12-05'),
(22, 4, 2650, 0, '2024-12-05'),
(16, 4, 2580, 0, '2024-12-05'),

-- 全国电竞精英赛
(10, 5, 2880, 1, '2024-04-25'),
(4, 5, 2810, 0, '2024-04-25'),
(1, 5, 2750, 0, '2024-04-25'),
(7, 5, 2690, 0, '2024-04-25'),
(13, 5, 2620, 0, '2024-04-25'),
(19, 5, 2550, 0, '2024-04-25'),
(3, 5, 2480, 0, '2024-04-25'),
(6, 5, 2420, 0, '2024-04-25'),

-- 国际大师杯
(1, 6, 3100, 1, '2024-07-30'),
(4, 6, 3020, 0, '2024-07-30'),
(7, 6, 2950, 0, '2024-07-30'),
(10, 6, 2880, 0, '2024-07-30'),
(25, 6, 2810, 0, '2024-07-30'),
(22, 6, 2750, 0, '2024-07-30'),
(13, 6, 2680, 0, '2024-07-30'),
(16, 6, 2620, 0, '2024-07-30'),

-- 新秀挑战赛
(19, 7, 2650, 1, '2024-05-18'),
(28, 7, 2580, 0, '2024-05-18'),
(29, 7, 2520, 0, '2024-05-18'),
(30, 7, 2460, 0, '2024-05-18'),
(11, 7, 2400, 0, '2024-05-18'),
(12, 7, 2350, 0, '2024-05-18'),
(20, 7, 2290, 0, '2024-05-18'),
(21, 7, 2230, 0, '2024-05-18'),

-- 传奇对决赛
(7, 8, 3150, 1, '2024-10-22'),
(4, 8, 3080, 0, '2024-10-22'),
(1, 8, 3010, 0, '2024-10-22'),
(10, 8, 2940, 0, '2024-10-22'),
(13, 8, 2870, 0, '2024-10-22'),
(25, 8, 2800, 0, '2024-10-22'),
(16, 8, 2730, 0, '2024-10-22'),
(22, 8, 2660, 0, '2024-10-22');

-- ============================================================
-- 验证数据
-- ============================================================
-- SELECT COUNT(*) as team_count FROM teams;
-- SELECT COUNT(*) as player_count FROM players;
-- SELECT COUNT(*) as event_count FROM events;
-- SELECT COUNT(*) as match_count FROM matches;
