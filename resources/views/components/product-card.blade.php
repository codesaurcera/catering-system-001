<div class="card shadow overflow-hidden ">
  <div class="position-relative overflow-hidden bg-light" style="height:250px">
      <img class="img-fluid object-fit-cover position-absolute top-50 start-50 translate-middle" src="{{ $product->image }}" alt="..." />
      @if($product->stock <= 0)
        <div class="position-absolute bottom-0 start-0 px-3 py-2 bg-black text-white">OUT OF STOCK</div>
      @endif
  </div>
  <div class="card-body">
    <div class="row mt-2 ">
      <div class="col">
        <span class="badge bg-orange text-white mb-2">{{$product->category->name}}</span>
      </div>
        <h5 class="card-title text-dark name">{{ $product->uc_name }}</h5>
    </div>
    <div class="row text-tomato mb-2">
      <div class="fs-5 price" data-price="{{number_format($product->price,2)}}">{{app_details()->app_currency}}{{number_format($product->price,2)}}</div>
    </div>
    @php
      $hide = '';
      if(!isset($user)) {
        $hide = 'd-none';
        $disable = 'disabled';
        $color = 'secondary';
      } else if(isset($user) && $user->id == $product->user->id || isset($user) && $user->type == "ADMIN" || $product->stock == 0 ) {
        $disable = 'disabled';
        $color = 'secondary';
      } else if(isset($user) && $user->id != $product->user->id) {
        $disable = '';
        $color = 'warning';
      } else {
        $hide = 'd-none';
        $disable = '';
        $color = 'warning';
      }
    @endphp
    <div class="row">
      <div class="d-grid mx-auto mb-2">
        <button {{ $disable }} name="{{ $product->id }}"  class="btn btn-outline-{{$color}} btnAddToCart {{$hide}}" type="button">Add to Cart</a>
      </div>
    </div>
    <div class="row">
      <div class="d-grid mx-auto ">
        <button {{ $disable }} name="{{ $product->id }}"  class="btn btn-outline-{{$color}} btnOrderNow {{$hide}}" type="button">Order Now</a>
      </div>
    </div>

  </div>
</div>
