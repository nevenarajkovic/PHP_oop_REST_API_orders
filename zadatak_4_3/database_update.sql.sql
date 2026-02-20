/* ovaj fajl predstavlja update baze podataka za dodavanje polja za registraciju korisnika

koriscenja je SQLTools MySQL/MariaDB ekstenzija i baza je povezana
podaci koje sam unela u bazu su:
connection name: Local XAMPP
server address: 127.0.0.1
database: order_system_nbsoft
a password mode je podesen na ask on connect


 */

ALTER TABLE `user`
  ADD COLUMN `username` VARCHAR(60) NULL AFTER `email`,
  ADD COLUMN `password_hash` VARCHAR(255) NULL AFTER `username`,
  ADD COLUMN `grad` VARCHAR(80) NULL AFTER `phone`,
  ADD COLUMN `postanski_broj` VARCHAR(20) NULL AFTER `grad`,
  ADD COLUMN `adresa` VARCHAR(150) NULL AFTER `postanski_broj`;

ALTER TABLE `user`
  ADD UNIQUE KEY `username_unique` (`username`);

//provera da li je dodato u bazu - pokrenuti samo ovu komandu
DESCRIBE `user`;
