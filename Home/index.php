<?php 
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/Home/includes/header.php';
require_once ("Get_dashboard_data.php");
$all_headers_data = $dashboard_ob->get_all_headers();
$slider_data1 = $dashboard_ob->get_slider_by_headerid(1);
?>
<!--  =========== SECTION: Div  ==================== -->
<section class="section-dla">
  <div class="container">

    <!-- Section heading -->
    <div class="section-heading">
      <h2>Transforming Ideas Into Digital Experiences</h2>
      <p>Delivering impactful learning, technology, and communication experiences that drive growth and transformation.</p>
    </div>

    <!-- =========== DESKTOP: 3-column card ==================== -->
    <div class="dla-card" id="dla-card">

      <!-- Col 1: Tabs -->
        <div class="col-tabs" id="col-tabs">
            <?php 
            if(!empty($all_headers_data)){
                $inc=0;
                $rowIndex = 0;
                foreach ($all_headers_data as $headkey => $headval) {
                
                $slides = $dashboard_ob->get_slider_by_headerid($headval['id']);
                $rowActiveClass = ($headkey === 0) ? 'active' : '';
                $url_path = BASE_URL.'admin/uploads/';
                
           ?>
            <button class="tab-btn <?php echo $rowActiveClass;?> main_head_id" data-head="<?php echo $headval['id'];?>" data-head-id="<?php echo $headval['id'];?>" id="main_head_id_<?php echo $headval['id'];?>">
            <span class="tab-icon">
                <img src="<?php echo BASE_URL.'admin/uploads/'.$headval['icon']; ?>">
            </span>
            <?php echo $headval['name']; ?>
            </button>
            <?php  } }?> 
        </div>

      <!-- Col 2: Sliders -->
      <div class="col-slider" id="col-slider">        
        <div class="slider-block active" data-cat-id="1">
          <span class="slider-block-cls">
             <?php 
              if(!empty($slider_data1)){
                $sinc=0;
                foreach ($slider_data1 as $slidekey => $slideval) {
                if($slideval['status']==1){
                $tabActive = ($slideval['id'] == 1) ? 'active' : '';
             ?>
          <div class="slide-item <?= $tabActive?> item_class_<?php echo $slideval['id'];?>" data-slide="<?php echo $slideval['id'];?>" >
            <span class="slide-eyebrow"><?php echo $slideval['heading'];?></span>
            <h3 class="slide-title"><?php echo $slideval['sub_heading'];?></h3>
            <p class="slide-desc"><?php echo $slideval['description'];?></p>
            <a href="<?php echo $slideval['button_link'];?> " class="slide-link"><?php echo $slideval['button_text'];?> <i class="bi bi-arrow-right"></i></a>
          </div>
          <?php }}}?>
          </span>
          <div class="slider-dots">
            <?php 
              if(!empty($slider_data1)){
              $sinc1=0;
              $firstImage_slide = !empty($slider_data1) ? $url_path.htmlspecialchars($slider_data1[0]['image']) : '';
              foreach ($slider_data1 as $slidekey => $slideval) {
                 $tabActive1 = ($slideval['id'] == 1) ? 'active' : '';
                 ?>
              <button class="dot dot_class_<?php echo $slideval['id'];?> <?php echo ' '. $tabActive1?>" data-slide="<?= $slideval['id']?>"></button>
            <?php } } ?>
          </div>

        </div>
      </div>
      <!-- /col-slider -->

      <!-- Col 3: Image -->
      <div class="col-image" id="col-image">
        <img id="hero-img" src="<?php echo $firstImage_slide;?>" alt="Slide visual">
      </div>

    </div>
    <!-- / card -->


    <!-- ==================== MOBILE: Accordion View ==================== -->
    <div class="dla-accordion" id="dla-accordion">

        <?php
          $rowIndex = 0;
          foreach ($all_headers_data as $hkey=> $head_val) {
              // Fetch this category's slides
              $slides = $dashboard_ob->get_slider_by_headerid($head_val['id']);
              $rowActiveClass = ($hkey === 0) ? 'active' : '';

              // First slide image used for Col 3 on load
              $url_path = BASE_URL.'admin/uploads/';
               $RowItagClass = ($hkey === 0) ? 'dash' : 'plus';
              // $firstImage = !empty($slides) ? $url_path.htmlspecialchars($slides[0]['image']) : '';
          ?>
          <div class="acc-item" data-cat-id="<?php echo $head_val['id'];?>">
            <div class="acc-header <?= $rowActiveClass ?>">
              <div class="acc-header-left">
                <span class="acc-icon">
                  <img src="<?php echo $url_path.htmlspecialchars($head_val['icon']) ?>" alt=""> 
                  </span>
                <?= htmlspecialchars($head_val['name']) ?>
              </div>
              <span class="acc-toggle"><i class="bi bi-<?=$RowItagClass?>"></i></span>
            </div>
            <div class="acc-body open">
              <div class="mob-slider">
                <?php if(!empty($slides)){
                  
                  foreach ($slides as $skey => $svalue) {
                    $ActiveRow = ($skey === 0 && $hkey === 0) ? 'active' : '';
                    $img_path = BASE_URL.'admin/uploads/'.htmlspecialchars($svalue['image']);
                  ?>
                <div class="mob-slide <?php echo $ActiveRow;?>" data-slide="<?= $svalue['id']?>"
                    style="background-image:url('<?php echo $img_path;?>')">
                  <span class="slide-eyebrow"> <?= htmlspecialchars($svalue['heading']) ?></span>
                  <h3 class="slide-title"> <?= htmlspecialchars($svalue['sub_heading']) ?></h3>
                  <a href="<?= htmlspecialchars($svalue['button_link']) ?>" class="slide-link" style="margin-top:12px"><?= htmlspecialchars($svalue['button_text']) ?> <i class="bi bi-arrow-right"></i></a>
                </div>
              <?php } } ?>
              </div>
              <div class="mob-dots-bar">
                <?php if(!empty($slides)){
                    foreach ($slides as $skey => $svalue) {
                    $ActiveClassStat = ($skey === 0) ? 'active' : '';
                    ?>
                    <button class="mob-dot <?=$ActiveClassStat?>" data-slide="<?= $svalue['id']?>"></button>
                <?php } }?>
              </div>
            </div>
          </div>
      <?php }?>

    </div>
    <!-- /accordion -->

  </div>
  <!-- /container -->
