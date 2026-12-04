CREATE DATABASE IF NOT EXISTS StoreDB;
USE StoreDB; 

CREATE TABLE Customer (
    CustomerId int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    Name VARCHAR(100) NOT NULL, 
    Email VARCHAR(100) NOT NULL UNIQUE,
    Password VARCHAR(100) NOT NULL
);

CREATE TABLE Items  (
    id int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL
);

CREATE TABLE Orders ( 
    OrderId int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    CustomerId int NOT NULL,
    OrderDate TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (CustomerId) REFERENCES Customer(CustomerId)
);

CREATE TABLE OrderItems ( 
    OrderItemId int PRIMARY KEY AUTO_INCREMENT NOT NULL,
    OrderId int NOT NULL,
    ItemId int NOT NULL,
    Quantity int NOT NULL,
    FOREIGN KEY (OrderId) REFERENCES Orders(OrderId),
    FOREIGN KEY (ItemId) REFERENCES Items(id)
);

INSERT INTO Customer (Name, Email) VALUES ('Test User', 'test@example.com');
INSERT INTO items (name, price) VALUES ('Bananas', 1.99), ('Apples', 2.49), ('Silver Star Necklace', 60.00), ('Purple Crystal Necklace', 61.99), ('Silver Star Ring', 99.99), ('Set of 3 Rings', 120.00);
INSERT INTO Orders (CustomerId) VALUES (1);
INSERT INTO OrderItems (OrderId, ItemId, Quantity) VALUES (1, 1, 3), (1, 2, 2);
