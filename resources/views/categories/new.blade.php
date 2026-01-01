<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Add New Category</h4>
        </div>

        <div class="card-body">
            <form method="POST"
                  action="{{ url('/categories/store') }}"
                  enctype="multipart/form-data">
                @csrf

                <div class="row">

                    {{-- Title --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title"
                               value="{{ old('title') }}"
                               class="form-control @error('title') is-invalid @enderror">
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Code --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Code</label>
                        <input type="text" name="code"
                               value="{{ old('code') }}"
                               class="form-control @error('code') is-invalid @enderror">
                        @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Quantity --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity"
                               value="{{ old('quantity', 0) }}"
                               class="form-control @error('quantity') is-invalid @enderror">
                        @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Rating --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Rating</label>
                        <input type="number" name="rating"
                               value="{{ old('rating') }}"
                               class="form-control @error('rating') is-invalid @enderror">
                        @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Price --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" step="0.01" name="price"
                               value="{{ old('price') }}"
                               class="form-control @error('price') is-invalid @enderror">
                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Discount --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Discount</label>
                        <input type="number" step="0.01" name="discount"
                               value="{{ old('discount') }}"
                               class="form-control @error('discount') is-invalid @enderror">
                        @error('discount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Weight --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Weight</label>
                        <input type="number" step="0.01" name="weight"
                               value="{{ old('weight') }}"
                               class="form-control @error('weight') is-invalid @enderror">
                        @error('weight')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Status --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select name="status"
                                class="form-select @error('status') is-invalid @enderror">
                            <option value="1" {{ old('status',1) == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') === "0" ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type"
                                class="form-select @error('type') is-invalid @enderror">
                            <option value="physical" {{ old('type') == 'physical' ? 'selected' : '' }}>Physical</option>
                            <option value="digital" {{ old('type') == 'digital' ? 'selected' : '' }}>Digital</option>
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Description --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Image --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" name="image_path"
                               class="form-control @error('image_path') is-invalid @enderror">
                        @error('image_path')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                </div>

                <button class="btn btn-success">Save Category</button>
                <a href="{{ url('/categories') }}" class="btn btn-secondary">Back</a>

            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
