<?php
/* ovaj deo predstavlja servis za registraciju korisnika i komunicira sa bazom podataka*/

class RegisterService
{
    private $conn;

    //konstruktor
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Provera da li email postoji u bazi
    public function emailExists($email): bool
    {
        $sql = "SELECT id FROM `user` WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $exists = (mysqli_stmt_num_rows($stmt) > 0);
        mysqli_stmt_close($stmt);

        return $exists;
    }

    //provera da li username postoji u bazi
    public function usernameExists($username): bool
    {
        $sql = "SELECT id FROM `user` WHERE username = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);

        // Bindujemo username kao string
        mysqli_stmt_bind_param($stmt, "s", $username);

        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        $exists = (mysqli_stmt_num_rows($stmt) > 0);

        mysqli_stmt_close($stmt);

        return $exists;
    }

    //kreiramo korisnika sa svim poljima
    public function createUserFull(
        $firstname,
        $lastname,
        $phone,
        $grad,
        $postanskiBroj,
        $adresa,
        $email,
        $username,
        $passwordHash
    ) {
        //insert u tabelu `user` koristeći prepared statement
        $sql = "INSERT INTO `user`
        (firstname, lastname, phone, grad, postanski_broj, adresa, email, username, password_hash)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $sql);

        //ako nam prepare ne uspe, vraćamo grešku iz mysqli
        if (!$stmt) {
            return [false, mysqli_error($this->conn)];
        }

        // Bindujemo sve parametre kao stringove ("s")
        mysqli_stmt_bind_param(
            $stmt,
            "sssssssss",
            $firstname,
            $lastname,
            $phone,
            $grad,
            $postanskiBroj,
            $adresa,
            $email,
            $username,
            $passwordHash
        );

        //izvršavamo INSERT
        $ok = mysqli_stmt_execute($stmt);

        //ako INSERT nije uspeo, vraćamo grešku (npr. duplicate unique)
        if (!$ok) {
            $error = mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
            return [false, $error];
        }

        //uzimamo ID novog korisnika
        $newId = mysqli_insert_id($this->conn);

        mysqli_stmt_close($stmt);
        return [true, $newId];
    }
}
