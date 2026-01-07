<!-- layout -->
@extends('layouts.landing')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
<style>
  .is-checked {
    background-color: #4e73df;
    border-color: #4e73df;
    color: #fff;
  }
</style>
<section id="products" class="portfolio">
  <div class="container-xxl mt-5 ">
    <div class="row gap-md-4 gap-lg-0 d-flex justify-content-between   mb-4  mb-md-0" data-aos="fade-up" data-aos-delay="150">
      <div class="col-lg-6 d-flex justify-content-center align-items-center">
        <ul id="portfolio-flters" class="d-flex list-unstyled mx-2">
            <li data-filter="*" class="filter-active mx-2">All</li>
            @if(count($categories) > 0)
                @foreach ($categories as $category)
                    <li data-filter=".filter-{{ ucfirst($category->name) }}" class="mx-2">{{ $category->name }}</li>
                @endforeach
            @endif
        </ul>
      </div>

      <div class="col-lg-6 d-flex justify-content-center">
        <div id="sorts" class="button-group ">  
          <button class="button btn btn-sm btn-outline-primary is-checked" data-sort-by="original-order">original order</button>
          <button class="button btn btn-sm btn-outline-primary" data-sort-by="name">name</button>
          <button class="button btn btn-sm btn-outline-primary" data-sort-by="price">price</button>
          <button class="button btn btn-sm btn-outline-primary" data-sort-by="category">category</button>
        </div>
      </div>
    </div>

    <div class="row gap-md-4 gap-lg-0 portfolio-container mx-1 mx-md-0 " data-aos="fade-up" data-aos-delay="300"> 
        <div class="col-lg-12 ">
          <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-0 g-md-3" id="list-prod">
            @if(count($products) > 0)
              @foreach ($products as $product)
                <div class="col mb-5 portfolio-item filter-{{ucfirst($product->category->name)}}" data-category="{{ucfirst($product->category->name)}}">
                  @include('components.product-card')
                </div>
              @endforeach
            @else
            <div class="col-md-12">
              <div class="alert alert-warning" role="alert">
                <h4 class="alert-heading">No products available.</h4>
              </div> 
            </div>
            @endif
          </div>
        </div>
    </div>
  </div>
</section>
@endsection
<!-- modals -->
@section('page_modals')
<div class="modal fade" id="order-modal" tabindex="-1" role="dialog" aria-labelledby="viewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="viewModalTitle"></h5>
              <button class="close" type="button" data-bs-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">×</span>
              </button>
            </div>
            
        </div>
    </div>
</div>
@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){
      $(document).on('click', '.btnOrderNow', function(){ 
        var id = $(this).attr('name');
        $.ajax({
              type: "POST",
              url: "{{ route('home-functions',['id' => 'checkout-session'])}}",
              data: {product_id: id}, // Send serialized form data
              success: function(res) {
                  console.log(res.message);
                  window.location.replace("/checkout");
              },
              error:  function(xhr, status, error) {
                  let response = JSON.parse(xhr.responseText); 
                  console.log(response.message);
              }
          });
      }); 

      $(document).on('click', '.btnAddToCart', function(){
        var id = $(this).attr('name'); 
        $.ajax({
            type: "POST",
            url: "{{ route('crud-functions',['id' => 'cart-add'])}}",
            data: {'product_id': id}, // Send serialized form data
            success: function(res) {
              if(res.status == 'success'){
                toastr.success(res.message);
              } else if(res.status == 'failed'){
                toastr.warning(res.message);
              }
            },
            error:  function(xhr, status, error) {
              let res = JSON.parse(xhr.responseText); 
              toastr.error(res.message);
            }
        });
      });
    });
</script>
@endsection