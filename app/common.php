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
define('JS',URL.'app/'.getModel().'/js/');
define('CSS',URL.'app/'.getModel().'/css/');
define('IMG',URL.'app/'.getModel().'/img/');
/* 判断用户是否登陆 */
function ifTooken()
{
    $Admin = cookie('user');
    if (!empty($Admin)) {
        $token = Jwt($Admin, 'Decode', confKey());
        list($AdminUser, $AdminPwd,$type) = explode('/Cumin/', $token);
        if ($type === 'admin') { # 管理员权限
            $row = Db()->get_row('user','','user="'.$AdminUser.'" and pwd="'.$AdminPwd.'" limit 1');
            if ($AdminUser === $row['user'] && $AdminPwd === $row['pwd']) {
                return true;
            }
        } else { # 分销商权限
            $row = Db()->get_row('agent','','user="'.$AdminUser.'" and pwd="'.$AdminPwd.'" limit 1');
            if ($AdminUser === $row['user'] && $AdminPwd === $row['pwd']) {
                return true;
            }
        }
    }
    return false;
}

/* 获取用户的参数 */
function userRow($v = '')
{
    if (ifTooken() === false) {return [];}
    $Admin = cookie('user');
    if (!empty($Admin)) {
        $token = Jwt($Admin, 'Decode', confKey());
        list($AdminUser, $AdminPwd,$type) = explode('/Cumin/', $token);
        if ($type === 'admin') { # 管理员权限
            $row = Db()->get_row('user','','user="'.$AdminUser.'" and pwd="'.$AdminPwd.'" limit 1');
            if ($v === '') {
                return $row;
            } else {
                return $row[$v];
            }
        } else { # 分销商权限
            $row = Db()->get_row('agent','','user="'.$AdminUser.'" and pwd="'.$AdminPwd.'" limit 1');
            if ($v === '') {
                return $row;
            } else {
                return $row[$v];
            }
        }
    } else {
        return [];
    }
}
