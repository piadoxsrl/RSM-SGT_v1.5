@extends('theme.appdash')
    @section('titulo')
            Convenio
    @endsection

@section('contenido')
<div class="container-fluid">
    <!-- ============================================================== -->
    <!-- Bread crumb and right sidebar toggle -->
    <!-- ============================================================== -->
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h2 class="font-bold text-info">@yield("titulo")</h2>
            <h6 class="font-bold text-info">Grupo: {{ $nombre_convenio }}</h6>
            <h6 class="font-bold text-info">Fecha Actualizacion{{ $convenio->fecha_act }}</h6>
            <h6 class="font-bold text-info">% Aumento: {{ $convenio->por_aumento }}</h6>
        </div>
        <div class="col-md-7 align-self-center text-end">
            <div class="d-flex justify-content-end align-items-center">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/dashboard">{{ __('Home') }}</a></li>
                    <li class="breadcrumb-item active">@yield("titulo") </li>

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
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">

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

                          <div class='form-group row'>
                              <div class="col-1">
                              </div>
                              <div class="col-5 card" style="margin-top: 10px">
                              </div>
                              <div class="col-6">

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
   <script>

   </script>
@endsection
