<?php
//4.2 zadatak
/* */
class UserController
{
    private $repo;

    // Promeni ovo u svoj tajni kljuc (i sacuvaj ga privatno)
    private $API_KEY = "NB_SOFT_SECRET_123";

    public function __construct($repo)
    {
        $this->repo = $repo;
    }

    public function register()
    {
        // 1) dozvoljavamo samo POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Method Not Allowed. Use POST.'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        // 2) sigurnost: API key u header-u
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

        // 3) citamo JSON body
        $raw = file_get_contents('php://input');
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Invalid JSON body'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        // 4) validacija obaveznih polja
        $firstname = trim($payload['firstname'] ?? '');
        $lastname  = trim($payload['lastname'] ?? '');
        $email     = trim($payload['email'] ?? '');
        $phone     = isset($payload['phone']) ? trim($payload['phone']) : null;

        $errors = [];

        if ($firstname === '') $errors[] = 'firstname is required';
        if ($lastname === '')  $errors[] = 'lastname is required';
        if ($email === '')     $errors[] = 'email is required';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'email is not valid';

        if (!empty($errors)) {
            http_response_code(400);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'errors' => $errors
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        // 5) proveri UNIQUE email
        if ($this->repo->emailExists($email)) {
            http_response_code(409);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => false,
                'error' => 'Email already exists'
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            return;
        }

        // 6) upisi u bazu
        list($ok, $result) = $this->repo->createUser($firstname, $lastname, $email, $phone);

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

        // 7) uspeh
        http_response_code(201);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode([
            'success' => true,
            'message' => 'User registered',
            'userId' => $result
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
