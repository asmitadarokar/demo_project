<?php
require_once dirname(__DIR__) . '/admin/db.php';
// require_once('../admin/db.php');
    class Get_dashboard_data{
        private $pdo;
        public function __construct(){
            $this->pdo=Database::db_connection();
        }
         public function get_all_headers(){
            $stmt = $this->pdo->query('SELECT * FROM header_tbl WHERE status = 1');
            return $stmt->fetchAll();
        }
        public function get_slider_by_headerid($id){
            $stmt = $this->pdo->prepare("SELECT * FROM slider_tbl 
                WHERE header_id = :header_id AND status = 1 ");
                $stmt->execute([':header_id' => $id]);
            return $stmt->fetchAll();
          
        }
        public function get_slider_by_id($id){
            $stmt = $this->pdo->prepare("SELECT * FROM slider_tbl 
            WHERE id = :id AND status = 1 ");
            $stmt->execute([':id' => $id]);
            // return $stmt->fetchAll();
             return $item = $stmt->fetch(PDO::FETCH_ASSOC);
          
        }

    }
    $dashboard_ob = new Get_dashboard_data();
    // print_r($dashboard_ob->get_all_headers());

?>