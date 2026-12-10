<?php
/**
 * ZrSurvey · 孜然定制问卷调查系统
 * 数据库配置模板
 *
 * Copyright (c) 2023-2026 孜然 (Cumin)
 * Released under the MIT License.
 *
 * 使用方法：
 *   1. 访问 /install 由安装器自动生成 config/database.php；
 *   2. 或手动复制本文件为 config/database.php 后填写。
 *
 * 注意：config/database.php 含真实凭据，已被 .gitignore 忽略，切勿提交。
 */
return [
    # 数据库服务器 #
    'dbhost' => 'localhost',
    # 数据库端口 #
    'dbport' => 3306,
    # 数据库用户名 #
    'dbuser' => '',
    # 数据库密码 #
    'dbpwd' => '',
    # 数据库名 #
    'dbname' => '',
    # 数据库前缀 #
    'dbprefix' => 'admin_'
];
