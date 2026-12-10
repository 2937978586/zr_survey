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
/* [获取系统类] */

namespace ZrWeb\lib;

class Os
{
    /* 获取操作设备 */
    public static function get_device()
    {
        $OSagent = $_SERVER['HTTP_USER_AGENT'];
        $os = false;
        if (preg_match('/Windows/i', $OSagent)) {
            $os = 'Windows';
            if (preg_match('/Windows\ NT\ ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= " NT " . str_replace("_", ".", $regmatch[1]);
            }
        } else if (preg_match('/Android/i', $OSagent)) {
            $os = 'Android';
            if (preg_match('/Android ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= ' '.str_replace("_", ".", $regmatch[1]);
            }
        } else if (preg_match('/linux/i', $OSagent)) {
            $os = 'Linux';
        } else if (preg_match('/iPad/i', $OSagent)) {
            $os = "iPad";
            if (preg_match('/CPU\ OS\ ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= " iOS " . str_replace("_", ".", $regmatch[1]);
            }
        } else if (preg_match('/iPod/i', $OSagent)) {
            $os = "iPod";
            if (preg_match('/iPhone\ OS\ ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= " iOS " . str_replace("_", ".", $regmatch[1]);
            }
        } else if (preg_match('/iPhone/i', $OSagent)) {
            $os = "iPhone";
            if (preg_match('/iPhone\ OS\ ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= " iOS " . str_replace("_", ".", $regmatch[1]);
            }
        } else if (strpos($OSagent,"Macintosh")) {
            $os = 'Mac';
            if (preg_match('/OS\ X\ ([._0-9a-zA-Z]+)/i', $OSagent, $regmatch)) {
                $os .= " OS X " . str_replace("_", ".", $regmatch[1]);
            }
        } else{
            $os = '未知设备类型';
        }
        return $os;
    }

    /* 获取操作系统 */
    public static function userOS()
    {
        $OSagent = $_SERVER['HTTP_USER_AGENT'];
        $os = "Linux";
        if (preg_match('/win/i', $OSagent)) {
            if (preg_match('/nt 6.0/i', $OSagent)) {
                $os = 'Windows Vista';
            } else if (preg_match('/nt 6.1/i', $OSagent)) {
                $os = 'Windows 7';
            } else if (preg_match('/nt 6.2/i', $OSagent)) {
                $os = 'Windows 8';
            } else if (preg_match('/nt 6.3/i', $OSagent)) {
                $os = 'Windows 8.1';
            } else if (preg_match('/nt 5.1/i', $OSagent)) {
                $os = 'Windows XP';
            } else if (preg_match('/nt 10.0/i', $OSagent)) {
                $os = 'Windows 10';
            } else {
                $os = 'Windows X64';
            }
        } else if (preg_match('/android/i', $OSagent)) {
            if (preg_match('/android 9/i', $OSagent)) {
                $os = 'Android Pie';
            } else if (preg_match('/android 8/i', $OSagent)) {
                $os = 'Android Oreo';
            } else {
                $os = 'Android';
            }
        } else if (preg_match('/ubuntu/i', $OSagent)) {
            $os = 'Ubuntu';
        } else if (preg_match('/linux/i', $OSagent)) {
            $os = 'Linux';
        } else if (preg_match('/iPhone/i', $OSagent)) {
            $os = 'iPhone';
        } else if (preg_match('/mac/i', $OSagent)) {
            $os = 'MacOS';
        } else if (preg_match('/fusion/i', $OSagent)) {
            $os = 'Android';
        } else {
            $os = 'Linux';
        }
        return $os;
    }

    /* 获取浏览器类型 */
    public static function getBrowser()
    {
        $agent = $_SERVER['HTTP_USER_AGENT'];
        if (preg_match('/MSIE\s([^\s|;]+)/i', $agent, $regs)) {
            $outputer = 'Internet Explore';
        } else if (preg_match('/FireFox\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'FireFox';
        } else if (preg_match('/Maxthon([\d]*)\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'MicroSoft Edge';
        } else if (preg_match('#360([a-zA-Z0-9.]+)#i', $agent, $regs)) {
            $outputer = '360 Fast Browser';
        } else if (preg_match('/Edge([\d]*)\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'MicroSoft Edge';
        } else if (preg_match('/UC/i', $agent)) {
            $outputer = 'UC Browser';
        } else if (preg_match('/QQ/i', $agent, $regs) || preg_match('/QQ Browser\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'QQ Browser';
        } else if (preg_match('/UBrowser/i', $agent, $regs)) {
            $outputer = 'UC Browser';
        } else if (preg_match('/Opera[\s|\/]([^\s]+)/i', $agent, $regs)) {
            $outputer = 'Opera';
        } else if (preg_match('/Chrome([\d]*)\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'Google Chrome';
        } else if (preg_match('/safari\/([^\s]+)/i', $agent, $regs)) {
            $outputer = 'Safari';
        } else {
            $outputer = '系统默认浏览器';
        }
        return $outputer;
    }

    /* 获取访客IP */
    public static function real_ip()
    {
        $ip = $_SERVER['REMOTE_ADDR'];
        if(isset($_SERVER['HTTP_X_FORWARDED_FOR']) && preg_match_all('#\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3}#s', $_SERVER['HTTP_X_FORWARDED_FOR'], $matches)) {
            foreach ($matches[0] AS $xip) {
                if (!preg_match('#^(10|172\.16|192\.168)\.#', $xip)) {
                    $ip = $xip;
                    break;
                }
            }
        } elseif (isset($_SERVER['HTTP_CLIENT_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (isset($_SERVER['HTTP_CF_CONNECTING_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (isset($_SERVER['HTTP_X_REAL_IP']) && preg_match('/^([0-9]{1,3}\.){3}[0-9]{1,3}$/', $_SERVER['HTTP_X_REAL_IP'])) {
            $ip = $_SERVER['HTTP_X_REAL_IP'];
        }
        return $ip;
    }

    /* 获取访客IP的城市信息 */
    public static function get_ip_city($ip)
    {
        if($ip != '127.0.0.1'){
            $url = 'http://whois.pconline.com.cn/ipJson.jsp?json=true&ip=';
            $city = get_curl($url . $ip);
            $city = mb_convert_encoding($city, "UTF-8", "GB2312");
            $city = json_decode($city, true);
            if ($city['city']) {
                $location = $city['pro'].$city['city'];
            } else {
                $location = $city['pro'];
            }
            if($location){
                return $location;
            }else{
                return '地球中国';
            }
        }else{
            return '127.0.0.1';
        }
    }

    /* 判断访问端的类型 */
    public static function isMobile()
    {
        /* 如果有HTTP_X_WAP_PROFILE则一定是移动设备 */
        if (isset($_SERVER['HTTP_X_WAP_PROFILE'])) {
            return true;
        }
        /* 如果via信息含有wap则一定是移动设备,部分服务商会屏蔽该信息 */
        if (isset($_SERVER['HTTP_VIA'])) {
            /* 找不到为flase,否则为true */
            return stristr($_SERVER['HTTP_VIA'], "wap") ? true : false;
        }
        /* 脑残法，判断手机发送的客户端标志,兼容性有待提高。其中'MicroMessenger'是电脑微信 */
        if (isset($_SERVER['HTTP_USER_AGENT'])) {
            $clientkeywords = array('nokia','sony','ericsson','mot','samsung','htc','sgh','lg','sharp','sie-','philips','panasonic','alcatel','lenovo','iphone','ipod','blackberry','meizu','android','netfront','symbian','ucweb','windowsce','palm','operamini','operamobi','openwave','nexusone','cldc','midp','wap','mobile','MicroMessenger');
            /* 从HTTP_USER_AGENT中查找手机浏览器的关键字 */
            if (preg_match("/(" . implode('|', $clientkeywords) . ")/i", strtolower($_SERVER['HTTP_USER_AGENT']))) {
                return true;
            }
        }
        /* 协议法，因为有可能不准确，放到最后判断 */
        if (isset ($_SERVER['HTTP_ACCEPT'])) {
            /*
             * 如果只支持wml并且不支持html那一定是移动设备
             * 如果支持wml和html但是wml在html之前则是移动设备
             * */
            if ((strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') !== false) && (strpos($_SERVER['HTTP_ACCEPT'], 'text/html') === false || (strpos($_SERVER['HTTP_ACCEPT'], 'vnd.wap.wml') < strpos($_SERVER['HTTP_ACCEPT'], 'text/html')))) {
                return true;
            }
        }
        return false;
    }
}
