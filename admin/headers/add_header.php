<?php require_once('../common_header.php'); ?>

<div class="container"> <div class="card"> 
    <h2>Add Header</h2> 
    <form method="post" action="<?php echo ADMIN_BASE_URL.'headers/crud_header.php';?>" enctype="multipart/form-data"> 
        <div class="form-group"> 
            <label>Header Name</label> 
            <input type="text" name="name" placeholder="Enter Header Name" required> 
        </div> 
        <div class="form-group"> 
            <label>Header Icon</label> 
            <input type="file" name="icon" required> 
        </div> 
        <div class="form-group"> 
            <label>Status</label> 
            <select name="status"> 
                <option value="1"> Active </option> 
                <option value="0"> Inactive </option> 
            </select> 
        </div> 
        <button type="submit" name="add" value="save" class="btn save-btn"> Save Header </button> 
        <a href="<?php echo ADMIN_BASE_URL.'headers/list.php';?>" class="btn cancel-btn"> Back </a> 
    </form> 
</div>

<?php require_once('../common_footer.php'); ?>
