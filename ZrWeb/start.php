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
/* Cumin > PHP < */

namespace ZrWeb;

/* [框架引导文件] */

require __DIR__ . '/base.php';

/* 应用启动 */
lib\App::run()->send();
