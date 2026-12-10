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

$sitename = post('sitename');
if (!$sitename) {
    return json([
        'code' => -1,
        'msg' => '站点名称不能为空！'
    ]);
}
try {
    db()->insertOne('config', ['k' => 'name', 'v' => $sitename], true);
    return json([
        'code' => 0,
        'msg' => '[保存配置成功]您于'.TIME.'成为尊贵的'.app('name').'站长！'
    ]);
} catch (\Exception $e) {
    return json([
        'code' => -1,
        'msg' => '安装失败：'.$e->getMessage().'！'
    ]);
}