const $ = id => document.getElementById(id);
const esc = s => String(s ?? "").replace(/[&<>"']/g, c => ({"&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;"}[c]));
const p2 = n => String(n).padStart(2, "0");
const ymd = d => `${d.getFullYear()}-${p2(d.getMonth() + 1)}-${p2(d.getDate())}`;
const day = x => x.appt.slice(0, 10);
const fmt = s => `${s.slice(8, 10)}/${s.slice(5, 7)}/${s.slice(0, 4)} ${s.slice(11, 16)}`;
const nowLocal = () => { const d = new Date(); return `${ymd(d)}T${p2(d.getHours())}:${p2(d.getMinutes())}`; };

const LOGIN_URL = "login.php";
async function api(url, opts = {}) {
  const res = await fetch(url, {
    credentials: "same-origin",
    ...opts,
    headers: {"Content-Type": "application/json"},
    body: opts.body ? JSON.stringify(opts.body) : undefined
  });
  let data = null;
  try { data = await res.json(); } catch (_) {}
  if (res.status === 401) { location.href = LOGIN_URL; throw new Error("Phiên đăng nhập đã hết hạn."); }
  if (!res.ok) { const e = new Error((data && data.error) || "Có lỗi xảy ra, vui lòng thử lại."); e.status = res.status; throw e; }
  return data;
}

let toastTimer;
function toast(m) { const t = $("toast"); if (!t) return; t.textContent = m; t.hidden = false; clearTimeout(toastTimer); toastTimer = setTimeout(() => t.hidden = true, 2800); }

const doctorReady = api("api/doctor.php");
doctorReady.then(d => {
  if ($("sb-name")) $("sb-name").textContent = "BS. " + d.n;
  if ($("sb-spec")) $("sb-spec").textContent = d.spec;
}).catch(() => {});

const mobile = matchMedia("(max-width: 900px)");
$("menu-btn")?.addEventListener("click", () => document.body.classList.toggle(mobile.matches ? "nav-open" : "nav-closed"));
$("scrim")?.addEventListener("click", () => document.body.classList.remove("nav-open"));
