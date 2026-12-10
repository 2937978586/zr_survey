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
        'msg' => '您已经安装过，如需重新安装请删除' . APP_PATH . 'install/install.lock文件后再安装！',
        'code' => -1,
        'html' => '<br><h2>您已经安装过，如需重新安装请删除' . APP_PATH . 'install/install.lock文件后再安装！</h2>'
    ]);
}
if (!dataBase('dbuser') && !dataBase('dbname') && !dataBase('dbprefix')) {
    return json([
        'code' => -1,
        'msg' => '请先填写好数据库并保存后再安装！'
    ]);
} else {
    $sql = file_get_contents(APP_PATH . 'install/Cumin.sql');
    $sql = explode(';', $sql);
    try {
        $cn = new \PDO('mysql:host=' . dataBase('dbhost') . ';dbname=' . dataBase('dbname') . ';port=' . dataBase('dbport'), dataBase('dbuser'), dataBase('dbpwd'));
    } catch (\Exception $e) {
        return json([
            'code' => -1,
            'msg' => '连接数据库失败'. $e->getMessage() . '！'
        ]);
    }
    $cn->exec("set sql_mode = ''");
    $cn->exec("set names utf8");
    $t = 0;
    $e = 0;
    $error = '';
    /* 返回布尔值，不一样为真，一样为假 */
    $editPrefix = dataBase('dbprefix') != 'admin_';
    foreach($sql as $sql) {
        if ($sql === '') {
            continue;
        }
        if ($editPrefix) {
            $sql = str_replace('admin_', dataBase('dbprefix'), $sql);
        }
        try {
            $cn->query($sql);
            ++$t;
        } catch (\PDOException $e) {
            ++$e;
            $error .= $e->getMessage() . '<br/>';
        }
    }
}
if ($e === 0) {
    return json([
        'code' => 0,
        'msg' => '安装成功！SQL导入成功' . $t . '句/失败' . $e . '句'
    ]);
} else {
    return json([
        'code' => -1,
        'msg' => '安装失败！SQL导入成功' . $t . '句/失败' . $e . '句,错误信息：' . $error
    ]);
}
