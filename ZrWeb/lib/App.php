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
namespace ZrWeb\lib;

use ZrWeb\lib\Response;

class App
{
    /* 记录否已经初始化 */
    protected static $initialized = false;

    /* 创建request实例 */
    private static $request;

    /* 获取请求参数 */
    private static $get_request;

    /* 应用启动 */
    public static function run()
    {
        try {
            /* 应用初始化 */
            self::initialize();
            /* 路由检测，返回一个数组[模块名, 文件名, 参数] */
            $dispath = self::routeCheck();
            /* 检测传递参数合法性并且执行路由分发 */
            $data = self::dispatch($dispath);
            /* 返回Response类执行send方法 */
            return new Response($data);
        } catch (\Exception $e) {
            zrmsg('[App系统类报错] '.$e->getMessage());
        }
    }

    /* App类初始化方法 */
    private static function initialize()
    {
        /* 防止重复初始化 */
        if (self::$initialized) {
            return;
        }
        /* 初始化 */
        self::$initialized = true;
        self::$request = new Request();
        self::$get_request = self::$request->getRequest();
        /* 加载app函数文件 */
        include APP_PATH . 'common.php';
        /* 开启缓存 */
        ob_start();
        /* 启动session会话 */
        session_start();
        /* 是否抛出错误：config/app.php 中 debug 为 true 时显示 */
        ini_set('log_errors', 'on');
        ini_set('display_errors', app('debug') ? 'yes' : 'no');
        /* 设置框架编码 */
        header('Content-type:text/html;charset=utf-8');
        /* 设置时区 上海 */
        date_default_timezone_set('PRC');
    }

    /* 路由检测 */
    private static function routeCheck()
    {
        $module = self::$get_request['module']; #模块
        $c_module = strpos($module,'.html') !== false ? str_replace('.html','',$module) : $module;
        $file = self::epFile(self::$get_request['file']); #文件
        $data = self::$get_request['data']; #参数
        /* 进一步判断 */
        if (!is_dir(APP_PATH.$c_module)) {
            return404();
        } else if (!file_exists(APP_PATH . $c_module . '/' . $file . '.php')) {
            zrmsg('PHP文件['.$file.']不存在，路径['.APP_PATH . $c_module . '/' . $file . '.php'.']');
        }
        return [$module,$file,'data' => $data];
    }

    /* 路由分发 */
    private static function dispatch($dispath)
    {
        list($module, $file) = $dispath;
        $module = strpos($module,'.html') !== false ? str_replace('.html','',$module) : $module;
        $file = self::epFile($file);
        $data = $dispath['data'];
        /* 判断Url请求是否传危险参数 */
        if (checkXss($data) === false) {
            return json(['code' => -1,'msg' => '非法请求,可能存在Xss攻击！']);
        }
        /* 判断模块中是否纯在自定义函数 */
        file_exists(APP_PATH . $module . '/common.php') ? include APP_PATH . $module . '/common.php' : null;
        $content = include APP_PATH . $module . '/' . $file.'.php';
        if ($content === 1) {
            $content = '';
        }
        return $content;
    }

    /* 文件处理返回 */
    public static function epFile($file)
    {
        if (strpos($file,'-') !== false) {
            return str_replace('-','/',$file);
        } else {
            return $file;
        }
    }

    /* 获取页面 */
    public static function getView($file = '',$ext = '.php')
    {
        $module = self::routeCheck()[0];
        $module = strpos($module,'.html') !== false ? str_replace('.html','',$module) : $module;
        $file = self::epFile($file);
        if (!file_exists(APP_PATH . $module . '/' . $file . $ext)) {
            zrmsg('不存在['.APP_PATH . $module . '/' . $file . $ext .']文件');
        }
        include APP_PATH . $module . '/' . $file . $ext;
    }

    /* 返回页面地址 */
    public static function view($file = '')
    {
        $module = self::routeCheck()[0];
        return URL . $module . '/' . $file;
    }

    /* 返回URL参数 */
    public static function returnUrl()
    {
        return self::routeCheck();
    }
}