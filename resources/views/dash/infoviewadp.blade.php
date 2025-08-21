@extends('theme.appdash')
    @section('titulo')
        Ver Informe
    @endsection
    @inject('carbon', 'Carbon\Carbon')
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
                    <h6 class="font-bold text-info">{{ $nom_cliente }}</h6>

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

            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                 Debe escoger un Período para el Informe
                            </div>
                            <div class="card-body">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">

                                    </div>
                                    <div class="panel-body">


                                    @if (!session()->has('fechainfo'))
                                        <div class="form-group row">
                                            <div class="col-3"></div>
                                            <div class="col-4">
                                                <form method="POST" action="/periodoinfo">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label" for="datepicker">Escoja un Período</label>
                                                        <input autocomplete="off" type="text" class="form-control" name="periodo" id="periodo" required>
                                                    </div>
                                                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                                </form>
                                            </div>
                                        </div>
                                        @if (session()->has('message'))
                                            <div class="text-center alert alert-success">{{ session('message') }}</div>
                                        @endif
                                        @if (session()->has('messaged'))
                                            <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                        @endif
                                    @else

                                    @endif


                                    </div>

                                </div>

                            </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


@endsection
