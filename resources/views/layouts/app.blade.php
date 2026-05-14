<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'BH Manager') — Casa Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --bg:        #0d0f14;
            --surface:   #141720;
            --card:      #1a1e2a;
            --border:    #252a38;
            --accent:    #f59e0b;
            --accent2:   #10b981;
            --accent3:   #6366f1;
            --danger:    #ef4444;
            --warn:      #f97316;
            --text:      #e8eaf0;
            --muted:     #6b7280;
            --sidebar-w: 260px;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { font-size: 14px; }
        body {
            font-family: 'Sora', sans-serif;
            background: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ====== SIDEBAR ====== */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
            transition: transform .3s ease;
        }
        .sidebar-logo {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .logo-mark {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--accent), #d97706);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #000; font-weight: 700;
        }
        .logo-text { font-size: 15px; font-weight: 700; letter-spacing: -.3px; }
        .logo-sub  { font-size: 11px; color: var(--muted); font-weight: 400; }

        .sidebar-nav { flex: 1; padding: 16px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: 10px; font-weight: 600; letter-spacing: 1.5px;
            color: var(--muted); text-transform: uppercase;
            padding: 12px 8px 6px;
        }
        .nav-item {
            display: flex; align-items: center; gap: 12px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--muted);
            text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            transition: all .2s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--card); color: var(--text); }
        .nav-item.active { background: rgba(245,158,11,.12); color: var(--accent); }
        .nav-item i { width: 18px; text-align: center; font-size: 14px; }
        .nav-badge {
            margin-left: auto;
            background: var(--danger);
            color: #fff;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 20px;
            font-family: 'DM Mono', monospace;
        }

        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }
        .user-card {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 12px;
            background: var(--card);
            border-radius: 10px;
        }
        .user-avatar {
            width: 34px; height: 34px;
            background: linear-gradient(135deg, var(--accent3), #4f46e5);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: #fff;
        }
        .user-name  { font-size: 13px; font-weight: 600; }
        .user-role  { font-size: 11px; color: var(--muted); }

        /* ====== MAIN ====== */
        .main {
            margin-left: var(--sidebar-w);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .topbar {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 16px 28px;
            display: flex; align-items: center; gap: 16px;
            position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 18px; font-weight: 700; flex: 1; }
        .topbar-title span { color: var(--accent); }
        .topbar-actions { display: flex; gap: 10px; align-items: center; }

        .content { padding: 28px; flex: 1; }

        /* ====== CARDS ====== */
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        .card-header {
            padding: 18px 22px;
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-title { font-size: 15px; font-weight: 700; }
        .card-body  { padding: 22px; }

        /* ====== STATS ====== */
        .stats-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 16px; margin-bottom: 24px; }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            display: flex; flex-direction: column; gap: 10px;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
        }
        .stat-card.amber::before  { background: var(--accent); }
        .stat-card.green::before  { background: var(--accent2); }
        .stat-card.purple::before { background: var(--accent3); }
        .stat-card.red::before    { background: var(--danger); }
        .stat-card.orange::before { background: var(--warn); }
        .stat-label { font-size: 11.5px; color: var(--muted); font-weight: 500; text-transform: uppercase; letter-spacing: .5px; }
        .stat-value { font-size: 26px; font-weight: 700; font-family: 'DM Mono', monospace; letter-spacing: -1px; }
        .stat-icon  {
            position: absolute; right: 16px; top: 50%; transform: translateY(-50%);
            font-size: 36px; opacity: .07;
        }

        /* ====== TABLE ====== */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 11px; font-weight: 600;
            color: var(--muted);
            text-transform: uppercase; letter-spacing: .8px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid rgba(255,255,255,.03); transition: background .15s; }
        tbody tr:hover { background: rgba(255,255,255,.02); }
        tbody td { padding: 13px 16px; font-size: 13.5px; vertical-align: middle; }
        tbody tr:last-child { border-bottom: none; }

        /* ====== BADGES ====== */
        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600;
            font-family: 'DM Mono', monospace;
        }
        .badge-green  { background: rgba(16,185,129,.15); color: #10b981; }
        .badge-amber  { background: rgba(245,158,11,.15);  color: #f59e0b; }
        .badge-red    { background: rgba(239,68,68,.15);   color: #ef4444; }
        .badge-purple { background: rgba(99,102,241,.15);  color: #818cf8; }
        .badge-gray   { background: rgba(107,114,128,.15); color: #9ca3af; }
        .badge-blue   { background: rgba(59,130,246,.15);  color: #60a5fa; }
        .badge-orange { background: rgba(249,115,22,.15);  color: #fb923c; }

        /* ====== BUTTONS ====== */
        .btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 18px; border-radius: 8px;
            font-size: 13px; font-weight: 600; font-family: 'Sora',sans-serif;
            cursor: pointer; border: none; text-decoration: none;
            transition: all .2s; white-space: nowrap;
        }
        .btn-primary { background: var(--accent); color: #000; }
        .btn-primary:hover { background: #d97706; transform: translateY(-1px); box-shadow: 0 4px 15px rgba(245,158,11,.3); }
        .btn-success { background: var(--accent2); color: #000; }
        .btn-success:hover { background: #059669; }
        .btn-danger  { background: var(--danger); color: #fff; }
        .btn-danger:hover  { background: #dc2626; }
        .btn-ghost   { background: var(--border); color: var(--text); }
        .btn-ghost:hover   { background: #2d3347; }
        .btn-icon    { padding: 8px 10px; }
        .btn-sm      { padding: 6px 12px; font-size: 12px; }
        .btn-outline { background: transparent; border: 1px solid var(--border); color: var(--muted); }
        .btn-outline:hover { border-color: var(--accent); color: var(--accent); }

        /* ====== FORMS ====== */
        .form-group { margin-bottom: 18px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 6px; text-transform: uppercase; letter-spacing: .4px; }
        .form-control {
            width: 100%; padding: 10px 14px;
            background: var(--bg); color: var(--text);
            border: 1px solid var(--border); border-radius: 8px;
            font-family: 'Sora',sans-serif; font-size: 13.5px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(245,158,11,.12); }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .form-row { display: grid; gap: 16px; }
        .form-row-2 { grid-template-columns: 1fr 1fr; }
        .form-row-3 { grid-template-columns: 1fr 1fr 1fr; }

        /* ====== ALERTS ====== */
        .alert {
            padding: 14px 18px; border-radius: 10px;
            display: flex; align-items: center; gap: 10px;
            margin-bottom: 20px; font-size: 13.5px;
        }
        .alert-success { background: rgba(16,185,129,.1); border: 1px solid rgba(16,185,129,.3); color: #10b981; }
        .alert-error   { background: rgba(239,68,68,.1);   border: 1px solid rgba(239,68,68,.3);   color: #ef4444; }
        .alert-warn    { background: rgba(245,158,11,.1);  border: 1px solid rgba(245,158,11,.3);  color: #f59e0b; }

        /* ====== PAGINATION ====== */
        .pagination { display: flex; gap: 6px; align-items: center; padding: 16px; }
        .page-link {
            padding: 7px 12px; border-radius: 6px;
            font-size: 12.5px; text-decoration: none; color: var(--muted);
            border: 1px solid var(--border); background: var(--card);
            transition: all .2s;
        }
        .page-link:hover, .page-link.active { background: var(--accent); color: #000; border-color: var(--accent); }

        /* ====== FILTERS BAR ====== */
        .filters-bar {
            display: flex; gap: 12px; align-items: center;
            margin-bottom: 20px; flex-wrap: wrap;
        }
        .filters-bar .form-control { max-width: 200px; padding: 8px 12px; }
        .search-box { position: relative; }
        .search-box input { padding-left: 36px; }
        .search-box i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 13px; }

        /* ====== MODAL ====== */
        .modal-overlay {
            display: none; position: fixed; inset: 0;
            background: rgba(0,0,0,.7); z-index: 200;
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: var(--card); border: 1px solid var(--border);
            border-radius: 16px; padding: 28px; max-width: 460px;
            width: 90%; animation: modalIn .2s ease;
        }
        @keyframes modalIn { from { opacity:0; transform: scale(.95) translateY(10px); } }
        .modal-title { font-size: 17px; font-weight: 700; margin-bottom: 12px; }
        .modal-body  { color: var(--muted); font-size: 13.5px; line-height: 1.6; margin-bottom: 24px; }
        .modal-actions { display: flex; gap: 10px; justify-content: flex-end; }

        /* ====== MISC ====== */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 40px; color: var(--border); margin-bottom: 14px; }
        .empty-state p { color: var(--muted); font-size: 14px; }
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; }
        .text-muted { color: var(--muted); }
        .text-accent { color: var(--accent); }
        .text-green  { color: var(--accent2); }
        .text-red    { color: var(--danger); }
        .fw-mono { font-family: 'DM Mono', monospace; }
        .mt-1 { margin-top: 8px; }
        .mt-2 { margin-top: 16px; }
        .mt-3 { margin-top: 24px; }
        .mb-1 { margin-bottom: 8px; }
        .mb-2 { margin-bottom: 16px; }
        .flex { display: flex; }
        .gap-2 { gap: 8px; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }

        .invalid-feedback { color: var(--danger); font-size: 12px; margin-top: 4px; display: block; }
        .is-invalid { border-color: var(--danger) !important; }

        @media (max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2,1fr); }
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
            .form-row-3 { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .main { margin-left: 0; }
            .stats-grid { grid-template-columns: 1fr 1fr; }
            .form-row-2, .form-row-3 { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <div class="logo-mark">
                <div class="logo-icon">🏢</div>
                <div>
                    <div class="logo-text" style="font-size:13px;">BH Manager</div>
                    <div class="logo-sub">Management System</div>
                </div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>

            <div class="nav-section-label">Management</div>
            <a href="{{ route('rooms.index') }}" class="nav-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                <i class="fas fa-door-open"></i> Rooms
            </a>
            <a href="{{ route('tenants.index') }}" class="nav-item {{ request()->routeIs('tenants.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Tenants
            </a>
            <a href="{{ route('leases.index') }}" class="nav-item {{ request()->routeIs('leases.*') ? 'active' : '' }}">
                <i class="fas fa-file-contract"></i> Leases
            </a>

            <div class="nav-section-label">Financial</div>
            <a href="{{ route('payments.index') }}" class="nav-item {{ request()->routeIs('payments.*') ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave"></i> Payments
            </a>
            <a href="{{ route('expenses.index') }}" class="nav-item {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                <i class="fas fa-receipt"></i> Expenses
            </a>

            <div class="nav-section-label">Monitoring</div>
            <a href="{{ route('utilities.index') }}" class="nav-item {{ request()->routeIs('utilities.*') ? 'active' : '' }}">
                <i class="fas fa-bolt"></i> Utilities
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar">A</div>
                <div>
                    <div class="user-name">Admin</div>
                    <div class="user-role">Property Owner</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="main">
        <div class="topbar">
            <div class="topbar-title">@yield('page-title', '<span>Dashboard</span>')</div>
            <div class="topbar-actions">
                @yield('topbar-actions')
            </div>
        </div>

        <div class="content">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <!-- Delete Confirm Modal -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal">
            <div class="modal-title">⚠️ Confirm Delete</div>
            <div class="modal-body">Are you sure you want to delete this record? This action cannot be undone.</div>
            <div class="modal-actions">
                <button class="btn btn-ghost" onclick="closeModal()">Cancel</button>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger"><i class="fas fa-trash"></i> Delete</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(url) {
            document.getElementById('deleteForm').action = url;
            document.getElementById('deleteModal').classList.add('open');
        }
        function closeModal() {
            document.getElementById('deleteModal').classList.remove('open');
        }
        document.getElementById('deleteModal').addEventListener('click', function(e){
            if(e.target === this) closeModal();
        });
        // Auto-dismiss alerts
        setTimeout(()=>{
            document.querySelectorAll('.alert').forEach(a => {
                a.style.transition = 'opacity .5s';
                a.style.opacity = '0';
                setTimeout(()=>a.remove(), 500);
            });
        }, 4000);
    </script>
    @stack('scripts')
</body>
</html>