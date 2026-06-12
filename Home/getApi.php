<?php
require_once dirname(__DIR__) . '/admin/db.php';
require_once dirname(__DIR__) . '/Home/Get_dashboard_data.php';
header('Content-Type: application/json');
if(isset($_POST)){
    if(isset($_POST['id'])){
        // echo 'okk..'; exit;
        $head_id= $_POST['id'];
        $slider_data = $dashboard_ob->get_slider_by_headerid($head_id);
        if(count($slider_data)>0){
        $res= array('status'=>'success','data'=>$slider_data);
        }
        else{
            $res= array('status'=>'error','data'=>'');
        }
        echo json_encode($res); exit;
        // return json_encode($slider_data);
    }
    if(isset($_POST['slid_id'])){
        $sid= $_POST['slid_id'];
        $slider_data = $dashboard_ob->get_slider_by_id($sid);
        if(count($slider_data)>0){
            $res= array('status'=>'success','data'=>$slider_data);
        }
        else{
            $res= array('status'=>'error','data'=>'');
        }
        echo json_encode($res); exit;
        // return json_encode($slider_data);
    }
}

?>