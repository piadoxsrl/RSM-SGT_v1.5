@extends('theme.appdash')
    @section('titulo')
        Empleados Controlados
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
            <!--EMPRESAS CLIENTES-->
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            @hasPermission('employees.view')
                                <livewire:employee-cliente-component :client-id="$clientId"/>
                            @endhasPermission
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            $(document).ready(function(){
                $('[data-toggle="tooltip"]').tooltip();
            });
        </script>
@endsection
