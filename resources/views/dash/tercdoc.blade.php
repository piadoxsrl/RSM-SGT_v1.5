@extends('theme.appdash')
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
                            <strong>Listado de Tipos de Documentos establecidos para el Control de Documentos.</strong>
                        </div>
                        <div class="card-body">
                            @if (session()->has('messagecont'))
                                <div class="text-center alert alert-success">{{ session('messagecont') }}</div>
                            @endif
                            @if (session()->has('messagedcont'))
                                <div class="text-center alert alert-danger">{{ session('messagedcont') }}</div>
                            @endif
                            <form class="form-horizontal"  method="POST" action="/storeformdocument">
                                @foreach ($errors->all() as $error)
                                            <p class="alert alert-danger">{{ $error }}</p><br>
                                @endforeach
                                    {!! csrf_field() !!}
                                    <input type="hidden" id="mes" name="mes" value="{{ $mes }}">
                                    <input type="hidden" id="anio" name="anio" value="{{ $anio }}">
                                    <input type="hidden" id="id_cli" name="id_cli" value="{{ $id_cli }}">
                                    <input type="hidden" id="id_ter" name="id_ter" value="{{ $id_ter }}">


                                    <div class="card-body">
                                        <table id="zero_confige" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>

                                                    <th class="text-uppercase">Tipo </th>

                                                    <th class="text-uppercase">Notas </th>


                                                </tr>
                                            </thead>
                                            <tbody>

                                                    @foreach($documentos as $documento)
                                                        <tr>
                                                            <input type="hidden" id="id_documento[]" name="id_documento[]" value="{{ $documento->id_documento }}">
                                                            <input type="hidden" id="id_tipo_doc[]" name="id_tipo_doc[]" value="{{ $documento->id_tipo_doc }}">
                                                            <td>{{$documento->tipo_documento}}</td>

                                                            <td>
                                                                <input class="form-control" name="comentario[]" id="comentario[]" type="text" value="{{$documento->valor}}"required autocomplete="off">
                                                            </td>
                                                        </tr>
                                                    @endforeach

                                            </tbody>
                                        </table>
                                        <div class="mb-3">
                                            <button onclick="guardardoc()"  class="text-white btn btn-success">GUARDAR</button>
                                        </div>
                                    </div>
                            </form>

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
                            <strong>Archivos por Tipos de Documentos.</strong>
                        </div>
                        <div class="card-body">
                            <div class="card-body">
                                        <table id="zero_config" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-uppercase">Tipo </th>
                                                    <th class="text-uppercase">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                                    @foreach($archivos as $archivo)
                                                        <tr>
                                                            <td>{{$archivo->tipo_documento}}</td>
                                                            <td><a href="/archivoview/{{$archivo->id_tipo_doc}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver Archivos"></button></a></td>
                                                            <!--<td><a href="/storage/{{$archivo->idarchivo}}.{{$archivo->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a></td>-->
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
