<?php
getView('head');
$id = get('id');
!$id ? zrmsg('ID 禁止为空') : '';
$row = Db()->get_row('api','','id = '.$id.' limit 1');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">添加接口</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">接口LOGO</label>
                    <div class="layui-input-block">
                        <input type="file" id="LogoImg" onchange="fileUpload('LogoImg','logo')" style="display:none;"/>
                        <input type="text" class="layui-input" id="logo" name="logo" placeholder="Logo图片" value="<?=$row['logo']?>" style="padding-right: 80px;">
                        <a href="javascript:lookImg('logo')" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                            <i class="layui-icon layui-icon-picture">
                            </i>
                        </a>
                        <a href="javascript:fileSelect('LogoImg')" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                            <i class="layui-icon layui-icon-upload">
                            </i>
                        </a>
                    </div>
                </div>
                <div class="layui-form-item">
                    <label class="layui-form-label">接口名称</label>
                    <div class="layui-input-block">
                        <input name="name" placeholder="请输入您的接口名称" value="<?=$row['name']?>" class="layui-input"/>
                    </div>
                </div>
                <div class="layui-form-item" pane>
                    <label class="layui-form-label">接口状态</label>
                    <div class="layui-input-block">
                        <input type="radio" name="state" value="1" title="显示" <?=$row['state']==1?'checked':''?>>
                        <input type="radio" name="state" value="0" title="隐藏" <?=$row['state']==0?'checked':''?>>
                    </div>
                </div>
                <fieldset class="layui-elem-field">
                    <legend>接口配置</legend>
                    <div class="layui-field-box">
                        <table class="layui-table">
                            <?php
                            for ($i=1; $i<=5; $i++) {
                                ?>
                                <tbody>
                                <tr>
                                    <td>
                                        <input type="text" class="layui-input" name="a<?=$i?>" value="<?=$row['a'.$i]?>" placeholder="请输入名称">
                                    </td>
                                    <td>
                                        <input type="text" class="layui-input" name="b<?=$i?>" value="<?=$row['b'.$i]?>" placeholder="请输入值">
                                    </td>
                                </tr>
                                </tbody>
                            <?php } ?>
                        </table>
                    </div>
                </fieldset>
                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">&emsp;编辑接口&emsp;</button>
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
            var logo = $("input[name='logo']").val();
            var name = $("input[name='name']").val();
            <?php
            for ($i=1; $i<=5; $i++) {
            ?>
            var a<?=$i?> = $("input[name='a<?=$i?>']").val();
            var b<?=$i?> = $("input[name='b<?=$i?>']").val();
            <?php } ?>
            var state = $("input[name='state']:checked").val();
            var ii = notice.msg('编辑中...', {
                icon: 4, close: true
            });
            $.ajax({
                type: "POST",
                url: "<?=api('api',['act' => 'edi'])?>",
                data : {
                    id:<?=get('id')?>,logo:logo,name:name,
                    <?php
                    for ($i=1; $i<=5; $i++) {
                    ?>
                    a<?=$i?>:a<?=$i?>,b<?=$i?>:b<?=$i?>,
                    <?php } ?>
                    state:state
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
    /* 查看图片 */
    function lookImg(id)
    {
        layui.use(['notice'], function(){
            var notice = layui.notice;
            var shopimg = $('#'+id).val();
            if(shopimg == '') {
                notice.msg('请先上传图片，才能预览！', {
                    icon: 2
                });
                return;
            }
            if(shopimg.indexOf('http') == -1)shopimg = '../'+shopimg;
            layer.open({
                type: 1,
                area: ['360px', '400px'],
                title: false,
                btn:false,
                shade: 0.3,
                anim: 1,
                shadeClose: true,
                content: '<center><img width="300px" src="'+shopimg+'"></center>'
            });
        });
    }
    /* 上传图片 */
    function fileSelect(id)
    {
        $('#'+id).trigger("click");
    }
    function fileUpload(id,type)
    {
        layui.use(['notice'], function(){
            var notice = layui.notice;
            var fileObj = $('#'+id)[0].files[0];
            if (typeof (fileObj) == "undefined" || fileObj.size <= 0) {
                return;
            }
            var formData = new FormData();
            formData.append("file",fileObj);
            var ii = layer.load(2, {
                shade:[0.1,'#fff']
            });
            $.ajax({
                url: '<?=api('api',['act' => 'img'])?>&type='+type,
                data: formData,
                type: "POST",
                dataType: "json",
                cache: false,
                processData: false,
                contentType: false,
                success: function (data) {
                    layer.close(ii);
                    if(data.code == 0){
                        notice.msg('图片上传成功！', {
                            icon: 1
                        });
                        $('#'+type).val(data.url);
                    }else{
                        notice.msg(data.msg, {
                            animateInside: true, icon: 2
                        });
                    }
                },
                error:function(data){
                    notice.msg('服务器错误！', {
                        icon: 2
                    });
                    return false;
                }
            })
        });
    }
</script>