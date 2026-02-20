/*naslediti bazu sa podacima*/
USE order_system_nbsoft;


/*prikaz svih porudzbina u poslednja 3 dana
 u bazi postoje porudzbine koje su kreirane radi provere kada se radio ovaj projekat*/
SELECT *
FROM `order`
WHERE dateCreate >= NOW() - INTERVAL 3 DAY
ORDER BY dateCreate ASC;

/*lista porudzbina sa id-jem, imenom i prezimenom korisnika koji je porucio i ukupnom vrednoscu porudzbine*/
SELECT 
  o.id AS order_id,
  u.firstname,
  u.lastname,
  COALESCE(SUM(oi.value), 0) AS total_order_value
FROM `order` o
JOIN `user` u ON u.id = o.userId
LEFT JOIN `orderitem` oi ON oi.orderId = o.id
GROUP BY o.id, u.firstname, u.lastname
ORDER BY o.id DESC;


/*prikaz svih korisnika (ukljucujuci i ako nisu imali porudzbine = 0)
sa ukupnim brojem njihovih porudzbina*/
SELECT 
  u.id,
  u.firstname,
  u.lastname,
  COUNT(o.id) AS total_orders
FROM `user` u
LEFT JOIN `order` o ON o.userId = u.id
GROUP BY u.id, u.firstname, u.lastname
ORDER BY total_orders DESC, u.lastname, u.firstname;


/*Prosecan broj proizvoda po porudzbini*/
SELECT AVG(items_per_order) AS avg_products_per_order
FROM (
  SELECT 
    o.id AS order_id,
    COUNT(oi.id) AS items_per_order
  FROM `order` o
  LEFT JOIN `orderitem` oi ON oi.orderId = o.id
  GROUP BY o.id
) x;


/*Prikazati 3 najprodavanija proizvoda*/
SELECT
  p.id,
  p.name,
  COUNT(oi.id) AS sold_count
FROM `product` p
JOIN `orderitem` oi ON oi.productId = p.id
GROUP BY p.id, p.name
ORDER BY sold_count DESC, p.name
LIMIT 3;


/* prikaza svih korisnike koji imaju porudzbine vece od prosecne
(korisnici koji imaju bar jednu porudzbinu cija je ukupna vrednost > prosek)*/
SELECT DISTINCT
  u.id,
  u.firstname,
  u.lastname
FROM `user` u
JOIN `order` o ON o.userId = u.id
JOIN (
  SELECT orderId, SUM(value) AS order_total
  FROM `orderitem`
  GROUP BY orderId
) ot ON ot.orderId = o.id
WHERE ot.order_total > (
  SELECT AVG(order_total)
  FROM (
    SELECT orderId, SUM(value) AS order_total
    FROM `orderitem`
    GROUP BY orderId
  ) avg_t
)
ORDER BY u.lastname, u.firstname;