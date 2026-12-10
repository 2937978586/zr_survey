<?php
getView('head');
?>
<!-- 正文开始 -->
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">日志列表</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote"><b><?=conf('name')?></b> 共有 <b><?=Db()->count('log',1)?></b> 个运行日志</blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-inline">
                        <select name="type" class="layui-input" style="width: 100%;">
                            <option value="0">综合查询</option>
                            <option value="1">日志ID</option>
                            <option value="2">操作UID</option>
                            <option value="3">IP地址</option>
                            <option value="4">操作地点</option>
                            <option value="5">操作行为</option>
                        </select>
                    </div>
                    <div class="layui-inline">
                        <input type="text" name="content" class="layui-input" placeholder="请输入搜索内容">
                    </div>
                    <div class="layui-inline">
                        <button class="layui-btn icon-btn" lay-filter="TbSearch" lay-submit>
                            <i class="layui-icon">&#xe615;</i>搜索
                        </button>&nbsp;
                        <a onclick="pao()" class="layui-btn layui-btn-danger icon-btn"><i class="layui-icon layui-icon-delete"></i>一键跑路</a>
                    </div>
                </div>
            </form>
            <!-- 数据表格 -->
            <table id="logTable" lay-filter="logTable"></table>
        </div>
    </div>
</div>
<!-- 表格操作列 -->
<script type="text/html" id="TbBar">
    <a class="layui-btn layui-btn-danger layui-btn-xs" lay-event="del"><i class="layui-icon">&#xe640;</i>删除</a>
</script>
<script>
    layui.use(['layer', 'form', 'table', 'util', 'admin', 'xmSelect', 'index', 'notice'], function () {
        var $ = layui.jquery;
        var layer = layui.layer;
        var form = layui.form;
        var table = layui.table;
        var util = layui.util;
        var admin = layui.admin;
        var xmSelect = layui.xmSelect;
        var index = layui.index;
        var notice = layui.notice;
        /* 渲染表格 */
        var insTb = table.render({
            elem: '#logTable',
            method: 'post',
            url: '<?=api("log",["act" => "getList"])?>',
            text: {
                none: '未查询到任何的日志哦ʕ ᵔᴥᵔ ʔ'
            },
            toolbar: ['<p>',
                '<button lay-event="refreShform" class="layui-btn layui-btn-sm layui-btn-normal"><i class="layui-icon layui-icon-refresh"></i>刷新</button>',
                '<button lay-event="del" class="layui-btn layui-btn-sm layui-btn-danger icon-btn"><i class="layui-icon">&#xe640;</i>删除</button>',
                '</p>'].join(''),
            page: true,
            limit: 10,
            cellMinWidth: 100,
            cols: [[
                {
                    type: 'checkbox', fixed: 'left'
                },
                {
                    field: 'id', title: 'ID', width:60 , sort: true
                },
                {
                    field: 'user', title: '操作者', minWidth:90 , sort: true
                },
                {
                    field: 'content', title: '操作行为', width:180 , sort: true
                },
                {
                    field: 'api', title: '请求接口', width:240 , sort: true
                },
                {
                    field: 'device', title: '设备型号', minWidth:150 , sort: true
                },
                {
                    field: 'os', title: '操作系统', minWidth:150 , sort: true
                },
                {
                    field: 'browser', title: '浏览器', minWidth:150 , sort: true
                },
                {
                    field: 'ip', title: 'IP', minWidth:150 , sort: true
                },
                {
                    field: 'city', title: '操作地点', minWidth:150 , sort: true
                },
                {
                    field: 'time', title: '运行时间', minWidth:165 , sort: true
                },
                {
                    field: 'state', title: '状态', sort: true, width: 100
                },
                {
                    title: '快捷操作', toolbar: '#TbBar', align: 'center', minWidth: 200
                }
            ]]
        });

        /* 表格搜索 */
        form.on('submit(TbSearch)', function (data) {
            insTb.reload({
                where: data.field, page: {
                    curr: 1
                }
            });
            return false;
        });

        /* 表格工具条点击事件 */
        table.on('tool(logTable)', function (obj) {
            if (obj.event === 'del') { /* 删除 */
                doDel(obj);
            }
        });

        /* 表格头工具栏点击事件 */
        table.on('toolbar(logTable)', function (obj) {
            if (obj.event === 'refreShform') { // 刷新
                insTb.reload({
                    page:
                        {
                            curr: 1
                        }
                });
            } else if (obj.event === 'del') { // 删除
                var checkRows = table.checkStatus('logTable');
                if (checkRows.data.length === 0) {
                    notice.msg('请选择要删除的数据！', {
                        icon: 2
                    });
                    return;
                }
                var ids = checkRows.data.map(function (d) {
                    return d.id;
                });
                doDel({
                    ids: ids
                });
            }
        });

        /* 删除 */
        function doDel(obj) {
            layer.confirm('确定要删除选中数据吗？', {
                skin: 'layui-layer-admin',
                icon: 3,
                shade: .1
            }, function (i) {
                layer.close(i);
                notice.msg('正在执行中..', {
                    icon: 4, close: true
                });
                $.ajax({
                    type: "POST",
                    url: '<?=api("log",["act" => "del"])?>',
                    data: {
                        id: obj.data ? obj.data.id : '',
                        ids: obj.ids ? obj.ids.join(',') : ''
                    },
                    dataType: "json",
                    success: function(data) {
                        notice.destroy();
                        if (data.code == 0) {
                            notice.msg(data.msg, {
                                icon: 1
                            });
                            setTimeout(function () {
                                location.reload();
                            }, 1000);
                        } else {
                            notice.msg(data.msg, {
                                icon: 2
                            });
                        }
                    },
                    error: function() {
                        notice.destroy();
                        notice.msg("服务器错误！", {
                            icon: 2
                        });
                    }
                });
            });
        }

        /* 一键跑路 */
        window.pao = function() {
            layer.confirm('你确定要跑路吗？', {
                skin: 'layui-layer-admin',
                icon: 3,
                shade: .1
            }, function (i) {
                layer.close(i);
                notice.msg('正在执行中..', {
                    icon: 4, close: true
                });
                $.ajax({
                    type: "POST",
                    url: '<?=api("log",["act" => "pao"])?>',
                    dataType: "json",
                    success: function(data) {
                        notice.destroy();
                        if (data.code == 0) {
                            notice.msg(data.msg, {
                                icon: 1
                            });
                            setTimeout(function () {
                                location.reload();
                            }, 1000);
                        } else {
                            notice.msg(data.msg, {
                                icon: 2
                            });
                        }
                    },
                    error: function() {
                        notice.destroy();
                        notice.msg("服务器错误！", {
                            icon: 2
                        });
                    }
                });
            });
        }

        /* 修改日志状态 */
        form.on('switch(switchTest)', function (obj) {
            if (this.checked) {
                var type = '1';
            } else {
                var type = '0';
            }
            notice.msg('正在执行中..', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: '<?=api("log",["act" => "state"])?>',
                data: {
                    id:obj.value,type:type
                },
                dataType: "json",
                success: function(data) {
                    notice.destroy();
                    if (data.code == 0) {
                        notice.destroy();
                        notice.msg(data.msg, {
                            icon: 1
                        });
                    } else if (data.code == 3) {
                        notice.destroy();
                        notice.msg(data.msg, {
                            icon: 3
                        });
                    } else {
                        notice.destroy();
                        notice.msg(data.msg, {
                            icon: 2
                        });
                    }
                },
                error: function() {
                    notice.destroy();
                    notice.msg("服务器错误！", {
                        icon: 2
                    });
                }
            });
        });

    });
</script>