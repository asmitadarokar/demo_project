<?php require_once('../common_header.php');
$all_headers= $ob->get_headers();
require_once('../get_data.php'); 
if (isset($_GET['id']) || !empty($_GET['id'])) {
    $sdata =$ob->get_slider_by_id($_GET['id']);
    // echo '<pre>'; print_r($sdata);
}
?>
<div class="container"> <div class="card"> 
    <h2>Edit Slider</h2> 
    <form method="post" action="<?php echo ADMIN_BASE_URL.'sliders/crud_slider.php';?>" enctype="multipart/form-data"> 
         <div class="form-group"> 
            <label>Select Header</label> 
            <select name="header_id" required> 
                <option value=""> -- Select Header -- </option>
                <?php
                    if(!empty($all_headers)){
                    foreach ($all_headers as $hkey => $hval) {
                    if($hval['status']==1){
                ?>
                <option value="<?php echo $hval['id'];?>" <?php echo ($sdata['header_id'] == $hval['id']) ? 'selected' : ''; ?>> <?php echo $hval['name'];?> </option> 
                <?php } } }?>
            </select> 
        </div> 
        <div class="form-group"> 
            <label>Heading</label> 
            <input type="text" name="heading" value="<?php echo $sdata['heading'];?>" placeholder="Enter Heading" required> 
            <input type="hidden" name="hidd_sid" value="<?php echo $sdata['sid'];?>" class="text">
        </div> 
        <div class="form-group"> 
            <label>Sub Heading</label> 
            <input type="text" name="sub_heading" value="<?php echo $sdata['sub_heading'];?>" placeholder="Enter Sub Heading" required> 
        </div> 
        <div class="form-group"> 
            <label>Description</label> 
            <textarea name="description" cols="80" rows="5"><?php echo $sdata['description'];?></textarea>
        </div> 
         <div class="form-group"> 
            <label>Image</label> 
            <input type="file" name="slider_image"> 
            <input type="hidden" name="hidden_img" value="<?php echo $sdata['image'];?>" class="text">
        </div> 
        <div class="form-group"> 
            <label>Button Text</label> 
            <input type="text" name="btn_text" value="<?php echo $sdata['button_text'];?>" placeholder="Enter Button Text" required> 
        </div> 
         <div class="form-group"> 
            <label>Button Link</label> 
            <input type="text" name="btn_link" value="<?php echo $sdata['button_link'];?>" placeholder="Enter Button Link" required> 
        </div> 
       
        <div class="form-group"> 
            <label>Status</label> 
            <select name="status"> 
               <option value="1" <?php echo ($sdata['s_status'] == 1) ? 'selected' : ''; ?>>Active</option>
               <option value="0" <?php echo ($sdata['s_status'] != 1) ? 'selected' : ''; ?>>Inactive</option>
            </select> 
        </div> 
        <button type="submit" name="edit" value="save" class="btn save-btn"> Update Slider </button> 
        <a href="<?php echo ADMIN_BASE_URL.'sliders/list.php';?>" class="btn cancel-btn"> Back </a> 
    </form> 
</div>

<?php require_once('../common_footer.php'); ?>
