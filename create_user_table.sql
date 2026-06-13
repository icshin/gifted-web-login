CREATE DATABASE IF NOT EXISTS ishin_db
CHARACTER SET utf8mb4;

USE ishin_db;

CREATE TABLE users (
    ID VARCHAR(50) PRIMARY KEY,
    password VARCHAR(100) NOT NULL
);

INSERT INTO users VALUES
('admin', '1234'),
('ishin', 'ishin');
