document.addEventListener("DOMContentLoaded", () => {
  // Dashboard page
  if (document.getElementById("rs-dashboard")) {
    import("./todo.js").then((m) => m.initDashboard());
  }

  // Feed page
  if (document.getElementById("rs-feed")) {
    import("./feed.js").then((m) => m.initFeed());
  }

  // Profile page
  if (document.getElementById("rs-profile")) {
    import("./profile.js").then((m) => m.initProfile());
  }

  // Users page
  if (document.getElementById("rs-users")) {
    import("./users.js").then((m) => m.initUsers());
  }

  // Auth pages
  if (document.getElementById("rs-login")) {
    import("./auth.js").then((m) => m.initLogin());
  }

  if (document.getElementById("rs-register")) {
    import("./auth.js").then((m) => m.initRegister());
  }
});
