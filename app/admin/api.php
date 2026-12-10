<?php
getView('head');
?>
<style>
    /** 项目列表样式 */
    .project-list-item {
        background-color: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 4px;
        cursor: pointer;
        transition: all .2s;
    }

    .project-list-item:hover {
        box-shadow: 0 2px 10px rgba(0, 0, 0, .15);
    }

    .project-list-item .project-list-item-cover {
        width: 100%;
        height: 220px;
        display: block;
        border-top-left-radius: 4px;
        border-top-right-radius: 4px;
    }

    .project-list-item-body {
        padding: 20px;
    }

    .project-list-item .project-list-item-body > h2 {
        font-size: 18px;
        color: #333;
        margin-bottom: 12px;
    }

    .project-list-item .project-list-item-text {
        height: 44px;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .project-list-item .project-list-item-desc {
        position: relative;
    }

    .project-list-item .project-list-item-desc .time {
        color: #999;
        font-size: 12px;
    }

    .project-list-item .project-list-item-desc .ew-head-list {
        position: absolute;
        right: 0;
        top: 0;
    }

    .ew-head-list .ew-head-list-item {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 1px solid #fff;
        margin-left: -10px;
    }

    .ew-head-list .ew-head-list-item:first-child {
        margin-left: 0;
    }

    /** // 项目列表样式结束 */

    /** 应用列表样式 */
    .application-list-item {
        background-color: #fff;
        border: 1px solid #e8e8e8;
        border-radius: 4px;
        cursor: pointer;
        transition: all .2s;
    }

    .application-list-item:hover {
        box-shadow: 0 2px 10px rgba(0, 0, 0, .15);
    }

    .application-list-item .application-list-item-header {
        padding: 16px 12px 0 12px;
    }

    .application-list-item .application-list-item-header .head {
        width: 25px;
        height: 25px;
        border-radius: 50%;
        margin-right: 10px;
    }

    .application-list-item .application-list-item-header > h2 {
        color: #333;
        font-size: 18px;
        display: inline-block;
    }

    .application-list-item .application-list-item-body {
        padding: 12px 12px 12px 50px;
        font-size: 0;
    }

    .application-list-item .application-list-item-body .text-num-item {
        display: inline-block;
        width: 50%;
        font-size: 26px;
        color: #666;
    }

    .application-list-item .application-list-item-body .text-num-item .text-num-item-title {
        font-size: 12px;
        color: #999;
        margin-bottom: 10px;
    }

    .application-list-item .application-list-item-body .text-num-item small {
        font-size: 16px;
    }

    .application-list-item .application-list-item-tool {
        font-size: 0;
        background-color: #FAFAFA;
        border-top: 1px solid #e8e8e8;
        padding: 10px 0 5px 0;
        border-bottom-left-radius: 4px;
        border-bottom-right-radius: 4px;
    }

    .application-list-item .application-list-item-tool .application-list-item-tool-item {
        display: inline-block;
        width: 25%;
        font-size: 18px;
        text-align: center;
        color: #999;
        border-right: 1px solid #e8e8e8;
        box-sizing: border-box;
        cursor: pointer;
    }

    .application-list-item .application-list-item-tool .application-list-item-tool-item:last-child {
        border-right: none;
    }

    /** // 应用列表样式结束 */

    /** 文章列表样式 */
    .article-list-item {
        border-bottom: 1px solid #e8e8e8;
        margin-top: 16px;
        position: relative;
    }

    .article-list-item > h2 {
        font-size: 18px;
        color: #333;
        margin-bottom: 12px;
    }

    .article-list-item > .layui-badge-rim {
        position: absolute;
        right: 0;
        top: 0;
    }

    .article-list-item .layui-badge-list .layui-badge {
        padding-top: 0;
        padding-bottom: 0;
    }

    .article-list-item .article-list-item-text {
        margin-bottom: 12px;
    }

    .article-list-item .article-list-item-desc {
        margin-bottom: 12px;
    }

    .article-list-item .article-list-item-desc .head {
        width: 20px;
        height: 20px;
        border-radius: 50%;
    }

    .article-list-item .article-list-item-desc > * {
        vertical-align: middle;
    }

    .article-list-item .article-list-item-tool {
        color: #666;
        margin-bottom: 5px;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item {
        border-right: 1px solid #e8e8e8;
        padding: 0 15px;
        cursor: pointer;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item:first-child {
        padding-left: 0;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item:last-child {
        border-right: none;
        padding-right: 0;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item > * {
        vertical-align: middle;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item.star-active {
        color: #01AAED;
    }

    .article-list-item .article-list-item-tool .article-list-item-tool-item.star-active .layui-icon-rate:before {
        content: "\e67a";
    }

    /** // 文章列表样式结束 */
</style>
<!-- 正文开始 -->
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">接口设置</div>
        <div class="layui-card-body">
            <!-- 表格工具栏 -->
            <blockquote class="layui-elem-quote">
                <b>请勿随意新增或修改接口配置，可能引发不可预料的错误。</b><br /> 1
                快捷入口：<br />
                Pollfish：<?=URL?>pollfish<br />
                Bitlabs：<?=URL?>bitlabs
            </blockquote>
            <form class="layui-form toolbar">
                <div class="layui-form-item">
                    <div class="layui-row layui-col-space15">
                        <?php
                        foreach (Db()->select('api') as $row) {
                            ?>
                            <div class="layui-col-md3 ew-datagrid-item" data-index="0" data-number="1">
                                <div class="application-list-item">
                                    <div class="application-list-item-header">
                                        <img class="head" src="<?=$row['logo']?>">
                                        <h2 lay-tips="ID:<?=$row['id']?>"><?=$row['name']?></h2>
                                    </div>
                                    <div class="application-list-item-body">
                                        <div class="text-num-item">
                                            <div class="text-num-item-title">业务量</div>
                                            <div class="text-num-item-text"> 0
                                            </div>
                                        </div>
                                        <div class="text-num-item">
                                            <div class="text-num-item-title">收益</div>
                                            <div class="text-num-item-text">0</div>
                                        </div>
                                    </div>
                                    <div class="application-list-item-tool">
                                    <span class="application-list-item-tool-item">
                                        <i class="layui-icon layui-icon-edit" lay-tips="编辑" onclick="edi('<?=$row['id']?>')"></i>
                                    </span>
                                        <span class="application-list-item-tool-item">
                                        <?=$row['state'] === '1' ? '<h3 style="color: #00B83F">显示</h3>' : '<h3 style="color: red">隐藏</h3>'?>
                                    </span>
                                        <span class="application-list-item-tool-item"></span>
                                        <span class="application-list-item-tool-item">
                                        <i class="layui-icon layui-icon-delete" lay-tips="删除" onclick="del('<?=$row['id']?>')"></i>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        <?php  } ?>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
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
        window.del = function(id) {
            var confirmobj = parent.layui.admin.confirm('你确实要删除这个接口吗？', {
                icon: 3, btn: ['确定','取消']
            }, function(){
                parent.layer.close(confirmobj);
                admin.btnLoading('[lay-filter="del'+id+'"]', ' 删除中');
                var ii = layer.load(2, {shade:[0.1,'#fff']});
                notice.destroy();
                $.ajax({
                    type : 'GET',
                    url : '<?=api("api",["act" => "del"])?>&id='+id,
                    dataType : 'json',
                    success : function(data) {
                        layer.close(ii);
                        admin.btnLoading('[lay-filter="del'+id+'"]', false);
                        if (data.code == 0) {
                            notice.msg(data.msg, {animateInside: true, icon: 1});
                            setTimeout(function(){
                                window.location.reload();
                            },1000);
                        } else {
                            notice.msg(data.msg, {animateInside: true, icon: 2});
                        }
                    },
                    error:function(data){
                        notice.msg('服务器错误！', {animateInside: true, icon: 2});
                        return false;
                    }
                });
            }, function(){
                parent.layer.close(confirmobj);
            });
        };
        window.edi = function(id) {
            parent.layui.admin.open({
                type: 2,
                shade: 0,
                maxmin: true,
                resize: true,
                area: ['640px', '560px'],
                title: '编辑接口 - ID '+id,
                content: '<?=view("set-edi-api")?>/?id='+id,
                success: function (layero) {
                    $(layero).attr('minleft', '250px');
                }
            });
        };
    });
</script>