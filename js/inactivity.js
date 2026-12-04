// SESSION EXPIRE FOR AUTHORIZED PAGES
function startInactivityTimer() {
  let timeout;

  function logout() {
    window.location.href = "/homy/controller/auth/logout.php?timeout=1";
  }

  function resetTimer() {
    clearTimeout(timeout);
    timeout = setTimeout(logout, 600000); // 10 mins
  }

  ["load", "mousemove", "keypress", "click", "scroll"].forEach((event) => {
    window.addEventListener(event, resetTimer);
  });
}

if (typeof isLoggedIn !== "undefined" && isLoggedIn) {
  startInactivityTimer();
}