<!-- app -->
@extends('welcome')
<!-- content -->
@section('content')
  <div id="wrapper">
      @if($user->type === 'ADMIN') 
          @include('components.admin-sidebar')
      @else
          @include('components.sidebar')
      @endif
      <!-- Content Wrapper -->
      <div id="content-wrapper" class="d-flex flex-column">
          <!-- Main Content -->
          <div id="content">
              @include('components.navbar')
              <div class="container-fluid">
                  @yield('page_content')
              </div>
          </div>
          <!-- End of Main Content -->
          @include('components.footer')
      </div>
      <!-- End of Content Wrapper -->
  </div>
@endsection
<!-- modals -->
@section('modals')
  @yield('page_modals')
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