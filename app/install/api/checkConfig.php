<?php
/**
 * ZrSurvey · 孜然定制问卷调查系统
 *
 * @package   ZrSurvey
 * @author    孜然 (Cumin)
 * @copyright Copyright (c) 2023-2026 孜然 (Cumin)
 * @license   MIT License (https://opensource.org/licenses/MIT)
 * @link      https://github.com/2937978586/zr_survey
 */
if(file_exists(APP_PATH . 'install/install.lock')){
    return json([
        'msg' => '您已经安装过，如需重新安装请删除'.APP_PATH.'install/install.lock文件后再安装！',
        'code' => -1,
        'html' => '您已经安装过，如需重新安装请删除'.APP_PATH.'install/install.lock文件后再安装！'
    ]);
}
$check_msg = include APP_PATH . 'install/api/checkSafeMsg.php';
$error = count($check_msg['error']);
$safenum = intval(100 - $error * 10);
if (dataBase('dbuser') && dataBase('dbname') && dataBase('dbprefix')) { # 判断是否填写数据库配置
    try {
        $db = new \PDO('mysql:host=' . dataBase('dbhost') . ';dbname=' . dataBase('dbname') . ';port=' . dataBase('dbport'), dataBase('dbuser'), dataBase('dbpwd'));
    } catch (\PDOException $exception) {
        return json([
            'safa' => $safenum,
            'code' => 0,
            'msg' => '数据库连接失败，请重新配置['.$exception->getMessage().']！'
        ]);
    }
    try {
        $installed = (bool) $db->query('select * from '.dataBase('dbprefix').'config where 1');
    } catch (\PDOException $exception) {
        $installed = false;
    }
    if ($installed) {
        return json([
            'safa' => $safenum,
            'code' => 2,
            'msg' => '检测到您已安装本系统，请您选择是否重装或跳过！'
        ]);
    } else {
        return json([
            'safa' => $safenum,
            'code' => 1,
            'msg' => '您已配置了数据库信息，已自动给您跳转至创建数据库表！'
        ]);
    }
} else { # 不匹配则需要填写数据库信息
    return json([
        'safa' => $safenum,
        'code' => 0,
        'msg' => '您未配置数据库信息，请您填写！'
    ]);
}