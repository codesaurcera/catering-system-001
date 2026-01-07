<!-- layout -->
@extends('layouts.landing')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
<section>
	<div class="container py-3 my-lg-5 px-lg-2    ">
  <!-- Begin Page Content -->
    <div class="container-fluid ">
    <!-- Content Row -->
      <div class="row  ">
  			<div class="container ">
  				<div class="main-body  ">
  					<div class="row gap-4 gap-md-0 d-flex justify-content-center">
              <!-- start col -->
              @if(!isset($success))
						  <div class="col-lg-9 ">
                <!-- Page Heading -->
                <div class="row mb-4">
                  <div class="col-8">
                  <div class="page_title_box d-flex align-items-center justify-content-between">
                    <div class="page_title_left">
                    <h3 class="f_s_30 f_w_700 dark_text">Checkout Order</h3>
                    </div>
                    </div>
                  </div>
                </div>
                <form id="checkoutForm">
    							<div class="card">
    								<div class="card-body">
                      <h4 class="card-title">Order Details</h4>
                      <p class="card-title-desc">Fill all information below</p>
                      <div class="row">
                        <div class="form-group">
                            <label>Receiver Name <span class="text-danger">*</span></label>
                            <input class="form-control" name="receiver_name" value="{{$user->name}}"/>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group">
                            <label>Phone Number <span class="text-danger">*</span></label>
                            <input class="form-control" name="phone_number" value="{{$user->phone_number}}" required />
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group">
                            <label>Full Address <span class="text-danger">*</span></label>
                            <textarea class="form-control" rows="3" required name="address" >{{$user->address}}</textarea>
                        </div>
                      </div>
                      <div class="row">
                        <div class="form-group">
                            <label for="type">Order Type <span class="text-danger">*</span></label>
                            <select class="form-control form-select" id="type" name="type" required>
                                <option value="">Select type</option>
                                <option value="Acquire">Acquire</option>
                                <option value="Pickup">Pickup</option>
                                <option value="Delivery">Delivery</option>
                            </select>
                          </div>
                      </div>

                      <hr >

                      <h4 class="card-title">Order Summary</h4>
                      <div class="mt-4">
                        <div class="table-responsive">
                            <table class="table table-centered mb-0 table-nowrap">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Image</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                      $grand_total = 0;
                                    @endphp
                                    @if(isset($products) && count($products) > 0)
                                      @php
                                        $quantity = 1;
                                      @endphp
                                      @foreach($products as $product)
                                      <tr class="table-row">
                                        <input type="hidden" name="ids[]" value="{{$product->id}}">
                                        <td scope="row">
                                          <div style="overflow: hidden;">
                                              <img
                                                style="object-fit: cover;width:50px;height:50px"
                                                src="{{ $product->image }}"
                                                alt="Product Image"
                                              />
                                          </div>
                                        </td>
                                        <td>
                                            <h5 class="font-size-14 text-truncate">
                                              <span class="text-dark">{{ $product->name}}</span>
                                            </h5>
                                            <p class="text-muted mb-0">{{ app_details()->app_currency}}<span class="display_price">{{$product->price}}</span> x <span class="display_qty">{{ $quantity }}</span></p>
                                        </td>
                                        <td scope="row" >
                                          <div class="col-lg-4 ">
                                            <div class="input-group">
                                              <button type="button" class="btn btn-secondary minus-btn" data-stock="{{$product->stock}}" ><i class="fa-solid fa-minus"></i></button>
                                              <input type="text" class="form-control text-right number quantity" data-stock="{{$product->stock}}" name="quantity[]" required value="{{$quantity}}"  >
                                              <button type="button" class="btn btn-secondary plus-btn" data-stock="{{$product->stock}}"><i class="fa-solid fa-plus"></i></button>
                                            </div>
                                          </div>
                                        </td>
                                        <td>{{app_details()->app_currency}}<span class="row_total">{{number_format($product->total = $product->price * $quantity, 2)}}</span></td>
                                      </tr>
                                      @php
                                        $grand_total += $product->total;
                                      @endphp
                                      @endforeach
                                    @elseif(isset($carts) && count($carts) > 0)
                                      @foreach($carts as $cart)
                                        <tr class="table-row">
                                          <input type="hidden" name="cart_ids[]" value="{{$cart->id}}">
                                          <input type="hidden" name="ids[]" value="{{$cart->product->id}}">
                                          <td scope="row">
                                            <div style="overflow: hidden;">
                                                <img
                                                  style="object-fit: cover;width:50px;height:50px"
                                                  src="{{ $cart->product->image }}"
                                                  alt="Product Image"
                                                />
                                            </div>
                                          </td>
                                          <td>
                                              <h5 class="font-size-14 text-truncate">
                                                <span class="text-dark">{{ $cart->product->name}}</span>
                                              </h5>
                                              <p class="text-muted mb-0">{{ app_details()->app_currency}}<span class="display_price">{{$cart->product->price}}</span> x <span class="display_qty">{{ $cart->quantity }}</span></p>
                                          </td>
                                          <td scope="row" >
                                            <div class="col-lg-4 ">
                                              <div class="input-group">
                                                <button type="button" class="btn btn-secondary minus-btn" data-stock="{{$cart->product->stock}}" ><i class="fa-solid fa-minus"></i></button>
                                                <input type="text" class="form-control text-right number quantity" data-stock="{{$cart->product->stock}}" name="quantity[]" required value="{{$cart->quantity}}"  >
                                                <button type="button" class="btn btn-secondary plus-btn" data-stock="{{$cart->product->stock}}"><i class="fa-solid fa-plus"></i></button>
                                              </div>
                                            </div>
                                          </td>
                                          <td>{{app_details()->app_currency}}<span class="row_total">{{number_format($cart->product->total = $cart->product->price * $cart->quantity, 2)}}</span></td>
                                        </tr>
                                        @php
                                          $grand_total += $cart->product->total;
                                        @endphp
                                      @endforeach
                                    @endif
                                    
                                    <tr>
                                      <td colspan="3">
                                          <h6 class="m-0 text-end">Grand Total:</h6>
                                      </td>
                                      <td >{{app_details()->app_currency}}<span id="grand_total">{{number_format($grand_total, 2)}}</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                      </div>
                      
                     
                      <div id="alert_container" class="row p-2 my-3">
                        
                      </div>
                      <div class="row my-2">
                        <div class="col-sm-6">
                           
                        </div>
                        <!-- end col -->
                        <div class="col-sm-6">
                          <div class="text-sm-end">
                              <button type="submit" class="btn btn-outline-primary float-right submit-btn" >
                                <div class="spinner-border spinner-border-sm text-light visually-hidden loading_dots" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>&nbsp; Submit Order
                              </button>
                          </div>
                        </div>
                        <!-- end col -->
                      </div>
    								</div>
    							</div>
                </form>
						  </div>
              @else
              <div class="col-lg-9 ">
                <div class="alert alert-success" role="alert">
                    
                    <p class="mt-2">Order submit successfully! <a href="{{route('my-orders')}}">View order list</a></p>
                </div>
						  </div>

              @endif
              <!-- end col -->
  					</div>
  				</div>
  			</div>
      </div>

      <!-- Content Row end-->
    </div>
  </div>
