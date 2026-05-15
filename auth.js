document.addEventListener('DOMContentLoaded', () => {
  fetch('session-status.php', { credentials: 'same-origin' })
    .then((res) => res.ok ? res.json() : null)
    .then((data) => {
      if (!data || !data.loggedIn) return;

      const userLabel = data.firstName
        ? ` ${data.firstName}${data.lastName ? ' ' + data.lastName : ''}`
        : 'Личный кабинет';

      document.querySelectorAll('.nav__actions').forEach((actions) => {
        actions.innerHTML = `
          <a href="account.php" class="nav__login">${userLabel}</a>
          <a href="logout.php" class="nav__login nav__logout">Выход</a>
        `;
      });
    })
    .catch(() => {
    });
});

