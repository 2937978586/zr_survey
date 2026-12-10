<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <link rel="stylesheet" href="../public/common/libs/layui/css/layui.css"/>
    <link rel="stylesheet" href="../public/common/module/admin.css?v=318"/>
    <style>
        /* 这段样式只是用于演示 */
        #LAY-component-timeline .layui-card-body{
            padding: 15px;
        }
        .layui-card{
            border-radius:10px;
            opacity: 0.95;
        }
        .imgbj{
            width: auto;
            height: auto;
            top: 0;
            left: 0;
            z-index: -1;
            position: fixed;
            background-size: cover;
        }
    </style>
</head>
<body>
<img class="imgbj" src="../public/install/img/background.svg">

<div class="layui-fluid" id="LAY-component-timeline" style="padding-top:43px">
    <div class="layui-row layui-col-space15">
        <div class="layui-col-md12">
            <div class="layui-card">
                <div class="layui-card-header">更新历程</div>
                <div class="layui-card-body">
                    <li class="layui-timeline-item">
                        <i class="layui-icon layui-timeline-axis">&#xe756;</i>
                        <div class="layui-timeline-content layui-text">
                            <h3 class="layui-timeline-title">无</h3>
                            <p>无</p>
                            <ul>
                                <li>无</li>
                            </ul>
                        </div>
                    </li>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="../public/common/libs/layui/layui.js"></script>
<script type="text/javascript" src="../public/common/js/common.js?v=318"></script>
</body>
</html>