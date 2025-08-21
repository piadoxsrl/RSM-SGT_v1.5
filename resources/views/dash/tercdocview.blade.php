@extends('theme.appdashblank')
    @section('titulo')
       Notificar Documentación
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
                    <h6 class="font-bold text-info">{{ $nom_ter }} - {{ $nom_cliente }}</h6>
                    @if (session()->has('fechadocum'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechadocum') }}</h6>
                    @else

                    @endif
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
                            <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                        </div>
                        <div class="card-header">
                            <strong>Archivos por Tipos de Documentos.</strong>
                        </div>
                        <div class="card-body">
                            <div class="card-body">
                                        <table id="zero_config" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>

                                                    <th class="text-uppercase">Nombre </th>
                                                    <th class="text-uppercase">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                    @foreach($archivos as $archivo)
                                                        <tr>
                                                            <td>{{$archivo->nombre_original}}</td>
                                                            <td><a href="/storage/{{$archivo->id}}.{{$archivo->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a></td>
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

@endsection
<script>
    function guardardoc() {

        //obtengo mi formulario por ID
        form = document.getElementById('empconting');
        form.submit();
    }
</script>
