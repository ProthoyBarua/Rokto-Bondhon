CREATE DATABASE IF NOT EXISTS blood_donation CHARACTER SET utf8mb4;
USE blood_donation;
CREATE TABLE IF NOT EXISTS donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  mobile VARCHAR(20) NOT NULL,
  blood_group VARCHAR(3) NOT NULL,
  district VARCHAR(50) NOT NULL,
  gender VARCHAR(10) NOT NULL,
  donation_date DATE NULL
);
