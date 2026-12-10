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
class Db
{
    /* 数据库配置 */
    private $_config = [];

    /* 连接数据库 */
    private $_pdo;

    /* 数据库前缀 */
    private $_dbprefix;

    public function __construct($use_type = '',$use_dbhost = '',$use_dbport = '',$use_dbuser = '',$use_dbpwd = '',$use_dbname = '',$use_dbprefix = '')
    {
        /* 引入数据库配置文件 */
        $this->_config = dataBase();
        $type = !empty($use_type) ? $use_type : 'mysql';
        $dbhost = !empty($use_dbhost) ? $use_dbhost : $this->_config['dbhost'];
        $dbport = !empty($use_dbport) ? $use_dbport : $this->_config['dbport'];
        $dbuser = !empty($use_dbuser) ? $use_dbuser : $this->_config['dbuser'];
        $dbpwd = !empty($use_dbpwd) ? $use_dbpwd : $this->_config['dbpwd'];
        $dbname = !empty($use_dbname) ? $use_dbname : $this->_config['dbname'];
        $dsn = "{$type}:host={$dbhost};dbname={$dbname};port={$dbport}";
        $this->_dbprefix = !empty($use_dbprefix) ? $use_dbprefix : $this->_config['dbprefix'];
        try {
            $this->_pdo = new \PDO($dsn,$dbuser,$dbpwd);
        } catch (\PDOException $e) {
            zrmsg('数据库连接失败：'.$e->getMessage().'！');
        }
        $this->_pdo->exec("set sql_mode = ''");
        $this->_pdo->exec("set names utf8");
        /* 开启严格模式 个人认为属于严格模式了 */
        $this->_pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
        $this->_pdo->setAttribute(\PDO::ATTR_CASE, \PDO::CASE_NATURAL);
        $this->_pdo->setAttribute(\PDO::ATTR_ORACLE_NULLS, \PDO::NULL_NATURAL);
        /* 统一以字符串返回字段值，与业务层 "=== '1'" 等判断保持一致 */
        $this->_pdo->setAttribute(\PDO::ATTR_STRINGIFY_FETCHES, true);
    }

    /* 执行数据库查询 */
    public function query($sql) {
        try {
            $result = $this->_pdo->query($sql);
            $result->setFetchMode(\PDO::FETCH_ASSOC);
            return $result;
        } catch (\PDOException $e) {
            return false;
        }
    }

    /* 查询数据 */
    public function select($table, $fields = null, $where = null, $order = null, $num = null, $startNum = null) {
        $where = $where ? (' WHERE ' . $where) : '';
        $order = $order ? (' ORDER BY ' . $order) : '';
        $limit = $num ? ($startNum ? (' LIMIT ' . $startNum . ',' . $num) : (' LIMIT ' . $num)) : '';
        $sql = 'SELECT ';
        if($fields) {
            if(is_array($fields)) {
                foreach($fields as $field) {
                    $sql .= $field . ',';
                }
                $sql = rtrim($sql, ',');
            } else {
                $sql .= $fields;
            }
        } else {
            $sql .= '*';
        }
        $sql .= ' FROM ' . $this->_dbprefix . $table . $where . $order . $limit;
        return $this->query($sql);
    }

    /* 遍历数组 */
    public function get_row($table, $fields = null, $where = null, $order = null, $num = null, $startNum = null)
    {
        $row = $this->select($table,$fields,$where,$order,$num,$startNum);
        $i = 0;
        foreach ($row as $res) {
            $res[$i] = $res;
            $i++;
        }
        if (!is_array($res)) {
            return false;
        }
        return $res;
    }

    /* 插入单条数据 */
    public function insertOne($table, $fields, $update = null)
    {
        $sql = 'INSERT INTO ' . $this->_dbprefix . $table . ' (';
        foreach($fields as $key => $value) {
            $sql .= $key . ',';
        }
        $sql = rtrim($sql, ',');
        $sql .= ') VALUES (';
        foreach($fields as $key => $value) {
            $sql .= "'$value',";
        }
        $sql = rtrim($sql, ',') . ')';
        if($update) {
            $sql .= ' ON DUPLICATE KEY UPDATE ';
            foreach($fields as $key => $value) {
                $sql .= $key . "='$value',";
            }
            $sql = rtrim($sql, ',');
        }
        try {
            return $this->returnExec($sql);
        } catch (\PDOException $e) {
            zrmsg('添加数据失败，'.$e->getMessage());
        }
    }

    /* 更新数据 */
    public function update($table, $fields, $where = null, $isString = true) {
        $where = $where ? (' WHERE ' . $where) : '';
        $sql = 'UPDATE `' . $this->_dbprefix . $table . '` SET ';
        foreach($fields as $key => $value) {
            $sql .= '`' . $key. '`' . ($isString ? "='$value'," : "=$value,");
        }
        $sql = rtrim($sql, ',') . $where;
        try {
            return $this->returnExec($sql);
        } catch (\PDOException $e) {
            zrmsg('数据更新失败，'.$e->getMessage());
        }
    }

    /* 根据ID更新数据 */
    public function updateById($table, $id, $fields, $isString = true) {
        return $this->update($table, $fields, "`id`='$id'", $isString);
    }

    /* 删除数据 */
    public function delete($table, $where = null) {
        $where = $where ? (' WHERE ' . $where) : '';
        $sql = 'DELETE FROM ' . $this->_dbprefix . $table . $where;
        try {
            return $this->returnExec($sql);
        } catch (\PDOException $e) {
            zrmsg('数据删除失败，'.$e->getMessage());
        }
    }

    /* 根据ID删除数据 */
    public function deleteById($table, $id) {
        return $this->delete($table, "id='$id'");
    }

    /* 统计数量 */
    public function count($table, $where = null) {
        try {
            $where = $where ? (' WHERE ' . $where) : '';
            $sql = 'SELECT * FROM ' . $this->_dbprefix . $table . $where;
            $stmt = $this->usrPdo()->prepare($sql);
            $stmt->execute(null);
            return $stmt->rowCount();
        } catch (\PDOException $e) {
            zrmsg('统计失败，'.$e->getMessage());
        }
    }

    /* 返回exec操作 */
    private function returnExec($sql)
    {
        /* 执行sql语句，返回条数大于0就返回数据，不行则返回假 */
        return $this->_pdo->exec($sql) > 0;
    }

    /* 返回PDO对象 */
    public function usrPdo()
    {
        return $this->_pdo;
    }

    /* 关闭数据库连接 */
    public function __destruct()
    {
        $this->_pdo = null;
    }
}
