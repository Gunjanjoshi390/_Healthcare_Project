
CREATE DATABASE healthcare;
USE healthcare;

CREATE TABLE doctor (
 doctor_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100),
 password VARCHAR(100),
 specialization VARCHAR(100)
);

CREATE TABLE patient (
 patient_id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100),
 email VARCHAR(100),
 password VARCHAR(100),
 age INT
);

CREATE TABLE appointment (
 appointment_id INT AUTO_INCREMENT PRIMARY KEY,
 doctor_id INT,
 patient_id INT,
 date DATE,
 time VARCHAR(20),
 status VARCHAR(20)
);
