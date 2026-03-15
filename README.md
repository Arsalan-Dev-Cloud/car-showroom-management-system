Create the Data Base name "showroom" in the phpmyadmin panel and run qery step by step OR you can use the database.sql file.



------------------------------------------------------------------------------------------------------------------------
1.For Login Form, Forgot password Form and for Signup Form use this single query:-
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone_number VARCHAR(15) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-------------------------------------------------------------------------------------------------------------------------



2.For Car regestration use this MySql query:-
CREATE TABLE car_registration (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    car_model VARCHAR(50) NOT NULL,
    car_year INT NOT NULL,
    car_color VARCHAR(30) NOT NULL,
    remarks TEXT,
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
-------------------------------------------------------------------------------------------------------------------------


3.For Contact Form use this MySql query:-
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    message_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
--------------------------------------------------------------------------------------------------------------------------



4.For Test Drive Form use this MySql query:-
CREATE TABLE test_drive (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    contact_number VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL,
    car_model VARCHAR(50) NOT NULL,
    preferred_date DATE NOT NULL,
    preferred_time TIME NOT NULL,
    address TEXT,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
--------------------------------------------------------------------------------------------------------------------------



After all things done:- Open first page of Website by this link "http://localhost/Showroom%20Project/Main_Pages/login.html".
--------------------------------------------------------------------------------------------------------------------------