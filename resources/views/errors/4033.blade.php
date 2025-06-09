@extends('layouts.dash.app')

    @php
        $clave = "Errors";
        $idioma = $app->getlocale();
        $title_i = app('translator')->get($clave, [], $idioma);
    @endphp

@section('titulo', $title_i)
@section('contenido')
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <section class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h1 class="display-1">Error 403</h1>
                            <h2 class="text-center">{{ __('Sorry, you do not have suffiect permission to access this resource!') }}</h2><hr>
                            <button onclick="window.history.back()" style="padding: 10px 20px; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                                Volver
                            </button>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>
@endsection
