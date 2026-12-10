-- ----------------------------
-- 表的结构 `admin_config` 系统配置
-- ----------------------------
DROP TABLE IF EXISTS `admin_config`;
create table `admin_config` (
 `k` varchar(32) NOT NULL,
 `v` text NULL,
PRIMARY KEY (`k`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `admin_config`
-- ----------------------------
INSERT INTO `admin_config` VALUES ('name', '问卷总端');
INSERT INTO `admin_config` VALUES ('title', '你好我是标题');
INSERT INTO `admin_config` VALUES ('keywords', '关键词1,关键词2');
INSERT INTO `admin_config` VALUES ('description', 'Hi,我是本程序的描述');
INSERT INTO `admin_config` VALUES ('ip_reg', '1');
INSERT INTO `admin_config` VALUES ('ip_login', '1');
INSERT INTO `admin_config` VALUES ('agent_sum', '0');
INSERT INTO `admin_config` VALUES ('pin_code', '0');
INSERT INTO `admin_config` VALUES ('pin_log', '8');
INSERT INTO `admin_config` VALUES ('tx_agent', '0');
INSERT INTO `admin_config` VALUES ('tx_user', '0');
INSERT INTO `admin_config` VALUES ('jl_name', 'Points');
INSERT INTO `admin_config` VALUES ('jl_dollar', '100');
INSERT INTO `admin_config` VALUES ('img_ico', '../uploads/app/favicon.ico');
INSERT INTO `admin_config` VALUES ('img_logo', '../uploads/app/logo.png');

-- ----------------------------
-- 表的结构 `admin_user` 总用户 grade 0
-- ----------------------------
DROP TABLE IF EXISTS `admin_user`;
CREATE TABLE IF NOT EXISTS `admin_user` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `uid` text NOT NULL,
 `user_name` text NOT NULL,
 `user` text NOT NULL,
 `pwd` text NOT NULL,
 `qq` text NOT NULL,
 `email` text NOT NULL,
 `grade` int(2) NOT NULL DEFAULT '0',
 `quota` text NOT NULL,
 `ip` text NOT NULL,
 `city` text NOT NULL,
 `state` tinyint(1) NOT NULL DEFAULT '1',
 `addTime` text NOT NULL,
 `loginTime` text NOT NULL,
PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `admin_user`
-- ----------------------------
INSERT INTO `admin_user` (`id`, `uid`, `user_name`, `user`, `pwd`, `qq`, `email`, `grade`, `quota`, `ip`, `city`, `state`, `addTime`, `loginTime`) VALUES
(1, '', '名称', 'admin', 'e10adc3949ba59abbe56e057f20f883e', '123456', '123456@qq.com', '0', '0.00', '127.0.0.1', '柳州', '1', '0000-00-00 00:00:00', '0000-00-00 00:00:00');

-- ----------------------------
-- 表的结构 `admin_grade` 等级权限 权限{}
-- ----------------------------
DROP TABLE IF EXISTS `admin_grade`;
CREATE TABLE `admin_grade` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `name` text NULL,
 `power` text NULL,
 `state` tinyint(1) unsigned NOT NULL DEFAULT '1',
 `time` text NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `admin_grade`
-- ----------------------------
INSERT INTO `admin_grade` (`id`, `name`, `power`, `state`, `time`) VALUES
(1, '管理员', '暂无', '1', '0000-00-00 00:00:00'),
(2, '分销商', '暂无', '1', '0000-00-00 00:00:00'),
(3, '用户', '暂无', '1', '0000-00-00 00:00:00');

-- ----------------------------
-- 表的结构 `admin_log` 运行日志 0游客
-- ----------------------------
DROP TABLE IF EXISTS `admin_log`;
CREATE TABLE `admin_log` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `uid` int(11) unsigned NOT NULL DEFAULT '0',
 `content` text NULL,
 `api` text NULL,
 `ip` varchar(20) DEFAULT NULL,
 `device` varchar(20) DEFAULT NULL,
 `os` varchar(20) DEFAULT NULL,
 `browser` varchar(20) DEFAULT NULL,
 `city` varchar(20) DEFAULT NULL,
 `state` tinyint(1) unsigned NOT NULL DEFAULT '1',
 `time` text NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `admin_api` 接口
-- ----------------------------
DROP TABLE IF EXISTS `admin_api`;
CREATE TABLE `admin_api` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `name` text NULL,
 `logo` text NULL,
 `a1` text NULL,
 `b1` text NULL,
 `a2` text NULL,
 `b2` text NULL,
 `a3` text NULL,
 `b3` text NULL,
 `a4` text NULL,
 `b4` text NULL,
 `a5` text NULL,
 `b5` text NULL,
 `state` tinyint(1) unsigned NOT NULL DEFAULT '1',
 `time` text NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 转存表中的数据 `admin_api`
-- ----------------------------
INSERT INTO `admin_api` (`id`, `name`, `logo`, `a1`, `b1`, `a2`, `b2`, `a3`, `b3`, `a4`, `b4`, `a5`, `b5`, `state`, `time`) VALUES
(1, 'Pollfish', '../uploads/api/Pollfish.png', 'api_key', '', 'debug', '1', '', '', '', '', '', '', '1', '0000-00-00 00:00:00'),
(2, 'Bitlabs', '../uploads/api/Bitlabs.png', 'api_token', '', '', '', '', '', '', '', '', '', '1', '0000-00-00 00:00:00');

-- ----------------------------
-- 表的结构 `admin_agent` 分销商
-- ----------------------------
DROP TABLE IF EXISTS `admin_agent`;
CREATE TABLE `admin_agent` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `user_name` text NULL,
 `api` text NULL,
 `reg` text NULL,
 `user` text NULL,
 `pwd` text NULL,
 `agent` text NULL,
 `state` tinyint(1) unsigned NOT NULL DEFAULT '1',
 `time` text NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- ----------------------------
-- 表的结构 `admin_pin` pin码
-- ----------------------------
DROP TABLE IF EXISTS `admin_pin`;
CREATE TABLE IF NOT EXISTS `admin_pin` (
 `id` int(11) NOT NULL AUTO_INCREMENT,
 `pin` text NOT NULL,
 `uid` text NOT NULL,
 `is_use` text NOT NULL,
 `can_use` text NOT NULL,
 `state` tinyint(1) NOT NULL DEFAULT '1',
 `time` text NOT NULL,
 PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8;