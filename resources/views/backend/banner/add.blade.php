<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Stylish Upload Form</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      margin: 0;
      padding: 0;
      height: 100vh;
      background: linear-gradient(135deg, #667eea, #764ba2);
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-container {
      background: #fff;
      width: 420px;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      animation: fadeIn 0.8s ease;
    }

    .form-header {
      text-align: center;
      background: linear-gradient(135deg, #764ba2, #667eea);
      color: #fff;
      padding: 40px 20px 30px;
    }

    .form-header img {
      width: 90px;
      height: 90px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid rgba(255, 255, 255, 0.6);
      margin-bottom: 15px;
    }

    .form-header h2 {
      font-size: 1.8em;
      margin-bottom: 8px;
    }

    .form-header p {
      color: rgba(255,255,255,0.85);
      font-size: 0.95em;
    }

    .form-body {
      padding: 30px;
    }

    .form-body label {
      display: block;
      font-weight: 600;
      margin-bottom: 6px;
      color: #333;
    }

    .form-body input[type="text"],
    .form-body textarea,
    .form-body input[type="file"] {
      width: 100%;
      padding: 12px;
      border: 2px solid #ddd;
      border-radius: 10px;
      font-size: 1em;
      margin-bottom: 18px;
      transition: all 0.3s ease;
    }

    .form-body input:focus,
    .form-body textarea:focus {
      border-color: #764ba2;
      box-shadow: 0 0 5px rgba(118,75,162,0.3);
      outline: none;
    }

    .form-body input[type="file"] {
      padding: 10px;
      background: #f9f9f9;
    }

    button {
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, #667eea, #764ba2);
      color: white;
      border: none;
      border-radius: 10px;
      font-size: 1.1em;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
      margin:5px:
    }

    button:hover {
      background: linear-gradient(135deg, #5a67d8, #6b46c1);
      box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }

    @media (max-width: 480px) {
      .form-container {
        width: 90%;
      }
    }
  </style>
</head>
<body>
 
 <div class="form-body">
                            <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                    <label for="Name">Name</label>
                                    <input type="text" class="form-control" id="Name" name="Name" placeholder="EnterName" required>
                               
                                    <label for="Email">Email</label>
                                    <input type="text" class="form-control" id="Email" name="Email" placeholder="Enter Email" required>
 
                                    <label for="Phone">Phone</label>
                                    <input type="Number" class="form-control" id="Phone" name="Phone" placeholder="Enter Phone" required>
 

                                    <button type="submit" class="btn btn-primary">Submit</button>
                                    <a href="{{ route('banner.index') }}" ></a>
                                    <button type="cancel" class="badge bg-danger">Cancel</button>
                                </div>
                            </form>
                        </div>

</body>
</html>
