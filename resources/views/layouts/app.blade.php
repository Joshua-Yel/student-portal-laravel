<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal — @yield('title')</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; }

        .container {
            max-width: 900px;
            margin: 40px auto;
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }

        h1 {
            font-size: 26px;
            color: #2d3748;
            margin-bottom: 6px;
            border-bottom: 3px solid #4a6cf7;
            padding-bottom: 10px;
        }

        .subtitle {
            color: #888;
            font-size: 14px;
            margin-bottom: 30px;
        }

        footer {
            text-align: center;
            padding: 24px;
            color: #999;
            font-size: 13px;
            margin-top: 20px;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }
    </style>
</head>
<body>

    @include('partials.navbar')

    <div class="container">
        @yield('content')
    </div>

    <footer>
        &copy; 2026 Student Portal. All rights reserved.
    </footer>

</body>
</html>