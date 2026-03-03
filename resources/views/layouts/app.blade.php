<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MajstorNet') - Pronađi majstora</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #f59e0b;
            --success: #10b981;
            --danger: #ef4444;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-500: #6b7280;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --radius: 8px;
            --shadow: 0 1px 3px rgba(0,0,0,0.1), 0 1px 2px rgba(0,0,0,0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.1), 0 4px 6px -2px rgba(0,0,0,0.05);
        }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; line-height: 1.6; color: var(--gray-800); background: var(--gray-50); }
        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }

        /* Navbar */
        .navbar { background: white; border-bottom: 1px solid var(--gray-200); padding: 0 1.5rem; position: sticky; top: 0; z-index: 100; }
        .navbar-inner { max-width: 1200px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; height: 64px; }
        .navbar-brand { font-size: 1.5rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.5rem; }
        .navbar-brand:hover { text-decoration: none; }
        .navbar-nav { display: flex; align-items: center; gap: 1rem; list-style: none; }
        .navbar-nav a { color: var(--gray-700); font-weight: 500; padding: 0.5rem 0.75rem; border-radius: var(--radius); transition: background 0.2s; }
        .navbar-nav a:hover { background: var(--gray-100); text-decoration: none; }

        /* Container */
        .container { max-width: 1200px; margin: 0 auto; padding: 2rem 1.5rem; }
        .container-sm { max-width: 600px; margin: 0 auto; padding: 2rem 1.5rem; }

        /* Cards */
        .card { background: white; border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.5rem; margin-bottom: 1rem; }
        .card-header { font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem; padding-bottom: 0.75rem; border-bottom: 1px solid var(--gray-200); }

        /* Buttons */
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.25rem; border-radius: var(--radius); font-weight: 500; font-size: 0.875rem; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; gap: 0.5rem; }
        .btn:hover { text-decoration: none; }
        .btn-primary { background: var(--primary); color: white; }
        .btn-primary:hover { background: var(--primary-dark); }
        .btn-secondary { background: var(--gray-200); color: var(--gray-700); }
        .btn-secondary:hover { background: var(--gray-300); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #059669; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #dc2626; }
        .btn-outline { border: 2px solid var(--primary); color: var(--primary); background: transparent; }
        .btn-outline:hover { background: var(--primary); color: white; }
        .btn-sm { padding: 0.375rem 0.75rem; font-size: 0.8rem; }
        .btn-lg { padding: 0.875rem 2rem; font-size: 1rem; }

        /* Forms */
        .form-group { margin-bottom: 1rem; }
        .form-label { display: block; font-weight: 500; margin-bottom: 0.375rem; color: var(--gray-700); font-size: 0.875rem; }
        .form-control { width: 100%; padding: 0.625rem 0.875rem; border: 1px solid var(--gray-300); border-radius: var(--radius); font-size: 0.875rem; transition: border-color 0.2s; font-family: inherit; }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        textarea.form-control { min-height: 100px; resize: vertical; }
        select.form-control { appearance: auto; }
        .form-error { color: var(--danger); font-size: 0.8rem; margin-top: 0.25rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        /* Grid */
        .grid { display: grid; gap: 1.5rem; }
        .grid-2 { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
        .grid-3 { grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); }
        .grid-4 { grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); }

        /* Badges */
        .badge { display: inline-flex; align-items: center; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-primary { background: #dbeafe; color: var(--primary); }
        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }
        .badge-gray { background: var(--gray-200); color: var(--gray-700); }

        /* Stars */
        .stars { color: var(--secondary); font-size: 1rem; }
        .stars-lg { font-size: 1.5rem; }

        /* Alert */
        .alert { padding: 0.875rem 1.25rem; border-radius: var(--radius); margin-bottom: 1rem; font-size: 0.875rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        /* Pagination */
        .pagination { display: flex; gap: 0.5rem; justify-content: center; margin-top: 2rem; }
        .pagination a, .pagination span { padding: 0.5rem 0.875rem; border-radius: var(--radius); border: 1px solid var(--gray-300); color: var(--gray-700); font-size: 0.875rem; }
        .pagination .active { background: var(--primary); color: white; border-color: var(--primary); }

        /* Hero */
        .hero { background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%); color: white; padding: 4rem 1.5rem; text-align: center; }
        .hero h1 { font-size: 2.5rem; margin-bottom: 1rem; }
        .hero p { font-size: 1.25rem; opacity: 0.9; max-width: 600px; margin: 0 auto 2rem; }

        /* Category cards */
        .category-card { background: white; border-radius: var(--radius); padding: 1.5rem; text-align: center; box-shadow: var(--shadow); transition: transform 0.2s, box-shadow 0.2s; cursor: pointer; }
        .category-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); text-decoration: none; }
        .category-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
        .category-name { font-weight: 600; color: var(--gray-800); }
        .category-count { font-size: 0.8rem; color: var(--gray-500); }

        /* Tradesperson card */
        .tp-card { background: white; border-radius: var(--radius); box-shadow: var(--shadow); overflow: hidden; transition: transform 0.2s; }
        .tp-card:hover { transform: translateY(-2px); box-shadow: var(--shadow-lg); }
        .tp-card-body { padding: 1.25rem; }
        .tp-card-avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: 700; margin-bottom: 0.75rem; }
        .tp-card-name { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.25rem; }
        .tp-card-location { color: var(--gray-500); font-size: 0.85rem; margin-bottom: 0.5rem; }
        .tp-card-meta { display: flex; align-items: center; gap: 1rem; font-size: 0.85rem; color: var(--gray-500); }

        /* Job card */
        .job-card { background: white; border-radius: var(--radius); box-shadow: var(--shadow); padding: 1.25rem; }
        .job-card-title { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .job-card-meta { display: flex; flex-wrap: wrap; gap: 0.75rem; font-size: 0.8rem; color: var(--gray-500); margin-bottom: 0.75rem; }

        /* Messages */
        .conversation-list { list-style: none; }
        .conversation-item { display: flex; align-items: center; gap: 1rem; padding: 1rem; border-bottom: 1px solid var(--gray-200); transition: background 0.2s; }
        .conversation-item:hover { background: var(--gray-50); }
        .conversation-item.unread { background: #eff6ff; }
        .message-bubble { max-width: 70%; padding: 0.75rem 1rem; border-radius: 1rem; margin-bottom: 0.5rem; font-size: 0.9rem; }
        .message-sent { background: var(--primary); color: white; margin-left: auto; border-bottom-right-radius: 0.25rem; }
        .message-received { background: var(--gray-200); color: var(--gray-800); border-bottom-left-radius: 0.25rem; }
        .message-time { font-size: 0.7rem; color: var(--gray-500); margin-top: 0.125rem; }
        .message-time-sent { text-align: right; }

        .chat-container { display: flex; flex-direction: column; height: calc(100vh - 200px); }
        .chat-messages { flex: 1; overflow-y: auto; padding: 1rem; }
        .chat-input { padding: 1rem; border-top: 1px solid var(--gray-200); display: flex; gap: 0.75rem; }
        .chat-input .form-control { flex: 1; }

        /* Profile */
        .profile-header { display: flex; gap: 2rem; align-items: flex-start; margin-bottom: 2rem; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 3rem; font-weight: 700; flex-shrink: 0; }
        .profile-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .profile-info h1 { font-size: 1.75rem; margin-bottom: 0.25rem; }
        .profile-stats { display: flex; gap: 2rem; margin-top: 0.75rem; }
        .profile-stat { text-align: center; }
        .profile-stat-value { font-size: 1.5rem; font-weight: 700; color: var(--primary); }
        .profile-stat-label { font-size: 0.8rem; color: var(--gray-500); }

        /* Urgency */
        .urgency-low { color: var(--success); }
        .urgency-medium { color: var(--secondary); }
        .urgency-high { color: var(--danger); }

        /* Utility */
        .text-center { text-align: center; }
        .text-muted { color: var(--gray-500); }
        .text-sm { font-size: 0.875rem; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .mb-1 { margin-bottom: 0.5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .mb-3 { margin-bottom: 1.5rem; }
        .flex { display: flex; }
        .flex-between { display: flex; justify-content: space-between; align-items: center; }
        .flex-center { display: flex; align-items: center; }
        .gap-1 { gap: 0.5rem; }
        .gap-2 { gap: 1rem; }

        /* Footer */
        .footer { background: var(--gray-800); color: var(--gray-300); padding: 2rem 1.5rem; margin-top: 3rem; text-align: center; }
        .footer a { color: var(--gray-300); }

        @media (max-width: 768px) {
            .hero h1 { font-size: 1.75rem; }
            .hero p { font-size: 1rem; }
            .form-row { grid-template-columns: 1fr; }
            .profile-header { flex-direction: column; align-items: center; text-align: center; }
            .navbar-nav { gap: 0.25rem; }
            .navbar-nav a { padding: 0.5rem 0.5rem; font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="navbar-brand">&#128736; MajstorNet</a>
            <ul class="navbar-nav">
                <li><a href="{{ route('search') }}">Majstori</a></li>
                <li><a href="{{ route('jobs.index') }}">Poslovi</a></li>
                @auth
                    <li><a href="{{ route('messages.index') }}">Poruke</a></li>
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-secondary">Odjava</button>
                        </form>
                    </li>
                @else
                    <li><a href="{{ route('login') }}" class="btn btn-sm btn-outline">Prijava</a></li>
                    <li><a href="{{ route('register') }}" class="btn btn-sm btn-primary">Registracija</a></li>
                @endauth
            </ul>
        </div>
    </nav>

    @if(session('success'))
        <div class="container" style="padding-bottom:0">
            <div class="alert alert-success">{{ session('success') }}</div>
        </div>
    @endif

    @yield('content')

    <footer class="footer">
        <p>&copy; {{ date('Y') }} MajstorNet - Marketplace za obrtnike. Sva prava pridržana.</p>
    </footer>
</body>
</html>
