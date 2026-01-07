<!-- app -->
@extends('welcome')
<!-- content -->
@section('content')

  @yield('page_content')
@endsection
<!-- modals -->
@section('modals')

@endsection
<!-- scripts -->
@section('script')
  <!-- general script -->
  <script type="module">
     $(document).ready(function(){
      
     });
  </script>
  @yield('page_script')
@endsection