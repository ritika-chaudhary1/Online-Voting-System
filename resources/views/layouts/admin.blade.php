 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .sidebar {
            height: 100vh;
        }
        .sidebar .nav-link:hover {
            background-color: #495057;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    
    @include('partials.navbar')

    <div class="container-fluid">
        <div class="row">
         
            <div class="col-md-2 bg-dark text-light sidebar p-3">
                @include('partials.sidebar-admin')
            

            </div>

        
            <div class="col-md-10 p-4">
                @yield('content')
            </div>
        </div>
    </div>

 
    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 

