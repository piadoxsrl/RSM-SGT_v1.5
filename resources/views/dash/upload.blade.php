@extends('theme.appdash')
    @section('titulo')
            Subir Documentos
    @endsection

@section('contenido')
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
                    <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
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

                            @if (!session()->has('fecha'))
                                <div class="form-group row">
                                    <div class="col-3"></div>
                                    <div class="col-4">
                                        <form method="POST" action="/periodo">
                                            @csrf
                                            <div class="mb-3">
                                                <label class="form-label" for="datepicker">Escoja un Período</label>
                                                <input autocomplete="off" type="text" class="form-control" name="periodo" id="periodo">
                                            </div>
                                                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                        </form>
                                    </div>
                                </div>
                                    @if ($message = Session::get('error'))
                                        <div class="alert alert-danger alert-block">
                                        <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                            @else
                                @hasPermission('documents.upload')
                                    <div class='form-group row'>
                                        <div class="col-1">
                                        </div>
                                        <div class="col-5 card" style="margin-top: 10px">
                                            <form action="/storeDoc" name="UpForm" method="POST" enctype="multipart/form-data" class="card-body">
                                                @csrf

                                                <div class="mb-3">
                                                    <select name="tip_doc" id="tip_doc" class="form-select">
                                                        <option selected value="">
                                                            Seleccione tipo del documento
                                                        </option>
                                                        @foreach ($tipo_docs as $documento )
                                                        <option value="{{$documento->id}}">
                                                            <p>{{$documento->documento}}</p>
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                    @error('tip_doc')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label" for="file">Documento:</label>
                                                    <input
                                                        type="file"
                                                        name="files[]"
                                                        placeholder="Escoja archivos"
                                                        class="form-control @error('files') is-invalid @enderror" multiple>
                                                    @if ($message = Session::get('error'))
                                                        <div class="alert alert-danger alert-block">
                                                            <strong>{{ $message }}</strong>
                                                        </div>
                                                    @endif

                                                    @error('files')
                                                        <span class="text-danger">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="mb-3">
                                                    <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                                                </div>
                                            </form>
                                            <a href="/refresh"><button class="mdi mdi-sync"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Cambiar Período"></button></a>
                                        </div>
                                        <div class="col-6">
                                            <form class="form-horizontal" method="POST" action="">
                                                <div class="card-body">
                                                    <div class="card-header">
                                                        <strong><h6 class="card-title">Documentos Verificados</h6></strong>
                                                    </div>
                                                    @foreach ( $check_list as $check)

                                                        @if ($check->tipo_id != null)
                                                            <div class="checkbox checkbox-primary">
                                                                <input disabled class="form-check-input" name="documentovie" type="checkbox" value="{{ $check->tipo_id }}" id="{{ $check->tipo_id }}"  checked>
                                                                <label class="form-check-label" for="configCheckDom">
                                                                    {{ $check->tipo_documento }}
                                                                </label>
                                                            </div>
                                                        @else
                                                            <div class="checkbox checkbox-primary">
                                                                <input disabled class="form-check-input" name="documentovie" type="checkbox" value="{{ $check->tipo_id }}" id="{{ $check->tipo_id }}">
                                                                <label class="form-check-label" for="configCheckDom">
                                                                    {{ $check->tipo_documento }}
                                                                </label>
                                                            </div>
                                                        @endif
                                                    @endforeach

                                                </div>
                                            </form>
                                            </br>
                                            <form class="form-horizontal" method="POST" action="">
                                                <div class="card-body">
                                                <div class="card-header">
                                                    <strong><h6 class="card-title">Documentos sin verificar</h6></strong>
                                                </div>
                                                @foreach ( $nocheckList as $nocheck)

                                                    @if ($nocheck->tipo_id != null)
                                                        <div class="form-check">
                                                            <input disabled class="form-check-input" name="documentovie" type="checkbox" value="{{ $nocheck->tipo_id }}" id="{{ $nocheck->tipo_id }}"  >
                                                            <label class="form-check-label" for="configCheckDom">
                                                                {{ $nocheck->tipo_documento }}
                                                            </label>
                                                        </div>
                                                    @else
                                                        <div class="form-check">
                                                            <input disabled class="form-check-input" name="documentovie" type="checkbox" value="{{ $nocheck->tipo_id }}" id="{{ $nocheck->tipo_id }}">
                                                            <label class="form-check-label" for="configCheckDom">
                                                                {{ $nocheck->tipo_documento }}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endforeach

                                                </div>
                                            </form>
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
   <script>

   </script>
@endsection
