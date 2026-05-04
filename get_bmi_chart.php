<?php
include 'connectdb.php';

$sql = "SELECT 
  CASE
    WHEN bmi < 18.5 THEN 'ผอม'
    WHEN bmi BETWEEN 18.5 AND 22.9 THEN 'ปกติ'
    WHEN bmi BETWEEN 23 AND 24.9 THEN 'น้ำหนักเกิน'
    ELSE 'อ้วน'
  END AS category,
  COUNT(*) as total
FROM bmi_records
GROUP BY category";

$result = mysqli_query($conn, $sql);

$data = [];

while($row = mysqli_fetch_assoc($result)){
    $data[] = $row;
}

echo json_encode($data);
?>