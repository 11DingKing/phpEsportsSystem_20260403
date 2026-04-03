<?php
/**
 * 配置文件 - 电子竞技比赛系统
 */

// 数据库配置 (从环境变量读取，带默认值)
define('DB_HOST', getenv('DB_HOST') ?: 'mysql');
define('DB_NAME', getenv('DB_NAME') ?: 'esports');
define('DB_USER', getenv('DB_USER') ?: 'esports_user');
define('DB_PASS', getenv('DB_PASS') ?: 'esports_password');
define('DB_CHARSET', 'utf8mb4');

// 网站配置
define('SITE_NAME', '电子竞技比赛系统');
define('SITE_URL', 'http://localhost:8080');

// 错误报告 (生产环境应关闭)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 时区设置
date_default_timezone_set('Asia/Shanghai');
