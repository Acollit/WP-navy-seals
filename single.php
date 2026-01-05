<?php
get_header(); // подключаем header.php 
?>

  <section class="post">
    <div class="container">
      <div class="post__top">
        <div class="post__box">
          <p class="post__cat">
            <?php 
            $cat = get_the_category();
            echo $cat ? $cat[0]->name : '';
            ?>
          </p>
          <h1 class="post__title">
            <?php the_title(); ?>
          </h1>
        </div>
        <img loading="lazy" src="<?php the_field('post-img'); ?>" class="image" width="370" height="370" alt="img">
      </div>

      
      <div class="post__content">
        <?php the_content(); ?>
      </div>


      

    </div>          
  </section>
  <section class="post-section">
        <div class="container">
          <div class="swiper post-section__swiper">
            <div class="post-section__pag">
              <button class="btn-reset post-section__prev">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/prev.svg" class="image" width="10" height="20" alt="svg">
              </button>
              <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M8.741 0.523076C4.23541 -1.42181 -0.531064 2.34024 0.0479728 7.13131C-0.0327991 13.1592 6.75922 14.9386 10.8916 11.3705C14.571 8.37456 12.8304 2.23466 8.741 0.523076ZM10.3614 8.35642C8.59904 12.5732 1.4047 12.4897 1.78016 7.04223C1.64599 5.38118 2.79842 3.89438 4.3457 3.40852C6.02284 2.78613 8.04142 3.07457 9.22369 4.49966C10.1318 5.54068 10.843 6.96659 10.3614 8.35642Z"
                  fill="#D00E6F" />
              </svg>
              <button class="btn-reset post-section__next">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/next.svg" class="image" width="11" height="21" alt="svg">
              </button>
            </div>
            <div class="swiper-wrapper">
              <?php
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 3, // Количество постов
                    'order'          => 'ASC',
                    'orderby'        => 'date'
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); ?>
                
          
                       <div  class="swiper-slide">
                        <a href=" <?php the_permalink(); ?>" class="post-section__item">
                          <div class="post-section__mask">
                            <img loading="lazy" src="<?php echo get_the_post_thumbnail_url(); ?>" class="image" width="346" height="234"
                            alt="img">
                          </div>
                          
                          <div class="post-section__inner">
                            <div class="post-section__wrap">
                              <p class="post-section__name">
                                <?php the_title(); ?>
                              </p>
                              <p class="post-section__text">
                                 <?php
                                  $excerpt = wp_trim_words( get_the_excerpt(), 20, '…' );
                                  echo $excerpt;
                                  ?>
                              </p>
                            </div>
                            <div class="post-section__nav">
                              <span class="post-section__date"><?php the_field('post-date'); ?></span>
                              <div  class="post-section__link">
                                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/link.svg" class="post-section__link-img image" width="57" height="57" alt="svg">
                              </div>
                            </div>
                          </div>
                        </a>
                      </div>

                    <?php endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>Постов пока нет.</p>';
                endif;
              ?>
            </div>
          </div>
          <a href="/blog" class="post-section__btn-two">Вернуться ко всем статьям</a>
        </div>
      </section>



<?php get_footer(); // подключаем footer.php 
?>