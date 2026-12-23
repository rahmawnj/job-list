@extends('dashboard._layout.main')

@section('container')

    <!-- BEGIN breadcrumb -->
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
        <li class="breadcrumb-item active">{{$title}}</li>
    </ol>
    <!-- END breadcrumb -->
    <!-- BEGIN page-header -->
    <h1 class="page-header">{{$title}}</h1>
    <!-- END page-header -->

    <div class="row">
        <div class="col-xl-12">
            <div class="panel panel-inverse">
                <!-- BEGIN panel-heading -->
                <div class="panel-heading">
                    <h4 class="panel-title">{{$title}}</h4>
                    <div class="panel-heading-btn">
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-default" data-toggle="panel-expand"><i class="fa fa-expand"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-success" data-toggle="panel-reload"><i class="fa fa-redo"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-warning" data-toggle="panel-collapse"><i class="fa fa-minus"></i></a>
                        <a href="javascript:;" class="btn btn-xs btn-icon btn-danger" data-toggle="panel-remove"><i class="fa fa-times"></i></a>
                        <a href="/dashboard/users/create" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i></a>
                    </div>
                </div>
                <!-- END panel-heading -->

                @if (session()->has('success'))
                    <div class="flash-data-success" data-flashdatasuccess="{{session('success')}}"></div>
                @endif
                @if (session()->has('error'))
                    <div class="flash-data-error" data-flashdataerror="{{session('error')}}"></div>
                @endif
                @if (session()->has('warning'))
                    <div class="flash-data-warning" data-flashdatawarning="{{session('warning')}}"></div>
                @endif

                <!-- BEGIN panel-body -->
                <div class="panel-body">
                    <div class="table-responsive">
                        <table style="width: 100%;" id="data-table-buttons" class="table table-striped table-bordered align-middle">
                            <thead>
                                <tr>
                                    <th class="text-nowrap" style="width: 60px;">No</th>
                                    <th class="text-nowrap" style="width: 90px;">Photo</th>
                                    <th>Name</th>
                                    <th class="text-nowrap">Email</th>
                                    <th class="text-nowrap" style="width: 150px;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="fw-bold text-inverse">{{$loop->iteration}}</td>
                                        <td>
                                            <figure class="m-auto d-flex justify-content-center rounded" style="width:50px; overflow:hidden;">
                                                @if ($user->image)
                                                    <img class="h-50px my-n1 mx-n1" src="{{asset('storage/' . $user->image)}}" alt="Foto {{$user->name}}">
                                                @else
                                                    <img class="h-50px my-n1 mx-n1" src="{{asset('img/default-user.png')}}" alt="Foto default">
                                                @endif
                                            </figure>
                                        </td>
                                        <td>{{$user->name}}</td>
                                        <td>{{$user->email}}</td>
                                        <td class="text-nowrap">
                                            <a class="btn btn-warning" href="/dashboard/users/{{$user->id}}/edit" aria-label="Edit {{$user->name}}"><i class="fa fa-edit"></i></a>
                                            <a class="btn btn-info" href="/dashboard/users/{{$user->id}}" aria-label="Detail {{$user->name}}"><i class="fa fa-eye"></i></a>
                                            <form class="d-inline" action="/dashboard/users/{{$user->id}}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                                @method('delete')
                                                @csrf
                                                <button class="btn btn-danger" type="submit" aria-label="Hapus {{$user->name}}"><i class="fa fa-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- END panel-body -->
            </div>
        </div>
    </div>
@endsection
