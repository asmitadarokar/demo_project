<?php
require_once('../db.php');
// require_once('../config.php');
require_once dirname(__DIR__) . '/../config.php';
require_once('../Get_data.php');
if (isset($_POST)) {
    session_start();
    // To Store Slider
    if (isset($_POST['add'])) {
        $heading = trim($_POST["heading"]);
        $sub_heading = trim($_POST["sub_heading"]);
        $header_id = $_POST["header_id"];
        $description = trim($_POST["description"]);
        $btn_text =trim($_POST['btn_text']);
        $btn_link =trim($_POST['btn_link']);
        $status = $_POST["status"];
        if($heading ==='' || !preg_match("/^[a-zA-Z]+$/", $heading )){
            $_SESSION['flash_message'] = "Invalid heading";
            $_SESSION['flash_type'] = "danger";
        }
        if($sub_heading ==='' || !preg_match("/^[a-zA-Z]+$/", $sub_heading )){
            $_SESSION['flash_message'] = "Invalid sub heading";
            $_SESSION['flash_type'] = "danger";
        }

        if($_FILES["slider_image"]){
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($_FILES["slider_image"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["slider_image"]["tmp_name"]);
            if($check !== false) {
                if (move_uploaded_file($_FILES["slider_image"]["tmp_name"], $target_file)) {
                    $image_name= htmlspecialchars( basename( $_FILES["slider_image"]["name"]));
                } 
            } else {
                $_SESSION['flash_message'] = "File is not an image.";
                $_SESSION['flash_type'] = "danger";
            }
        }
         $sdata = array(
            'header_id' =>$header_id,
            'heading' => $heading,
            'sub_heading'=> $sub_heading,
            'description'=>$description,
            'button_text'=>$btn_text,
            'button_link' => $btn_link,
            'status' => $status,
            'image'=> $image_name );
        $last_id = $ob->add_slider($sdata);
        if($last_id>0){
            $_SESSION['flash_message'] = "Header Data Added Successfully.";
            $_SESSION['flash_type'] = "success";
        }
        else{
             $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";   
        }
        $redir = ADMIN_BASE_URL.'sliders/list.php';
        header("Location:  $redir");
        exit();
    }
    // To Edit Slider
     if (isset($_POST['edit'])) {
        $id = trim($_POST["hidd_sid"]);
        $heading = trim($_POST["heading"]);
        $sub_heading = trim($_POST["sub_heading"]);
        $header_id = $_POST["header_id"];
        $description = trim($_POST["description"]);
        $btn_text =trim($_POST['btn_text']);
        $btn_link =trim($_POST['btn_link']);
        $status = $_POST["status"];
        if($heading ==='' || !preg_match("/^[a-zA-Z]+$/", $heading )){
            $_SESSION['flash_message'] = "Invalid heading";
            $_SESSION['flash_type'] = "danger";
        }
        if($sub_heading ==='' || !preg_match("/^[a-zA-Z]+$/", $sub_heading )){
            $_SESSION['flash_message'] = "Invalid sub heading";
            $_SESSION['flash_type'] = "danger";
        }
        
        if($_FILES["slider_image"]["name"]){
            $target_dir = "../uploads/";
            $target_file = $target_dir . basename($_FILES["slider_image"]["name"]);
            $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
            $check = getimagesize($_FILES["slider_image"]["tmp_name"]);
            if($check !== false) {
                if (move_uploaded_file($_FILES["slider_image"]["tmp_name"], $target_file)) {
                    $image_name= htmlspecialchars( basename( $_FILES["slider_image"]["name"]));
                } 
            } else {
                $_SESSION['flash_message'] = "File is not an image.";
                $_SESSION['flash_type'] = "danger";
            }
        }else{
            $image_name=$_POST["hidden_img"];
        }
         $up_data = array(
            'header_id' =>$header_id,
            'heading' => $heading,
            'sub_heading'=> $sub_heading,
            'description'=>$description,
            'button_text'=>$btn_text,
            'button_link' => $btn_link,
            'status' => $status,
            'image'=> $image_name,
            'id'=> $id );
            
        $updated_id = $ob->update_slider_data($up_data);
        if($updated_id>0){
            $_SESSION['flash_message'] = "Slider Data Updated Successfully.";
            $_SESSION['flash_type'] = "success";
        }
        else{
             $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";   
        }
        $redir = ADMIN_BASE_URL.'sliders/list.php';
        header("Location:  $redir");
        exit();
    }
    // To Delete Slider
    if(isset($_POST['delete_slider'])){
        $id = (int)$_POST['hidden_id'];
        
        $deleted_id = $ob->delete_slider_data($id);
        if($deleted_id>0){
            $_SESSION['flash_message'] = "Slider Data Deleted Successfully.";
            $_SESSION['flash_type'] = "success";
        }
        else{
            $_SESSION['flash_message'] = "Something went Wrong.";
            $_SESSION['flash_type'] = "danger";   
        }
        $redir = ADMIN_BASE_URL.'sliders/list.php';
        header("Location:  $redir");
        exit();
    }
}

?>