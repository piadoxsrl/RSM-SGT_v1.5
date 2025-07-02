<div>
    @section('titulo')
        Bitácora del Sistema
    @endsection

        <!-- ============================================================== -->
        <!-- Start Page Content -->
        <!-- ============================================================== -->

            <div class="container mt-5">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-header">
                                <a href='javascript:history.back()'><button class="mdi mdi-sync mdi-18px btn-success" style="float: right;"  aria-hidden="true" data-toggle="tooltip" data-placement="top" title="Volver"></button></a>
                            </div>
                            <div class="card-header">
                                @if ($sec == 1)
                                    <strong><h5 class="card-title">Bitácora del Sistema.</h5></strong>
                                @else
                                    <strong><h5 class="card-title">Bitácora del Sistema de {{ $user->name }}</h5></strong>
                                @endif

                                <button class="mdi mdi-account-search mdi-18px btn-success" style="float: right;" wire:click="reporte()" data-toggle="tooltip" data-placement="top" title="Reporte" > </button></br>
                            </div>
                            <div class="card-body">
                                @if (session()->has('message'))
                                    <div class="text-center alert alert-success">{{ session('message') }}</div>
                                @endif
                                @if (session()->has('messaged'))
                                    <div class="text-center alert alert-danger">{{ session('messaged') }}</div>
                                @endif
                                <div class="table-responsive m-t-40">
                                    <table class="table border display nowrap table-hover table-striped" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase">Nombre </th>
                                                <th class="text-uppercase" style="width: 10%">Fecha </th>
                                                <th class="text-uppercase">Hora </th>
                                                <th class="text-uppercase">Operación </th>
                                                <th class="text-uppercase">Módulo </th>
                                                <th class="text-uppercase">Descripción </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($logs as $log)
                                                <tr>
                                                    <td>{{$log->name}}</td>
                                                    <td>{{$log->fecha}}</td>
                                                    <td>{{$log->hora}}</td>
                                                    <td>{{$log->operacion}}</td>
                                                    <td>{{$log->modulo}}</td>
                                                    <td>{{$log->descrip}}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    {{ $logs->links() }}
                                </div>


                            </div>
                        </div>
                    </div>
                </div>
            </div>


    <!-- modal Security Options-->
    <div wire:ignore.self class="modal fade" id="reporteLogsModal" tabindex="-1" data-backdrop="static" data-keyboard="false" role="dialog" aria-labelledby="modelTitleId" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reporte Bitácora de Sistema</h5>
                    <button type="button" class="close btn-danger" data-dismiss="modal" aria-label="Close" wire:click="close_logs_modal">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <form wire:submit.prevent="buscarLogsData">
                        @csrf
                        <div class="form-group row">
                            <div class="col-9">
                                <select wire:model.lazy="id_user" class="form-select" name="id_user" id="id_user" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm col-9 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                    <option selected value="">Seleccione Administrador</option>
                                        @foreach( $usuarios as $usuario )
                                            <option value= "{{ $usuario->id }}" data-tipo="{{ $usuario->id }}"> {{$usuario->name}}</option>
                                        @endforeach
                                </select>
                                    @error('id_user')
                                        <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                                    @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <select name="operation" id="operation" class="form-control form-select" data-placeholder="Seleccione Operación" tabindex="1" wire:model.lazy="operation">
                                    <option selected value="">Seleccione Operación</option>
                                    @foreach( $operaciones as $operacion )
                                        <option value= "{{ $operacion->operacion }}" >{{$operacion->operacion}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <select name="module" id="module" class="form-control form-select" data-placeholder="Seleccione Módulo" tabindex="1" wire:model.lazy="module">
                                    <option selected value="">Seleccione Operación</option>
                                    @foreach( $modulos as $modulo )
                                        <option value= "{{ $modulo->modulo }}" >{{$modulo->modulo}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="idlabel_fechaout" id="idlabel_fechain" class="col-3">Fecha Inicio:</label>
                            <input autocomplete="off" type="date" class="form-control" name="fechain" id="singledate" required wire:model.lazy="fechain">
                            @error('fechain')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="idlabel_fechaout" id="idlabel_fechaout" class="col-3">Fecha Final:</label>
                            <input autocomplete="off" type="date" class="form-control" name="fechaout" id="singledate" required wire:model.lazy="fechaout">
                            @error('fechaout')
                                <span class="text-danger" style="font-size: 11.5px;">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group row">
                            <label for="" class="col-3"></label>
                            <div class="col-9">
                                <button class="btn btn-dark" wire:click="cancel()" data-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i>Cancelar</button>
                                <button type="submit" class="btn btn-success"><i class="fa fa-check"></i>Aceptar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /.modal -->

</div>
@push('scripts')
    <script>
        /****************************************
         *       Basic Table                   *
         ****************************************/
        $(document).ready(function() {
            $('#zero_logs').DataTable({
                    "lengthMenu": [[10, 30, 50, 100, 200,], [10, 30, 50, 100 200]],
                    "paging": true,
                    "searching": true,
                    "ordering": true,
                    "info": true,
                    "autoWidth": false,
                    "responsive": true,
                    stateSave: true,
                    "processing": true,
                    "serverSide": true,
                    "ajax":{
                            "url": "{{ url('adminsegur') }}",
                            "dataType": "json",
                            "type": "POST",
                            "data":{ _token: "{{csrf_token()}}"}
                        },
                    "columns": [
                        {data: 'name', name: 'name'},
                        {data: 'fecha', name: 'fecha'},
                        {data: 'hora', name: 'hora'},
                        {data: 'operacion', name: 'operacion'},
                        {data: 'modulo', name: 'modulo'},
                        {data: 'descrip', name: 'descrip'},
                        { data: 'created_at', name: 'created_at' }
                    ],

                    language: {
                                url: "{{asset('assets/dash/dist/extra-libs/DataTables/es-cu.json')}}" //Ubicacion del archivo con el json del idioma.
                    }

            });
        } );

    </script>
    <script>
        document.addEventListener('livewire:load', function () {
            var table = $('#userTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('adminsegur') }}",
                    type: 'GET'
                },
                columns: [
                    {data: 'name', name: 'name'},
                    {data: 'fecha', name: 'fecha'},
                    {data: 'hora', name: 'hora'},
                    {data: 'operacion', name: 'operacion'},
                    {data: 'modulo', name: 'modulo'},
                    {data: 'descrip', name: 'descrip'},
                    { data: 'created_at', name: 'created_at' }

                ]
            });

            Livewire.on('refreshTable', () => {
                table.ajax.reload();
            });
        });
    </script>
@endpush
