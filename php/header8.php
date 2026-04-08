<!-- Modern Staff Navigation -->
<nav class="modern-navbar" style="background: white; border-bottom: 1px solid #e2e8f0; padding: 0.75rem 2rem; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 1000; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
    <div class="nav-brand" style="display: flex; align-items: center; gap: 0.75rem;">
        <div style="background: #6366f1; color: white; padding: 0.5rem; border-radius: 0.5rem; display: flex;">
            <i data-lucide="utensils-crossions" style="width: 20px; height: 20px;"></i>
        </div>
        <span style="font-weight: 800; font-size: 1.1rem; color: #1e293b; letter-spacing: -0.025em;">Staff Console</span>
    </div>

    <div class="nav-links" style="display: flex; gap: 2rem; align-items: center;">
        <a href="staff_view.php" style="color: #6366f1; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="clipboard-list" style="width: 18px;"></i> Quản lý đơn hàng
        </a>
        <a href="homepage.php" style="color: #64748b; text-decoration: none; font-weight: 500; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="home" style="width: 18px;"></i> Trang chủ
        </a>
        <div style="width: 1px; height: 24px; background: #e2e8f0; margin: 0 0.5rem;"></div>
        <a href="index.php?logout=1" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')" style="color: #ef4444; text-decoration: none; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="log-out" style="width: 18px;"></i> Đăng xuất
        </a>
    </div>
</nav>
