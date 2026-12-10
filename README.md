# ZrSurvey · 孜然定制问卷调查系统

> 一套基于自研轻量框架 **ZrWeb** 的 PHP 问卷调查站 / 积分墙面板源码，
> 前台展示 + 后台管理 + 在线安装，不依赖 Composer，解压即用。
>
> 作者：**孜然 (Cumin)**　｜　协议：**MIT**　｜　版本：**1.0.0**

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.3-777bb3.svg)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-5.6%2B-4479a1.svg)](https://www.mysql.com/)

- GitHub：<https://github.com/2937978586/zr_survey>
- Gitee：<https://gitee.com/qq2937978586/zr_survey>
- 作者主页：<https://github.com/2937978586>

---

## 简介

ZrSurvey 是一套用于**问卷调查 / 市场调研 / 积分墙**场景的站点程序。它把三件事做在一套代码里：

1. **前台落地页**——首页、关于我们、玩法说明、奖励展示、联系我们，自带 Bootstrap 4 单页模板；
2. **后台管理面板**——用户与分销商管理、等级权限、PIN 码、批量注册、接口配置、运行日志、站点设置；
3. **在线安装器**——环境自检、数据库配置、建表导入、安装锁保护，不用手写 SQL。

程序自带一套自研的 **ZrWeb** 微型框架：约定式路由、PDO 数据层、JWT 登录态、XSS 过滤、请求日志、图片验证码，整套框架只有十几个文件，方便二次开发时读透、改透。

> 演示站点里的英文文案与配图来自通用问卷站模板，可直接在 `app/index/` 下替换为自己的内容。

---

## 功能特性

### 前台（`app/index/`）

- 单页式落地页：首页轮播、How it works、社区介绍、奖励卡片、数据统计
- 关于我们 / 玩法说明 / 奖励 / 联系我们 四个内页
- 站点标题、关键词、描述、Logo、Favicon 全部由后台配置驱动
- 注册、登录入口对接后台用户体系

### 后台（`app/admin/`）

- **登录 / 注册**：账号密码（MD5）+ 图形验证码，管理员与分销商双入口，JWT 记住登录 7 天
- **运行日志**：记录操作内容、接口、IP、归属地、设备、系统、浏览器
- **接口管理**：可视化维护第三方问卷平台接口（Pollfish、Bitlabs 已内置示例），支持增删改、Logo 上传、启停
- **用户管理**：用户列表、分销商、PIN 码、等级权限、批量注册、封禁/授权
- **系统设置**：网站配置（名称/SEO/Logo/积分名称/兑换比例/注册与登录 IP 限制）、新闻设置、分销设置
- **面板体验**：主题切换、锁屏、便签、消息提醒、全屏

### 用户与分销体系

- 三级结构：管理员 → 分销商（agent）→ 普通用户
- 等级权限表（`grade`）可按角色下发功能权限
- PIN 码授权：批量生成、绑定 UID、限制可用次数
- 积分字段：`jl_name`（积分名称）、`jl_dollar`（兑换比例）由后台配置

### 安装器（`app/install/`）

- 环境检测：PHP 版本、PDO、文件写入、`file_get_contents`、`curl`、`session`
- 数据库向导：填写主机/端口/账号/密码/库名/表前缀，自动写入 `config/database.php`
- 一键建表：导入 `app/install/Cumin.sql`，自动替换表前缀
- 安装锁：生成 `app/install/install.lock`，防止重复安装

---

## 环境要求

| 项目 | 要求 |
|---|---|
| PHP | **7.3 及以上**（推荐 7.4 / 8.0 / 8.1） |
| 扩展 | `pdo_mysql`、`curl`、`gd`（验证码）、`mbstring`、`json`、`session` |
| 数据库 | MySQL 5.6+ / MariaDB 10.2+，字符集 `utf8` |
| Web 服务 | Nginx 或 Apache（需支持 URL 重写） |
| 目录权限 | `config/`、`runtime/`、`uploads/`、`app/install/` 可写 |
| 其他 | 不需要 Composer，不需要 Node.js |

---

## 快速开始

### 1. 放置源码

把整个目录上传到站点根目录（或子目录），确保 Web 服务器的根指向本目录。

### 2. 配置伪静态

**Nginx**

```nginx
location / {
    if (!-e $request_filename) {
        rewrite ^(.*)$ /index.php?s=/$1 last;
        break;
    }
}
```

仓库内已附 `nginx.conf`（含伪静态与 `config/`、`runtime/`、`ZrWeb/` 目录访问拦截），可直接 `include` 到 `server {}` 内。

**Apache**（仓库根目录已附 `.htaccess`，确保 `AllowOverride All` 即可生效）

```apache
<IfModule mod_rewrite.c>
    Options +FollowSymlinks -Multiviews
    RewriteEngine On

    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^(.*)$ index.php?/$1 [QSA,PT,L]
</IfModule>
```

### 3. 访问安装器

浏览器打开：

```
https://你的域名/install
```

按向导依次完成：环境检测 → 同意协议 → 填写数据库 → 导入数据表 → 设置站点名称 → 生成安装锁。

> 也可以在安装完成后手动创建空文件 `app/install/install.lock`，程序检测到该文件才会正常工作。

### 4. 登录后台

```
https://你的域名/admin
```

安装包内置的默认管理员账号：

| 账号 | 密码 |
|---|---|
| `admin` | `123456` |

**登录后第一件事：到「修改密码」改成强密码。** 该默认账号仅用于首次进入，正式站点务必修改。

---

## 目录结构

```
定制问卷调查程序/
├── index.php               # 单一入口
├── api.php                 # 对外 API 入口（预留）
├── add.php                 # 示例页面
├── config/
│   ├── app.php             # 应用信息（名称/版本/作者/版权）
│   ├── database.example.php# 数据库配置模板（安装器会生成 database.php）
│   └── database.php        # 实际数据库配置（安装时生成，已被 .gitignore 忽略）
├── ZrWeb/                  # 自研框架
│   ├── start.php           # 引导入口
│   ├── base.php            # 常量、自动加载、环境检查
│   ├── common.php          # 框架助手函数（view/api/conf/日志…）
│   ├── help.php            # 通用助手（json/session/cookie/Db/app/Jwt…）
│   ├── lib/
│   │   ├── App.php         # 路由、分发、视图
│   │   ├── Loader.php      # PSR-0 风格自动加载
│   │   ├── Request.php     # 请求解析
│   │   ├── Response.php    # 响应封装
│   │   ├── Db.php          # PDO 数据层
│   │   ├── Os.php          # UA / IP / 城市识别
│   │   └── log/            # XSS 过滤、运行日志
│   └── tpl/                # 消息页、404 页
├── extend/                 # 扩展类（JWT、验证码、环境检查）
├── app/
│   ├── common.php          # 业务公共函数（登录态、当前用户）
│   ├── index/              # 前台模块
│   ├── admin/              # 后台模块（页面 + api/ 接口）
│   ├── install/            # 安装模块 + Cumin.sql
│   ├── bitlabs/            # Bitlabs 问卷墙
│   └── pollfish/           # Pollfish 问卷墙
├── public/                 # 后台与安装器静态资源（layui、组件模块）
├── uploads/                # 上传的 Logo / Favicon / 接口图标
├── runtime/                # 运行日志与缓存（可写目录）
└── LICENSE / NOTICE / README.md / CHANGELOG.md
```

### 路由约定

ZrWeb 采用「模块 / 文件 / 参数」三段式约定，无需注册路由：

```
/index.html/list        → app/index/list.php
/admin.html/user-list   → app/admin/user/list.php
/admin/api/login?act=login → app/admin/api/login.php
```

- `.html` 只是装饰，会被自动去掉；
- 文件名中的 `-` 会被解释为子目录分隔符；
- 未指定文件时默认 `list`，未指定模块时默认 `index`。

---

## 配置说明

### `config/app.php`

```php
return [
    'name'        => '定制问卷调查系统',
    'edition'     => '1.0.0',
    'update_time' => '2026-12-11',
    'author'      => '孜然 (Cumin)',
    'copyright'   => 'Copyright (c) 2023-2026 孜然 (Cumin)',
    'license'     => 'MIT',
    'homepage'    => 'https://github.com/2937978586/zr_survey',
];
```

### 数据库

安装器会自动生成 `config/database.php`。该项目文件已被 `.gitignore` 忽略，**不要把它提交到仓库**；仓库里只保留 `config/database.example.php` 模板。

如果安装器无法写入（目录权限问题），手动复制模板并填写：

```bash
cp config/database.example.php config/database.php
```

### 调试模式

`config/app.php` 中的 `debug` 控制是否把 PHP 错误直接输出到页面：

```php
'debug' => false,   // 生产环境保持 false；排障时临时改为 true
```

### 登录态密钥 `cronkey`

JWT 登录态使用数据库 `config` 表中的 `cronkey` 作为签名密钥。首次登录时若该键为空，程序会自动生成一个 32 位随机密钥并写回数据库；也可以在后台手动维护。**不要使用固定密钥，也不要把真实密钥写进源码。**

### 第三方问卷接口

后台「接口管理」中预置了 Pollfish 与 Bitlabs 两条示例记录，`api_key` / `api_token` 字段为占位值，需要填自己的：

1. 到 Pollfish / Bitlabs 注册发布者账号，拿到 App Key / API Token；
2. 后台 → 接口管理 → 编辑对应记录 → 填入密钥 → 启用；
3. 用户侧入口：`/pollfish`、`/bitlabs`。

未填密钥时这两个页面不会正常工作，属于预期行为。

---

## 安全提示

正式上线前请逐条确认：

- [ ] 修改默认管理员账号 `admin / 123456`
- [ ] 删除或改名 `app/install/` 目录，或确认 `app/install/install.lock` 存在且不可写
- [ ] 生产环境关闭 `display_errors`（`ZrWeb/lib/App.php` 中 `ini_set('display_errors','yes')` 建议改为 `'no'`）
- [ ] `config/database.php` 不进版本库
- [ ] 第三方接口密钥只存数据库，不硬编码进源码
- [ ] 开启 HTTPS，`cronkey` 保持随机
- [ ] 定期清理 `runtime/` 下的日志

---

## 二次开发

- 新增页面：在 `app/{模块}/` 下建 PHP 文件，访问 `/{模块}.html/{文件名}` 即可；
- 新增接口：放在模块的 `api/` 子目录，用 `api('文件名', ['参数' => 值])` 生成地址；
- 新增数据表：改 `app/install/Cumin.sql`，安装器会按 `admin_` 前缀整体替换；
- 框架层改动优先落在 `ZrWeb/`，业务层改动落在 `app/`，互不污染。

---

## 版权与许可

```
Copyright (c) 2023-2026 孜然 (Cumin)
Released under the MIT License.
```

- 本项目代码以 **MIT** 协议开源，可自由使用、修改、商用、再分发，保留版权声明即可；
- 第三方组件（layui、jQuery、Bootstrap、zTree、intro.js 等）遵循各自协议，详见 [NOTICE](NOTICE)；
- 演示文案与配图为模板素材，正式项目请替换。

### 免责声明

本程序仅供学习、研究与合法的市场调研业务使用。使用者应自行确保其运营的站点、收集的问卷数据、投放的问卷内容符合所在国家或地区的法律法规。因使用者违规使用本程序产生的一切后果，由使用者自行承担，与程序作者无关。

---

## 更新日志

见 [CHANGELOG.md](CHANGELOG.md)。

## 致谢

- [layui](https://layui.dev/) —— 后台 UI 基础
- [Pear Admin Layui](https://gitee.com/pear-admin/Pear-Admin-Layui) —— 后台布局与组件思路
- [Bootstrap](https://getbootstrap.com/)、[jQuery](https://jquery.com/)、[Font Awesome](https://fontawesome.com/) —— 前台模板依赖
- 所有在 `NOTICE` 中列出的开源作者
