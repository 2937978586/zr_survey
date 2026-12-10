<?php
getView('head');
$type = get('type');
?>
<div class="layui-fluid">
    <div class="layui-card" id="loading">
        <div class="layui-card-header">名称密码修改</div>
        <div class="layui-card-body">
            <form class="layui-form layui-form-pane" id="formBasForm" lay-filter="formBasForm">
                <div class="layui-form-item">
                    <label class="layui-form-label">用户名称</label>
                    <div class="layui-input-block">
                        <input type="text" name="user_name" value="<?=userRow('user_name')?>" class="layui-input" /></div>
                </div>

                <div class="layui-form-item">
                    <label class="layui-form-label">旧密码</i></label>
                    <div class="layui-input-block">
                        <input type="text" name="oldpwd" class="layui-input" placeholder="旧密码"/>
                    </div>
                    <br/>

                    <div class="layui-form-item">
                        <label class="layui-form-label">
                            <i class="layui-icon layui-icon-password"></i>
                        </label>
                        <div class="layui-input-block">
                            <input type="text" name="newpwd" class="layui-input" placeholder="新密码，最少六位" id="newpwd" onfocus=" passwordClear()" onblur="pwdComplex(),passwordValidate()" onkeyup="pwdComplex()"/>
                        </div>
                        <br/>

                        <div class="layui-form-item">
                            <label class="layui-form-label">重输密码</label>
                            <div class="layui-input-block">
                                <input type="text" name="newpwd2" class="layui-input" placeholder="请重新输入新密码"/>
                            </div>
                        </div>

                        <div class="layui-progress layui-progress-big" lay-filter="demo" lay-showPercent="true">
                                <span class="cinnerprogress" id="innerprogress" lay-percent="0%"></span>
                        </div>
                        <br>

                        <div class="layui-form-item layui-row layui-col-space10 ">
                            <div class="layui-col-md2">
                                <button type="button" class="layui-btn layui-btn-fluid" lay-submit lay-filter="account">&emsp;提交&emsp;</button></div>
                            <div class="layui-col-md2">
                                <button type="reset" id="formreset" class="layui-btn layui-btn-primary layui-btn-fluid">&emsp;重置&emsp;</button></div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<script type="text/javascript">
    layui.use(['form', 'element', 'jquery', 'admin', 'laydate', 'notice', 'element'], function () {
        var form = layui.form;
        var $ = layui.jquery;
        var laydate = layui.laydate;
        var admin = layui.admin;
        var notice = layui.notice;
        var element = layui.element;
        form.on('submit(account)', function (data) {
            var ii = notice.msg('修改中...', {
                icon: 4, close: true
            });
            $.post("<?=api('login',['act' => 'account','type' => $type])?>", data.field, function (data) {
                notice.destroy();
                if(data.code == 0){
                    notice.msg(data.msg, {
                        animateInside: true, icon: 1
                    });
                    top.location.replace(location.href = '<?=view("login")?>');
                } else {
                    notice.msg(data.msg, {
                        animateInside: true, icon: 2
                    });
                }
            });
            return false;
        });
        $('#formreset').click(function () {
            document.getElementById("formBasForm").reset();
            notice.msg('重置表单成功！', {icon: 1});
        });

        window.pwdComplex = function() //用于判断密码强度的
        {
            var pwdobj=document.getElementById("newpwd"); //获取密码输入框对象
            var pwdprogress=document.getElementById("innerprogress"); //获取span标签对象
            var regxs = new Array();//定义一个数组用于存放不同的正则表达式
            regxs[0]=/[^a-zA-Z0-9_]/g;
            regxs[1]=/[a-z]/g;
            regxs[2]=/[0-9]/g;
            regxs[3]=/[A-Z]/g;
            var val = pwdobj.value;//获取用户输入的密码
            var len = val.length;//获取用户输入的密码长度
            var sec = 0; //定义一个变量用于存放密码强度
            if (len >= 6) //用于判断用户输入的密码强度
            { // 至少六个字符
                for (var i = 0; i < regxs.length; i++) //遍历所有正则表达式，检测用户输入的密码符合哪些正则表达式，如果符合则强度+1
                {
                    if (val.match(regxs[i]))
                    {
                        sec++;
                    }
                }
            }

            if(sec==0) //通过不同的密码强度调用不同的样式
            {
                pwdprogress.setAttribute("class","layui-progress-bar");
                element.progress('demo', '0%');
            }
            else if(sec==1)
            {
                pwdprogress.setAttribute("class","layui-progress-bar layui-bg-red");
                element.progress('demo', '10%');
            }
            else if(sec==2)
            {
                pwdprogress.setAttribute("class","layui-progress-bar layui-bg-orange");
                element.progress('demo', '40%');
            }
            else if(sec==3)
            {
                pwdprogress.setAttribute("class","layui-progress-bar layui-bg-blue");
                element.progress('demo', '70%');
            }
            else if(sec==4)
            {
                pwdprogress.setAttribute("class","layui-progress-bar");
                element.progress('demo', '100%');
            }
        }
    });
</script>
