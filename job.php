<?php
/*
     Template Name: Вакансии
    */
get_header(''); 
?>
<main class="main">
      <section class="job">
        <div class="container">
          <h1 class="job__title">
            Приглашаем в команду специалистов
          </h1>
          <p class="job__descr">
            Ищем талантливых и инициативных специалистов для развития и поддержки детского плавания в Казани.
            Присоединяйтесь
            к команде!
          </p>
          <p class="job__accent">
            Вы можете откликнуться на вакансии, предложенные ниже, или отправить своё резюме на почту
            <a href="mailto:hi@morkotiki.ru">hi@morkotiki.ru</a>.
          </p>
          <!--
          <div class="job__btns">
            <button class="btn-reset job__btn" data-graph-path="job">
              Отправить резюме
            </button>
            <a href="#" class="job__link">Откликнуться на hh.ru</a>
          </div>
          -->
          <p class="job__subtitle">
            Открытые вакансии
          </p>
          <?php
            $args = array(
                'post_type'      => 'job',
                'posts_per_page' => -1, // Количество постов
                'order'          => 'ASC',
                'orderby'        => 'date'
            );

            $query = new WP_Query($args);

            if ($query->have_posts()) :
                while ($query->have_posts()) : $query->the_post(); ?>
             
                  <div class="job__item">
                    <img loading="lazy" src="<?php the_field('job-img'); ?>" class="image" width="270" height="274" alt="img">
                    <div class="job__inner">
                      <p class="job__name">
                          <?php the_title(); ?>
                      </p>
                      <p class="job__text">
                        <?php the_field('job-text'); ?>
                      </p>
                      <a href="mailto:hi@morkotiki.ru" class="job__item-link">Откликнуться</a>
                    </div>
                  </div>

                <?php endwhile;
                wp_reset_postdata();
            else :
                echo '<p>Постов пока нет.</p>';
            endif;
          ?>
        
        </div>
      </section>

    </main>


<?php get_footer(); // подключаем footer.php 
?>