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
        $row = Db()->select('grade','',$sql,'id desc',($page-1)*$limit.','.$limit);
        foreach ($row as $rows) {
            if ($rows['id'] === '1' or '2' or '3') {
                $a = 'disabled';
            }
            if ($rows['state'] === '1') {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked '.$a.'/>';
            } else {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" '.$a.'/>';
            }
            $datas[] = $rows;
        }
        $count = Db()->count('grade',1);
        return json(['code' => 0, 'msg' => 'true', 'count' => $count, 'data' => $datas]);
        break;
    case 'del':
        $id = post('id');
        $data = post('ids');
        if (empty($data) and empty($id)) {
            return json(['code' => -1,'msg' => '删除权限不可为空！']);
        }
        if ($id === '1' or '2' or '3') {
            return json(['code' => -1,'msg' => '官方权限禁止删除！']);
        }
        /* 判断模式 */
        if (!empty($data) && empty($id)) {
            $arr = explode(',',$data);
            $true = 0;
            $false = 0;
            try {
                foreach ($arr as $v) {
                    $row = Db()->get_row('grade','','id='.$v.' limit 1');
                    if (!$row) {
                        $false++;
                    } else {
                        if (Db()->deleteById('grade',$v)) {
                            $true++;
                        } else {
                            $false++;
                        }
                    }
                }
                $i = $true+$false;
                runLog('[权限管理] 删除权限，删除成功！',PATH);
                return json(['code' => 0,'msg' => '总共删除'.$i.'条 成功：'.$true.' 失败：'.$false.'条权限！']);
            } catch (\Exception $exception) {
                return json(['code' => -1,'msg' => '权限删除失败，'.$exception->getMessage().'！']);
            }
        } else {
            $row = Db()->get_row('grade', '', 'id = ' . $id . ' limit 1');
            if (!$row) {
                return json(['code' => -1, 'msg' => '该权限记录不存在！']);
            } else {
                if (Db()->deleteById('grade', $id)) {
                    return json(['code' => 0, 'msg' => '权限删除成功[ID' . $id . ']！']);
                } else {
                    return json(['code' => -1, 'msg' => '权限删除失败！']);
                }
            }
        }
        break;
    case 'state':
        $id = post('id');
        $type = post('type');
        if (!$id && !$type) {
            return json(['code' => -1,'msg' => '参数不可为空！']);
        }
        $row = Db()->get_row('grade','','id = '.$id.' limit 1');
        if (!$row) {
            return json(['code' => -1,'msg' => 'ID['.$id.']不存在！']);
        }
        $res = Db()->update('grade', [
            'state' => $type
        ], 'id = "' . $id . '"');
        if ($type === '1' && $res) {
            runLog('[权限管理] 改变权限，已显示！',PATH);
            return json(['code' => 0,'msg' => '权限已显示 ID[' . $id . ']！']);
        } else if ($type === '0' && $res) {
            runLog('[权限管理] 改变权限，已隐藏！',PATH);
            return json(['code' => 3,'msg' => '权限已隐藏 ID[' . $id . ']！']);
        } else {
            return json(['code' => -1,'msg' => '操作失败，数据异常！']);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}