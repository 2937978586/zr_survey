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
            $sql = " id like '%" . $content . "%' or uid like '%" . $content . "%' or ip like '%" . $content . "%' or city like '%" . $content . "%' or content like '%" . $content . "%'";
        } else if ($type === '1') {
            $sql = " id like '%" . $content . "%'";
        } else if ($type === '2') {
            $sql = " uid like '%" . $content . "%'";
        } else if ($type === '3') {
            $sql = " ip like '%" . $content . "%'";
        } else if ($type === '4') {
            $sql = " city like '%" . $content . "%'";
        } else if ($type === '5') {
            $sql = " content like '%" . $content . "%'";
        } else if (empty($type) or empty($content)) {
            $sql = 1;
        }
        $row = Db()->select('log','',$sql,'id desc',($page-1)*$limit.','.$limit);
        foreach ($row as $rows) {
            if ($rows['uid'] === '0') {
                $rows['user'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-yellow">游客</span>';
            } else {
                $user = Db()->get_row('user','','id = "'.$rows['uid'].'"');
                if ($user['grade'] === '0' or '1') {
                    $color = 'blue';
                } else {
                    $color = 'green';
                }
                $rows['user'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-'.$color.'">'.$user['user'].'</span>';
            }
            if ($rows['state'] === '1') {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
            } else {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
            }
            $datas[] = $rows;
        }
        $count = Db()->count('log',1);
        return json(['code' => 0, 'msg' => 'true', 'count' => $count, 'data' => $datas]);
        break;
    case 'del':
        $id = post('id');
        $data = post('ids');
        if (empty($data) and empty($id)) {
            return json(['code' => -1,'msg' => '删除日志不可为空！']);
        }
        /* 判断模式 */
        if (!empty($data) && empty($id)) {
            $arr = explode(',',$data);
            $true = 0;
            $false = 0;
            try {
                foreach ($arr as $v) {
                    $row = Db()->get_row('log','','id='.$v.' limit 1');
                    if (!$row) {
                        $false++;
                    } else {
                        if (Db()->deleteById('log',$v)) {
                            $true++;
                        } else {
                            $false++;
                        }
                    }
                }
                $i = $true+$false;
                return json(['code' => 0,'msg' => '总共删除'.$i.'条 成功：'.$true.' 失败：'.$false.'条日志！']);
            } catch (\Exception $exception) {
                return json(['code' => -1,'msg' => '日志删除失败，'.$exception->getMessage().'！']);
            }
        } else {
            $row = Db()->get_row('log', '', 'id = ' . $id . ' limit 1');
            if (!$row) {
                return json(['code' => -1, 'msg' => '该日志记录不存在！']);
            } else {
                if (Db()->deleteById('log', $id)) {
                    return json(['code' => 0, 'msg' => '日志删除成功[ID' . $id . ']！']);
                } else {
                    return json(['code' => -1, 'msg' => '日志删除失败！']);
                }
            }
        }
        break;
    case 'pao':
        $data = Db()->count('log',1);
        if (!$data) {
            return json(['code' => -1,'msg' => '运行日志数据为空！']);
        } else {
            try {
                if (Db()->delete('log',1)) {
                    return json(['code' => 0,'msg' => '成功跑路['.$data.'条]数据！']);
                }
            } catch (\Exception $e) {
                return json(['code' => -1,'msg' => '跑路失败，' . $e->getMessage().'！']);
            }
        }
        break;
    case 'state':
        $id = post('id');
        $type = post('type');
        if (!$id && !$type) {
            return json(['code' => -1,'msg' => '参数不可为空！']);
        }
        $row = Db()->get_row('log','','id = '.$id.' limit 1');
        if (!$row) {
            return json(['code' => -1,'msg' => 'ID['.$id.']不存在！']);
        }
        $res = Db()->update('log', [
            'state' => $type
        ], 'id = "' . $id . '"');
        if ($type === '1' && $res) {
            return json(['code' => 0,'msg' => '运行日志已显示 ID[' . $id . ']！']);
        } else if ($type === '0' && $res) {
            return json(['code' => 3,'msg' => '运行日志已隐藏 ID[' . $id . ']！']);
        } else {
            return json(['code' => -1,'msg' => '操作失败，数据异常！']);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}