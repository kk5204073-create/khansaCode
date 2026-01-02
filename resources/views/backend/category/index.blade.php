<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Stylish Table</title>

<style>
    body {
        font-family: "Poppins", sans-serif;
        background: #f1f3f8;
        margin: 0;
        padding: 30px;
    }

    .table-container {
        width: 100%;
        overflow-x: auto;
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 6px 22px rgba(0,0,0,0.12);
        animation: fadeIn 0.5s ease;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    th {
        background: #4b72ff;
        color: #fff;
        text-align: left;
        padding: 12px;
        font-weight: 600;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #e2e2e2;
    }

    tr:hover {
        background: #f5f7ff;
    }

    img {
        width: 55px;
        height: 55px;
        border-radius: 6px;
        object-fit: cover;
        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .action-btn {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 13px;
        color: white;
    }

    .edit {
        background: #f4b400;
    }

    .delete {
        background: #d9534f;
        margin-left: 5px;
    }
    tbody th {
    background: transparent !important;
    color: #000 !important;
}

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
 
                      <!-- Projects table -->
     <table class="table align-items-center mb-0">
      <thead class="thead-light">
         <tr>
     <th scope="col">ID</th>
     <th scope="col">Category</th>
     <th scope="col" class="text-end">Sub-Category</th>
     <th scope="col" class="text-end">Image</th>
     <th scope="col" class="text-end">Action</th>
        </tr>
     </thead>
         <tbody>
     @foreach($categories as $category)
     <tr>
         <th scope="row">{{$category->id}}</th>
         <td class="text-start">{{$category->category}}</td>
         <td class="text-end">{{$category->subcategory}}</td> 
<td>
         @if ($category->image)         
     <img src="{{ asset('storage/' .$category->image) }} " style="width:50px;">
             @endif  </td>

        <td class="actions">
                    <!-- Edit Button -->
                    <a href="{{ route('category.edit', $category->id) }}">
                        <button class="action-btn edit">Update</button>
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('category.destroy', $category->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <button class="action-btn delete">Delete</button>
                    </form>
                </td>

     </tr>
          @endforeach
 </tbody>
  </table>
