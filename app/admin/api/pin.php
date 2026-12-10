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
    case 'getList':
        $page = post('page') ?: 1;
        $limit = post('limit') ?: 10;
        $type = post('type');
        $content = post('content');
        if ($type === '0') {
            $sql = " id like '%" . $content . "%' or name like '%" . $content . "%' or time like '%" . $content . "%'";
        } else if ($type === '1') {
            $sql = " id like '%" . $content . "%'";
        } else if ($type === '2') {
            $sql = " name like '%" . $content . "%'";
        } else if ($type === '3') {
            $sql = " time like '%" . $content . "%'";
        } else if (empty($type) or empty($content)) {
            $sql = 1;
        }
        $row = Db()->select('pin','',$sql,'id desc',($page-1)*$limit.','.$limit);
        foreach ($row as $rows) {
            if ($rows['state'] === '1') {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked />';
            } else {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
            }
            $user = Db()->get_row('agent','','id = '.$rows['uid']);
            $rows['uid'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-blue">'.$user['name'].'</span>';
            $use_sum = '0';
            $can_reg = $rows['can_use'] !== '0' ?: '无限制';
            $rows['can_use'] = $use_sum.' / '.$can_reg;
            $datas[] = $rows;
        }
        $count = Db()->count('pin',1);
        return json(['code' => 0, 'msg' => 'true', 'count' => $count, 'data' => $datas]);
        break;
    case 'add':
        $pin = post('pin');
        $uid = post('uid');
        $can_use = post('can_use');
        $state = post('state');
        try {
            Db()->insertOne('pin',[
                'pin' => $pin,
                'uid' => $uid,
                'is_use' => 0,
                'can_use' => $can_use,
                'state' => $state,
                'time' => TIME
            ]);
            runLog('[PIN码操作] PIN码['.$pin.']添加成功！',PATH);
            return json(['code' => 0,'msg' => 'PIN码['.$pin.']添加成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '添加失败['.$e->getMessage().']！']);
        }
        break;
    case 'make':
        $arr = ["1", "2", "3", "5", "6", "7", "8", "9", "A", "B", "C", "D", "E", "F", "G", "H", "I", "J", "K", "L", "M", "N", "P", "Q", "R", "S", "T", "U", "V", "W", "X", "Y", "Z", "0"];
        $arrLen = count($arr) - 1;
        for ($i = 0; $i < conf('pin_log'); $i++) {
            $unitCode .= $arr[mt_rand(0, $arrLen)];
        }
        runLog('[PIN码操作] 自动生成PIN码！',PATH);
        return json(['code' => 0,'msg' => '生成成功！','pin' => $unitCode]);
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}