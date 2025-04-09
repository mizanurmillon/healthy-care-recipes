@extends('backend.app')
@section('title', 'Recipe Library | Recipes')
@section('content')
    <!--begin::Toolbar-->
    <div class="toolbar" id="kt_toolbar">
        <div class=" container-fluid  d-flex flex-stack flex-wrap flex-sm-nowrap">
            <!--begin::Info-->
            <div class="d-flex flex-column align-items-start justify-content-center flex-wrap me-2">
                <!--begin::Title-->
                <h1 class="text-dark fw-bold my-1 fs-2">
                    Recipe Library <small class="text-muted fs-6 fw-normal ms-1"></small>
                </h1>
                <!--end::Title-->

                <!--begin::Breadcrumb-->
                <ul class="breadcrumb fw-semibold fs-base my-1">
                    <li class="breadcrumb-item text-muted">
                        <a href="{{ route('admin.dashboard') }}" class="text-muted text-hover-primary">
                            Home </a>
                    </li>

                    <li class="breadcrumb-item text-muted"> Recipe Library </li>
                    <li class="breadcrumb-item text-muted"> Recipes </li>

                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Info-->
        </div>
    </div>
    <!--end::Toolbar-->

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card-style settings-card-1 mb-30">
                    <div class="title mb-30 d-flex justify-content-between align-items-center">
                        <h4>Add Recipe</h4>
                    </div>
                    <div class="profile-info">
                        <div class="card card-body mt-4">
                            <form method="post" action="{{ route('recipe.update', $recipe->id) }}"
                                enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mt-3">
                                    <label class="form-label" for="recipe_name">Recipe Name</label>
                                    <input type="text" id="recipe_name" name="recipe_name" class="form-control"
                                        value="{{ old('recipe_name', $recipe->recipe_name) }}"
                                        placeholder="Enter recipe name">
                                    @error('recipe_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="recipe_image">Recipe Image</label>
                                    <input type="file" class="dropify form-control"
                                        data-default-file="{{ isset($recipe->recipe_image) ? asset($recipe->recipe_image) : '' }}"
                                        id="recipe_image" name="recipe_image">
                                    @error('recipe_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="recipe_video">Recipe Video</label>
                                    <input type="file" class="form-control" id="recipe_video" name="recipe_video">
                                    @if ($recipe->recipe_video)
                                        <video width="200" controls>
                                            <source src="{{ asset($recipe->recipe_video) }}" type="video/mp4">
                                        </video>
                                    @endif
                                    @error('recipe_video')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Category Dropdown -->
                                <div class="mt-3">
                                    <label class="form-label" for="category_id">Category</label>
                                    <select name="category_id" id="category_id" class="form-control">
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $recipe->category_id == $category->id ? 'selected' : '' }}>
                                                {{ $category->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Recipe Library -->
                                <div class="mt-3">
                                    <label class="form-label" for="recipe_library_id">Recipe Library</label>
                                    <select name="recipe_library_id" id="recipe_library_id" class="form-control">
                                        @foreach ($libraries as $library)
                                            <option value="{{ $library->id }}"
                                                {{ $library->id == $recipe->recipe_library_id ? 'selected' : '' }}>
                                                {{ $library->diet_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('recipe_library_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Recipe Tags (Repeatable Input) -->
                                <div class="mt-3">
                                    <label class="form-label">Recipe Tags</label>
                                    <div id="tags-wrapper">
                                        @foreach ($recipe->tags as $tag)
                                            <div class="input-group mb-2">
                                                <input type="text" name="tags[]" class="form-control"
                                                    value="{{ old('tags[]', $tag->tag_name) }}" placeholder="Enter tag">
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="removeTag(this)">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mt-2" onclick="addTag()">Add
                                        Another Tag</button>
                                    @error('tags')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Age Group -->
                                <div class="mt-3">
                                    <label class="form-label" for="age_group">Age Group</label>
                                    <select id="age_group" name="age_group" class="form-control">
                                        <option value="teen" {{ $recipe->age_group == 'teen' ? 'selected' : '' }}>Teen (13-19 years)
                                        </option>
                                        <option value="adult" {{ $recipe->age_group == 'adult' ? 'selected' : '' }}>Adult (20-39 years)
                                        </option>
                                        <option value="middle" {{ $recipe->age_group == 'middle' ? 'selected' : '' }}>Middle adulthood (40-59 years)
                                        </option>
                                        <option value="senior" {{ $recipe->age_group == 'senior' ? 'selected' : '' }}>Senior Adult (60+)
                                        </option>
                                    </select>
                                    @error('age_group')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="serving_number">Serving Number</label>
                                    <input type="number" id="serving_number" name="serving_number" class="form-control"
                                        value="{{ old('serving_number', $recipe->serving_number) }}" min="1"
                                        placeholder="e.g., 4">
                                    @error('serving_number')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="preparation_time">Preparation Time (minutes)</label>
                                    <input type="number" id="preparation_time" name="preparation_time"
                                        class="form-control"
                                        value="{{ old('preparation_time', $recipe->preparation_time) }}" min="1">
                                    @error('preparation_time')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="cooking_time">Cooking Time (minutes)</label>
                                    <input type="number" id="cooking_time" name="cooking_time" class="form-control"
                                        value="{{ old('cooking_time', $recipe->cooking_time) }}" min="1">
                                    @error('cooking_time')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Ingredients (Repeatable Input) -->
                                <div class="mt-3">
                                    <label class="form-label">Ingredients</label>
                                    <div id="ingredients-wrapper">
                                        @foreach ($recipe->ingredients as $ingredient)
                                            <div class="input-group mb-2">
                                                <input type="text" name="ingredients[]" class="form-control"
                                                    value="{{ old('ingredients[]', $ingredient->ingredient_name) }}"
                                                    placeholder="e.g., 1 cup of rice">
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="removeIngredient(this)">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mt-2"
                                        onclick="addIngredient()">Add Another Ingredient</button>
                                    @error('ingredients')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Instruction Steps (Repeatable Input) -->
                                <div class="mt-3">
                                    <label class="form-label">Instruction Steps</label>
                                    <div id="instructions-wrapper">
                                        @foreach ($recipe->instructions as $instruction)
                                            <div class="input-group mb-2">
                                                <input type="text" name="instructions[]" class="form-control"
                                                    value="{{ old('instructions[]', $instruction->step) }}"
                                                    placeholder="e.g., Boil the water">
                                                <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="removeInstruction(this)">X</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-secondary mt-2"
                                        onclick="addInstruction()">Add Another Step</button>
                                    @error('instructions')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="nutrition_info">Nutrition Info</label>
                                    <textarea name="nutrition_info" id="nutrition_info" rows="4" class="form-control"
                                        placeholder="Enter nutritional details here...">{{ old('nutrition_info', $recipe->nutrition_info) }}</textarea>
                                    @error('nutrition_info')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="resource_link">Recipe Resource Link</label>
                                    <input type="url" id="resource_link" name="resource_link" class="form-control"
                                        value="{{ old('resource_link', $recipe->resource_link) }}"
                                        placeholder="https://example.com/resource">
                                    @error('resource_link')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Update Recipe</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function addTag() {
            let wrapper = document.getElementById('tags-wrapper');
            let inputWrapper = document.createElement('div');
            inputWrapper.className = 'input-group mb-2';

            // Create the input field
            let input = document.createElement('input');
            input.type = 'text';
            input.name = 'tags[]';
            input.className = 'form-control';
            input.placeholder = 'Enter tag';

            // Create the remove button
            let removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm';
            removeBtn.textContent = 'X';
            removeBtn.onclick = function() {
                wrapper.removeChild(inputWrapper);
            };

            inputWrapper.appendChild(input);
            inputWrapper.appendChild(removeBtn);
            wrapper.appendChild(inputWrapper);
        }

        // Function to add new ingredients
        function addIngredient() {
            let wrapper = document.getElementById('ingredients-wrapper');
            let inputWrapper = document.createElement('div');
            inputWrapper.className = 'input-group mb-2';

            // Create the input field
            let input = document.createElement('input');
            input.type = 'text';
            input.name = 'ingredients[]';
            input.className = 'form-control';
            input.placeholder = 'e.g., 1 cup of rice';

            // Create the remove button
            let removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm';
            removeBtn.textContent = 'X';
            removeBtn.onclick = function() {
                wrapper.removeChild(inputWrapper);
            };

            inputWrapper.appendChild(input);
            inputWrapper.appendChild(removeBtn);
            wrapper.appendChild(inputWrapper);
        }

        // Function to add new instructions
        function addInstruction() {
            let wrapper = document.getElementById('instructions-wrapper');
            let inputWrapper = document.createElement('div');
            inputWrapper.className = 'input-group mb-2';

            // Create the input field
            let input = document.createElement('input');
            input.type = 'text';
            input.name = 'instructions[]';
            input.className = 'form-control';
            input.placeholder = 'e.g., Boil the water';

            // Create the remove button
            let removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-danger btn-sm';
            removeBtn.textContent = 'X';
            removeBtn.onclick = function() {
                wrapper.removeChild(inputWrapper);
            };

            inputWrapper.appendChild(input);
            inputWrapper.appendChild(removeBtn);
            wrapper.appendChild(inputWrapper);
        }

        // Function to remove tags
        function removeTag(button) {
            let wrapper = document.getElementById('tags-wrapper');
            wrapper.removeChild(button.parentElement);
        }

        // Function to remove ingredients
        function removeIngredient(button) {
            let wrapper = document.getElementById('ingredients-wrapper');
            wrapper.removeChild(button.parentElement);
        }

        // Function to remove instructions
        function removeInstruction(button) {
            let wrapper = document.getElementById('instructions-wrapper');
            wrapper.removeChild(button.parentElement);
        }
    </script>
    <script>
        ClassicEditor
            .create(document.querySelector('#nutrition_info'))
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
