<?php
getView('head');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-form-item">
                    <div class="layui-col-xs10">
                        <label class="layui-form-label">Pin码</label>
                        <div class="layui-input-block">
                            <input type="text" class="layui-input" name="pin" id="pin" placeholder="请输入Pin码 [必填]">
                        </div>
                    </div>
                    <div class="layui-col-xs2">
                        <a id="make" class="layui-btn layui-btn-success" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                            自动生成
                        </a>
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">所属分销商</label>
                    <div class="layui-input-block">
                        <select class="layui-input" name="uid">
                            <?php
                            foreach (Db()->select('agent','','state = "1"') as $row) {
                            ?>
                                <option value="<?=$row['id']?>"><?=$row['name']?></option>
                            <?php } ?>
                        </select>
                    </div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">可用次数</label>
                    <div class="layui-input-block">
                        <input name="can_use" placeholder="请输入可用次数" class="layui-input"/>
                    </div>
                    <pre>为0表示不限制可用次数。</pre>
                </div>

                <div class="layui-form-item" pane>
                    <label class="layui-form-label">状态</label>
                    <div class="layui-input-block">
                        <input type="radio" name="state" value="1" title="显示" checked>
                        <input type="radio" name="state" value="0" title="隐藏">
                    </div>
                </div>

                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;添加Pin码&emsp;</button>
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
        $('#make').click(function() {
            var ii = notice.msg('正在生成中..', {
                icon: 4, close: true
            });
            $.ajax({
                type: "GET",
                dataType: "json",
                url: '<?=api("pin",["act" => "make"])?>',
                success: function(data) {
                    notice.destroy();
                    if (data.code == 0) {
                        notice.msg(data.msg, {
                            icon: 1
                        });
                        $("#pin").val(data["pin"]);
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
        form.on('submit(noticeBtn)', function (data) {
            var pin = $("input[name='pin']").val();
            var uid = $("select[name='uid']").val();
            var can_use = $("input[name='can_use']").val();
            var state = $("input[name='state']:checked").val();
            var ii = notice.msg('添加中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "<?=api('pin',['act' => 'add'])?>",
                data : {
                    pin:pin,uid:uid,can_use:can_use,state:state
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