<?php
getView('head');
?>
<div class="layui-fluid">
    <div class="layui-card">
        <div class="layui-card-header">分销设置</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <fieldset class="layui-elem-field">
                    <legend>提现抽成设置</legend>
                    <div class="layui-field-box">
                        <div class="layui-form-item">
                            <label class="layui-form-label">分销商</label>
                            <div class="layui-input-block">
                                <input name="tx_agent" placeholder="请输入分销商抽成的比例" value="<?=conf('tx_agent')?>" class="layui-input"/>
                            </div>
                            <pre>分销商提现金额 = 业绩总金额 x (1 - 分销商抽成比例) + (团队总金额 x 用户抽成比例) x (1 - 分销商抽成比例)</pre>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">用户</label>
                            <div class="layui-input-block">
                                <input name="tx_user" placeholder="请输入用户抽成的比例" value="<?=conf('tx_user')?>" class="layui-input"/>
                            </div>
                            <pre>分销商提现金额 = 总金额 x （1 - 用户抽成比例）</pre>
                        </div>
                    </div>
                </fieldset>
                <fieldset class="layui-elem-field">
                    <legend>奖励设置</legend>
                    <div class="layui-field-box">
                        <div class="layui-form-item">
                            <label class="layui-form-label">奖励名称</label>
                            <div class="layui-input-block">
                                <input name="jl_name" placeholder="请输入奖励名称" value="<?=conf('jl_name')?>" class="layui-input"/>
                            </div>
                        </div>
                        <div class="layui-form-item">
                            <label class="layui-form-label">对美元比例</label>
                            <div class="layui-input-block">
                                <input type="number" name="jl_dollar" placeholder="请输入对美元比例" value="<?=conf('jl_dollar')?>" class="layui-input" lay-verify="required|number"/>
                            </div>
                        </div>
                    </div>
                </fieldset>
                <hr style="width:0px"><hr>
                <div class="layui-form-item layui-row layui-col-space10 ">
                    <div class="layui-col-md2">
                        <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="noticeBtn">保存配置</button></div>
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
</script>