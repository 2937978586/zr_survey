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

class Loader
{
    /* 自动注册类名 */
    public static function register()
    {
        spl_autoload_register(array(new self, "autoload"));
    }

    /* 根据类名载入所在文件 */
    private static function autoload($class)
    {
        /* 转换\为DS */
        $class = self::escape($class);
        $class = ROOT . $class . '.php';
        file_exists($class) ? include $class : false;
    }

    /* 转换字符串 */
    private static function escape($str)
    {
        return str_ireplace('\\' , '/' , $str);
    }
}
