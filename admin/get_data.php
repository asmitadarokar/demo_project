<?php
require_once('db.php');
    class Get_data{
            private $pdo;
        public function __construct(){
            $this->pdo=Database::db_connection();
        }
        // Query for Header start
        public function get_headers(){
            $stmt = $this->pdo->query('SELECT * FROM header_tbl');
            return $stmt->fetchAll();
        }
        public function add_header($name,$status,$file_name){
            $sql = "INSERT INTO header_tbl (name,status,icon) VALUES (?, ?, ?)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$name, $status, $file_name]);
            return $this->pdo->lastInsertId();
        }
        public function get_header_by_id($id){
            $stmt = $this->pdo->prepare("SELECT * FROM header_tbl WHERE id = ?");
            $stmt->execute([$id]);
            return $item = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function update_header_data($data){
            $sql = "UPDATE header_tbl SET name = :name, icon = :icon, status= :status WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
           return $stmt->execute($data);
        }
        public function delete_header_data($id){
            $sql = "UPDATE header_tbl SET status = 0 WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
             $stmt->execute([$id]);
            // $stmt->execute($id);
            return $stmt->rowCount();
        }
        // Query for Header end
        // Query for Slider start
        public function get_sliders(){
            $stmt = $this->pdo->query('SELECT *, s.id as sid,s.status as s_status FROM slider_tbl s LEFT JOIN header_tbl h on h.id=s.header_id');
            return $stmt->fetchAll();
        }
        public function add_slider($data_slider){
            $sql = "INSERT INTO slider_tbl (header_id, heading, sub_heading, description, button_text, button_link, status, image) VALUES (:header_id, :heading, :sub_heading, :description, :button_text, :button_link, :status, :image)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($data_slider);
            return $this->pdo->lastInsertId();
        }
        public function get_slider_by_id($id){
            $stmt = $this->pdo->prepare("SELECT *, s.id as sid,s.status as s_status FROM slider_tbl s LEFT JOIN header_tbl h on h.id=s.header_id WHERE s.id = ?");
            $stmt->execute([$id]);
            return $item = $stmt->fetch(PDO::FETCH_ASSOC);
        }
        public function update_slider_data($up_data){
            $sql = "UPDATE slider_tbl SET 
            header_id   = :header_id, 
            heading     = :heading, 
            sub_heading = :sub_heading, 
            description = :description, 
            button_text = :button_text, 
            button_link = :button_link, 
            status      = :status, 
            image       = :image 
            WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($up_data);
        }
        public function delete_slider_data($id){
            $sql = "UPDATE slider_tbl SET status = 0 WHERE id = ?";
            $stmt = $this->pdo->prepare($sql);
             $stmt->execute([$id]);
            // $stmt->execute($id);
            return $stmt->rowCount();
        }
        // Query for Slider end
    }
    $ob=new Get_data();
    // print_r($ob->get_members());

?>