            </div><!-- .content-wrapper -->
        </main>
    </div><!-- .app-container -->

<script>
const mobile = matchMedia("(max-width: 900px)");
document.getElementById("menu-btn")?.addEventListener("click", () => document.body.classList.toggle(mobile.matches ? "nav-open" : "nav-closed"));
document.getElementById("scrim")?.addEventListener("click", () => document.body.classList.remove("nav-open"));
</script>
<?= $extra_script ?? '' ?>
</body>
</html>
