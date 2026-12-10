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

class Request
{
    /* 给外部获取内部的当前请求 */
    public $path;
    /* 给外部获取模板 */
    public $module;

    public function __construct()
    {
        $this->path = $this->_getPath();
        $this->module = $this->getModule();
    }

    /*
     * 获取当前访问的路径
     * @return string|string[]
     * */
    private function _getPath() {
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
        /* 如果存在PHP后缀 */
        if (strpos($path,'.php') !== false) {
            //for iis6
            $path = str_ireplace('.php', '', $path);
        }
        //for subdirectory
        $t = parse_url(URL);
        $path = str_replace($t['path'], '/', $path);
        if (preg_match('/\/\S/',$path)) {
            $path = str_ireplace('//', '/', $path); # 函数替换字符串中的一些字符（不区分大小写
        } else {
            $path = str_replace('/','',$path);
        }
        return $path;
    }

    /* 分割当前访问路径 */
    public function explodePath($num)
    {
        // admin/add/?a=1&b=2
        $str = explode('/',$this->path,4);
        return isset($str[$num]) ? $str[$num] : '';
    }

    /* 获取当前模块 */
    private function getModule()
    {
        /* 获取默认模块 */
        $module = $this->explodePath('1') ?: 'index';
        /* 判断是否为get方式 ?a= */
        if (preg_match('/\?\S=/',$module,$str)) {
            $str = $str[0];
            $module = str_replace($str,'',$module);
        }
        return $module;
    }

    /* 获取当前文件 */
    private function getFile()
    {
        return $this->explodePath('2') ?: 'list';
    }

    /* 获取参数 */
    private function getData()
    {
        /* 获取数组，为真就返回，假就返回空串 */
        $data = $this->explodePath('3') ?: '';
        /* 将字符串转成数组 */
        parse_str($data,$data);
        return $data;
    }

    /* 返回 模块/控制器/方法/参数数组 */
    public function getRequest()
    {
        $module = $this->getModule(); #模块
        $file = $this->getFile(); #文件
        $data = $this->getData(); #参数
        return [
            'module' => $module,
            'file' => $file,
            'data' => $data
        ];
    }
}