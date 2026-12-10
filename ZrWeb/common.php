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
/* 返回页面地址 */
function view($file = '')
{
    # ../admin/view
    return \ZrWeb\lib\App::view($file);
}

/* api接口使用 */
function api($file,$data = '')
{
    if ($data) {
        $arg = '';
        foreach ($data as $k => $v) {
            $arg .= $k.'='.$v.'&';
        }
        $data = '/?'.substr($arg,0,-1);
    }
    $file = 'api-'.$file.$data;
    return \ZrWeb\lib\App::view($file);
}

/* 获取模块的文件 */
function getView($file = '',$ext = '.php')
{
    return \ZrWeb\lib\App::getView($file,$ext);
}

/* 获取当前模块 */
function getModel()
{
    return \ZrWeb\lib\App::returnUrl()[0];
}

/* 系统配置 */
function conf($key = '')
{
    $rows = [];
    $result = Db()->select('config');
    if($result) {
        while($row = $result->fetch()) {
            $rows[$row['k']] = $row['v'];
        }
    }
    return isset($rows[$key]) ? $rows[$key] : null;
}

/* 登录态签名密钥：为空时自动生成随机值并写入数据库 */
function confKey()
{
    static $key = null;
    if ($key !== null) {
        return $key;
    }
    $key = conf('cronkey');
    if (empty($key)) {
        $key = bin2hex(random_bytes(16));
        Db()->insertOne('config', ['k' => 'cronkey', 'v' => $key], true);
    }
    return $key;
}

/* 跳转链接 */
function urlTz($url)
{
    header('Location:'.htmlspecialchars_decode($url));
}

/* 获取当前访问的real url */
function getRealUrl() {
    static $realUrl = NULL;
    if($realUrl !== NULL) {
        return $realUrl;
    }
    $path = trim(ROOT, '/') . DIRECTORY_SEPARATOR;
    $scriptPath = pathinfo($_SERVER['SCRIPT_NAME'], PATHINFO_DIRNAME);
    $scriptPath = str_replace('\\', '/', $scriptPath);
    $pathElement = explode('/', $scriptPath);
    $thisMatch = '';
    $bestMatch = '';
    $currentDeep = 0;
    $maxDeep = count($pathElement);
    while($currentDeep < $maxDeep) {
        $thisMatch = $thisMatch . $pathElement[$currentDeep] . DIRECTORY_SEPARATOR;
        if(substr($path, strlen($thisMatch) * (-1)) === $thisMatch) {
            $bestMatch = $thisMatch;
        }
        $currentDeep++;
    }
    $bestMatch = str_replace(DIRECTORY_SEPARATOR, '/', $bestMatch);
    $realUrl = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https://' : 'http://';
    $realUrl .= $_SERVER['HTTP_HOST'];
    $realUrl .= $bestMatch;
    return $realUrl;
}

/* 获取当前访问路径 */
function getPath()
{
    if(isset($_SERVER['HTTP_X_REWRITE_URL'])) { //iis
        $path = $_SERVER['HTTP_X_REWRITE_URL'];
    } elseif(isset($_SERVER['REQUEST_URI'])) {
        $path = $_SERVER['REQUEST_URI'];
    } else {
        if(isset($_SERVER['argv'])) {
            $path = $_SERVER['PHP_SELF'] . '?' . $_SERVER['argv'][0];
        } else {
            $path = $_SERVER['PHP_SELF'] . '?' . $_SERVER['QUERY_STRING'];
        }
    }
    //for iis6 path is GBK
    if(isset($_SERVER['SERVER_SOFTWARE']) && false !== stristr($_SERVER['SERVER_SOFTWARE'], 'IIS')) {
        if(function_exists('mb_convert_encoding')) {
            $path = mb_convert_encoding($path, 'UTF-8', 'GBK');
        } else {
            $path = @iconv('GBK', 'UTF-8', @iconv('UTF-8', 'GBK', $path)) == $path ? $path : @iconv('GBK', 'UTF-8', $path);
        }
    }
    //for ie6 header location
    $r = explode('#', $path, 2);
    $path = $r[0];
    //for iis6
    //for subdirectory
    $t = parse_url(URL);
    $path = str_replace($t['path'], '/', $path);
    return $path;
}

/* 写入运行日志 */
function runLog($content,$api,$state = 1)
{
    if (userRow('id')) {
        $uid = userRow('id');
    } else {
        $uid = '0';
    }
    Db()->insertOne('log',[
        'uid' => $uid,
        'content' => $content,
        'api' => $api,
        'ip' => IP,
        'device' => \ZrWeb\lib\Os::get_device(),
        'os' => \ZrWeb\lib\Os::userOS(),
        'browser' => \ZrWeb\lib\Os::getBrowser(),
        'city' => CITY,
        'state' => $state,
        'time' => TIME
    ],true);
}
