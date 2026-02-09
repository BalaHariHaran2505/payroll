CREATE DATABASE payroll_db;
USE payroll_db;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100) UNIQUE,
  password VARCHAR(255),
  role ENUM('admin','employee') DEFAULT 'employee'
);

CREATE TABLE employees (
  emp_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  department VARCHAR(50),
  salary INT,
  FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE tasks (
  task_id INT AUTO_INCREMENT PRIMARY KEY,
  emp_id INT,
  title VARCHAR(100),
  status VARCHAR(20),
  due_date DATE
);

CREATE TABLE performance (
  emp_id INT,
  score INT
);

CREATE TABLE payroll (
  emp_id INT,
  month VARCHAR(20),
  net_salary INT
);
