<form id="orderForm">
    <div class="modal-body">
      <div class="row gap-md-3 gap-lg-0 ">
        <div class="col-lg-5 my-4 my-lg-0">  
          <div class="card">
            <div class="card-body">
              <input type="hidden" name="id" value="{{$data->id}}">
              <div class="row">
                <div class="col"><span>Current Status: </span><span class="text-primary">{{$data->status}}</span> </div>
              </div>
              <div class="row">
                <div class="col"><span>Type: </span><span class="text-muted">{{$data->type}}</span> </div>
              </div>
              <div class="row ">
                <div class="col"><span>Ordered By: </span><span class="text-muted">{{$data->user->name}}</span> </div>
              </div>
              <div class="row ">
                <div class="col"><span>Receiver: </span><span class="text-muted">{{$data->receiver_name}}</span> </div>
              </div>
              <div class="row">
                <div class="col"><span>Phone Number: </span><span class="text-muted">{{$data->phone_number}}</span> </div>
              </div>
              <div class="row">
                <div class="col"><span>Address: </span><span class="text-muted">{{$data->address}}</span> </div>
              </div>
              <!-- end card body -->
            </div>
          </div>
          @if(isset($isAdmin) && $data->status === 'Pendings') 
            <div class="card mt-3">
              <div class="card-body">
                <p class="card-title-desc">Fill information below</p>
                <div class="row">
                  <div class="form-group">
                      <label>Remarks </label>
                      <textarea class="form-control" rows="3" name="remarks" value="{{$data->remarks}}"></textarea>
                  </div>
                </div>
                <!-- end card body -->
              </div>
            </div>
          @endif
          @php
            $displayStatus = '';
          @endphp
          @if($isAdmin && $data->status == 'CANCELLED') 
            @php
              $displayStatus = 'd-none';
            @endphp
          @elseif(!$isAdmin && $data->status !== 'PENDING') 
            @php
              $displayStatus = 'd-none';
            @endphp
          @endif

            <div class="card mt-3 {{$displayStatus}}">
              <div class="card-body">
                <p class="card-title fw-bold">Change Status</p>
                <div class="row">
                  <div class="form-group">
                    <label for="status">Order Status <span class="text-danger">*</span></label>
                    <select class="form-control form-select" id="status" name="status" required>
                      <option value="">Select status</option>
                      @if($isAdmin && $data->status == 'PENDING') 
                        <option value="ACCEPTED">ACCEPT</option>
                        <option value="CANCELLED">CANCEL</option>
                      @elseif(!$isAdmin && $data->status == 'ACCEPTED') 
                        <option value="CANCELLED">CANCEL</option>
                      @elseif(!$isAdmin && $data->status == 'PENDING') 
                        <option value="CANCELLED">CANCEL</option>
                      @endif
                    </select>
                  </div>
                </div>
                <!-- end card body -->
              </div>
            </div>
          
        </div>
        <!-- next col -->
        <div class="col-lg-7">  
          <div class="card">
            <div class="card-body">
              <h4 class="card-title mb-4">Order Summary</h4>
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
                      @if(isset($data->order_items) && count($data->order_items) > 0)
                        @foreach($data->order_items as $item)
                          <tr class="table-row">
                            <input type="hidden" name="cart_ids[]" value="{{$item->id}}">
                            <input type="hidden" name="ids[]" value="{{$item->product->id}}">
                            <td scope="row">
                              <div style="overflow: hidden;">
                                  <img
                                    style="object-fit: cover;width:50px;height:50px"
                                    src="{{ $item->product->image }}"
                                    alt="Product Image"
                                  />
                              </div>
                            </td>
                            <td>
                                <h5 class="font-size-14 text-truncate">
                                    <span class="text-dark">{{ $item->product->name}}</span>
                                </h5>
                                <p class="text-muted mb-0">{{ app_details()->app_currency}}<span class="display_price">{{$item->product->price}}</span> x <span class="display_qty">{{ $item->quantity }}</span></p>
                            </td>
                            <td scope="row" >
                              <span>{{$item->quantity}}</span>
                            </td>
                            <td>{{app_details()->app_currency}}<span class="row_total">{{number_format($item->product->total = $item->product->price * $item->quantity, 2)}}</span></td>
                          </tr>
                          @php
                            $grand_total += $item->product->total;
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
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</form>