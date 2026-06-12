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
                    <li><a data-toggle="tab" href="#kids">My Kids</a></li>
                    <li><a data-toggle="tab" href="#recipes">Recipes</a></li>
                    <li><a data-toggle="tab" href="#stories">Stories</a></li>
                </ul>
                <div class="tab-content">
                    <div id="basic_detail" class="tab-pane in active">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="first_name">Name</label>
                                            <h6>{{ $parentDetail->first_name ?? '-'}} {{ $parentDetail->last_name ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="last_name">Role</label>
                                            <h6>{{ $parentDetail->role ?? '-'}}</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="last_name">Email</label>
                                            <h6>{{ $parentDetail->email ?? '-'}}</h6>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="type">Image</label>
                                            <img src="{{ asset($parentDetail->image)}}" width="50%" height="50%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="kids" class="tab-pane">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <table id="companyActivity" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No.</th>
                                                    <th>Icon</th>
                                                    <th>Parent</th>
                                                    <th>Name</th>
                                                    <th>Role</th>
                                                    <th>DOB</th>
                                                    <th>Grade</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($parentDetail->kids as $key => $kid)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td> 
                                                       <img class="tbl-img-css rounded-circle" width="60px" height="60px" style="border-radius: 50%;" src="{{ asset($kid->image) }}">
                                                    </td>
                                                    <td>
                                                        @php
                                                            $parentDetails = \App\Models\User::select('first_name', 'last_name')->where('id', $kid->parent_id)->first();
                                                        @endphp
                                                        @if($parentDetails)
                                                            {{ $parentDetails->first_name }} {{ $parentDetails->last_name }}
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>{{ $kid->name }} </td>
                                                    <td>{{ $kid->role }}</td>
                                                    <td>{{ $kid->day }} | {{ $kid->month}} | {{ $kid->year}}</td>
                                                    <td>{{ $kid->grade}}</td>
                                                    <td class="text-center">
                                                        {{--<a href="{{ url('admin/user/view/'. $category['id'])}}"> <i
                                                                class="fa-solid fa-eye"></i> </a>--}}
                                                        {{--<a href="{{ url('admin/category/edit/'. $category['id']) }}"> <i
                                                                class="fa-solid fa-pencil"></i></a>--}}
                                                        <a href="{{ route('kid.edit', encrypt($kid['id'])) }}"> <i
                                                          class="fa-solid fa-pencil"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" record="company-activities/delete"
                                                            record_id="{{ encrypt($kid['id']) }}" class="confirmDelete" name="company Activity"
                                                            title="Delete Company Activity Page"> <i class="fa-solid fa-trash"></i> 
                                                            <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="recipes" class="tab-pane">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <table id="qualification" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No.</th>
                                                    <th>Image</th>
                                                    <th>Recipe Name</th>
                                                    <th>Added By</th>
                                                    <th>Role</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($parentDetail->recipes as $key => $value)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>
                                                        <img class="tbl-img-css" width="50px" height="50px"  style="border-radius: 50%;"
                                                            src="{{ $value['banner_image'] !='' ? asset($value['banner_image']) : asset('uploads/placeholder/default_user.png')}}">
                                                    </td>
                                                    <td>{{ $value['name'] }}</td>
                                                    <td>
                                                        @if($value->role === 'parent')
                                                            {{ $value->recipeAddedByParent->first_name .' '. $value->recipeAddedByParent->last_name?? '-' }}
                                                        @elseif($value->role === 'kid')
                                                            {{ $value->recipeAddedByChild->name ?? '-' }}
                                                        @else
                                                           -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($value->role === 'parent')
                                                            {{ $value->role }}
                                                        @elseif($value->role === 'kid')
                                                            {{ $value->role }}
                                                        @else
                                                           -
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        {{--<a href="{{ route('qualification.edit', encrypt($value['id'])) }}"> <i
                                                          class="fa-solid fa-pencil"></i>
                                                        </a>--}}
                                                        <a href="{{ route('recipe.show', encrypt($value['id'])) }}"> <i
                                                          class="fa-solid fa-eye"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" record="recipe-delete"
                                                            record_id="{{ encrypt($value['id']) }}" class="confirmDelete" name="Recipe"
                                                            title="Delete recipe Page"> <i class="fa-solid fa-trash"></i> 
                                                            <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="stories" class="tab-pane">
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <table id="parent_stories" class="table table-bordered table-hover">
                                            <thead>
                                                <tr>
                                                    <th>S.No.</th>
                                                    <th>Image</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>Added By</th>
                                                    <th>Role</th>
                                                    <th class="text-center">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($parentDetail->stories as $key => $story)
                                                <tr>
                                                    <td>{{ ++$key }}</td>
                                                    <td>
                                                        <img class="tbl-img-css" width="50px" height="50px"  style="border-radius: 50%;"
                                                            src="{{ $story['image'] !='' ? asset($story['image']) : asset('uploads/placeholder/default_user.png')}}">
                                                    </td>
                                                    <td>{{ $story['title'] }}</td>
                                                    <td>{{ substr($story['description'] ?? '', 0, 60) . '...' }}</td>
                                                    <td>
                                                        @if($story->role === 'parent')
                                                            {{ $story->storyAddedByParent->first_name .' '. $story->storyAddedByParent->last_name?? '-' }}
                                                        @elseif($story->role === 'kid')
                                                            {{ $story->storyAddedByChild->name ?? '-' }}
                                                        @else
                                                           -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($story->role === 'parent')
                                                            {{ $story->role }}
                                                        @elseif($story->role === 'kid')
                                                            {{ $story->role }}
                                                        @else
                                                           -
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        {{--<a href="{{ route('qualification.edit', encrypt($story['id'])) }}"> <i
                                                          class="fa-solid fa-pencil"></i>
                                                        </a>--}}
                                                        <a href="{{ route('story.show', encrypt($story['id']))}}"> <i
                                                          class="fa-solid fa-eye"></i>
                                                        </a>
                                                        <a href="javascript:void(0)" record="story-delete"
                                                            record_id="{{ encrypt($story['id']) }}" class="confirmDelete" name="Stories"
                                                            title="Delete Story Page"> <i class="fa-solid fa-trash"></i> 
                                                            <input type="hidden" id="rootUrl" value="{{ config('app.url') }}">
                                                        </a>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         </div>
      </div>
   </section>
</div>
@endsection