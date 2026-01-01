<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;

class CategoryController extends Controller
{
    private $categoryRepository;

    public function __construct(CategoryRepositoryInterface $categoryRepository)
    {
        $this->categoryRepository = $categoryRepository;
    }

    public function index()
    {
        $categories = $this->categoryRepository->all();
        return view('categories.list', ['categories' => $categories]);
    }

    public function create()
    {
        return view('categories.new');
    }

    public function store(StoreCategoryRequest $request)
    {
        $this->categoryRepository->store($request->validated());
        return redirect('/')->withSuccess('New Category created');
    }

    public function edit($id)
    {
        $category = $this->categoryRepository->find($id);
        return view('categories.edit', ['category' => $category]);
    }

    public function update(UpdateCategoryRequest $request, $id)
    {
        $this->categoryRepository->update($request->validated(), $id);
        return redirect('/')->withSuccess('Category Updated');
    }

    public function destroy($id)
    {
        $this->categoryRepository->delete($id);
        return redirect('/')->withSuccess('Category Deleted');
    }
}
