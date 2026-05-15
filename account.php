<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html');
    exit;
}

require __DIR__ . '/db.php';

$stmt = $pdo->prepare('SELECT first_name, last_name, email, is_admin FROM users WHERE id = :id LIMIT 1');
$stmt->execute(['id' => $_SESSION['user_id']]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: login.html');
    exit;
}

$fullName = trim($user['first_name'] . ' ' . $user['last_name']);
$showSuccess = isset($_GET['logged']) && $_GET['logged'] === '1';
?>
<!DOCTYPE html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Личный кабинет — QS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Kurale&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="styles.css" />
    <script src="auth.js" defer></script>
  </head>
  <body class="account-page">
    <header class="hero hero--compact">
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
          <span class="nav__user"><?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></span>
          <a href="logout.php" class="nav__login">Выход</a>
        </div>
      </nav>
      <div class="account-hero">
        <h1>Личный кабинет</h1>
        <p>Здравствуйте, <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>.</p>
      </div>
    </header>

    <main class="account-main">
      <section class="account-card">
        <h2>Ваш профиль</h2>
        <div class="account-grid">
          <div>
            <p class="account-label">Имя</p>
            <p class="account-value"><?php echo htmlspecialchars($user['first_name'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
          <div>
            <p class="account-label">Фамилия</p>
            <p class="account-value"><?php echo htmlspecialchars($user['last_name'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
          <div>
            <p class="account-label">Email</p>
            <p class="account-value"><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></p>
          </div>
          <?php if ($user['is_admin']): ?>
          <div style="grid-column: 1 / -1; margin-top: 1rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
            <p class="account-label" style="color: #e1a87a; margin-bottom: 0.75rem;">Администратор</p>
            <a href="admin-login.php" class="button button--outline" style="display: inline-block;">Войти в админ-панель</a>
          </div>
          <?php endif; ?>
        </div>
      </section>
    </main>

    <div class="success-modal" id="login-success" data-visible="<?php echo $showSuccess ? 'true' : 'false'; ?>">
      <div class="success-modal__card">
        <h3>Вы успешно зашли</h3>
        <p>Теперь личный кабинет доступен.</p>
        <button class="auth-button success-modal__close" type="button">Закрыть</button>
      </div>
    </div>

    <script>
      (function () {
        const modal = document.getElementById('login-success');
        const shouldShow = modal?.dataset.visible === 'true';
        if (!modal || !shouldShow) return;
        modal.classList.add('is-open');

        const close = () => modal.classList.remove('is-open');
        modal.addEventListener('click', (e) => {
          if (e.target === modal) close();
        });
        const btn = modal.querySelector('.success-modal__close');
        if (btn) btn.addEventListener('click', close);
        setTimeout(close, 4000);
      })();
    </script>
  </body>
</html>

