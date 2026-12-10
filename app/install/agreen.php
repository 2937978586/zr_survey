<?php
/**
 * ZrSurvey · 孜然定制问卷调查系统
 * 安装许可与服务协议
 *
 * @package   ZrSurvey
 * @author    孜然 (Cumin)
 * @copyright Copyright (c) 2023-2026 孜然 (Cumin)
 * @license   MIT License (https://opensource.org/licenses/MIT)
 * @link      https://github.com/2937978586/zr_survey
 */
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <link rel="stylesheet" href="../public/common/module/admin.css?v=318"/>
    <link rel="stylesheet" href="../public/install/css/bootstrap.min.css">
    <link rel="stylesheet" href="../public/install/css/agreen_style.css">
    <style>
        body { background: #f5f6f7; }
        .agree-wrap { padding: 18px 22px; }
        .agree-title { font-size: 16px; font-weight: 600; margin: 0 0 12px; }
        .agree-meta { color: #888; font-size: 12px; margin-bottom: 16px; }
        .agree-body { font-size: 13px; line-height: 1.9; color: #333; }
        .agree-body h6 { font-size: 13px; font-weight: 600; margin: 18px 0 6px; color: #1e9fff; }
        .agree-body p { margin: 0 0 6px; }
        .agree-foot { margin-top: 20px; text-align: center; color: #999; font-size: 12px; }
        code { color: #c7254e; background: #f9f2f4; }
    </style>
</head>
<body>
<div class="agree-wrap">
    <h4 class="agree-title"><?=app('name')?> 许可与服务协议</h4>
    <div class="agree-meta">
        版本：<?=app('edition')?>　｜　协议：<?=app('license')?> License　｜　<?=app('copyright')?>
    </div>
    <div class="agree-body">
        <p>欢迎使用 <?=app('name')?>（以下简称“本系统”）。本系统由 <strong><?=app('author')?></strong> 开发并以 <strong><?=app('license')?></strong> 协议开源发布。
            在下载、安装或使用本系统之前，请完整阅读本协议。你点击“同意”、安装、部署或以其他方式使用本系统，即视为已阅读并接受本协议全部条款。</p>

        <h6>一、许可授予</h6>
        <p>1.1 依据 MIT 协议，你被授予一项非排他、免许可费的权利：使用、复制、修改、合并、发布、分发、再许可及销售本系统及其副本。</p>
        <p>1.2 上述权利的前提是：在本系统及其副本中保留原始版权声明与本许可声明。本系统附带的 <code>LICENSE</code> 文件即完整的许可文本。</p>
        <p>1.3 你可以将本系统用于商业项目，无需向作者支付费用或另行授权。</p>

        <h6>二、使用限制</h6>
        <p>2.1 你不得删除、隐藏或篡改本系统源码及页面中的版权声明、许可声明与作者署名。</p>
        <p>2.2 你应确保你运营的站点、收集的问卷数据、投放的问卷内容符合你所在国家或地区的法律法规，并取得必要的告知与同意。</p>
        <p>2.3 因你使用本系统的方式、内容或运营行为产生的任何法律责任，由你自行承担，与作者无关。</p>

        <h6>三、第三方服务</h6>
        <p>3.1 本系统提供与 Pollfish、Bitlabs 等第三方问卷平台的对接能力，但<strong>不包含、不分发</strong>其 SDK 源码。你需要自行注册对应平台账号、获取接口密钥，并遵守其服务条款。</p>
        <p>3.2 第三方平台的服务可用性、结算规则、数据归属由其自行决定，作者不对第三方服务作任何担保。</p>

        <h6>四、数据与隐私</h6>
        <p>4.1 本系统默认将站点数据保存在你自行部署的数据库中，作者不收集、不上传、不访问你的任何业务数据。</p>
        <p>4.2 本系统会记录访问日志（IP、归属地、设备、浏览器）用于站点运营与安全审计，相关数据的保存与使用由站点运营者负责。</p>

        <h6>五、知识产权</h6>
        <p>5.1 本系统源码的著作权归 <?=app('copyright')?> 所有。</p>
        <p>5.2 本系统内含的第三方开源组件（layui、jQuery、Bootstrap、zTree、intro.js 等）版权归各自作者所有，遵循各自许可协议，详见项目根目录 <code>NOTICE</code> 文件。</p>
        <p>5.3 “孜然”“Cumin”“ZrSurvey”等名称与标识仅用于指代本项目，不构成商标授权。</p>

        <h6>六、免责声明</h6>
        <p>6.1 本系统按“现状”提供，不附带任何明示或默示的担保，包括但不限于适销性、特定用途适用性与不侵权担保。</p>
        <p>6.2 在任何情况下，作者均不对因使用或无法使用本系统而产生的直接、间接、偶然、特殊或后果性损失承担责任。</p>

        <h6>七、协议变更</h6>
        <p>7.1 作者可能随版本更新调整本协议文本，更新后的协议随新版本一同发布。</p>
        <p>7.2 你在协议变更后继续使用本系统，即视为接受变更后的条款。</p>

        <h6>八、其他</h6>
        <p>8.1 本协议的成立、生效、履行与解释适用 MIT 协议文本；本页面仅为便于阅读的中文说明，如与 <code>LICENSE</code> 原文冲突，以 <code>LICENSE</code> 原文为准。</p>
        <p>8.2 本协议任何条款被认定无效或不可执行，不影响其余条款的效力。</p>
    </div>
    <div class="agree-foot">
        <?=app('copyright')?>　·　<?=app('license')?> License　·　<a href="<?=app('homepage')?>" target="_blank">项目主页</a>
    </div>
</div>
</body>
</html>
