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
                            <form method="post" action="{{ route('recipe.update', $recipe->id ?? '') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mt-3">
                                    <label class="form-label" for="recipe_name">Recipe Name</label>
                                    <input type="text" id="recipe_name" name="recipe_name"
                                        value="{{ $recipe->recipe_name }}" class="form-control"
                                        placeholder="enter recipe name">
                                    @error('recipe_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="mt-3">
                                    <label class="form-label" for="recipe_image">Recipe Image</label>
                                    <input
                                        type="file" class="dropify form-control" id="recipe_image"
                                        data-default-file="{{ isset($recipe->recipe_image) ? asset($recipe->recipe_image) : '' }}" 
                                        name="recipe_image">
                                    @error('recipe_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
        
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
