<?php
getView('head');
$id = get('id');
!$id ? zrmsg('ID 禁止为空') : '';
$row = Db()->get_row('user','','id = '.$id.' limit 1');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">用户账号</label>
                    <div class="layui-input-block">
                        <input name="user" placeholder="请输入用户账号" value="<?=$row['user']?>" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">用户名称</label>
                    <div class="layui-input-block">
                        <input name="user_name" placeholder="请输入用户名称" value="<?=$row['user_name']?>" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">登陆密码</label>
                    <div class="layui-input-block">
                        <input name="pwd" placeholder="请输入用户密码" value="<?=$row['pwd']?>" class="layui-input"/>
                    </div>
                </div>

                <div class="layui-form-item" pane>
                    <label class="layui-form-label">用户权限</label>
                    <div class="layui-input-block">
                        <?php
                        foreach (Db()->select('grade','','state = "1"') as $res) {
                            $checked = $row['grade'] === $res['id'] ? 'checked' : '';
                            ?>
                            <input type="radio" name="grade" value="<?=$res['id']?>" title="<?=$res['name']?>" <?=$checked?>>
                        <?php } ?>
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">每日限额</label>
                    <div class="layui-input-block">
                        <input name="quota" placeholder="请输入用户每日限额" value="<?=$row['quota']?>" class="layui-input"/>
                    </div>
                </div>
                <hr style="width:0px"><hr>
                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑用户&emsp;</button>
                    </div>
                    <div class="layui-col-md2">
                        <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置表单&emsp;</button>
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
            var user = $("input[name='user']").val();
            var user_name = $("input[name='user_name']").val();
            var pwd = $("input[name='pwd']").val();
            var grade = $("input[name='grade']:checked").val();
            var quota = $("input[name='quota']").val();
            var ii = notice.msg('编辑中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "<?=api('user',['act' => 'edi'])?>",
                data : {
                    id:<?=$id?>,user:user,user_name:user_name,pwd:pwd,grade:grade,quota:quota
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