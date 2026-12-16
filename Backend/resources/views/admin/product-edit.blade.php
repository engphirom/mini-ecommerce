@extends('layouts.admin')
@section('content')
    <div class="main-content-inner">
        <div class="main-content-wrap">
            <div class="flex items-center flex-wrap justify-between gap20 mb-27">
                <h3>Edit Product</h3>
                <ul class="breadcrumbs flex items-center flex-wrap justify-start gap10">
                    <li>
                        <a href="{{ route('admin.index') }}">
                            <div class="text-tiny">Dashboard</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <a href="{{ route('admin.product') }}">
                            <div class="text-tiny">Products</div>
                        </a>
                    </li>
                    <li><i class="icon-chevron-right"></i></li>
                    <li>
                        <div class="text-tiny">Edit product</div>
                    </li>
                </ul>
            </div>

            <form class="tf-section-2 form-add-product" method="POST" enctype="multipart/form-data"
                action="{{ route('admin.edit.product') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="id" value="{{ $product->product_id }}">

                {{-- LEFT COLUMN --}}
                <div class="wg-box">
                    <fieldset class="name">
                        <div class="body-title mb-10">Product name <span class="tf-color-1">*</span></div>
                        <input class="mb-10" type="text" placeholder="Enter product name" name="name"
                            value="{{ old('name', $product->name) }}" maxlength="100" required>
                        <div class="text-tiny">Do not exceed 100 characters.</div>
                        @error('name') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                    </fieldset>

                    <fieldset class="description">
                        <div class="body-title mb-10">Description</div>
                        <textarea class="mb-10 ht-150" name="description" placeholder="Description" maxlength="500">{{ old('description', $product->description) }}</textarea>
                        <div class="text-tiny">Do not exceed 500 characters.</div>
                        @error('description') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                    </fieldset>

                    <div class="cols gap22">
                        <fieldset class="name">
                            <div class="body-title mb-10">Price <span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="number" step="0.01" min="0" placeholder="Enter price"
                                name="price" value="{{ old('price', $product->price) }}" required>
                            @error('price') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                        </fieldset>
                        <fieldset class="name">
                            <div class="body-title mb-10">Stock <span class="tf-color-1">*</span></div>
                            <input class="mb-10" type="number" step="1" min="0" placeholder="Enter stock"
                                name="stock" value="{{ old('stock', $product->stock) }}" required>
                            @error('stock') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                        </fieldset>
                    </div>
                </div>

                {{-- RIGHT COLUMN --}}
                <div class="wg-box">
                    <fieldset>
                        <div class="body-title">Upload image</div>
                        <div class="upload-image flex-grow">
                            <div class="item" id="imgpreview" @style(['display:none' => !$product->image_url])>
                                <img src="{{ $product->image_url }}" class="effect8" alt="{{ $product->name }}">
                            </div>
                            <div id="upload-file" class="item up-load">
                                <label class="uploadfile" for="myFile">
                                    <span class="icon"><i class="icon-upload-cloud"></i></span>
                                    <span class="body-text">Drop a new image here or select
                                        <span class="tf-color">click to browse</span></span>
                                    <input type="file" id="myFile" name="image" accept="image/*">
                                </label>
                            </div>
                        </div>
                        <div class="text-tiny">Leave empty to keep the current image.</div>
                        @error('image') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                    </fieldset>

                    <fieldset class="name">
                        <div class="body-title mb-10">Status</div>
                        <div class="select mb-10">
                            <select name="status">
                                <option value="ACTIVE" @selected(old('status', $product->status) === 'ACTIVE')>Active</option>
                                <option value="INACTIVE" @selected(old('status', $product->status) === 'INACTIVE')>Inactive</option>
                            </select>
                        </div>
                        @error('status') <div class="text-danger text-tiny">{{ $message }}</div> @enderror
                    </fieldset>

                    <div class="cols gap10">
                        <button class="tf-button w-full" type="submit">Update product</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(function() {
            $('#myFile').on('change', function() {
                const file = this.files[0];
                if (file) {
                    $('#imgpreview img').attr('src', URL.createObjectURL(file));
                    $('#imgpreview').show();
                }
            });
        });
    </script>
@endpush