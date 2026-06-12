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
                                    <a href="{{ route('reimbursement.create')}}"> <button type="button"
                                        class="btn btn-block btn-primary"><i
                                            class="fa-solid fa-plus"></i>&nbsp;&nbsp;Add More</button>
                                    </a>
                                </span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <table id="reimbursement" class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reimbursement as $key => $reimburse)
                                    <tr>
                                        <td>{{ ++$key }}</td>
                                        <td>{{ $reimburse->title ?? "-" }} </td>
                                        <td>{{ strip_tags($reimburse->description) ?? "-" }} </td>
                                        <td class="text-center">
                                            {{--<a href="{{ route('extra-services.show', encrypt($service['id'])) }}"> <i
                                                    class="fa-solid fa-eye"></i> </a>
                                            <a href="{{ route('extra-services.edit', encrypt($service['id'])) }}"> <i
                                                    class="fa-solid fa-pencil"></i></a>--}}
                                            <a href="{{ route('reimbursement.edit', encrypt($reimburse['id'])) }}"> <i
                                              class="fa-solid fa-pencil"></i>
                                            </a>
                                            <a href="javascript:void(0)" record="reimbursement/delete"
                                                record_id="{{ encrypt($reimburse['id']) }}" class="confirmDelete" name="Delete Reimbursement"
                                                title="Delete Reimbursement"> <i class="fa-solid fa-trash"></i> 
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