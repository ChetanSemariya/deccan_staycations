@extends('admin.layouts.master')
@section('content')
<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>{{$common['title']}}</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ url('admin/dashboard')}}">Home</a></li>
                        <li class="breadcrumb-item active">{{$common['title']}}</li>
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
                            @if(Session::has('success_message'))
                            <div class="alert alert-success alert-dismissible fade show" id="validation-alert" role="alert">
                                <strong>Success:</strong> {{ Session::get('success_message')}}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            @endif
                            <h3 class="card-title nofloat"> <span>{{$common['title']}}</span>
                                {{--<span> 
                                    <a href="{{ route('category.create')}}"> <button type="button"
                                        class="btn btn-block btn-primary"><i
                                            class="fa-solid fa-plus"></i>&nbsp;&nbsp; Add Users</button>
                                    </a>
                                </span>--}}
                            </h3>
                        </div>
                        <div class="card-body">
                            <table id="categories" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th class="text-center">{{ trans('messages.action')}}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $key => $value)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td> 
                                           <img src="{{ $value->image ? asset($value->image) : asset('storage/default_user.png') }}" class="tbl-img-css rounded-circle" width="60px" height="60px" style="border-radius: 50%;">
                                        </td>
                                        <td>{{ $value->name }} </td>
                                        <td>{{ $value->email }} </td>
                                        <td>
                                            @if($value['status'] == 1)
                                            <a class="updateProfessionalStatus" id="doctor-{{ $value['id']}}" doctor_id="{{ $value['id'] }}" href="javascript:;void(0)" style='color:#3f6ed3'><i class="fas fa-toggle-on" status="Active"></i>
                                            </a>
                                            @else
                                            <a class="updateProfessionalStatus" id="doctor-{{ $value['id']}}" doctor_id="{{ $value['id']}}" style="color:gray" href="javascript:;void(0)"><i class="fas fa-toggle-off" status="Inactive"></i>
                                            </a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('user.show', encrypt($value['id'])) }}"> <i
                                                    class="fa-solid fa-eye"></i> </a>
                                            {{--<a href="{{ route('user.edit', encrypt($value['id'])) }}"> <i
                                                    class="fa-solid fa-pencil"></i></a>
                                            <a href="{{ route('user.edit', encrypt($value['id'])) }}"> <i
                                              class="fa-solid fa-pencil"></i>
                                            </a>--}}
                                            <a href="javascript:void(0)" record="user/delete"
                                                record_id="{{ encrypt($value['id']) }}" class="confirmDelete" name="User"
                                                title="Delete User"> <i class="fa-solid fa-trash"></i> 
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
    </section>
</div>
@endsection
