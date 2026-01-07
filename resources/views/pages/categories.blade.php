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
  <div class="row">
    <div class="container">
      <div class="main-body  ">
        <div class="row gap-md-4 gap-lg-0">
          <div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <h5 class="d-flex justify-content-between ">  
                    List of categories
                    <button type="button" class="btn btn-primary px-4 " id="addBtn"  data-bs-toggle="modal" data-bs-target="#add-modal"  > 
                      Add
                    </button>
                </h5>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover table-bordered display" id="category-tbl" style="width:100%;">
                    <thead>
                      <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Actions</th>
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
</div>
@endsection
<!-- modals -->
@section('page_modals')
<div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Add Category</h5>
              <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
            </div>
            <form id="categoryForm" >
              @csrf
                <div class="modal-body">
                  <div class="row">
                    <div class="form-group">
                        <label>Name <span class="text-danger">*</span></label>
                        <input type="hidden" class="form-control" id="form_category_id" name="id"/>
                        <input type="text" class="form-control" name="name" required maxlength="200"/>
                    </div>
                  </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm cancelBtn" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm float-right submit-btn" >
                    <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                          <span class="visually-hidden">Loading...</span>
                      </div>&nbsp;Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="delete-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-md" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Deletion</h5>
        <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
      </div>
      <form id="deleteForm" >
        <div class="modal-body">
          Are you sure you want to delete this item?
          <input type="hidden" name="id" >
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm cancelBtn" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-danger btn-sm btn-submit" id="confirmDelete">
            <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>&nbsp;Delete</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){
      const deleteRow = (id) => {
        var row = $('button#deleteRow'+id).closest('tr'); // Get the parent row of the clicked button
        var rowData = table.row(row).data(); // Get data associated with the row
        table.row(row).remove().draw(false); // Remove the row and redraw the DataTable
      };

      // get table data
      var table = $('#category-tbl').DataTable({
          processing: true,
          ajax: "{{ route('data-functions',['id' => 'get-categories'])}}",
          columns: [
              { data: 'name', name: 'name' },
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
              {
                  data: null,
                  render: function (data, type, row) {
                      return `
                          <button data-id="${data.id}" class=" btnEdit btn btn-success" data-bs-toggle="modal" data-bs-target="#add-modal"><i class="fa-solid fa-pencil"></i></button>
                          <button id="deleteRow${data.id}" data-id="${data.id}" class="btnDelete btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal"><i class="fa-solid fa-trash"></i></button>
                      `;
                  }
              }
              // Add more columns as needed
          ]
      });

      $(document).on('click', '.cancelBtn', function(){
        var form = $(this).closest('form');
        $(form)[0].reset();
      });

      $(document).on('click', '#addBtn', function(){
        $('#form_category_id').val('');
        $('#categoryForm').closest('.modal').find('.modal-title').text('Add Category');
      });

      $(document).on('click', '.btnEdit', function(){
        let id = $(this).data('id');
        $.post("{{ route('post-data-functions',['id' => 'get-category'])}}", {
          item_id: id 
        }, function(data){
          $('#categoryForm').closest('.modal').find('.modal-title').text('Edit Category');
          $('#categoryForm input[name="id"]').val(data.data.id);
          $('#categoryForm input[name="name"]').val(data.data.name);
        });
      });

      $(document).on('submit', '#categoryForm', function(event){
        event.preventDefault();
          var loading = $(this).find('.loading_dots');
          var submitBtn = $(this).find('.submit-btn');
          let formData = $(this).serialize(); // Serialize form data
          $.ajax({
            type: "POST",
            url: "{{ route('crud-functions',['id' => 'category-post'])}}",
            data: formData, // Send serialized form data,
            beforeSend: function () {
                $(loading[0]).removeClass('visually-hidden');
                $(submitBtn[0]).prop('disabled', true);
            },
            success: function(res) {
              $(loading[0]).addClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', false);
              $('#categoryForm')[0].reset();
              if(res.data){
                table.row.add(res.data).draw();
              } else {
                $('.cancelBtn').click();
                table.ajax.reload();
              }
              $('#form_category_id').val('');
              toaster('Success', res.message, TOAST_STATUS.SUCCESS, 2000, TOAST_PLACEMENT.BOTTOM_RIGHT);
              toastr.success(res.message);
              $('#categoryForm .cancelBtn').trigger('click');
            },
            error:  function(xhr, status, error) {
              let res = JSON.parse(xhr.responseText); 
              toastr.success(res.message);
              $(loading[0]).addClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', false);
            }
          });
      });

      $(document).on('click', '.btnDelete', function() {
        var itemIdToDelete = $(this).data('id');
        $('#deleteForm input[name="id"]').val(itemIdToDelete);
      });

      $(document).on('submit', '#deleteForm', function(e){
        e.preventDefault();
        var loading = $(this).find('.loading_dots');
        var submitBtn = $(this).find('.submit-btn');
        let formData = $(this).serialize(); // Serialize form data
        $.ajax({
          type: "POST",
          url: "{{ route('crud-functions',['id' => 'category-delete'])}}",
          data: formData, // Send serialized form data,
          beforeSend: function () {
              $(loading[0]).removeClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', true);
          },
          success: function(res) {
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
            $('#deleteForm')[0].reset();
            deleteRow(res.id);
            toaster('Success', res.message, TOAST_STATUS.SUCCESS, 2000);
            $('#deleteForm .cancelBtn').trigger('click');
          },
          error:  function(xhr, status, error) {
            let response = JSON.parse(xhr.responseText); 
            toaster('Error', response.message, TOAST_STATUS.DANGER);
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      })

      $(document).on('change', 'input.statusSwitch', function(){
        var id = $(this).attr('name');
          $.ajax({
            url: "{{ route('crud-functions',['id' => 'category-status'])}}",
            type: 'POST',
            data: {'id': id},
            success: function(res) {
                $('label[for="statusSwitch'+id+'"]').text(res.stat);
            },
            error: function(xhr, status, error) {
              let response = JSON.parse(xhr.responseText); 
              toaster('Error', response.message, TOAST_STATUS.DANGER, 3000);
            }
        });
      });
    });
</script>
@endsection