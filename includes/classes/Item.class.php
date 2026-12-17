<?php

class Item
{
    private int $id;
    private string $name;
    private string $description;
    private int $priority;
    private string $type;
    private string $created_at;

    private mysqli $db;

    public function __construct()
    {
        $this->db = new mysqli(
            DBHOST,
            DBUSER,
            DBPASS,
            DBDATABASE
        );

        if ($this->db->connect_errno > 0) {
            die("Databasanslutningen misslyckades: " . $this->db->connect_error);
        }
    }

    public function addItem(
        string $name,
        string $description,
        int $priority,
        string $type
    ): bool {

        if (!$this->setName($name)) return false;
        if (!$this->setDesc($description)) return false;
        if (!$this->setPrio($priority)) return false;
        if (!$this->setType($type)) return false;

        $sql = "INSERT INTO items
            (name, description, priority, type)
            VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "ssis",
            $this->name,
            $this->description,
            $this->priority,
            $this->type
        );

        return $stmt->execute();
    }

    public function setName(string $name): bool
    {
        if (trim($name) !== "") {
            $this->name = $name;
            return true;
        } else {
            return false;
        }
    }

    public function setDesc(string $description): bool
    {
        if (trim($description) !== "") {
            $this->description = $description;
            return true;
        } else {
            return false;
        }
    }


    public function setPrio(int $priority): bool
    {
        if ($priority >= 1 && $priority <= 5) {
            $this->priority = $priority;
            return true;
        } else {
            return false;
        }
    }


    public function setType(string $type): bool
    {
        if (trim($type) !== "") {
            $this->type = $type;
            return true;
        } else {
            return false;
        }
    }
}
