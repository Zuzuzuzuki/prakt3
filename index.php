<?php
require_once 'content-helper.php';

$heroContent = getContent('index', 'hero');
$intro1Content = getContent('index', 'intro1');
$intro2Content = getContent('index', 'intro2');
$featuresContent = getContent('index', 'features');
$projectsContent = getContent('index', 'projects');
$blogContent = getContent('index', 'blog');
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>QuantumScript</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Kurale&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="styles.css" />
    <script src="auth.js" defer></script>
  </head>
  <body>
    <header class="hero">
      <nav class="nav">
        <div class="nav__logo">
          <img src="img/QS.png" alt="QS" />
        </div>
        <ul class="nav__links">
          <li><a href="index.php">Главная</a></li>
          <li><a href="kurs.html">Курсы</a></li>
          <li><a href="plagin.html">Плагины</a></li>
          <li><a href="uslugi.html">Услуги</a></li>
          <li><a href="onas.html">О нас</a></li>
          <li><a href="contacts.html">Контакты</a></li>
        </ul>
        <div class="nav__actions">
          <a href="login.html" class="nav__login">Вход</a>
        </div>
      </nav>

      <div class="hero__content">
        <div class="hero__text">
          <?php if ($heroContent): ?>
            <?php displayTitle($heroContent['title'], 'h1'); ?>
            <?php if ($heroContent['content_text']): ?>
              <p style="margin-top: 1rem; font-size: 1.1rem; color: rgba(255,255,255,0.9);">
                <?php displayContent($heroContent['content_text'], true); ?>
              </p>
            <?php endif; ?>
          <?php else: ?>
            <h1>
              Разработчик QuantumScript <br />
              и любитель кофе.
            </h1>
          <?php endif; ?>
          <a class="button button--outline" href="404.html">Наймите эксперта</a>
        </div>
      </div>
    </header>

    <main>
      <section class="intro">
        <div class="intro__card">
          <img
            src="img/Squar-Agency-Devon-Stank-Squarespace-Developer 1.png"
            alt="Devon"
          />
        </div>
        <div class="intro__content">
          <?php if ($intro1Content): ?>
            <?php displayTitle($intro1Content['title'], 'h3'); ?>
            <?php if ($intro1Content['content_text']): ?>
              <p><?php displayContent($intro1Content['content_text'], true); ?></p>
            <?php endif; ?>
          <?php else: ?>
            <h3>Моя основная задача — быть разработчиком QuantumScript.</h3>
            <p>
              Давайте будем честны и отбросим маркетинговую чушь. Вам нужен сайт,
              который выглядит потрясающе и действительно работает. В общем, то,
              чем я занимаюсь. Если вы хотите узнать больше о сотрудничестве со
              мной, загляните на мой сайт.
            </p>
          <?php endif; ?>
          <a class="button button--ghost" href="404.html">Узнать больше →</a>
        </div>
      </section>

      <section class="intro intro--reverse">
        <div class="intro__content">
          <?php if ($intro2Content): ?>
            <?php displayTitle($intro2Content['title'], 'h3'); ?>
            <?php if ($intro2Content['content_text']): ?>
              <p><?php displayContent($intro2Content['content_text'], true); ?></p>
            <?php endif; ?>
          <?php else: ?>
            <h3>
              Моя другая страсть — создание мощных персональных брендов.
            </h3>
            <p>
              После того как я в течение последних 8 лет управлял собственным
              бизнесом как личным брендом и понял, что у меня есть секрет в этом, я
              наконец-то собрал свои мысли об этом в полноценный курс с моей точки
              зрения. Узнайте, что сработало, а что нет.
            </p>
          <?php endif; ?>
          <a class="button button--ghost" href="404.html">Узнать больше →</a>
        </div>
        <div class="intro__card">
          <img src="img/Why-I-Started-a-Personal-Brand 1.png" alt="Coffee shop" />
        </div>
      </section>

      <section class="features">
        <?php if ($featuresContent): ?>
          <?php displayTitle($featuresContent['title'], 'h2'); ?>
        <?php else: ?>
          <h2>Все в QuantumScript.</h2>
        <?php endif; ?>
        <div class="features__grid">
          <?php
          $featuresItems = getContentBySection('index', 'features');
          if (empty($featuresItems)) {
           
            ?>
            <article class="feature">
              <h4>Магазин кодов</h4>
              <p>
                Созданные экспертом, эти высококачественные плагины, фрагменты
                кода и поддержка помогут вам развивать ваш сайт на QuantumScript.
              </p>
              <a href="404.html">Просмотреть Все плагины</a>
            </article>
            <article class="feature">
              <h4>Сборки сайта</h4>
              <p>
                Хотите, чтобы я полностью создал для вас индивидуальный и
                уникальный сайт на QuantumScript? Узнайте, как я работаю со всеми
                своими клиентами, чтобы воплотить это в жизнь.
              </p>
              <a href="404.html">Наймите разработчика</a>
            </article>
            <article class="feature">
              <h4>Консультирование</h4>
              <p>
                Вы создали свой собственный сайт на QuantumScript и вам нужна
                помощь? Обращайтесь ко мне для индивидуального обучения, запроса
                функций или просто для ответов на ваши вопросы.
              </p>
              <a href="404.html">Узнать больше</a>
            </article>
            <article class="feature">
              <h4>Моя Работа</h4>
              <p>
                Не стесняйтесь взглянуть на некоторые из последних проектов
                QuantumScript, над которыми я работал, и на то, с какими клиентами
                я обычно работаю.
              </p>
              <a href="404.html">Просмотр проектов</a>
            </article>
            <article class="feature">
              <h4>Онлайн-курсы</h4>
              <p>
                Ознакомьтесь с моими предстоящими онлайн-курсами QuantumScript для
                самостоятельного обучения. Они разработаны, чтобы помочь вам
                освоиться с последней версией 7.1.
              </p>
              <a href="404.html">Просмотр курсов</a>
            </article>
            <article class="feature">
              <h4>Протяни руку</h4>
              <p>
                Хотите нанять разработчика или консультанта QuantumScript или у
                вас просто есть общий вопрос, на который нужно получить ответ?
                Свяжитесь с нами.
              </p>
              <a href="404.html">Свяжитесь со мной</a>
            </article>
            <?php
          } else {
            foreach ($featuresItems as $feature) {
              ?>
              <article class="feature">
                <?php displayTitle($feature['title'], 'h4'); ?>
                <?php if ($feature['content_text']): ?>
                  <p><?php displayContent($feature['content_text'], true); ?></p>
                <?php endif; ?>
              </article>
              <?php
            }
          }
          ?>
        </div>
      </section>

      <section class="projects">
        <div class="section__head">
          <?php if ($projectsContent): ?>
            <p><?php displayContent($projectsContent['title']); ?></p>
            <?php if ($projectsContent['content_text']): ?>
              <h2><?php displayContent($projectsContent['content_text']); ?></h2>
            <?php endif; ?>
          <?php else: ?>
            <p>Последние проекты QuantumScript</p>
            <h2>
              Как разработчик QuantumScript, я могу рассказать о некоторых
              последних проектах QuantumScript, над которыми я работал.
            </h2>
          <?php endif; ?>
        </div>
        <div class="projects__grid">
          <figure>
            <img src="img/_12A2833 1.png" alt="Project 1" />
            <figcaption>Компания ELEMENTARY COFFEE CO.</figcaption>
          </figure>
          <figure>
            <img src="img/image 18.png" alt="Project 2" />
            <figcaption>Italian Gusto Usa Llc</figcaption>
          </figure>
        </div>
      </section>

      <section class="blog">
        <div class="section__head">
          <?php if ($blogContent): ?>
            <p><?php displayContent($blogContent['title']); ?></p>
            <?php if ($blogContent['content_text']): ?>
              <h2><?php displayContent($blogContent['content_text']); ?></h2>
            <?php endif; ?>
          <?php else: ?>
            <p>Последние записи в блоге</p>
            <h2>
              Ознакомьтесь с некоторыми моими мыслями и наблюдениями, основанными
              на опыте разработчика QuantumScript.
            </h2>
          <?php endif; ?>
        </div>
        <div class="blog__grid">
          <article class="blog__card">
            <img src="img/image 19.png" alt="Видео" />
            <h4>Я начал вести видеоблог</h4>
            <p>
              Square Mindset — это серия постов, в которых буду рассказывать о
              своём пути к тому, чтобы моё агентство SQUAR зарабатывало 12 000
              000 рублей в год.
            </p>
          </article>
          <article class="blog__card">
            <img src="img/image 20.png" alt="Курс" />
            <h4>Представляем Squar Mindset</h4>
            <p>
              Сегодня я хотел бы представить вам свою новую команду SQUAR. Мы —
              прогрессивное цифровое агентство, ориентированное на модели.
            </p>
          </article>
          <article class="blog__card">
            <img src="img/image 21.png" alt="Магазин" />
            <h4>Рост магазина кодов</h4>
            <p>
              My Code Shop был создан для помощи предпринимателям поддерживать
              растущее сообщество QuantumScript. Теперь пришло время
              расшириться.
            </p>
          </article>
        </div>
      </section>
    </main>

    <footer class="footer">
      <div class="footer__banner">
        <div>
          <p>привет, vitoangelo.com</p>
          <p>(999) 525-52-52</p>
        </div>
        <div class="footer__logo">QS</div>
        <div class="footer__socials">
          <img src="img/socials.png" alt="Twitter" />
          <img src="img/socials (1).png" alt="Instagram" />
          <img src="img/socials (2).png" alt="Facebook" />
          <img src="img/socials (3).png" alt="LinkedIn" />
        </div>
      </div>
      <div class="footer__bottom">
        <p>
          © 2025 Вито Анджело. Все права защищены. Разработчик и основатель
          Quant
        </p>
        <p>Условия обслуживания. Правила возврата. Политика конфиденциальности</p>
      </div>
    </footer>
  </body>
</html>

