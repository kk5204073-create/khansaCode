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

    input, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccd0d5;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
        transition: 0.2s ease;
    }

    input:focus, textarea:focus {
        border-color: #4b72ff;
        box-shadow: 0 0 4px rgba(75, 114, 255, 0.4);
    }

    textarea {
        resize: none;
        height: 80px;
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

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
</head>

<body>
 
<div class="form-container">


   

   <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf


    
         <h2>Product Form</h2>
        <label for="heading">Heading</label>
        <input type="text" id="heading" name="heading" placeholder="Enter heading" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Enter description" required></textarea>


        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" name="quantity" placeholder="Enter quantity" required>

        <label for="price">Price</label>
        
        <input type="number" id="price" name="price" placeholder="Enter price" step="0.01" required>
       <div class="col-md-6">
    <label for="category" class="form-label fw-semibold">Select Category</label>
    <select class="form-control modern-input" id="category" name="category_id" required>
        <option value="" disabled selected>Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}">{{ $category->subcategory }}</option>
        @endforeach
    </select>
</div>

<div class="col-md-12">
    <label for="imageUpload" class="form-label fw-semibold">Upload Image</label>
    <div class="upload-box border rounded-3 bg-white p-4 text-center">
        <input type="file" class="form-control modern-input" id="imageUpload" name="image" accept="image/*" required>
        <small class="text-muted d-block mt-2"></small>
    </div>
</div>


        <button type="submit" class="submit-btn">Submit</button>
 </form>
</div>

</body>
</html>
