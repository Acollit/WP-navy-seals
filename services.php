<?php
/*
     Template Name: Услуги
    */
get_header(''); 
?>
<main class="main">
      <section class="choice choice--page">
        <h1 class="choice__page-title">
          Наши услуги
        </h1>
        <p class="choice__page-descr">
          В центре «Морские котики» мы предлагаем не только уроки плавания для детей, но и массаж, ЛФК и другие
          процедуры для
          поддержания здоровья и хорошего настроения.
        </p>
        <div class="container">
          <div class="choice__content" id="basic">
            <h2 class="choice__accent">
              Занятия в бассейне для детей от 2,5 месяцев до 10 лет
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

      <section class="services">
        <div class="container">
          <div class="services__content" id="lfk">
            <div class="services__top">
              <div class="services__box">
                <p class="services__title">
                  ЛФК / Массаж
                </p>
                <p class="services__time">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/services-time.svg" class="image" width="26" height="26" alt="svg">
                  Длительность занятия — 50 минут
                </p>
              </div>
              <div class="services__box">
                <p class="services__sale">
                  Скидка 5%
                </p>
                <ul class="list-reset services__list">
                  <li class="services__list-item">
                    В день первичного занятия;
                  </li>
                  <li class="services__list-item">
                    В день рождения ребенка;
                  </li>
                  <li class="services__list-item">
                    В день крайнего занятия по абонементу.
                  </li>
                </ul>
              </div>
            </div>
            <div class="services__btns">
              <button class="btn-reset services__prev">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/prev.svg" class="image" width="10" height="20" alt="svg">
              </button>
              <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M8.741 0.523076C4.23541 -1.42181 -0.531064 2.34024 0.0479728 7.13131C-0.0327991 13.1592 6.75922 14.9386 10.8916 11.3705C14.571 8.37456 12.8304 2.23466 8.741 0.523076ZM10.3614 8.35642C8.59904 12.5732 1.4047 12.4897 1.78016 7.04223C1.64599 5.38118 2.79842 3.89438 4.3457 3.40852C6.02284 2.78613 8.04142 3.07457 9.22369 4.49966C10.1318 5.54068 10.843 6.96659 10.3614 8.35642Z"
                  fill="#D00E6F" />
              </svg>
              <button class="btn-reset services__next">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/next.svg" class="image" width="11" height="21" alt="svg">
              </button>
            </div>
            <div class="services__wrapper">

                <div class="services__table">
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Персональные занятия</span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Вид абонемента</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">Стоимость</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">С учетом скидки 5%</span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Первичное занятие</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">1000 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text"> </span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Разовое занятие</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">3000 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text"> </span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Абонемент на 7 занятий</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">18200 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">17290 ₽</span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Абонемент на 10 занятий</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">25000 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">23750 ₽</span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Абонемент на 16 занятий</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">38400 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">36480 ₽</span>
                    </div>
                  </div>
                  <div class="services__row">
                    <div class="services__col">
                      <span class="services__text">Абонемент на 21 занятие</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">48300 ₽</span>
                    </div>
                    <div class="services__col">
                      <span class="services__text">45885 ₽</span>
                    </div>
                  </div>
                  
                </div>
                <div class="scrollbar">
                  <div class="thumb"></div>
                </div>   
              
              
            </div>
            
            <div class="services__wrapper services__wrapper--accent">
              
              <div class="services__table ">
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Выезд на дом</span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Вид абонемента</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">Стоимость</span>
                  </div>

                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Первичное занятие</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">1500 ₽</span>
                  </div>

                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Разовое занятие</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">3200 ₽</span>
                  </div>

                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Абонемент на 10 занятий</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">27000 ₽</span>
                  </div>

                </div>
               
              </div>
                <div class="scrollbar">
                  <div class="thumb"></div>
                </div> 
            </div>
            

            <a href="#" class="services__link">
              Оформить абонемент
              <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M22.2259 5.72709C21.1562 4.64688 19.8821 3.79039 18.478 3.20752C17.0739 2.62465 15.5678 2.32706 14.0476 2.33209C7.67758 2.33209 2.48591 7.52376 2.48591 13.8938C2.48591 15.9354 3.02258 17.9188 4.02591 19.6688L2.39258 25.6654L8.51758 24.0554C10.2092 24.9771 12.1109 25.4671 14.0476 25.4671C20.4176 25.4671 25.6092 20.2754 25.6092 13.9054C25.6092 10.8138 24.4076 7.90876 22.2259 5.72709ZM14.0476 23.5071C12.3209 23.5071 10.6292 23.0404 9.14758 22.1654L8.79758 21.9554L5.15758 22.9121L6.12591 19.3654L5.89258 19.0038C4.93305 17.472 4.42366 15.7012 4.42258 13.8938C4.42258 8.5971 8.73924 4.28043 14.0359 4.28043C16.6026 4.28043 19.0176 5.28376 20.8259 7.10376C21.7215 7.99494 22.4312 9.05506 22.9138 10.2226C23.3965 11.3902 23.6425 12.642 23.6376 13.9054C23.6609 19.2021 19.3442 23.5071 14.0476 23.5071ZM19.3209 16.3204C19.0292 16.1804 17.6059 15.4804 17.3492 15.3754C17.0809 15.2821 16.8942 15.2354 16.6959 15.5154C16.4976 15.8071 15.9492 16.4604 15.7859 16.6471C15.6226 16.8454 15.4476 16.8688 15.1559 16.7171C14.8642 16.5771 13.9309 16.2621 12.8342 15.2821C11.9709 14.5121 11.3992 13.5671 11.2242 13.2754C11.0609 12.9838 11.2009 12.8321 11.3526 12.6804C11.4809 12.5521 11.6442 12.3421 11.7842 12.1788C11.9242 12.0154 11.9826 11.8871 12.0759 11.7004C12.1692 11.5021 12.1226 11.3388 12.0526 11.1988C11.9826 11.0588 11.3992 9.63543 11.1659 9.05209C10.9326 8.49209 10.6876 8.56209 10.5126 8.55043H9.95258C9.75424 8.55043 9.45091 8.62043 9.18258 8.91209C8.92591 9.20376 8.17924 9.90376 8.17924 11.3271C8.17924 12.7504 9.21758 14.1271 9.35758 14.3138C9.49758 14.5121 11.3992 17.4288 14.2926 18.6771C14.9809 18.9804 15.5176 19.1554 15.9376 19.2838C16.6259 19.5054 17.2559 19.4704 17.7576 19.4004C18.3176 19.3188 19.4726 18.7004 19.7059 18.0238C19.9509 17.3471 19.9509 16.7754 19.8692 16.6471C19.7876 16.5188 19.6126 16.4604 19.3209 16.3204Z"
                  fill="white" />
              </svg>
            </a>
          </div>
          <div class="services__content" id="intr">
            <div class="services__top">
              <div class="services__box">
                <p class="services__title">
                  Сенсорная интеграция
                </p>
                <p class="services__time">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/services-time-2.svg" class="image" width="26" height="26" alt="svg">
                  <span>Мы подготовили для вас <button class="btn-reset" data-graph-path="video2">видео</button> о том,
                    для
                    кого занятия и как
                    они проходят</span>

                </p>
              </div>
              <div class="services__box">
                <p class="services__sale">
                  Скидка 5%
                </p>
                <ul class="list-reset services__list">
                  <li class="services__list-item">
                    В день первичного занятия;
                  </li>
                  <li class="services__list-item">
                    В день рождения ребенка;
                  </li>
                  <li class="services__list-item">
                    В день крайнего занятия по абонементу.
                  </li>
                </ul>
              </div>
            </div>
            <div class="services__btns">
                <button class="btn-reset services__prev">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/prev.svg" class="image" width="10" height="20" alt="svg">
                </button>
                <svg width="13" height="14" viewBox="0 0 13 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M8.741 0.523076C4.23541 -1.42181 -0.531064 2.34024 0.0479728 7.13131C-0.0327991 13.1592 6.75922 14.9386 10.8916 11.3705C14.571 8.37456 12.8304 2.23466 8.741 0.523076ZM10.3614 8.35642C8.59904 12.5732 1.4047 12.4897 1.78016 7.04223C1.64599 5.38118 2.79842 3.89438 4.3457 3.40852C6.02284 2.78613 8.04142 3.07457 9.22369 4.49966C10.1318 5.54068 10.843 6.96659 10.3614 8.35642Z"
                    fill="#D00E6F" />
                </svg>
                <button class="btn-reset services__next">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/next.svg" class="image" width="11" height="21" alt="svg">
                </button>
              </div>
            <div class="services__wrapper">
              <div class="services__table">
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Персональные занятия</span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Вид абонемента</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">Стоимость</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">С учетом скидки 5%</span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Первичная диагностика</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">3500 ₽</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text"> </span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Разовое занятие</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">2000 ₽</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text"> </span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Абонемент на 6 занятий</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">9600 ₽</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">9120 ₽</span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Абонемент на 12 занятий</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">18000 ₽</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">17100 ₽</span>
                  </div>
                </div>
                <div class="services__row">
                  <div class="services__col">
                    <span class="services__text">Абонемент на 24 занятий</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">33600 ₽</span>
                  </div>
                  <div class="services__col">
                    <span class="services__text">31920 ₽</span>
                  </div>
                </div>
                  
              </div>
               <div class="scrollbar">
                  <div class="thumb"></div>
                </div>    
            </div>
            

            <div class="services__block">
              <p class="services__subtitle">
                ВНИМАНИЕ!
              </p>
              <p class="services__descr">
                Абонементы и разовое посещение приобретаются строго после первичной диагностики!
              </p>
              <a href="<?php the_field('whatsapp','options'); ?>" class="services__link">
               Записаться на диагностику
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M22.2259 5.72709C21.1562 4.64688 19.8821 3.79039 18.478 3.20752C17.0739 2.62465 15.5678 2.32706 14.0476 2.33209C7.67758 2.33209 2.48591 7.52376 2.48591 13.8938C2.48591 15.9354 3.02258 17.9188 4.02591 19.6688L2.39258 25.6654L8.51758 24.0554C10.2092 24.9771 12.1109 25.4671 14.0476 25.4671C20.4176 25.4671 25.6092 20.2754 25.6092 13.9054C25.6092 10.8138 24.4076 7.90876 22.2259 5.72709ZM14.0476 23.5071C12.3209 23.5071 10.6292 23.0404 9.14758 22.1654L8.79758 21.9554L5.15758 22.9121L6.12591 19.3654L5.89258 19.0038C4.93305 17.472 4.42366 15.7012 4.42258 13.8938C4.42258 8.5971 8.73924 4.28043 14.0359 4.28043C16.6026 4.28043 19.0176 5.28376 20.8259 7.10376C21.7215 7.99494 22.4312 9.05506 22.9138 10.2226C23.3965 11.3902 23.6425 12.642 23.6376 13.9054C23.6609 19.2021 19.3442 23.5071 14.0476 23.5071ZM19.3209 16.3204C19.0292 16.1804 17.6059 15.4804 17.3492 15.3754C17.0809 15.2821 16.8942 15.2354 16.6959 15.5154C16.4976 15.8071 15.9492 16.4604 15.7859 16.6471C15.6226 16.8454 15.4476 16.8688 15.1559 16.7171C14.8642 16.5771 13.9309 16.2621 12.8342 15.2821C11.9709 14.5121 11.3992 13.5671 11.2242 13.2754C11.0609 12.9838 11.2009 12.8321 11.3526 12.6804C11.4809 12.5521 11.6442 12.3421 11.7842 12.1788C11.9242 12.0154 11.9826 11.8871 12.0759 11.7004C12.1692 11.5021 12.1226 11.3388 12.0526 11.1988C11.9826 11.0588 11.3992 9.63543 11.1659 9.05209C10.9326 8.49209 10.6876 8.56209 10.5126 8.55043H9.95258C9.75424 8.55043 9.45091 8.62043 9.18258 8.91209C8.92591 9.20376 8.17924 9.90376 8.17924 11.3271C8.17924 12.7504 9.21758 14.1271 9.35758 14.3138C9.49758 14.5121 11.3992 17.4288 14.2926 18.6771C14.9809 18.9804 15.5176 19.1554 15.9376 19.2838C16.6259 19.5054 17.2559 19.4704 17.7576 19.4004C18.3176 19.3188 19.4726 18.7004 19.7059 18.0238C19.9509 17.3471 19.9509 16.7754 19.8692 16.6471C19.7876 16.5188 19.6126 16.4604 19.3209 16.3204Z"
                    fill="white" />
                </svg>
              </a>
            </div>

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


<?php get_footer(); // подключаем footer.php 
?>