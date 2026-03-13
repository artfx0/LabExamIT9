<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Character Dictionary</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background: #f8f9fa;
        }
        .header {
            background: white;
            border-bottom: 2px solid #333;
            width: 100%;
        }
        .header h1 {
            margin: 0;
            padding: 15px 0;
            font-size: 2rem;
            font-weight: bold;
        }
        .table th {
            background: #343a40;
            color: white;
        }
        .btn-sm {
            margin: 0 2px;
        }
    </style>
</head>
<body>
    <!-- Header at very top -->
    <div class="header">
        <div class="container">
            <h1>Character Dictionary</h1>
        </div>
    </div>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>