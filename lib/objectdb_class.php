<?php 

abstract class ObjectDB extends AbstractObjectDB {

    private static $months = array("янв", "фев", "март", "апр", "май", "июнь", "июль", "авг", "сен", "окт", "ноя", "дек");

    #[Override]
    public function __constract($table) {
        parent::__constract($table, Config::FORMAT_DATE);
    }

    protected static function getMonth($date = false) {
        if ($date) $date = strtotime($date);
        else $date = time();
        return self::$months[date("n", $date) - 1];
    }
    
    public function preEdit($field, $value) {
        return true;
    }

    public function postEdit($field, $value) {
        return true;
    }
    
}

?>