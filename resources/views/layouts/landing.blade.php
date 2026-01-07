<!-- app -->
@extends('welcome')
<!-- content -->
@section('content')
<div id="wrapper">
      <!-- Content Wrapper -->
      <div id="content-wrapper" class="d-flex flex-column home-wrapper">
          <!-- Main Content -->
          <div id="content" class="home-content">
              @include('components.home-navbar')
              @yield('page_content')
          </div>
          <!-- End of Main Content -->
          @include('components.home-footer')
      </div>
      <!-- End of Content Wrapper -->
  </div>
@endsection
<!-- modals -->
@section('modals')

@endsection
<!-- scripts -->
@section('script')
  <!-- general script -->
  <script type="module">
     $(document).ready(function(){
      $(document).on('click', '#logoutBtn', function(){
        $.ajax({
          type: "POST",
          url: "{{ route('logout') }}",
          success: function(res) {
            window.location.replace("/login");
          },
          error:  function(xhr, status, error) {
            let res = JSON.parse(xhr.responseText); 
            console.log(res);
          }
        });
      });
        
     });
  </script>
  @yield('page_script')
@endsection