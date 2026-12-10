<!DOCTYPE html>
<html lang="en">
<head itemscope="" itemtype="http://schema.org/WebSite">
    <meta name="bing-analysis-id" content="351g1h373c3a3237">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title itemprop="name"><?=conf('title')?></title>
    <meta name="keywords" content="<?=conf('keywords')?>">
    <meta name="description" content="<?=conf('description')?>">
    <link rel="shortcut icon" href="<?=conf('img_ico')?>">
    <link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600%7cPlayfair+Display:400i" rel="stylesheet">
    <link rel="stylesheet" href="<?=CSS?>all.css" crossorigin="anonymous">
    <!-- Plugins-->
    <link href="<?=CSS?>global.css" rel="stylesheet">
    <link href="<?=CSS?>plugins.min.css" rel="stylesheet">
    <link href="<?=CSS?>jquery.fancybox.min.css" rel="stylesheet">
    <script src="<?=JS?>modernizr.custom.js" type="text/javascript"></script>
    <link rel="stylesheet" href="https://cdn.staticfile.org/font-awesome/4.7.0/css/font-awesome.css">
</head>
<body>
<header class="header header-transparent">
    <div class="container-fluid">
        <!-- Brand-->
        <div class="inner-header">
            <a class="inner-brand" href="<?=view('list')?>"><img src="<?=conf('img_logo')?>"></a>
        </div>
        <!-- Navigation-->
        <div class="inner-navigation collapse">
            <div class="inner-nav onepage-nav">
                <ul>
                    <li>
                        <a href="<?=view('list')?>"><span class="menu-item-span">Home</span></a>
                    </li>
                    <li>
                        <a href="<?=view('about')?>"><span class="menu-item-span">About Us</span></a>
                    </li>
                    <li>
                        <a href="<?=view('works')?>"><span class="menu-item-span">How It Works</span></a>
                    </li>
                    <li>
                        <a href="<?=view('rewards')?>"><span class="menu-item-span">Our Rewards</span></a>
                    </li>
                    <li>
                        <a href="<?=view('contact')?>"><span class="menu-item-span">Contact Us</span></a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="extra-nav">
            <div class="btn-group" role="group" aria-label="Sign Up">
                <a href="../admin.html/reg" class="btn btn-primary btn-sm"><i class="fa fa-check-square"></i>&nbsp;&nbsp;Sign Up</a>
                <a href="../admin.html/login" class="btn btn-success btn-sm"><i class="fa fa-lock"></i>&nbsp;&nbsp;Login</a>
            </div>
        </div>
    </div>
</header>
