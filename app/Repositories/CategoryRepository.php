<?php
namespace App\Repositories;

use App\Repositories\Interfaces\CategoryRepositoryInterface;
use App\Models\Category;
use App\Services\ImageService;

class CategoryRepository implements CategoryRepositoryInterface
{
    protected $imageService;

    public function __construct(ImageService $imageService)
    {
        $this->imageService = $imageService;
    }

    public function all()
    {
        return Category::latest()->paginate(4);
    }

    public function store($data)
    {
        if (isset($data['image_path']) && $data['image_path'] instanceof \Illuminate\Http\UploadedFile) {
            $data['image_path'] = $this->imageService->store($data['image_path'], 'categories');
        }

        Category::create($data);
    }

    public function find($id)
    {
        return Category::findOrFail($id);
    }

    public function update($data, $id)
    {
        $category = $this->find($id);

        if (isset($data['image_path']) && $data['image_path'] instanceof \Illuminate\Http\UploadedFile) {
            // Delete old image
            $this->imageService->delete($category->image_path);

            // Store new image
            $data['image_path'] = $this->imageService->store($data['image_path'], 'categories');
        }

        $category->update($data);
    }

    public function delete($id)
    {
        $category = $this->find($id);

        // Delete image file
        $this->imageService->delete($category->image_path);

        $category->delete();
    }
}
