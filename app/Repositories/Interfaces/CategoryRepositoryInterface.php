<?php
namespace App\Repositories\Interfaces;

use App\Models\Category;

interface CategoryRepositoryInterface
{
    public function all();
    public function find($id);
    public function store($data);
    public function update($data, $id);
    public function delete($id);
}