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
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    th {
        background: #4b72ff;
        color: #fff;
        padding: 12px;
        text-align: left;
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
    }

    .actions {
        display: flex;
        gap: 6px;
    }
</style>
</head>

<body>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ProductID</th>
                <th>Heading</th>
                <th>Description</th>
                <th>Image</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->heading }}</td>
                <td>{{ $product->description }}</td>
                <td>
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}">
                    @else
                        No Image
                    @endif
                </td>
                <td>{{ $product->quantity }}</td>
                <td>{{ $product->price }}</td>

                <td class="actions">
                    <!-- Edit Button -->
                    <a href="{{ route('product.edit', $product->id) }}">
                        <button class="action-btn edit">Update</button>
                    </a>

                    <!-- Delete Button -->
                    <form action="{{ route('product.destroy', $product->id) }}" method="post">
                        @csrf
                        @method('delete')
                        <button class="action-btn delete">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>

    </table>
</div>

</body>
</html>
