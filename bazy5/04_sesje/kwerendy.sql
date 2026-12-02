-- − Zapytanie 1: wybierające jedynie imię i nazwisko diagnosty laboratoryjnego z tabeli Diagnosta posortowane malejąco według nazwiska
SELECT imie, nazwisko
FROM Diagnosta
ORDER BY nazwisko DESC;
-- − Zapytanie 2: zliczające liczbę zleceń pogrupowanych po datach (bez uwzględnienia godziny). Wybierane są jedynie daty i liczby zleceń
SELECT DATE(data), COUNT(*)
FROM zlecenie
GROUP BY DATE(data);
-- − Zapytanie 3: wybierające jedynie daty zleceń dla pacjenta o nazwisku Nowicki. Należy posłużyć się relacją
SELECT zlecenie.data
FROM zlecenie INNER JOIN pacjent ON zlecenie.idpacjenta=pacjent.id
WHERE nazwisko = 'Nowicki';
-- − Zapytanie 4: wybierające jedynie imię, nazwisko oraz pesel pacjenta z tabeli Pacjent, datę z tabeli Zlecenie, datę i plik z tabeli Wynik. Należy posłużyć się relacją i odpowiednim rodzajem złączenia. Wybierane są wszystkie zlecenia niezależenie od tego czy jest im przypisany wynik
SELECT imie, nazwisko, pesel, zlecenie.data AS data_zlecenia, wynik.data AS data_wyniku, plik
FROM pacjent 
INNER JOIN zlecenie ON pacjent.id=zlecenie.idpacjenta
LEFT JOIN wynik ON zlecenie.id=wynik.idzlecenia;
