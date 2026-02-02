export function initLogin() {
  const root = document.getElementById("rs-login");
  if (!root) return;

  const userEl = document.getElementById("login-username");
  const passEl = document.getElementById("login-password");
  const btn = document.getElementById("login-btn");
  const errEl = document.getElementById("login-error");

  btn.addEventListener("click", login);

  async function login(e) {
    e.preventDefault();
    errEl.textContent = "";

    const username = userEl.value.trim();
    const password = passEl.value;

    if (!username || !password) {
      errEl.textContent = "Username and password required";
      return;
    }

    const res = await fetch(`${RS_APP.api}/auth/login`, {
      method: "POST",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ username, password }),
    });

    const data = await res.json();

    if (!data.success) {
      errEl.textContent =
        data.message.replace(/<[^>]*>?/gm, "") || "Login failed";
      return;
    }

    window.location.href = "/dashboard";
  }
}

export function initRegister() {
  const root = document.getElementById("rs-register");
  if (!root) return;

  const userEl = document.getElementById("register-username");
  const emailEl = document.getElementById("register-email");
  const passEl = document.getElementById("register-password");
  const btn = document.getElementById("register-btn");
  const errEl = document.getElementById("register-error");

  btn.addEventListener("click", register);

  async function register() {
    errEl.textContent = "";

    const username = userEl.value.trim();
    const email = emailEl.value.trim();
    const password = passEl.value;

    if (!username || !email || !password) {
      errEl.textContent = "All fields are required";
      return;
    }

    const res = await fetch(`${RS_APP.api}/auth/register`, {
      method: "POST",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({ username, email, password }),
    });

    const data = await res.json();

    if (!data.success) {
      errEl.textContent = data.message || "Registration failed";
      return;
    }

    window.location.href = "/dashboard";
  }
}
