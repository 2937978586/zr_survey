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
session('CheckSession', 2937978586);
$success = [];
$error = [];
$php = 'PHP >= 7.3，当前 '.PHP_VERSION;
if (class_exists('PDO')) {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>PDO</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>PDO</td></tr>';
}
if (!version_compare(PHP_VERSION, '7.3', '>=')) {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>'.$php.'</td></tr>';
} else {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>'.$php.'</td></tr>';
}
if ($fp = @fopen(__DIR__ . '/musicAnalysis.txt', 'w')) {
    @fclose($fp);
    @unlink(__DIR__ . '/musicAnalysis.txt');
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>写入文件</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>写入文件</td></tr>';
}
if (function_exists('file_get_contents')) {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>file_get_contents()</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>file_get_contents()</td></tr>';
}
if (function_exists('curl_exec')) {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>curl_exec()</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>curl_exec()</td></tr>';
}
if (function_exists('mkdir')) {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>mkdir()</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>mkdir()</td></tr>';
}
if (session('CheckSession') === 2937978586) {
    $success[] = '<tr><td><span class="layui-badge layui-badge-green">支&emsp;持</span></td><td>session()</td></tr>';
} else {
    $error[] = '<tr><td><span class="layui-badge layui-badge-reg">不支持</span></td><td>session()</td></tr>';
}
return ['success' => $success, 'error' => $error, 'html' => array_merge($success,$error)];
