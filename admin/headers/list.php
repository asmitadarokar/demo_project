<?php require_once('../common_header.php'); 
$all_headers= $ob->get_headers();
session_start();
?>
<div class="container">

    <div class="card">
        
        <div class="header">
            <h2>Header Listing</h2>
            <?php if (isset($_SESSION['flash_message'])): ?>
                <div class="alert_div">
                    <div class="alert <?php echo $_SESSION['flash_type']; ?>">
                        <?php 
                            echo $_SESSION['flash_message']; 
                            unset($_SESSION['flash_message']);
                            unset($_SESSION['flash_type']);
                        ?>
                    </div>
                </div>
            <?php endif; ?>
            <a href="<?php echo ADMIN_BASE_URL."headers/add_header.php";?>" class="btn">
            + Add Category
            </a>
        </div>

        <table>

            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Icon</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
             <?php 
            if(!empty($all_headers)){
                $sr=1;
               foreach ($all_headers as $hkey => $hvalue) {
            if($hvalue['status']==1){
            ?>
            <tr>
                <td><?=$sr++;?></td>
                <td><?php echo $hvalue['name'];?></td>
                <td><?php echo $hvalue['icon'];?></td>
                <td>
                    <?php
                    if($hvalue['status']==1){
                        echo 'Acive';
                    }else{ echo 'Inacive';}
                    ?>
                </td>
                <td>
                    <a href="<?php echo ADMIN_BASE_URL."headers/edit_header.php?id=".$hvalue['id'];?>" class="edit">Edit</a>

                    <form action="<?php echo ADMIN_BASE_URL.'headers/crud_header.php';?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this Header?');" style="display:inline;">
                        <input type="hidden" name="hidden_id" value="<?php echo $hvalue['id']; ?>">
                        <button type="submit" name="delete_header" value="delete" class="delete">Delete</button>
                    </form>
                </td>
            </tr>
            <?php } 
                }
                } ?>

        </table>

    </div>

</div>

<?php require_once('../common_footer.php'); ?>
