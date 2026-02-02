export function initDashboard() {
  const titleEl = document.getElementById("todo-title");
  const visEl = document.getElementById("todo-visibility");
  const listEl = document.getElementById("todo-list");
  const addBtn = document.getElementById("add-todo-btn");
  const logoutBtn = document.getElementById("rs-logout-btn");

  if (!addBtn) return;

  addBtn.addEventListener("click", addTodo);
  logoutBtn.addEventListener("click", logout);

  loadTodos();

  async function loadTodos() {
    const res = await fetch(`${RS_APP.api}/todos`, {
      credentials: "include",
      headers: { "X-WP-Nonce": RS_APP.nonce },
    });

    const todos = await res.json();

    if(Array.isArray(todos) && todos.length === 0) {
      const p = document.createElement("p");
      p.textContent = "You have no todos yet.";
      listEl.appendChild(p);
      return;
    };

    listEl.innerHTML = "";

    todos.forEach((todo) => {
      const li = document.createElement("li");
      li.textContent = todo.title;
      listEl.appendChild(li);
    });
  }

  async function addTodo() {
    if (!titleEl.value.trim()) return;

    await fetch(`${RS_APP.api}/todos`, {
      method: "POST",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
        "X-WP-Nonce": RS_APP.nonce,
      },
      body: JSON.stringify({
        title: titleEl.value,
        visibility: visEl.value,
      }),
    });

    titleEl.value = "";
    loadTodos();
  }

  async function logout() {
    await fetch(`${RS_APP.api}/auth/logout`, {
      method: "POST",
      credentials: "include",
      headers: { "X-WP-Nonce": RS_APP.nonce },
    });

    window.location.href = "/login";
  }
}
