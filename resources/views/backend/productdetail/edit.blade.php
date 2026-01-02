<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stylish Category Form</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: #f1f3f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .form-container {
            background: #ffffff;
            padding: 30px;
            width: 420px;
            border-radius: 12px;
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.15);
            animation: fadeIn 0.5s ease-in-out;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #333;
        }

        label {
            display: block;
            margin: 10px 0 6px;
            font-weight: 500;
            color: #444;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccd0d5;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: 0.2s ease;
        }

        input:focus, select:focus {
            border-color: #4b72ff;
            box-shadow: 0 0 4px rgba(75, 114, 255, 0.4);
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #4b72ff;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }

        .btn-primary:hover {
            background: #3558db;
        }

        .btn-secondary {
            display: block;
            text-align: center;
            width: 100%;
            padding: 12px;
            background: #6c757d;
            color: white;
            border-radius: 6px;
            font-size: 15px;
            text-decoration: none;
            margin-top: 10px;
            transition: 0.3s;
        }

        .btn-secondary:hover {
            background: #565e64;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

</head>
<body>

<div class="form-container">
    <form action="{{ route('productdetail.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <h2>Product Form</h2>

        <!-- Category -->
        <label for="category">specification</label>
        <input type="text" id="specification" name="specification" placeholder="Enter specification Name" required>

        <!-- Sub Category -->
        <label for="subcategory">warranty</label>
        <input type="text" id="warranty" name="warranty" placeholder="Enter warranty" required>

        <label for="subcategory">manufacturer</label>
        <input type="text" id="manufacturer" name="manufacturer" placeholder="Enter manufacturer" required>

        <button type="submit" class="btn-primary">Submit</button>
        <a href="{{ route('productdetail.index') }}" class="btn-secondary">Back to productdetai</a>

    </form>
</div>

</body>
</html>
