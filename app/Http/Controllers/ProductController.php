<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::of(Product::with('category'))
                ->addColumn('action', fn (Product $item) => view('pages.dashboard.product.actions', compact('item'))->render())
                ->editColumn('thumbnails', fn (Product $item) => '<img src="'.e($item->thumbnails).'" width="100" height="100" alt="">')
                ->rawColumns(['action', 'thumbnails'])
                ->make();
        }

        return view('pages.dashboard.product.index');
    }

    public function create(): View
    {
        return view('pages.dashboard.product.create', ['categories' => Category::all()]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnails');
        $data['users_id'] = $request->user()->id;

        if ($request->hasFile('thumbnails')) {
            $data['thumbnails'] = $request->file('thumbnails')->store('gallery', 'public');
        }

        Product::create($data);

        return redirect()->route('dashboard.product.index');
    }

    public function edit(Product $product): View
    {
        return view('pages.dashboard.product.edit', [
            'item' => $product,
            'categories' => Category::all(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->safe()->except('thumbnails');

        if ($request->hasFile('thumbnails')) {
            $data['thumbnails'] = $request->file('thumbnails')->store('gallery', 'public');
        }

        $product->update($data);

        return redirect()->route('dashboard.product.index');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('dashboard.product.index');
    }
}
