<?php 

class AbstractSelect {

    private $db;
    private $from = "";
    private $where = "";
    private $order = "";
    private $limit = "";

    public function __construct($db) {
        $this->db = $db;
    }

    public function from($table_name, $fields) {
        $table_name = $this->db->getTableName($table_name);
        $from = "";
        if ($fields == "*") $from = "*";
        else {
            for ($i = 0; $i < count($fields); $i++) {
                if (($pos_1 = strpos($fields[$i], "(")) !== false) {
                    $pos_2 = strpos($fields[$i], ")");
                    $from .= substr($fields[$i], 0, $pos_1)."(`".substr($fields[$i], $pos_1 + 1, $pos_2 - $pos_1 - 1)."`),";
                }
                else $from = "`".$fields[$i]."`,";
            }
            $from = substr($from, 0, -1);
        }
        $from .= " FROM `$table_name`";
        $this->from = $from;
        return $this;
    }

    public function where($where, $values = array(), $and = true) {
        if ($where) {
            $where = $this->db->getQuery($where, $values);
            $this->addWhere($where, $and);
        }
    }

    public function whereIn($field, $values, $and = true) {
        $where = "`$field` IN (";
        foreach ($values as $value) {
            $where .= $this->db->getSQ().",";
        }
        $where = substr($where, 0, -1);
        $where .= ")";
        return $this->where($where, $values, $and);
    }

    private function addWhere($where, $and) {
        if ($this->where) {
            if ($and) $this->where .= " AND ";
            else $this->where .= " OR ";
            $this->where .= $where;
        }
        else $this->where = "WHERE $where";
    }

    //      11:00


}

?>