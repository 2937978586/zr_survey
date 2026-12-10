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
$check_msg = include APP_PATH . 'install/api/checkSafeMsg.php';
$error = count($check_msg['error']);
$safenum = intval(100 - $error * 10);
if ($safenum === 100) {
    $msg = '检测完成，该环境可以继续安装！';
    $icon = 1;
} else if ($safenum >= 90) {
    $msg = '检测完成，该环境请谨慎安装';
    $icon = 3;
} else {
    $msg = '检测完成，该环境不符合安装条件！';
    $icon = 2;
}
$html = '';
foreach ($check_msg['html'] as $v) {
    $html .= $v;
}
/* 返回提示 */
$html = '<table class="layui-table sf-table" lay-skin="line">
<thead>
<tr>
<th style="text-align: center;"><b>状况</b></th>
<th style="text-align: center;"><b>详情</b></th>
</tr>
</thead>
'.$html.'
</table>';
$html .= '';
return json([
    'msg' => $msg,
    'code' => 0,
    'icon' => $icon,
    'html' => $html
]);