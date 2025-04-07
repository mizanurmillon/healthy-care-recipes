@extends('backend.app')
@section('title', 'Recipe Library | Library')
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
                    <li class="breadcrumb-item text-muted"> Library </li>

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
                        <h4>Add Library</h4>
                    </div>
                    <div class="profile-info">
                        <div class="card card-body mt-4">
                            <form method="post" action="{{ route('recipe.library.update', $library->id ?? '') }}" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')
                                <div class="mt-3">
                                    <label class="form-label" for="diet_name">Library Name</label>
                                    <input type="text" id="diet_name" name="diet_name"
                                        value="{{ old('diet_name') ?? ($library->diet_name ?? '') }}" class="form-control"
                                        placeholder="diet_name">
                                    @error('diet_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
        
                                <div class="mt-3">
                                    <label class="form-label" for="image">Library Image</label>
                                    <input
                                        data-default-file="{{ isset($library->image) ? asset($library->image) : '' }}"
                                        type="file" class="dropify form-control" id="image" name="image">
                                    @error('image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
        
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
        
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
