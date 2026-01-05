








<div class="graph-modal">
      <div class="graph-modal__container" role="dialog" aria-modal="true" id="modal"  data-graph-target="modal">
        <button class="btn-reset js-modal-close graph-modal__close" aria-label="Закрыть модальное окно"></button>
        <div class="graph-modal__content">
          <p class="graph-modal__title">
            Записаться на первое занятие
          </p>
          <?php echo do_shortcode('[contact-form-7 id="8b2c1c6" title="modal"]'); ?>
        </div>
      </div>
       <div class="graph-modal__container" role="dialog" aria-modal="true" id="modal3" data-graph-target="modal3">
        <button class="btn-reset js-modal-close graph-modal__close" aria-label="Закрыть модальное окно"></button>
        <div class="graph-modal__content">
          <p class="graph-modal__title">
            Спасибо за заявку!
          </p>
          <p class="graph-modal__descr">
            Мы свяжемся с Вами в ближайшее время.
          </p>
        </div>
      </div>
      <div class="graph-modal__container" role="dialog" aria-modal="true" data-graph-target="job">
        <button class="btn-reset js-modal-close graph-modal__close" aria-label="Закрыть модальное окно"></button>
        <div class="graph-modal__content">
          <p class="graph-modal__title">
            Отправить резюме
          </p>
          <input type="text" class="input-reset graph-modal__input" placeholder="Как к Вам обращаться?">
          <input type="tel" class="input-reset graph-modal__input" placeholder="+7 (999) 999-99-99">
          <textarea type="text" class="input-reset graph-modal__message" >Как к Вам обращаться?</textarea>
         
          <div class="graph-modal__block">
           
            <span class="graph-modal__file-text">Загрузите резюме</span>
             <label class="graph-modal__file-btn">
        
              Загрузить файл
              <input type="file" name="file" class="graph-modal__file">
            </label>
          </div>
          <div class="graph-modal__checkbox">
            <input type="checkbox" class="input-reset graph-modal__check">
            <span class="graph-modal__span">Я согласен с <a href="/politika-konfidenczialnosti">Политикой конфиденциальности</a></span>
          </div>
          <button class="btn-reset graph-modal__btn">Отправить резюме</button>
        </div>
      </div>
      <div class="graph-modal__container graph-modal__container--text" role="dialog" aria-modal="true"
        data-graph-target="text">
        <button class="btn-reset js-modal-close graph-modal__close" aria-label="Закрыть модальное окно"></button>
        <div class="graph-modal__content">
          <p class="graph-modal__subtitle">
            Почему мы открыли детский бассейн?
          </p>
          <p class="graph-modal__text">
            Когда у основателей бассейна, Михаила и Анны Кузнецовых, родился первый ребёнок, в Казани не было мест, где
            малышей
            обучали бы плаванию с рождения.
            Но они уже тогда понимали, насколько вода важна для здоровья ребёнка. Специалист по раннему плаванию
            рассказал: плавание
            с первых месяцев формирует сильный иммунитет, крепкие лёгкие, спокойную нервную систему и здоровое развитие.
            <br>
            <br>
            Михаил и Анна решили дать это своему ребёнку. <br>
            Однако подходящих условий не было: никакой методики, тёплой воды, спокойной атмосферы. <br>
            Сначала занятия проходили дома, в ванной. <br>
            А позже, когда ребёнку исполнилось три года, пришлось идти в большой общественный бассейн. Холодная вода,
            шум, <br>
            непривычные тренеры — ребёнок плакал и стрессовал. <br>
            То, что должно приносить пользу, превращалось в испытание. <br>
            <br>
            Тогда родители малыша поняли главное: <br>
            если для детей нет правильных условий — их нужно создать. <br>
            Так появился наш бассейн. <br>
            Бассейн, где: <br>
            -Тёплая вода и безопасная среда <br>
            -Тренеры, которые знают, как работать с малышами <br>
            -Атмосфера поддержки, а не соревнования <br>
            <br>
            Мы открылись сначала для своего ребёнка. <br>
            А сегодня — для всех семей, которые выбирают здоровый старт и бережный подход. <br>
            <br>
            Это не просто бассейн! <br>
            Это место, где детям комфортно расти, развиваться и радоваться воде — <br>
            с первых месяцев жизни.
          </p>
        </div>
      </div>
      <div class="graph-modal__container graph-modal__container--video" role="dialog" aria-modal="true" data-graph-target="video">
        <div class="graph-modal__box video">
          <button class="btn-reset graph-modal__play play"></button>
          <video class="graph-modal__video" playsinline preload="metadata">
            <source src="<?php echo get_template_directory_uri(); ?>/assets/hero-video.MP4" type="video/mp4; codecs=hvc1">
            <source src="<?php echo get_template_directory_uri(); ?>/assets/hero-video.MP4" type="video/webm">
          </video>
        </div>
        

      </div>
      <div class="graph-modal__container graph-modal__container--vertical" role="dialog" aria-modal="true" data-graph-target="video2">
        <div class="graph-modal__box video">
          <button class="btn-reset graph-modal__play play"></button>
          <video class="graph-modal__video" playsinline preload="metadata">
            <source src="<?php echo get_template_directory_uri(); ?>/assets/video-2.mp4" type="video/mp4; codecs=hvc1">
            <source src="<?php echo get_template_directory_uri(); ?>/assets/video-2.mp4" type="video/webm">
          </video>
        </div>
        

      </div>
    </div>

    <div class="menu" data-menu>
      <div class="menu__content">
        <p class="menu__name">
          Навигация
        </p>
        <a href="/#early" class="menu__link" data-menu-item>Чем полезен бассейн</a>
        <a href="/#choice" class="menu__link" data-menu-item>Тарифы</a>
        <a href="/#team" class="menu__link" data-menu-item>Инструктора и педагоги</a>
        <a href="/#first" class="menu__link" data-menu-item>Что потребуется для первого занятия</a>
        <a href="/#socials" class="menu__link" data-menu-item>Комната «Мать и дитя»</a>
        <a href="/#acardion" class="menu__link" data-menu-item>Ответы на вопросы</a>
        <a href="/#post" class="menu__link" data-menu-item>Полезные статьи</a>
        <p class="menu__name menu__name--accent">
          Компания
        </p>
        <a href="/o-nas" class="menu__link">О нас</a>
        <a href="/uslugi" class="menu__link">Услуги и цены</a>
        <a href="/instruktory" class="menu__link">Инструкторы</a>
        <a href="/vakansii" class="menu__link">Вакансии</a>
        <a href="/franshiza" class="menu__link">Франшиза</a>
        <a href="/blog" class="menu__link">Блог</a>
        <a href="/kontakty" class="menu__link">Контакты</a>

        <a href="tel:78432126551" class="menu__phone">
          <span>Работаем ежедневно 9:00 — 20:00</span>
          +7 (843) 212-65-51
        </a>
        <div class="menu__contacts">
          <a href="<?php the_field('whatsapp','options'); ?>" class="menu__contact">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-wat.svg" class="image" width="51" height="64" alt="svg">
          </a>
          <a href="<?php the_field('telegram','options'); ?>" class="menu__contact">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-tg.svg" class="image" width="51" height="64" alt="svg">
          </a>
        </div>
        <p class="menu__span">
          Мы в соц. сетях:
        </p>
        <div class="menu__contacts">
          <a href="<?php the_field('vk','options'); ?>" class="menu__contact">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-vk.svg" class="image" width="51" height="64" alt="svg">
          </a>
          <a href="<?php the_field('tik_tok','options'); ?>" class="menu__contact">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-tt.svg" class="image" width="51" height="64" alt="svg">
          </a>
          <a href="<?php the_field('instagram','options'); ?>" class="menu__contact">
            <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-inst.svg" class="image" width="51" height="64" alt="svg">
          </a>
        </div>
        <p class="menu__descr">
          *Instagram принадлежит компании Meta, признанной экстремистской и запрещённой на территории РФ
        </p>
        <a href="mailto:hi@morkotiki.ru" class="menu__mail">
          <span>Email:</span>
          hi@morkotiki.ru
        </a>
        <a href="mailto:zabota@morkotiki.ru" class="menu__mail">
          <span>Отдел заботы о клиентах:</span>
         zabota@morkotiki.ru
        </a>
      </div>
    </div>

    <footer class="footer">
      <div class="container">
        <div class="footer__content">
          <div class="footer__top">
            <div class="footer__box">
              <a href="/" class="footer__logo">
                <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/logo-2.webp" class="image" width="269" height="65" alt="logo">
              </a>
              <p class="footer__descr">
                Центр плавания и аквареабилитации для детей от 2,5 месяцев до 10 лет в Казани
              </p>
              <p class="footer__cop">
                ООО «МОРСКИЕ КОТИКИ» <br>
                ИНН: 1659205202
              </p>
              <a href="#" class="footer__more">Полная информация о компании</a>
            </div>
            <div class="footer__nav">
              <p class="footer__name">
                Навигация
              </p>
              <a href="/#early" class="footer__link">Чем полезен бассейн</a>
              <a href="/#choice" class="footer__link">Тарифы</a>
              <a href="/#team" class="footer__link">Инструктора и педагоги</a>
              <a href="/#first" class="footer__link">Что потребуется для первого занятия</a>
              <a href="/#socials" class="footer__link">Комната «Мать и дитя»</a>
              <a href="/#acardion" class="footer__link">Ответы на вопросы</a>
              <a href="/#acardion" class="footer__link">Полезные статьи</a>
            </div>
            <div class="footer__nav">
              <p class="footer__name">
                Компания
              </p>
              <a href="/o-nas" class="footer__link">О компании</a>
              <a href="/uslugi" class="footer__link">Услуги и цены</a>
              <a href="/instruktory" class="footer__link">Инструкторы</a>
              <a href="/vakansii" class="footer__link">Вакансии</a>
              <a href="/franshiza" class="footer__link">Франшиза</a>
              <a href="/blog" class="footer__link">Блог</a>
              <a href="/kontakty" class="footer__link">Контакты</a>

            </div>
            <div class="footer__nav footer__nav--accent">
              <p class="footer__name">
                Документы
              </p>
              <a href="https://disk.yandex.ru/i/WfUE2NcHfzKHLw" class="footer__link">Правила посещения</a>
              <a href="/pravila-oplaty-i-bezopasnosti" class="footer__link">Правила оплаты и безопасность </a>
              <a href="/vozvrat-denezhnyh-sredstv" class="footer__link">Возврат денежных средств</a>
              <a href="/pravila-vozvrata-tovara" class="footer__link">Правила возврата товара</a>
              <a href="https://disk.yandex.ru/d/AekJp63__hAgzg" class="footer__link">Скачать карту партнера</a>
              <a href="https://disk.yandex.ru/i/65gaDzF_C_zarw" class="footer__link">Договор оферты</a>
              <a href="/politika-konfidenczialnosti" class="footer__link">Политика конфиденциальности</a>
            </div>
          </div>
          <div class="footer__bot">
            <div class="footer__item">
              <p class="footer__text">
                Работаем eжедневно 9:00 — 20:00
              </p>
              <a href="tel:+78432126551" class="footer__phone">+7 (843) 212-65-51</a>
              <div class="footer__contacts">
                <a href="<?php the_field('whatsapp','options'); ?>" class="footer__contact">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-wat.svg" class="image" width="51" height="64" alt="svg">
                </a><a href="<?php the_field('telegram','options'); ?>" class="footer__contact">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-tg.svg" class="image" width="51" height="64" alt="svg">
                </a>
              </div>
            </div>
            <div class="footer__item">
              <p class="footer__address">
                <b>Адрес:</b>
                420073 г. Казань, ул. Аделя Кутуя, д 145Б, Корпус 1
              </p>
            </div>
            <div class="footer__item">
              <a href="mailto:hi@morkotiki.ru" class="footer__mail"><b>Email:</b> hi@morkotiki.ru</a>
              <a href="mailto:zabota@morkotiki.ru" class="footer__mail"><b>Отдел заботы о клиентах:</b> <br>
                zabota@morkotiki.ru</a>
            </div>
            <div class="footer__item">
              <p class="footer__accent">
                Мы в соц. сетях:
              </p>
              <div class="footer__contacts">
                <a href="<?php the_field('vk','options'); ?>" class="footer__contact">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-vk.svg" class="image" width="51" height="64" alt="svg">
                </a>
                <a href="<?php the_field('tik_tok','options'); ?>" class="footer__contact">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-tt.svg" class="image" width="51" height="64" alt="svg">
                </a>
                <a href="<?php the_field('instagram','options'); ?>" class="footer__contact">
                  <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/footer-inst.svg" class="image" width="51" height="64" alt="svg">
                </a>
              </div>
              <p class="footer__span">
                *Instagram принадлежит компании Meta, признанной экстремистской и запрещённой на территории РФ
              </p>
              <p class="footer__cop footer__cop--accent">
                ООО «МОРСКИЕ КОТИКИ» <br>
                ИНН: 1659205202
              </p>
              <a href="#" class="footer__more footer__more--accent">Полная информация о компании</a>
            </div>
          </div>
          <p class="footer__cap">
            Разработка и продвижение сайтов RA-SVET.PRO
          </p>
        </div>

      </div>
    </footer>
    <?php wp_footer() ?>
  </div>
</body>

</html>