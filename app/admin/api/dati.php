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
$act = get('act');
if (ifTooken() === false) {return json(['code' => -1, 'msg' => '您未登陆！']);}
switch ($act){
    case 'ok':
        $id = get('id');
        if ($id === '1') {
            runLog('[开始答题] pollfish答题！',PATH);
            include APP_PATH.'pollfish/list.php';
        } else if ($id === '2') {
            runLog('[开始答题] bitlabs！',PATH);
            include APP_PATH.'bitlabs/list.php';
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}