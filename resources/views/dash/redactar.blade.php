@extends('theme.appdash')
    @section('titulo')
        Mensajes - Redactar mensaje
    @endsection

@section('contenido')
<div class="page-wrapper">
    <!-- ============================================================== -->
    <!-- Container fluid  -->
    <!-- ============================================================== -->
    <div class="container-fluid">
        <!-- ============================================================== -->
        <!-- Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <div class="row page-titles">
            <div class="col-md-5 align-self-center">
                <h4 class="text-themecolor">@yield("titulo")</h4>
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
        <!-- ============================================================== -->
        <!-- End Bread crumb and right sidebar toggle -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="row">
                        <div class="col-lg-3 col-md-4">
                            <div class="card-body inbox-panel">

                                <ul class="list-group list-group-full">
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/mailadm" class="d-flex no-block align-items-center"><i class="mdi mdi-gmail fs-4 me-2 d-flex align-items-center"></i> Bandeja Entrada </a>
                                        <!--Mensajes nuevos -->
                                        @if ($banentcount > 0)
                                            <span class="badge bg-success ms-auto">{{ $banentcount }}</span></li>
                                        @else
                                        @endif
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/destacados" class="d-flex no-block align-items-center"> <i class="mdi mdi-star fs-4 me-2 d-flex justify-content-center"></i> Destacados </a>
                                    </li>
                                    <li class="list-group-item d-flex no-block align-items-center ">
                                        <a href="/enviados" class="d-flex no-block align-items-center"> <i class="mdi mdi-file-document-box fs-4 me-2 d-flex align-items-center"></i> Enviados </a>
                                    </li>
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/basura" class="d-flex no-block align-items-center"> <i class="fs-4 me-2 d-flex align-items-center mdi mdi-delete"></i> Basura </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-xlg-10 col-lg-9 col-md-8 bg-light border-start">
                            <div class="card-body">
                                <h3 class="card-title">Nuevo Mensaje</h3>
                                @if (session()->has('messages'))
                                    <div class="text-center alert alert-success">{{ session('messages') }}</div>
                                @endif
                                @if (session()->has('messaged'))
                                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                @endif
                                <form action="/storemensaje" method="POST" class="form-horizontal">
                                    {!! csrf_field() !!}
                                    <div class="form-group">
                                        <select class="form-control multi-select" name="destinatario[]" id="destinatario" multiple required>
                                            <option value="">Para:</option>
                                            @foreach( $destinatarios as $destinatario )
                                                @if (Auth::user()->role_id  > 1)
                                                    @if ($destinatario->role_id == 0)
                                                        <option value= "{{ $destinatario->id }}" >{{$destinatario->name}} </option>
                                                    @endif
                                                @else
                                                    <option value= "{{ $destinatario->id }}" >{{$destinatario->name}} </option>
                                                @endif

                                            @endforeach
                                       </select>
                                           @error('destinatario')
                                               <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                           @enderror
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" autocomplete="off" name="subject" id="subject" placeholder="Asunto:">
                                        @error('subject')
                                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group" >
                                        <textarea name="body" id="body" class="textarea_editor form-control" rows="15" placeholder="Escribe mensaje ..."></textarea>
                                        @error('body')
                                            <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <!-- FICHERO ADJUNTO
                                    <h4><i class="ti-link"></i> Attachment</h4>
                                    <form action="#" class="dropzone">
                                        <div class="fallback">
                                            <input name="file" type="file" multiple />
                                        </div>
                                    </form>
                                    -->
                                    <button type="submit" class="text-white btn btn-success m-t-20"><i class="fa fa-envelope-o"></i> Enviar</button>
                                    <button class="btn btn-dark m-t-20"><a href="/mailadm" style="color:white"><i class="fa fa-times"></i> Cancelar</a></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End Page Content -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Right sidebar -->
        <!-- ============================================================== -->
        <!-- .right-sidebar -->
        <div class="right-sidebar">
            <div class="slimscrollright">
                <div class="rpanel-title"> Service Panel <span><i class="ti-close right-side-toggle"></i></span> </div>
                <div class="r-panel-body">
                    <ul id="themecolors" class="m-t-20">
                        <li><b>With Light sidebar</b></li>
                        <li><a href="javascript:void(0)" data-skin="skin-default" class="default-theme">1</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-green" class="green-theme">2</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-red" class="red-theme">3</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-blue" class="blue-theme">4</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-purple" class="purple-theme">5</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-megna" class="megna-theme working">6</a></li>
                        <li class="d-block m-t-30"><b>With Dark sidebar</b></li>
                        <li><a href="javascript:void(0)" data-skin="skin-default-dark" class="default-dark-theme ">7</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-green-dark" class="green-dark-theme">8</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-red-dark" class="red-dark-theme">9</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-blue-dark" class="blue-dark-theme">10</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-purple-dark" class="purple-dark-theme">11</a></li>
                        <li><a href="javascript:void(0)" data-skin="skin-megna-dark" class="megna-dark-theme ">12</a></li>
                    </ul>
                    <ul class="m-t-20 chatonline">
                        <li><b>Chat option</b></li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/1.jpg" alt="user-img" class="img-circle"> <span>Varun Dhavan <small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/2.jpg" alt="user-img" class="img-circle"> <span>Genelia Deshmukh <small class="text-warning">Away</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/3.jpg" alt="user-img" class="img-circle"> <span>Ritesh Deshmukh <small class="text-danger">Busy</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/4.jpg" alt="user-img" class="img-circle"> <span>Arijit Sinh <small class="text-muted">Offline</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/5.jpg" alt="user-img" class="img-circle"> <span>Govinda Star <small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/6.jpg" alt="user-img" class="img-circle"> <span>John Abraham<small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/7.jpg" alt="user-img" class="img-circle"> <span>Hritik Roshan<small class="text-success">online</small></span></a>
                        </li>
                        <li>
                            <a href="javascript:void(0)"><img src="../assets/images/users/8.jpg" alt="user-img" class="img-circle"> <span>Pwandeep rajan <small class="text-success">online</small></span></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End Right sidebar -->
        <!-- ============================================================== -->
    </div>
    <!-- ============================================================== -->
    <!-- End Container fluid  -->
    <!-- ============================================================== -->
</div>
@endsection
