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
if (file_put_contents(APP_PATH . 'install/install.lock','您于'.TIME.'成为尊贵的'.app('name').'站长！')) {
    return json([
        'code' => 0
    ]);
} else {
    return json([
        'code' => -1,
        'msg' => '安装锁未创建成功，请您手动在'.APP_PATH.'install目录下创建install.lock！'
    ]);
}
