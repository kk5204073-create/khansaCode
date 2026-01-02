<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Stylish Form</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f9;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .form-container {
      background: #fff;
      padding: 30px;
      width: 350px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .form-container h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    label {
      font-weight: bold;
      margin-top: 10px;
      display: block;
      color: #555;
    }

    input {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }

    input:focus {
      outline: none;
      border-color: #6a5acd;
      box-shadow: 0 0 5px rgba(106,90,205,0.4);
    }

    .btn {
      width: 100%;
      padding: 12px;
      background: #6a5acd;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      margin-top: 20px;
    }

    .btn:hover {
      background: #5947c2;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Stylish Form</h2>

    <form action="{{ route('person.store') }}" method="POST">
        @csrf 

      <label for="name">Name</label>
      <input type="text" id="name" name="name" placeholder="Enter your name" />

      <label for="father-name">Father Name</label>
      <input type="text" id="father-name" name="fathername" placeholder="Enter father name" />

      <label for="location">Location</label>
      <input type="text" id="location" name="location" placeholder="Enter your location" />

      <button class="btn" type="submit">Submit</button>
    </form>

  </div>
</body>
</html>
