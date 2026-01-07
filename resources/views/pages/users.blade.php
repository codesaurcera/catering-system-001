<!-- layout -->
@extends('layouts.default')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
<div class="container-fluid">

  <!-- Page Heading -->
  @include('components.page-heading')

  <!-- Content Row -->
  <div class="row">
    <div class="container">
      <div class="main-body  ">
        <div class="row gap-md-4 gap-lg-0">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover table-bordered display" id="user-tbl" style="width:100%;">
                    <caption>List of users</caption>
                      <thead>
                        <tr>
                          <th>Image</th>
                          <th>Name</th>
                          <th>Type</th>
                          <th>Email</th>
                          <th>Phone #</th>
                          <th>Address</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> 
  </div>
  <!-- Content Row -->
</div>
@endsection
<!-- modals -->
@section('page_modals')

@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){

      // get table data
      var table = $('#user-tbl').DataTable({
          processing: true,
          ajax: "{{ route('data-functions',['id' => 'get-users'])}}",
          columns: [
              {
                data: null,
                render: function (data, type, row) {
                    return `
                    <div style="overflow: hidden;">
                        <img
                          style="object-fit: cover;width:40px;height:40px"
                          src="${data.image}"
                          alt="User Avatar"
                        />
                    </div>
                    `;
                }
              },
              {
                  data: null,
                  render: function (data, type, row) {
                      return `
                      <p id="name${data.id}" class="">${data.name}</p>
                      <div class="input-group d-none" id="group${data.id}">
                        <div class="input-group-prepend ">
                          <span class="input-group-text bg-success text-white" id="basic-addon1"><i class="fa-solid fa-pencil"></i></span>
                        </div>
                        <input type="text" class="form-control statusName" id="statname${data.id}" name="${data.id}" value="${data.name}" >
                      </div>
                      `;
                  }
              },
              { data: 'type', name: 'type' },
              { data: 'email', name: 'email' },
              { data: 'phone_number', name: 'phone_number' },
              { data: 'address', name: 'address' },
              {
                  data: null,
                  render: function (data, type, row) {
                    let status = data.status == 'ACTIVE' ? 'checked' : '';
                    return `
                    <div class="form-check form-switch">
                      <input class="form-check-input statusSwitch c_pointer" type="checkbox" name="${data.id}"  id="statusSwitch${data.id}" ${status}>
                      <label class="form-check-label c_pointer" for="statusSwitch${data.id}">${data.status}</label>
                    </div>
                    `;
                  }
              },
              
              // Add more columns as needed
          ]
      });

      $(document).on('change', 'input.statusSwitch', function(){
        var id = $(this).attr('name');
          $.ajax({
            url: "{{ route('crud-functions',['id' => 'user-status'])}}",
            type: 'POST',
            data: {'id': id},
            success: function(res) {
                $('label[for="statusSwitch'+id+'"]').text(res.stat);
            },
            error: function(xhr, status, error) {
              let res = JSON.parse(xhr.responseText); 
              toastr.error(res.message);
            }
        });
      });
    });
</script>
@endsection