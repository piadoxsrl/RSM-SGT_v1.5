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
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('assets/images/favicon.png') }}">
    <!-- This page CSS -->
    <!-- chartist CSS -->
    <link href="{{ asset('assets/dash/assets/node_modules/morrisjs/morris.css') }}" rel="stylesheet">
    <!--Toaster Popup message CSS
    <link href="{{ asset('assets/dash/assets/node_modules/toast-master/css/jquery.toast.css') }}" rel="stylesheet">
        -->
    <!-- DATAPICKER-->
    <link href="{{ asset('assets/dash/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}" rel="stylesheet">
    <!-- Page plugins css -->
    <link href="{{ asset('assets/dash/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.css') }}" rel="stylesheet">
    <!-- Color picker plugins css -->
    <link href="{{ asset('assets/dash/assets/node_modules/jquery-asColorPicker-master/dist/css/asColorPicker.css') }}" rel="stylesheet">
    <!-- Date picker plugins css -->
    <link href="{{ asset('assetst/dash/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" rel="stylesheet" type="text/css" />
    <!-- Daterange picker plugins css -->
    <link href="{{ asset('assets/dash/assets/node_modules/timepicker/bootstrap-timepicker.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/assets/node_modules/bootstrap-daterangepicker/daterangepicker.css') }}" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- Dashboard 1 Page CSS -->
    <link href="{{ asset('assets/dash/dist/css/pages/dashboard1.css') }}" rel="stylesheet">
    <!-- page css -->
    <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/dist/css/pages/icon-page.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/dash/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/dash/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css') }}">
    <!-- Footable CSS -->
    <link href="{{ asset('assets/dash/assets/node_modules/footable/css/footable.bootstrap.min.css') }}" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="{{ asset('assets/dash/dist/css/style.min.css') }}" rel="stylesheet">
    <!-- page css -->
    <link href="{{ asset('assets/dash/dist/css/pages/footable-page.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/assets/icons/font-awesome/6.2.1/css/all.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/dash/assets/icons/css/material-design-iconic-font/materialdesignicons.min.css') }}" media="all" rel="stylesheet" type="text/css" />
    <!--PIKADAY-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/css/pikaday.css')}}">
    <!-- DATATABLE-->
    <link rel="stylesheet" type="text/css" href="{{asset('assets/dash/dist/extra-libs/DataTables/datatables.min.css')}}"/>
    <script type="text/javascript" language="javascript" src="{{asset('assets/dash/dist/extra-libs/DataTables/dataTables.js')}}"></script>
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->
    <!-- Scripts alpinejs -->
    <script defer src="https://unpkg.com/alpinejs@3.10.4/dist/cdn.min.js"></script>

    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- JQuery -->
    <script src="{{ asset('assets/js/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery-3.6.1.min.map') }}"></script>

    <script src="{{ asset('assets/dash/assets/icons/font-awesome/6.2.1/js/all.js') }}"></script>
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/1.9.2/tailwind.min.css" integrity="sha512-l7qZAq1JcXdHei6h2z8h8sMe3NbMrmowhOl+QkP3UhifPpCW2MC4M0i26Y8wYpbz1xD9t61MLT9L1N773dzlOA==" crossorigin="anonymous" />
    -->
    <style>
            .page-item.active .page-link {
                background-color: lightgrey !important;
                border: 1px solid black;
            }
            .page-link {
                color: black !important;
            }
    </style>
    @livewireStyles

</head>

