<?php
/*
     Template Name: Контакты
    */
get_header(''); 
?>
<main class="main">
      <section class="contacts-page">
        <div class="container">
          <h1 class="contacts-page__title">
            Контакты
          </h1>
          <div class="contacts-page__content">

            <div class="contacts-page__inner">
              <div class="contacts-page__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-1.svg" class="image" width="50" height="50" alt="svg">

                <div class="contacts-page__box">
                  <a href="tel:88432126551" class="contacts__phone">
                    <span>Контактный номер:</span>
                    8 (843) 212-65-51
                  </a>
                  <div class="contacts-page__list">
                    <a href="<?php the_field('whatsapp','options'); ?>" class="contacts-page__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-1.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('telegram','options'); ?>" class="contacts-page__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-2.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>

              </div>
              <div class="contacts-page__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-2.svg" class="image" width="46" height="52" alt="svg">
                <p class="contacts-page__address">
                  <span>Наш адрес:</span>
                  420073 г. Казань, ул. Аделя Кутуя, д 145Б, Корпус 1
                </p>

              </div>
              <div class="contacts-page__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-3.svg" class="image" width="52" height="35" alt="svg">
                <div class="contacts-page__box">
                  <a href="mailto:hi@morkotiki.ru" class="contacts-page__mail">
                    <b>Электронная почта:</b>
                    hi@morkotiki.ru
                  </a>
                  <a href="mailto:zabota@morkotiki.ru" class="contacts-page__mail">
                    <b>Отдел заботы клиентов:</b>
                    zabota@morkotiki.ru
                  </a>
                </div>

              </div>
              <div class="contacts-page__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-4.svg" class="image" width="53" height="44" alt="svg">
                <div class="contacts-page__box">
                  <p class="contacts-page__text">
                    Следите за нами
                    в социальных сетях:
                  </p>
                  <div class="contacts-page__list">
                    <a href="<?php the_field('vk','options'); ?>" class="contacts-page__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-3.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('tik_tok','options'); ?>" class="contacts-page__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-4.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('instagram','options'); ?>" class="contacts-page__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-5.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>

              </div>
            </div>
            <div class="contacts-page__map">
              <div style="position:relative;overflow:hidden; border: none;"><iframe
                  src="https://yandex.ru/map-widget/v1/?ll=49.195538%2C55.782046&mode=poi&poi%5Bpoint%5D=49.195189%2C55.782064&poi%5Buri%5D=ymapsbm1%3A%2F%2Forg%3Foid%3D114534463547&z=16"
                  width="560" height="400" frameborder="1" allowfullscreen="true" style="position:relative;"></iframe>
              </div>
            </div>
          </div>

          <div class="contacts-page__form">
            <p class="contacts-page__subtitle">
              Обратный звонок
            </p>
            <p class="contacts-page__form-descr">
              Оставьте свои данные, мы перезвоним Вам, чтобы ответить на все вопросы
            </p>
            <?php echo do_shortcode('[contact-form-7 id="a11fc43" title="contacts-page"]'); ?>
            
          </div>
        </div>
      </section>

    </main>


<?php get_footer(); // подключаем footer.php 
?>