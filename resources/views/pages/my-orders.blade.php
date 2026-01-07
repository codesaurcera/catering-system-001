@extends('layouts.default')

@section('page_content')
  <!-- Begin Page Content -->
  <div class="container-fluid">

    <!-- Page Heading -->
    @include('components.page-heading')

    <!-- Content Row -->
    <div class="row mb-5">
      <div class="container">
        <div class="main-body  ">
          <div class="row gap-md-4 gap-lg-0">
            <div class="col-lg-12">
							<div class="card">
                <div class="card-header">
                  <h5 class="d-flex justify-content-between ">  
                      List of orders
                  </h5>
                </div>
								<div class="card-body">
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered display" id="order-tbl" style="width:100%;">
                        <thead>
                          <tr>
                            <th>Order #</th>
                            <th>Receiver</th>
                            <th>Product Qty</th>
                            <th>Grand total ({{app_details()->app_currency}})</th>
                            <th>Type</th>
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
    <!-- Content Row -->
    
    

</div>
@endsection

@section('page_modals')
<div class="modal fade" id="view-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Order Details</h5>
              <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
            </div>
            <div id="view_form_container">
              <p class="text-center">loading...</p>
            </div>
            <div class="modal-footer">
              <button type="submit" class="btn btn-primary btn-submit" form="orderForm">
                  <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                      <span class="visually-hidden">Loading...</span>
                  </div>&nbsp;Update</button>
              </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page_script')

<script type="module">
	$(document).ready(function(index){

    const getAlert = (response, container_id) => {
        $.get("{{ route('html-functions', ['id' => 'get-alert']) }}", {
            alert_data: response,
            alert_type: 'danger'
        }, function(html) {
          $('#'+container_id).html(html);
        });
    };

    var table = $('#order-tbl').DataTable({
        processing: true,
        ajax: "{{ route('data-functions',['id' => 'get-my-orders'])}}",
        columns: [
          { 
            data: null,
            render: function (data, type, row, meta) {
              // 'meta.row' contains the row index
              return meta.row + 1; // Adding 1 to start indexing from 1
            }
          },
          { data: 'receiver_name', name: 'receiver_name' },
          { data: 'item_count', name: 'item_count' },
          {
            data: null,
              render: function (data, type, row) {
                  return data.grand_total.toFixed(2);
              }
          },
          { data: 'type', name: 'type' },
          {
            data: null,
              render: function (data, type, row) {
                  let color = '';
                  if(data.status == 'PENDING') {
                    color = 'orange';
                  } else if(data.status == 'ACCEPTED') {
                    color = 'success';
                  } else if(data.status == 'CANCELLED') {
                    color = 'danger';
                  };
                  return `
                    <span class="badge bg-${color} text-white mb-2">${data.status}</span>
                  `;
              }
          },
          { data: 'created_at', name: 'created_at' },
          {
            data: null,
            render: function (data, type, row) {
                // Stringify the JSON data and escape double quotes
                let jsonData = JSON.stringify(data).replace(/"/g, '&quot;');
                return `
                <button data-json="${jsonData}" class=" btnView btn btn-primary" data-bs-toggle="modal" data-bs-target="#view-modal"><i class="fa-solid fa-eye"></i></button>
                `;
            }
          }
        ]
    });

    $(document).on('click', '.btnView', function(){
      let data = $(this).data('json');
      $.get("{{ route('html-functions', ['id' => 'get-order-modal-form']) }}", {
          'id': data.id,
      }, function(html) {
        $('#view_form_container').html(html);
        if(data.status != 'PENDING') {
          $('.btn-submit').hide();
        } else {
          $('.btn-submit').show();
        }
      });
    });

    $(document).on('submit', '#orderForm', function(event){
      event.preventDefault();
        var loading = $(this).find('.loading_dots');
        var submitBtn = $(this).find('.submit-btn');
        let formData = $(this).serialize(); // Serialize form data
        $.ajax({
          type: "POST",
          url: "{{ route('crud-functions',['id' => 'order-update'])}}",
          data: formData, // Send serialized form data,
          beforeSend: function () {
              $(loading[0]).removeClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', true);
          },
          success: function(res) {
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
            table.ajax.reload();
            toastr.success(res.message);
            $('#orderForm').closest('.modal').find('.close').trigger('click');
          },
          error:  function(xhr, status, error) {
            let res = JSON.parse(xhr.responseText); 
            toastr.error(res.message);
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      });

    


    
	});   
</script>

@endsection


