@extends('theme.appdash')
    @section('titulo')
        Informe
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
                    @if (session()->has('fechainfo'))
                        <h6 class="text-info"> FECHA DE TRABAJO: {{ Session::get('fechainfo') }}</h6>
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
                <div class="col-md-12">
                    <div class="card">

                        <div class="card-body">
                            <div class="p-3 mb-2 text-white card-header" style="background-color: #008cc4;">
                                 RESULTADOS DE LAS EMPRESAS CON ERRORES DE CONFIGURACIONES EN LAS CATEGORÍAS
                            </div>
                        </div>
                        <div class="card-header">
                            <font style="color:red;">
                                (*) Debe revisar la configuración de categorías de la Empresa Cliente <span style="background-color: yellow; color: black; font-weight: bold;">{{ $nom_cliente }}</span> en los períodos de control entre
                                <span style="background-color: yellow; color: black; font-weight: bold;">
                                    @switch($num_mes_2)
                                        @case('1')
                                            ENERO
                                            @break
                                        @case('2')
                                            FEBRERO
                                            @break
                                        @case('3')
                                            MARZO
                                            @break
                                        @case('4')
                                            ABRIL
                                            @break
                                        @case('5')
                                            MAYO
                                            @break
                                        @case('6')
                                            JUNIO
                                            @break
                                        @case('7')
                                            JULIO
                                            @break
                                        @case('8')
                                            AGOSTO
                                            @break
                                        @case('9')
                                            SEPTIEMBRE
                                            @break
                                        @case('10')
                                            OCTUBRE
                                            @break
                                        @case('11')
                                            NOVIEMBRE
                                            @break
                                        @case('12')
                                            DICIEMBRE
                                        @break
                                    @endswitch de {{ $anio }} y
                        @switch($mes)
                            @case('1')
                                ENERO
                                @break
                            @case('2')
                                FEBRERO
                                @break
                            @case('3')
                                MARZO
                                @break
                            @case('4')
                                ABRIL
                                @break
                            @case('5')
                                MAYO
                                @break
                            @case('6')
                                JUNIO
                                @break
                            @case('7')
                                JULIO
                                @break
                            @case('8')
                                AGOSTO
                                @break
                            @case('9')
                                SEPTIEMBRE
                                @break
                            @case('10')
                                OCTUBRE
                                @break
                            @case('11')
                                NOVIEMBRE
                                @break
                            @case('12')
                                DICIEMBRE
                                @break
                        @endswitch de {{ $anio }}</strong></span>. Estas categorías que se detallan a continuación no están configuradas o faltan por crear como categorías de estados.
                            </font>
                        </div>
                        <div class="card-body">
                            <table  class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>
                                            @switch($mes)
                                                @case('1')
                                                    ENERO
                                                    @break
                                                @case('2')
                                                    FEBRERO
                                                    @break
                                                @case('3')
                                                    MARZO
                                                    @break
                                                @case('4')
                                                    ABRIL
                                                    @break
                                                @case('5')
                                                    MAYO
                                                    @break
                                                @case('6')
                                                    JUNIO
                                                    @break
                                                @case('7')
                                                    JULIO
                                                    @break
                                                @case('8')
                                                    AGOSTO
                                                    @break
                                                @case('9')
                                                    SEPTIEMBRE
                                                    @break
                                                @case('10')
                                                    OCTUBRE
                                                    @break
                                                @case('11')
                                                    NOVIEMBRE
                                                    @break
                                                @case('12')
                                                    DICIEMBRE
                                                    @break
                                            @endswitch de {{ $anio }}
                                        </th>
                                    </tr>
                                    <tr>

                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RUT</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">CATEGORÍA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tercatempresas as $tercatempresa)
                                        <tr>
                                            <td><a href="/tercempl/{{ $tercatempresa->id_ter }}" style="color: black" target="_blank">{{$tercatempresa->razon}}</a></td>
                                            <td>{{$tercatempresa->rut}}</td>
                                            <td style="background-color: {{ $tercatempresa->color }};">{{$tercatempresa->descripestado}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <table  class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>
                                            @switch($num_mes_1)
                                                @case('1')
                                                    ENERO
                                                    @break
                                                @case('2')
                                                    FEBRERO
                                                    @break
                                                @case('3')
                                                    MARZO
                                                    @break
                                                @case('4')
                                                    ABRIL
                                                    @break
                                                @case('5')
                                                    MAYO
                                                    @break
                                                @case('6')
                                                    JUNIO
                                                    @break
                                                @case('7')
                                                    JULIO
                                                    @break
                                                @case('8')
                                                    AGOSTO
                                                    @break
                                                @case('9')
                                                    SEPTIEMBRE
                                                    @break
                                                @case('10')
                                                    OCTUBRE
                                                    @break
                                                @case('11')
                                                    NOVIEMBRE
                                                    @break
                                                @case('12')
                                                    DICIEMBRE
                                                    @break
                                            @endswitch de {{ $anio }}
                                        </th>
                                    </tr>
                                    <tr>

                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RUT</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">CATEGORÍA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tercatempresashace_1 as $tercatempresahace_1)
                                        <tr>
                                            <td><a href="/tercempl/{{ $tercatempresahace_1->id_ter }}" style="color: black" target="_blank">{{$tercatempresahace_1->razon}}</a></td>
                                            <td>{{$tercatempresahace_1->rut}}</td>
                                            <td style="background-color: {{ $tercatempresahace_1->color }};">{{$tercatempresahace_1->descripestado}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-body">
                            <table  class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>
                                            @switch($num_mes_2)
                                                @case('1')
                                                    ENERO
                                                    @break
                                                @case('2')
                                                    FEBRERO
                                                    @break
                                                @case('3')
                                                    MARZO
                                                    @break
                                                @case('4')
                                                    ABRIL
                                                    @break
                                                @case('5')
                                                    MAYO
                                                    @break
                                                @case('6')
                                                    JUNIO
                                                    @break
                                                @case('7')
                                                    JULIO
                                                    @break
                                                @case('8')
                                                    AGOSTO
                                                    @break
                                                @case('9')
                                                    SEPTIEMBRE
                                                    @break
                                                @case('10')
                                                    OCTUBRE
                                                    @break
                                                @case('11')
                                                    NOVIEMBRE
                                                    @break
                                                @case('12')
                                                    DICIEMBRE
                                                    @break
                                            @endswitch de {{ $anio }}
                                        </th>
                                    </tr>
                                    <tr>

                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RAZÓN SOCIAL</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">RUT</th>
                                        <th class="text-white text-uppercase" style="background-color: #008000;" align="center">CATEGORÍA</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tercatempresashace_2 as $tercatempresahace_2)
                                        <tr>
                                            <td><a href="/tercempl/{{ $tercatempresahace_2->id_ter }}" style="color: black" target="_blank">{{$tercatempresahace_2->razon}}</a></td>
                                            <td>{{$tercatempresahace_2->rut}}</td>
                                            <td style="background-color: {{ $tercatempresahace_2->color }};">{{$tercatempresahace_2->descripestado}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        </div>

                    </div>
                </div>
            </div>
@endsection
