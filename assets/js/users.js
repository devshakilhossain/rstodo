export function initUsers() {
  const listEl = document.getElementById("users-list");

  usersList();

  async function usersList() {
    const res = await fetch(`${RS_APP.api}/users`, {
      credentials: "include",
      headers: { "X-WP-Nonce": RS_APP.nonce },
    });

    const users = await res.json();

    if (Array.isArray(users) && users.length === 0) {
      const p = document.createElement("p");
      p.textContent = "No users found.";
      listEl.appendChild(p);
      return;
    }

    listEl.innerHTML = "";

    users.forEach((user) => {
      const li = document.createElement("li");
      li.textContent = `${user.user_login} (${user.todo_count} ${user.todo_count > 1 ? "todos" : "todo"})`;
      listEl.appendChild(li);
    });
  }
}
