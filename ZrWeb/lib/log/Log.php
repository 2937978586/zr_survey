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
namespace ZrWeb\lib\log;

class Log
{
    /* 写入运行日志 */
    public static function runLog($content,$path = '')
    {
        # 202208/27.xss -> 最新的替代进第一行
        /* 获取当前年月份 */
        $yMoon = $path . date('Ym');
        /* 获取当前日期 拼接文件地址 */
        $file = $yMoon . '/' . date('d') . '.log';
        /* 不存在当月文件夹 */
        if (!is_dir($yMoon)) {
            /* 创建文件夹 */
            mkdir($yMoon);
        }
        /* 不存在当天文件 */
        if (!is_file($file)) {
            /* 创建文件 */
            file_put_contents($file,'');
        }
        /* 写入文件内容 \n 换行 */
        $content .= "\r\n";
        /* 打开文件 */
        $open_file = fopen($file,'a'); #a模式也是以写入方式打开文件，但它会把指针指向文件的末尾，即不会覆盖原内容
        /* 写入内容 */
        $res = fwrite($open_file,$content);
        /* 关闭打开的文件 */
        fclose($open_file);
        if ($res) {
            return true;
        } else {
            zrmsg('写入失败！');
        }
    }

    /* 返回日志格式 */
    public static function logText($type = '',$error = '')
    {
        return "---------------------------------------------------------------\r\n[ ".TIME." ] ". IP ." [ ".CITY." ] " . $type ." ". SELF . "\r\n[ error ] " . $error;
    }
}
