# 设计规范 - 电子竞技比赛系统

## 1. 设计理念

### 1.1 视觉定位
**高端电竞风格** - 融合 Cyberpunk UI + Dark Mode OLED 美学，打造沉浸式游戏数据展示体验。

### 1.2 设计关键词
`Gaming` `Esports` `Premium` `Dark` `Neon` `Futuristic` `Competitive`

---

## 2. 色彩系统

### 2.1 主色板

```
┌─────────────────────────────────────────────────────────────┐
│  ESPORTS COLOR PALETTE                                      │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ██████  Primary (Deep Navy)     #0F172A                   │
│  ██████  Secondary (Slate)       #1E293B                   │
│  ██████  Background (Void Black) #020617                   │
│  ██████  Surface (Card BG)       #0F172A                   │
│                                                             │
│  ██████  Accent (Neon Green)     #22C55E  ← CTA/Success    │
│  ██████  Accent Alt (Cyan)       #06B6D4  ← Links/Hover    │
│  ██████  Gold (Champion)         #F59E0B  ← Rankings       │
│  ██████  Magenta (Highlight)     #EC4899  ← Special        │
│                                                             │
│  ██████  Text Primary            #F8FAFC                   │
│  ██████  Text Secondary          #94A3B8                   │
│  ██████  Text Muted              #64748B                   │
│                                                             │
│  ██████  Border                  #334155                   │
│  ██████  Border Glow             #22C55E (20% opacity)     │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 2.2 CSS 变量

```css
:root {
  /* 基础色 */
  --color-bg-primary: #020617;
  --color-bg-secondary: #0F172A;
  --color-bg-card: #1E293B;
  
  /* 强调色 */
  --color-accent-green: #22C55E;
  --color-accent-cyan: #06B6D4;
  --color-accent-gold: #F59E0B;
  --color-accent-magenta: #EC4899;
  
  /* 文字色 */
  --color-text-primary: #F8FAFC;
  --color-text-secondary: #94A3B8;
  --color-text-muted: #64748B;
  
  /* 边框 */
  --color-border: #334155;
  --color-border-glow: rgba(34, 197, 94, 0.2);
  
  /* 渐变 */
  --gradient-hero: linear-gradient(135deg, #0F172A 0%, #020617 100%);
  --gradient-card: linear-gradient(180deg, #1E293B 0%, #0F172A 100%);
  --gradient-neon: linear-gradient(90deg, #22C55E 0%, #06B6D4 100%);
}
```

---

## 3. 字体系统

### 3.1 字体配对

| 用途 | 字体 | 备选 |
|------|------|------|
| **标题** | Russo One | Orbitron |
| **正文** | Chakra Petch | Inter |
| **数字/数据** | Chakra Petch (Bold) | JetBrains Mono |

### 3.2 Google Fonts 引入

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@300;400;500;600;700&family=Russo+One&display=swap" rel="stylesheet">
```

### 3.3 字体层级

```css
/* 标题 */
h1 { font-family: 'Russo One', sans-serif; font-size: 2.5rem; letter-spacing: 0.05em; }
h2 { font-family: 'Russo One', sans-serif; font-size: 1.875rem; letter-spacing: 0.03em; }
h3 { font-family: 'Chakra Petch', sans-serif; font-size: 1.25rem; font-weight: 600; }

/* 正文 */
body { font-family: 'Chakra Petch', sans-serif; font-size: 1rem; line-height: 1.6; }

/* 数据 */
.stat-number { font-family: 'Chakra Petch', sans-serif; font-weight: 700; font-size: 2rem; }
```

---

## 4. 组件规范

### 4.1 卡片 (Card)

```
┌─────────────────────────────────────────┐
│  ┌───────────────────────────────────┐  │
│  │                                   │  │  背景: #1E293B
│  │        内容区域                    │  │  边框: 1px solid #334155
│  │                                   │  │  圆角: 12px
│  │                                   │  │  阴影: 0 4px 20px rgba(0,0,0,0.3)
│  └───────────────────────────────────┘  │
│                                         │
│  Hover 效果:                            │
│  - border-color: #22C55E               │
│  - box-shadow: 0 0 20px rgba(34,197,94,0.15) │
│  - transform: translateY(-2px)          │
└─────────────────────────────────────────┘
```

### 4.2 表格 (Leaderboard Table)

```
┌─────────────────────────────────────────────────────────────────────┐
│  RANK │  PLAYER        │  TEAM           │  CHAMPIONS │  AVG SCORE │
├─────────────────────────────────────────────────────────────────────┤
│  🥇 1  │  PlayerName    │  TeamName ✉     │     5      │   2,450    │
│  🥈 2  │  PlayerName    │  TeamName ✉     │     3      │   2,380    │
│  🥉 3  │  PlayerName    │  TeamName ✉     │     3      │   2,290    │
│    4  │  PlayerName    │  TeamName ✉     │     2      │   2,150    │
└─────────────────────────────────────────────────────────────────────┘

设计规则:
- 表头: 背景 #0F172A, 文字 #94A3B8, 大写字母
- 行: 背景交替 #1E293B / #0F172A
- Hover 行: 背景 #334155, 左边框 3px #22C55E
- 前三名: 使用金/银/铜色数字高亮
- 链接: #06B6D4, hover 下划线
```

### 4.3 按钮 (Button)

```css
/* 主按钮 */
.btn-primary {
  background: linear-gradient(90deg, #22C55E 0%, #16A34A 100%);
  color: #020617;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  transition: all 0.2s ease;
}

.btn-primary:hover {
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.4);
  transform: translateY(-1px);
}

/* 链接按钮 (邮件) */
.btn-link {
  color: #06B6D4;
  text-decoration: none;
  transition: color 0.2s ease;
}

.btn-link:hover {
  color: #22D3EE;
  text-decoration: underline;
}
```

### 4.4 统计卡片 (Stats Card)

```
┌─────────────────┐
│                 │
│      XX         │  ← 大数字: Chakra Petch Bold, 3rem, #22C55E
│    战队数量      │  ← 标签: 0.875rem, #94A3B8
│                 │
└─────────────────┘

CSS:
- 背景: linear-gradient(180deg, #1E293B 0%, #0F172A 100%)
- 边框: 1px solid #334155
- 数字发光: text-shadow: 0 0 20px rgba(34, 197, 94, 0.5)
```

---

## 5. 特效规范

### 5.1 霓虹发光效果

```css
/* 文字发光 */
.neon-text {
  text-shadow: 
    0 0 5px currentColor,
    0 0 10px currentColor,
    0 0 20px currentColor;
}

/* 边框发光 */
.neon-border {
  box-shadow: 
    0 0 5px rgba(34, 197, 94, 0.3),
    0 0 10px rgba(34, 197, 94, 0.2),
    inset 0 0 5px rgba(34, 197, 94, 0.1);
}
```

### 5.2 动画

```css
/* 渐入动画 */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* 脉冲发光 */
@keyframes pulse-glow {
  0%, 100% { box-shadow: 0 0 5px rgba(34, 197, 94, 0.3); }
  50% { box-shadow: 0 0 20px rgba(34, 197, 94, 0.5); }
}

/* 应用 */
.card { animation: fadeInUp 0.5s ease-out; }
.stat-number { animation: pulse-glow 2s infinite; }
```

### 5.3 减少动画 (无障碍)

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```

---

## 6. 布局规范

### 6.1 页面结构

```
┌─────────────────────────────────────────────────────────────┐
│  NAVBAR (Fixed, 透明渐变背景)                               │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  HERO SECTION                                       │   │
│  │  欢迎信息 + 统计卡片 (3列)                           │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
│  ┌─────────────────────────────────────────────────────┐   │
│  │  LEADERBOARD SECTION                                │   │
│  │  十大玩家排行表格                                    │   │
│  └─────────────────────────────────────────────────────┘   │
│                                                             │
├─────────────────────────────────────────────────────────────┤
│  FOOTER                                                     │
└─────────────────────────────────────────────────────────────┘
```

### 6.2 响应式断点

| 断点 | 宽度 | 布局调整 |
|------|------|----------|
| Mobile | < 640px | 单列，表格横向滚动 |
| Tablet | 640px - 1024px | 2列统计卡片 |
| Desktop | > 1024px | 3列统计卡片，完整表格 |

### 6.3 间距系统

```css
:root {
  --space-xs: 0.25rem;   /* 4px */
  --space-sm: 0.5rem;    /* 8px */
  --space-md: 1rem;      /* 16px */
  --space-lg: 1.5rem;    /* 24px */
  --space-xl: 2rem;      /* 32px */
  --space-2xl: 3rem;     /* 48px */
  --space-3xl: 4rem;     /* 64px */
}
```

---

## 7. 图标规范

### 7.1 图标库
使用 **Heroicons** (Outline 风格) 或内联 SVG

### 7.2 图标尺寸

| 场景 | 尺寸 |
|------|------|
| 导航 | 24px |
| 按钮内 | 20px |
| 表格内 | 16px |
| 装饰性 | 48px+ |

### 7.3 禁止事项
- ❌ 禁止使用 Emoji 作为 UI 图标
- ❌ 禁止混用不同风格图标集
- ✅ 使用 SVG 图标，保持视觉一致性

---

## 8. 交互规范

### 8.1 可点击元素

```css
/* 所有可点击元素 */
.clickable {
  cursor: pointer;
  transition: all 0.2s ease;
}

/* Hover 反馈 */
.clickable:hover {
  opacity: 0.9;
}

/* Focus 状态 (键盘导航) */
.clickable:focus-visible {
  outline: 2px solid #22C55E;
  outline-offset: 2px;
}
```

### 8.2 链接样式

| 类型 | 默认色 | Hover |
|------|--------|-------|
| 导航链接 | #F8FAFC | #22C55E |
| 内容链接 | #06B6D4 | #22D3EE + 下划线 |
| 邮件链接 | #EC4899 | #F472B6 |

---

## 9. 交付检查清单

### 9.1 视觉质量
- [ ] 无 Emoji 作为图标
- [ ] 所有图标来自同一图标集
- [ ] Hover 状态不引起布局偏移
- [ ] 颜色对比度 ≥ 4.5:1

### 9.2 交互
- [ ] 所有可点击元素有 `cursor: pointer`
- [ ] Hover 提供视觉反馈
- [ ] 过渡动画 150-300ms
- [ ] Focus 状态可见

### 9.3 响应式
- [ ] 375px 移动端正常显示
- [ ] 768px 平板端正常显示
- [ ] 1024px+ 桌面端正常显示
- [ ] 无水平滚动条

---

*设计规范版本: v1.0*  
*创建日期: 2026-03-03*
