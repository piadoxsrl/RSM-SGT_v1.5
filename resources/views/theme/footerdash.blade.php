<!-- ============================================================== -->
        <!-- footer -->
        <!-- ============================================================== -->
        <footer class="footer">

            © {{ session('anio') }} Todos los derechos reservados. Diseñado y desarrollado por
            <a href="https://www.rsm.global/uruguay/es" target="_blank" style='color: rgb(40, 33, 244)'>RSM UY</a>.
      </footer>
      <!-- ============================================================== -->
      <!-- End footer -->
      <!-- ============================================================== -->
  </div>
  <!-- ============================================================== -->
  <!-- End Wrapper -->
  <!-- ============================================================== -->
  <!-- ============================================================== -->
  <!-- All Jquery -->
  <!-- ============================================================== -->
  <script src="{{ asset('assets/dash/assets/node_modules/jquery/dist/jquery.min.js') }}"></script>
  <!-- Bootstrap tether Core JavaScript -->
  <script src="{{ asset('assets/dash/assets/node_modules/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <!-- slimscrollbar scrollbar JavaScript -->
  <script src="{{ asset('assets/dash/dist/js/perfect-scrollbar.jquery.min.js') }}"></script>
  <!--Wave Effects -->
  <script src="{{ asset('assets/dash/dist/js/waves.js') }}"></script>
  <!--Menu sidebar -->
  <script src="{{ asset('assets/dash/dist/js/sidebarmenu.js') }}"></script>
  <!--stickey kit -->
  <script src="{{ asset('assets/dash/assets/node_modules/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/sparkline/jquery.sparkline.min.js') }}"></script>
  <!--Custom JavaScript -->
  <script src="{{ asset('assets/dash/dist/js/custom.min.js') }}"></script>
  <!-- Chart JS -->
  <script src="{{ asset('assets/dash/assets/node_modules/peity/jquery.peity.min.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/peity/jquery.peity.init.js') }}"></script>
  <!-- ============================================================== -->
    <!-- Plugins for this page -->
    <!-- ============================================================== -->
    <!-- Plugin JavaScript -->
    <script src="{{ asset('assets/dash/assets/node_modules/moment/moment.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}"></script>
    <!-- Clock Plugin JavaScript -->
    <script src="{{ asset('assets/dash/assets/node_modules/clockpicker/dist/jquery-clockpicker.min.js') }}"></script>
    <!-- Color Picker Plugin JavaScript -->
    <script src="{{ asset('assets/dash/assets/node_modules/jquery-asColor/dist/jquery-asColor.js') }}../"></script>
    <script src="{{ asset('assets/dash/assets/node_modules/jquery-asGradient/dist/jquery-asGradient.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/node_modules/jquery-asColorPicker-master/dist/jquery-asColorPicker.min.js') }}"></script>
    <!-- Date Picker Plugin JavaScript -->
    <script src="{{ asset('assets/dash/assets/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <!-- Date range Plugin JavaScript -->
    <script src="{{ asset('assets/dash/assets/node_modules/timepicker/bootstrap-timepicker.min.js') }}"></script>
    <script src="{{ asset('assets/dash/assets/node_modules/bootstrap-daterangepicker/daterangepicker.js') }}"></script>

  <!-- ============================================================== -->
  <!-- This page plugins -->
  <!-- ============================================================== -->
  <!--morris JavaScript -->
  <script src="{{ asset('assets/dash/assets/node_modules/raphael/raphael-min.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/morrisjs/morris.min.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
  <!-- Popup message jquery -->
  <!--<script src="{{ asset('assets/dash/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
  -->
    <!-- Chart JS -->
  <script src="{{ asset('assets/dash/dist/js/dashboard1.js') }}"></script>
   <!--<script src="{{ asset('assets/dash/assets/node_modules/toast-master/js/jquery.toast.js') }}"></script>
  -->
  <!-- Footable -->
  <script src="{{ asset('assets/dash/assets/node_modules/moment/moment.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/footable/js/footable.min.js') }}"></script>
  <!--FooTable init-->
  <script src="{{ asset('assets/dash/dist/js/pages/footable-init.js') }}"></script>
  <!--stickey kit -->
  <script src="{{ asset('assets/dash/node_modules/sticky-kit-master/dist/sticky-kit.min.js') }}"></script>
  <script src="{{ asset('assets/dash/node_modules/sparkline/jquery.sparkline.min.js') }}"></script>
  <!-- Chart JS -->
  <script src="{{ asset('assets/dash/assets/node_modules/echarts/echarts-all.js') }}"></script>
  <script src="{{ asset('assets/dash/assets/node_modules/echarts/echarts-init.js') }}"></script>

  <script type="text/javascript">
    Highcharts.chart('container', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Empleados Activos'
        },
        subtitle: {
            text: 'Fuente: rsm.uy'
        },
        xAxis: {
            categories: [
                'Ene',
                'Feb',
                'Mar',
                'Abr',
                'May',
                'Jun',
                'Jul',
                'Ago',
                'Sep',
                'Oct',
                'Nov',
                'Dic'
            ],
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Cantidad Empleados (U)'
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                '<td style="padding:0"><b>{point.y:.1f} </b></td></tr>',
            footerFormat: '</table>',
            shared: true,
            useHTML: true
        },
        plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
        },
        series: [{
            name: 'Habilitados',
            data: [{{ session('ene') }}, {{ session('feb') }}, {{ session('mar') }}, {{ session('abr') }}, {{ session('may') }}, {{ session('jun') }}, {{ session('jul') }}, {{ session('ago') }}, {{ session('sep') }}, {{ session('oct') }}, {{ session('nov') }}, {{ session('dic') }}]

        }, {
            name: 'No Habilitados',
            data: [{{ session('ene1') }}, {{ session('feb1') }}, {{ session('mar1') }}, {{ session('abr1') }}, {{ session('may1') }}, {{ session('jun1') }}, {{ session('jul1') }}, {{ session('ago1') }}, {{ session('sep1') }}, {{ session('oct1') }}, {{ session('nov1') }}, {{ session('dic1') }}]

        }]
    });
  </script>
  <script type="text/javascript">
    Highcharts.chart('containera', {
        chart: {
            type: 'column'
        },
        title: {
            text: 'Empleados Activos'
        },
        subtitle: {
            text: 'Fuente: rsm.uy'
        },
        xAxis: {
            categories: [
                'Ene',
                'Feb',
                'Mar',
                'Abr',
                'May',
                'Jun',
                'Jul',
                'Ago',
                'Sep',
                'Oct',
                'Nov',
                'Dic'
            ],
            crosshair: true
        },
        yAxis: {
            min: 0,
            title: {
                text: 'Cantidad Empleados (U)'
            }
        },
        tooltip: {
            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                '<td style="padding:0"><b>{point.y:.1f} </b></td></tr>',
            footerFormat: '</table>',
            shared: true,
            useHTML: true
        },
        plotOptions: {
            column: {
                pointPadding: 0.2,
                borderWidth: 0
            }
        },
        series: [{
            name: 'Habilitados',
            data: [{{ session('enea') }}, {{ session('feba') }}, {{ session('mara') }}, {{ session('abra') }}, {{ session('maya') }}, {{ session('juna') }}, {{ session('jula') }}, {{ session('agoa') }}, {{ session('sepa') }}, {{ session('octa') }}, {{ session('nova') }}, {{ session('dica') }}]

        }, {
            name: 'No Habilitados',
            data: [{{ session('ene1a') }}, {{ session('feb1a') }}, {{ session('mar1a') }}, {{ session('abr1a') }}, {{ session('may1a') }}, {{ session('jun1a') }}, {{ session('jul1a') }}, {{ session('ago1a') }}, {{ session('sep1a') }}, {{ session('oct1a') }}, {{ session('nov1a') }}, {{ session('dic1a') }}]
        }]
    });
  </script>
  <script>
      $(function(){
        $('#chat, #msg, #comment, #todo').perfectScrollbar();
      });
  </script>






