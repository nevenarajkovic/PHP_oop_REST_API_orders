<?php
//4.1 zadatak
/*konekcija baze*/
class Database
{
    //enkapsulacija
    private $host = "127.0.0.1";
    private $dbName = "order_system_nbsoft";
    private $username = "root";
    private $password = "";

    public function connect(): mysqli {
        //konekcija
        $conn = mysqli_connect(
            $this->host,
            $this->username,
            $this->password,
            $this->dbName
        );

        // Provera konekcije
        if (!$conn) {
            die("Konekcija nije uspostavljena sa bazom podataka: " . mysqli_connect_error());
        }

        // Postavljanje charset-a
        mysqli_set_charset($conn, "utf8mb4");

        return $conn;
    }
}
