<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Demo quản trị | Vườn Nhà</title>
    <style>
        :root{font-family:Inter,"Segoe UI",Arial,sans-serif;color:#18251e;background:#f5f7f4;font-synthesis:none;font-optical-sizing:auto}*{box-sizing:border-box}body{margin:0}.layout{min-height:100vh;display:grid;grid-template-columns:250px 1fr}.sidebar{background:#183c2b;color:#eaf4ec;padding:28px 18px}.brand{font-size:20px;font-weight:750;letter-spacing:-.4px;padding:0 12px 30px}.brand small{display:block;color:#a8c5b1;font-size:12px;font-weight:500;letter-spacing:.04em;margin-top:6px}.nav-label{text-transform:uppercase;color:#9cbaa5;font-size:10px;font-weight:700;letter-spacing:.12em;padding:12px}.nav{display:flex;align-items:center;gap:12px;color:#eff7f0;border-radius:9px;padding:12px;font-size:14px}.nav.active{background:#2c5a40}.nav-icon{width:22px;text-align:center}.side-note{position:fixed;bottom:20px;width:205px;color:#b6caba;font-size:12px;line-height:1.6;padding:0 12px}.main{padding:34px clamp(18px,4vw,54px);max-width:1500px;width:100%;margin:auto}.topline{display:flex;justify-content:space-between;align-items:center;gap:16px}.eyebrow{font-size:12px;text-transform:uppercase;letter-spacing:.1em;color:#63816d;font-weight:700}.title{font-size:30px;margin:8px 0 6px;letter-spacing:-.8px}.subtitle{color:#718078;font-size:14px;margin:0}.demo-pill{background:#e6f4e9;color:#26703e;border:1px solid #cde8d3;padding:8px 12px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}.stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin:30px 0 26px}.stat,.panel{background:white;border:1px solid #e5ebe6;border-radius:14px;box-shadow:0 4px 18px #203b2c08}.stat{padding:20px}.stat-label{font-size:13px;color:#718078}.stat-line{display:flex;align-items:end;justify-content:space-between;margin-top:12px}.stat-value{font-size:30px;font-weight:750;letter-spacing:-1px}.stat-icon{width:38px;height:38px;border-radius:11px;background:#edf5ef;display:grid;place-items:center;font-size:18px}.panel{overflow:hidden}.panel-head{display:flex;align-items:center;justify-content:space-between;gap:16px;padding:20px 22px;border-bottom:1px solid #edf0ed}.tabs{display:flex;gap:6px;flex-wrap:wrap}.tab{border:0;background:transparent;padding:10px 14px;border-radius:8px;font-size:13px;font-weight:650;color:#68776d;cursor:pointer}.tab.active{background:#eaf4ec;color:#1e6438}.actions{display:flex;gap:10px}.search{width:min(280px,35vw);border:1px solid #dce4dd;border-radius:8px;padding:10px 12px;font-size:13px;outline:none}.search:focus{border-color:#4e8b60;box-shadow:0 0 0 3px #4e8b601a}.button{border:1px solid #dce4dd;background:#fff;border-radius:8px;padding:10px 13px;font-size:13px;font-weight:650;color:#31463a;cursor:pointer}.button:hover{background:#f4f8f4}.table-wrap{overflow:auto}table{border-collapse:collapse;width:100%;min-width:620px}th{text-align:left;background:#fafcfb;color:#77847b;font-size:11px;text-transform:uppercase;letter-spacing:.07em;padding:13px 20px;font-weight:700}td{padding:15px 20px;border-top:1px solid #f0f2f0;font-size:13px;color:#47564c}td strong{color:#1f3025;font-size:13px}.muted{color:#87948b;font-size:12px;margin-top:4px}.badge{display:inline-flex;align-items:center;gap:6px;border-radius:99px;padding:5px 9px;background:#eaf5ed;color:#287443;font-size:11px;font-weight:700}.badge:before{content:"";width:6px;height:6px;border-radius:50%;background:#38a15b}.price{font-weight:700;color:#1f3025}.empty,.loading,.error{padding:40px 20px;text-align:center;color:#7b8980;font-size:13px}.error{color:#a13d35}.foot{display:flex;justify-content:space-between;padding:14px 20px;color:#849087;font-size:12px;border-top:1px solid #edf0ed}.mobile-brand{display:none}
        @media(max-width:760px){.layout{grid-template-columns:1fr}.sidebar{display:none}.mobile-brand{display:block;font-size:13px;color:#53705d;font-weight:700;margin-bottom:18px}.topline{align-items:flex-start}.title{font-size:25px}.stats{gap:9px;margin:22px 0 18px}.stat{padding:14px}.stat-label{font-size:11px}.stat-value{font-size:24px}.stat-icon{width:30px;height:30px;font-size:15px}.panel-head{align-items:flex-start;flex-direction:column;padding:14px}.actions{width:100%}.search{width:100%;flex:1}.button{white-space:nowrap}.foot{gap:8px;flex-wrap:wrap}}
        @media(max-width:430px){.stats{grid-template-columns:1fr}.stat{display:flex;align-items:center;justify-content:space-between}.stat-line{margin:0;gap:12px;align-items:center}.stat-value{font-size:22px}.demo-pill{font-size:10px;padding:7px 9px}.main{padding:22px 14px}}
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <div class="brand">Vườn Nhà<small>QUẢN LÝ CỬA HÀNG TRÁI CÂY</small></div>
        <div class="nav-label">Tổng quan</div>
        <div class="nav active"><span class="nav-icon">▦</span> Dữ liệu cửa hàng</div>
        <div class="nav-label" style="margin-top:22px">Danh mục dữ liệu</div>
        <div class="nav"><span class="nav-icon">◫</span> Danh mục</div>
        <div class="nav"><span class="nav-icon">◇</span> Thương hiệu</div>
        <div class="nav"><span class="nav-icon">▧</span> Sản phẩm</div>
        <div class="side-note">Trang demo chỉ đọc dữ liệu mẫu từ API để bạn kiểm tra nhanh.</div>
    </aside>
    <main class="main">
        <div class="mobile-brand">VƯỜN NHÀ · DEMO QUẢN TRỊ</div>
        <div class="topline">
            <div>
                <div class="eyebrow">Bảng điều khiển</div>
                <h1 class="title">Dữ liệu cửa hàng</h1>
                <p class="subtitle">Xem nhanh danh mục, thương hiệu và sản phẩm đang có trong hệ thống.</p>
            </div>
            <span class="demo-pill">● CHẾ ĐỘ DEMO</span>
        </div>
        <section class="stats" aria-label="Tổng số dữ liệu">
            <article class="stat"><span class="stat-label">Danh mục</span><div class="stat-line"><span class="stat-value" id="category-count">—</span><span class="stat-icon">◫</span></div></article>
            <article class="stat"><span class="stat-label">Thương hiệu</span><div class="stat-line"><span class="stat-value" id="brand-count">—</span><span class="stat-icon">◇</span></div></article>
            <article class="stat"><span class="stat-label">Sản phẩm</span><div class="stat-line"><span class="stat-value" id="product-count">—</span><span class="stat-icon">▧</span></div></article>
        </section>
        <section class="panel">
            <div class="panel-head">
                <div class="tabs" role="tablist" aria-label="Chọn bảng dữ liệu">
                    <button class="tab active" data-tab="categories" role="tab">Danh mục</button>
                    <button class="tab" data-tab="brands" role="tab">Thương hiệu</button>
                    <button class="tab" data-tab="products" role="tab">Sản phẩm</button>
                </div>
                <div class="actions">
                    <input class="search" id="search" type="search" placeholder="Tìm trong dữ liệu..." aria-label="Tìm dữ liệu">
                    <button class="button" id="refresh">↻ Tải lại</button>
                </div>
            </div>
            <div id="table-container" class="loading">Đang tải dữ liệu cửa hàng...</div>
            <div class="foot"><span id="row-count">Đang kết nối API</span><span>Nguồn: Laravel API · Chỉ xem</span></div>
        </section>
    </main>
</div>
<script>
(() => {
    const endpoints = { categories: '/api/categories', brands: '/api/brands', products: '/api/products' };
    const state = { categories: [], brands: [], products: [], current: 'categories' };
    const container = document.getElementById('table-container');
    const search = document.getElementById('search');
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
    const unwrap = (body) => Array.isArray(body) ? body : (body?.data ?? []);

    function flattenCategories(items, parent = 'Danh mục gốc') {
        return items.flatMap((item) => {
            const row = { ...item, parent_name: parent };
            return [row, ...flattenCategories(item.children ?? [], item.name)];
        });
    }

    function render() {
        const query = search.value.trim().toLocaleLowerCase('vi');
        const values = state.current === 'categories' ? flattenCategories(state.categories) : state[state.current];
        const rows = values.filter((item) => JSON.stringify(item).toLocaleLowerCase('vi').includes(query));
        let headings = '';
        let body = '';

        if (state.current === 'categories') {
            headings = '<th>Danh mục</th><th>Đường dẫn</th><th>Danh mục cha</th><th>Trạng thái</th>';
            body = rows.map((item) => `<tr><td><strong>${escapeHtml(item.name)}</strong><div class="muted">ID #${escapeHtml(item.id)}</div></td><td>${escapeHtml(item.slug)}</td><td>${escapeHtml(item.parent_name)}</td><td><span class="badge">Đang bán</span></td></tr>`).join('');
        } else if (state.current === 'brands') {
            headings = '<th>Thương hiệu</th><th>Đường dẫn</th><th>Mô tả</th><th>Trạng thái</th>';
            body = rows.map((item) => `<tr><td><strong>${escapeHtml(item.name)}</strong><div class="muted">ID #${escapeHtml(item.id)}</div></td><td>${escapeHtml(item.slug)}</td><td>${escapeHtml(item.description || 'Chưa có mô tả')}</td><td><span class="badge">Đang bán</span></td></tr>`).join('');
        } else {
            headings = '<th>Sản phẩm</th><th>Giá bán</th><th>Tồn kho</th><th>Đơn vị</th>';
            body = rows.map((item) => {
                const price = Number(item.sale_price || item.price || 0).toLocaleString('vi-VN') + ' ₫';
                return `<tr><td><strong>${escapeHtml(item.name)}</strong><div class="muted">${escapeHtml(item.slug)} · #${escapeHtml(item.id)}</div></td><td class="price">${price}</td><td>${escapeHtml(item.stock ?? 0)}</td><td>${escapeHtml(item.unit || '—')}</td></tr>`;
            }).join('');
        }

        container.className = rows.length ? 'table-wrap' : 'empty';
        container.innerHTML = rows.length ? `<table><thead><tr>${headings}</tr></thead><tbody>${body}</tbody></table>` : 'Không tìm thấy dữ liệu phù hợp.';
        document.getElementById('row-count').textContent = `${rows.length} dòng dữ liệu`;
    }

    async function loadData() {
        container.className = 'loading';
        container.textContent = 'Đang tải dữ liệu cửa hàng...';
        try {
            const entries = await Promise.all(Object.entries(endpoints).map(async ([key, url]) => {
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`API ${url} trả về lỗi ${response.status}`);
                return [key, unwrap(await response.json())];
            }));
            Object.assign(state, Object.fromEntries(entries));
            document.getElementById('category-count').textContent = flattenCategories(state.categories).length;
            document.getElementById('brand-count').textContent = state.brands.length;
            document.getElementById('product-count').textContent = state.products.length;
            render();
        } catch (error) {
            container.className = 'error';
            container.textContent = `${error.message}. Hãy kiểm tra backend và MySQL đang chạy, sau đó bấm “Tải lại”.`;
            document.getElementById('row-count').textContent = 'Không tải được dữ liệu';
        }
    }

    document.querySelectorAll('.tab').forEach((button) => button.addEventListener('click', () => {
        document.querySelector('.tab.active')?.classList.remove('active');
        button.classList.add('active');
        state.current = button.dataset.tab;
        render();
    }));
    search.addEventListener('input', render);
    document.getElementById('refresh').addEventListener('click', loadData);
    loadData();
})();
</script>
</body>
</html>
