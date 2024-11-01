@extends('theme.appdash')
    @section('titulo')
        Suguridad de Sistema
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
        @if ($sec == 1)
            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Bitácora del Sistema y Análisis de Seguridad.</strong>
                                <button class="mdi mdi-file-pdf-box mdi-18px btn-success" style="float: right;" data-bs-toggle="modal" data-bs-target="#OPModal" data-whatever="@fat" data-toggle="tooltip" data-placement="top" title="Reporte" > </button></br>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped table-bordered security_datatable">
                                    <thead>
                                        <tr>

                                            <th class="text-uppercase">Nombre </th>
                                            <th class="text-uppercase" style="width: 10%">Fecha </th>
                                            <th class="text-uppercase">Hora </th>
                                            <th class="text-uppercase">Operación </th>
                                            <th class="text-uppercase">Módulo </th>
                                            <th class="text-uppercase">Descripción </th>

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
        @else
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <strong>Bitácora del Sistema y Análisis de Seguridad. Reporte Simplificado.</strong>
                            <button class="mdi mdi-file-pdf-box mdi-18px btn-success" style="float: right;" data-bs-toggle="modal" data-bs-target="#OPModal" data-whatever="@fat" data-toggle="tooltip" data-placement="top" title="Reporte" > </button></br>
                        </div>
                        <div class="card-body">
                            <table id="zero_configsec" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase" style="width: 10%">Fecha </th>
                                        <th class="text-uppercase">Hora </th>
                                        <th class="text-uppercase">Operación </th>
                                        <th class="text-uppercase">Módulo </th>
                                        <th class="text-uppercase">Descripción </th>

                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bitacoras as $bitacora)
                                            <tr>

                                                <td>{{$bitacora->name}}</td>
                                                <td>{{$bitacora->fecha}}</td>
                                                <td>{{$bitacora->hora}}</td>
                                                <td>{{$bitacora->operacion}}</td>
                                                <td>{{$bitacora->modulo}}</td>
                                                <td>{{$bitacora->descrip}}</td>

                                            </tr>
                                        @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
 <!-- modal Security Options-->
 <div class="modal" id="OPModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel1">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="exampleModalLabel1">Reporte de Seguridad</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"><span aria-hidden="true"></span></button>

            </div>
            <div class="modal-body">
                <form method="POST" action="/storedsecurity">
                    @csrf
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Nombre:</label>
                            <select name="usuario" id="usuario" class="form-control form-select" data-placeholder="Seleccione el Usuario" tabindex="1">
                                <option selected value="">Seleccione Usuario</option>
                                @foreach( $usuarios as $usuario )
                                    <option value= "{{ $usuario->id }}" >{{$usuario->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Operación:</label>
                            <select name="operacion" id="operacion" class="form-control form-select" data-placeholder="Seleccione Operación" tabindex="1">
                                <option selected value="">Seleccione Operación</option>
                                @foreach( $operaciones as $operacion )
                                    <option value= "{{ $operacion->operacion }}" >{{$operacion->operacion}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Módulo</label>
                            <select name="modulo" id="modulo" class="form-control form-select" data-placeholder="Choose a Category" tabindex="1">
                                <option selected value="">Seleccione Operación</option>
                                @foreach( $modulos as $modulo )
                                    <option value= "{{ $modulo->modulo }}" >{{$modulo->modulo}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input autocomplete="off" type="date" class="form-control" name="fecha" id="singledate" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-dark" data-bs-dismiss="modal" aria-label="Close">
                            <i class="mdi mdi-close"></i>Cancelar</button>
                        <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- /.modal -->
<script type="text/javascript">
    $(function () {
      var table = $('.security_datatable').DataTable({
          processing: true,
          serverSide: true,
          ajax: "{{ route('adminsegur') }}",
          columns: [
              {data: 'name', name: 'name'},
              {data: 'fecha', name: 'fecha'},
              {data: 'hora', name: 'hora'},
              {data: 'operacion', name: 'operacion'},
              {data: 'modulo', name: 'modulo'},
              {data: 'descrip', name: 'descrip'},
          ],
          "lengthMenu": [ [100, 250, 500, 1000, -1], [100, 250, 500, 1000, "All"] ],
          language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }
      });
    });
</script>

@endsection



