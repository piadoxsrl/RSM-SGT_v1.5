<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <!-- Tell the browser to be responsive to screen width -->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="keywords"
            content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
        <meta name="description"
            content="RSM SGT, admin dashboard, Sistema de Gestión de Tercerización">
        <meta name="robots" content="noindex,nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield("titulo","Inicio") | RSM-UY SGT</title>
        <!-- Favicon-->
        <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/x-icon">

        <!-- Custom CSS -->
        <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/dash/dist/css/pages/inbox.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/dash/dist/css/pages/stylish-tooltip.css') }}" rel="stylesheet">


        <!--PIKADAY-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/css/pikaday.css')}}" />
        <!-- DATATABLE-->
        <link rel="stylesheet" type="text/css" href="{{asset('assets/dash/dist/extra-libs/DataTables/datatables.min.css')}}" />

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
        <script src="{{ asset('assets/dash/assets/icons/font-awesome/6.2.1/js/all.js') }}" ></script>
        <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
        <script src="{{ asset('assets/dash/dist/extra-libs/tinymce/js/tinymce/tinymce.min.js') }}"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                tinymce.init({
                    selector: '#editor',
                    menubar: false,
                    readonly: @json($modoSoloLectura ?? false),
                    plugins: 'lists advlist',
                    extended_valid_elements: 'u,span[style]',
                    toolbar: 'fontfamily fontsize | bold italic underline | forecolor backcolor | bullist numlist',
                    font_size_formats: '8pt 10pt 12pt 14pt 18pt 24pt 36pt',
                    font_family_formats: 'Arial=arial,helvetica,sans-serif; Courier New=courier new,courier,monospace; Georgia=georgia,palatino,serif; Times New Roman=times new roman,times,serif; Tahoma=tahoma,arial,helvetica,sans-serif; Verdana=verdana,geneva,sans-serif',

                    statusbar: false,
                    forced_root_block: 'p',
                    formats: {
                    fontfamily: { inline: 'span', styles: { 'font-family': '%value' } },
                    fontsize: { inline: 'span', styles: { 'font-size': '%value' } }
                    },
                    valid_styles: {
                        '*': 'font-family,font-size,color,background-color,text-decoration'
                    },
                    content_style: `
                        body { font-family: Arial, sans-serif; font-size: 14px; }
                        p { margin-top: 0; margin-bottom: 12px; line-height: 1.6; }
                    `
                });
            });
        </script>
        <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}" ></script>
        @livewireStyles
        <style>
            /* Animación de pulso para el ícono */
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.2); }
                100% { transform: scale(1); }
            }

            /* Opcional: animación de entrada desde arriba usando Animate.css si no lo tienes instalado */
            .animate__animated { animation-duration: 0.8s; }
        </style>
        <style type="text/css">
            .highcharts-figure,
            .highcharts-data-table table {
                min-width: 310px;
                max-width: 800px;
                margin: 1em auto;
            }

            #container {
                height: 400px;
            }

            .highcharts-data-table table {
                font-family: Verdana, sans-serif;
                border-collapse: collapse;
                border: 1px solid #ebebeb;
                margin: 10px auto;
                text-align: center;
                width: 100%;
                max-width: 500px;
            }

            .highcharts-data-table caption {
                padding: 1em 0;
                font-size: 1.2em;
                color: #555;
            }

            .highcharts-data-table th {
                font-weight: 600;
                padding: 0.5em;
            }

            .highcharts-data-table td,
            .highcharts-data-table th,
            .highcharts-data-table caption {
                padding: 0.5em;
            }

            .highcharts-data-table thead tr,
            .highcharts-data-table tr:nth-child(even) {
                background: #f8f8f8;
            }

            .highcharts-data-table tr:hover {
                background: #f1f7ff;
            }

        </style>
        <style>
            /* Contenedor de la paginación */
            .pagination-container {
                text-align: center;
                margin-top: 20px;
            }

            /* Estilo de los enlaces de paginación */
            .pagination-link {
                display: inline-block;
                padding: 10px 15px;
                margin: 0 5px;
                font-size: 16px;
                text-decoration: none;
                color: #007bff; /* Color del enlace */
                border: 1px solid #ddd;
                border-radius: 4px;
                transition: background-color 0.3s ease;
            }

            /* Efecto hover para los enlaces */
            .pagination-link:hover {
                background-color: #007bff;
                color: #fff;
            }

            /* Estilo para cuando el enlace está desactivado */
            .pagination-link[disabled] {
                color: #aaa;
                cursor: not-allowed;
                border-color: #ddd;
            }
        </style>
        <style>
            p  {
                margin: 10px auto;
                padding: 5px;

                font: normal 13px arial, helvetica, sans-serif;
            }
            p#normal  {
                white-space: normal;
            }
            p#pre  {
                white-space: pre;
            }
            p#nowrap  {
                white-space: nowrap;
            }
            p#prewrap  {
                white-space: pre-wrap;
            }
            p#preline  {
                white-space: pre-line;
            }
        </style>
        <style>
            .ocultar-prioridad {
                display: none !important;
            }
        </style>
        <style>
            .platform-version {
                font-size: 0.9em;
                color: #666;
                font-weight: bold;
            }
        </style>
        <style>
            .ayuda-contenedor {
                position: relative; /* Es el punto de referencia para el mensaje */
                display: inline-block; /* Se ajusta al tamaño del contenido */
            }

            .ayuda-mensaje {
                visibility: hidden; /* Oculta el mensaje por defecto */
                width: 250px; /* Ancho del cuadro de mensaje */
                background-color: #01c0c8;
                color: #fff;
                text-align: left; /* **Aquí es donde se alinea el texto a la izquierda** */
                border-radius: 6px;
                padding: 10px;
                position: absolute;
                z-index: 1;
                bottom: 125%; /* Posiciona el mensaje encima del ícono */
                left: 50%; /* Intenta centrarlo horizontalmente */
                transform: translateX(-50%); /* Lo mueve para centrarlo perfectamente */
                opacity: 0; /* Lo hace invisible para una transición suave */
                transition: opacity 0.3s, visibility 0s 0.3s; /* Animación de entrada y salida */
            }

            /* Para la flecha del mensaje (opcional, pero mejora el diseño) */
            .ayuda-mensaje::after {
                content: "";
                position: absolute;
                top: 100%; /* La flecha se posiciona debajo del mensaje */
                left: 50%;
                margin-left: -5px; /* Centra la flecha */
                border-width: 5px;
                border-style: solid;
                border-color: #333 transparent transparent transparent;
            }

            /* Cuando se pasa el cursor sobre el contenedor, muestra el mensaje */
            .ayuda-contenedor:hover .ayuda-mensaje {
                visibility: visible;
                opacity: 1;
                transition-delay: 0s; /* Muestra el mensaje inmediatamente al entrar */
            }
        </style>

    </head>
