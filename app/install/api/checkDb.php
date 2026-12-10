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
if(file_exists(APP_PATH . 'install/install.lock')){
    return json([
        'msg' => '您已经安装过，如需重新安装请删除'.APP_PATH.'install/install.lock文件后再安装！',
        'code' => -1,
        'html' => '您已经安装过，如需重新安装请删除'.APP_PATH.'install/install.lock文件后再安装！'
    ]);
}
$hostname = post('hostname');
$hostport = post('hostport');
$username = post('username');
$password = post('password');
$database = post('database');
$dbprefix = post('dbprefix');
if (empty($hostname)) {
    return json([
        'code' => -1,
        'msg' => '数据库地址不能为空！'
    ]);
} else if (empty($hostport)) {
    return json([
        'code' => -1,
        'msg' => '数据库端口不能为空！'
    ]);
} else if (empty($username)) {
    return json([
        'code' => -1,
        'msg' => '数据库端口不能为空！'
    ]);
} else if (empty($database)) {
    return json([
        'code' => -1,
        'msg' => '数据库端口不能为空！'
    ]);
} else if (empty($dbprefix)) {
    return json([
        'code' => -1,
        'msg' => '数据库前缀不能为空！'
    ]);
}
try {
    $db = new \PDO('mysql:host=' . $hostname . ';dbname=' . $database . ';port=' . $hostport, $username, $password);
    $config="<?php
/* [数据库配置文件] */
return [
    # 数据库服务器 #
    'dbhost' => '{$hostname}',
    # 数据库端口 #
    'dbport' => {$hostport},
    # 数据库用户名 #
    'dbuser' => '{$username}',
    # 数据库密码 #
    'dbpwd' => '{$password}',
    # 数据库名 #
    'dbname' => '{$database}',
    # 数据库前缀 #
    'dbprefix' => '{$dbprefix}'
];
";
    if (file_put_contents(CONFIG_PATH . 'database.php',$config)) {
        try {
            $installed = (bool) $db->query('select * from '.$dbprefix.'config where 1');
        } catch (\PDOException $e) {
            $installed = false;
        }
        if ($installed === false) {
            return json([
                'code' => 0,
                'msg' => '数据库配置文件保存成功！',
                'type' => 1
            ]);
        } else {
            return json([
                'code' => 0,
                'msg' => '数据库配置文件保存成功！',
                'type' => 2
            ]);
        }
    } else {
        return json([
            'code' => -1,
            'msg' => '无法写入配置，请手动更改数据库配置！'
        ]);
    }
} catch (\PDOException $e) {
    return json([
        'code' => -1,
        'msg' => '连接数据库失败' . $e->getMessage()
    ]);
}