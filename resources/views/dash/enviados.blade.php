@extends('theme.appdash')
    @section('titulo')
        Mensajes - Enviados
    @endsection

@section('contenido')
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield("titulo")</h4>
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
        <!-- ============================================================== -->
        <!-- End Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row">
                        <div class="col-lg-3 col-md-4">
                            <div class="card-body inbox-panel"><a href="/redactar" class="p-10 text-white btn btn-danger m-b-20 w-100 waves-effect waves-light">Redactar</a>
                                <ul class="list-group list-group-full">
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/mailadm" class="d-flex no-block align-items-center"><i class="mdi mdi-gmail fs-4 me-2 d-flex align-items-center"></i> Bandeja Entrada </a>
                                        <!--Mensajes nuevos -->
                                        @if ($banentcount > 0)
                                            <span class="badge bg-success ms-auto">{{ $banentcount }}</span></li>
                                        @else
                                        @endif
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/destacados" class="d-flex no-block align-items-center"> <i class="mdi mdi-star fs-4 me-2 d-flex justify-content-center"></i> Destacados </a>
                                    </li>
                                    <li class="list-group-item d-flex no-block align-items-center active">
                                        <a href="/enviados" class="d-flex no-block align-items-center"> <i class="mdi mdi-file-document-box fs-4 me-2 d-flex align-items-center"></i> Enviados </a>
                                    </li>
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/basura" class="d-flex no-block align-items-center"> <i class="fs-4 me-2 d-flex align-items-center mdi mdi-delete"></i> Basura </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-9 col-md-8 bg-light border-start">
                            <!--MENU SUPERIOR -->
                            <div class="card-body">
                                <div class="card-body">
                                    <a href="/mailadm"><button type="button " class="btn btn-secondary m-r-10 m-b-10"><i class="mdi mdi-reload font-18"></i></button></a>
                                </div>
                            </div>
                            @if (session()->has('messages'))
                                    <div class="text-center alert alert-success">{{ session('messages') }}</div>
                                @endif
                                @if (session()->has('messaged'))
                                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                @endif
                            <!--MENSAJES -->
                            <div class="card-body p-t-0">
                                <div class="shadow-none card b-all">
                                    <div class="inbox-center table-responsive">
                                        <table class="table table-hover no-wrap">
                                            <tbody>
                                                @foreach($bentmensajes as $bentmensaje)
                                                        <tr>
                                                        <!--checkbox-->
                                                        <td style="width:40px">
                                                            <div class="form-check mr-sm-2">
                                                                <input type="checkbox" class="form-check-input" id="checkbox0" value="check">
                                                                <label class="form-check-label" for="checkbox0"></label>
                                                            </div>
                                                        </td>
                                                        <td style="width:40px" class="hidden-xs-down"><i class="far fa-star"></i></td>
                                                        <td class="hidden-xs-down">{{ $bentmensaje->nombre }}</td>
                                                        <td class="max-texts">
                                                            <a href="/leermensaje/{{ $bentmensaje->id }}" />
                                                            {{ $bentmensaje->subject }}
                                                        </td>
                                                        <td class="text-end"> {{ $bentmensaje->fecha_env }} </td>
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
        <!-- ============================================================== -->
        <!-- End PAge Content -->
        <!-- ============================================================== -->

    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
</div>
@endsection
