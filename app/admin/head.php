<?php
if (ifTooken() === false) {urlTz(view('login'));}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="shortcut icon" href="<?=URL?>uploads/app/favicon.ico" />
    <title><?=userRow('user_name')?> - 后台管理</title>
    <link rel="stylesheet" href="<?=URL?>public/common/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="<?=URL?>public/common/module/admin.css?v=318"/>
    <!-- js部分 -->
    <script type="text/javascript" src="<?=URL?>public/common/libs/layui/layui.js"></script>
    <script type="text/javascript" src="<?=URL?>public/common/js/common.js?v=318"></script>
    <script src="//lib.baomitu.com/jquery/1.12.4/jquery.min.js"></script>
</head>