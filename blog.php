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
          <div class="blog__grid" data-category="<?php echo get_queried_object()->slug; ?>">
           


          </div>
          <div class="blog__bot">
            <button class="btn-reset blog__prev"><</button>
            <div class="blog__pag">
              <button class="btn-reset blog__page blog__page--active">1</button>
              <button class="btn-reset blog__page">2</button>
              <button class="btn-reset blog__page">3</button>
              <button class="btn-reset blog__page">4</button>
            </div>
            <button class="btn-reset blog__next">></button>
          </div>

        </div>
      </section>

    </main>

<?php get_footer(); // подключаем footer.php 
?>

