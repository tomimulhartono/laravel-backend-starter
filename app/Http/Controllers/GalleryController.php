<?php

namespace App\Http\Controllers;

use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class GalleryController extends Controller
{
    public function index(Product $product)
    {
        if (request()->ajax()) {
            return DataTables::of(Gallery::where('products_id', $product->id))
                ->addColumn('action', fn (Gallery $item) => view('pages.dashboard.gallery.actions', compact('item'))->render())
                ->editColumn('url', fn (Gallery $item) => '<img style="max-width: 150px;" src="'.e($item->url).'" alt="">')
                ->editColumn('is_featured', fn (Gallery $item) => $item->is_featured ? 'Yes' : 'No')
                ->rawColumns(['action', 'url'])
                ->make();
        }

        return view('pages.dashboard.gallery.index', compact('product'));
    }

    public function create(Product $product): View
    {
        return view('pages.dashboard.gallery.create', compact('product'));
    }

    public function store(GalleryRequest $request, Product $product): RedirectResponse
    {
        foreach ($request->file('files', []) as $file) {
            Gallery::create([
                'products_id' => $product->id,
                'url' => $file->store('gallery', 'public'),
            ]);
        }

        return redirect()->route('dashboard.product.gallery.index', $product->id);
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $gallery->delete();

        return redirect()->route('dashboard.product.gallery.index', $gallery->products_id);
    }
}
