<?php
getView('head');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">批量注册</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-row layui-col-space15">
                    <div class="layui-col-md6">
                        <div class="layui-form-item">
                            <label class="layui-form-label">用户名前缀</label>
                            <div class="layui-input-block">
                                <input name="name" placeholder="请输入用户名前缀" class="layui-input"/>
                            </div>
                        </div>
                    </div>
                    <div class="layui-col-md3">
                        <div class="layui-form-item">
                            <label class="layui-form-label">起始ID</label>
                            <div class="layui-input-block">
                                <input name="kaishi" type="number" placeholder="请输入起初始ID" class="layui-input"/>
                            </div>
                        </div>
                    </div>
                    <div class="layui-col-md3">
                        <div class="layui-form-item">
                            <label class="layui-form-label">结束ID</label>
                            <div class="layui-input-block">
                                <input name="jieshu" type="number" placeholder="请输入结束ID" class="layui-input"/>
                            </div>
                        </div>
                    </div>
                    <pre>将生成【用户名前缀+起始ID】 - 【用户名前缀+结束ID】的用户名， 如用户名前缀为“test”，起始id为1，结束id为10，则生成[test01] - [test10] 10个用户。</pre>
                    <div class="layui-form-item">
                        <label class="layui-form-label">密码</label>
                        <div class="layui-input-block">
                            <input type="text" name="pwd" class="layui-input" placeholder="请输入密码"/>
                        </div>
                    </div>
                    <div class="layui-col-md6">
                        <div class="layui-form-item">
                            <label class="layui-form-label">名称</label>
                            <div class="layui-input-block">
                                <input name="name" placeholder="请输入名称" class="layui-input"/>
                            </div>
                        </div>
                    </div>
                    <div class="layui-col-md6">
                        <div class="layui-form-item">
                            <label class="layui-form-label">PIN码</label>
                            <div class="layui-input-block">
                                <input name="pin" placeholder="请输入PIN码" class="layui-input"/>
                            </div>
                        </div>
                    </div>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                        <div class="layui-col-md2">
                            <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="account">&emsp;添加用户&emsp;</button></div>
                        <div class="layui-col-md2">
                            <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    layui.use(['form','notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var notice = layui.notice;
        form.on('submit(noticeBtn)', function (data) {
            var orderNumber = $("input[name='orderNumber']").val();
            var title = $("input[name='title']").val();
            var keywords = $("input[name='keywords']").val();
            var description = $("textarea[name='description']").val();
            var father_class = $("select[name='father_class']").val();
            var icon = $("input[name='icon']").val();
            var state = $("input[name='state']:checked").val();
            var ii = notice.msg('添加中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "{URL}{run('Site','sortAdd')}",
                data : {
                    orderNumber:orderNumber,title:title,keywords:keywords,description:description,father_class:father_class,icon:icon,state:state
                },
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
                error:function(data){
                    notice.msg('服务器错误！', {
                        animateInside: true, icon: 2
                    });
                    return false;
                }
            });
        });
        $('#formreset').click(function () {
            document.getElementById("formBasForm").reset();
            notice.destroy();
            notice.msg('重置表单成功！', {
                animateInside: true, icon: 1
            });
        });
    });
</script>