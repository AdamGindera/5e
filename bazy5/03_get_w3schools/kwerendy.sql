-- A. wybiera wszystkie towary (ProductID, ProduktName, Price)
SELECT ProductID, ProductName, Price
FROM products;
-- B wybiera wszystkie zamówienia towaru o id 1 (ProductID): OrderDate, Quantity
SELECT ProductID, OrderDate, Quantity
FROM order_details INNER JOIN orders ON order_details.OrderID=orders.OrderID
WHERE ProductID = 1;
-- C. wybiera wszystkie towary (ProductID, ProduktName, Price) o cenie pomiędzy 10 a 100
SELECT ProductID, ProductName, Price
FROM products
WHERE price BETWEEN 10 AND 100;