<?php
include "../conn.php";
$product="CREATE TABLE product (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  price DECIMAL(5,2) NOT NULL)";
$seller="CREATE TABLE seller(
 id INT PRIMARY KEY AUTO_INCREMENT,
 name VARCHAR(255) NOT NULL,
 gender VARCHAR(255) NOT NULL,
 age  INT NOT NULL)
";
$user="CREATE TABLE user (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) NOT NULL,
  gender VARCHAR(255) NOT NULL,
  total_spend DECIMAL(5,2) NOT NULL,
  product_id INT NOT NULL,
  FOREIGN KEY(product_id) REFERENCES product(id),
  seller_id INT NOT NULL,
  FOREIGN KEY(seller_id) REFERENCES seller(id),
  create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)";
try{
  $tb_product=mysqli_query($conn,$product);
  $tb_seller=mysqli_query($conn,$seller);
  $tb_user=mysqli_query($conn,$user);
  echo"Create Database Sucessfully!!!";
}
catch(mysqli_sql_exception $e){
  echo $e;
}


?>