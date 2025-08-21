@extends('theme.appdash')
    @section('titulo')
        Nuevo Informe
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
        <div class="container mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <strong>Debe seleccionar las Imágenes del Informe.</strong>
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="col-3"></div>
                            @empty ($imagenes)
                                <h1 class="" ></h1>
                            @else
                                <div class="card-header">
                                    Imágenes subidas
                                </div>

                            @endempty

                            @foreach ($imagenes as $imagen)
                                @php
                                    $nombre = substr($imagen,14)
                                @endphp
                                <div class="card-header">
                                    <div class="alert alert-info row" role="alert">
                                        <div class="col-md-1"></div>
                                        <h3 class="col-md-9">{{$nombre}}</h3>
                                        <a href="/deleteimg/{{$nombre}}" class="mt-1 mdi mdi-close col-md-1 mdi-18px"></a>
                                    </div>
                                </div>
                            @endforeach

                            <div class="card ">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <div class="col-2"></div>
                                        <div class="col-6">
                                                <form id="forma" action="/storeimage" method="POST" enctype="multipart/form-data">
                                                    @csrf
                                                    <div class="mb-3">
                                                        <label class="form-label" for="">Subir Imagen</label>
                                                        <input type="file" name="foto" id="foto" class="form-control @error('foto') is-invalid @enderror">
                                                    </div>
                                                </form>
                                                <div class="mx-auto mt-2" style="width: 200px">
                                                <form method="POST" action="/generarinfo">
                                                    @csrf
                                                    <button type="submit" class="btn btn-secondary">Generar informe</button>
                                                </form>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mt-5">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        Informes generados en el Período
                    </div>
                    <div class="card-body">
                        <div class="form-group row">
                            <div class="card ">
                                <div class="card-body">
                                    <div class="form-group row">
                                        <table id="zero_confige" class="table table-striped table-bordered">
                                            <thead>
                                                <tr>
                                                    <td>FECHA CREACION</td>
                                                    <td>NOMBRE</td>
                                                    <td>ACCIONES</td>
                                                </tr>
                                            </thead>
                                            <tbody>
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


<script>
    document.getElementById("foto").onchange = function() {
        document.getElementById("forma").submit();
    };
</script>
@endsection
