<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            return DataTables::of(Category::query())
                ->addColumn('action', fn (Category $item) => view('pages.dashboard.category.actions', compact('item'))->render())
                ->editColumn('thumbnails', fn (Category $item) => '<img src="'.e($item->thumbnails).'" width="100" height="100" alt="">')
                ->rawColumns(['action', 'thumbnails'])
                ->make();
        }

        return view('pages.dashboard.category.index');
    }

    public function create(): View
    {
        return view('pages.dashboard.category.create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('thumbnails');

        if ($request->hasFile('thumbnails')) {
            $data['thumbnails'] = $request->file('thumbnails')->store('gallery', 'public');
        }

        Category::create($data);

        return redirect()->route('dashboard.category.index');
    }

    public function edit(Category $category): View
    {
        return view('pages.dashboard.category.edit', ['item' => $category]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $data = $request->safe()->except('thumbnails');

        if ($request->hasFile('thumbnails')) {
            $data['thumbnails'] = $request->file('thumbnails')->store('gallery', 'public');
        }

        $category->update($data);

        return redirect()->route('dashboard.category.index');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('dashboard.category.index');
    }
}
