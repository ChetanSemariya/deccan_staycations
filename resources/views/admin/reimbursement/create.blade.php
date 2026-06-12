@extends('admin.layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{ $common['title'] }}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">{{ $common['title'] }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title nofloat"> <span>{{ $common['heading_title']}} </span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reimbursement.store') }}" name="service" id="validate-form" 
                            method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3 {{ $errors->has('title') ? 'has-danger' : '' }}">
                                        <label class="col-form-label">Title*</label>
                                        <input
                                            class="form-control {{ $errors->has('title') ? 'form-control-danger' : '' }}"
                                            name="title" type="text"
                                            value="{{ old('title') }}" placeholder="Enter Service">      
                                        @error('title')
                                            <div class="col-form-alert-label">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group mb-3 {{ $errors->has('description') ? 'has-danger' : '' }}">
                                        <label class="col-form-label">Description*</label>
                                        <textarea
                                        class="form-control summernote {{ $errors->has('description') ? 'form-control-danger' : ''}}"
                                        name="description" type="message"
                                            placeholder="{{ trans('messages.Enter Description')}}">{{ old('description') }}</textarea>  
                                        @error('description')
                                            <div class="col-form-alert-label">
                                            {{$message}}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer"> <button type="submit" value="submit" class="btn btn-primary">{{$common['button']}}</button> </div>
                            </form>
                            {{--<form action="{{ route('reimbursement.store') }}" name="service" id="validate-formmm" 
                                method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label for="title">Title*</label>
                                    <input type="text" name="title" id="title" value="{{ old('title')}}" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label for="description">Description*</label>
                                    <textarea name="description" id="descriptionn" class="form-control summernote"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>--}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@push('script')
<script>
    $(document).ready(function () {
        initFormValidation("#validate-form", "#main");
        // $.validator.addMethod("lettersOnly", function (value, element) {
        //     return this.optional(element) || /^[a-zA-Z\s]+$/.test(value);
        // }, "Only letters are allowed");
        
        // $("#validate-form").validate({
        //     ignore: ".note-editor *",
        //     rules: {
        //         title: {
        //             required: true,
        //             minlength: 3,
        //             lettersOnly: true
        //         },
        //         description: {
        //             required: true,
        //         }
        //     },
        //     messages: {
        //         title: {
        //             required: "Title is required",
        //             minlength: "Title must be at least 3 characters long",
        //             lettersOnly: "Title can only contain letters"
        //         },
        //         description: {
        //             required: "Description is required",
        //             minlength: "Description must be at least 10 characters long"
        //         }
        //     },
        //     errorElement: "div",
        //     errorPlacement: function (error, element) {
        //         error.addClass("invalid-feedback");
        //         element.closest(".form-group").append(error);
        //     },
        //     highlight: function (element) {
        //         $(element).addClass("is-invalid");
        //     },
        //     unhighlight: function (element) {
        //         $(element).removeClass("is-invalid");
        //     }
        // });
    
        // // Prevent form submission if validation fails
        // $("#main").submit(function (event) {
        //     if (!$(this).valid()) {
        //         event.preventDefault();
        //     }
        // });
    });

</script>
@endpush
@endsection

