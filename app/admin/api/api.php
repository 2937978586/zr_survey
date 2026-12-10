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
    case 'add':
        $logo = post('logo');
        $name = post('name');
        $a1 = post('a1');
        $b1 = post('b1');
        $a2 = post('a2');
        $b2 = post('b2');
        $a3 = post('a3');
        $b3 = post('b3');
        $a4 = post('a4');
        $b4 = post('b4');
        $a5 = post('a5');
        $b5 = post('b5');
        $state = post('state');
        if (!$name) {
            return json(['code' => -1,'msg' => '接口名称禁止为空！']);
        }
        try {
            Db()->insertOne('api',[
                'name' => $name,
                'logo' => $logo,
                'a1' => $a1,
                'b1' => $b1,
                'a2' => $a2,
                'b2' => $b2,
                'a3' => $a3,
                'b3' => $b3,
                'a4' => $a4,
                'b4' => $b4,
                'a5' => $a5,
                'b5' => $b5,
                'state' => $state,
                'time' => TIME
            ]);
            runLog('[API接口] 添加成功！',PATH);
            return json(['code' => 0
                ,'msg' => '接口['.$name.']添加成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '添加失败['.$e->getMessage().']！']);
        }
        break;
    case 'img':
        $type = get('type');
        $img = $_FILES['file']['tmp_name'];
        $img_path = 'uploads/api/'.md5(time()).'.png';
        $img_url = URL . $img_path;
        if (copy($img,ROOT.$img_path)) {
            runLog('[API图片上传] 成功,'.$type.'上传,'.$img_url,PATH);
            return json(['code' => 0,'msg' => "上传成功！",'url' => $img_url]);
        } else {
            runLog('[API图片上传] 失败,'.$type.'上传',PATH);
            return json(['code' => -1,'msg' => "上传失败！"]);
        }
        break;
    case 'edi':
        $id = post('id');
        $logo = post('logo');
        $name = post('name');
        $a1 = post('a1');
        $b1 = post('b1');
        $a2 = post('a2');
        $b2 = post('b2');
        $a3 = post('a3');
        $b3 = post('b3');
        $a4 = post('a4');
        $b4 = post('b4');
        $a5 = post('a5');
        $b5 = post('b5');
        $state = post('state');
        if (!$name) {
            return json(['code' => -1,'msg' => '接口名称禁止为空！']);
        }
        try {
            Db()->updateById('api',$id,[
                'name' => $name,
                'logo' => $logo,
                'a1' => $a1,
                'b1' => $b1,
                'a2' => $a2,
                'b2' => $b2,
                'a3' => $a3,
                'b3' => $b3,
                'a4' => $a4,
                'b4' => $b4,
                'a5' => $a5,
                'b5' => $b5,
                'state' => $state,
                'time' => TIME
            ]);
            runLog('[API接口编辑] 失败,接口['.$name.']编辑成功！',PATH);
            return json(['code' => 0,'msg' => '接口['.$name.']编辑成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '添加失败['.$e->getMessage().']！']);
        }
        break;
    case 'del':
        $id = get('id');
        if (!$id) {
            return json(['code' => -1, 'msg' => 'ID不能为空！']);
        }
        try {
            Db()->deleteById('api', $id);
            return json(['code' => 0, 'msg' => '删除成功！']);
        } catch (\PDOException $e) {
            return json(['code' => -1, 'msg' => '删除失败[' . $e->getMessage() . ']！']);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}