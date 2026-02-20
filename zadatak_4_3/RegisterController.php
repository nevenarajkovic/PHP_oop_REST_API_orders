<?php
/*ovaj deo sluzi za proveru da li je korisnk vec registrovan u bazi*/

class RegisterController
{
    private $service;

    //tajni API ključ, veza sa zadatkom 4.2
    private $API_KEY = "NB_SOFT_SECRET_123";

    public function __construct($service)
    {
        $this->service = $service;
    }

    public function createUser()
    {
        //dozvoljavamo samo POST zahtev
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Method Not Allowed. Use POST.'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //prroveravamo API ključa iz header-a 
        $headers = function_exists('getallheaders') ? getallheaders() : [];
        $providedKey = $headers['X-API-KEY'] ?? $headers['x-api-key'] ?? '';

        if ($providedKey !== $this->API_KEY) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Unauthorized (invalid API key)'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        // citamo JSON body-ja iz HTTP zahteva
        $raw = file_get_contents('php://input');
        $data = json_decode($raw, true);

        // Ako JSON nije validan
        if (!is_array($data)) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Invalid JSON body'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //preuzimamo podataka iz JSON-a, uz to uklanjamo prazne razmake
        $firstname = trim($data['ime'] ?? '');
        $lastname  = trim($data['prezime'] ?? '');
        $email     = trim($data['email'] ?? '');
        $phone     = trim($data['telefon'] ?? '');
        $username  = trim($data['username'] ?? '');
        $password  = (string)($data['password'] ?? '');
        $grad          = trim($data['grad'] ?? '');
        $postanskiBroj = trim($data['postanski_broj'] ?? '');
        $adresa        = trim($data['adresa'] ?? '');

        //validacija obaveznih polja (registracija: email + username + password)
        $errors = [];

        if ($firstname === '') $errors[] = 'ime is required';
        if ($lastname === '')  $errors[] = 'prezime is required';
        if ($email === '')     $errors[] = 'email is required';
        if ($username === '')  $errors[] = 'username is required';
        if ($password === '')  $errors[] = 'password is required';

        //proveravamo validaciju mejla
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Invalid email format';
        }

        //ako postoje validacione greške, vraćamo 400 Bad Request
        if (!empty($errors)) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'errors' => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //proveravamo da li korisnik već postoji po email-u u bazi
        //Controller traži od Service sloja da proveri bazu
        if ($this->service->emailExists($email)) {
            http_response_code(409); // Conflict
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Email already exists'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //proveravamo da li username već postoji
        if ($this->service->usernameExists($username)) {
            http_response_code(409);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Username already exists'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //hashovanje lozinke pre upisa u bazu
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        //poziv Service sloja za upis korisnika u bazu
        list($ok, $result) = $this->service->createUserFull(
            $firstname,
            $lastname,
            $phone !== '' ? $phone : null,
            $grad !== '' ? $grad : null,
            $postanskiBroj !== '' ? $postanskiBroj : null,
            $adresa !== '' ? $adresa : null,
            $email,
            $username,
            $passwordHash
        );

        //ako insert u bazu nije uspeo
        if (!$ok) {
            http_response_code(500);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Insert failed',
                'details' => $result
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        //uspešna registracija korisnika 
        http_response_code(201);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'User successfully registered (Task 4.3)',
            'userId' => $result
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
