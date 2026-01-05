




<!DOCTYPE html>
<html lang="ru" class="page">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="format-detection" content="telephone=no, date=no, address=no, email=no" />
  <meta name="theme-color" content="#111111">
  <title>Морские котики</title>
  <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Onest-Bold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Onest-Medium.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Onest-Regular.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/Onest-SemiBold.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?php echo get_template_directory_uri(); ?>/assets/fonts/ofont.ru_Riffic.woff2" as="font" type="font/woff2" crossorigin>
   <?php wp_head() ?>
</head>

<body class="page__body">
  <div class="site-container">
    <header class="header">
      <div class="container">
        <div class="header__content">
          <div class="header__box">
            <a href="/" class="header__logo">
              <img loading="lazy" src="<?php echo get_template_directory_uri(); ?>/assets/img/logo.webp" class="image" width="224" height="40" alt="Logo">
            </a>
            <p class="header__text">
              Центр плавания и аквареабилитации <br>
              для детей от 2,5 месяцев до 10 лет в Казани
            </p>
          </div>
          <div class="header__contacts">
            <a href="tel:78432126551" class="header__phone">
              +7 (843) 212-65-51
              <span>Ежедневно 9:00 — 20:00</span>
            </a>
            <button class="btn-reset header__btn" data-graph-path="modal">Заказать звонок</button>
            <button class="btn-reset header__burger" aria-label="Открыть меню" aria-expanded="false" data-burger>
            </button>
          </div>
        </div>

        <div class="header__nav">
          <a href="/o-nas/" class="header__link">О нас</a>
          <div class="header__item">
            <a href="/uslugi/" class="header__link">
              Услуги и цены
              <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0.75 0.749999L5.75 5.75L10.75 0.75" stroke="#003F6E" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </a>
            <div class="header__sublist">
              <a href="/uslugi/#basic" class="header__sublink">Занятия в бассейне</a>
              <a href="/uslugi/#lfk" class="header__sublink">ЛФК / Массаж</a>
              <a href="/uslugi/#intr" class="header__sublink">Сенсорная интеграция</a>
            </div>
          </div>
          
          <a href="/instruktory/" class="header__link">Инструкторы</a>
          <a href="/vakansii/" class="header__link">Вакансии</a>
          <a href="/franshiza/" class="header__link">Франшиза</a>
          <a href="/blog/" class="header__link">Блог</a>
          <a href="/kontakty/" class="header__link">Контакты</a>
        </div>
      </div>
    </header>