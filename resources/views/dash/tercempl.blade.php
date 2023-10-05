@extends('theme.appdash')
    @section('titulo')
        Empresas Tercerizadas - Período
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
                    @if (session()->has('fecha'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fecha') }}</h6>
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

                                                                @if ( $tercerempleado->estado  == 0)
                                                                    <input type="color" value="#F7F9F6" disabled>
                                                                @elseif ($tercerempleado->estado  == 1)
                                                                    <input type="color" value="#2CB803" disabled>
                                                                @elseif ($tercerempleado->estado  == 5)
                                                                    <input type="color" value="#E5F504" disabled>
                                                                @elseif ($tercerempleado->estado  == 2)
                                                                    <input type="color" value="#FCCA03" disabled>
                                                                @elseif ($tercerempleado->estado  == 3)
                                                                    <input type="color" value="#FB1304" disabled>
                                                                @elseif ($tercerempleado->estado  == 4)
                                                                    <input type="color" value="#BE0D02" disabled>
                                                                @endif
                                                        </td>
                                                        <td>

                                                            <select name="estado" id="lbx_estado" class="form-control" style='float:left'  >

                                                                    @if ( $tercerempleado->estado  == 0)
                                                                        <option value= "{{ $tercerempleado->estado }}">Sin Estado</option>
                                                                    @elseif ($tercerempleado->estado  == 1)
                                                                        <option value= "{{ $tercerempleado->estado }}">Correcto</option>
                                                                    @elseif ($tercerempleado->estado  == 5)
                                                                        <option value= "{{ $tercerempleado->estado }}">Con faltas leves</option>
                                                                    @elseif ($tercerempleado->estado  == 2)
                                                                        <option value= "{{ $tercerempleado->estado }}">Con irregularidades</option>
                                                                    @elseif ($tercerempleado->estado  == 3)
                                                                    <option value= "{{ $tercerempleado->estado }}"><span class="label label-success">Con faltas</span></option>
                                                                    @elseif ($tercerempleado->estado  == 4)
                                                                        <option value= "{{ $tercerempleado->estado }}">Con faltas graves</option>
                                                                    @endif
                                                                <option value= "0">Sin Estado</option>
                                                                <option value= "1">Correcto</option>
                                                                <option value= "5">Con faltas leves</option>
                                                                <option value= "2">Con irregularidades</option>
                                                                <option value= "3">Con faltas</option>
                                                                <option value= "4">Con faltas graves</option>
                                                            </select>
                                                            @endforeach
                                                        </td>
                                                        <td>Comentarios:</td>
                                                        @foreach($tercerempleados as $tercerempleado)
                                                        <td>
                                                            <textarea class="form-control" rows="10" cols="100" name="comentarios_estado" id="comentarios_estado" >{{ $tercerempleado->coment_emp }}</textarea>
                                                        </td>
                                                        @endforeach
                                                    </tr>
                                            </table>
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-success">GUARDAR</button>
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
            </div>
            <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <strong>Documentos subidos por las Empresas Tercerizadas al Sistema.</strong>
                            </div>
                            <div class="card-body">
                                @if (session()->has('message'))
                                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                                @endif
                                @if (session()->has('messaged'))
                                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                @endif

                                <table id="zero_config" class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="text-uppercase">FECHA</th>
                                            <th class="text-uppercase">NOMBRE </th>
                                            <th class="text-uppercase">TIPO DOCUMENTO </th>
                                            <th class="text-uppercase">ESTADO </th>
                                            <th class="text-uppercase">ACCIONES </th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                            @foreach($documentosmes as $documentomes)
                                                <tr>
                                                    <td>{{$documentomes->mes}}/{{$documentomes->anio}}</td>
                                                    <td>{{$documentomes->nombre_original}}</td>
                                                    <td>{{$documentomes->tipo_documento}}</td>
                                                    <td>@if ($documentomes->revisado == 1) <span class="label label-success">VERIFICADO</span>
                                                        @elseif ($documentomes->revisado == 2) <span class="label label-warning">NO VERIFICADO</span>
                                                        @elseif ($documentomes->revisado == 3) <span class="label label-danger">ELIMINADO</span>
                                                        @else <span class="label label-info">REVISAR</span>
                                                        @endif</td>
                                                    <td>

                                                        @if ($documentomes->revisado == 1)
                                                            <a href="/storage/{{$documentomes->id}}.{{$documentomes->extension}}" target="_blank"><button class="mdi mdi-book-open-variant text-info" data-toggle="tooltip" data-placement="top" title="Ver"></button></a>
                                                        @endif

                                                    </td>

                                                    </td>
                                                </tr>
                                            @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                           Listado de Empleados que trabajan en la Empresa. Debe seleccionar un Empleado para aplicar Controles
                        </div>
                        <div class="card-body">
                            <table id="zero_configsp" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">CI </th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Ingreso </th>
                                        <th class="text-uppercase">HAB </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @foreach($empleados as $empleado)
                                            <tr>

                                                <td>{{$empleado->ci}}</td>
                                                <td>{{$empleado->nombre}}</td>
                                                <td>{{$empleado->ingreso}}</td>
                                                <td>
                                                    <form class="form-horizontal" name="hab" id="hab" method="POST" action="/storeformhab">
                                                        {!! csrf_field() !!}
                                                        <input type="hidden" id="id" name="id" value="{{$empleado->id}}">
                                                        <input type="hidden" id="ci" name="ci" value="{{$empleado->ci}}">
                                                        <input type="hidden" id="fecha" name="fecha" value="{{$empleado->fecha}}">
                                                        <input type="hidden" id="ingreso" name="ingreso" value="{{$empleado->ingreso}}">
                                                        @if ($empleado->accion == 1)

                                                            <input type="checkbox" value="0" onChange="javascript:this.form.submit()" name="accion" id="accion" checked />

                                                        @else

                                                            <input type="checkbox" value="1" onChange="javascript:this.form.submit()"  name="accion" id="accion" />

                                                        @endif
                                                    </form>
                                                </td>
                                                <td>
                                                     <a href="/empleadocont/{{$empleado->id}}"><button class="mdi mdi-account-card-details text-success" data-toggle="tooltip" data-placement="top" title="Establecer Controles"></button></a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        <div class="mb-3">
                                            <a href="/storeformhaball"><button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Habilitar todos los empleados">ACTIVAR</button></a>
                                        </div>
                                        <div class="mb-3">
                                            <a href="/storeformhabnot"><button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Deshabilitar todos los empleados">DESACTIVAR</button></a>
                                        </div>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            Listado de Empleados que trabajaron en la Empresa.
                        </div>
                        <div class="card-body">
                            <table id="zero_configspc" class="table table-striped table-bordered">
                                <thead>
                                    <tr>

                                        <th class="text-uppercase">CI </th>
                                        <th class="text-uppercase">Nombre </th>
                                        <th class="text-uppercase">Ingreso </th>
                                        <th class="text-uppercase">Egreso </th>
                                        <th class="text-uppercase">Fecha </th>
                                        <th class="text-uppercase">HAB </th>
                                        <th class="text-uppercase">Acciones </th>
                                    </tr>
                                </thead>
                                <tbody>

                                        @foreach($empleadosegre as $empleadoe)
                                            <tr>

                                                <td>{{$empleadoe->ci}}</td>
                                                <td>{{$empleadoe->nombre}}</td>
                                                <td>{{$empleadoe->ingreso}}</td>
                                                <td>{{$empleadoe->egreso}}</td>
                                                <td>{{$empleadoe->fecha}}</td>
                                                <td>
                                                    <form class="form-horizontal" name="habe" id="habe" method="POST" action="/storeformhabe">
                                                        {!! csrf_field() !!}
                                                        <input type="hidden" id="id" name="id" value="{{$empleadoe->id}}">
                                                        <input type="hidden" id="fecha" name="fecha" value="{{$empleadoe->fecha}}">
                                                        <input type="hidden" id="ci" name="ci" value="{{$empleadoe->ci}}">
                                                        <input type="hidden" id="ingreso" name="ingreso" value="{{$empleadoe->ingreso}}">
                                                        <input type="hidden" id="egreso" name="egreso" value="{{$empleadoe->egreso}}">
                                                    @if ($empleadoe->accion == 1)

                                                        <input type="checkbox" value="0" onChange="javascript:this.form.submit()" name="accion" id="accion" checked />

                                                    @else

                                                        <input type="checkbox" value="1" onChange="javascript:this.form.submit()"  name="accion" id="accion" />

                                                    @endif
                                                    </form>
                                                </td>
                                                <td>
                                                     <a href="/empleadocont/{{$empleado->id}}"><button class="mdi mdi-account-card-details text-success" data-toggle="tooltip" data-placement="top" title="Establecer Controles"></button></a>
                                                </td>
                                            </tr>
                                        @endforeach

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
<script>
    function checkhab() {
        //obtengo mi formulario por ID
        form = document.getElementById('hab');
        //MUESTRO CONFIRMACION PARA HACER EL SUBMIT
        confirm = confirm('Desea cambiar habilitación?');
        if(confirm == true)
        {
            //hago el submit
            form.submit();
        }else{
            //no se realiza el submit
            alert('Los datos no han sido actualizados');
            return false;
        }

    }
</script>
<script>
    function checkhabe() {
        //obtengo mi formulario por ID
        form = document.getElementById('habe');
        //MUESTRO CONFIRMACION PARA HACER EL SUBMIT
        confirm = confirm('Desea cambiar habilitación?');
        if(confirm == true)
        {
            //hago el submit
            form.submit();
        }else{
            //no se realiza el submit
            alert('Los datos no han sido actualizados');
            return false;
        }
    }
</script>
