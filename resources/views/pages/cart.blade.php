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
                    List of cart items
                </h5>
              </div>
              <div class="card-body">
                <form id="cartForm">
                    <div class="table-responsive">
                    <table class="table table-hover table-bordered display" id="cart-tbl" style="width:100%;">
                        <thead>
                        <tr>
                            <th><input type="checkbox" id="checkAll"></th> 
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Available Stock</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                    </table>
                    </div>
                </form>
              </div>
              <div class="card-footer">
                <div class="d-flex justify-content-end ">  
                    <button type="submit" class="btn btn-secondary px-4 submit-btn" id="checkoutBtn" form="cartForm" disabled> 
                     <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                          <span class="visually-hidden">Loading...</span>
                      </div>Checkout
                    </button>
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
            <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" form="deleteForm" role="status">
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
      var table = $('#cart-tbl').DataTable({
          processing: true,
          ajax: "{{ route('data-functions',['id' => 'get-cart-items'])}}",
          'columnDefs': [
                { 'orderable': false, 'targets': [0, -1] },  // Disable sorting on the first column
            ],
          columns: [
            {
                  data: null,
                  render: function (data, type, row) {
                      return `
                          <input type="checkbox" name="cart_ids[]" class="row_checkbox" value="${data.id}" >
                      `;
                  }
              },
              { data: 'product.name', name: 'product' },
              { data: 'quantity', name: 'quantity' },
              { data: 'product.stock', name: 'stock' },
              {
                  data: null,
                  render: function (data, type, row) {
                      return `
                          <button type="button" id="deleteRow${data.id}" data-id="${data.id}" class="btnDelete btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-modal"><i class="fa-solid fa-trash"></i></button>
                      `;
                  }
              }
              // Add more columns as needed
          ]
      });

      // Handle the check/uncheck all functionality
      $('#checkAll').on('change', function() {
        $('.row_checkbox').prop('checked', this.checked);
        toggleCheckoutButton();
      });

      // Optionally, if you want the "check all" checkbox to reflect the state of the individual checkboxes
      $(document).on('change', '.row_checkbox', function() {
        if ($('.row_checkbox:checked').length === $('.row_checkbox').length) {
            $('#checkAll').prop('checked', true);
        } else {
            $('#checkAll').prop('checked', false);
        }
        toggleCheckoutButton();
      });

      function toggleCheckoutButton() {
        if ($('.row_checkbox:checked').length > 0) {
            $('#checkoutBtn').prop('disabled', false);
            $('#checkoutBtn').attr('class', 'btn btn-primary px-4');
        } else {
            $('#checkoutBtn').prop('disabled', true);
            $('#checkoutBtn').attr('class', 'btn btn-secondary px-4');
        }
      }

      $(document).on('click', '#checkoutBtn', function() {
        if ($('.row_checkbox:checked').length === 0) {
            alert('Please select at least one item to checkout.');
        }
      });

      $(document).on('submit', '#cartForm', function(e){
        e.preventDefault();
        let formData = $(this).serialize(); 
        var submitBtn = $('#checkoutBtn');
        var loading = $(submitBtn).find('.loading_dots');
        $.ajax({
            type: "POST",
            url: "{{ route('home-functions',['id' => 'checkout-session'])}}",
            data: formData, // Send serialized form data
            beforeSend: function () {
                $(loading[0]).removeClass('visually-hidden');
                $(submitBtn[0]).prop('disabled', true);
            },
            success: function(res) {
                $(loading[0]).addClass('visually-hidden');
                $(submitBtn[0]).prop('disabled', false);
                window.location.replace("/checkout");
            },
            error:  function(xhr, status, error) {
                let response = JSON.parse(xhr.responseText); 
                console.log(response.message);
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
          url: "{{ route('crud-functions',['id' => 'cart-delete'])}}",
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
            let res = JSON.parse(xhr.responseText); 
            toastr.error(res.message);
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      })

    });
</script>
@endsection