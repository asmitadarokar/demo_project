<?php require_once('../common_header.php'); 
$all_slider = $ob->get_sliders();
session_start();
?>
<div class="container">

    <div class="card">
        
        <div class="header">
            <h2>Slider Listing</h2>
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
            <a href="<?php echo ADMIN_BASE_URL."sliders/add_slider.php";?>" class="btn">
            + Add Category
            </a>
        </div>

        <table>

            <tr>
                <th>ID</th>
                <th>Header Name</th>
                <th>Heading</th>
                <th>Sub Heading</th>
                <!-- <th>Description</th> -->
                <th>Button Text</th>
                <th>Button Link </th>
                <th>Status</th>
                <th>Action</th>
            </tr>
             <?php 
            if(!empty($all_slider)){
                $sr=1;
               foreach ($all_slider as $skey => $svalue) {
            if($svalue['s_status']==1){
            ?>
            <tr>
                <td><?=$sr++;?></td>
                <td><?php echo $svalue['name'];?></td>
                <td><?php echo $svalue['heading'];?></td>
                <td><?php echo $svalue['sub_heading'];?></td>
                <!-- <td><?php // echo $svalue['description'];?></td> -->
                <td><?php echo $svalue['button_text'];?></td>
                 <td><?php echo $svalue['button_link'];?></td>
                <td>
                    <?php
                    if($svalue['s_status']==1){
                        echo 'Acive';
                    }else{ echo 'Inacive';}
                    ?>
                </td>
                <td>
                    <a href="<?php echo ADMIN_BASE_URL."sliders/edit_slider.php?id=".$svalue['sid'];?>" class="edit">Edit</a>

                    <form action="<?php echo ADMIN_BASE_URL.'sliders/crud_slider.php';?>" method="POST" onsubmit="return confirm('Are you sure you want to delete this Slider?');" style="display:inline;">
                        <input type="hidden" name="hidden_id" value="<?php echo $svalue['sid']; ?>">
                        <button type="submit" name="delete_slider" value="delete" class="delete">Delete</button>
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
