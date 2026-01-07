<!-- layout -->
@extends('layouts.default')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
  @include('components.page-heading')
  <div class="row mb-5">
    <div class="col-md-8 mb-4">
        <div id="container" class=" shadow-sm rounded" style="width:100%; height:400px;"></div>
    </div>
    <div class="col-md-4">
        <!-- <div class="card "> -->
            <!-- <div class="card-body"> -->
                <div class="row ">
                    <div class="col-lg-6 mb-3" data-aos="fade-up" data-aos-delay="150">
                        <div class="card border-0 shadow-sm hover-card" >
                            <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                <p class="text-muted fw-medium"> Users</p>
                                <h4 class="mb-0">
                                    <div>{{ $dashboardData->active_users }}</div>
                                </h4>
                                </div>

                                <div class="mini-stat-icon avatar-sm align-self-center rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i :class="`${icon} font-size-24`"></i>
                                </span>
                                </div>
                            </div>
                            </div>
                            <!-- end card-body -->
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3" data-aos="fade-up" data-aos-delay="300">
                        <div class="card border-0 shadow-sm hover-card" >
                            <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                <p class="text-muted fw-medium"> Products</p>
                                <h4 class="mb-0">
                                    <div>{{ $dashboardData->active_products}}</div>
                                </h4>
                                </div>

                                <div class="mini-stat-icon avatar-sm align-self-center rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i :class="`${icon} font-size-24`"></i>
                                </span>
                                </div>
                            </div>
                            </div>
                            <!-- end card-body -->
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3" data-aos="fade-up" data-aos-delay="300">
                        <div class="card border-0 shadow-sm hover-card" >
                            <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                <p class="text-muted fw-medium">Categories</p>
                                <h4 class="mb-0">
                                    <div>{{ $dashboardData->active_categories}}</div>
                                </h4>
                                </div>

                                <div class="mini-stat-icon avatar-sm align-self-center rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i :class="`${icon} font-size-24`"></i>
                                </span>
                                </div>
                            </div>
                            </div>
                            <!-- end card-body -->
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3"  data-aos="fade-up" data-aos-delay="300">
                        <div class="card border-0 shadow-sm hover-card">
                            <div class="card-body">
                            <div class="d-flex">
                                <div class="flex-grow-1">
                                <p class="text-muted fw-medium">Orders</p>
                                <h4 class="mb-0">
                                <div>{{ $dashboardData->orders}}</div>
                                </h4>
                                </div>

                                <div class="mini-stat-icon avatar-sm align-self-center rounded-circle bg-primary">
                                <span class="avatar-title">
                                    <i :class="`${icon} font-size-24`"></i>
                                </span>
                                </div>
                            </div>
                            </div>
                            <!-- end card-body -->
                        </div>
                    </div>
                    
                   
                </div>
                <div class="row">
                  <div class="col-12">
                    <div id="pie_container" class=" shadow-sm rounded"></div>
                  </div>
                </div>
            <!-- </div> -->
        <!-- </div> -->
    </div>
</div>
@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){
      $(document).on('mouseenter', '.hover-card', function() {
          // Add shadow effect when hovering over an element
          $(this).addClass('shadow-sm');
      });

      // Remove shadow effect when mouse leaves an element
      $(document).on('mouseleave', '.hover-card', function() {
          $(this).removeClass('shadow-sm ');
      });

      var options = {
          title: {
              text: 'Revenue',
              align: 'left'
          },
          yAxis: {
              title: {
                  text: 'Revenue ({{ app_details()->app_currency }})'
              }
          },
          xAxis: {},
          plotOptions: {
              series: {
                  allowPointSelect: true
              }
          },
          chart: {
              type: 'spline'
          },
          series: [{}],
          responsive: {
              rules: [{
                  condition: {
                  maxWidth: 500
                  },
                  chartOptions: {
                  legend: {
                      layout: 'horizontal',
                      align: 'center',
                      verticalAlign: 'bottom'
                  }
                  }
              }]
          },
          exporting: {
              enabled: false // Disable the export button
          }

      };

    
      $.ajax({
          type: "POST",
          url: "{{ route('data-functions', ['id' => 'get-chart-data-revenue'])}}", 
          data: {}, 
          success: function(data) {
              options.series[0] = {
                  name: 'Revenue',
                  data: data.data.revenues
              };
              options.xAxis = { categories: data.data.dates };
              new Highcharts.Chart('container', options);
          }  
      });
    });
</script>
@endsection