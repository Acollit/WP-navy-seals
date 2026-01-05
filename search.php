<?php
/*
     Template Name: Блог
    */
get_header(); // подключаем header.php 
?>
<main class="main">
      <section class="blog">
        <div class="container">
          <h1 class="blog__title">Полезные статьи о детском и грудничковом плавании</h1>
          <p class="blog__descr">
            Делимся опытом и рассказываем о том, как помочь ребенку приспособится к воде, научится плавать, укрепить
            иммунитет,
            а также приобщить к спорту и активному образу жизни.
          </p>
          <div class="blog__serch">
            <?php echo do_shortcode('[wpdreams_ajaxsearchlite]'); ?>
          </div>
          <div class="blog__list">
            <button class="blog__list-item blog__list-item--active" value="">
              Все
            </button>
             <?php
              $categories = get_terms([
                  'taxonomy'   => 'category',
                  'hide_empty' => false,
              ]);

              if (!empty($categories) && !is_wp_error($categories)) {
                  foreach ($categories as $term) {
                      echo '<button class="btn-reset blog__list-item " value="' . esc_attr($term->slug) . '">'
                          . esc_html($term->name) .'</button>';
                  }
              }
              ?>
          </div>
      
          <?php
            $s = get_search_query();

            $search_query = get_search_query();

            $args = [
              'post_type' => 'post',
              's' => $search_query,
              'posts_per_page' => -1,
            ];

            $query = new WP_Query($args);

            ?>

            <div class="blog__flex">

            <?php if ($query->have_posts()) : ?>
              
              <?php while ($query->have_posts()) : $query->the_post(); ?>
                <a href="<?php the_permalink(); ?>" class="blog__item">
                  <div>
                    <img loading="lazy"
                        src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium') ?: '/wp-content/themes/your-theme/assets/img/no-image.jpg'; ?>"
                        class="image"
                        alt="<?php the_title(); ?>">
                  </div>

                  <div class="blog__inner">
                    <div class="blog__wrap">
                      <p class="blog__name"><?php the_title(); ?></p>
                      <p class="blog__text"><?php echo wp_trim_words(get_the_excerpt(), 20, '…'); ?></p>
                    </div>

                    <div class="blog__nav">
                      <span class="blog__date"><?php echo get_the_date('d.m.Y'); ?></span>
                      <div class="blog__link">
                        <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/link.svg" class="blog__link-img" width="57" height="57" alt="svg">
                      </div>
                    </div>
                  </div>
                </a>
              <?php endwhile; ?>

            <?php else : ?>

              <p class="blog__false">Ничего не найдено</p>

            <?php endif; ?>

            </div>

            <?php wp_reset_postdata(); ?>  


         
     

        </div>
      </section>

    </main>

<?php get_footer(); // подключаем footer.php 
?>

