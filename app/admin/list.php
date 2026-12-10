<?php
getView('head');
?>
<body class="layui-layout-body">
<div class="layui-layout layui-layout-admin">
    <!-- 头部 -->
    <div class="layui-header">
        <div class="layui-logo">
            <img src="<?=conf('img_ico')?>"/>
            <cite>&nbsp;<?=conf('name')?></cite>
        </div>
        <ul class="layui-nav layui-layout-left">
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="flexible" title="侧边伸缩"><i class="layui-icon layui-icon-shrink-right"></i></a>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="refresh" title="刷新"><i class="layui-icon layui-icon-refresh-3"></i></a>
            </li>
        </ul>
        <ul class="layui-nav layui-layout-right">
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="message" title="消息">
                    <i class="layui-icon layui-icon-notice"></i>
                    <span class="layui-badge-dot"></span>
                </a>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="note" title="便签"><i class="layui-icon layui-icon-note"></i></a>
            </li>
            <li class="layui-nav-item layui-hide-xs" lay-unselect>
                <a ew-event="fullScreen" title="全屏"><i class="layui-icon layui-icon-screen-full"></i></a>
            </li>
            <li class="layui-nav-item layui-hide-xs" lay-unselect>
                <a ew-event="lockScreen" title="锁屏"><i class="layui-icon layui-icon-password"></i></a>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a>
                    <img src="<?=conf('img_logo')?>" class="layui-nav-img">
                    <cite><?=userRow('user_name')?></cite>
                </a>
                <dl class="layui-nav-child">
                    <dd lay-unselect>
                        <a ew-href="
                        <?php
                        if (!userRow('agent')) {
                            view('pwd').'/?type=admin';
                        } else {
                            view('pwd').'/?type=agent';
                        }
                        ?>">修改密码</a>
                    </dd>
                    <hr>
                    <dd lay-unselect>
                        <a id="login_out">退出登录</a>
                    </dd>
                </dl>
            </li>
            <li class="layui-nav-item" lay-unselect>
                <a ew-event="theme" title="主题"><i class="layui-icon layui-icon-more-vertical"></i></a>
            </li>
        </ul>
    </div>
    <!-- 侧边栏 -->
    <div class="layui-side">
        <div class="layui-side-scroll">
            <ul class="layui-nav layui-nav-tree arrow2" lay-filter="admin-side-nav" lay-shrink="_all">
                <li class="layui-nav-item">
                    <a lay-href="<?=view('view')?>"><i class="layui-icon layui-icon-home"></i>&emsp;<cite>后台首页</cite></a>
                </li>
                <?php
                if (!userRow('agent')) { # 用户管理
                ?>
                <li class="layui-nav-item">
                    <a lay-href="<?=view('log')?>"><i class="layui-icon layui-icon-time"></i>&emsp;<cite>运行日志</cite></a>
                </li>
                <li class="layui-nav-item">
                    <a lay-href="<?=view('api')?>"><i class="layui-icon layui-icon-ok-circle"></i>&emsp;<cite>接口管理</cite></a>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-username"></i>&emsp;<cite>用户管理</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="<?=view('user-agent')?>">分销商</a></dd>
                        <dd><a lay-href="<?=view('user-pin')?>">PIN码</a></dd>
                        <dd><a lay-href="<?=view('user-list')?>">用户列表</a></dd>
                        <dd><a lay-href="<?=view('user-grade')?>">权限管理</a></dd>
                        <dd><a lay-href="<?=view('user-reg')?>">批量注册</a></dd>
                        <dd><a lay-href="<?=view('user-shua')?>">pollfish刷量</a></dd>
                    </dl>
                </li>
                <li class="layui-nav-item">
                    <a><i class="layui-icon layui-icon-set"></i>&emsp;<cite>系统设置</cite></a>
                    <dl class="layui-nav-child">
                        <dd><a lay-href="<?=view('set-config')?>">网站设置</a></dd>
                        <dd><a lay-href="<?=view('set-news')?>">新闻设置</a></dd>
                        <dd><a lay-href="<?=view('set-agent')?>">分销设置</a></dd>
                    </dl>
                </li>
                <?php
                } else {
                ?>
                    <li class="layui-nav-item">
                        <a lay-href="<?=view('my_user')?>"><i class="layui-icon layui-icon-auz"></i>&emsp;<cite>我的团队</cite></a>
                    </li>
                    <li class="layui-nav-item">
                        <a lay-href="<?=view('user-reg')?>"><i class="layui-icon layui-icon-user"></i>&emsp;<cite>批量注册</cite></a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
    <!-- 主体部分 -->
    <div class="layui-body"></div>
    <!-- 底部 -->
    <div class="layui-footer">
        Copyright © 2023-<?=date("Y")?> <a ew-href="<?=URL?>" target="_blank"><?=conf('name')?></a> · 孜然 (Cumin) · MIT License
        <span class="pull-right"> <?=app('edition')?></span>
    </div>
</div>
<!-- 加载动画 -->
<div class="page-loading">
    <div class="ball-loader">
        <span></span><span></span><span></span><span></span>
    </div>
</div>
<script>
    layui.use(['index', 'notice'], function () {
        var $ = layui.jquery;
        var index = layui.index;
        var notice = layui.notice;
        // 默认加载主页
        index.loadHome({
            menuPath: '<?=view("view")?>',
            menuName: '<i class="layui-icon layui-icon-home"></i>'
        });
        $('#login_out').click(function () {
            var confirmobj = parent.layui.admin.confirm('你确实要注销本次登录？', {
                icon: 3, btn: ['确定','取消']
            }, function(){
                parent.layer.close(confirmobj);
                var ii = layer.load(2, {
                    shade:[0.1,'#fff']
                });
                notice.destroy();
                $.ajax({
                    type: "GET",
                    url: "<?=api('login',['act' => 'logout'])?>",
                    dataType: "json",
                    success: function(data) {
                        layer.close(ii);
                        if (data.code == 0) {
                            notice.msg(data.msg, {
                                animateInside: true, icon: 1
                            });
                            setTimeout(function(){
                                window.location.href = '<?=view("login")?>';
                            },1000);
                        } else {
                            notice.msg(data.msg, {
                                animateInside: true, icon: 2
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
            }, function(){
                parent.layer.close(confirmobj);
            });
        });
    });
</script>
</body>
</html>