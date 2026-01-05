<?php
/*
     Template Name: Франшиза
    */
get_header(''); 
?>
<main class="main">
      <section class="hero hero--franchise">
        <div class="container">
          <div class="hero__content">
            <h1 class="hero__title">
              Зарабатывайте  <br>
              <p>от 400 000 ₽ в месяц</p>  <br>
              на стабильном бизнесе с детьми
            </h1>
            <p class="hero__text">
              Откройте бассейн по франшизе <br> «Морские котики» <br> для детей от 2,5 месяцев до 10 лет
            </p>
            <button class="btn-reset hero__btn" data-graph-path="modal">Узнать подробнее</button>
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-franchise-1.webp" class="hero__franchise-img image" width="474"
              height="447" alt="img">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/hero-franchise-2.webp" class="hero__franchise-svg image" width="322"
              height="211" alt="img">

          </div>
        </div>
      </section>
      <section class="way">
        <div class="container">
          <h1 class="way__title">
            Почему бассейны для детей в 2026 году очень выгодны?
          </h1>
          <div class="way__content">
            <div class="way__inner">
              <div class="way__item">
                <p class="way__subtitle">
                  Крупным городам не хватает качественных бассейнов
                </p>
                <p class="way__text">
                  В России на 30 000 человек приходится 1 бассейн, когда в США на 1300 человек приходится бассейн,
                  а в Германии и вовсе
                  на 1100 человек.
                </p>
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/way-count-1.svg" class="image" width="45" height="48" alt="svg">
              </div>
              <div class="way__item">
                <p class="way__subtitle">
                  Дети до 10 лет вынуждены ходить в холодные общие бассейны
                </p>
                <p class="way__text">
                  Дети начинают болеть, и родители их перестают водить. У нас же постоянная теплая вода 30 градусов,
                  комфортная зона
                  ожидания и просторная комната переодевания.
                </p>
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/way-count-2.svg" class="image" width="45" height="48" alt="svg">
              </div>

              <div class="way__item">
                <p class="way__subtitle">
                  Поможем найти инвестора
                </p>
                <p class="way__text">
                  У нас большой опыт в сфере инвестиций, поэтому мы готовы им делиться и помогать тем, кто хочет открыть
                  детский бассейн.
                  Поможем найти надежного инвестора и выстроить с ним доверительные отношения.
                </p>
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/way-count-3.svg" class="image" width="45" height="48" alt="svg">
              </div>
              <div class="way__item">
                <p class="way__subtitle">
                  Обучаем бизнесу с нуля
                </p>
                <p class="way__text">
                  Для того, чтобы открыть детский бассейн не обязательно быть тренером или иметь опыт работы с детьми.
                  Главное — иметь
                  желание развиваться в детской сфере и увеличивать свой доход.
                </p>
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/way-count-4.svg" class="image" width="45" height="48" alt="svg">
              </div>

            </div>

            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/wat-content.webp" class="image" width="439" height="379" alt="img">
          </div>
        </div>
      </section>

      <section class="look">
        <div class="container">
          <h2 class="look__title">
            Посмотрите видео <br> о нашем бассейне
          </h2>
          <p class="look__text">
            Мы рассказали подробно о работе нашего центра с точки зрения бизнеса, а теперь готовы созвониться с Вами
            и ответить
            на все возникшие вопросы.
          </p>
          <div class="look__content video">
            <video playsinline preload="metadata" poster="<?php echo get_template_directory_uri(); ?>/assets/img/look-poster.webp">
              <source src="video-1.mp4" type="video/mp4; codecs=hvc1">
              <source src="video-1.mp4" type="video/webm">
            </video>
            <div class="look__play-box">
              <button class="btn-reset look__play play"></button>
            </div>
            
          </div>
          <button class="btn-reset look__btn" data-graph-path="modal">Заказать звонок</button>
        </div>
      </section>

      <section class="indicators">
        <div class="container">
          <div class="indicators__content">
            <h2 class="indicators__title">
              Посмотрите показатели на примере города Казань
            </h2>
            <ul class="list-reset indicators__list">
              <li class="indicators__list-item">
                <p class="indicators__count">
                  от 400 000 ₽
                </p>
                <p class="indicators__descr">
                  Чистая прибыль
                </p>
              </li>
              <li class="indicators__list-item">
                <p class="indicators__count">
                  6500 ₽
                </p>
                <p class="indicators__descr">
                  Средний чек клиента
                </p>
              </li>
              <li class="indicators__list-item">
                <p class="indicators__count">
                  41%
                </p>
                <p class="indicators__descr">
                  Загрузка на старте
                </p>
              </li>
              <li class="indicators__list-item">
                <p class="indicators__count">
                  368
                </p>
                <p class="indicators__descr">
                  В среднем продано абонементов в месяц
                </p>
              </li>
              <li class="indicators__list-item">
                <p class="indicators__count">
                  1166
                </p>
                <p class="indicators__descr">
                  Среднее число занятий в месяц
                </p>
              </li>
              <li class="indicators__list-item">
                <p class="indicators__count">
                  73%
                </p>
                <p class="indicators__descr">
                  Возвращаемость клиентов
                </p>
              </li>
            </ul>
            <div class="indicators__text">
              Успейте занять нишу в своем городе, пока еще есть места
            </div>
            <button class="btn-reset indicators__btn" data-graph-path="modal">Обсудить детали</button>
          </div>
        </div>
      </section>

      <section class="franchise">
        <div class="container">
          <h2 class="franchise__title">
            Франшиза идеально подходит
          </h2>
          <ul class="list-reset franchise__list">
            <li class="franchise__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/franchise-svg-1.svg" class="image" width="94" height="94" alt="svg">
              Инструкторам <br> по плаванию
            </li>
            <li class="franchise__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/franchise-svg-2.svg" class="image" width="76" height="76" alt="svg">
              Родителям или <br> мамам в декрете
            </li>
            <li class="franchise__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/franchise-svg-3.svg" class="image" width="79" height="80" alt="svg">
              Предпринимателям <br> с любым опытом
            </li>
          </ul>
          <div class="franchise__content">
            <div class="franchise__inner">
              <p class="franchise__subtitle">
                Опыт в бизнесе или работе с детьми не обязателен
              </p>
              <p class="franchise__text">
                <b>Открыть детский бассейн может каждый человек:</b> инструктор по плаванию, который задумывается
                о собственном бизнесе или
                мама в декрете, желающая иметь собственный доход. Либо предприниматель, который хочет открыть новый
                бизнес. Франшиза
                подходит всем, кто хочет реализовать социально значимый проект для развития детей.
              </p>
              <p class="franchise__text">
                Необязательно иметь опыт в работе с детьми или знания в сфере бизнеса. <b>Мы всему вас обучим</b>
                и поможем в реализации
                бизнеса.
              </p>
               <div class="franchise__box franchise__box--accent">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/franchise-img.webp" class="franchise__img image" width="426" height="494"
                  alt="img">
                <p class="franchise__name">
                  Михаил Кузнецов <br>
                  <span>основатель центра</span>

                </p>
              </div>
              <p class="franchise__accent">
                Оставьте заявку для связи <br>
                лично с директором компании
              </p>
              <button class="btn-reset franchise__btn" data-graph-path="modal">Связаться с основателем</button>
            </div>
            <div class="franchise__box">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/franchise-img.webp" class="franchise__img image" width="426" height="494"
                alt="img">
              <p class="franchise__name">
                Михаил Кузнецов <br>
                <span>основатель центра</span>

              </p>
            </div>
          </div>
        </div>
      </section>

      <section class="included">
        <div class="container">
          <div class="included__content">
            <div class="included__inner">
              <h2 class="included__title">
                Что включено во франшизу
              </h2>
              <ul class="list-reset included__list">
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Сопровождение от подбора помещения до первой продажи!
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Подбор персонала
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Обучение персонала
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Полная оцифровка бизнеса
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  CRM система
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Поддержка на протяжении всей работы
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Подбрираем выгодную систему
                  налогообложения
                </li>
                <li class="included__list-item">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/dot.svg" class="image" width="12" height="13" alt="svg">
                  Маркетинговые материалы и снабжения
                  заявками в первый месяц работы
                </li>
              </ul>
            </div>
            <div class="included__form">
              <p class="included__name">
                Узнайте стоимость открытия в вашем городе
              </p>
              <P class="included__descr">
                Менеджер свяжется с Вами в течение 15 минут
              </P>
              <?php echo do_shortcode('[contact-form-7 id="8b67842" title="included"]'); ?>
            </div>
          </div>
        </div>
      </section>

      <section class="room">
        <div class="container">
          <div class="room__content">
            <div class="room__inner">
              <h2 class="room__title">
                Подберем помещение и поможем сделать в нем бассейн
              </h2>
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/room-img.webp" class="room__img room__img--accent image" width="451" height="438" alt="img">
              <p class="room__text">
                Поможем с выбором <b>подходящего помещения,</b> подскажем как определить оптимальное местоположение
                в вашем городе.
              </p>
              <p class="room__text">
                <b>Проектируем внутреннюю планировку</b> основных помещений бассейна <b>для соответствии гигиеническому
                  принципу поточности:</b>
                продвижение посетителей осуществляется по функциональной схеме — гардероб, раздевальня, душевая, ножная
                ванна, ванна
                бассейна.
              </p>
              <p class="room__accent">
                Проект входит в стоимость франшизы.
              </p>
            </div>
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/room-img.webp" class="room__img image" width="451" height="438" alt="img">
          </div>
        </div>
      </section>

      <section class="staff">
        <div class="container">
          <h2 class="staff__title">
            Лично подбираем и обучаем персонал
          </h2>
          <p class="staff__descr">
            На старте подберем 2 администратора и 5 тренеров. Дадим структуру, как нанимать персонал. Всегда
            подсказываем,
            помогаем. Если кто-то уйдет мы найдем замену.
          </p>
          <div class="staff__box">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/staff-img.webp" class="staff__img image" width="970" height="464" alt="img">
            <p class="staff__name">
              Дружная команда центра «Морские котики» в Казани
            </p>
          </div>
          <p class="staff__subtitle">
            Помогаем правильно оформить бизнес
          </p>
          <ul class="list-reset staff__list">
            <li class="staff__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/staff-svg-1.svg" class="image" width="100" height="88" alt="svg">
              <p class="staff__accent">
                Сбор документов
              </p>
              <p class="staff__text">
                Подготовим документы <br> для открытия
              </p>
            </li>
            <li class="staff__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/staff-svg-2.svg" class="image" width="110" height="91" alt="svg">
              <p class="staff__accent">
                Выбор режима налогообложения
              </p>
              <p class="staff__text">
                Поможем выбрать схему <br> налогообложения
              </p>
            </li>
            <li class="staff__list-item">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/staff-svg-3.svg" class="image" width="108" height="99" alt="svg">
              <p class="staff__accent">
                Подача в налоговую
              </p>
              <p class="staff__text">
                Сформируем все необходимые <br> документы для подачи в налоговую
              </p>
            </li>
          </ul>
        </div>

      </section>

      <section class="appear">
        <div class="container">
          <h2 class="appear__title">
            Как будет выглядеть ваш будущий центр плавания?
          </h2>
          <div class="swiper appear__swiper">
            <button class="btn-reset appear__prev">
              <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path
                  d="M9.51193 1.41297L8.09727 -0.000362396L0.391934 7.7023C0.267728 7.82573 0.169156 7.9725 0.101892 8.13416C0.0346284 8.29583 0 8.4692 0 8.6443C0 8.8194 0.0346284 8.99278 0.101892 9.15444C0.169156 9.31611 0.267728 9.46288 0.391934 9.5863L8.09727 17.293L9.5106 15.8796L2.2786 8.6463L9.51193 1.41297Z"
                  fill="#0069B8" />
              </svg>
            </button>
            <button class="btn-reset appear__next">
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
              <?php if(have_rows('appear-swiper')): ?>
                  <?php while(have_rows('appear-swiper')): the_row(); ?>
                      <div class="swiper-slide">
                        <img loading="lazy" src="<?php the_sub_field('appear-img'); ?>" class="image" width="770" height="452" alt="img">
                      </div>
  
                  <?php endwhile; ?>
                <?php endif; ?>
            </div>
          </div>

          <div class="appear__content">
            <div class="appear__wrapper">
              <h2 class="appear__subtitle">
                Запишитесь на экскурсию
                по детскому бассейну <br> «Морские котики»
              </h2>
              <p class="appear__descr">
                Менеджер свяжется с Вами в течение 15 минут. Подберем удобное время встречи, на которой покажем
                и расскажем,
                как
                работает бизнес.
              </p>
              <p class="appear__accent">
                Это бесплатно и ни к чему Вас не обязывает!
              </p>
              <div class="appear__form">
                
                <?php echo do_shortcode('[contact-form-7 id="955d0c0" title="apper"]'); ?>
              
                
              </div>
              <div class="appear__wrap">
                <div class="appear__box">
                  <a href="tel:" class="appear__phone">
                    <span>Контактный номер:</span>
                    8 (843) 212-65-51
                  </a>
                  <div class="appear__list">
                    <a href="<?php the_field('whatsapp','options'); ?>" class="appear__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/appear-svg-1.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('telegram','options'); ?>" class="appear__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/appear-svg-2.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>
                <div class="appear__box">
                  <p class="appear__text">
                    Следите за нами
                    в социальных сетях:
                  </p>
                  <div class="apper__list">
                    <a href="<?php the_field('vk','options'); ?>" class="appear__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/appear-svg-3.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('tik_tok','options'); ?>" class="appear__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/appear-svg-4.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                    <a href="<?php the_field('instagram','options'); ?>" class="appear__list-item">
                      <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/appear-svg-5.svg" class="image" width="52" height="64" alt="svg">
                    </a>
                  </div>
                </div>
              </div>


            </div>

          </div>
      </section>

    </main>


<?php get_footer(); // подключаем footer.php 
?>