<?php
class Database{
    private static $pdo;
    public static function db_connection(){
        if(!self::$pdo){
            $host = 'localhost';
            $port = 3308;
            $dbname = 'demo_project';
            $username = 'root';
            $password = '';

            // try {
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname";
                self::$pdo = new PDO($dsn, $username, $password,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
                // echo "Connected to the database successfully!";

            // } 
            // catch (PDOException $e) {
            //     die("Connection failed: " . $e->getMessage());
            // }
        }
        return self::$pdo;
    }
}
?>