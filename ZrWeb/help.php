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
# json编码 #
function json(array $string = array(), $zh = 1)
{
    @header("Content-type: application/json");
    if ($zh == 1) {
        $json = json_encode($string, JSON_NUMERIC_CHECK | JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } else {
        $json = json_encode($string);
    }
    return $json;
}

# 打印功能 #
function dump($content = null,$die = false)
{
    if (is_null($content)) {
        zrmsg('打印参数为空！');
    } else {
        echo '<pre>';
        var_dump($content);
        echo '</pre>';
    }
    if ($die === true) {
        die();
    }
}

# Session操作 #
function session($name = '', $value = '', $time = '') {
    if (is_null($name)) {
        /* 清除 */
        unset($_SESSION);
    } else if ('' === $name) {
        return $_SESSION;
    } else if (is_null($value)) {
        /* 删除 */
        unset($_SESSION[$name]);
    } else if ('' === $value) {
        /* 设置时间 */
        if ($time) {
            $time = time() + $time;
            $_SESSION[$name] = $time;
        } else {
            /* 判断或获取 */
            return $_SESSION[$name];
        }
    } else {
        /* 设置 */
        $_SESSION[$name] = $value;
    }
}

# Cookie操作 #
function cookie($name, $value = '', $option = null, $path = '/') {
    if (is_null($value)) {
        $time = time() - $option;
        /* 删除 */
        setcookie($name, null, $time,$path);
    } else if ('' === $value) {
        /* 获取 */
        return isset($_COOKIE[$name]) ? $_COOKIE[$name] : null;
    } else {
        $time = time() + $option;
        /* 设置 */
        return setcookie($name, $value, $time, $path);
    }
}

# 过滤传递的POST参数 #
function post($name = null)
{
    $post = is_null($name) ? $_POST : (isset($_POST[$name]) ? $_POST[$name] : null);
    return checkXss($post,'POST') ? $post : removeXSS($post);
}

# 过滤传递的GET参数 #
function get($name = null)
{
    $get = is_null($name) ? $_GET : (isset($_GET[$name]) ? $_GET[$name] : null);
    return checkXss($get,'GET') ? $get : removeXSS($get);
}

# 数据库操作 #
function Db()
{
    return new ZrWeb\lib\Db();
}

# 文本跳转 #
function zrmsg($msg = '未知的异常',$url = '#',$icon = 0,$die = true)
{
    if (dataBase('dbuser') && dataBase('dbname') && dataBase('dbprefix') && Db()->select('config')) {
        $title = conf('name');
    } else {
        $title = app('name') ?: '系统程序';
    }
    if ($icon === 0) { #错误
        $style = 'error';
        $img = URL . 'public/zwp/img/error.svg';
    } else { #正确 1
        $style = 'success';
        $img = URL . 'public/zwp/img/success.svg';
    }
    include ZWP_PATH . '/tpl/msg.tpl';
    if ($die === true) {
        die();
    }
}

# 获取系统配置文件 #
function app($v = '')
{
    $config = include CONFIG_PATH . 'app.php';
    if ($v === '') {
        return $config;
    } else {
        return $config[$v];
    }
}

# 获取数据库配置文件 #
function dataBase($v = '')
{
    static $config = null;
    if ($config === null) {
        /* 安装前读取示例模板，安装器会生成正式的 database.php */
        $file = is_file(CONFIG_PATH . 'database.php') ? CONFIG_PATH . 'database.php' : CONFIG_PATH . 'database.example.php';
        $config = include $file;
    }
    if ($v === '') {
        return $config;
    } else {
        return $config[$v];
    }
}

# 返回404页面 #
function return404()
{
    header('HTTP/1.1 404 Not Found');
    header('Status: 404 Not Found');
    if (file_exists(ZWP_PATH . 'tpl/404.tpl')) {
        include ZWP_PATH . 'tpl/404.tpl';
        die();
    } else {
        echo '抱歉，请求的页面不存在！<a href="javascript:history.back();">点击返回</a>';
        die();
    }
}

# 判断是否为XSS攻击 #
function checkXss($content,$type = 'GET',$if_log = true,$file = ROOT . 'runtime')
{
    return \ZrWeb\lib\log\Xss::checkXss($content,$type,$if_log,$file);
}

# 攻击日记写入 #
function dieLog($content,$path = ROOT . 'runtime')
{
    return \ZrWeb\lib\log\Log::runLog($content,$path);
}

# 写入日志文本格式 #
function logText($type = '未知参数',$error = '未知参数')
{
    return \ZrWeb\lib\log\Log::logText($type,$error);
}

# jwt编码与解码 #
function Jwt($string, $operation = 'Encode', $key = 'Cumin', $algo = 'HS256') {
    if ($operation === "Encode" or $operation === 1) {
        return \extend\Jwt::Encode($string, $key, $algo);
    } else if ($operation === "Decode" or $operation === 2) {
        return \extend\Jwt::Decode($string, $key, $algo);
    }
    return false;
}

# 抓取请求 #
function get_curl($url)
{
    $referer = $url;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $klsf[] = "Accept:*";
    $klsf[] = "Accept-Encoding:gzip,deflate,sdch";
    $klsf[] = "Accept-Language:zh-CN,zh;q=0.8";
    curl_setopt($ch, CURLOPT_HTTPHEADER, $klsf);
    curl_setopt($ch, CURLOPT_REFERER, $referer);
    curl_setopt($ch, CURLOPT_ENCODING, "gzip");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    $ret = curl_exec($ch);
    curl_close($ch);
    return $ret;
}
