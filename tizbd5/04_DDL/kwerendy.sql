CREATE TABLE clients(
    name varchar(25),
    address varchar(25),
    city varchar(25),
    zip varchar(10),
    client_type varchar(4)
);

-- 3. Dodaj do tabeli pole status - dwuznakowy tekst o stałej długości oraz pole state tego samego typu, oba pola nie mogą być puste.
ALTER TABLE clients
ADD status CHAR(2) NOT NULL,
ADD state CHAR(2) NOT NULL;
-- 4. Za polem address dodaj address2 (255 znaków)
ALTER TABLE clients
ADD address2 VARCHAR(255) AFTER address;
-- 5. Przesuń pole state tak, aby było za polem city 
ALTER TABLE clients
MODIFY state CHAR(2) NOT NULL AFTER city;
-- 6. Dodaj na początku pole cust_id, całkowite, klucz podstawowy
ALTER TABLE clients
ADD cust_id INT NOT NULL AUTO_INCREMENT PRIMARY KEY FIRST;
-- 7. Zmień nazwę pola address na address1 jednocześnie zwiększając ilość znaków do 50
ALTER TABLE clients
CHANGE address address1 VARCHAR(50);
-- 8. Zmień nazwę pola status na active jednocześnie zmieniając jego typ: powinien być to typ wyliczeniowy (enum) o dwóch wartościach 'AC' oraz 'IA'
ALTER TABLE clients
CHANGE status active ENUM('AC', 'IA');
-- 9. Zakładamy, że w tabeli mamy (dużo) danych. Decydujemy zmienić typ pola activ i wartości na 'yes' dla 'AC' oraz 'no' dla 'IA'. (najpierw zmień typ poszerzając wartości enum, potem zmień dane w tabeli, potem zmień typu enum zawężając wartości)
ALTER TABLE clients
MODIFY active ENUM('AC', 'IA', 'yes', 'no');

UPDATE clients
SET active = 'yes'
WHERE active = 'AC';

UPDATE clients
SET active = 'no'
WHERE active = 'IA';

ALTER TABLE clients
MODIFY active ENUM('yes', 'no');
-- 10. Usuń pole client_type
ALTER TABLE clients
DROP client_type;
-- 11.Ustaw domyślną wartość state na 'LA' oraz domyślną wartość city na 'New Orleans'
ALTER TABLE clients
ALTER state SET DEFAULT 'LA',
ALTER city SET DEFAULT 'New Orleans';
-- 12. dodaj więzy: dopuszczalne wartości pola state to LA, CO, KY,CA
-- UPDATE clients
-- SET state = 'LA'
-- WHERE state = '';

ALTER TABLE clients
ADD CONSTRAINT check_state
CHECK (state IN ('LA', 'CO', 'KY', 'CA'));
-- 13. Dodaj więzy: wartości w polu zip nie mogą się powtarzać.
ALTER TABLE clients
ADD CONSTRAINT unique_zip UNIQUE (zip);
-- 14. Jednak chcemy, aby wartosci w polu zip się powtarzały.
ALTER TABLE clients
DROP INDEX unique_zip;
-- 15. usuń domyślną wartość dla city
ALTER TABLE clients
ALTER city DROP DEFAULT;
-- 16. Zmień nazwę pola cust_id na client_id.
-- ALTER TABLE clients
-- RENAME COLUMN cust_id TO client_id;

ALTER TABLE clients
CHANGE cust_id client_id INT NOT NULL AUTO_INCREMENT;

-- 17. Czy mamy jakieś indeksy w tabeli? 
SHOW INDEX FROM clients;

-- 18. Dodaj index na polu city
CREATE INDEX index_city
ON clients(city); 
-- 19. Dodaj unikatowy index na polu name
CREATE UNIQUE INDEX index_name
ON clients(name);
-- 20. Utwórz index na polach address1 i address2
CREATE INDEX index_address
ON clients(address1, address2);
-- 21. Zmień nazwę tabeli clients na client_addresses
RENAME TABLE clients TO client_addresses;
-- 22. Usuń index z pól address1 i address2
ALTER TABLE client_addresses
DROP index index_address;
-- 23. Przenieś tabelę client_addresses do dowolnej innej bazy danych
CREATE Database inna;