<body class="horizontal-nav skin-megna fixed-layout">
    <script src="{{ asset('assets/dash/assets/node_modules/highcharts/code/highcharts.js') }}" ></script>
    <script src="{{ asset('assets/dash/assets/node_modules/highcharts/code/modules/exporting.js') }}" ></script>
    <script src="{{ asset('assets/dash/assets/node_modules/highcharts/code/modules/export-data.js') }}" ></script>
    <script src="{{ asset('assets/dash/assets/node_modules/highcharts/code/modules/accessibility.js') }}" ></script>

    <!-- ============================================================== -->
    <!-- Preloader - style you can find in spinners.css -->

    <!-- ==============================================================
    <div class="preloader">
        <div class="loader">
            <div class="loader__figure"></div>
            <p class="loader__label">RSM-UY SGT SYSTEM</p>
        </div>
    </div>
    -->

    <!-- ============================================================== -->
    <!-- Main wrapper - style you can find in pages.scss -->
    <!-- ============================================================== -->
    <div id="main-wrapper">
        <!-- ============================================================== -->
        <!-- Topbar header - style you can find in pages.scss -->
        <!-- ============================================================== -->
        @include("theme.header")
        <!-- ============================================================== -->
        <!-- End Topbar header -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        @include("theme.aside")

        <!-- ============================================================== -->
        <!-- End Left Sidebar - style you can find in sidebar.scss  -->
        <!-- ============================================================== -->
        <!-- ============================================================== -->
        <!-- Page wrapper  -->
        <!-- ============================================================== -->

        <!-- ============================================================== -->
        <!-- End Page wrapper  -->
        <!-- ============================================================== -->


        @yield("contenido")

        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->

        @include("theme.footerdash")

        @stack('modals')
        @livewireScripts
        @stack('js')
        {{-- <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}" ></script> --}}
        <script src="{{asset('assets/dash/dist/extra-libs/multicheck/datatable-checkbox-init.js')}}"></script>
        <script src="{{asset('assets/dash/dist/extra-libs/multicheck/jquery.multicheck.js')}}"></script>
        <script src="{{asset('assets/dash/dist/extra-libs/DataTables/datatables.min.js')}}" defer></script>
         <!-- pikaday assets\dash\assets\node_modules\pikaday-->
        <script src="{{asset('assets/dash/assets/node_modules/pikaday/moment.js')}}"></script>
        <script src="{{asset('assets/dash/assets/node_modules/pikaday/pikaday.js')}}"></script>
        <!--stickey kit -->
        <script src="{{ asset('assets/dash/assets/node_modules/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
        <script src="{{ asset('assets/dash/assets/node_modules/sparkline/jquery.sparkline.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.10.4/dist/cdn.min.js" defer></script>
        <script type="text/javascript">
               //Usuarios
               window.addEventListener('close-modal_usuario', event =>{
                   $('#addUsuarioModal').modal('hide');
                   $('#editUsuarioModal').modal('hide');
                   $('#deleteUsuarioModal').modal('hide');
                   $('#restaurarUsuarioModal').modal('hide');
                   $('#permisosUsuarioModal').modal('hide');
               });
               window.addEventListener('show-crear-usuario-modal', event =>{
                            $('#addUsuarioModal').modal('show');
                });
               window.addEventListener('show-edit-usuario-modal', event =>{
                   $('#editUsuarioModal').modal('show');
               });
               window.addEventListener('show-deleteusuario-confirmation-modal', event =>{
                   $('#deleteUsuarioModal').modal('show');
               });
               window.addEventListener('show-restaurarusuario-confirmation-modal', event =>{
                   $('#restaurarUsuarioModal').modal('show');
               });
               window.addEventListener('show-permisosusuario-confirmation-modal', event =>{
                   $('#permisosUsuarioModal').modal('show');
               });
               window.addEventListener('show-view-usuario-modal', event =>{
                   $('#viewUsuarioModal').modal('show');
               });

               //Roles
                window.addEventListener('close-modal_rol', event =>{
                        $('#addRolModal').modal('hide');
                        $('#editRolModal').modal('hide');
                        $('#deleteRolModal').modal('hide');
                        $('#restaurarRolModal').modal('hide');
                    });
                window.addEventListener('show-crear-rol-modal', event =>{
                            $('#addRolModal').modal('show');
                    });
                window.addEventListener('show-edit-rol-modal', event =>{
                            $('#editRolModal').modal('show');
                    });
                window.addEventListener('show-deleterol-confirmation-modal', event =>{
                            $('#deleteRolModal').modal('show');
                    });
                window.addEventListener('show-restaurarrol-confirmation-modal', event =>{
                            $('#restaurarRolModal').modal('show');
                    });
                window.addEventListener('show-view-rol-modal', event =>{
                            $('#viewRolModal').modal('show');
                    });

                //Permisos
                window.addEventListener('close-modal_rol', event =>{
                        $('#addPermisoModal').modal('hide');
                        $('#editPermisoModal').modal('hide');
                        $('#deletePermisoModal').modal('hide');
                        $('#restaurarPermisoModal').modal('hide');
                    });
                window.addEventListener('show-crear-permiso-modal', event =>{
                            $('#addPermisoModal').modal('show');
                    });
                window.addEventListener('show-edit-permiso-modal', event =>{
                            $('#editPermisoModal').modal('show');
                    });
                window.addEventListener('show-deletepermiso-confirmation-modal', event =>{
                            $('#deletePermisoModal').modal('show');
                    });
                window.addEventListener('show-restaurarpermiso-confirmation-modal', event =>{
                            $('#restaurarPermisoModal').modal('show');
                    });
                window.addEventListener('show-view-permiso-modal', event =>{
                            $('#viewPermisoModal').modal('show');
                    });

                //Empresa Cliente
                window.addEventListener('close-modal_empresa', event =>{
                            $('#addEmpresaModal').modal('hide');
                            $('#editEmpresaModal').modal('hide');
                            $('#deleteEmpresaModal').modal('hide');
                            $('#restaurarEmpresaModal').modal('hide');
                });
                window.addEventListener('show-crear-empresa-modal', event =>{
                            $('#addEmpresaModal').modal('show');
                });
                window.addEventListener('show-edit-empresa-modal', event =>{
                            $('#editEmpresaModal').modal('show');
                });
                window.addEventListener('show-deleteempresa-confirmation-modal', event =>{
                            $('#deleteEmpresaModal').modal('show');
                });
                window.addEventListener('show-restaurarempresa-confirmation-modal', event =>{
                            $('#restaurarEmpresaModal').modal('show');
                    });
                window.addEventListener('show-view-empresa-modal', event =>{
                            $('#viewEmpresaModal').modal('show');
                });

                //Empresa Tercerizada
                window.addEventListener('close-modal_empresat', event =>{
                            $('#addEmpresatModal').modal('hide');
                            $('#editEmpresatModal').modal('hide');
                            $('#deleteEmpresatModal').modal('hide');
                            $('#restaurarEmpresatModal').modal('hide');
                });
                window.addEventListener('show-crear-empresat-modal', event =>{
                            $('#addEmpresatModal').modal('show');
                });
                window.addEventListener('show-edit-empresat-modal', event =>{
                            $('#editEmpresatModal').modal('show');
                });
                window.addEventListener('show-deleteempresat-confirmation-modal', event =>{
                            $('#deleteEmpresatModal').modal('show');
                });
                window.addEventListener('show-restaurarempresat-confirmation-modal', event =>{
                            $('#restaurarEmpresatModal').modal('show');
                    });
                window.addEventListener('show-view-empresat-modal', event =>{
                            $('#viewEmpresatModal').modal('show');
                });

                //Tipo Control
                window.addEventListener('close-modal_tipo_control', event =>{
                            $('#addTipo_ControlModal').modal('hide');
                            $('#editTipo_ControlModal').modal('hide');
                            $('#deleteTipo_ControlModal').modal('hide');
                            $('#restaurarTipo_ControlModal').modal('hide');
                });
                window.addEventListener('show-crear-tipo_control-modal', event =>{
                            $('#addTipo_ControlModal').modal('show');
                });
                window.addEventListener('show-edit-tipo_control-modal', event =>{
                            $('#editTipo_ControlModal').modal('show');
                });
                window.addEventListener('show-deletetipo_control-confirmation-modal', event =>{
                            $('#deleteTipo_ControlModal').modal('show');
                });
                window.addEventListener('show-restaurartipo_control-confirmation-modal', event =>{
                            $('#restaurarTipo_ControlModal').modal('show');
                    });
                window.addEventListener('show-view-tipo_control-modal', event =>{
                            $('#viewTipo_ControlModal').modal('show');
                });

                //Tipo Sub Control
                window.addEventListener('close-modal_tipo_subcontrol', event =>{
                            $('#addTipo_SubControlModal').modal('hide');
                            $('#editTipo_SubControlModal').modal('hide');
                            $('#deleteTipo_SubControlModal').modal('hide');
                            $('#restaurarTipo_SubControlModal').modal('hide');
                });
                window.addEventListener('show-crear-tipo_subcontrol-modal', event =>{
                            $('#addTipo_SubControlModal').modal('show');
                });
                window.addEventListener('show-edit-tipo_subcontrol-modal', event =>{
                            $('#editTipo_SubControlModal').modal('show');
                });
                window.addEventListener('show-deletetipo_subcontrol-confirmation-modal', event =>{
                            $('#deleteTipo_SubControlModal').modal('show');
                });
                window.addEventListener('show-restaurartipo_subcontrol-confirmation-modal', event =>{
                            $('#restaurarTipo_SubControlModal').modal('show');
                    });
                window.addEventListener('show-view-tipo_subcontrol-modal', event =>{
                            $('#viewTipo_SubControlModal').modal('show');
                });

                //Tipo Documento
                window.addEventListener('close-modal_tipo_documento', event =>{
                            $('#addTipo_DocumentoModal').modal('hide');
                            $('#editTipo_DocumentoModal').modal('hide');
                            $('#deleteTipo_DocumentoModal').modal('hide');
                            $('#restaurarTipo_DocumentoModal').modal('hide');
                });
                window.addEventListener('show-crear-tipo_documento-modal', event =>{
                            $('#addTipo_DocumentoModal').modal('show');
                });
                window.addEventListener('show-edit-tipo_documento-modal', event =>{
                            $('#editTipo_DocumentoModal').modal('show');
                });
                window.addEventListener('show-deletetipo_documento-confirmation-modal', event =>{
                            $('#deleteTipo_DocumentoModal').modal('show');
                });
                window.addEventListener('show-restaurartipo_documento-confirmation-modal', event =>{
                            $('#restaurarTipo_DocumentoModal').modal('show');
                    });
                window.addEventListener('show-view-tipo_documento-modal', event =>{
                            $('#viewTipo_DocumentoModal').modal('show');
                });

                //Empleado
                window.addEventListener('close-modal_empleado', event =>{
                            $('#addEmpleadoModal').modal('hide');
                            $('#editEmpleadoModal').modal('hide');
                            $('#deleteEmpleadoModal').modal('hide');
                            $('#restaurarEmpleadoModal').modal('hide');
                });
                window.addEventListener('show-crear-empleado-modal', event =>{
                            $('#addEmpleadoModal').modal('show');
                });
                window.addEventListener('show-edit-empleado-modal', event =>{
                            $('#editEmpleadoModal').modal('show');
                });
                window.addEventListener('show-deleteempleado-confirmation-modal', event =>{
                            $('#deleteEmpleadoModal').modal('show');
                });
                window.addEventListener('show-restaurarempleado-confirmation-modal', event =>{
                            $('#restaurarEmpleadoModal').modal('show');
                    });
                window.addEventListener('show-view-empleado-modal', event =>{
                            $('#viewEmpleadoModal').modal('show');
                });

                //Categoría
                window.addEventListener('close-modal_categoria', event =>{
                            $('#addCategoriaModal').modal('hide');
                            $('#editCategoriaModal').modal('hide');
                            $('#deleteCategoriaModal').modal('hide');
                            $('#restaurarCategoriaModal').modal('hide');
                });
                window.addEventListener('show-crear-categoria-modal', event =>{
                            $('#addCategoriaModal').modal('show');
                });
                window.addEventListener('show-edit-categoria-modal', event =>{
                            $('#editCategoriaModal').modal('show');
                });
                window.addEventListener('show-deletecategoria-confirmation-modal', event =>{
                            $('#deleteCategoriaModal').modal('show');
                });
                window.addEventListener('show-restaurarcategoria-confirmation-modal', event =>{
                            $('#restaurarCategoriaModal').modal('show');
                    });
                window.addEventListener('show-view-categoria-modal', event =>{
                            $('#viewCategoriaModal').modal('show');
                });

                //Grupo - Convenios
                window.addEventListener('close-modal_grupo_convenios', event =>{
                            $('#addGrupo_ConvenioModal').modal('hide');
                            $('#editGrupo_ConvenioModal').modal('hide');
                            $('#deleteGrupo_ConvenioModal').modal('hide');
                            $('#restaurarGrupo_ConvenioModal').modal('hide');
                });
                window.addEventListener('show-crear-grupo_convenios-modal', event =>{
                            $('#addGrupo_ConvenioModal').modal('show');
                });
                window.addEventListener('show-edit-grupo_convenios-modal', event =>{
                            $('#editGrupo_ConvenioModal').modal('show');
                });
                window.addEventListener('show-deletegrupo_convenios-confirmation-modal', event =>{
                            $('#deleteGrupo_ConvenioModal').modal('show');
                });
                window.addEventListener('show-restaurargrupo_convenios-confirmation-modal', event =>{
                            $('#restaurarGrupo_ConvenioModal').modal('show');
                    });
                window.addEventListener('show-view-grupo_convenios-modal', event =>{
                            $('#viewGrupo_ConvenioModal').modal('show');
                });

                //Convenios
                window.addEventListener('close-modal_convenios', event =>{
                            $('#addConvenioModal').modal('hide');
                            $('#editConvenioModal').modal('hide');
                            $('#deleteConvenioModal').modal('hide');
                            $('#restaurarConvenioModal').modal('hide');
                });
                window.addEventListener('show-crear-convenios-modal', event =>{
                            $('#addConvenioModal').modal('show');
                });
                window.addEventListener('show-edit-convenios-modal', event =>{
                            $('#editConvenioModal').modal('show');
                });
                window.addEventListener('show-deleteconvenios-confirmation-modal', event =>{
                            $('#deleteConvenioModal').modal('show');
                });
                window.addEventListener('show-restaurarconvenios-confirmation-modal', event =>{
                            $('#restaurarConvenioModal').modal('show');
                    });
                window.addEventListener('show-view-convenios-modal', event =>{
                            $('#viewConvenioModal').modal('show');
                });

                //Logs
                window.addEventListener('close-modal_Logs', event =>{
                            $('#reporteLogsModal').modal('hide');
                            $('#editLogModal').modal('hide');
                            $('#deleteLogModal').modal('hide');
                            $('#restaurarLogModal').modal('hide');
                });
                window.addEventListener('show-reporte-Logs-modal', event =>{
                            $('#reporteLogsModal').modal('show');
                });
                window.addEventListener('show-edit-Logs-modal', event =>{
                            $('#editLogModal').modal('show');
                });
                window.addEventListener('show-deleteLogs-confirmation-modal', event =>{
                            $('#deleteLogModal').modal('show');
                });
                window.addEventListener('show-restaurarLogs-confirmation-modal', event =>{
                            $('#restaurarLogModal').modal('show');
                    });
                window.addEventListener('show-view-Logs-modal', event =>{
                            $('#viewLogModal').modal('show');
                });

                //Windows
                window.onscroll = function(ev) {
                        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight) {
                            window.livewire.emit('load-more');
                        }
            };
        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
             $(document).ready(function() {
                $('#zero_config').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,

                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_confige').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configi').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configc').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            // Material Date picker
            $('#mdate').bootstrapMaterialDatePicker({ weekStart: 0, time: false });
            $('#timepicker').bootstrapMaterialDatePicker({ format: 'HH:mm', time: true, date: false });
            $('#date-format').bootstrapMaterialDatePicker({ format: 'dddd DD MMMM YYYY - HH:mm' });

            $('#min-date').bootstrapMaterialDatePicker({ format: 'DD/MM/YYYY HH:mm', minDate: new Date() });
            // Clock pickers
            $('#single-input').clockpicker({
                placement: 'bottom',
                align: 'left',
                autoclose: true,
                'default': 'now'
            });
            $('.clockpicker').clockpicker({
                donetext: 'Done',
            }).find('input').change(function() {
                console.log(this.value);
            });
            $('#check-minutes').click(function(e) {
                // Have to stop propagation here
                e.stopPropagation();
                input.clockpicker('show').clockpicker('toggleView', 'minutes');
            });
            if (/mobile/i.test(navigator.userAgent)) {
                $('input').prop('readOnly', true);
            }
            // Colorpicker
            $(".colorpicker").asColorPicker();
            $(".complex-colorpicker").asColorPicker({
                mode: 'complex'
            });
            $(".gradient-colorpicker").asColorPicker({
                mode: 'gradient'
            });
            // Date Picker
            jQuery('.mydatepicker, #datepicker').datepicker();
            jQuery('#datepicker-autoclose').datepicker({
                autoclose: true,
                todayHighlight: true
            });
            jQuery('#date-range').datepicker({
                toggleActive: true
            });
            jQuery('#datepicker-inline').datepicker({
                todayHighlight: true
            });
            // -------------------------------
            // Start Date Range Picker
            // -------------------------------

            // Basic Date Range Picker
            $('.daterange').daterangepicker();

            // Date & Time
            $('.datetime').daterangepicker({
                timePicker: true,
                timePickerIncrement: 30,
                locale: {
                    format: 'MM/DD/YYYY h:mm A'
                }
            });

            //Calendars are not linked
            $('.timeseconds').daterangepicker({
                timePicker: true,
                timePickerIncrement: 30,
                timePicker24Hour: true,
                timePickerSeconds: true,
                locale: {
                    format: 'MM-DD-YYYY h:mm:ss'
                }
            });

            // Single Date Range Picker
            $('.singledate').daterangepicker({
                singleDatePicker: true,
                showDropdowns: true
            });

            // Auto Apply Date Range
            $('.autoapply').daterangepicker({
                autoApply: true,
            });

            // Calendars are not linked
            $('.linkedCalendars').daterangepicker({
                linkedCalendars: false,
            });

            // Date Limit
            $('.dateLimit').daterangepicker({
                dateLimit: {
                    days: 7
                },
            });

            // Show Dropdowns
            $('.showdropdowns').daterangepicker({
                showDropdowns: true,
            });

            // Show Week Numbers
            $('.showweeknumbers').daterangepicker({
                showWeekNumbers: true,
            });

            $('.dateranges').daterangepicker({
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                }
            });

            // Always Show Calendar on Ranges
            $('.shawCalRanges').daterangepicker({
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
                },
                alwaysShowCalendars: true,
            });

            // Top of the form-control open alignment
            $('.drops').daterangepicker({
                drops: "up" // up/down
            });

            // Custom button options
            $('.buttonClass').daterangepicker({
                drops: "up",
                buttonClasses: "btn",
                applyClass: "btn-info",
                cancelClass: "btn-danger"
            });

            jQuery('#date-range').datepicker({
                toggleActive: true
            });
            jQuery('#datepicker-inline').datepicker({
                todayHighlight: true
            });

            // Daterange picker
            $('.input-daterange-datepicker').daterangepicker({
                buttonClasses: ['btn', 'btn-sm'],
                applyClass: 'btn-danger',
                cancelClass: 'btn-inverse'
            });
            $('.input-daterange-timepicker').daterangepicker({
                timePicker: true,
                format: 'MM/DD/YYYY h:mm A',
                timePickerIncrement: 30,
                timePicker12Hour: true,
                timePickerSeconds: false,
                buttonClasses: ['btn', 'btn-sm'],
                applyClass: 'btn-danger',
                cancelClass: 'btn-inverse'
            });
            $('.input-limit-datepicker').daterangepicker({
                format: 'MM/DD/YYYY',
                minDate: '06/01/2015',
                maxDate: '06/30/2015',
                buttonClasses: ['btn', 'btn-sm'],
                applyClass: 'btn-danger',
                cancelClass: 'btn-inverse',
                dateLimit: {
                    days: 6
                }
            });
        </script>
        <script>
            var picker = new Pikaday({
            field: document.getElementById('fecha_ingreso'),
            i18n: {
                previousMonth : 'Anterior',
                nextMonth     : 'Siguiente',
                months        : ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
                weekdays      : ['Domingo','Lunes','Martes','Miércoles','Jueves','Viernes','Sábado'],
                weekdaysShort : ['Dom','Lun','Mar','Mie','Jue','Vie','Sáb']
            },
            firstDay: 1,
            minDate: new Date(),
            format: 'YYYY-MM-DD',
            onSelect: function(date) {
                field.value = this.getMoment().format('YYYY-MM-DD');
            }
            });
        </script>
        <script>
            var picker = new Pikaday({
            field: document.getElementById('periododoc'),
            format: 'MM-yyyy',
            selectMonths:true,
            selectYears:true,
            onSelect: function(date) {
                field.value = this.getMoment().format('MM-yyyy');
            }
            });
        </script>
        <script>
            var picker = new Pikaday({
            field: document.getElementById('periodocon'),
            format: 'MM-yyyy',
            selectMonths:true,
            selectYears:true,
            onSelect: function(date) {
                field.value = this.getMoment().format('MM-yyyy');
            }
            });
        </script>
        <script>
            var picker = new Pikaday({
            field: document.getElementById('periodocat'),
            format: 'MM-yyyy',
            selectMonths:true,
            selectYears:true,
            onSelect: function(date) {
                field.value = this.getMoment().format('MM-yyyy');
            }
            });
        </script>
        <script>
            var picker = new Pikaday({
            field: document.getElementById('periodo'),
            format: 'MM-yyyy',
            selectMonths:true,
            selectYears:true,
            onSelect: function(date) {
                field.value = this.getMoment().format('MM-yyyy');
            }
            });
        </script>
        <script>
            $(function(){
                $('#seleccionar-todos').change(function() {
                    $('#listado > input[type=checkbox]').prop('checked', $(this).is(':checked'));
                });
            });
        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configinfo').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configterdoc').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        "order": [[0, 'asc']],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configterempl').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        "order": [[0, 'asc']],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configterdocar').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        "order": [[0, 'asc']],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configsp').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        "order": [[0, 'asc']],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configspc').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": false,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configspc2').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        "order": [[0, 'asc']],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }
                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configspe').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": true,
                        "responsive": true,
                        stateSave: true,
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
             $(document).ready(function() {
                $('#zero_configsec').DataTable({
                        "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100, 200]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        buttons: [ 'pdf' ],
                        dom: 'Blfrtip',
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js"></script>
    </div>
</body>

</html>
