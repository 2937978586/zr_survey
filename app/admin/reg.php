<?php
if (ifTooken() === true) {urlTz(view('list'));}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?=conf('name')?> | 注册用户</title>
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="../public/common/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../public/common/module/admin.css?v=318"/>
    <link rel="shortcut icon" href="<?=URL?>uploads/app/favicon.ico" />
</head>
<style>
    .login-wrapper {
        max-width: 420px;
        padding: 20px;
        margin: 0 auto;
        position: relative;
        box-sizing: border-box;
        z-index: 2;
    }

    .login-wrapper > .layui-form {
        padding: 25px 30px;
        background-color: #fff;
        box-shadow: 0 3px 6px -1px rgba(0, 0, 0, 0.19);
        box-sizing: border-box;
        border-radius: 4px;
    }

    .login-wrapper > .layui-form > h2 {
        color: #333;
        font-size: 18px;
        text-align: center;
        margin-bottom: 25px;
    }

    .login-wrapper > .layui-form > .layui-form-item {
        margin-bottom: 25px;
        position: relative;
    }

    .login-wrapper > .layui-form > .layui-form-item:last-child {
        margin-bottom: 0;
    }

    .login-wrapper > .layui-form > .layui-form-item > .layui-input {
        height: 40px;
        line-height: 1.5;
        border-radius: 4px !important;
    }

    .login-wrapper .layui-input-icon-group > .layui-input {
        padding-left: 40px;
    }

    .login-wrapper .layui-input-icon-group > .layui-icon {
        width: 40px;
        height: 40px;
        line-height: 40px;
        font-size: 18px;
        color: #909399;
        position: absolute;
        left: 0;
        top: 0;
        text-align: center;
    }

    .login-wrapper > .layui-form > .layui-form-item.login-captcha-group {
        padding-right: 135px;
    }

    .login-wrapper > .layui-form > .layui-form-item.login-captcha-group > .login-captcha {
        height: 46px;
        width: 120px;
        cursor: pointer;
        box-sizing: border-box;
        border: 1px solid #e6e6e6;
        border-radius: 4px !important;
        position: absolute;
        right: 0;
        top: 0;
    }

    .login-wrapper > .layui-form > .layui-form-item > .layui-form-checkbox {
        margin: 0 !important;
        padding-left: 25px;
    }

    .login-wrapper > .layui-form > .layui-form-item > .layui-form-checkbox > .layui-icon {
        width: 15px !important;
        height: 15px !important;
    }

    .login-wrapper > .layui-form .sf {
        display: inline-block;
        margin-bottom: 0;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        touch-action: manipulation;
        cursor: pointer;
        background-image: none;
        border: 1px solid transparent;
        white-space: nowrap;
        user-select: none;
        height: 40px;
        padding: 0 15px;
        font-size: 16px;
        border-radius: 4px;
        transition: color .2s linear,background-color .2s linear,border .2s linear,box-shadow .2s linear;
        color: #fff;
        background-color: #fff;
        border-color: #dcdee2;
        line-height: 1.5;
        border-radius: 4px !important;
        background-color: #2d8cf0;
        border-color: #2d8cf0;
    }
    .login-wrapper > .layui-form .sf2 {
        display: inline-block;
        margin-bottom: 0;
        font-weight: 400;
        text-align: center;
        vertical-align: middle;
        touch-action: manipulation;
        cursor: pointer;
        background-image: none;
        border: 1px solid transparent;
        white-space: nowrap;
        user-select: none;
        height: 40px;
        padding: 0 15px;
        font-size: 16px;
        border-radius: 4px;
        transition: color .2s linear,background-color .2s linear,border .2s linear,box-shadow .2s linear;
        color: #000000;
        background-color: #fff;
        border-color: #dcdee2;
        line-height: 1.5;
        border-radius: 4px !important;
    }

    .login-wrapper > .layui-form > .layui-form-item.login-oauth-group > a > .layui-icon {
        font-size: 26px;
    }

    .login-copyright {
        color: #eee;
        padding-bottom: 20px;
        text-align: center;
        position: relative;
        z-index: 1;
    }

    @media screen and (min-height: 550px) {
        .login-wrapper {
            margin: -250px auto 0;
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            width: 100%;
        }

        .login-copyright {
            position: absolute;
            bottom: 0;
            right: 0;
            left: 0;
        }
    }

    .layui-btn {
        background-color: #5FB878;
        border-color: #5FB878;
    }

    .layui-link {
        color: #5FB878 !important;
    }

    .login-captcha-btn {
        line-height: 44px;
        text-align: center;
        background-color: transparent;
        outline: none;
        color: #666;
        padding: 0 !important;
    }

    /** 获取图形验证码弹窗 */
    .layer-get-code {
        padding: 25px 25px;
    }

    .layer-get-code > p {
        color: #666;
        font-size: 16px;
    }

    .layer-get-code > .lay-code-group {
        position: relative;
        padding-right: 135px;
        margin: 15px 0;
    }

    .layer-get-code > .lay-code-group > .layui-input {
        border-radius: 0;
        height: 46px;
        line-height: 46px;
        background-color: transparent;
        border-color: rgba(111, 121, 122, 0.3);
    }

    .layer-get-code > .lay-code-group > img {
        position: absolute;
        right: 0;
        top: 0;
        height: 46px;
        width: 120px;
        box-sizing: border-box;
        cursor: pointer;
    }

    .layer-get-code .layui-btn-fluid {
        line-height: 50px;
        height: 50px;
    }

    .logo {
        width: 60px !important;
        margin-top: 10px !important;
        margin-bottom: 10px !important;
        margin-left: 20px !important;
    }
    .title {
        font-size: 30px !important;
        font-weight: 550 !important;
        margin-left: 20px !important;
        color: #3492ed !important;
        display: inline-block !important;
        height: 60px !important;
        line-height: 60px !important;
        margin-top: 10px !important;
        position: absolute !important;
    }

    .desc {
        width: 100% !important;
        text-align: center !important;
        color: gray !important;
        height: 60px !important;
        line-height: 60px !important;
    }
    .page-account-other {
        margin: 24px 0;
        text-align: left;
    }
    .page-account-other img {
        width: 24px;
        margin-left: 16px;
        cursor: pointer;
        vertical-align: middle;
        opacity: .7;
        transition: all .2s ease-in-out;
    }
    .layui-layer-page .layui-layer-content{
        background-color: #f5f5f5;
    }
    .imgbj{
        width: auto;
        height: auto;
        top: 0;
        left: 0;
        z-index: -1;
        position: fixed;
        background-size: cover;
    }
