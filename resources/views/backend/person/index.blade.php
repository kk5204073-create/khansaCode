<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Stylish Table</title>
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

    table {
      width: 60%;
      border-collapse: collapse;
      background: #ffffff;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    th {
      background: #6a5acd;
      color: #fff;
      padding: 15px;
      text-align: left;
      font-size: 18px;
    }

    td {
      padding: 12px 15px;
      border-bottom: 1px solid #ddd;
      font-size: 16px;
      color: #333;
    }

    tr:hover td {
      background: #f0edff;
    }
  </style>
</head>
<body>
  <table>
    <tr>
      <th>Name</th>
      <th>Father Name</th>
      <th>Location</th>
    </tr>
     <tbody>
            @foreach($persons as $person)
            <tr>
                <td>{{ $person->name }}</td>
                <td>{{ $person->fathername }}</td>
                <td>{{ $person->location }}</td>
            </tr>
             @endforeach
        </tbody>    
  </table>
</body>
</html>