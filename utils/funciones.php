<?php

function consolas($conn){
    $sqlquery = "SELECT * FROM consolas";
    $result = $conn->query($sqlquery);
    return $result->fetch_all(MYSQLI_ASSOC);
}

function categoria_particular($conn, $tabla, $id){
    $sqlquery = "SELECT * FROM " . $tabla . " WHERE id= " . $id . ";";
    $result = $conn->query($sqlquery);
    return $result->fetch_all(MYSQLI_ASSOC);
}
?>