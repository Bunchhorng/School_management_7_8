<?php
    function connect_db(){
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db_name = 'shool_management_system';
        
        $connection = mysqli_connect($host, $user, $pass, $db_name);

        if(!$connection){
            die("Database connection failed.");
        }

        $connection->set_charset("utf8mb4");
        
        return $connection;
    }

    
?>