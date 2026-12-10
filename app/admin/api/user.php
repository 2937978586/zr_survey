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
        if (userRow('grade') === '0') { # 主站
            $row = Db()->select('user','','grade != "0"','id desc',($page-1)*$limit.','.$limit);
        } else {
            $row = Db()->select('user','','uid = '.userRow('id'),'id desc',($page-1)*$limit.','.$limit);
        }
        foreach ($row as $rows) {
            $rows['name'] = $rows['user_name'].' / '.$rows['user'];
            if ($rows['uid'] === '1') {
                $rows['uid'] = '主战';
            } else {
                $user = Db()->get_row('agent','','id = '.$rows['uid']);
                $rows['uid'] = $user['name'];
            }
            $grade = Db()->get_row('grade','','id = '.$rows['grade']);
            $rows['grade'] = '<span lay-direction="1" lay-bg="#4facfe" class="layui-badge layui-badge-green">'.$grade['name'].'</span>';
            if ($rows['state'] === '1') {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked/>';
            } else {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
            }
            $datas[] = $rows;
        }
        $count = Db()->count('user',1);
        return json(['code' => 0, 'msg' => 'true', 'count' => $count, 'data' => $datas]);
        break;
    case 'add':
        $user = post('user');
        $user_name = post('user_name');
        $pwd = post('pwd');
        $grade = post('grade');
        $quota = post('quota');
        if (!$user or !$user_name or !$pwd or !$grade or !$quota) {
            return json(['code' => -1,'msg' => '禁止任意参数为空！']);
        }
        if (Db()->get_row('user','','user = "'.$user.'" limit 1')) {
            return json(['code' => -1,'msg' => '用户名['.$user.']已存在！']);
        }
        try {
            Db()->insertOne('user',[
                'uid' => userRow('id'),
                'user_name' => $user_name,
                'user' => $user,
                'pwd' => md5($pwd),
                'grade' => $grade,
                'quota' => $quota,
                'ip' => IP,
                'city' => CITY,
                'state' => '1',
                'addTime' => TIME,
                'loginTime' => '0000-00-00 00:00:00'
            ]);
            runLog('[用户操作] 添加用户['.$user.']成功！',PATH);
            return json(['code' => 0,'msg' => '添加用户['.$user.']成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '添加失败['.$e->getMessage().']！']);
        }
        break;
    case 'del':
        $id = post('id');
        $data = post('ids');
        if (empty($data) and empty($id)) {
            return json(['code' => -1,'msg' => '删除用户不可为空！']);
        }
        /* 判断模式 */
        if (!empty($data) && empty($id)) {
            $arr = explode(',',$data);
            $true = 0;
            $false = 0;
            try {
                foreach ($arr as $v) {
                    $row = Db()->get_row('user','','id='.$v.' limit 1');
                    if (!$row) {
                        $false++;
                    } else {
                        if (Db()->deleteById('user',$v)) {
                            $true++;
                        } else {
                            $false++;
                        }
                    }
                }
                $i = $true+$false;
                runLog('[用户操作] 删除用户['.$id.']，删除成功！',PATH);
                return json(['code' => 0,'msg' => '总共删除'.$i.'条 成功：'.$true.' 失败：'.$false.'条用户！']);
            } catch (\Exception $exception) {
                return json(['code' => -1,'msg' => '用户删除失败，'.$exception->getMessage().'！']);
            }
        } else {
            $row = Db()->get_row('user', '', 'id = ' . $id . ' limit 1');
            if (!$row) {
                return json(['code' => -1, 'msg' => '该用户记录不存在！']);
            } else {
                if (Db()->deleteById('user', $id)) {
                    return json(['code' => 0, 'msg' => '用户删除成功[ID' . $id . ']！']);
                } else {
                    return json(['code' => -1, 'msg' => '用户删除失败！']);
                }
            }
        }
        break;
    case 'edi':
        $id = post('id');
        $user = post('user');
        $user_name = post('user_name');
        $pwd = post('pwd');
        $grade = post('grade');
        $quota = post('quota');
        if (!$user or !$user_name or !$pwd or !$grade or !$quota) {
            return json(['code' => -1,'msg' => '禁止任意参数为空！']);
        }
        if ($user_row = Db()->get_row('user','','user = "'.$user.'" limit 1') and $id !== $user_row['id']) {
            return json(['code' => -1,'msg' => '用户名['.$user.']已存在！']);
        }
        $pwd = $user_row['pwd'] === $pwd ? md5($pwd) : null;
        try {
            Db()->updateById('user',$id,[
                'uid' => userRow('id'),
                'user_name' => $user_name,
                'user' => $user,
                'pwd' => $pwd,
                'grade' => $grade,
                'quota' => $quota,
                'ip' => IP,
                'city' => CITY,
                'state' => '1',
                'addTime' => TIME,
            ]);
            runLog('[用户操作] 编辑用户成功！',PATH);
            return json(['code' => 0,'msg' => '用户['.$user_name.']编辑成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '编辑失败['.$e->getMessage().']！']);
        }
        break;
    case 'state':
        $id = post('id');
        $type = post('type');
        if (!$id && !$type) {
            return json(['code' => -1,'msg' => '参数不可为空！']);
        }
        $row = Db()->get_row('user','','id = '.$id.' limit 1');
        if (!$row) {
            return json(['code' => -1,'msg' => 'ID['.$id.']不存在！']);
        }
        $res = Db()->update('user', [
            'state' => $type
        ], 'id = "' . $id . '"');
        if ($type === '1' && $res) {
            runLog('[用户管理] 改变用户，已显示！',PATH);
            return json(['code' => 0,'msg' => '用户已显示 ID[' . $id . ']！']);
        } else if ($type === '0' && $res) {
            runLog('[用户管理] 改变用户，已隐藏！',PATH);
            return json(['code' => 3,'msg' => '用户已隐藏 ID[' . $id . ']！']);
        } else {
            return json(['code' => -1,'msg' => '操作失败，数据异常！']);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}