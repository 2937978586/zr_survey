<?php
getView('head');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">网站配置</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-tab layui-tab-brief layadmin-latestData">
                    <div class="layui-tab-content">
                        <div class="layui-form-item">
                            <label class="layui-form-label">网站名称</label>
                            <div class="layui-input-block">
                                <input name="name" placeholder="请输入您的网站名称" value="<?=conf('name')?>" class="layui-input"/>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">网站标题</label>
                            <div class="layui-input-block">
                                <input type="text" name="title" value="<?=conf('title')?>" placeholder="请输入您的网站标题" class="layui-input" />
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">关键词</label>
                            <div class="layui-input-block">
                                <input type="text" name="keywords" value="<?=conf('keywords')?>" placeholder="请输入您的网站关键词" class="layui-input"/>
                            </div>
                        </div>
                        <div class="layui-form-item layui-form-text">
                            <label class="layui-form-label">网站描述</label>
                            <div class="layui-input-block">
                                <textarea class="layui-textarea" name="description" placeholder="请输入您的网站描述"><?=conf('description')?></textarea>
                            </div>
                        </div>
                        <hr>
                        <div class="layui-form-item">
                            <label class="layui-form-label">LOGO图</label>
                            <div class="layui-input-block">
                                <input type="file" id="LogoImg" onchange="fileUpload('LogoImg','logo')" style="display:none;"/>
                                <input type="text" class="layui-input" id="logo" name="img_logo" value="<?=conf('img_logo')?>" placeholder="Logo图片" style="padding-right: 80px;">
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
                            <label class="layui-form-label">ICO图</label>
                            <div class="layui-input-block">
                                <input type="file" id="IcoImg" onchange="fileUpload('IcoImg','ico')" style="display:none;"/>
                                <input type="text" class="layui-input" id="ico" name="img_ico" value="<?=conf('img_ico')?>" placeholder="Ico图片" style="padding-right: 80px;">
                                <a href="javascript:lookImg('ico')" class="layui-btn layui-btn-warm" title="查看图片" style="position: absolute;top: 0;right: 0px; cursor: pointer;">
                                    <i class="layui-icon layui-icon-picture">
                                    </i>
                                </a>
                                <a href="javascript:fileSelect('IcoImg')" class="layui-btn layui-btn-success" title="上传图片" style="position: absolute;top: 0;right: 57px;cursor: pointer;">
                                    <i class="layui-icon layui-icon-upload">
                                    </i>
                                </a>
                            </div>
                        </div>
                        <hr>
                        <div class="layui-form-item">
                            <label class="layui-form-label">注册IP重复</label>
                            <div class="layui-input-block">
                                <select class="layui-input" name="ip_reg">
                                    <option <?php echo conf('ip_reg') == 1 ? 'selected ' : '' ?> value="1">允许</option>
                                    <option <?php echo conf('ip_reg') == 0 ? 'selected ' : '' ?> value="0">禁止</option>
                                </select>
                            </div>
                            <pre>开启禁止注册后，同一IP地址只允许注册一个帐号。</pre>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">登录IP重复</label>
                            <div class="layui-input-block">
                                <select class="layui-input" name="ip_login">
                                    <option <?php echo conf('ip_login') == 1 ? 'selected ' : '' ?> value="1">允许</option>
                                    <option <?php echo conf('ip_login') == 0 ? 'selected ' : '' ?> value="0">禁止</option>
                                </select>
                            </div>
                            <pre>开启禁止登录后，同一IP地址【近一个月内】只允许登录一个帐号。</pre>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">分销商数量</label>
                            <div class="layui-input-block">
                                <input type="text" name="agent_sum" value="<?=conf('agent_sum')?>" placeholder="请输入分销商数量" class="layui-input"/>
                            </div>
                            <pre>限制普通管理员可创建分销商数量，为0表示不限制。</pre>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">PIN码数量</label>
                            <div class="layui-input-block">
                                <input type="text" name="pin_code" value="<?=conf('pin_code')?>" placeholder="请输入PIN码数量" class="layui-input"/>
                            </div>
                            <pre>限制全站可创建PIN码数量，为0表示不限制。</pre>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">PIN码长度</label>
                            <div class="layui-input-block">
                                <input type="text" name="pin_log" value="<?=conf('pin_log')?>" placeholder="请输入PIN码生成长度" class="layui-input"/>
                            </div>
                            <pre>自动生成PIN码的长度</pre>
                        </div>
                    </div>
                    <hr style="width:0px"><hr>
                    <div class="layui-form-item layui-row layui-col-space10 ">
                        <div class="layui-col-md2">
                            <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var laydate = layui.laydate;
        var admin = layui.admin;
        var notice = layui.notice;
        form.on('submit(noticeBtn)', function (data) {
            var ii = notice.msg('修改中...', {
                icon: 4, close: true
            });
            $.post("<?=api('set',['act' => 'config'])?>", data.field, function (data) {
                notice.destroy();
                if(data.code == 0){
                    notice.msg(data.msg, {
                        animateInside: true, icon: 1
                    });
                    setTimeout(function () {
                        location.reload();
                    }, 1000);
                } else {
                    notice.msg(data.msg, {
                        animateInside: true, icon: 2
                    });
                }
            });
            return false;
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
                url: '<?=api("set",["act" => "img"])?>&type='+type,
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