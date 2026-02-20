<?php
//4.2 zadatak
/*ovde proveravamo da li email vec postoji (jer smo u bazi podesili da je email UNIQUE)
i ako nemamo ubacujemo korisnika u bazu*/
 
class UserRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function emailExists($email)
    {
        $sql = "SELECT id FROM `user` WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($this->conn));
        }

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $exists = (mysqli_stmt_num_rows($stmt) > 0);

        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function createUser($firstname, $lastname, $email, $phone = null)
    {
        $sql = "INSERT INTO `user` (firstname, lastname, email, phone) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($this->conn, $sql);
        if (!$stmt) {
            die("Prepare failed: " . mysqli_error($this->conn));
        }

        mysqli_stmt_bind_param($stmt, "ssss", $firstname, $lastname, $email, $phone);

        $ok = mysqli_stmt_execute($stmt);
        if (!$ok) {
            // npr. UNIQUE email
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            return [false, $error];
        }

        $newId = mysqli_insert_id($this->conn);
        mysqli_stmt_close($stmt);

        return [true, $newId];
    }
}
