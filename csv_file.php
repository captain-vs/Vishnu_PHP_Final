<?php

include 'db.php';

header("Content-type:text/csv");
header("Content-disposition:attachment; filename=menu.csv");

$output=fopen("php://output", "w");
fputcsv($output, array('Id', 'Dish Name', 'Category', 'Food Type', 'Price', 'Available Date', 'Description'));
$result=$conn->query('select * from menu');

while($row=$result->fetch_assoc()){ fputcsv($output,$row); }

?>       
          