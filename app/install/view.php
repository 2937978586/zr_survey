<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"/>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <link rel="shortcut icon" href="<?=URL?>uploads/app/favicon.ico" />
    <title><?=app('name')?> - 安装系统</title>
    <link rel="stylesheet" href="../public/common/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../public/common/module/admin.css?v=318"/>
    <script type="text/javascript" src="../public/common/libs/layui/layui.js"></script>
    <script type="text/javascript" src="../public/common/js/common.js?v=318"></script>
    <style>
        [lay-filter="formStepsStep"] .layui-form-item {
            margin-bottom: 25px;
        }
        .images {
            background-color: #C9BDBB;
            filter: blur(0px);
        }

        /* 用户信息 */
        .user-info-head {
            width: 110px;
            height: 110px;
            line-height: 110px;
            position: relative;
            display: inline-block;
            border: 2px solid #eee;
            border-radius: 50%;
            overflow: hidden;
            cursor: pointer;
            margin: 0 auto;
        }

        .user-info-head:hover:after {
            content: '\e681';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            color: #fff;
            background-color: rgba(0, 0, 0, 0.3);
            font-size: 28px;
            padding-top: 2px;
            font-style: normal;
            font-family: layui-icon;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .user-info-head img {
            width: 110px;
            height: 110px;
        }

        .user-info-list-item {
            position: relative;
            padding-bottom: 8px;
        }

        .user-info-list-item > .layui-icon {
            position: absolute;
        }

        .user-info-list-item > p {
            padding-left: 30px;
        }

        .layui-line-dash {
            border-bottom: 1px dashed #ccc;
            margin: 15px 0;
        }

        /* 基本信息 */
        #userInfoForm .layui-form-item {
            margin-bottom: 25px;
        }

        /* 账号绑定 */
        .user-bd-list-item {
            padding: 14px 60px 14px 10px;
            border-bottom: 1px solid #e8e8e8;
            position: relative;
        }

        .user-bd-list-item .user-bd-list-lable {
            color: #333;
            margin-bottom: 4px;
        }

        .user-bd-list-item .user-bd-list-oper {
            position: absolute;
            top: 50%;
            right: 10px;
            margin-top: -8px;
            cursor: pointer;
        }

        .user-bd-list-item .user-bd-list-img {
            width: 48px;
            height: 48px;
            line-height: 48px;
            position: absolute;
            top: 50%;
            left: 10px;
            margin-top: -24px;
        }

        .user-bd-list-item .user-bd-list-img + .user-bd-list-content {
            margin-left: 68px;
        }
        .image{
            margin:20px 0;padding:0;padding:10px 0;font-weight:400
        }
    </style>
