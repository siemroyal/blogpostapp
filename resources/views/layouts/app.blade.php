<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>Blog App - @yield('title',"Admin Page")</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <!-- Line Awesome Icons -->
    <link rel="stylesheet" href="https://maxst.icons8.com/vue-static/landings/line-awesome/line-awesome/1.3.0/css/line-awesome.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        .btn-custom{
            background-color: pink !important;
            border-color: pink !important;
            font-weight: 700;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Checkbox for Sidebar Toggle (No JS needed) -->
    <input type="checkbox" id="nav-toggle">

    <div class="sidebar">
        <div class="sidebar-brand">
            <h2><span class="la la-accusoft"></span> <span>AdminJS</span></h2>
        </div>

        <div class="sidebar-menu">
            <ul>
                <li><a href="#" class="active"><span class="la la-igloo"></span> <span>Dashboard</span></a></li>
                <li><a href="#"><span class="la la-users"></span> <span>Customers</span></a></li>
                <li><a href="#"><span class="la la-clipboard-list"></span> <span>Projects</span></a></li>
                <li><a href="#"><span class="la la-shopping-bag"></span> <span>Orders</span></a></li>
                <li><a href="#"><span class="la la-receipt"></span> <span>Inventory</span></a></li>
                <li><a href="#"><span class="la la-user-circle"></span> <span>Accounts</span></a></li>
                <li><a href="#"><span class="la la-cog"></span> <span>Settings</span></a></li>
            </ul>
        </div>
    </div>

    <div class="main-content">
        <header>
            <h2>
                <label for="nav-toggle">
                    <span class="la la-bars"></span>
                </label>
                Dashboard
            </h2>

            <div class="search-wrapper">
                <span class="la la-search"></span>
                <input type="search" placeholder="Search here..." />
            </div>

            <div class="user-wrapper">
                <img src="https://bit.ly/3u9S9v9" width="40px" height="40px" alt="profile">
                <div>
                    <h4>John Doe</h4>
                    <small>Super Admin</small>
                </div>
            </div>
        </header>
        <main>
            @yield("content")
        </main>

        <!-- Footer Section -->
        <footer>
            <div class="footer-container">
                <p>&copy; 2023 AdminJS Dashboard. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#">Support</a>
                    <a href="#">Terms</a>
                    <a href="#">Privacy</a>
                    <span>v1.0.4</span>
                </div>
            </div>
        </footer>
    </div>
  <script src="{{ asset('bootstrap/js/bootstrap.bundle.js') }}"></script>
  @stack("scripts")
</body>
</html>
