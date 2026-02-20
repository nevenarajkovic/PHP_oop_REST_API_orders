<?php
//4.1 zadatak
/* rad sa bazom, tj citanje podataka iz baze */

class OrderRepository
{
    // konekcija sa mysql bazom
    private $conn;

    // konstruktor klase (prima konekciju)
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // ovom metodom vracamo sve porudzbine sa stavkama
    public function getAllOrdersWithItems()
    {
        // ovaj upit sluzi za API sto ga razlikuje od fajla task_5.sql
        $sql = "
            SELECT
                o.id AS order_id,
                o.dateCreate AS order_date,

                u.id AS user_id,
                u.firstname,
                u.lastname,
                u.email,
                u.phone,

                oi.id AS orderitem_id,
                oi.value AS item_value,

                p.id AS product_id,
                p.name AS product_name,
                p.price AS product_price

            FROM `order` o
            JOIN `user` u ON u.id = o.userId
            LEFT JOIN `orderitem` oi ON oi.orderId = o.id
            LEFT JOIN `product` p ON p.id = oi.productId
            ORDER BY o.id DESC, oi.id ASC
        ";

        // saljemo sql mysql serveru i vracamo rezultat
        $result = mysqli_query($this->conn, $sql);
        if (!$result) {
            die("SQL error: " . mysqli_error($this->conn));
        }

        $orders = [];

        while ($r = mysqli_fetch_assoc($result)) {

            // posto SQL vraca ravne redove, mi hocemo ugnjezdeni JSON
            $orderId = (int)$r['order_id'];

            if (!isset($orders[$orderId])) {

                // ovim pravimo JSON objekat sa podacima
                $orders[$orderId] = [
                    'id' => $orderId,
                    'dateCreate' => $r['order_date'],
                    'user' => [
                        'id' => (int)$r['user_id'],
                        'firstname' => $r['firstname'],
                        'lastname' => $r['lastname'],
                        'email' => $r['email'],
                        'phone' => $r['phone'],
                    ],
                    'items' => [],
                    'total' => 0.0,
                ];
            }

            // izbegavamo gresku ako porudzbina nema stavke (LEFT JOIN moze vratiti NULL)
            if ($r['orderitem_id'] !== null) {
                $value = (float)$r['item_value'];

                // dodavanje proizvoda u items
                $orders[$orderId]['items'][] = [
                    'id' => (int)$r['orderitem_id'],
                    'value' => $value,
                    'product' => [
                        'id' => (int)$r['product_id'],
                        'name' => $r['product_name'],
                        'price' => (float)$r['product_price'],
                    ],
                ];

                // racunamo ukupnu vrednost porudzbine
                $orders[$orderId]['total'] += $value;
            }
        }

        // na kraju oslobadjamo memoriju
        mysqli_free_result($result);

        // vracamo podatke
        return array_values($orders);
    }
}
