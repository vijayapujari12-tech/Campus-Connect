const API = "api/notices.php";
const noticeList = document.getElementById("notices");
const statusText = document.getElementById("status");

async function loadNotices() {
  noticeList.textContent = "Loading notices...";
  try {
    const response = await fetch(API);
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || "Could not load notices");
    noticeList.innerHTML = "";
    if (result.data.length === 0) {
      noticeList.innerHTML = '<p class="empty">No notices yet. Add the first notice above.</p>';
      return;
    }
    result.data.forEach(notice => {
      const card = document.createElement("article");
      card.className = "notice";
      const heading = document.createElement("h3");
      heading.textContent = notice.title;
      const message = document.createElement("p");
      message.textContent = notice.message;
      const meta = document.createElement("div");
      meta.className = "meta";
      meta.textContent = `Posted by ${notice.posted_by} · ${notice.created_at}`;
      const remove = document.createElement("button");
      remove.className = "delete";
      remove.textContent = "Delete";
      remove.addEventListener("click", () => deleteNotice(notice.id));
      card.append(heading, message, meta, remove);
      noticeList.appendChild(card);
    });
  } catch (error) {
    noticeList.textContent = error.message + ". Check that PHP and MySQL are running.";
  }
}

document.getElementById("noticeForm").addEventListener("submit", async event => {
  event.preventDefault();
  const payload = {
    title: document.getElementById("title").value.trim(),
    message: document.getElementById("message").value.trim(),
    posted_by: document.getElementById("posted_by").value.trim()
  };
  try {
    const response = await fetch(API, {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify(payload)
    });
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || "Could not save notice");
    statusText.textContent = "Notice published successfully.";
    event.target.reset();
    loadNotices();
  } catch (error) {
    statusText.textContent = error.message;
  }
});

async function deleteNotice(id) {
  if (!confirm("Delete this notice?")) return;
  try {
    const response = await fetch(`${API}?id=${encodeURIComponent(id)}`, {method:"DELETE"});
    const result = await response.json();
    if (!response.ok) throw new Error(result.message || "Delete failed");
    loadNotices();
  } catch (error) {
    alert(error.message);
  }
}

document.getElementById("refreshBtn").addEventListener("click", loadNotices);
loadNotices();
