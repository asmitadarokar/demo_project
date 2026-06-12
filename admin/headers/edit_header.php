<?php require_once('../common_header.php'); 
require_once('../get_data.php'); 
if (isset($_GET['id']) || !empty($_GET['id'])) {
    $hdata =$ob->get_header_by_id($_GET['id']);
}
?>

<div class="container"> <div class="card"> 
    <h2>Edit Header</h2> 
    <form method="post" action="<?php echo ADMIN_BASE_URL.'headers/crud_header.php';?>" enctype="multipart/form-data"> 
        <div class="form-group"> 
            <label>Header Name</label> 
            <input type="text" name="name" value="<?php echo $hdata['name'];?>" placeholder="Enter Header Name" required>
            <input type="hidden" name="hidd_id" value="<?php echo $hdata['id'];?>" class="text">
        </div> 
        <div class="form-group"> 
            <label>Header Icon</label> 
            <input type="file" name="icon"> 
            <input type="hidden" name="hidden_icon" value="<?php echo $hdata['icon'];?>" class="text">
        </div> 
        <div class="form-group"> 
            <label>Status</label> 
            <select name="status"> 
                <option value="1" <?php echo ($hdata['status'] == 1) ? 'selected' : ''; ?>>Active</option>
                <option value="0" <?php echo ($hdata['status'] != 1) ? 'selected' : ''; ?>>Inactive</option>
            </select> 
        </div>
        <button type="submit" name="edit" value="save" class="btn save-btn"> Update Header </button> 
        <a href="<?php echo ADMIN_BASE_URL.'headers/list.php';?>" class="btn cancel-btn"> Back to list </a> 
    </form> 
</div>

<?php require_once('../common_footer.php'); ?>
