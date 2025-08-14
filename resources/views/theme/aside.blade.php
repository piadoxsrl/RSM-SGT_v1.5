<aside class="left-sidebar">
  <!-- Sidebar scroll-->
  <div class="scroll-sidebar">
      <!-- Sidebar navigation-->
    @hasRoleId([1, 2, 3, 4, 5])
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                @hasRoleId([1, 2, 3])
                  <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-account-settings-variant"></i><span class="hide-menu">Administrar Usuarios <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                      <ul aria-expanded="false" class="collapse">
                            @hasRoleId([1,2,3])
                                <li><a href="/adminusers"><i class="icon-user"></i> Usuarios </a></li>
                            @endhasRoleId
                            @hasRoleId([1,2])
                                <li><a href="/roles"><i class="icons-Affiliate"></i> Roles </a></li>
                            @endhasRoleId
                            @hasRoleId([1])
                              <li><a href="/permisos"><i class="icon-lock"></i> Permisos </a></li>
                            @endhasRoleId
                      </ul>
                  </li>
                @endhasRoleId
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-bank"></i><span class="hide-menu">Administrar Empresas <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                      <ul aria-expanded="false" class="collapse">
                            <li><a href="/admempresas"><i class="icons-Cloud"></i> Empresas Clientes </a></li>
                            <li><a href="/admempresast"><i class="icons-Clouds"></i> Empresas Tercerizadas </a></li>
                            <li><a href="/empleados"><i class="icon-people"></i> Empleados </a></li>
                      </ul>
                  </li>
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-credit-card-multiple"></i><span class="hide-menu">Administrar Documentos <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/bandent"><i class="icon-map"></i> Bandeja de Entrada </a></li>
                        <li><a href="/bandppal"><i class="icon-note"></i> Bandeja Principal </a></li>
                        <li><a href="/admdocum"><i class="icon-doc"></i> Tipo Documentos </a></li>
                        <li><a href="/documentos"><i class="icon-docs"></i> Administración </a></li>
                        <li><a href="/document"><i class="icon-book-open"></i> Documentos </a></li>
                    </ul>
                  </li>
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-library"></i><span class="hide-menu">Administrar Controles <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/admcontrol"><i class="icon-folder-alt"></i> Tipo Controles </a></li>
                        <li><a href="/subcontrol"><i class="icon-list"></i> Tipo Subcontroles </a></li>
                        <li><a href="/controles"><i class="icon-folder"></i> Controles </a></li>
                        <li><a href="/categorias"><i class="icon-drawar"></i> Categorías </a></li>
                    </ul>
                  </li>
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-arrow-compress-all"></i><span class="hide-menu">Convenios <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/grupos"><i class="icon-layers"></i> Grupos </a></li>
                        <li><a href="/convenios"><i class="icon-shuffle"></i> Convenios </a></li>
                    </ul>
                  </li>
                  <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-information"></i><span class="hide-menu">Administrar Informes <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/newinfo"><i class=" icons-Info-Window"></i> Nuevo Informe </a></li>
                        <li><a href="/adminfo"><i class="icons-Inbox-Full"></i> Informes </a></li>
                    </ul>
                  </li>
            </ul>
        </nav>
    @endhasRoleId
    @hasRoleId([6])
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="user-pro"> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><span class="hidden-md-down">{{ Auth::user()->name }} &nbsp;<i class=" ti-angle-down"></i></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><x-jet-dropdown-link style='color: black' href="{{ route('profile.show') }}">
                            <i class="ti-user"></i> {{ __('Profile') }}
                        </x-jet-dropdown-link></li>

                        <li><!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link style='color: black' href="{{ route('logout') }}" onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                    <i class="icon-power"></i> {{ __('Logout') }}
                                </x-jet-dropdown-link>
                            </form>
                        </li>
                    </ul>
                </li>

                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-bank"></i><span class="hide-menu"> Empresas <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">

                        <li><a href="/empresastcli"><i class="icons-Clouds"></i> Tercerizadas </a></li>
                        <li><a href="/empleadoscli"><i class="icon-people"></i> Empleados </a></li>
                        <li><a href="/empleadoscont"><i class="icon-layers"></i> Empleados Controlados</a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-credit-card-multiple"></i><span class="hide-menu"> Documentos <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/bandejappal/{{ Auth::user()->id_empresa }}"><i class="icon-folder-alt"></i> Bandeja Principal </a></li>
                        <li><a href="/documentoscli"><i class="icon-docs"></i> Documentos </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-library"></i><span class="hide-menu"> Controles <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/controlemptercli"><i class="icon-docs"></i> Controles </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-information"></i><span class="hide-menu"> Informes <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/infocliview/{{ Auth::user()->id_empresa }}"><i class="icons-Inbox-Full"></i> Ver Informe </a></li>

                    </ul>
                </li>

            </ul>
        </nav>
    @endhasRoleId
    @hasRoleId([7])
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="user-pro"> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><span class="hidden-md-down">{{ Auth::user()->name }} &nbsp;<i class=" ti-angle-down"></i></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><x-jet-dropdown-link style='color: black' href="{{ route('profile.show') }}">
                            <i class="ti-user"></i> {{ __('Profile') }}
                        </x-jet-dropdown-link></li>

                        <li><!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link style='color: black' href="{{ route('logout') }}" onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                    <i class="icon-power"></i> {{ __('Logout') }}
                                </x-jet-dropdown-link>
                            </form>
                        </li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-credit-card-multiple"></i><span class="hide-menu">Documentos <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/subdocumentos"><i class="icon-cloud-upload"></i> Subir Documentos </a></li>
                        <li><a href="/documenter"><i class="icon-docs"></i> Documentos </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-library"></i><span class="hide-menu"> Controles <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/ctremperterceriza"><i class="icon-docs"></i> Controles </a></li>
                    </ul>
                </li>

            </ul>
        </nav>
    @endhasRoleId
    @hasRoleId([8])
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="user-pro"> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><span class="hidden-md-down">{{ Auth::user()->name }} &nbsp;<i class=" ti-angle-down"></i></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><x-jet-dropdown-link style='color: black' href="{{ route('profile.show') }}">
                            <i class="ti-user"></i> {{ __('Profile') }}
                        </x-jet-dropdown-link></li>

                        <li><!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-jet-dropdown-link style='color: black' href="{{ route('logout') }}" onclick="event.preventDefault();
                                                        this.closest('form').submit();">
                                    <i class="icon-power"></i> {{ __('Logout') }}
                                </x-jet-dropdown-link>
                            </form>
                        </li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-account-settings-variant"></i><span class="hide-menu"> Usuarios <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/usersview"><i class="icon-user"></i> Usuarios </a></li>
                        <li><a href="/rolesview"><i class="icons-Affiliate"></i> Roles </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-bank"></i><span class="hide-menu"> Empresas <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/empresasview"><i class="icons-Cloud"></i> Empresas Clientes </a></li>
                        <li><a href="/empresastview"><i class="icons-Clouds"></i> Empresas Tercerizadas </a></li>
                        <li><a href="/empleadosview"><i class="icon-people"></i> Empleados </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-credit-card-multiple"></i><span class="hide-menu"> Documentos <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/bandentview"><i class="icon-folder-alt"></i> Bandeja de Entrada </a></li>
                        <li><a href="/documentosview"><i class="icon-docs"></i> Documentos </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-library"></i><span class="hide-menu"> Controles <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/controlesview"><i class="icon-docs"></i> Controles </a></li>
                    </ul>
                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="javascript:void(0)" aria-expanded="false"><i class="mdi mdi-information"></i><span class="hide-menu"> Informes <span class="badge rounded-pill bg-cyan ms-auto">4</span></span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="/informeview"><i class="icons-Inbox-Full"></i> Ver Informes </a></li>
                    </ul>
                </li>

            </ul>
        </nav>
    @endhasRoleId

      <!-- End Sidebar navigation -->
  </div>
  <!-- End Sidebar scroll-->
</aside>
