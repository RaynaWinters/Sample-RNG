
<?php

function lightbox_functions ($class, $pieces, $settings) {
    ?>
    <div class="lightbox show_lightbox hidden">
      <div class="gallery_slider fadeout <?= $class ?>">
      <?php
        foreach ($pieces AS $piece) {
          ?>
          <div class="slider_piece">
            <div class="flex flex justify_space align_end">
              <div class="slider_title"><a href="<?= get_the_permalink($piece['image']['id']) ?>"><?= $piece['image']['title'] ?></a></div>
              <?php 
              $terms = get_the_terms($piece['image']['id'], 'category');
              $bgcolor = 'bg-light';
              $sizing = 'sizing-normal';
              $render = 'normal-render';
  
              if ($terms) {
                echo '<p class="tag_cloud">';
                foreach ($terms AS $term) {
                  if ($term->parent == 42) {
                    echo '<a href="' . get_term_link($term->term_id) . '">' . $term->name . '</a> ';
                  }
                  if ($term->parent == 43) {
                    echo '<a href="' . get_term_link($term->term_id) . '">' . $term->name . '</a> ';
                  }
                  if ($term->term_id == 23) { // small images
                    $render = 'pixel-render';
                  }
                  if ($term->term_id == 31) { // small images
                    $render = 'texture-render';
                  }
  
                  if ($term->parent == 38) { // get sizing
                    if ($term->term_id == 39) { // small images
                      $sizing = 'sizing-small';
  
                      if ($render == 'pixel-render') { // small images
                        $sizing = 'sizing-pixel';
                      }
                    }
                  }
                  if ($term->parent == 35) { // get bgcolor
                    if ($term->term_id == 36) { // black/dark bg
                      $bgcolor = 'bg-dark';
                    }
                  }
                }
                echo '</p>';
              }
              ?>
              </div>
    
            <a href="<?= get_the_permalink($piece['image']['id']) ?>" class="slider_image <?= $sizing ?> <?= $bgcolor ?> <?= $render ?>" style="background-image:url('<?= $piece['image']['url'] ?>')">
              
            <?php
              if ($sizing == 'sizing-pixel') {
                echo '<img src="' . $piece['image']['url'] . '" />';
              }
              ?>
  
            </a>
          </div>
          <?php
        }
      ?>
      </div>
    </div>
  
    <script type="text/javascript">
      $(document).ready(function(){
        const slider = $(".<?= $class ?>");
  
        // console.log("<?= $class ?>");
        $('.<?= $class ?>').slick({
          // setting-name: setting-value
          <?= $settings ?>
        });
  
        $( ".click_<?= $class ?>" ).click(
          function() {
            $( ".<?= $class ?>" ).parent().removeClass( "hidden" );
            // console.log("<?= $class ?>");
          
            var slideno = $(this).data('slide');
            // console.log(slideno);
            $('.<?= $class ?>').slick('slickGoTo', slideno - 1);

            $( ".gallery_slider" ).removeClass( "fadeout" );
            $( ".gallery_slider" ).addClass( "fadein" );
          }
        );
  
      //Implementing navigation of slides using mouse scroll
  
        slider.on('wheel', (function(e) {
          e.preventDefault();
          if (e.originalEvent.deltaY < 0) {
            $(this).slick('slickPrev');
          } else {
            $(this).slick('slickNext');
          }
        }));
      });
    </script>
    <?php
  }
  

?>