<?php
getView('head');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">添加系统导航</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">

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