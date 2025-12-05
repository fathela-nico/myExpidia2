<?php 
session_start();

class db {
    private $servername;
    private $databasename;
    private $username;
    private $password;
    private $charset;
    private $port;

    function connect(){
        $this->servername   = 'localhost';
        $this->databasename = 'xpedia';
        $this->username     = 'root';
        $this->password     = '';
        $this->charset      = 'utf8mb4';
        $this->port         = 3307; // ✅ Important for your setup

        try {
            // ✅ Include port explicitly
            $dsn = "mysql:host={$this->servername};port={$this->port};dbname={$this->databasename};charset={$this->charset}";
            $pdo = new PDO($dsn, $this->username, $this->password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            die('Connection failed: '.$e->getMessage());
        }
    }

    function getData($sql){
        $conn = $this->connect();
        if ($conn) {
            return $conn->query($sql);
        }
        return null;
    }

    function getJSON($sql){
        $rst = $this->getData($sql);
        if ($rst) {
            return json_encode($rst->fetchAll(PDO::FETCH_ASSOC));
        }
        return json_encode([]);
    }
}

function guidv4($data = null) {
    // Generate 16 bytes (128 bits) of random data or use the data passed into the function.
    $data = $data ?? random_bytes(16);
    assert(strlen($data) == 16);

    // Set version to 0100
    $data[6] = chr(ord($data[6]) & 0x0f | 0x40);
    // Set bits 6-7 to 10
    $data[8] = chr(ord($data[8]) & 0x3f | 0x80);

    // Output the 36 character UUID.
?>
