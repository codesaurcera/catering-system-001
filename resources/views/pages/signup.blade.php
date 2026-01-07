<!-- layout -->
@extends('layouts.auth')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
<section class="background-section overflow-hidden py-5 min-vh-100">
  <div class="my-5 pt-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
          <div class="card overflow-hidden shadow-lg">
            <div class="card-body ">
              <div class="d-flex align-items-center justify-content-center mt-3">
                <a href="/home">
                  <div class="rounded-circle" style="overflow: hidden;">
                    <img
                      style="object-fit: cover;width:90px;height:90px"
                      src="{{ app_details()->app_logo }}"
                      alt="User"
                    />
                  </div>
                </a>
              </div>
              <div class="d-flex align-items-center justify-content-center mt-2 mb-4">
                <div class="text-secondary">
                  <h5 class="title">Register new account</h5>
                </div>
              </div>

              <div id="alert_container"></div>

              <form id="signupForm" class="p-2" method="POST">
                <div class="form-group">
                  <label for="name">Name</label>
                  <input type="text" id="name" class="form-control" name="name" required autocomplete="off">
                </div>
                <div class="form-group">
                  <label for="username">Email</label>
                  <input type="text" id="username" class="form-control" name="email" required autocomplete="off">
                </div>
                <div class="form-group">
                  <label for="phone_number">Phone Number</label>
                  <input type="text" id="phone_number" class="form-control" name="phone_number" required autocomplete="off">
                </div>
                <div class="form-group">
                  <label for="address">Address</label>
                  <input type="text" id="address" class="form-control" name="address" required autocomplete="off">
                </div>
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" id="password" class="form-control password" name="password" required autocomplete="off">
                </div>
                <div class="form-group">
                  <label for="c_password">Confirm Password</label>
                  <input type="password" id="c_password" class="form-control password" name="password_confirmation" required autocomplete="off">
                </div>

                <div class=" my-lg-4 d-flex  justify-content-between"> 
                  <div class="form-check d-flex justify-content-start">
                    <input class="form-check-input me-2 c_pointer" type="checkbox" value="" id="show_password" />
                    <label class="form-check-label c_pointer" for="show_password">
                      Show Password
                    </label>
                  </div>
                </div>

                <div class="row mt-3">
                  <div class="d-grid mx-auto ">
                      <button type="submit" class="btn btn-primary submit-btn" type="button">
                      <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                          <span class="visually-hidden">Loading...</span>
                      </div>&nbsp;Register</button>
                  </div>
                </div>

              </form>
              <div class="text-center mt-4">
                <p>
                Already have account? <a href="/login">Login now!</a>
                </p>
              </div>
            </div>

            
            <!-- end card-body -->
          </div>
          <!-- end card -->

          <div class="mt-5 text-center">
            <p>
              <!-- Catering Services -->
            </p>
          </div>
          <!-- end row -->
        </div>
        <!-- end col -->
      </div>
      <!-- end row -->
    </div>
  </div>
</section>


@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){

      $(document).on('submit', '#signupForm', function(event){
        event.preventDefault();
        var loading = $(this).find('.loading_dots');
        var submitBtn = $(this).find('.submit-btn');
        let formData = $(this).serialize(); // Serialize form data
        $.ajax({
          type: "POST",
          url: "{{ route('register') }}",
          data: formData, // Send serialized form data
          beforeSend: function () {
              $(loading[0]).removeClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', true);
          },
          success: function(res) {
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
            if(res.status === 'success'){
              toastr.success(res.message);
              setTimeout(function() {
                window.location.replace("/dashboard");
              }, 2000);
            } 
          },
          error:  function(xhr, status, error) {
            let response = JSON.parse(xhr.responseText); 
            getAlert(response, 'alert_container');
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      });

      const getAlert = (response, container_id) => {
          $.get("{{ route('html-functions', ['id' => 'get-alert']) }}", {
              alert_data: response,
              alert_type: 'danger'
          }, function(html) {
            $('#'+container_id).html(html);
          });
      };

    });
</script>
@endsection