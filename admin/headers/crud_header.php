<?php
require_once('../db.php');
// require_once('../config.php');
require_once dirname(__DIR__) . '/../config.php';
require_once('../Get_data.php');
if (isset($_POST)) {
    session_start();
    // To Store Header
    if (isset($_POST['add'])) {
        $name = trim($_POST["name"]);
        $status = $_POST["status"];
        if($name ==='' || !preg_match("/^[a-zA-Z]+$/", $name )){
            $_SESSION['flash_message'] = "Invalid name";
            $_SESSION['flash_type'] = "danger";

        }

        if($_FILES["icon"]){
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($_FILES["icon"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["icon"]["tmp_name"]);
            if($check !== false) {
                if (move_uploaded_file($_FILES["icon"]["tmp_name"], $target_file)) {
                    $file_name= htmlspecialchars( basename( $_FILES["icon"]["name"]));
                } 
            } else {
                $_SESSION['flash_message'] = "File is not an image.";
                $_SESSION['flash_type'] = "danger";
                // $msg = "File is not an image.";
            }
        }
        $head_obj = new Get_data();
        $last_id = $head_obj->add_header($name,$status,$file_name);
        if($last_id>0){
            $_SESSION['flash_message'] = "Header Data Added Successfully.";
            $_SESSION['flash_type'] = "success";
            // $msg ="Header Data Added Successfully.";
        }
        else{
             $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";
            //  $msg ="Something is Wrong.";   
        }
        $redir = ADMIN_BASE_URL.'headers/list.php';
        header("Location:  $redir");
        exit();
        // echo '<pre>'; print_r($msg); die;
    }
    // To Edit Headers
     if (isset($_POST['edit'])) {
        $id = trim($_POST["hidd_id"]);
        $name = trim($_POST["name"]);
        $status = $_POST["status"];
        if($name ==='' || !preg_match("/^[a-zA-Z]+$/", $name )){
            $_SESSION['flash_message'] = "Invalid name";
            $_SESSION['flash_type'] = "danger";

        }
        
        if($_FILES["icon"]["name"]){
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($_FILES["icon"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["icon"]["tmp_name"]);
            if($check !== false) {
                if (move_uploaded_file($_FILES["icon"]["tmp_name"], $target_file)) {
                    $file_name= htmlspecialchars( basename( $_FILES["icon"]["name"]));
                } 
            } else {
                $_SESSION['flash_message'] = "File is not an image.";
                $_SESSION['flash_type'] = "danger";
                // $msg = "File is not an image.";
            }
        }else{
            $file_name=$_POST["hidden_icon"];
        }
        $data = array('name' => $name,'icon'=> $file_name,'status' => $status,'id'=> $id );
        $updated_id = $ob->update_header_data($data);
        if($updated_id>0){
            $_SESSION['flash_message'] = "Header Data Updated Successfully.";
            $_SESSION['flash_type'] = "success";
        }
        else{
             $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";   
        }
        $redir = ADMIN_BASE_URL.'headers/list.php';
        header("Location:  $redir");
        exit();
    }
    // To Delete Header
    if(isset($_POST['delete_header'])){
        $id = (int)$_POST['hidden_id'];
        
        $deleted_id = $ob->delete_header_data($id);
        if($deleted_id>0){
            $_SESSION['flash_message'] = "Header Data Deleted Successfully.";
            $_SESSION['flash_type'] = "success";
        }
        else{
            $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";   
        }
        $redir = ADMIN_BASE_URL.'headers/list.php';
        header("Location:  $redir");
        exit();
        // print_r($_POST); exit;
    }
}

?>