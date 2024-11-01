<header class="topbar">
    <nav class="navbar top-navbar navbar-expand-md navbar-dark">
        <!-- ============================================================== -->
        <!-- Logo -->
        <!-- ============================================================== -->
        <div class="navbar-header">
            <a class="navbar-brand" href="/dashboard">
                <!-- Logo icon --><b>
                    <img src="{{ asset('assets/images/logos/logorsm.png') }}" width="200" height="100" alt="homepage" class="light-logo" />
                </b>
                <!--End Logo icon -->
        </div>
            <!-- ============================================================== -->
            <!-- End Logo -->
            <!-- ============================================================== -->
        <div class="navbar-collapse">
            <div class="col-12 d-flex no-block align-items-center">
                <h4 class="page-title">BIENVENIDO {{ Auth::user()->name}}</br>
                                    {{ Auth::user()->email}}
                </h4>
                    <div class="ms-auto text-end">

                    </div>
                </div>
            <div class="col-12 d-flex no-block align-items-center">
                <h6 class="page-title"><small>{{ session('hoy') }}</small>
                </h6>
            </div>
            <!-- ============================================================== -->
            <!-- toggle and nav items -->
            <!-- ============================================================== -->
            <ul class="navbar-nav me-auto">
                <!-- This is  -->
                <li class="nav-item"> <a class="nav-link nav-toggler d-block d-md-none waves-effect waves-dark" href="javascript:void(0)"><i class="ti-menu"></i></a> </li>
                <li class="nav-item"> <a class="nav-link sidebartoggler d-none waves-effect waves-dark" href="javascript:void(0)"><i class="icon-menu"></i></a> </li>
            </ul>
            <!-- ============================================================== -->
            <!-- User profile and search -->
            <!-- ============================================================== -->
            <ul class="navbar-nav my-lg-0">
                <!-- ============================================================== -->
                <!-- Comment -->
                <!-- ============================================================== -->

                <!-- ============================================================== -->
                <!-- End Comment -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- Messages -->
                <!-- ============================================================== -->
                {{-- @if ($emails > 0)
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" id="2" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> <i class="icon-note"></i>
                            <div class="notify"> <span class="heartbit"></span> <span class="point"></span> </div>
                        </a>

                        <div class="dropdown-menu mailbox dropdown-menu-end animated bounceInDown" aria-labelledby="2">
                            <ul>
                                <li>
                                    @if ($emails > 1)
                                        <div class="drop-title">Tienes {{ $emails }} mensajes</div>
                                    @else
                                        <div class="drop-title">Tienes {{ $emails }} mensaje </div>
                                    @endif

                                </li>

                                <li>
                                    <div class="message-center">
                                        <!-- Message -->
                                        @foreach($bandejas as $bandeja)
                                            <a href="/leermensaje/{{ $bandeja->id }}">
                                                <div class="mail-contnet">
                                                    <h5>{{ $bandeja->nombre }}</h5> <span class="mail-desc">{{ $bandeja->subject }}</span> <span class="time">{{ $bandeja->fecha_env }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                </li>

                                <li>
                                    <a class="text-center nav-link link" href="/mailadm"> <strong>Ver todos los mensajes</strong> <i class="fa fa-angle-right"></i> </a>
                                </li>
                            </ul>
                        </div>


                    </li>
                @else

                @endif --}}

                <!-- ============================================================== -->
                <!-- End Messages -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- mega menu -->
                <!-- ============================================================== -->
                <li class="nav-item dropdown mega-dropdown"> <a class="nav-link dropdown-toggle waves-effect waves-dark" href="" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="ti-layout-width-default"></i></a>
                    <div class="dropdown-menu animated bounceInDown">
                        <ul class="mega-dropdown-menu row">
                            <li class="col-lg-3 col-xlg-2 m-b-30">
                                <div class="col-md-5 align-self-center">
                                    <h2 class="font-bold text-info">RSM URUGUAY</h2>
                                </div>
                                <!-- CAROUSEL -->
                                <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
                                    <div class="carousel-inner" role="listbox">
                                        <div class="carousel-item active">
                                            <div class="container"> <img class="d-block img-fluid" src="{{ asset('assets/images/portada/portada_1.jpg') }}" alt="Portada"></div>
                                        </div>
                                        <div class="carousel-item">
                                            <div class="container"><img class="d-block img-fluid" src="{{ asset('assets/images/portada/portada_2.jpg') }}" alt="Second slide"></div>
                                        </div>
                                        <div class="carousel-item">
                                            <div class="container"><img class="d-block img-fluid" src="{{ asset('assets/images/portada/portadaa.jpg') }}" alt="Third slide"></div>
                                        </div>
                                    </div>
                                    <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-bs-slide="prev"> <span class="carousel-control-prev-icon" aria-hidden="true"></span> <span class="sr-only">Anterior</span> </a>
                                    <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-bs-slide="next"> <span class="carousel-control-next-icon" aria-hidden="true"></span> <span class="sr-only">Próximo</span> </a>
                                </div>
                                <!-- End CAROUSEL -->
                            </li>

                            <li class="col-lg-3 m-b-30">
                                <h4 class="m-b-20">CONTÁCTANOS</h4>
                                <!-- Contact -->
                                <form method="POST" action="/contacto">
                                    @csrf
                                    @if ($message = Session::get('success'))
                                        <div class="alert alert-success alert-block">
                                            <strong>{{ $message }}</strong>
                                        </div>
                                    @endif
                                    @if ($message = Session::get('error'))
                                                <div class="alert alert-danger alert-block">
                                                <strong>{{ $message }}</strong>
                                                </div>
                                    @endif
                                    <div class="form-group">
                                        <input type="text" name="name" class="form-control" id="exampleInputname1" placeholder="Nombre y Apellidos"> </div>
                                    <div class="form-group">
                                        <input name="email"  type="email" class="form-control" placeholder="Email"> </div>
                                    <div class="form-group">
                                        <textarea name="message" class="form-control" id="exampleTextarea" rows="3" placeholder="Mensaje"></textarea>
                                    </div>
                                    <button type="submit" class="text-white btn btn-info">Enviar</button>
                                </form>
                            </li>

                        </ul>
                    </div>
                </li>
                <!-- ============================================================== -->
                <!-- End mega menu -->
                <!-- ============================================================== -->
                <!-- ============================================================== -->
                <!-- User Profile -->
                <!-- ============================================================== -->
                <li class="nav-item dropdown u-pro">
                    <a class="nav-link dropdown-toggle waves-effect waves-dark profile-pic" href="" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><span class="hidden-md-down">{{ Auth::user()->name }} &nbsp;<i class=" ti-angle-down"></i></span> </a>
                    <div class="dropdown-menu dropdown-menu-end animated flipInY">
                        <!-- text-->
                        <x-jet-dropdown-link style='color: black' href="{{ route('profile.show') }}">
                            <i class="ti-user"></i> {{ __('Perfil') }}
                        </x-jet-dropdown-link>
                        <div class="dropdown-divider"></div>
                        @if (Auth::user()->role_id == 0)
                            <x-jet-dropdown-link style='color: black' href="/adminsegur">
                                <i class="ti-server"></i> {{ __('Bitácora') }}
                            </x-jet-dropdown-link>
                        @endif
                        @if (Auth::user()->id == 476 || Auth::user()->id == 633)
                            <div class="dropdown-divider"></div>
                            <x-jet-dropdown-link style='color: black' href="/logsview">
                                <i class="ti-link"></i> {{ __('Logs Sistema') }}
                            </x-jet-dropdown-link>
                        @endif
                        <div class="dropdown-divider"></div>
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-jet-dropdown-link style='color: black' href="{{ route('logout') }}" onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                <i class="fas fa-power-off"></i> {{ __('Logout') }}
                            </x-jet-dropdown-link>
                        </form>

                    </div>
                </li>
                <!-- ============================================================== -->
                <!-- End User Profile -->
                <!-- ============================================================== -->
                <li class="nav-item right-side-toggle"> <a class="nav-link waves-effect waves-light" href="javascript:void(0)"><i class="ti-settings"></i></a></li>
            </ul>
        </div>
    </nav>
</header>
