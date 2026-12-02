-- − Zapytanie 1: wybierające jedynie imiona i nazwiska osób rezerwujących wycieczki z wyżywieniem
-- typu 3 (all inclusive)
SELECT imie, nazwisko
FROM rezerwacje
WHERE wyzywienie = 3;
-- − Zapytanie 2: zliczające rezerwacje na wycieczkę o id równym 2 i wylocie z Warszawy
SELECT COUNT(*)
FROM rezerwacje
WHERE wycieczki_id = 2 AND wylot = 'Warszawa';
-- − Zapytanie 3: wybierające jedynie miejsca wycieczek i odpowiadające im imiona i nazwiska
-- rezerwujących. Należy posłużyć się relacją
SELECT miejsce, imie, nazwisko
FROM wycieczki INNER JOIN rezerwacje ON wycieczki.id=rezerwacje.wycieczki_id;
-- − Zapytanie 4: wybierające jedynie miejsca wycieczek i sumujące liczbę osób, dla których została
-- zarezerwowana wycieczka. Jedna osoba (jeden rekord) może rezerwować wycieczkę dla kilku osób.
-- Należy posłużyć się relacją i grupowaniem
SELECT miejsce, COUNT()