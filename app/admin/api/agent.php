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
        $row = Db()->select('agent','',$sql,'id desc',($page-1)*$limit.','.$limit);
        foreach ($row as $rows) {
            $api = explode(',',$rows['api']);
            for ($i = 0;$i<count($api);$i++) {
                $api_row = Db()->get_row('api','','id = "'.$api[$i] . '" limit 1');
                $rows['logo'] .= '<img lay-bg="#4facfe" src="'.$api_row['logo'].'" style="border-radius: 50%;width:26px;height:26px;margin-right:2px;vertical-align:middle;">';
            }
            if ($rows['state'] === '1') {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏" checked />';
            } else {
                $rows['state'] = '<input type="checkbox" name="close" lay-skin="switch" value="' . $rows['id'] . '" lay-filter="switchTest" lay-text="显示|隐藏"/>';
            }
            $rows['name'] = $rows['user_name'].' / '.$rows['user'];
            $rows['pin'] = 0;
            $use_sum = '0';
            $can_reg = $rows['reg'] !== '0' ?: '无限制';
            $rows['reg'] = $use_sum.' / '.$can_reg;
            $datas[] = $rows;
        }
        $count = Db()->count('agent',1);
        return json(['code' => 0, 'msg' => 'true', 'count' => $count, 'data' => $datas]);
        break;
    case 'add':
        $name = post('name');
        $api = post('api');
        $reg = post('reg');
        $user = post('user');
        $pwd = post('pwd');
        $state = post('state');
        if (!$name) {
            return json(['code' => -1,'msg' => '分销商名称禁止为空！']);
        } else if (!$api) {
            return json(['code' => -1,'msg' => '分销商接口禁止为空！']);
        } else if (!$user) {
            return json(['code' => -1,'msg' => '分销商用户名禁止为空！']);
        } else if (!$pwd) {
            return json(['code' => -1,'msg' => '分销商登陆密码禁止为空！']);
        }
        if (Db()->get_row('agent','','user = "'.$user.'"')) {
            return json(['code' => -1,'msg' => '用户名['.$user.']已存在！']);
        }
        try {
            Db()->insertOne('agent',[
                'user_name' => $name,
                'api' => $api,
                'reg' => $reg,
                'user' => $user,
                'pwd' => md5($pwd),
                'agent' => md5(time()),
                'state' => $state,
                'time' => TIME
            ]);
            runLog('[分销商操作] 添加分销商成功！',PATH);
            return json(['code' => 0,'msg' => '分销商['.$name.']添加成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '添加失败['.$e->getMessage().']！']);
        }
        break;
    case 'edi':
        $id = post('id');
        $name = post('name');
        $api = post('api');
        $reg = post('reg');
        $user = post('user');
        $pwd = post('pwd');
        $state = post('state');
        if (!$name) {
            return json(['code' => -1,'msg' => '分销商名称禁止为空！']);
        } else if (!$api) {
            return json(['code' => -1,'msg' => '分销商接口禁止为空！']);
        } else if (!$user) {
            return json(['code' => -1,'msg' => '分销商用户名禁止为空！']);
        } else if (!$pwd) {
            return json(['code' => -1,'msg' => '分销商登陆密码禁止为空！']);
        }
        if ($user_row = Db()->get_row('agent','','user = "'.$user.'" limit 1') and $id !== $user_row['id']) {
            return json(['code' => -1,'msg' => '用户名['.$user.']已存在！']);
        }
        $pwd = $user_row['pwd'] === $pwd ? md5($pwd) : null;
        try {
            Db()->updateById('agent',$id,[
                'user_name' => $name,
                'api' => $api,
                'reg' => $reg,
                'user' => $user,
                'pwd' => $pwd,
                'state' => $state,
                'time' => TIME
            ]);
            runLog('[分销商操作] 编辑分销商成功！',PATH);
            return json(['code' => 0,'msg' => '分销商['.$name.']编辑成功！']);
        } catch (\Exception $e) {
            return json(['code' => -1,'msg' => '编辑失败['.$e->getMessage().']！']);
        }
        break;
    case 'del':
        $id = post('id');
        $data = post('ids');
        if (empty($data) and empty($id)) {
            return json(['code' => -1,'msg' => '删除分销商不可为空！']);
        }
        /* 判断模式 */
        if (!empty($data) && empty($id)) {
            $arr = explode(',',$data);
            $true = 0;
            $false = 0;
            try {
                foreach ($arr as $v) {
                    $row = Db()->get_row('agent','','id='.$v.' limit 1');
                    if (!$row) {
                        $false++;
                    } else {
                        if (Db()->deleteById('agent',$v)) {
                            $true++;
                        } else {
                            $false++;
                        }
                    }
                }
                $i = $true+$false;
                runLog('[分销商操作] 删除分销商，删除成功！',PATH);
                return json(['code' => 0,'msg' => '总共删除'.$i.'条 成功：'.$true.' 失败：'.$false.'条分销商！']);
            } catch (\Exception $exception) {
                return json(['code' => -1,'msg' => '分销商删除失败，'.$exception->getMessage().'！']);
            }
        } else {
            $row = Db()->get_row('agent', '', 'id = ' . $id . ' limit 1');
            if (!$row) {
                return json(['code' => -1, 'msg' => '该分销商记录不存在！']);
            } else {
                if (Db()->deleteById('agent', $id)) {
                    return json(['code' => 0, 'msg' => '分销商删除成功[ID' . $id . ']！']);
                } else {
                    return json(['code' => -1, 'msg' => '分销商删除失败！']);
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
        $row = Db()->get_row('agent','','id = '.$id.' limit 1');
        if (!$row) {
            return json(['code' => -1,'msg' => 'ID['.$id.']不存在！']);
        }
        $res = Db()->update('agent', [
            'state' => $type
        ], 'id = "' . $id . '"');
        if ($type === '1' && $res) {
            runLog('[分销商操作] 改变分销商，已显示！',PATH);
            return json(['code' => 0,'msg' => '分销商已显示 ID[' . $id . ']！']);
        } else if ($type === '0' && $res) {
            runLog('[分销商操作] 改变分销商，已隐藏！',PATH);
            return json(['code' => 3,'msg' => '分销商已隐藏 ID[' . $id . ']！']);
        } else {
            return json(['code' => -1,'msg' => '操作失败，数据异常！']);
        }
        break;
    default:
        return json(['code' => -1,'msg' => 'No~Act！']);
        break;
}