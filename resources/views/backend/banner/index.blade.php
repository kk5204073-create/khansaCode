<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Stylish Table</title>
  <style>
    body {
      margin: 0;
      padding: 20px;
      font-family: "Poppins", sans-serif;
      background: linear-gradient(135deg, #667eea, #764ba2);
    }

    h2 {
      color: #fff;
      margin-bottom: 15px;
      text-align: center;
      text-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
    }

    .table-container {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      overflow: hidden;
      width: 95%;
      max-width: 900px;
      margin: 0 auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      text-align: left;
    }

    thead {
      background: linear-gradient(135deg, #764ba2, #667eea);
      color: white;
    }

    th, td {
      padding: 12px 16px;
      font-size: 0.95em;
    }

    tbody tr {
      border-bottom: 1px solid #eee;
      transition: background 0.2s ease;
    }

    tbody tr:hover {
      background: #f8f8ff;
    }

    td img {
      width: 60px;
      height: 60px;
      border-radius: 8px;
      object-fit: cover;
      border: 1px solid #eee;
    }

    .btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 0.9em;
      color: #fff;
    }

    .btn-edit {
      background: #667eea;
    }

    .btn-edit:hover {
      background: #5a67d8;
    }

    .btn-delete {
      background: #e53e3e;
      margin-left: 5px;
    }

    .btn-delete:hover {
      background: #c53030;
    }

    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }

      thead {
        display: none;
      }

      tr {
        margin-bottom: 12px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        padding: 10px;
      }

      td {
        padding: 8px 10px;
        position: relative;
      }

      td::before {
        content: attr(data-label);
        position: absolute;
        left: 10px;
        top: 8px;
        font-weight: 600;
        color: #555;
        text-transform: capitalize;
      }

      td img {
        width: 80px;
        height: 80px;
      }
    }
  </style>
</head>
<body>

  <h2> Data Table </h2>
  <div class="table-container">
    <table class="table align-items-center mb-0">
     <thead class="thead-light">
  <tr>
     <th scope="col">ID</th>
     <th scope="col">Name</th>
       <th scope="col" class="text-end">Email</th>
      <th scope="col" class="text-end">Phone</th>
     <th scope="col" class="text-end">Action</th>
    </tr>
       </thead>
          
 <tbody>
          @foreach($banners as $banner)
   <tr>
     <td data-label="ID">{{$banner->id}}</td>
     <td data-label="Name">{{$banner->Name}}</td>
     <td data-label="Eamil">{{$banner->Email}}</td>
    <td data-label="Phone">{{$banner->Phone}}</td>
      
   <td class="text-start">                         
    <form action= "{{ route('banner.destroy', $banner->id)  }}" method="post">
      @csrf
     @method('delete')
   <button class="badge bg-danger" type="submit">delete</button>
    <a href="{{route('banner.edit', $banner->id)}}" class="btn btn-success btn-sm m-1">Update</a>
    <button class="badge bg-danger" type="submit">Update</button>
</form>
     </td>
       </tr>
     @endforeach
           </tbody>
       </table>
  </tr>                  
   </div>
  </html>
</head>
</body>