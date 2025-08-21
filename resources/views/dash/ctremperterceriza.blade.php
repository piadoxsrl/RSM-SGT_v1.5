@extends('theme.appdash')
    @section('titulo')
        Control - Período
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
                    <h6 class="font-bold text-info">{{ $nombre_empresater }}</h6>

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
                            @if (!session()->has('fechater'))
                                Debe escoger un Período
                            @endif

                        </div>
                        <div class="card-body">
                            <div class="panel panel-primary">
                                <div class="panel-heading">

                                </div>
                                <div class="panel-body">
                                  @if (!session()->has('fechater'))
                                    <div class="form-group row">
                                        <div class="col-3"></div>
                                        <div class="col-4">
                                            <form method="POST" action="/periodoconter">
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
                                        @hasPermission('controls.view')
                                            <div class='form-group row'>
                                                <div class="card"><?php session()->forget('fechater');?>
                                                    <div class="card-header">
                                                        ESTADO Y COMENTARIOS PARA EL INFORME DEL MES CORRIENTE
                                                    </div>
                                                    <div class="card-body">
                                                        <div class="panel panel-primary">
                                                            <div class="panel-heading">

                                                            </div>
                                                            <div class="panel-body">
                                                            @if ($message = Session::get('success'))
                                                                <div class="alert alert-success alert-block">
                                                                    <strong>{{ $message }}</strong>
                                                                </div>
                                                            @endif
                                                                <form action="/storecomentestad" name="EstadComentForm" method="POST" class="card-body">
                                                                    @csrf
                                                                    <div class='form-group row'>
                                                                        <table style="text-align:center; width:100%;">
                                                                                <tr>
                                                                                    <td>Estado de la documentación:</td>
                                                                                    <td>
                                                                                        @foreach($tercerempleados as $tercerempleado)
                                                                                            <input type="color" value="{{ $tercerempleado->color }}" disabled>
                                                                                    </td>
                                                                                    <td>
                                                                                        <select name="estado" id="lbx_estado" class="form-control" style='float:left' disabled>
                                                                                                    <option value= "{{ $tercerempleado->estado }}">{{ $tercerempleado->categ }}</option>

                                                                                                </select>
                                                                                        @endforeach
                                                                                    </td>
                                                                                    <td>Comentarios:</td>
                                                                                    @foreach($tercerempleados as $tercerempleado)
                                                                                    <td>
                                                                                        <textarea class="form-control" rows="10" cols="100" name="comentarios_estado" id="editor" >{{ $tercerempleado->coment_emp }}</textarea>
                                                                                    </td>
                                                                                    @endforeach
                                                                                </tr>
                                                                        </table>
                                                                    </div>

                                                                </form>
                                                            </div>
                                                            <div class="panel-body">
                                                                @if ($message = Session::get('success'))
                                                                    <div class="alert alert-success alert-block">
                                                                        <strong>{{ $message }}</strong>
                                                                    </div>
                                                                @endif

                                                                <div class='form-group row'>

                                                                </div>
                                                            </div>

                                                        </div>

                                                    </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endhasPermission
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
@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            tinymce.init({
                    selector: '#editor',
                    menubar: false,
                    plugins: 'lists textcolor',
                    toolbar: 'bold italic underline | forecolor backcolor | bullist numlist',
                    statusbar: false,
                    forced_root_block: 'p', // usa <p> (estándar)
                    content_style: `
                        body { font-family:Arial; font-size:14px; }
                        p { margin-top: 0; margin-bottom: 12px; line-height: 1.6; }
                    `
            });
        });
    </script>
@endsection
