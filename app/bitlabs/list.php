<?php
$row = Db()->get_row('api','','id = 2');
$row['state'] === '0' ? zrmsg('禁止访问接口') : null;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bitlabs</title>
    <style>
        * { margin: 0; padding: 0;}
        html,body { height: 100%;}
        iframe { border: 0; width: 100%; height: 100%;}
    </style>
</head>
<body>
<iframe src="https://web.bitlabs.ai/?token=<?=$row['b1']?>&uid=10000"></iframe>
</body>
</html>