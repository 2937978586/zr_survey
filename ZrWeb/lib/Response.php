<?php
/**
 * ZrSurvey · 孜然定制问卷调查系统
 *
 * @package   ZrSurvey
 * @author    孜然 (Cumin)
 * @copyright Copyright (c) 2023-2026 孜然 (Cumin)
 * @license   MIT License (https://opensource.org/licenses/MIT)
 * @link      https://github.com/2937978586/zr_survey
 */
namespace ZrWeb\lib;

class Response
{
    private $data; # 响应内容
    private $code = 200; # 响应状态码
    private $header = ''; # 响应头
    private $contentType = 'text/html';
    private $charset = 'utf-8';

    public function __construct($data,$code = 200,$header = [])
    {
        $this->data = $data;
        $this->header = 'Content-Type: ' . $this->contentType . ';charset=' . $this->charset;
        $this->code = $code;
    }
    
    /* 下发响应数据 */
    public function send()
    {
        /* 控制器已设置过 Content-Type（如图片验证码）时不覆盖 */
        $hasContentType = false;
        foreach (headers_list() as $h) {
            if (stripos($h, 'Content-Type:') === 0) {
                $hasContentType = true;
                break;
            }
        }
        if (!$hasContentType) {
            header($this->header);
        }
        /* 控制器已设置过状态码（如 302 跳转）时不覆盖 */
        $currentCode = http_response_code();
        if ($currentCode === false || $currentCode === 200) {
            http_response_code($this->code);
        }
        /* 下发数据 */
        echo $this->data;
    }
}
