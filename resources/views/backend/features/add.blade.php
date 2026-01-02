<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stylish Form</title>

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
        width: 380px;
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

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccd0d5;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: 0.2s ease;
    }

    input:focus {
        border-color: #4b72ff;
        box-shadow: 0 0 4px rgba(75, 114, 255, 0.4);
    }

    .submit-btn {
        margin-top: 15px;
        width: 100%;
        padding: 12px;
        background: #4b72ff;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .submit-btn:hover {
        background: #3a5de0;
    }
    select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccd0d5;
    border-radius: 6px;
    font-size: 14px;
    margin-top: 5px;
}

select:focus {
    border-color: #4b72ff;
    box-shadow: 0 0 4px rgba(75, 114, 255, 0.4);
}

</style>
</head>

<body>

<div class="form-container">
   <form action="{{ route('features.store') }}" method="POST">
        @csrf

        <h2>Product Feature Form</h2>

        <label for="name">NAME</label>
        <input type="text" id="name" name="name" placeholder="Enter name" required>
        <label>Products:</label>
       <select name="products[]" multiple required>
    @foreach($products as $product)
        <option value="{{ $product->id }}">{{ $product->heading }}</option>
    @endforeach
</select>

        <button type="submit" class="submit-btn">Submit</button> 
   </form>
</div>

</body>
</html>
