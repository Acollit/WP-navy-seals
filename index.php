<?php get_header(); ?>
<main class="main">
      <section class="hero">
        <div class="container">
          <div class="hero__content">
            <h1 class="hero__title">
              Центр бережного плавания и аквареабилитации <br> <span>в Казани</span> для детей
            </h1>
            <p class="hero__descr">
              от 2,5 месяцев до 10 лет
            </p>
            <p class="hero__text">
              Индивидуальные занятия в игровой форме направлены на развитие подвижности и координации ребенка,
              укрепление его мышц и
              суставов.
            </p>
            <p class="hero__price">
              Попробуйте за 1500 рублей
            </p>
            <button class="btn-reset hero__btn" data-graph-path="modal">Записаться на первое занятие</button>
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-content-1.webp" class="hero__img image" width="429" height="441"
              alt="img">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-content-2.webp" class="hero__img hero__img--two image" width="360"
              height="397" alt="img">
            <div class="hero__box">
              <button class="btn-reset hero__play" data-graph-path="video"></button>
              <span class="hero__span">Видео о нас</span>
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
                 <?php if(have_rows('largest-swiper')): ?>
                  <?php while(have_rows('largest-swiper')): the_row(); ?>
                      <div class="swiper-slide">
                        <img loading="lazy" src="  <?php the_sub_field('largest-img'); ?>" class="image" width="770" height="452" alt="img">
                      </div>
      
    
                  <?php endwhile; ?>
                <?php endif; ?>
              
    
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="early" id="early">
        <div class="container">
          <h2 class="early__title">
            Раннее плавание — польза для важных систем организма малыша
          </h2>
          <div class="early__content">
            <div class="early__box">
              <p class="early__text">
                Температура воды в бассейне отличается от температуры тела.
                Из-за перепадов температуры организм эффективно закаляется, ускоряется метаболизм и обновление клеток.
                Это залог вашего
                здоровья и крепкого иммунитета.
              </p>
              <p class="early__name">
                Иммунная система
              </p>
            </div>
            <div class="early__list">
              <div class="early__item">
                <p class="early__text">
                  Тренировки в воде, позволяют активизировать кровоток, укрепить сердечную мышцу, сосудистые стенки
                  и насытить кровь
                  кислородом.
                </p>
                <p class="early__name">
                  Сердечно-сосудистая система
                </p>
              </div>
              <div class="early__item">
                <p class="early__text">
                  В воде, нагрузка на костные, мышечные и суставные структуры распределяется равномерно. Это
                  способствует правильному
                  развитию позвоночника, мышечного корсета и осанки.
                </p>
                <p class="early__name">
                  Костно-мышечная <br> система
                </p>
              </div>
              <div class="early__item">
                <p class="early__text">
                  Занятия в водной среде позволяют укрепить нервную систему, снять стресс, нервозность и улучшить
                  настроение малыша.
                </p>
                <p class="early__name">
                  Центральная нервная система
                </p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="choice" id="choice">
        <div class="container">
          <div class="choice__content">
            <h2 class="choice__title">
              Выберите оптимальный тариф <br> для посещения центра плавания
            </h2>
            <div class="choice__grid">
              <?php if(have_rows('choice-item' ,'options')): ?>
                <?php while(have_rows('choice-item' ,'options')): the_row(); ?>
                  <div class="choice__item <?php echo get_sub_field('choice-accent' ,'options') ? 'choice__item--accent' : ''; ?>">
                    <p class="choice__subtitle">
                      <?php the_sub_field('choice-name' ,'options'); ?>
                    </p>
                    <p class="choice__name"> <?php the_sub_field('choice-сount' ,'options'); ?></p>
                    <p class="choice__date">
                      <span>
                        <?php 
                          $dir = get_template_directory_uri();
                          $img = get_sub_field('choice-accent', 'options') ? 'choice-svg-1.svg' : 'choice-svg-3.svg';

                          echo '<img loading="lazy" src="' . $dir . '/assets/img/' . $img . '" class="image" width="22" height="22" alt="svg">';
                          ?>
                        Срок действия
                      </span>
                      <?php the_sub_field('choice-day' ,'options'); ?>
                    </p>
                    <p class="choice__date">
                      <span>
                        <?php 
                          $dir = get_template_directory_uri();
                          $img = get_sub_field('choice-accent', 'options') ? 'choice-svg-2.svg' : 'choice-svg-4.svg';

                          echo '<img loading="lazy" src="' . $dir . '/assets/img/' . $img . '" class="image" width="22" height="22" alt="svg">';
                          ?>
                        Время занятия
                      </span>
                      <?php the_sub_field('choice-time' ,'options'); ?>
                    </p>
                    <p class="choice__price <?php echo get_sub_field('choice-price-accent', 'options') ? 'choice__price--accent' : ''; ?>">
                      <span><?php the_sub_field('choice-price-oner' ,'options'); ?></span>
                      <?php the_sub_field('choice-price' ,'options'); ?>
                    </p>

                    <a href="<?php the_sub_field('choice-link' ,'options'); ?>" target="_blank" class="choice__link">
                      Оформить занятие
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/wat.svg" class="image" width="28" height="28" alt="svg">
                    </a>
                  </div>

                <?php endwhile; ?>
              <?php endif; ?>

            </div>
            <div class="swiper choice__swiper">
              <div class="choice__pag">
                <button class="btn-reset choice__prev">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/prev.svg" class="image" width="10" height="20" alt="svg">
                </button>
                <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M8.741 0.523076C4.23541 -1.42181 -0.531064 2.34024 0.0479728 7.13131C-0.0327991 13.1592 6.75922 14.9386 10.8916 11.3705C14.571 8.37456 12.8304 2.23466 8.741 0.523076ZM10.3614 8.35642C8.59904 12.5732 1.4047 12.4897 1.78016 7.04223C1.64599 5.38118 2.79842 3.89438 4.3457 3.40852C6.02284 2.78613 8.04142 3.07457 9.22369 4.49966C10.1318 5.54068 10.843 6.96659 10.3614 8.35642Z"
                    fill="#D00E6F" />
                </svg>
                <button class="btn-reset choice__next">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/next.svg" class="image" width="11" height="21" alt="svg">
                </button>
              </div>
              <div class="swiper-wrapper">
                 <?php if(have_rows('choice-item' ,'options')): ?>
                  <?php while(have_rows('choice-item' ,'options')): the_row(); ?>
                    <div class="swiper-slide">
                      <div class="choice__item <?php echo get_sub_field('choice-accent' ,'options') ? 'choice__item--accent' : ''; ?>">
                        <p class="choice__subtitle">
                          <?php the_sub_field('choice-name' ,'options'); ?>
                        </p>
                        <p class="choice__name"> <?php the_sub_field('choice-сount' ,'options'); ?></p>
                        <p class="choice__date">
                          <span>
                            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/choice-svg-1.svg" class="image" width="22" height="22" alt="svg">
                            Срок действия
                          </span>
                          <?php the_sub_field('choice-day' ,'options'); ?>
                        </p>
                        <p class="choice__date">
                          <span>
                            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/choice-svg-2.svg" class="image" width="22" height="22" alt="svg">
                            Время занятия
                          </span>
                          <?php the_sub_field('choice-time' ,'options'); ?>
                        </p>
                        <p class="choice__price <?php echo get_sub_field('choice-price-accent', 'options') ? 'choice__price--accent' : ''; ?>">
                          <span><?php the_sub_field('choice-price-oner' ,'options'); ?></span>
                          <?php the_sub_field('choice-price' ,'options'); ?>
                        </p>

                        <a href="<?php the_sub_field('choice-link' ,'options'); ?>" target="_blank" class="choice__link">
                          Оформить занятие
                          <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/wat.svg" class="image" width="28" height="28" alt="svg">
                        </a>
                      </div>
                    </div>
                  <?php endwhile; ?>
                <?php endif; ?>

 
     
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

      <section class="team-section" id="team">
        <div class="container">
          <h2 class="team-section__title">
            Наши занятия не только укрепляют физическое здоровье, но и улучшают эмоциональное состояние детей
          </h2>
          <ul class="list-reset team-section__list">
            <li class="team-section__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/team-section-list-img-1.webp" class="image" width="285" height="300"
                alt="img">
            </li>
            <li class="team-section__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/team-section-list-img-2.webp" class="image" width="285" height="300"
                alt="img">
            </li>
            <li class="team-section__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/team-section-list-img-3.webp" class="image" width="285" height="300"
                alt="img">
            </li>
            <li class="team-section__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/team-section-list-img-4.webp" class="image" width="285" height="300"
                alt="img">
            </li>
          </ul>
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

      <section class="socials">
        <div class="container">
          <div class="socials__content">
            <div class="socials__inner">
              <h2 class="socials__title">
                Следите за нами в Instagram* и забирайте свои подарки
              </h2>
              <p class="socials__text">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/socials-svg-1.svg" class="image" width="49" height="45" alt="svg">
                Первый урок с персональным
                инструктором всего 1500р
              </p>
              <p class="socials__text">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/socials-svg-2.svg" class="image" width="42" height="51" alt="svg">
                Чек-лист «5 причин, заниматься ребенку в бассейне с ранних лет»
              </p>
              <p class="socials__descr">
                *Instagram принадлежит компании Meta, признанной экстремистской и запрещённой на территории РФ
              </p>
            </div>
            <div class="socials__form">
              <p class="socials__name">
                Оставляйте заявку на первое занятие
              </p>

              <?php echo do_shortcode('[contact-form-7 id="2123102" title="Socials"]'); ?>

            </div>
          </div>
          <h2 class="socials__subtitle" id="socials">
            У нас имеется большая
            оборудованная комната «мать и дитя»
          </h2>
          <div class="socials__wrapper">
            <div class="socials__block">
              <div class="socials__item">
                Помещение спроектировано специально по рекомендациям для спортивно-оздоровительных комплексов
                с бассейном.
              </div>
              <div class="socials__item">
                Учтены все возрасты детей от грудничкового до дошкольного возраста. Раздевалки оснащены всем необходимым
                оборудованием
                и готовы принять самых маленьких учеников по плаванию: здесь есть и пеленальные столики и удобные
                шкафчики.
              </div>
              <div class="socials__item">
                Игровые комнаты позволят ребенку немного отдохнуть после тренировки, подсушиться и поиграть в любимые
                игрушки.
              </div>
            </div>
            <div class="swiper socials__swiper">
              <button class="btn-reset socials__prev">
                <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M9.51193 1.41297L8.09727 -0.000362396L0.391934 7.7023C0.267728 7.82573 0.169156 7.9725 0.101892 8.13416C0.0346284 8.29583 0 8.4692 0 8.6443C0 8.8194 0.0346284 8.99278 0.101892 9.15444C0.169156 9.31611 0.267728 9.46288 0.391934 9.5863L8.09727 17.293L9.5106 15.8796L2.2786 8.6463L9.51193 1.41297Z" fill="#D00E6F" />
                </svg>
              </button>
              <button class="btn-reset socials__next">
                <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.86102e-05 1.41297L1.4147 -0.000362396L9.12003 7.7023C9.24424 7.82573 9.34281 7.9725 9.41007 8.13416C9.47733 8.29583 9.51196 8.4692 9.51196 8.6443C9.51196 8.8194 9.47733 8.99278 9.41007 9.15444C9.34281 9.31611 9.24424 9.46288 9.12003 9.5863L1.4147 17.293L0.00136185 15.8796L7.23336 8.6463L2.86102e-05 1.41297Z" fill="#D00E6F" />
                </svg>
              </button>
              <div class="swiper-wrapper">
                <?php if(have_rows('socials-swiper')): ?>
                  <?php while(have_rows('socials-swiper')): the_row(); ?>
                      <div class="swiper-slide">
                        <img loading="lazy" src="<?php the_sub_field('socials-img'); ?>" class="image" width="670" height="452" alt="img">
                      </div>
     
                  <?php endwhile; ?>
                <?php endif; ?>
    
              </div>
            </div>
          </div>
        </div>
      </section>

      <section class="first" id="first">
        <div class="container">
          <h2 class="first__title">
            Для первого занятия Вам понадобится
          </h2>
          <ul class="list-reset first__list">
            <li class="first__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-count-1.svg" class="image" width="46" height="50" alt="svg">
              <div class="first__list-inner">
                <p class="first__list-title">
                  Взять справочки
                </p>
                <p class="first__list-text">
                  Для детей до года — справка от педиатра для бассейна. Дети от 1 года — анализ на энтербиоз
                  (соскоб на острицы).
                </p>
              </div>
            </li>
            <li class="first__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-count-2.svg" class="image" width="49" height="50" alt="svg">
              <div class="first__list-inner">
                <p class="first__list-title">
                  Собрать нужные вещи
                </p>
                <p class="first__list-text">
                  Плавочки для плавания (можно купить у нас) и полотенце.
                </p>
              </div>
            </li>
            <li class="first__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/first-count-3.svg" class="image" width="49" height="48" alt="svg">
              <div class="first__list-inner">
                <p class="first__list-title">
                  Записаться на занятие
                </p>
                <p class="first__list-text">
                  Воспользуйтесь формой на сайте для записи на занятия, либо запишитесь на удобное время по телефону,
                  указанному ниже.
                </p>
              </div>
            </li>
          </ul>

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

      <section class="acardion" id="acardion">
        <div class="container">
          <div class="acardion__content">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/acardion-img.webp" class="image" width="548" height="531" alt="img">

            <div class="acardion__inner">
              <?php if(have_rows('acardion-item')): ?>
                <?php while(have_rows('acardion-item')): the_row(); ?>
            
                  <div class="acardion__item">
                    <div class="acardion__box">
                      <p class="acardion__subtitle">
                        <?php the_sub_field('acardion-name'); ?>
                      </p>
                      <button class="btn-reset acardion__btn"></button>
                    </div>
                    <p class="acardion__text">
                      <?php the_sub_field('acardion-text'); ?>
                    </p>
                  </div>
                <?php endwhile; ?>
              <?php endif; ?>
              
             
            </div>
          </div>
        </div>
      </section>

      <section class="post-section" id="post">
        <div class="container">
          <h2 class="post-section__title">
            Полезные статьи
          </h2>
          <p class="post-section__descr">
            Делимся опытом и рассказываем о том, как помочь ребенку приспособится к воде, научится плавать, укрепить
            иммунитет, а
            также приобщить к спорту и активному образу жизни.
          </p>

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
          <a href="/blog" class="post-section__btn">Перейти в блог</a>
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
                  <a href="tel:" class="contacts__phone">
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
                  <a href="mailto:" class="contacts__mail">
                    <b>Электронная почта:</b>
                    hi@morkotiki.ru
                  </a>
                  <a href="mailto:" class="contacts__mail">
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
    <?php get_footer(); ?>