</section>
@endsection
<!-- modals -->
@section('page_modals')

@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){

      const getAlert = (response, container_id) => {
          $.get("{{ route('html-functions', ['id' => 'get-alert']) }}", {
              alert_data: response,
              alert_type: 'danger'
          }, function(html) {
            $('#'+container_id).html(html);
          });
      };

      $(document).on('submit', '#checkoutForm', function(e){
        e.preventDefault();
        var loading = $(this).find('.loading_dots');
        var submitBtn = $(this).find('.submit-btn');
        let formData = $(this).serialize(); // Serialize form data
        $.ajax({
          type: "POST",
          url: "{{ route('crud-functions',['id' => 'order-add'])}}",
          data: formData, // Send serialized form data,
          beforeSend: function () {
              $(loading[0]).removeClass('visually-hidden');
              $(submitBtn[0]).prop('disabled', true);
          },
          success: function(res) {
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
            if(res.status === 'success'){
              toastr.success(res.message);
              window.location.reload();
            } else if(res.status === 'error'){
              toastr.error(res.message);
            }
          },
          error:  function(xhr, status, error) {
            let response = JSON.parse(xhr.responseText); 
            getAlert(response, 'alert_container');
            $(loading[0]).addClass('visually-hidden');
            $(submitBtn[0]).prop('disabled', false);
          }
        });
      })

      $(document).on('input', '.quantity', function(){
        var $quantityInput = $(this);
        var quantity = parseInt($quantityInput.val());
        var stock = $(this).data('stock');
        if(quantity == 0) {
          $(this).closest('.table-row').find('.display_qty').text(1);
          $quantityInput.val(1).trigger('change');
        } else if(quantity >= 1 && quantity <= stock ) {
          $(this).closest('.table-row').find('.display_qty').text(quantity);
          $quantityInput.trigger('change');
        } else if (quantity > stock) {
          $(this).closest('.table-row').find('.display_qty').text(stock);
          $quantityInput.val(stock).trigger('change');
          toastr.warning('Maximum stock reached!');
        } else if(quantity < 0) {
          $(this).closest('.table-row').find('.display_qty').text(1);
          $quantityInput.val(1).trigger('change');
        } 
      });

      $(document).on('click', '.plus-btn', function() {
          var $quantityInput = $(this).siblings('.quantity');
          var quantity = parseInt($quantityInput.val()); 
          var stock = parseInt($(this).data('stock')); 

          // Check if the current quantity is less than the stock
          if (quantity < stock) {
            $(this).closest('.table-row').find('.display_qty').text(quantity + 1);
            $quantityInput.val(quantity + 1).trigger('change');
          } else {
              toastr.warning('Maximum stock reached!');
          }
      });


      // Decrease Quantity
      $(document).on('click', '.minus-btn', function() {
          var $quantityInput = $(this).siblings('.quantity');
          var quantity = parseInt($quantityInput.val());
          var stock = $(this).data('stock');
          
          if(quantity > 1) {
            $(this).closest('.table-row').find('.display_qty').text(quantity - 1);
            $quantityInput.val(quantity - 1).trigger('change');
              
          }
      });


      $(document).on('change', '.quantity', function() {
        // Find all rows with the class 'table-row'
        var rows = $('.table-row');
        
        var grand_total = 0;

        // Iterate over each row
        rows.each(function() {
            var row = $(this);
            
            // Get the price and quantity from the current row
            var price = parseFloat(row.find('.display_price').text()); // Make sure to parse as float
            var quantity = parseInt(row.find('.display_qty').text()); // Make sure to parse as integer
            
            // Calculate the total for the current row
            var total = price * quantity;
            
            // Update the total for the current row and format it to 2 decimal places
            row.find('.row_total').text(total.toFixed(2));
            
            // Add the row total to the grand total
            grand_total += total;
        });
        
        // Update the grand total and format it to 2 decimal places
        $('#grand_total').text(grand_total.toFixed(2));
      });
    });
</script>
@endsection