</section>
<?php $js_bas_url = BASE_URL;?>

<!-- ==================== JAVASCRIPT ========================= -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
            // Column 2 Change function
             $(document).on("click",".main_head_id",function(){  
            // $(".main_head_id").click(function() {              
                var dataId2 = $(this).attr('data-head-id');
                var Url = "<?= $js_bas_url.'Home/getApi.php'?>";
                var img_url ="<?= $js_bas_url.'admin/uploads/'?>";
                $('.main_head_id').removeClass('active');
                $.ajax({
                    url: Url,      
                    type: 'POST', 
                    data: { id: dataId2 },
                    dataType: 'json',
                    success: function(response) {
                        if(response.status === 'success') {
                          var htmlContent = image_content= slide_item = dot_content= "";
                          $('.slider-block-cls').empty();
                          $('.slider-dots').empty();
                          $('.col-image').empty();
                          $('.col-slider').find('.slider-block').removeClass('active');                          
                           $.each(response.data, function(index, item) {
                             var activeClass = (index === 0) ? 'active' : ''; 
                              slide_item +=
                              '<div class="slide-item '+activeClass+' item_class_'+item['id']+'" data-slide="'+ item['heading']+'>'+
                                '<span class="slide-eyebrow">'+ item['heading']+'</span>'+
                              '<h3 class="slide-title">'+item['sub_heading']+'</h3>'+
                              '<p class="slide-desc">'+item['description']+'</p>'+
                              '<a href="'+item['button_link']+'" class="slide-link">'+item['button_text']+
                              '<i class="bi bi-arrow-right">'+
                              '</i></a>'+
                              '</div>';
                          dot_content += '<button class="dot dot_class_'+item['id']+' '+activeClass+'" data-slide="'+item['id']+'"></button>';
                          image_content +='<img id="hero-img" src="'+img_url+item['image']+'" alt="Slide visual" class="__web-inspector-hide-shortcut__">';
                           });
                          $('.col-slider').find('.slider-block').addClass('active');
                          
                          $('.slider-block-cls').html(slide_item);
                          $('.col-image').html(image_content);
                          $('.slider-dots').html(dot_content);
                        } else {
                            // $('.slider-block-cls').html('<p>User not found.</p>');
                        }
                    },
                    error: function(xhr, status, error) {
                        // Fallback block if request fails
                        console.error("AJAX Error: " + error);
                        $('#userData').html('<p>An error occurred while fetching data.</p>');
                    }
                });
                $("#main_head_id_"+dataId2).addClass('active');
            });
            // Dot Click function
            $(document).on("click",".dot",function(){  
                var SdataId = $(this).attr('data-slide');
                var Url = "<?= $js_bas_url.'Home/getApi.php'?>";
                var img_url ="<?= $js_bas_url.'admin/uploads/'?>";
                $.ajax({
                  url: Url,      
                  type: 'POST', 
                  data: { slid_id: SdataId },
                  dataType: 'json',
                  success: function(response) {
                      if(response.status === 'success') {
                          var htmlContent = image_content = slide_item = dot_content= "";
                          // $('.col-slider').empty();
                          $('.item_class_'+SdataId).empty();
                          $('.col-image').empty();
                          $('.slider-block-cls').find('.slide-item').removeClass('active');
                          $('.slider-dots').find('.dot').removeClass('active');
                        
                          var item =response.data;
                          slide_item =
                          '<span class="slide-eyebrow">'+ item['heading']+'</span>'+
                          '<h3 class="slide-title">'+item['sub_heading']+'</h3>'+
                          '<p class="slide-desc">'+item['description']+'</p>'+
                          '<a href="'+item['button_link']+'" class="slide-link">'+item['button_text']+
                          '<i class="bi bi-arrow-right">'+
                          '</i></a>';
                          image_content ='<img id="hero-img" src="'+img_url+item['image']+'" alt="Slide visual" class="__web-inspector-hide-shortcut__">';
                          $('.slider-block-cls').find('.item_class_'+SdataId).addClass('active');
                          $('.slider-dots').find('.dot_class_'+SdataId).addClass('active');
                          $('.item_class_'+SdataId).html(slide_item);
                          $('.col-image').html(image_content);
                        // $('.slider-dots').html(dot_content);
                      } else {
                          // $('#userData').html('<p>User not found.</p>');
                      }
                  },
                  error: function(xhr, status, error) {
                      // console.error("AJAX Error: " + error);
                  }
                });  
            });
    </script>
