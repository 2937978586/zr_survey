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
    case 'config':
        $config = post();
        if ($config) {
            try {
                foreach ($config as $key => $value) {
                    Db()->insertOne('config',[
                        'k' => $key,
                        'v' => $value
                    ],true);
                }
            } catch (\Exception $e) {
                return json(['code' => -1,'msg' => '配置失败：'.$e->getMessage()]);
            }
            runLog('[系统配置] 修改成功！',PATH);
            return json(['code' => 0,'msg' => '修改成功！']);
        } else {
            return json(['code' => -1,'msg' => '配置失败，参数传递失败！']);
        }
        break;
    case 'img':
        $type = get('type');
        $img = $_FILES['file']['tmp_name'];
        if ($type === 'ico') {
            $img_path = 'uploads/app/favicon.ico';
        } else {
            $img_path = 'uploads/app/'.$type.'.png';
        }
        $img_url = URL . $img_path;
        if (copy($img,ROOT.$img_path)) {
            runLog('[图片上传] 成功,'.$type.'上传,'.$img_url,PATH);
            return json(['code' => 0,'msg' => "上传成功！",'url' => $img_url]);
        } else {
            runLog('[图片上传] 失败,'.$type.'上传',PATH);
            return json(['code' => -1,'msg' => "上传失败！"]);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}