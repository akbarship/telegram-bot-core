<?php

class Model {
    protected $db;
    protected $table;


    public function __construct() {

        $this->db = Database::getInstance();

    }


    public function find($id) {
        return $this->db->fetch(
            "SELECT * FROM {$this->table} WHERE id = ?",
            [$id]
        );
    }


    public function findBy($column, $value) {
        return $this->db->fetch(

            "SELECT * FROM {$this->table} WHERE {$column} = ?",
            [$value]
        );
    }



    public function all() {
        return $this->db->fetchAll("SELECT * FROM {$this->table}");
    }

    // create
    public function create($data) {
        $columns = [];
        $placeholders = [];
        $values = [];

        foreach ($data as $column => $value) {
            $columns[] = $column;
            $placeholders[] = '?';
            $values[] = $value;
        }

        $columnsStr = implode(', ', $columns);
        $placeholdersStr = implode(', ', $placeholders);

        $sql = "INSERT INTO {$this->table} ($columnsStr) VALUES ($placeholdersStr)";

        return $this->db->insert($sql, $values);
    }

    // update
    public function update($id, $data) {
        $setParts = [];
        $values = [];

        foreach ($data as $column => $value) {
            $setParts[] = "$column = ?";
            $values[] = $value;
        }

        $values[] = $id;
        $setStr = implode(', ', $setParts);
        $sql = "UPDATE {$this->table} SET $setStr WHERE id = ?";

        return $this->db->query($sql, $values);
    }

    // delete
    public function delete($id) {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = ?",
            [$id]
        );

    }

}
