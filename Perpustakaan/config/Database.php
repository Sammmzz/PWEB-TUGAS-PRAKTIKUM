<?php 

class Database {
    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database = "perpustakaan";

    protected $connection;

    public function __construct(){
        $this->connection = new mysqli($this->host,$this->user, $this->password, $this->database);
    }

    public function getConnection(){
        return $this->connection;
    }
}