</style>
<body>
<img class="imgbj" src="../public/install/img/background.svg">
<div class="login-wrapper layui-anim layui-anim-scale layui-hide">
    <form class="layui-form layui-card-body" id="divLoading" style="padding: 28px 15px;box-sizing: border-box;min-height: 126px;opacity: 0.95">
        <div class="layui-form-item">
            <img class="logo" src="<?=conf('img_logo')?>" />
            <div class="title">Admin Login</div>
            <div class="desc">注 测 用 户 中 心
            </div>
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <i class="layui-icon layui-icon-username"></i>
            <input class="layui-input" name="user" placeholder="请输入登录账号">
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <i class="layui-icon layui-icon-password"></i>
            <input class="layui-input" name="pwd" placeholder="请输入登录密码" type="password">
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <i class="layui-icon layui-icon-user"></i>
            <input class="layui-input" name="user" placeholder="请输入登录用户名称">
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <i class="layui-icon layui-icon-fonts-code"></i>
            <input class="layui-input" name="pin" placeholder="请输入注册PIN码">
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <i class="layui-icon layui-icon-email"></i>
            <input class="layui-input" name="user" placeholder="请输入登录邮箱">
        </div>
        <div class="layui-form-item layui-input-icon-group">
            <div class="layui-col-xs7">
                <div class="layui-form-item layui-input-icon-group">
                    <i class="layui-icon layui-icon-vercode"></i>
                    <input class="layui-input" name="code" placeholder="请输入图片验证码" lay-verType="tips" lay-verify="required" >
                </div>
            </div>
            <div class="layui-col-xs5">
                <div style="margin-left: 15px;">
                    <img id="codeimg" src="../index.html/code" height="38" onclick="this.src='../index.html/code/?r='+Math.random();" title="点击更换验证码" class="layadmin-user-login-codeimg">
                </div>
            </div>
        </div>
        <div class="layui-form-item">
            <input type="checkbox" name="remember" title="记住密码" lay-skin="primary" checked>
            <a href="<?=view('login')?>" class="layui-link pull-right">返回登陆</a>
        </div>
        <div class="layui-form-item">
            <button type="button" class="layui-btn layui-btn-fluid" id="loginBtn">注册</button>
        </div>
        <div class="layui-form-item page-account-other" style="font-size: 14px;">
            <span>其他登录方式</span>
            <a id="wechat_login"><img src="../public/images/wechat.svg" alt="微信"></a><a id="qq_login"><img src="../public/images/qq.svg" alt="qq"></a><a id="code"><img src="../public/images/code.svg" alt="扫码"></a>&emsp;
        </div>
    </form>
</div>
<div class="login-copyright">
    <?=app('copyright')?> · <?=app('license')?> License
</div>
<script src="//lib.baomitu.com/jquery/1.12.4/jquery.min.js"></script>
<script type="text/javascript" src="../public/common/libs/layui/layui.js"></script>
<script type="text/javascript" src="../public/common/js/common.js?v=318"></script>
<script>
    layui.use(['layer', 'form', 'admin', 'notice'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var form = layui.form;
        var admin = layui.admin;
        var notice = layui.notice;
        $('.login-wrapper').removeClass('layui-hide');
        $("#wechat_login").click(function(){
            notice.msg('懒得写WeChat登陆！', {
                icon: 3,audio:'1'
            });
        });
        $("#qq_login").click(function(){
            notice.msg('懒得写QQ登陆！', {
                icon: 3,audio:'1'
            });
        });
        $("#code").click(function(){
            notice.msg('懒得写扫码登陆！', {
                icon: 3,audio:'1'
            });
        });
        $('#loginBtn').click(function() {
            var user = $("input[name='user']").val();
            var pwd = $("input[name='pwd']").val();
            var code = $("input[name='code']").val();
            var ii = notice.msg('登录中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "<?=view('ajax-login/?act=login')?>",
                data : {
                    user:user,pwd:pwd,code:code
                },
                success: function(data) {
                    notice.destroy();
                    if (data.code == 0) {
                        notice.msg(data.msg, {
                            icon: 1
                        });
                        setTimeout(function () {
                            window.location.href = '<?=view('')?>';
                        }, 1000);
                    } else {
                        notice.msg(data.msg, {
                            icon: 2
                        });
                    }
                },
                error:function(data){
                    notice.msg('服务器错误！', {
                        animateInside: true, icon: 2
                    });
                    return false;
                }
            });
        });
    });
</script>