<script>

/* ── Update hero image (col 3) with fade ── */
function setHeroImg(src) {
  const img = document.getElementById('hero-img');
  img.classList.add('fading');
  setTimeout(() => {
    img.src = src;
    img.classList.remove('fading');
  }, 200);
}

/* ─────────────────────────────────────────────────────────────
   MOBILE: Accordion toggle
   ───────────────────────────────────────────────────────────── */
document.querySelectorAll('.acc-header').forEach(header => {
  header.addEventListener('click', () => {
    const item     = header.closest('.acc-item');
    const body     = item.querySelector('.acc-body');
    const toggle   = header.querySelector('.acc-toggle i');
    const isOpen   = header.classList.contains('active');

    /* close all */
    document.querySelectorAll('.acc-header').forEach(h => {
      h.classList.remove('active');
      h.querySelector('.acc-toggle i').className = 'bi bi-plus';
    });
    document.querySelectorAll('.acc-body').forEach(b => b.classList.remove('open'));

    document.querySelectorAll('.mob-slide').forEach(ms => ms.classList.remove('active'));

    /* open clicked (if was closed) */
    if (!isOpen) {
      header.classList.add('active');
      toggle.className = 'bi bi-dash';
      body.classList.add('open');
      const targetMobSlide = body.querySelector('.mob-slider .mob-slide');
      if (targetMobSlide) {
        targetMobSlide.classList.add('active');
      }
    }
  });
});

/* ─────────────────────────────────────────────────────────────
   MOBILE: Dot click
   ───────────────────────────────────────────────────────────── */
document.querySelectorAll('.acc-item').forEach(item => {
  item.querySelectorAll('.mob-dot').forEach(dot => {
    dot.addEventListener('click', () => {
      const idx = parseInt(dot.dataset.slide);

      item.querySelectorAll('.mob-slide').forEach(s => s.classList.remove('active'));
      item.querySelector(`.mob-slide[data-slide="${idx}"]`).classList.add('active');
      item.querySelectorAll('.mob-dot').forEach(d => d.classList.remove('active'));
      dot.classList.add('active');
    });
  });
});
</script>

</body>
</html>
