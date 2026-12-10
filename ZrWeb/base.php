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
/* 根目录 */
defined('ROOT') or define('ROOT', dirname($_SERVER['SCRIPT_FILENAME']) . '/');
define('APP_PATH', ROOT . 'app/');
define('CONFIG_PATH', ROOT . 'config/');
define('EXTEND_PATH', ROOT . 'extend/');
define('PUBLIC_PATH', ROOT . 'public/');
define('RUNTIME_PATH', ROOT . 'runtime/');
define('UPLPADS_PATH', ROOT . 'uploads/');
define('ZWP_PATH', ROOT . 'ZrWeb/');
define('LIB_PATH', ZWP_PATH . 'lib/');
/* 获取执行代码所在的文件 */
$scheme = isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : ((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http');
define('SELF',$scheme.'://'.$_SERVER['SERVER_NAME'].$_SERVER['REQUEST_URI']);
/* 获取当前时间，精确到秒 */
define('TIME',date("Y-m-d H:i:s"));

/* 自动注册类库 */
include LIB_PATH . 'Loader.php';
\ZrWeb\lib\Loader::register();

/* 引入助手函数 */
include ZWP_PATH . 'help.php';

/* 引入基础函数库 */
include ZWP_PATH . 'common.php';

define('URL', getRealUrl()); #URL地址
define('DOMAIN',$_SERVER['HTTP_HOST']); #当前域名
define('PATH',getPath());
define('IP',\ZrWeb\lib\Os::real_ip()); #获取当前IP地址
define('CITY',\ZrWeb\lib\Os::get_ip_city(IP)); #获取当前IP所在城市

/* 检查程序是否符合程序运行标准 */
\extend\Check::all();
