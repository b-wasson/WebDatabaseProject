DROP DATABASE IF EXISTS StoreDB;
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


LOAD DATA INFILE 'C:/xampp/htdocs/project/customers.csv'
INTO TABLE Customer
FIELDS TERMINATED BY ',' ENCLOSED BY '"'
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES;

LOAD DATA INFILE 'C:/xampp/htdocs/project/items.csv'
INTO TABLE Items
FIELDS TERMINATED BY ',' ENCLOSED BY '"'
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES;

LOAD DATA INFILE 'C:/xampp/htdocs/project/orders.csv'
INTO TABLE Orders
FIELDS TERMINATED BY ',' ENCLOSED BY '"'
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES;

LOAD DATA INFILE 'C:/xampp/htdocs/project/orderitems.csv'
INTO TABLE OrderItems
FIELDS TERMINATED BY ',' ENCLOSED BY '"'
LINES TERMINATED BY '\r\n'
IGNORE 1 LINES;