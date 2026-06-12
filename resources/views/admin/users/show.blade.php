@extends('admin.layouts.master')
@section('content')
<style>
   .nav-tabs {
   border-bottom: none;
   margin-bottom: 5px;
   }
   .nav-tabs li{
   margin-right: 5px;
   }
   .nav-tabs li a {
   padding: 8px 15px;
   border: 1px solid #dfdfdf;
   display: block;
   background: #fff;
   border-radius: 5px;
   color: #222;
   }
   .nav-tabs li.active a{
   background: #13a6e9 !important;
   color: #fff !important;
   }
   .nav-tabs .active {
    background: #13a6e9 !important;
    color: #fff;
    border-radius:5px;
}
</style>
<div class="content-wrapper">
   <section class="content-header">
      <div class="container-fluid">
         <div class="row mb-2">
            <div class="col-sm-6">
               <h1></h1>
            </div>
            <div class="col-sm-6">
               <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item active"></li>
               </ol>
            </div>
         </div>
      </div>
   </section>
   <section class="content">
      <div class="container-fluid">
         <div class="row">
            <div class="col-md-12">
               @csrf
               @if(Session::has('success_message'))
                <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                    <strong>Success:</strong> {{ Session::get('success_message')}}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                @endif
               @if (count($errors) > 0)
               <div class="alert alert-danger">
                  <ul>
                     @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                     @endforeach
                  </ul>
               </div>
               @endif
                <ul class="nav nav-tabs">
                    <li class=""><a data-toggle="tab" href="#basic_detail" class="active">Basic detail</a></li>
                    <li><a data-toggle="tab" href="#recipe_tool">Recipe Tool</a></li>
                    <li><a data-toggle="tab" href="#recipe_ingredients">Recipe Ingredients</a></li>
                    <li><a data-toggle="tab" href="#recipe_steps">Recipe Steps</a></li>
                </ul>
                <div class="tab-content">
                    <div id="basic_detail" class="tab-pane in active">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="name">Name</label>
                                            <h6>{{ $users?->name ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    {{--<div class="col-md-4">
                                        <div class="form-group">
                                            <label for="company_name">Recipe Added By</label>
                                            <h6> 
                                            @if($recipes->role === 'parent')
                                                {{ $recipes->recipeAddedByParent->first_name .' '. $recipes->recipeAddedByParent->last_name?? '-' }}
                                            @elseif($recipes->role === 'kid')
                                                {{ $recipes->recipeAddedByChild->name ?? '-' }}
                                            @else
                                               -
                                            @endif
                                            </h6>
                                        </div>
                                    </div>--}}
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <h6> {{ $users?->email ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type">Type</label>
                                            <h6> {{ $users?->type ?? '-' }}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="country_code">Country Code</label>
                                            <h6>{{ $users?->country_code ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="phone">Phone Number</label>
                                            <h6> {{ $users?->mobile_number ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="description">Description</label>
                                            <h6> {{ $users?->description ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <h6> {{ $users?->address ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="latitude">Latitude</label>
                                            <h6> {{ $users->lat ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="longitude">Longitude</label>
                                            <h6> {{ $users->lng ?? '-'}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type">Image</label>
                                            <img src="{{ $users->image ? asset($users->image) : asset('storage/default_user.png')}}" width="50%" height="10%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{--<div id="recipe_tool" class="tab-pane">
                        <div class="card">
                            <div class="card-body">
                            <table id="surveys" class="table table-bordered">
                                <tr>
                                    <th><label for="id">S.No</label></th>
                                    <th><label for="image">Image</label></th>
                                    <th><label for="name">Name</label></th>
                                </tr>
                                @foreach($recipes->recipe_tools as $key=> $value)
                                <tr>
                                    <td>{{ ++$key }}</td>
                                    <td><img src="{{ asset($value->tool_image)}}" width="50px" height="50px"></td>
                                    <td>
                                        <span> {{ $value->tool_name ?? '-'}}</span>
                                    </td>
                                </tr>
                                @endforeach
                            </table>
                            </div>
                        </div>
                    </div>
                    <div id="recipe_ingredients" class="tab-pane">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                      <table id="surveys" class="table table-bordered">
                                        <tr>
                                            <th><label for="id">S.No</label></th>
                                            <th><label for="name">Name</label></th>
                                        </tr>
                                        @foreach($recipes->recipeIngredient as $key=> $recipeIng)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>
                                                <span> {{ $recipeIng->name ?? '-'}}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="recipe_steps" class="tab-pane">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                      <table id="surveys" class="table table-bordered">
                                        <tr>
                                            <th><label for="id">S.No</label></th>
                                            <th><label for="name">Name</label></th>
                                        </tr>
                                        @foreach($recipes->recipeSteps as $key=> $recipeStep)
                                        <tr>
                                            <td>{{ ++$key }}</td>
                                            <td>
                                                <span> {{ $recipeStep->name ?? '-'}}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>--}}
                </div>
            </div>
         </div>
      </div>
   </section>
</div>
@endsection
