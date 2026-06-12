<?php require_once('../common_header.php');
$all_headers= $ob->get_headers();
?>
<div class="container"> <div class="card"> 
    <h2>Add Slider</h2> 
    <form method="post" action="<?php echo ADMIN_BASE_URL.'sliders/crud_slider.php';?>" enctype="multipart/form-data"> 
         <div class="form-group"> 
            <label>Select Header</label> 
            <select name="header_id" required> 
                <option value=""> -- Select Header -- </option>
                <?php
                    if(!empty($all_headers)){
                    foreach ($all_headers as $hkey => $hvalue) {
                    if($hvalue['status']==1){
                ?>
                <option value="<?php echo $hvalue['id'];?>"> <?php echo $hvalue['name'];?> </option> 
                <?php } } }?>
            </select> 
        </div> 
        <div class="form-group"> 
            <label>Heading</label> 
            <input type="text" name="heading" placeholder="Enter Heading" required> 
        </div> 
        <div class="form-group"> 
            <label>Sub Heading</label> 
            <input type="text" name="sub_heading" placeholder="Enter Sub Heading" required> 
        </div> 
        <div class="form-group"> 
            <label>Description</label> 
            <textarea name="description" cols="80" rows="5"></textarea>
        </div> 
         <div class="form-group"> 
            <label>Image</label> 
            <input type="file" name="slider_image" required> 
        </div> 
        <div class="form-group"> 
            <label>Button Text</label> 
            <input type="text" name="btn_text" placeholder="Enter Button Text" required> 
        </div> 
         <div class="form-group"> 
            <label>Button Link</label> 
            <input type="text" name="btn_link" placeholder="Enter Button Link" required> 
        </div> 
       
        <div class="form-group"> 
            <label>Status</label> 
            <select name="status"> 
                <option value="1"> Active </option> 
                <option value="0"> Inactive </option> 
            </select> 
        </div> 
        <button type="submit" name="add" value="save" class="btn save-btn"> Save Slider </button> 
        <a href="<?php echo ADMIN_BASE_URL.'sliders/list.php';?>" class="btn cancel-btn"> Back </a> 
    </form> 
</div>

<?php require_once('../common_footer.php'); ?>
