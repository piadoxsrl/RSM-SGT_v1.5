@extends('theme.appdash')
    @section('titulo')
        Mensajes - Destacados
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
                    <a href='javascript:history.back()'>
                            <button type="button" class="text-white btn btn-info d-none d-lg-block m-l-15" data-toggle="tooltip" data-placement="top" title="Volver atrás"><i
                                    class="mdi mdi-sync mdi-12px"></i>
                            </button>
                        </a>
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
                            <div class="card-body inbox-panel"><a href="/redactar" class="p-10 text-white btn btn-danger m-b-20 w-100 waves-effect waves-light">Redactar</a>
                                <ul class="list-group list-group-full">
                                    <li class="list-group-item d-flex no-block align-items-center">
                                        <a href="/mailadm" class="d-flex no-block align-items-center"><i class="mdi mdi-gmail fs-4 me-2 d-flex align-items-center"></i> Bandeja Entrada </a>
                                        <!--Mensajes nuevos -->
                                        @if ($banentcount > 0)
                                            <span class="badge bg-success ms-auto">{{ $banentcount }}</span></li>
                                        @else
                                        @endif
                                    <li class="list-group-item d-flex no-block align-items-center active">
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
                        <div class="col-lg-9 col-md-8 bg-light border-start">
                            <!--MENU SUPERIOR -->
                            <div class="card-body">
                                <div class="card-body">
                                    <a href="/mailadm"><button type="button " class="btn btn-secondary m-r-10 m-b-10"><i class="mdi mdi-reload font-18"></i></button></a>
                                </div>
                            </div>
                            <!--MENSAJES -->
                            <div class="card-body p-t-0">
                                <div class="shadow-none card b-all">
                                    <div class="inbox-center table-responsive">
                                        <table class="table table-hover no-wrap">
                                            <tbody>
                                                @foreach($bentmensajes as $bentmensaje)
                                                    @if ($bentmensaje->estado == 1)
                                                        <tr class="unread">
                                                    @else
                                                        <tr>
                                                    @endif

                                                        <!--checkbox-->
                                                        <td style="width:40px">
                                                            <div class="form-check mr-sm-2">
                                                                <input type="checkbox" class="form-check-input" id="checkbox0" value="check">
                                                                <label class="form-check-label" for="checkbox0"></label>
                                                            </div>
                                                        </td>
                                                        @if ($bentmensaje->destacado == 1)
                                                            <?php $destacado = 0;
                                                            ?>
                                                            <td style="width:40px" class="hidden-xs-down"><a href="/destacado/{{ $bentmensaje->id }}/{{$destacado}}"> <i class="far fa-star"></i></a></td>
                                                        @else
                                                            <?php $destacado = 1;
                                                                ?>
                                                            <td class="hidden-xs-down"><a href="/destacado/{{ $bentmensaje->id }}/{{$destacado}}"><i class="fa fa-star text-info"></i></a></td>
                                                        @endif

                                                        <td class="hidden-xs-down">{{ $bentmensaje->nombre }}</td>
                                                        <td class="max-texts">
                                                            <a href="/leermensaje/{{ $bentmensaje->id }}" />
                                                            {{ $bentmensaje->subject }}
                                                        </td>
                                                        <td class="text-end"> {{ $bentmensaje->fecha_rec }} </td>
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
            </div>
        </div>
        <!-- ============================================================== -->
        <!-- End PAge Content -->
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
