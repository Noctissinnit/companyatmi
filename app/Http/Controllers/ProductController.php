<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\DataTables\ProductDataTable;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    /**
     * Display a listing of products (Admin)
     */
    public function index()
    {
        if (request()->ajax()) {
            $products = Product::latest()->get();
            return DataTables::of($products)
                ->addColumn('action', function($row) {
                    return view('admin.products.actions', ['model' => $row])->render();
                })
                ->addColumn('category_badge', function($row) {
                    if ($row->category) {
                        return '<span class="badge badge-info">' . htmlspecialchars($row->category) . '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                })
                ->addColumn('price_format', function($row) {
                    return '<strong>Rp ' . number_format($row->price, 0, ',', '.') . '</strong>';
                })
                ->addColumn('stock_badge', function($row) {
                    if ($row->stock > 20) {
                        $badge = 'badge-success';
                    } elseif ($row->stock > 5) {
                        $badge = 'badge-warning';
                    } else {
                        $badge = 'badge-danger';
                    }
                    return '<span class="badge ' . $badge . '">' . $row->stock . '</span>';
                })
                ->addColumn('status_badge', function($row) {
                    $badge = $row->is_active ? 'badge-success' : 'badge-secondary';
                    $text = $row->is_active ? 'Aktif' : 'Nonaktif';
                    return '<span class="badge ' . $badge . '">' . $text . '</span>';
                })
                ->editColumn('name', function($row) {
                    return '<strong>' . htmlspecialchars($row->name) . '</strong><br><small class="text-muted">SKU: ' . ($row->sku ?? '-') . '</small>';
                })
                ->rawColumns(['action', 'category_badge', 'price_format', 'stock_badge', 'status_badge', 'name'])
                ->make(true);
        }
        
        return view('admin.products.index');
    }

    /**
     * Show the form for creating a new product
     */
    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|unique:products',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $validated['image'] = 'uploads/products/' . $imageName;
        }

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Display the specified product
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified product
     */
    public function edit(Product $product)
    {
        $categories = Category::active()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:products,name,' . $product->id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }

            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/products'), $imageName);
            $validated['image'] = 'uploads/products/' . $imageName;
        }

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified product from storage
     */
    public function destroy(Product $product)
    {
        // Delete image
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Public: Display product categories
     */
    /**
     * Public: Display product categories
     */
    public function publicCategories()
    {
        $categoriesData = Category::active()
            ->withCount(['products' => function($query) {
                $query->where('is_active', true);
            }])
            ->get();
        
        return view('products.categories', compact('categoriesData'));
    }

    /**
     * Public: Display all products
     */
    public function publicIndex()
    {
        $products = Product::active()->with('categoryRelation')->latest()->paginate(12);
        $categories = Category::active()->pluck('name');
        return view('products.index', compact('products', 'categories'));
    }

    /**
     * Public: Display single product
     */
    public function publicShow($slug)
    {
        $product = Product::where('slug', $slug)->active()->with('categoryRelation')->firstOrFail();
        $product->incrementViews();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->limit(3)
            ->get();
        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Public: Filter by category
     */
    public function publicByCategory($category)
    {
        $categoryModel = Category::where('slug', $category)->active()->firstOrFail();
        $products = Product::where('category_id', $categoryModel->id)->active()->with('categoryRelation')->latest()->paginate(12);
        $categories = Category::active()->pluck('name');
        return view('products.index', compact('products', 'categories'), ['category' => $categoryModel->name]);
    }
}