</head>
<body>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body images" style="background-image: url('https://bing.ioliu.cn/v1/rand?h=70');">
            <img style="border-radius:50%;width:50px;height:50px;" src="../uploads/app/logo.png" alt=""/>
            <b id="title" style="color:#fff;font-size: 18px"><?=app('name')?></b>
        </div>
        <div class="layui-card-body layui-form">
            <div class="layui-tab layui-steps layui-steps-readonly" lay-filter="stepsDemoForget"
                 style="max-width: 1000px;">
                <ul class="layui-tab-title">
                    <li class="layui-this">
                        <i class="layui-icon layui-icon-ok">1</i>
                        <span class="layui-steps-title">第一步</span>
                        <span class="layui-steps-content">同意服务协议</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">2</i>
                        <span class="layui-steps-title">第二步</span>
                        <span class="layui-steps-content">检查安装环境</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">3</i>
                        <span class="layui-steps-title">第三步</span>
                        <span class="layui-steps-content">填写数据库信息</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">4</i>
                        <span class="layui-steps-title">第四步</span>
                        <span class="layui-steps-content">创建数据表</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">5</i>
                        <span class="layui-steps-title">第五步</span>
                        <span class="layui-steps-content">填写站点信息</span>
                    </li>
                    <li>
                        <i class="layui-icon layui-icon-ok">6</i>
                        <span class="layui-steps-title">第六步</span>
                        <span class="layui-steps-content">完成安装</span>
                    </li>
                </ul>
                <div class="layui-tab-content">
                    <div class="layui-tab-item layui-show">
                        <form class="layui-form layui-form-pane">
                            <div class="layui-tab layui-tab-brief">
                                <ul class="layui-tab-title">
                                    <li class="layui-this">服务协议</li>
                                    <li>更新记录</li>
                                </ul>
                                <div class="layui-tab-content">
                                    <div class="layui-tab-item layui-show" id="divLoading"><iframe style="width:100%;height:400px;border: 1px solid #fff ;" src="<?=view('agreen')?>"></iframe></div>
                                    <div class="layui-tab-item"><iframe style="width:100%;height:400px;border: 1px solid #fff ;" src="<?=view('update')?>"></iframe></div>
                                </div>
                            </div>
                            <div id="id" class="layui-form-item">
                                <input type="checkbox" name="agreen" id="agreen" value="agreen" lay-skin="primary"  title="我已同意服务协议"/></div>
                            <button class="layui-btn layui-btn-fluid layui-btn-radius"
                                    lay-filter="stepDemoFormSubmit1" lay-submit>开始安装
                            </button>
                        </form>
                    </div>
                    <div class="layui-tab-item text-center" id="divLoading2">
                        <div class="demo-cp-item" style="padding-top:15px;height:100px">
                            <div id="Progress"></div>
                        </div>
                        <div id="loading"></div>
                        <div id="html"></div>
                        <div id="stepButton" style="display: none;margin-top: 20px;">
                            <button data-steps="prev" type="button" align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                            </button>
                            <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="stepDemoFormSubmit2" lay-submit>下一步
                            </button>
                        </div>
                    </div>
                    <div class="layui-tab-item layui-form-pane" id="divLoading3">
                        <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库地址</label>
                                <div class="layui-input-block">
                                    <input type="text" name="hostname" value="<?=dataBase('dbhost')?>" class="layui-input"  placeholder="数据库的地址" autocomplete="off" required/>
                                </div></div>
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库端口</label>
                                <div class="layui-input-block">
                                    <input type="number" name="hostport" value="<?=dataBase('dbport')?>" class="layui-input" placeholder="数据库的端口" autocomplete="off" required/>
                                </div></div>
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库账号</label>
                                <div class="layui-input-block">
                                    <input type="text" name="username" value="<?=dataBase('dbuser')?>" class="layui-input" placeholder="数据库的登录用户名" autocomplete="off" required/>
                                </div></div>
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库密码</label>
                                <div class="layui-input-block">
                                    <input type="password" name="password" value="<?=dataBase('dbpwd')?>" class="layui-input" placeholder="数据库的登录密码" autocomplete="off" required/>
                                </div></div>
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库库名</label>
                                <div class="layui-input-block">
                                    <input type="text" name="database" value="<?=dataBase('dbname')?>" class="layui-input" placeholder="数据库的库名" autocomplete="off" required/>
                                </div></div>
                            <div class="layui-form-item">
                                <label class="layui-form-label">数据库前缀</label>
                                <div class="layui-input-block">
                                    <input type="text" name="dbprefix" value="<?=dataBase('dbprefix')?>" class="layui-input" placeholder="数据库的前缀" autocomplete="off" required/>
                                </div>
                                <pre class="layui-form-required">不会配置的话切勿修改!</pre>
                            </div>

                            <div class="text-center">
                                <button data-steps="prev" type="button" align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                                </button>
                                <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="stepDemoFormSubmit3" lay-submit>下一步
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="layui-tab-item" id="divLoading4">
                        <div class="layui-container">
                            <div id="mysql_old" style="display: none">
                                <div class="layui-row layui-col-space20">
                                    <div class="layui-col-md12">
                                        <blockquote class="layui-elem-quote-info">
                                            系统检测到你已安装过<?=app('name')?>
                                        </blockquote>
                                    </div>
                                    <div class="layui-col-md4">
                                        <button data-steps="prev" type="button" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                                        </button>
                                    </div>
                                    <div class="layui-col-md4">
                                        <button class="layui-btn layui-btn-green layui-btn-fluid layui-btn-radius" lay-filter="jump_install" lay-submit>跳过安装
                                        </button>
                                    </div>
                                    <div class="layui-col-md4">
                                        <button class="layui-btn layui-btn-fluid layui-btn-warm layui-btn-radius" lay-filter="must_install" lay-submit>强制重新安装
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="mysql_new" style="display: none">
                                <div class="layui-row layui-col-space20">
                                    <div class="layui-col-md6">
                                        <button data-steps="prev" type="button" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                                        </button>
                                    </div>
                                    <div class="layui-col-md6">
                                        <button class="layui-btn layui-btn-fluid layui-btn-radius" lay-filter="mysql_install" lay-submit>创建数据表
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="layui-tab-item" id="divLoading5">
                        <form class="layui-form layui-form-pane" id="adminForm" lay-filter="adminForm">
                            <div class="layui-tab layui-tab-brief">
                                <ul class="layui-tab-title">
                                    <li class="layui-this">站长信息</li>
                                    <li>站点配置</li>
                                </ul>
                                <div class="layui-tab-content">
                                    <div class="layui-tab-item layui-show">
                                        <div class="layui-form-item">
                                            <label class="layui-form-label">管理员账号</label>
                                            <div class="layui-input-block">
                                                <input type="text" value="admin" class="layui-input" placeholder="登录后台的账号" lay-required disabled/>
                                            </div>
                                        </div>
                                        <div class="layui-form-item">
                                            <label class="layui-form-label">管理员密码</label>
                                            <div class="layui-input-block">
                                                <input type="text" value="123456" class="layui-input" placeholder="登录后台的密码" autocomplete="off" lay-required disabled/>
                                            </div>
                                        </div>
                                        <hr/><i class="layui-icon layui-icon-tips"></i> 请在后台修改管理员账号密码此页面不可修改！
                                    </div>
                                    <div class="layui-tab-item">
                                        <div class="layui-form-item">
                                            <label class="layui-form-label">站点名称</label>
                                            <div class="layui-input-block">
                                                <input type="text" name="sitename" value="<?=app('name')?>" class="layui-input" placeholder="该站点的名称" lay-required/>
                                            </div>
                                        </div>
                                        <hr/><i class="layui-icon layui-icon-tips"></i> 安装后可登录后台配置更多信息~
                                    </div>
                                </div>
                            </div>
                            <div class="text-center">
                                <button data-steps="prev" type="button" align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius">上一步
                                </button>
                                <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="admin_info" lay-submit>保存信息
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="layui-tab-item text-center" id="divLoading6">
                        <i class="layui-icon layui-icon-ok layui-circle"
                           style="background: #52C41A;color: #fff;font-size:30px;font-weight:bold;padding: 20px;line-height: 80px;"></i>
                        <div style="font-size: 24px;color: #333;margin-top: 30px;">安装成功</div>
                        <div style="font-size: 14px;color: #666;margin-top: 20px;">欢迎使用<?=app('name')?>！</div>
                        <div style="text-align: center;margin: 50px 0 25px 0;">
                            <button align="left" style="width:45%;" class="layui-btn layui-btn-primary layui-btn-fluid layui-btn-radius" lay-filter="index" lay-submit>网站首页
                            </button>
                            <button class="layui-btn layui-btn-radius" align="right" style="width:45%;" lay-filter="loginadmin" lay-submit>登录后台
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    layui.use(['layer', 'steps', 'form', 'admin', 'notice', 'CircleProgress'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var steps = layui.steps;
        var form = layui.form;
        var admin = layui.admin;
        var notice = layui.notice;
        var CircleProgress = layui.CircleProgress;
        form.on('submit(stepDemoFormSubmit1)', function (data) {
            admin.showLoading('#divLoading', 3, '.8');
            admin.btnLoading('[lay-filter="stepDemoFormSubmit1"]');
            setTimeout(function () {
                var chk_value = [];
                $('input[name="agreen"]:checked').each(function () {
                    chk_value.push($(this).val());
                });
                if (chk_value == ""){
                    admin.removeLoading('#divLoading', true, true);
                    admin.btnLoading('[lay-filter="stepDemoFormSubmit1"]', false);
                    notice.msg('请先同意服务协议！', {
                        icon: 3,audio:'1'
                    });
                    layer.tips('请先勾选该选项！', '#id', {
                        tips: [1,'#1890ff']
                    });
                    return false;
                } else {
                    admin.removeLoading('#divLoading', true, true);
                    admin.btnLoading('[lay-filter="stepDemoFormSubmit1"]', false);
                    steps.next('stepsDemoForget');
                    $('#title').html('环境检测');
                    $('#loading').html('<h2 style="padding-top:20px"><b>检测环境中<span id="loginload">.</span></b></h2>');
                    var loadnum = 1;
                    setInterval(function (){
                        let load = '.';
                        if (loadnum == 1) {
                            load = '.';
                            loadnum += 1;
                        } else if (loadnum == 2){
                            load = '..';
                            loadnum += 1;
                        }else{
                            load = '...';
                            loadnum = 1;
                        }
                        $('#loginload').html(load);
                    },300);
                    $.ajax({
                        type: "POST",
                        url: "<?=api('checkEnvironment')?>",
                        dataType: "json",
                        success: function(data) {
                            var ins10 = new CircleProgress('#Progress', {
                                max: 100,
                                value: 0,
                                textFormat: function (value, max) {
                                    return value + '%';
                                }
                            });
                            var html = data.html;
                            var timer10 = setInterval(function () {
                                ins10.value += 1;
                                if (ins10.value == ins10.max) {
                                    if (data.code == 0) {
                                        $('#Progress').addClass('circle-progress-success');
                                        $('#loading').html('');
                                        $('#html').html(html);
                                        $("#stepButton").css('display','inherit');
                                        clearInterval(timer10);
                                        notice.msg(data.msg, {
                                            icon: data.icon,audio:'1'
                                        });
                                    } else {
                                        $('#Progress').addClass('circle-progress-success');
                                        $('#loading').html('');
                                        $('#html').html(html);
                                        clearInterval(timer10);
                                        notice.msg(data.msg, {
                                            icon: 2,audio:'1'
                                        });
                                    }
                                }
                            }, 10);
                        }
                    });
                }
            }, 600);
            return false;
        });

        form.on('submit(stepDemoFormSubmit2)', function (data) {
            admin.removeLoading('#divLoading2', true, true);
            admin.btnLoading('[lay-filter="stepDemoFormSubmit2"]', false);
            $.ajax({
                type: "POST",
                url: "<?=api('checkConfig')?>",
                dataType: "json",
                success: function(data) {
                    if (data.safa === 100) {
                        if (data.code === 1) { /* 配置了数据库文件 */
                            steps.next('stepsDemoForget');
                            steps.next('stepsDemoForget');
                            $('#mysql_new').css('display','inherit');
                            $('#mysql_old').css('display','none');
                            $('#title').html('创建数据表');
                            notice.msg(data.msg, {
                                icon: 3,audio:'1'
                            });
                        } else if (data.code === 2) { /* 已配置数据库表 */
                            steps.next('stepsDemoForget');
                            steps.next('stepsDemoForget');
                            $('#mysql_new').css('display','none');
                            $('#mysql_old').css('display','inherit');
                            $('#title').html('创建数据表');
                            notice.msg(data.msg, {
                                icon: 3,audio:'1'
                            });
                        } else if (data.code === 3) {
                            steps.next('stepsDemoForget');
                            steps.next('stepsDemoForget');
                            steps.next('stepsDemoForget');
                            steps.next('stepsDemoForget');
                            $('#title').html('完成安装');
                            notice.msg(data.msg, {
                                icon: 1,audio:'1'
                            });
                        } else {
                            steps.next('stepsDemoForget');
                            $('#title').html('填写数据库信息');
                            notice.msg(data.msg, {
                                icon: 3,audio:'1'
                            });
                        }
                    } else if (data.safa >= 90) {
                        layer.confirm('确定要继续安装吗？目前该环境并不完全符合程序运行！', {
                            skin: 'layui-layer-admin',
                            icon: 3,
                            shade: .1
                        }, function (i) {
                            layer.close(i);
                            if (data.code === 1) { /* 配置了数据库文件 */
                                steps.next('stepsDemoForget');
                                steps.next('stepsDemoForget');
                                $('#mysql_new').css('display','inherit');
                                $('#mysql_old').css('display','none');
                                $('#title').html('创建数据表');
                                notice.msg(data.msg, {
                                    icon: 3,audio:'1'
                                });
                            } else if (data.code === 2) { /* 已配置数据库表 */
                                steps.next('stepsDemoForget');
                                steps.next('stepsDemoForget');
                                $('#mysql_new').css('display','none');
                                $('#mysql_old').css('display','inherit');
                                $('#title').html('创建数据表');
                                notice.msg(data.msg, {
                                    icon: 3,audio:'1'
                                });
                            } else {
                                steps.next('stepsDemoForget');
                                $('#title').html('填写数据库信息');
                                notice.msg(data.msg, {
                                    icon: 3,audio:'1'
                                });
                            }
                        });
                    } else {
                        notice.msg('该环境不符合安装条件！', {
                            icon: 2,audio:'1'
                        });
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2, audio:'1'
                    });
                }
            });
        });

        form.on('submit(stepDemoFormSubmit3)', function (data) {
            admin.showLoading('#divLoading3', 3, '.8');
            admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]');
            var data = data.field;
            if(data.hostname == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库地址！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            if(data.hostport == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库端口！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            if(data.username == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库用户名！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            if(data.password == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库密码！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            if(data.database == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库库名！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            if(data.dbprefix == ''){
                admin.removeLoading('#divLoading3', true, true);
                admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                notice.msg('请填写数据库前缀！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            $.ajax({
                type: "POST",
                url: "<?=api('checkDb')?>",
                data : data,
                dataType: "json",
                success: function(data) {
                    admin.removeLoading('#divLoading3', true, true);
                    admin.btnLoading('[lay-filter="stepDemoFormSubmit3"]', false);
                    if (data.code == 0) {
                        steps.next('stepsDemoForget');
                        notice.msg(data.msg, {
                            icon: 1,audio:'1'
                        });
                        $('#title').html('创建数据表');
                        if(data.type == 1){
                            $('#mysql_new').css('display','inherit');
                            $('#mysql_old').css('display','none');
                        }else{
                            $('#mysql_new').css('display','none');
                            $('#mysql_old').css('display','inherit');
                        }
                    } else {
                        notice.msg(data.msg, {
                            icon: 2,audio:'1'
                        });
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2, audio:'1'
                    });
                }
            });
            return false;
        });

        form.on('submit(jump_install)', function (data) {
            admin.showLoading('#divLoading4', 3, '.8');
            admin.btnLoading('[lay-filter="jump_install"]');
            steps.next('stepsDemoForget');
            steps.next('stepsDemoForget');
            $('#title').html('完成安装');
            admin.removeLoading('#divLoading4', true, true);
            admin.btnLoading('[lay-filter="jump_install"]', false);
            $.ajax({
                type: "GET",
                url: "<?=api('putLock')?>",
                dataType: "json",
                success: function(data) {
                    if (data.code == 0) {
                        notice.msg(data.msg, {
                            icon: 1,audio:'1'
                        });
                    } else {
                        notice.msg(data.msg, {
                            icon: 2,audio:'1'
                        });
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2, audio:'1'
                    });
                }
            });

        });

        form.on('submit(must_install)', function (data) {
            layer.confirm('全新安装将会清空所有数据，是否继续？', {
                btn: ['是','否'],
                skin: 'layui-layer-admin',
                icon: 3,
                closeBtn:0,
                shade: .1
            }, function (i) {
                layer.close(i);
                admin.showLoading('#divLoading4', 3, '.8');
                admin.btnLoading('[lay-filter="must_install"]');
                $.ajax({
                    type: "POST",
                    url: "<?=api('importSQL')?>",
                    dataType: "json",
                    success: function(data) {
                        if (data.code == 0) {
                            admin.removeLoading('#divLoading4', true, true);
                            admin.btnLoading('[lay-filter="must_install"]', false);
                            steps.next('stepsDemoForget');
                            notice.msg(data.msg, {
                                icon: 1,audio:'1'
                            });
                            $('#title').html('填写管理员信息');
                        } else {
                            admin.removeLoading('#divLoading4', true, true);
                            admin.btnLoading('[lay-filter="must_install"]', false);
                            notice.msg(data.msg, {
                                icon: 2,audio:'1'
                            });
                            $('[lay-filter="must_install"]').html('点击重试');
                        }
                    },
                    error: function() {
                        notice.destroy();
                        notice.msg("服务器错误！", {
                            icon: 2, audio:'1'
                        });
                    }
                });
            });
            return false;
        });

        form.on('submit(mysql_install)', function (data) {
            admin.showLoading('#divLoading4', 3, '.8');
            admin.btnLoading('[lay-filter="mysql_install"]');
            $.ajax({
                type: "POST",
                url: "<?=api('importSQL')?>",
                dataType: "json",
                success: function(data) {
                    if (data.code == 0) {
                        admin.removeLoading('#divLoading4', true, true);
                        admin.btnLoading('[lay-filter="mysql_install"]', false);
                        steps.next('stepsDemoForget');
                        notice.msg(data.msg, {
                            icon: 1,audio:'1'
                        });
                        $('#title').html('填写管理员信息');
                    } else {
                        admin.removeLoading('#divLoading4', true, true);
                        admin.btnLoading('[lay-filter="mysql_install"]', false);
                        notice.msg(data.msg, {
                            icon: 2,audio:'1'
                        });
                        $('[lay-filter="mysql_install"]').html('点击重试');
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2, audio:'1'
                    });
                }
            });
            return false;
        });

        form.on('submit(admin_info)', function (data) {
            admin.showLoading('#divLoading5', 3, '.8');
            admin.btnLoading('[lay-filter="admin_info"]');
            var data = data.field;
            if(data.sitename==''){
                admin.removeLoading('#divLoading5', true, true);
                admin.btnLoading('[lay-filter="admin_info"]', false);
                notice.msg('请填写站点名称！', {
                    icon: 3,audio:'1'
                });
                return false;
            }
            $.ajax({
                type: "POST",
                url: "<?=api('admin')?>",
                data : data,
                dataType: "json",
                success: function(data) {
                    if (data.code == 0) {
                        admin.removeLoading('#divLoading5', true, true);
                        admin.btnLoading('[lay-filter="admin_info"]', false);
                        steps.next('stepsDemoForget');
                        notice.msg(data.msg, {
                            icon: 1,audio:'1'
                        });
                        $('#title').html('完成安装');
                        $.ajax({
                            type: "POST",
                            url: "<?=api('putLock')?>",
                            dataType: "json",
                            success: function(data) {
                                if (data.code == 0) {
                                    notice.msg(data.msg, {
                                        icon: 1,audio:'1'
                                    });
                                } else {
                                    notice.msg(data.msg, {
                                        icon: 2,audio:'1'
                                    });
                                }
                            }
                        });
                    } else {
                        admin.removeLoading('#divLoading5', true, true);
                        admin.btnLoading('[lay-filter="admin_info"]', false);
                        notice.msg(data.msg, {
                            icon: 2,audio:'1'
                        });
                        $('[lay-filter="admin_info"]').html('点击重试');
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2, audio:'1'
                    });
                }
            });
            return false;
        });

        form.on('submit(index)', function (data) {
            admin.showLoading('#divLoading6', 3, '.8');
            admin.btnLoading('[lay-filter="index"]');
            window.open("/");
            return false;
        });

        form.on('submit(loginadmin)', function (data) {
            admin.showLoading('#divLoading6', 3, '.8');
            admin.btnLoading('[lay-filter="index"]');
            window.open("/admin.html");
            return false;
        });
    });
</script>
</body>
</html>