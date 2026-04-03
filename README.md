# 电子竞技比赛系统

一个简单的数据库驱动网站，用于展示电子竞技比赛数据。

## 技术栈

- **后端**: PHP 8.2 (原生，无框架)
- **数据库**: MySQL 8.0
- **Web服务器**: Nginx Alpine
- **容器化**: Docker Compose

## 快速启动

```bash
# 克隆项目后，在项目根目录执行
docker compose up -d

# 等待所有服务启动（约 30 秒）
docker compose ps

# 查看实时日志
docker compose logs -f
```

## 启动成功标志

当所有容器状态显示为 `healthy` 时，表示启动成功：

```
NAME            STATUS
esports-mysql   Up (healthy)
esports-php     Up (healthy)
esports-nginx   Up (healthy)
```

## 访问地址

| 服务 | URL |
|------|-----|
| **首页** | http://localhost:8080 |
| **团队详情** | http://localhost:8080/team.php?id=1 |

## 功能特性

- ✅ 欢迎信息（动态统计战队/玩家/赛事数量）
- ✅ 十大游戏玩家排行榜（按平均分数排序）
- ✅ 团队联系详情页（含成员列表）
- ✅ 响应式 Cyberpunk 风格 UI
- ✅ 邮箱 mailto 链接支持

## 项目结构

```
├── docker-compose.yml      # Docker 编排配置
├── backend/                # 后端 PHP 源代码
│   ├── Dockerfile          # PHP 容器构建
│   ├── nginx.conf          # Nginx 配置
│   ├── index.php           # 首页
│   ├── team.php            # 团队详情页
│   ├── includes/           # 公共模块
│   │   ├── config.php      # 配置管理
│   │   ├── db.php          # 数据库连接
│   │   └── functions.php   # 公共函数
│   └── css/
│       └── style.css       # 样式文件
├── sql/
│   └── init.sql            # 数据库初始化脚本
└── docs/                   # 项目文档
    ├── Requirements.md     # 需求文档
    ├── Roadmap.md          # 开发路线图
    ├── DesignSpec.md       # 设计规范
    └── SelfTestReport.md   # 自测报告
```

## 常用命令

```bash
# 启动服务
docker compose up -d

# 查看容器状态
docker compose ps

# 查看日志
docker compose logs -f

# 重启服务
docker compose restart

# 停止服务
docker compose down

# 停止并清除数据卷（重置数据库）
docker compose down -v
```

## 环境要求

- Docker 20.10+
- Docker Compose 2.0+

---

*© 2026 电子竞技比赛系统. All Rights Reserved.*
