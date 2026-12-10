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
</head>
<body class="layui-layout-body">
<div class="layui-layout layui-layout-admin">
    <!-- 头部 -->
    <div class="layui-header">
        <div class="layui-logo">
            <img src="../uploads/app/favicon.ico"/>
            <cite><?=app('name')?>安装系统</cite>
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
                    <img src="https://q2.qlogo.cn/headimg_dl?dst_uin=2937978586&spec=100" class="layui-nav-img">
                    <cite>更多</cite>
                </a>
                <dl class="layui-nav-child">
                    <dd lay-unselect>
                        <a href="/?z=install"><i class="layui-icon layui-icon-refresh"></i>&emsp;<cite>刷新页面</cite></a>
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
                    <a lay-href="<?=view('view')?>"><i class="layui-icon layui-icon-home"></i>&emsp;<cite>安装页面</cite></a>
                </li>
                <li class="layui-nav-item">
                    <a href="/?z=install"><i class="layui-icon layui-icon-download-circle"></i>&emsp;<cite>刷新页面</cite></a>
                </li>
            </ul>
        </div>
    </div>
    <!-- 主体部分 -->
    <div class="layui-body"></div>
    <!-- 底部 -->
    <div class="layui-footer">
        Copyright © 2023-<?=date("Y")?> <a href="<?=app('homepage')?>" target="_blank"><?=app('name')?></a> · 孜然 (Cumin) · MIT License
        <span class="pull-right"> <?=app('edition')?></span>
    </div>
</div>
<script>
    layui.use(['index'], function () {
        var $ = layui.jquery;
        var index = layui.index;
        // 默认加载主页
        index.loadHome({
            menuPath: '<?=view('view')?>',
            menuName: '<i class="layui-icon layui-icon-home"></i>'
        });
    });
</script>
</body>
</html>