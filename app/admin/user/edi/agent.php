<?php
getView('head');
$id = get('id');
!$id ? zrmsg('ID 禁止为空') : '';
$row = Db()->get_row('agent','','id = '.$id.' limit 1');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <fieldset class="layui-elem-field">
                    <legend>分销商信息</legend>
                    <div class="layui-field-box">
                        <div class="layui-form-item">
                            <label class="layui-form-label">分销名称</label>
                            <div class="layui-input-block">
                                <input name="name" placeholder="请输入分销名称" class="layui-input" value="<?=$row['user_name']?>"/>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">支持接口</label>
                            <div class="layui-input-block">
                                <?php
                                $api_arr = explode(',',$row['api']);
                                foreach (Db()->select('api','','state = "1"') as $api) {
                                    $checked = in_array($api['id'], $api_arr, true) ? 'checked' : '';
                                    ?>
                                    <div class="layui-col-xs3 margin-bottom-10">
                                        <input type="checkbox" name="api" title="<?=$api['name']?>" value="<?=$api['id']?>" lay-skin="primary" <?=$checked?>>
                                        <div class="layui-unselect layui-form-checkbox" lay-skin="primary">
                                            <span><?=$api['name']?></span>
                                            <i class="layui-icon layui-icon-ok"></i>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </div>

                        <div class="layui-form-item">
                            <label class="layui-form-label">用户数量</label>
                            <div class="layui-input-block">
                                <input type="text" name="reg" placeholder="请输入用户可注册数量" class="layui-input" value="<?=$row['reg']?>" />
                            </div>
                            <pre>可注册用户数量限制：为0表示不限制。</pre>
                        </div>

                        <div class="layui-form-item" pane>
                            <label class="layui-form-label">接口状态</label>
                            <div class="layui-input-block">
                                <input type="radio" name="state" value="1" title="显示" <?=$row['state'] === '1' ? 'checked' : ''?>>
                                <input type="radio" name="state" value="0" title="隐藏" <?=$row['state'] === '0' ? 'checked' : ''?>>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="layui-elem-field">
                    <legend>管理员信息</legend>
                    <div class="layui-field-box">
                        <div class="layui-form-item">
                            <label class="layui-form-label">用户名</label>
                            <div class="layui-input-block">
                                <input type="text" name="user" placeholder="请输入用户名" class="layui-input" value="<?=$row['user']?>"/>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">登陆密码</label>
                            <div class="layui-input-block">
                                <input type="text" name="pwd" placeholder="请输入用户密码" class="layui-input" value="<?=$row['pwd']?>"/>
                            </div>
                        </div>
                    </div>
                </fieldset>

                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑分销商&emsp;</button>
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
            var name = $("input[name='name']").val();
            var api = [];
            $("input:checkbox[name='api']:checked").each(function(i){
                api[i] = $(this).val();
            });
            var reg = $("input[name='reg']").val();
            var user = $("input[name='user']").val();
            var pwd = $("input[name='pwd']").val();
            var state = $("input[name='state']:checked").val();
            var ii = notice.msg('编辑中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "<?=api('agent',['act' => 'edi'])?>",
                data : {
                    id:<?=$id?>,name:name,api:api.join(","),reg:reg,user:user,pwd:pwd,state:state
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