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
@header('Content-Type: application/json; charset=UTF-8');
switch ($act) {
    case 'login': # 登陆
        if (ifTooken() === true) {
            return json(['code' => -1, 'msg' => '您已登陆！']);
        }
        $type = post('type');
        $user = post('user');
        $pwd = post('pwd');
        $code = post('code');
        if (!$type) {
            return json(['code' => -1, 'msg' => '登陆权限不可为空！']);
        } else if (!$user) {
            return json(['code' => -1, 'msg' => '账号不可为空！']);
        } else if (!$pwd) {
            return json(['code' => -1, 'msg' => '密码不可为空！']);
        } else if (!$code) {
            return json(['code' => -1, 'msg' => '验证码不可为空！']);
        }
        /* 判断验证码正确否 */
        if (strtolower($code) !== session('vc_admin_code')) {
            return json(['code' => -1, 'msg' => '验证码不正确！']);
        }
        if ($type === '1') { # 管理员
            $pwd = md5($pwd);
            $row = Db()->get_row('user','','user="'.$user.'" and pwd="'.$pwd.'" limit 1');
            if ($row) {
                if ($row['state'] === '1') {
                    $token = Jwt($user.'/Cumin/'.$pwd.'/Cumin/admin', 'Encode', confKey());
                    cookie('user', $token,  604800);
                    session('vc_admin_code',null); # 删除验证码数据
                    Db()->update('user',[
                        'ip' => IP,
                        'city' => CITY,
                        'loginTime' => TIME
                    ],'user="'.$user.'" limit 1');
                    runLog('[后台登陆] 登陆成功！',PATH);
                    return json(['code' => 0, 'msg' => '登陆成功,尊敬的[' . $user . '],欢迎回来！']);
                } else {
                    runLog('[后台登陆] 登陆失败，账号封禁！',PATH);
                    return json(['code' => -1, 'msg' => '用户['.$user.']已被封禁！']);
                }
            } else {
                runLog('[后台登陆] 登陆失败，不存在账号密码！',PATH);
                return json(['code' => -1, 'msg' => '用户不存在或账号密码错误！']);
            }
        } else if ($type === '2') {
            $pwd = md5($pwd);
            $res = Db()->get_row('agent','','user="'.$user.'" and pwd="'.$pwd.'" limit 1');
            if ($res) {
                if ($res['state'] === '1') {
                    $token = Jwt($user.'/Cumin/'.$pwd.'/Cumin/agent', 'Encode', confKey());
                    cookie('user', $token,  604800);
                    session('vc_admin_code',null); # 删除验证码数据
                    Db()->update('agent',[
                        'time' => TIME
                    ],'user="'.$user.'" limit 1');
                    runLog('[分销商登陆] 登陆成功！',PATH);
                    return json(['code' => 0, 'msg' => '登陆成功,尊敬的[' . $user . '],欢迎回来！']);
                } else {
                    runLog('[分销商登陆] 登陆失败，账号封禁！',PATH);
                    return json(['code' => -1, 'msg' => '用户['.$user.']已被封禁！']);
                }
            } else {
                runLog('[分销商登陆] 登陆失败，不存在账号密码！',PATH);
                return json(['code' => -1, 'msg' => '分销商用户不存在或账号密码错误！']);
            }
        } else {
            return json(['code' => -1,'msg' => '非法请求！']);
        }
        break;
    case 'account': # 修改密码
        if (ifTooken() === false) {return json(['code' => -1, 'msg' => '您未登陆！']);}
        $user_name = post('user_name');
        $oldpwd = post('oldpwd');
        $newpwd = post('newpwd');
        $newpwd2 = post('newpwd2');
        $type = get('type');
        if (!$user_name) {
            return json(['code' => -1,'msg' => '用户名称不能为空！']);
        } else if (!$oldpwd) {
            return json(['code' => -1,'msg' => '旧密码不能为空！']);
        } else if (md5($oldpwd) !== userRow('pwd')) {
            return json(['code' => -1,'msg' => '旧密码错误！']);
        } else if (!$newpwd) {
            return json(['code' => -1, 'msg' => '新密码为空！']);
        } else if ($newpwd === $oldpwd) {
            return json(['code' => -1,'msg' => '禁止新旧密码一致！']);
        } else if (!$newpwd2) {
            return json(['code' => -1,'msg' => '重输密码不能为空！']);
        } else if ($newpwd2 !== $newpwd) {
            return json(['code' => -1,'msg' => '两次输入的密码不一致！']);
        }
        $newpwd = md5($newpwd);
        if ($type === 'admin') {
            $res = Db()->updateById('user',userRow('id'),
                [
                    'user_name' => $user_name,
                    'pwd' => $newpwd
                ]);
        } else {
            $res = Db()->updateById('agent',userRow('id'),
                [
                    'user_name' => $user_name,
                    'pwd' => $newpwd
                ]);
        }
        if ($res) {
            runLog('[密码修改] 修改成功！',PATH);
            return json(['code' => 0,'msg' => '修改成功，请重新登录！']);
        } else {
            runLog('[密码修改] 修改失败！',PATH);
            return json(['code' => -1,'msg' => '修改失败！']);
        }
        break;
    case 'reg': # 注册

        break;
    case 'logout': # 注销登陆
        if (ifTooken() === false) {return json(['code' => -1, 'msg' => '您未登陆！']);}
        cookie('user',null,604800);
        runLog('[注销登陆] 注销成功！',PATH);
        return json(['code' => 0, 'msg' => '注销成功！[Time：'.TIME.']']);
        break;
    default:
        return json(['code' => -1,'No～Act！']);
        break;
}