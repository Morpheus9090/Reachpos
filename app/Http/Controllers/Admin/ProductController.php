<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')
            ->whereHas('category', function ($query) {
                $query->where('branch_id', session('branch_id'));
            })
            ->paginate(100);
        
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('branch_id', session('branch_id'))->get();
        return view('admin.products.create', compact('categories'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('branch_id', session('branch_id'))->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'image_2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image_1')) {
            $filename = time() . '_1_' . $request->file('image_1')->getClientOriginalName();
            
            // Store in Laravel's storage (storage/app/public/products)
            $request->file('image_1')->storeAs('products', $filename, 'public');
            
            // Also copy to public/storage/products for direct access
            $publicPath = public_path('storage/products');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            copy(storage_path('app/public/products/' . $filename), $publicPath . '/' . $filename);
            
            $data['image_1'] = $filename;
        }

        if ($request->hasFile('image_2')) {
            $filename = time() . '_2_' . $request->file('image_2')->getClientOriginalName();
            
            // Store in Laravel's storage (storage/app/public/products)
            $request->file('image_2')->storeAs('products', $filename, 'public');
            
            // Also copy to public/storage/products for direct access
            $publicPath = public_path('storage/products');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            copy(storage_path('app/public/products/' . $filename), $publicPath . '/' . $filename);
            
            $data['image_2'] = $filename;
        }

        Product::create($data);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'cost' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_1' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'image_2' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if ($request->hasFile('image_1')) {
            // Delete old image if it exists
            if ($product->image_1) {
                // Delete from storage/app/public/products
                Storage::disk('public')->delete('products/' . $product->image_1);
                // Delete from public/storage/products
                $oldPublicFile = public_path('storage/products/' . $product->image_1);
                if (file_exists($oldPublicFile)) {
                    unlink($oldPublicFile);
                }
            }
            
            $filename = time() . '_1_' . $request->file('image_1')->getClientOriginalName();
            
            // Store in Laravel's storage (storage/app/public/products)
            $request->file('image_1')->storeAs('products', $filename, 'public');
            
            // Also copy to public/storage/products for direct access
            $publicPath = public_path('storage/products');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            copy(storage_path('app/public/products/' . $filename), $publicPath . '/' . $filename);
            
            $data['image_1'] = $filename;
        }

        if ($request->hasFile('image_2')) {
            // Delete old image if it exists
            if ($product->image_2) {
                // Delete from storage/app/public/products
                Storage::disk('public')->delete('products/' . $product->image_2);
                // Delete from public/storage/products
                $oldPublicFile = public_path('storage/products/' . $product->image_2);
                if (file_exists($oldPublicFile)) {
                    unlink($oldPublicFile);
                }
            }
            
            $filename = time() . '_2_' . $request->file('image_2')->getClientOriginalName();
            
            // Store in Laravel's storage (storage/app/public/products)
            $request->file('image_2')->storeAs('products', $filename, 'public');
            
            // Also copy to public/storage/products for direct access
            $publicPath = public_path('storage/products');
            if (!file_exists($publicPath)) {
                mkdir($publicPath, 0755, true);
            }
            copy(storage_path('app/public/products/' . $filename), $publicPath . '/' . $filename);
            
            $data['image_2'] = $filename;
        }

        $product->update($data);
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function destroy(Product $product)
    {
        // Delete image files before deleting the product
        if ($product->image_1) {
            // Delete from storage/app/public/products
            Storage::disk('public')->delete('products/' . $product->image_1);
            // Delete from public/storage/products
            $publicFile = public_path('storage/products/' . $product->image_1);
            if (file_exists($publicFile)) {
                unlink($publicFile);
            }
        }
        
        if ($product->image_2) {
            // Delete from storage/app/public/products
            Storage::disk('public')->delete('products/' . $product->image_2);
            // Delete from public/storage/products
            $publicFile = public_path('storage/products/' . $product->image_2);
            if (file_exists($publicFile)) {
                unlink($publicFile);
            }
        }
        
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}