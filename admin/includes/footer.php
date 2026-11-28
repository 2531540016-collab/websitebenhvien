            </div> <!-- .content-wrapper -->
        </main>
    </div> <!-- .app-container -->

<script>
const mobile = matchMedia("(max-width: 900px)");
const menuBtn = document.getElementById("menu-btn");
const scrim = document.getElementById("scrim");
if (menuBtn) menuBtn.addEventListener("click", () => document.body.classList.toggle(mobile.matches ? "nav-open" : "nav-closed"));
if (scrim) scrim.addEventListener("click", () => document.body.classList.remove("nav-open"));
</script>
</body>
</html>