<body class="horizontal-nav skin-megna fixed-layout">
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


        {{ $slot }}
        @include("theme.asidelat")
        <!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->

        @include("theme.footerdash")

        @stack('modals')
        @livewireScripts
        <script src="{{asset('assets/dash/dist/extra-libs/multicheck/datatable-checkbox-init.js')}}"></script>
        <script src="{{asset('assets/dash/dist/extra-libs/multicheck/jquery.multicheck.js')}}"></script>
        <script src="{{asset('assets/dash/dist/extra-libs/DataTables/datatables.min.js')}}"></script>
         <!-- pikaday assets\dash\assets\node_modules\pikaday-->
        <script src="{{asset('assets/dash/assets/node_modules/pikaday/moment.js')}}"></script>
        <script src="{{asset('assets/dash/assets/node_modules/pikaday/pikaday.js')}}"></script>
        <script type="text/javascript">
               //Usuarios
               window.addEventListener('close-modal_usuario', event =>{
                   $('#editUsuarioModal').modal('hide');
                   $('#deleteUsuarioModal').modal('hide');
                   $('#restaurarUsuarioModal').modal('hide');
                   $('#permisosUsuarioModal').modal('hide');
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
                        "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel'
                        ],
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
                        "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel'
                        ],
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
                $('#zero_configempl').DataTable({
                        lengthMenu: [[10, 30, 50, 100,], [10, 30, 50, 100]],
                        paging: false,
                        searching: true,
                        ordering: true,
                        info: false,
                        autoWidth: false,
                        responsive: true,
                        lengthChange: true,

                        pageLength: 10,
                        pagingType: 'first_last_numbers',

                        stateSave: true,
                        searchPanes:{
                            layout: 'columns-4',
                            viewTotal: true,
                            columns: [5, 8, 9, 6],
                        },
                        dom: 'Bfrtip',
                        buttons: [
                            'copyHtml5',
                            'excelHtml5',
                        ],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        },
                        initComplete: function () {
                            $(".buttons-pdf").html("<span class='fa fa-file-pdf-o'/>")
                            $(".buttons-pdf").addClass("btn btn-danger");
                            $(".buttons-pdf").attr("title", "Exportar a PDF");
                            $(".buttons-pdf").tooltip({
                            placement:'right',
                                            });
                            $('.buttons-excel').html('<span class="fa fa-file-excel-o" />')
                            $('.buttons-excel').addClass("btn btn-success");
                            $(".buttons-excel").attr("title", "Exportar a Excel");
                            $(".buttons-excel").tooltip({
                            placement:'bottom',
                                            });
                            $('.buttons-copy').html('<span class="fa fa-copy" />')
                            $('.buttons-copy').addClass("btn btn-info");
                            $(".buttons-copy").attr("title", "Copiar al Portapapeles");
                            $(".buttons-copy").tooltip({
                            placement:'bottom',
                            });
                    }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_prueba').DataTable({
                        "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                        "paging": false,
                        "searching": true,
                        "ordering": true,
                        "info": false,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        dom: 'BPfrtip',
                            buttons: [
                                    'copyHtml5',
                                    'excelHtml5'
                        ],
                        "order": [[ 0, "desc" ]],
                        columns: [{ type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: false},
                                        { type: null, orderable: true, searchable: true, visible: false}],
                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        },
                        lengthChange: true,
                        pageLength: 10,
                        pagingType: 'first_last_numbers',
                        stateSave: false,
                        searchPanes:{
                            layout: 'columns-4',
                            viewTotal: true,
                            columns: [5, 8, 9, 6],
                        }
                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table                   *
             ****************************************/
            $(document).ready(function() {
                $('#zero_configse').DataTable({
                        "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                        "paging": true,
                        "searching": true,
                        "ordering": true,
                        "info": true,
                        "autoWidth": false,
                        "responsive": true,
                        stateSave: true,
                        dom: 'Bfrtip',
                        buttons: [
                            'copy', 'csv', 'excel'
                        ],
                        "processing": true,
                        "serverSide": true,
                        "ajax":{
                                "url": "{{ url('admempleados') }}",
                                "dataType": "json",
                                "type": "POST",
                                "data":{ _token: "{{csrf_token()}}"}
                            },
                        "columns": [
                            { "data": "ID_EMPLEADO" },
                            { "data": "NOMBRE" },
                            { "data": "APELLIDOS" },
                            { "data": "CI" },
                            { "data": "ID_EMPRESA" },
                            { "data": "EMPRESA" },
                            { "data": "INGRESO" },
                            { "data": "EGRESO" }
                        ],

                        language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                        }

                });
            } );

        </script>
        <script>
            /****************************************
             *       Basic Table AJAX               *
             ****************************************/
            $(document).ready(function(){
                $('#datatableajax').DataTable({
                    "lengthMenu": [[10, 30, 50, 100,], [10, 30, 50, 100]],
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    stateSave: true,
                    processing: true,
                    serverSide: true,
                    order: [[ 0, "desc" ]],
                    ajax: "{{ url('empleados-data') }}",
                    columns: [
                        { data: 'NOMBRE' },
                        { data: 'APELLIDO' },
                        { data: 'CI' },
                        { data: 'NOMBRE_EMPRESA' },
                        { data: 'INGRESO' },
                        { data: 'EGRESO' },
                        { data: "actions",orderable:false, searchable:false }
                    ],
                    dom: 'Bfrtip',
                    buttons: [
                            'copy', 'csv', 'excel'
                    ],
                    language: {
                                    url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                    }
                });

            });
        </script>
        <script>
            /****************************************
             *       Basic Table EXT               *
             ****************************************/
            $(document).ready(function(){
                $('#Extension').DataTable(
                    {
                            dom: 'BPfrtip',
                            buttons: [
                                    'copyHtml5',
                                    'excelHtml5'

                                ],
                                columnDefs: [ {
                                    targets: [ 0 ],
                                    orderData: [ 9, 0 ]
                                }],
                                "order": [[ 0, "desc" ]],
                                columns: [{ type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                            { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: true},
                                        { type: null, orderable: true, searchable: true, visible: false},
                                        { type: null, orderable: true, searchable: true, visible: false}],
                                info: true,
                                language:
                                {
                                    decimal: '.',
                                    emptyTable: 'No hay datos disponibles en la tabla',
                                    info: 'Mostrando_START_ a_END_ de_TOTAL_ filas',
                                    infoEmpty: 'Mostrando 0 a 0 de 0 filas',
                                    infoFiltered: '(filtrado de_MAX_ total filas',
                                    lengthMenu: 'Muestra_MENU_ filas',
                                    loadingRecords: 'Cargando...',
                                    paginate:
                                    {
                                        first:    'Primero',
                                        previous: '&laquo; Prev',
                                        next:     'Prox &raquo;',
                                        last:     'Ultimo'
                                    },
                                    processing: 'Procesando...',
                                    search: 'Buscar:',
                                    thousands: ',',
                                    zeroRecords: 'No se han encontrado resultados',
                                    aria:
                                    {
                                        sortAscending: ': active para ordenar ascendente',
                                        sortDescending: ': active para ordenar descendente',
                                        paginate:
                                        {
                                            first:    'Ultimo',
                                            previous: '&laquo; Prev',
                                            next:     'Prox &raquo;',
                                            last:     'Ultimo'
                                        }
                                    }
                                },
                                lengthChange: true,
                                ordering: true,
                                pageLength: 10,
                                paging: true,
                                pagingType: 'first_last_numbers',
                                searching: true,
                                stateSave: false,
                                searchPanes:{
                                    layout: 'columns-4',
                                    viewTotal: true,
                                    columns: [5, 8, 9, 6],
                                },
                                initComplete: function () {
                                    $(".buttons-pdf").html("<span class='fa fa-file-pdf-o'/>")
                                    $(".buttons-pdf").addClass("btn btn-danger");
                                    $(".buttons-pdf").attr("title", "Exportar a PDF");
                                    $(".buttons-pdf").tooltip({
                                        placement:'right',
                                    });
                                    $('.buttons-excel').html('<span class="fa fa-file-excel-o" />')
                                    $('.buttons-excel').addClass("btn btn-success");
                                    $(".buttons-excel").attr("title", "Exportar a Excel");
                                    $(".buttons-excel").tooltip({
                                    placement:'bottom',
                                                    });
                                    $('.buttons-copy').html('<span class="fa fa-copy" />')
                                    $('.buttons-copy').addClass("btn btn-info");
                                    $(".buttons-copy").attr("title", "Copiar al Portapapeles");
                                    $(".buttons-copy").tooltip({
                                    placement:'bottom',
                                    });
                                }
                    }
                );
            }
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


</body>

</html>
