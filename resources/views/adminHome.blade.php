@extends('layouts.admin-app')
@section('content')
<!-- scripts for charts -->
<script src="https://www.gstatic.com/charts/loader.js"></script>
<script src="https://code.highcharts.com/highcharts.js"></script>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Dashboard v1</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>150</h3>

                <p>New Orders</p>
              </div>
              <div class="icon">
                <i class="ion ion-bag"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>53<sup style="font-size: 20px">%</sup></h3>

                <p>Bounce Rate</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>44</h3>

                <p>User Registrations</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-add"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-danger">
              <div class="inner">
                <h3>65</h3>

                <p>Unique Visitors</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="row">
          <!-- Left col -->
          <section class="col-lg-5 connectedSortable">
            <!-- bar chart -->
            <div id="myChart" style="width:90%; max-width:600px; height:300px;">
            <!-- /.card -->

          </section>
          <!-- /.Left col -->
          <!-- right col (We are only adding the ID to make the widgets sortable)-->
          <section class="col-lg-7 connectedSortable">

             <div id="linechart" style="width:90%; max-width:600px; height:300px;"></div>

          </section>

        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->


 <!-- scripts -->
<script>
google.charts.load('current', {'packages':['corechart']});
google.charts.setOnLoadCallback(drawChart);

function drawChart() {

  // Set Data
  const data = google.visualization.arrayToDataTable([
    ['Category', 'Orders', { role: 'annotation' }, { role: 'style' }],
    ['New', 55, '55', 'color: #e1d816'],  // Yellow
    ['Processing', 55, '55', 'color: #151501'],  // Black
    ['Delivery', 44, '44', 'color: #151501'],  // Black
    ['Return', 24, '24', 'color: #747474']  // Grey
  ]);

  // Set Options
  const options = {
    title: 'Ongoing Orders Status',
    bars: 'horizontal',
    vAxis: { format: 'decimal' },
    legend: 'none', // This line removes the legend
  };

  // Draw
  const chart = new google.visualization.BarChart(document.getElementById('myChart'));
  chart.draw(data, options);

}
</script>

<!-- script for line chart -->

<script>
Highcharts.chart('linechart', {

    title: {
        text: 'Earnings and Refunds Over Time'
    },

    xAxis: {
        type: 'datetime'
    },

    yAxis: {
        title: {
            text: null
        },
        labels: {
            enabled: false
        }
    },

    plotOptions: {
        series: {
            pointStart: Date.UTC(2015, 0, 1),
            pointIntervalUnit: 'month'
        }
    },

    series: [{
        name: 'Earnings',
        color: '#151501', // Blue color
        data: [29.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]
    }, {
        name: 'Refunds',
        color: '#e1d816', // Red color
        data: [-144.0, -176.0, -135.6, -148.5, -216.4, -194.1, -95.6, -54.4, -29.9, -71.5, -106.4, -129.2]
    }]
});
</script>
 @endsection 