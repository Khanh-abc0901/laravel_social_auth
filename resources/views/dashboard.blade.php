<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Student Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --bg: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f1f5f9;
            --text-muted: #94a3b8;
            --accent: #c084fc;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            min-height: 100vh;
            display: flex;
            background-image: radial-gradient(circle at 0% 0%, rgba(79, 70, 229, 0.1) 0%, transparent 50%),
                              radial-gradient(circle at 100% 100%, rgba(192, 132, 252, 0.1) 0%, transparent 50%);
        }

        .sidebar {
            width: 280px;
            background: rgba(30, 41, 59, 0.4);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 600;
            background: linear-gradient(to right, var(--primary-light), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-item {
            padding: 0.75rem 1rem;
            border-radius: 0.75rem;
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .nav-item.active {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary-light);
            border: 1px solid rgba(79, 70, 229, 0.2);
        }

        .main-content {
            flex: 1;
            padding: 3rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 2rem;
            margin-bottom: 3rem;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid var(--primary);
            box-shadow: 0 0 30px rgba(79, 70, 229, 0.3);
            object-fit: cover;
        }

        .user-meta h1 {
            margin: 0;
            font-size: 2.5rem;
            font-weight: 600;
        }

        .user-meta p {
            color: var(--text-muted);
            font-size: 1.1rem;
            margin: 0.25rem 0 0 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 1.5rem;
            border-radius: 1.25rem;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255, 255, 255, 0.1);
        }

        .stat-label {
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text-main);
        }

        .logout-btn {
            margin-top: auto;
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
            padding: 0.75rem;
            border-radius: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: inherit;
            width: 100%;
            text-align: center;
        }

        .logout-btn:hover {
            background: #ef4444;
            color: white;
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="logo">StudentHub</div>
        <nav style="display: flex; flex-direction: column; gap: 0.5rem;">
            <a href="#" class="nav-item active">Profile Overview</a>
            <a href="#" class="nav-item">Settings</a>
        </nav>
        
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="logout-btn">Log Out</button>
        </form>
    </div>

    <div class="main-content">
        <div class="profile-header">
            @if(Auth::user()->avatar)
                <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="avatar">
            @else
                <div class="avatar" style="background: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
            @endif
            <div class="user-meta">
                <h1>{{ Auth::user()->name }}</h1>
                <p>Authenticated via {{ ucfirst(Auth::user()->provider) }}</p>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Họ tên sinh viên</div>
                <div class="stat-value">{{ Auth::user()->name }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Mã sinh viên</div>
                <div class="stat-value">{{ Auth::user()->student_id }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Lớp</div>
                <div class="stat-value">D18CNPM2</div>
            </div>
        </div>
    </div>
</body>
</html>
