<?php
    function connect_db(){
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $db_name = 'school_management_system';
        
        $connection = mysqli_connect($host, $user, $pass, $db_name);

        if($connection){
            echo "Login succesfully";
        }
        return $connection;
    }

    connect_db();
?>