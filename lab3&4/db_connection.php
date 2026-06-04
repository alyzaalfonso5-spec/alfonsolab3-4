<?php
function OpenCon(){
    $conn=new mysqli(
        "localhost",
        "root",
        "",
        "signup_db"
    );
    return $conn;
}
?>