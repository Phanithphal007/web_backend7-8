<?php 
include "../conn.php";
$product="INSERT INTO product (name,price) VALUES
 ('coca',1.45),
 ('work',1.25),
 ('idol',1.20),
 ('Boostong',1.20)";
$seller="INSERT INTO seller (name,gender,age) VALUES
 ('bopha','female',23),
 ('vireak','male',20),
 ('toto','male',21),
 ('miya','male',31)";

$user="INSERT INTO user(name,gender,total_spend,product_id,seller_id) VALUES
('rothana','female',10.23,3,2),
('kaka','female',11.23,2,1),
('roza','female',10.23,3,2),
('franco','male',40.23,4,3)";
try{
    $tb_product=mysqli_query($conn,$product);
    $tb_seller=mysqli_query($conn,$seller);
    $tb_user=mysqli_query($conn,$user);
    echo "INsert DataBase Sucessfully!!";
}catch(mysqli_sql_exception $e){
    echo $e->getMessage();
}

?>