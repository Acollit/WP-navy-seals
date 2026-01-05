<?php
/*
     Template Name: О нас
    */
get_header(''); 
?>
<main class="main">
      <section class="about">
        <div class="container">
          <h1 class="about__title">
            Центр бережного плавания и аквареабилитации для детей
          </h1>
          <p class="about__descr">
            Опытная команда инструкторов работает с детьми от 2,5 месяцев до 10 лет.
          </p>
          <div class="about__content">
            <div class="about__inner">
              <p class="about__subtitle">
                Почему мы открыли детский бассейн?
              </p>
              <p class="about__text">
                Когда у основателей бассейна, Михаила и Анны Кузнецовых, родился первый ребёнок, в Казани не было мест,
                где малышей
                обучали бы плаванию с рождения.
              </p>
              <p class="about__text">
                Но они уже тогда понимали, насколько вода важна для здоровья ребёнка. Специалист по раннему плаванию
                рассказал: плавание
                с первых месяцев формирует сильный иммунитет, крепкие лёгкие, спокойную нервную систему и здоровое
                развитие.
              </p>
              <button class="btn-reset about__link" data-graph-path="text">
                Читать полностью
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M21 12L3 12" stroke="#0069B8" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                  <path d="M15 6L21 12L15 18" stroke="#0069B8" stroke-width="2" stroke-linecap="round"
                    stroke-linejoin="round" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </section>

      <section class="largest">
        <div class="container">
          <h2 class="largest__title">
            Самый большой бассейн в Казани
          </h2>
          <p class="largest__descr">
            Мы создали удобное пространство с комфортной атмосферой для малышей и их родителей.
          </p>
          <div class="largest__content video-2">
            <div class="largest__box box-2">
              <div class="largest__play-box">
                <button class="btn-reset largest__play play-2"></button>
              </div>
              
              <video class="largest__video" playsinline preload="metadata" poster="<?php echo get_template_directory_uri(); ?>/assets/img/poster.webp">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/video.mp4" type="video/mp4; codecs=hvc1">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/video.mp4" type="video/webm">
              </video>
            </div>
            <div class="swiper largest__swiper">
              <button class="btn-reset largest__prev">
                <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M9.51193 1.41297L8.09727 -0.000362396L0.391934 7.7023C0.267728 7.82573 0.169156 7.9725 0.101892 8.13416C0.0346284 8.29583 0 8.4692 0 8.6443C0 8.8194 0.0346284 8.99278 0.101892 9.15444C0.169156 9.31611 0.267728 9.46288 0.391934 9.5863L8.09727 17.293L9.5106 15.8796L2.2786 8.6463L9.51193 1.41297Z"
                    fill="#0069B8" />
                </svg>
              </button>
              <button class="btn-reset largest__next">
                <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M-0.00021553 15.88L1.41445 17.2933L9.11978 9.59067C9.24399 9.46724 9.34256 9.32047 9.40983 9.15881C9.47709 8.99714 9.51172 8.82377 9.51172 8.64867C9.51172 8.47356 9.47709 8.30019 9.40983 8.13853C9.34256 7.97686 9.24399 7.83009 9.11978 7.70667L1.41445 0L0.00111771 1.41333L7.23312 8.64667L-0.00021553 15.88Z"
                    fill="white" />
                  <path
                    d="M-0.00021553 15.88L1.41445 17.2933L9.11978 9.59067C9.24399 9.46724 9.34256 9.32047 9.40983 9.15881C9.47709 8.99714 9.51172 8.82377 9.51172 8.64867C9.51172 8.47356 9.47709 8.30019 9.40983 8.13853C9.34256 7.97686 9.24399 7.83009 9.11978 7.70667L1.41445 0L0.00111771 1.41333L7.23312 8.64667L-0.00021553 15.88Z"
                    fill="#0069B8" />
                </svg>
              </button>
              <div class="swiper-wrapper">
                <div class="swiper-slide">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/largest-img-1.webp" class="image" width="770" height="452" alt="img">
                </div>
                <div class="swiper-slide">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/largest-img-1.webp" class="image" width="770" height="452" alt="img">
                </div>
                <div class="swiper-slide">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/largest-img-1.webp" class="image" width="770" height="452" alt="img">
                </div>
                <div class="swiper-slide">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/largest-img-1.webp" class="image" width="770" height="452" alt="img">
                </div>
                <div class="swiper-slide">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/largest-img-1.webp" class="image" width="770" height="452" alt="img">
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="quality">
        <div class="container">
          <h2 class="quality__title">
            Переживаете о качестве воды и воздуха в бассейне, куда ходит ваш ребенок?
          </h2>
          <div class="quality__inner">
            <div class="quality__list">
              <div class="quality__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/quality-item-svg-1.svg" class="image" width="82" height="88" alt="svg">
                <p class="quality__name">
                  Температура воды
                </p>
                <p class="quality__count">
                  32°С
                </p>
              </div>
              <div class="quality__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/quality-item-svg-2.svg" class="image" width="86" height="83" alt="svg">
                <p class="quality__name">
                  Размер бассейна
                </p>
                <p class="quality__count">
                  12 × 5 × 1 м
                </p>
              </div>
              <div class="quality__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/quality-item-svg-3.svg" class="image" width="84" height="83" alt="svg">
                <p class="quality__name">
                  Идеальный pH воды
                </p>
                <p class="quality__count">
                  7,4 pH
                </p>
              </div>
            </div>
          </div>
          <div class="quality__content">
            <div class="quality__box">
              <p class="quality__subtitle">
                Посмотрите подробное видео о том, как мы очищаем воду в бассейне
              </p>
              <p class="quality__text">
                Детский бассейн «Морские котики» представляет собой композитную чашу размером 12 на 5 метров, глубиной 1
                метр.
              </p>
              <p class="quality__text">
                <b>Чистота воды</b> обеспечивается и контролируется наиболее современным итальянским оборудованием —
                автоматической станцией
                дозации хлора и pH.
              </p>
              <p class="quality__text">
                <b>Вода в бассейне постоянно фильтруется</b> немецким песочным фильтром и с заданной периодичностью
                обновляется. Все
                посетители бассейна в обязательном порядке принимают душ до входа в воду.
              </p>
              <p class="quality__text">
                <b>Чистота воздуха,</b> его свежесть и невысокая влажность достигаются благодаря использованию мощной
                приточно-вытяжной
                вентиляции, обеспечивающей шести-кратную замену воздуха в помещении в течение часа.
              </p>
            </div>
            <div class="quality__wrapper video">
              <div class="quality__play-box">
                   <button class="btn-reset quality__play play"></button>
              </div>
              <video playsinline preload="metadata" poster="<?php echo get_template_directory_uri(); ?>/assets/img/quality-poster.webp">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/video-1.mp4" type="video/mp4; codecs=hvc1">
                <source src="<?php echo get_template_directory_uri(); ?>/assets/video-1.mp4" type="video/webm">
              </video>
            </div>
          </div>
        </div>
      </section>

      <section class="mission">
        <div class="container">
          <div class="mission__content">
            <div class="mission__inner">
              <h2 class="mission__title">
                Наша миссия — помочь родителям растить детей здоровыми, сильными, гармонично развитыми.
              </h2>
              <p class="mission__text">
                Мы создали все условия для эффективных и комфортных занятий в благоприятной и оздоравливающей среде,
                чтобы
                приобщить
                детей к спорту и здоровому образу жизни с самого рождения.
              </p>
              <p class="mission__text">
                Мы обучаем навыкам будущего: умению плавать, чувствовать своё тело, умению ставить цель и добиваться
                результата,
                лидерским и коммуникативным качествам.
              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="first">
        <div class="container">


          <div class="first__content">
            <div class="first__wrapper">
              <h2 class="first__subtitle">
                Оставьте заявку на первое занятие или свяжитесь с нами по телефону +7 (843) 212-65-51
              </h2>
              <p class="first__descr">
                Мы подскажем расписание и цены на программы занятий, а также ответим на все интересующие Вас вопросы
              </p>
              <div class="first__form">
                <?php echo do_shortcode('[contact-form-7 id="30d6c69" title="First"]'); ?>
              </div>
              <p class="first__accent">
                Подарите своему ребенку уже сейчас:
              </p>
            </div>

            <div class="first__wrap">
              <div class="first__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-svg-1.svg" class="image" width="34" height="35" alt="svg">
                Физические упражнения, направленные на <b>развитие подвижности и координации</b>
              </div>
              <div class="first__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-svg-2.svg" class="image" width="29" height="36" alt="svg">
                Физические упражнения, направленные на <b>укрепление мышц и суставов</b>
              </div>
              <div class="first__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-svg-3.svg" class="image" width="38" height="35" alt="svg">
                Профилактику ОРВИ, <b>тренировки сердечно-сосудистой системы</b>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="team-section">
        <div class="container">
          <h2 class="team-section__subtitle">
            Предъявляем серьёзные требования к инструкторскому составу и заботимся о постоянном совершенствовании
            их мастерства
          </h2>
          <div class="swiper team-section__swiper">
            <div class="team-section__pag">
              <button class="btn-reset team-section__prev">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/prev.svg" class="image" width="10" height="20" alt="svg">
              </button>
              <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M8.741 0.523076C4.23541 -1.42181 -0.531064 2.34024 0.0479728 7.13131C-0.0327991 13.1592 6.75922 14.9386 10.8916 11.3705C14.571 8.37456 12.8304 2.23466 8.741 0.523076ZM10.3614 8.35642C8.59904 12.5732 1.4047 12.4897 1.78016 7.04223C1.64599 5.38118 2.79842 3.89438 4.3457 3.40852C6.02284 2.78613 8.04142 3.07457 9.22369 4.49966C10.1318 5.54068 10.843 6.96659 10.3614 8.35642Z"
                  fill="#D00E6F" />
              </svg>
              <button class="btn-reset team-section__next">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/next.svg" class="image" width="11" height="21" alt="svg">
              </button>
            </div>
            <div class="swiper-wrapper">
              <?php
                $args = array(
                    'post_type'      => 'team',
                    'posts_per_page' => 3, // Количество постов
                    'order'          => 'ASC',
                    'orderby'        => 'date'
                );

                $query = new WP_Query($args);

                if ($query->have_posts()) :
                    while ($query->have_posts()) : $query->the_post(); ?>
            
                    <div class="swiper-slide">
                      <div class="team-section__item">
                        <div class="team-section__box">
                          <img loading="lazy" src="<?php the_field('team-img'); ?>" class="image" width="236" height="236" alt="img">
                        </div>
                        <div class="team-section__inner">
                          <p class="team-section__name">
                            <?php the_title(); ?>
                          </p>
                          <ul class="team-section__ul">
                            <?php if(have_rows('team-item')): ?>
                            <?php while(have_rows('team-item')): the_row(); ?>
                              <li class="team__text">
                                <?php the_sub_field('team-text'); ?>
                              </li>
                            <?php endwhile; ?>
                          <?php endif; ?>
                          </ul>
                        </div>
                      </div>
                    </div>

                    <?php endwhile;
                    wp_reset_postdata();
                else :
                    echo '<p>Постов пока нет.</p>';
                endif;
                ?>
            </div>
          </div>

          <div class="team-section__btns">
            <a href="<?php the_field('whatsapp','options'); ?>" class="btn-reset team-section__btn">Подобрать инструктора</a>
            <a href="/instruktory" class="team-section__link">Все инструкторы</a>
          </div>
        </div>
      </section>

      <section class="contacts">
        <div class="container">
          <h2 class="contacts__title">
            Свяжитесь с нами
            любым удобным способом
          </h2>
          <div class="contacts__content">
            <div class="contacts__form">
              <p class="contacts__name">
                Обратный звонок
              </p>
              <P class="contacts__descr">
                Оставьте свои данные, мы перезвоним Вам, чтобы ответить на все вопросы
              </P>
              <?php echo do_shortcode('[contact-form-7 id="3fa0024" title="Contacts"]'); ?>
            </div>
            <div class="contacts__inner">
              <div class="contacts__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-1.svg" class="image" width="50" height="50" alt="svg">

                <div class="contacts__box">
                  <a href="tel:78432126551" class="contacts__phone">
                    <span>Контактный номер:</span>
                    8 (843) 212-65-51
                  </a>
                  <div class="contacts__list">
                    <a href="<?php the_field('whatsapp','options'); ?>" class="contacts__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-1.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('telegram','options'); ?>" class="contacts__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-2.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>

              </div>
              <div class="contacts__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-2.svg" class="image" width="46" height="52" alt="svg">
                <p class="contacts__address">
                  <span>Наш адрес:</span>
                  420073 г. Казань, ул. Аделя Кутуя, д 145Б, Корпус 1
                </p>

              </div>
              <div class="contacts__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-3.svg" class="image" width="52" height="35" alt="svg">
                <div class="contacts__box">
                  <a href="mailto:hi@morkotiki.ru" class="contacts__mail">
                    <b>Электронная почта:</b>
                    hi@morkotiki.ru
                  </a>
                  <a href="mailto:zabota@morkotiki.ru" class="contacts__mail">
                    <b>Отдел заботы клиентов:</b>
                    zabota@morkotiki.ru
                  </a>
                </div>

              </div>
              <div class="contacts__item">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-item-4.svg" class="image" width="53" height="44" alt="svg">
                <div class="contacts__box">
                  <p class="contacts__text">
                    Следите за нами
                    в социальных сетях:
                  </p>
                  <div class="contacts__list">
                    <a href="<?php the_field('vk','options'); ?>" class="contacts__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-3.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('tik_tok','options'); ?>" class="contacts__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-4.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('instagram','options'); ?>" class="contacts__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/contacts-svg-5.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>

              </div>
            </div>
          </div>
        </div>
      </section>

    </main>


<?php get_footer(); // подключаем footer.php 
?>