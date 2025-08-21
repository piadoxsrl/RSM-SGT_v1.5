@extends('theme.appdash')
    @section('titulo')
        Usuarios
    @endsection

@section('contenido')
<!-- ============================================================== -->
        <!-- Container fluid  -->
        <!-- ============================================================== -->
        <div class="container-fluid">
            <!-- ============================================================== -->
            <!-- Bread crumb and right sidebar toggle -->
            <!-- ============================================================== -->
            <div class="row page-titles">
                <div class="col-md-5 align-self-center">
                    <h2 class="font-bold text-info">@yield("titulo")</h2>
                </div>
                <div class="col-md-7 align-self-center text-end">
                    <div class="d-flex justify-content-end align-items-center">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                            <li class="breadcrumb-item active">@yield("titulo")</li>
                        </ol>
                        <a href='javascript:history.back()'>
                            <button type="button" class="text-white btn btn-info d-none d-lg-block m-l-15" data-toggle="tooltip" data-placement="top" title="Volver atrás"><i
                                    class="mdi mdi-sync mdi-12px"></i>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        @hasPermission('users.view')
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                            </div>
                            <div class="card-header">
                                <strong>Información Usuarios activos del Sistema.</strong>
                            </div>
                            <div class="card-body">
                                <table id="zero_config" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase">Email </th>
                                            <th class="text-uppercase">Role </th>
                                            <th class="text-uppercase">Empresa </th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($usuarios->count() > 0)
                                            @foreach($usuarios as $user)
                                                <tr>

                                                    <td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>
                                                        @if ($user->idrol == 1) <span class="badge bg-dark rounded-pill">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 2) <span class="badge bg-info rounded-pill">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 3) <span class="badge bg-success rounded-pill">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 4) <span class="badge bg-danger rounded-pill">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 5) <span class="badge bg-secondary rounded-pill" style="color: black;">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 6) <span class="badge bg-primary rounded-pill">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 7) <span class="badge bg-light rounded-pill" style="color: black;">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 8) <span class="badge bg-warning rounded-pill" style="color: black;">{{$user->nombre}}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{$user->razonemp}}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de usuarios</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Información Usuarios no activos del Sistema.</strong>
                            </div>
                            <div class="card-body">


                                <table id="zero_confige" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>

                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase">Email </th>
                                            <th class="text-uppercase">Role </th>
                                            <th class="text-uppercase">Empresa </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if ($usuariosr->count() > 0)
                                            @foreach($usuariosr as $user)
                                                <tr>

                                                    <td>{{$user->name}}</td>
                                                    <td>{{$user->email}}</td>
                                                    <td>@if ($user->idrol == 0) <span class="label label-success">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 1) <span class="label label-info">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 2) <span class="label label-inverse">{{$user->nombre}}</span>
                                                        @elseif ($user->idrol == 3) <span class="label label-danger">{{$user->nombre}}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{$user->razonemp}}</td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="7" style="text-align: center;"><small>No hay datos de usuarios</small></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endhasPermission
    </div>
@endsection
