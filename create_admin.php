<?php

include 'db.php';

$password = password_hash("Admin@123", PASSWORD_DEFAULT);

$sql = "INSERT INTO users(

full_name,
father_name,
dob,
gender,
mobile,
email,
aadhaar,
nationality,
category,
address,
state,
pincode,
education,
percentage,
password,
role

)

VALUES(

'Admin',
'System',
'2000-01-01',
'Male',
'9999999999',
'admin@gmail.com',
'123456789012',
'India',
'General',
'Admin Office',
'Karnataka',
'560001',
'Graduate',
'100',

'$password',

'admin'

)";

if($conn->query($sql)){
    echo "Admin Created Successfully";
}else{
    echo $conn->error;
}

?>