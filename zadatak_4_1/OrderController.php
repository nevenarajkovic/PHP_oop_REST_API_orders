<?php
//4.1 zadatak
//primamo zahtev iz browsera i vracamo json odgovor
class OrderController{

    //enkapsulacija
    // repo je objekat klase koji sluzi za komunikaciju sa bazom
    private $repo;

    //konstruktor klase
    public function __construct($repo)
    {
        $this->repo = $repo;
    }

    //ova metoda predstavlja REST endpoint za prikaz svih porudžbina
    public function list()
    {
        //sa ovim pozivamo Repository koji izvršava SQL i vraća nam niz porudžbina sa stavkama
        $data = $this->repo->getAllOrdersWithItems();

        //http status 
        http_response_code(200);

        //odgovor je JSON, ne HTML
        header('Content-Type: application/json; charset=utf-8');

        //pretvaramo podatke u json
        echo json_encode([
            'success' => true,
            'count' => count($data),
            'data' => $data,
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
}
