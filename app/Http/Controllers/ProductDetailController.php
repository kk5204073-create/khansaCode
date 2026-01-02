<?php


 namespace App\Http\Controllers;
 use App\Models\Product;
 use App\Models\ProductDetail;
 use Illuminate\Http\Request;

 class ProductDetailController extends Controller
 {
     public function index()
     {
         $details = ProductDetail::with('product')->get();
         return view('backend.productdetail.index', compact('details'));
     }

     public function add()
     {
         $products = Product::all();
         return view('backend.productdetail.add', compact('products'));
     }

     public function store(Request $request)
     {
         $validated = $request->validate([
            'product_id' => 'required|unique:product_details,product_id',
             'specification' => 'nullable|string',
             'warranty' => 'nullable|string|max:255',
             'manufacturer' => 'nullable|string|max:255',
         ]);

         ProductDetail::create($validated);
         return redirect()->route('productdetail.index')->with('success', 'Product details added');
     }

     public function edit(ProductDetail $productDetail)
     {
         $products = Product::all();
         return view('backend.productdetail.edit', compact('productDetail', 'products'));
     }
  public function destroy(ProductDetail $productDetail)
{
    $productDetail->delete();
 return redirect()->route('productdetail.index')  ->with('success', 'Product deleted successfully');
}

 }


