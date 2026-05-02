<!DOCTYPE html>
<html>
<head>
    <title>Inventory Billing System</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; }

        header {
            background-color: #333;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h1 { font-size: 20px; }
        header nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            font-size: 14px;
        }
        header nav a:hover { text-decoration: underline; }

        main {
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 6px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        footer {
            text-align: center;
            padding: 15px;
            color: #999;
            font-size: 13px;
            margin-top: 20px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #333; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .low-stock { background-color: #fff3cd; }
        .out-stock  { background-color: #f8d7da; }

       

        .btn {
            padding: 6px 14px;
            background: #333;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 14px;
            border: none;
            cursor: pointer;
        }
        .btn-edit   { background: #1b1a19; }
        .btn-delete { background: #231717; color: white; }
        .btn-green  { background: #1c1e1c; }

        label { display: block; margin-top: 15px; font-weight: bold; }
        input, select {
            padding: 8px;
            width: 320px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-top: 5px;
            font-size: 14px;
        }
        .form-actions { margin-top: 20px; display: flex; gap: 10px; align-items: center; }

        .search-bar { display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap; }
        .search-bar input, .search-bar select { width: auto; }

        ul.errors {
            color: red;
            padding: 10px 20px;
            border: 1px solid red;
            border-radius: 4px;
            margin-bottom: 15px;
        }

        .total-value {
            font-size: 15px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

    <header>
        <h1>Inventory Billing System</h1>
        <nav>
            <a href="{{ route('products.index') }}">Home</a>
            <a href="{{ route('products.create') }}"> Add Product</a>
        </nav>
    </header>

    <main>
        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer>
         Inventory Billing System
    </footer>

</body>
</html>