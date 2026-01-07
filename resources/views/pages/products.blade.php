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
                    List of products
                    <button type="button" class="btn btn-primary px-4 " id="addBtn"  data-bs-toggle="modal" data-bs-target="#add-modal"  > 
                      Add
                    </button>
                </h5>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-hover table-bordered display" id="product-tbl" style="width:100%;">
                    <thead>
                      <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price ({{app_details()->app_currency}})</th>
                        <th>Stock</th>
                        <th>Status</th>
                        <th>Created At</th>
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
<div class="modal fade" id="add-modal" tabindex="-1" role="dialog" aria-labelledby="addProductModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="addProductModalTitle">Add Product</h5>
            <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">×</span>
            </button>
          </div>
          <form id="productForm" method="post" enctype="multipart/form-data">
            @csrf
              <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 py-3">
                      <div class=" d-flex flex-column align-items-center justify-content-center">
                        <div class="rounded mb-3 " style="overflow: hidden;">
                            <img src="https://via.placeholder.com/219X200" class="upload_image" alt="product-image" id="avatar-image" style="object-fit: cover;width:200px;height:200px">
                        </div>
                        <div class="text-center">
                          <label for="upload_avatar">Product Image  <span class="text-danger">*</span></label>
                          <input type="file" class="form-control avatar" name="image" id="upload_avatar" >
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="hidden" class="form-control" id="product_form_id" name="id"/>
                            <input class="form-control name" name="name" maxlength="200"/>
                        </div>
                        <div class="form-group">
                            <label>Category <span class="text-danger">*</span></label>
                            <select class="form-control form-select category" name="category">
                                <option value="">Select Category</option>
                                @if(isset($categories))
                                  @foreach($categories as $category)
                                  <option value="{{$category->id}}">{{$category->name}}</option>
                                  @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Decription </label>
                            <textarea class="form-control description" name="description" rows="4"></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Price <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-append">
                                    <span class="input-group-text">₱</span>
                                </div>
                                <input type="text" class="form-control number price" name="price" >
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Stock <span class="text-danger">*</span></label>
                            <input type="number" class="form-control stock" name="stock" >
                        </div>
                    </div>
                </div>
                <div id="err_container">

                </div>
              </div>
              
              <div class="modal-footer">
                  <button type="button" class="btn btn-secondary btn-sm cancelBtn" data-bs-dismiss="modal">Cancel</button>
                  <button type="submit" class="btn btn-info btn-sm float-right" id="addModalBtn">
                  <div id="spinner" class="spinner-border spinner-border-sm text-light visually-hidden" role="status">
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

      const getAlert = (response, container_id) => {
          $.get("{{ route('html-functions', ['id' => 'get-alert']) }}", {
              alert_data: response,
              alert_type: 'danger'
          }, function(html) {
            $('#'+container_id).html(html);
          });
      };

      // get table data
      var table = $('#product-tbl').DataTable({
          processing: true,
          ajax: "{{ route('data-functions',['id' => 'get-products'])}}",
          columns: [
              {
                data: null,
                render: function (data, type, row) {
                    return `
                    <div style="overflow: hidden;">
                        <img
                          style="object-fit: cover;width:40px;height:40px"
                          src="${data.image}"
                          alt="Product Avatar"
                        />
                    </div>
                    `;
                }
              },
              { data: 'name', name: 'name' },
              { data: 'category.name', name: 'category' },
              { data: 'price', name: 'price' },
              { data: 'stock', name: 'stock' },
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
              { data: 'created_at', name: 'created_at' },
              {
                  data: null,
                  render: function (data, type, row) {
                      return `
                      <button data-id="${data.id}" class=" btnEdit btn btn-success" data-bs-toggle="modal" data-bs-target="#add-modal"><i class="fa-solid fa-pencil"></i></button>
                      <button id="deleteRow${data.id}" data-id="${data.id}" class="btnDelete btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal"><i class="fa-solid fa-trash"></i></button>
                      `;
                  }
              }
          ]
      });


      $(document).on('click', '.cancelBtn', function(){
        var form = $(this).closest('form');
        var image_con = $(this).closest('form').find('img.upload_image');
        $(form)[0].reset();
        $(image_con).attr('src', 'https://via.placeholder.com/219X200');
      });

      $(document).on('change', 'input.avatar', function() {
          var image_con = $(this).closest('.row').find('img.upload_image');
          var input = this;
          if (input.files && input.files[0]) {
              var reader = new FileReader();
              reader.onload = function(e) {
                  $(image_con).attr('src', e.target.result);
                  e.target.value = "";
              };
              reader.readAsDataURL(input.files[0]);
          }
      });

      $(document).on('click', '#addBtn', function(){
         $('#product_form_id').val('');
        $('#productForm').closest('.modal').find('.modal-title').text('Add Product');
      });

      $(document).on('click', '.btnEdit', function(){
        let id = $(this).data('id');
        $.post("{{ route('post-data-functions',['id' => 'get-product'])}}", {
          item_id: id 
        }, function(data){
          $('#productForm').closest('.modal').find('.modal-title').text('Edit Product');
          $('#productForm input[name="id"]').val(data.data.id);
          $('#productForm input[name="name"]').val(data.data.name);
          $('#productForm select[name="category"]').val(data.data.category_id);
          $('#productForm input[name="price"]').val(data.data.price);
          $('#productForm input[name="stock"]').val(data.data.stock);
          $('#productForm textarea[name="description"]').val(data.data.description);
          $('#productForm img#avatar-image').attr('src', data.data.image );
        });
      });

      $(document).on('submit', '#productForm', function(event){
        event.preventDefault();
          var loading = $(this).find('.loading_dots');
          var submitBtn = $(this).find('.submit-btn');
          let formData = new FormData(this); // Serialize form data
          $.ajax({
            type: "POST",
            url: "{{ route('crud-functions',['id' => 'product-post'])}}",
            data: formData, // Send serialized form data,
            contentType : false,
            processData : false,
            dataType: 'json',
            beforeSend: function () {
                $(loading[0]).removeClass('visually-hidden');
                $(submitBtn[0]).prop('disabled', true);
            },
            success: function(res) {
              $(loading[0]).addClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', false);
              $('#productForm')[0].reset();
              $('#avatar-image').attr('src', 'https://via.placeholder.com/219X200');
              if(res.data){
                table.row.add(res.data).draw();
              } else {
                table.ajax.reload();
                $('#product_form_id').val('');
              }
             
              toastr.success(res.message);
              $('#productForm .cancelBtn').trigger('click');
            },
            error:  function(xhr, status, error) {
              let response = JSON.parse(xhr.responseText); 
              toastr.error(res.message);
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
          url: "{{ route('crud-functions',['id' => 'product-delete'])}}",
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
            toastr.success(res.message);
            $('#deleteForm .cancelBtn').trigger('click');
          },
          error:  function(xhr, status, error) {
            let response = JSON.parse(xhr.responseText); 
            toastr.error(res.message);
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      });

      $(document).on('change', 'input.statusSwitch', function(){
        var id = $(this).attr('name');
          $.ajax({
            url: "{{ route('crud-functions',['id' => 'product-status'])}}",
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