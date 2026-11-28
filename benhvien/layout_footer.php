    <footer>
        <div class="footer-top-row">
            <div class="footer-brand">
                <i class="fa-solid fa-hospital fa-lg" style="color: var(--primary-color);"></i>
                <h3>BỆNH VIỆN XXX</h3>
            </div>
            <div class="footer-links">
                <a href="index.php">Trang chủ Bệnh nhân</a>
                <a href="hoso.php">Hồ sơ bệnh nhân</a>
                <a href="thongbao.php">Thông báo</a>
                <a href="phongkhoa.php">Phòng/Khoa dịch vụ</a>
                <a href="lienhe.php">Hướng dẫn liên hệ</a>
                <a href="datlich.php">Đặt lịch khám</a>
                <?php if (!empty($_SESSION['benhnhan'])): ?>
                    <a href="dangxuat.php">Đăng xuất</a>
                <?php else: ?>
                    <a href="dangnhap.php">Đăng nhập Bệnh nhân</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="footer-bottom-row">
            <div>© 2026 Bệnh viện XXX. Tất cả quyền được bảo lưu.</div>
            <div>Hotline hỗ trợ kỹ thuật & cấp cứu: 115 - 024.3838.9999</div>
        </div>
    </footer>

</div>
</body>
</html>
