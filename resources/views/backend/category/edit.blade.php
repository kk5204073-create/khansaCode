 
     <div class="card-body">
   <form action="{{ route('category.update',$category->id)}}" method="POST" enctype="multipart/form-data">
                @csrf
                  @method('PUT') 
 <div class="form-group">
 <label for="heading">Category</label>
 <input type="text" class="form-control" id="heading" name="category" placeholder="Enter Category Name" required value="{{$category->category}}">
     </div>

  <div class="form-group">
  <label for="description">Sub-Category</label>
     <input type="text" class="form-control" id="description" name="subcategory" placeholder="Enter Sub Category" required value="{{$category->subcategory}}">
 </div>
         <div class="form-group mt-4">
      <button type="submit" class="btn btn-primary">Submit</button>
     <a href="{{ route('category.index') }}" class="btn btn-secondary">Cancel</a>
     </div>
   </form>