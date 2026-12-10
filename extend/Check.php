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
namespace extend;

use ZrWeb\lib\Request;

class Check
{
    public static function all()
    {
        self::php();
        $Request = new Request();
        if (strpos($Request->path,'install') === false) {
            self::install();
            self::lock();
        }
    }

    private static function php()
    {
        if (!version_compare(PHP_VERSION, '7.3', '>=')) {
            zrmsg("<h3>需要 PHP 7.3 及以上版本，当前 PHP 版本(".phpversion().")</h3>",'#');
        }
    }

    private static function install()
    {
        if (empty(dataBase('dbuser')) && empty(dataBase('dbname')) or empty(dataBase('dbprefix'))) {
            zrmsg('您还未配置数据库链接文件（即未安装）!',URL.'install.html');
        } else if (Db()->query('select * from '.dataBase('dbprefix').'config where 1') === false) {
            zrmsg('您虽然配置了数据库链接文件，但数据库里无核心表，请重新安装！',URL.'install.html');
        }
    }

    private static function lock()
    {
        if (!file_exists(APP_PATH.'install/install.lock')) {
            zrmsg('系统检测到无 install.lock 文件<br />如果您尚未安装本程序，请前往安装，如果您已经安装本程序，请手动放置一个空的 install.lock 文件到 app/install文件夹下，<b>为了您站点安全，在您完成它之前我们不会工作。</b><br/><h4>为什么必须建立 install.lock 文件？</h4>它是在线安装程序的保护文件，如果检测不到它，就会认为站点还没安装，此时任何人都可以安装/重装你的网站。<br/><br/>',URL.'install.html');
        }
    }
}