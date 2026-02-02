export function initProfile() {
  const root = document.getElementById("rs-profile");
  if (!root) return;

  const userId = root.dataset.userId;
  const listEl = document.getElementById("profile-todo-list");

  loadProfileTodos();

  async function loadProfileTodos() {
    // reuse feeds API, filter client-side
    const res = await fetch(`${RS_APP.api}/feed`, {
      credentials: "include",
      headers: {
        "X-WP-Nonce": RS_APP.nonce || "",
      },
    });
    const feed = await res.json();

    const todos = feed.filter(
      (item) => String(item.user_id) === String(userId),
    );

    listEl.innerHTML = "";

    if (!todos.length) {
      listEl.innerHTML = "<li>No public todos.</li>";
      return;
    }

    todos.forEach((item) => {
      const li = document.createElement("li");

      li.innerHTML = /*html*/ `
        <div class="todo-item">
          <div class="todo-left">
            <strong>${item.title}</strong>
            <div class="todo-meta">
              by ${item.user} · 
              <span class="like-count">${item.likes}</span> likes
            </div>
          </div>

          ${
            RS_APP.nonce
              ? /*html*/ `
              <button
                class="like-btn ${item.liked ? "liked" : ""}"
                data-id="${item.id}"
                aria-label="Like"
              >
                <svg viewBox="0 0 24 24" class="like-icon">
                  <path
                    d="M12.1 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                      2 5.42 4.42 3 7.5 3
                      9.24 3 10.91 3.81 12 5.08
                      13.09 3.81 14.76 3 16.5 3
                      19.58 3 22 5.42 22 8.5
                      22 12.28 18.6 15.36 13.35 20.04
                      L12.1 21.35z"
                  />
                </svg>
              </button>
              `
              : ""
          }
        </div>
      `;

      listEl.appendChild(li);
    });

    bindLikeButtons();
  }

 function bindLikeButtons() {
   document.querySelectorAll(".like-btn").forEach((btn) => {
     btn.addEventListener("click", async () => {
       await toggleLike(btn);
     });
   });
 }

 async function toggleLike(btn) {
   const id = btn.dataset.id;
   if (!id) return;

   const res = await fetch(`${RS_APP.api}/todos/${id}/like`, {
     method: "POST",
     credentials: "include",
     headers: {
       "X-WP-Nonce": RS_APP.nonce,
     },
   });

   const data = await res.json();
   if (!data.success) return;

   // update UI
   btn.classList.toggle("liked", data.liked.liked);

   const parent = btn.closest(".todo-item");
   if (!parent) return;

   const countEl = parent.querySelector(".like-count");
   if (countEl) {
     countEl.textContent = data.likes;
   }
 }
}
