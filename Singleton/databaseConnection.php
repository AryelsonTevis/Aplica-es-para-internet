<?php
class DatabaseConnection
{
    private static ?DatabaseConnection $instance = null;
    private $servidor = "localhost";
    private $usuario = "root";
    private $senha = "";
    private $dbname = "projeto";
    private $conn;

    private function __construct() {
        echo "Instância criada!<br>";
    }

    public static function getInstance()
    {
        if (self::$instance == null) {
            self::$instance = new DatabaseConnection();
        }

        return self::$instance;
    }

    public function connect()
    {
        $this->conn = new mysqli($this->servidor, $this->usuario, $this->senha, $this->dbname);
        if ($this->conn->connect_error) {
            die("Falha na conexao " . $this->conn->connect_error);
        }
    }
    public function query(String $sql)
    {
        $query = $this->conn->query($sql);

        if ($query === false) {


            die("Erro na query: " . $this->conn->error);
        }
        return $query;
    }
}