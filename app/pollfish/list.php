<?php
$row = Db()->get_row('api','','id = 1');
$row['state'] === '0' ? zrmsg('禁止访问接口') : null;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$row['name']?></title>
    <style>
        * { margin: 0; padding: 0;}
        html,body { height: 100%;}
        iframe { border: 0; width: 100%; height: 100%;}
    </style>

    <link rel="stylesheet" href="<?=URL?>public/common/libs/layui/css/layui.css">
    <style>
        html, body { height: 100%; position: relative;}
        #btn-open { position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); height: 80px; width: 300px; display: none;}
    </style>

</head>
<body>

<button type="button" id="btn-open" class="layui-btn layui-btn-primary">开启调查面板</button>


<script src="https://cdn.bootcdn.net/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script type="text/javascript" charset="utf-8">
    var user_id = "10000";
    var pollfishConfig = {
        api_key: "<?=$row['b1']?>",
        user_id: user_id,
        debug: <?=$row['b2']?> == "1" ? true : false,
        offerwall: true,
        request_uuid: user_id,
        indicator_position: "TOP_LEFT",
        ready: customReady,
        surveyNotAvailable: customSurveyNotAvailable,
        userNotEligibleCallback: customUserNotEligible,
    };

    function customReady(){
        console.log("初始化成功");
        Pollfish.showFullSurvey();
        $("#btn-open").show().click(function() {
            Pollfish.showFullSurvey();
        })
    }
    function customSurveyNotAvailable() {
        alert("survey not available")
        console.log("survey not available")
    }
    function customUserNotEligible(){
        alert("user is not eligible")
        console.log("user is not eligible");
    }
</script>
<script src="https://storage.googleapis.com/pollfish_production/sdk/webplugin/pollfish.min.js"></script>

</body>
</html>