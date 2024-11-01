@extends('theme.appdash')
@section('titulo')
    Logs de Sistema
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
                    </div>
                </div>
            </div>
        </div>
         <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="container mt-5">
            <!--LOGS-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Resumen de Logs del Sistema online.</strong>
                            <a href="{{ route('downloadlog') }}"><button class="mdi mdi-content-save mdi-18px btn-success" style="float: right;" data-toggle="tooltip" data-placement="top" title="Download Log de Sistema" > </button></a></br>
                        </div>
                        <div class="card-body">
                            @if(count($logs) > 0)
                                <pre>{{ implode('', $logs) }}</pre>
                            @else
                                <p>No hay logs para mostrar.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

@endsection
