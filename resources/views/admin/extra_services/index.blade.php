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
                                <span> 
                                    <a href="{{ route('extra-services.create')}}"> <button type="button"
                                        class="btn btn-block btn-primary"><i
                                            class="fa-solid fa-plus"></i>&nbsp;&nbsp;Add Extra Services</button>
                                    </a>
                                </span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <table id="services" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Title</th>
                                        <th>Price</th>
                                        <th>Description</th>
                                        {{--<th>Status</th>--}}
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($extraServices as $key => $service)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $service->title ?? "-" }} </td>
                                        <td>{{ $service->price ?? "-" }} </td>
                                        <td>{{ strip_tags($service->description) ?? "-" }} </td>
                                        {{--<td>
                                            @if($service['status'] == 1)
                                            <a class="updateServiceStatus" id="service-{{ $service['id']}}" activity_id="{{ $service['id'] }}" href="javascript:;void(0)" style='color:#3f6ed3'><i class="fas fa-toggle-on" status="Active"></i>
                                            </a>
                                            @else
                                            <a class="updateServiceStatus" id="service-{{ $service['id']}}" activity_id="{{ $service['id']}}" style="color:gray" href="javascript:;void(0)"><i class="fas fa-toggle-off" status="Inactive"></i>
                                            </a>
                                            @endif
                                        </td>--}}
                                        <td class="text-center">
                                            {{--<a href="{{ route('extra-services.show', encrypt($service['id'])) }}"> <i
                                                    class="fa-solid fa-eye"></i> </a>
                                            <a href="{{ route('extra-services.edit', encrypt($service['id'])) }}"> <i
                                                    class="fa-solid fa-pencil"></i></a>--}}
                                            <a href="{{ route('extra-services.edit', encrypt($service['id'])) }}"> <i
                                              class="fa-solid fa-pencil"></i>
                                            </a>
                                            <a href="javascript:void(0)" record="extra-services/delete"
                                                record_id="{{ encrypt($service['id']) }}" class="confirmDelete" name="Extra Services"
                                                title="Delete Services"> <i class="fa-solid fa-trash"></i> 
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