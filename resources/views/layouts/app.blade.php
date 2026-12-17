<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TeamBoard') | Internal Announcement System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #263247;
        }

        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
            background: #172554;
            color: #white;
            padding: 25px 18px;
        }

        .brand {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 14px ;
            margin-bottom: 8px;
            border-radius: 8px;
        }

        .sidebar    a:hover 
        .sidebar    a:active {
            background: #2563eb;
            color: #white;
        }
    

        .main {
            margin-left: 250px;
            padding: 30px
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
        }

        .topbar h1 {
            font-size: 26px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba (0,0,0,.04);
        }

        .welcome h2 {
            margin-bottom: 10px;
            color:#172554;

        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap:20px;
            margin-bottom: 30px; 
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,.04);
        }

        .card h3 {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 15px;
        }
        .card p {
            font-size: 30px;
            font-weight: bold;
            color: #1d4ed8;
        }

        .section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .section h2 {
            margin-bottom: 15px;
            color: #172554;
        }

        .section p {
            color: #64748b;
            line-height: 1.7;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: static;
            }

            .main {
                margin-left: 0;
                padding: 18px;
            }
            
            .cards {
                grid-template-columns: 1fr;
            }
        }

    </style>
</head>

<body>
 <aside class="sidebar">
    <div class="brand">TeamBoard.</div>

            <a href="{{route('dashboard') }}" class="active">Dashboard</a>
            <a href="#">Employee Directory </a>
            <a href="#">Announcements</a>
            <a href="#">Documents</a>
            <a href="#">My Profile</a>
            <a href="#">Administration</a>
        </aside>

        <main class="main">
            @yield('content')
        </main>
    
</body> 
</html>