<!-- layout -->
@extends('layouts.landing')
<!-- style -->
@section('css_link')

@endsection
<!-- content -->
@section('page_content')
  <!-- ======= Hero Section ======= -->
  <section id="hero" class="d-flex align-items-center ">
    <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
      <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9 text-center">
          <h1>Catering Services</h1>
          <h2>Your Event, Our Passion</h2>
        </div>
      </div>
      <div class="text-center">
        <a href="/menu" class="btn-get-started ">Get Started</a>
      </div>


      <div class="row icon-boxes">
        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="200">
          <div class="icon-box">
            <div class="icon"><i class="ri-stack-line"></i></div>
            <h4 class="title"><a href="">Birthday Party Catering</a></h4>
            <p class="description">Voluptatum deleniti atque corrupti quos dolores et quas molestias excepturi</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="300">
          <div class="icon-box">
            <div class="icon"><i class="ri-palette-line"></i></div>
            <h4 class="title"><a href="">Wedding Reception Catering</a></h4>
            <p class="description">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="400">
          <div class="icon-box">
            <div class="icon"><i class="ri-command-line"></i></div>
            <h4 class="title"><a href="">Debut (18th Birthday) Catering</a></h4>
            <p class="description">Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia</p>
          </div>
        </div>

        <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0" data-aos="zoom-in" data-aos-delay="500">
          <div class="icon-box">
            <div class="icon"><i class="ri-fingerprint-line"></i></div>
            <h4 class="title"><a href="">Baby Shower Catering</a></h4>
            <p class="description">At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis</p>
          </div>
        </div>

      </div>
    </div>
  </section><!-- End Hero -->

  <main id="main">

    <!-- ======= About Section ======= -->
    <section class="container-xxl about ">
      <div class="row gap-md-4 gap-lg-0 " data-aos="fade-up"> 
        <div class="section-title">
          <h2>About Us</h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. </p>
        </div>

        <div class="row content">
          <div class="col-lg-6">
            <p>
              Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
              magna aliqua.
            </p>
            <ul>
              <li><i class="ri-check-double-line"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat</li>
              <li><i class="ri-check-double-line"></i> Duis aute irure dolor in reprehenderit in voluptate velit</li>
              <li><i class="ri-check-double-line"></i> Ullamco laboris nisi ut aliquip ex ea commodo consequat</li>
            </ul>
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0">
            <p>
              Ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate
              velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in
              culpa qui officia deserunt mollit anim id est laborum.
            </p>
            <!-- <a href="#" class="btn-learn-more">Learn More</a> -->
          </div>
        </div>
      </div>
    </section><!-- End About Section -->

    <!-- ======= Counts Section ======= -->
    <section  id="counts" class=" counts section-bg ">
      <div class="container">
        <div class="row gap-md-4 gap-lg-0 "> 
          <div class="row justify-content-end">
            <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
              <div class="count-box">
                <span data-jscounter-start="0" data-jscounter-end="65" data-jscounter-duration="2" class="jscounter"></span>
                <p>Happy Clients</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
              <div class="count-box">
                <span data-jscounter-start="0" data-jscounter-end="50" data-jscounter-duration="2" class="jscounter"></span>
                <p>Products</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
              <div class="count-box">
                <span data-jscounter-start="0" data-jscounter-end="7" data-jscounter-duration="2" class="jscounter"></span>
                <p>Services</p>
              </div>
            </div>
            <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
              <div class="count-box">
                <span data-jscounter-start="0" data-jscounter-end="2" data-jscounter-duration="2" class="jscounter"></span>
                <p>Years of services</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- End Counts Section -->

    <!-- ======= Products Section ======= -->
    @if(count($categories) > 0)
      @foreach ($categories as $key => $category)
        <section class="container {{ $key > 0 ? 'border-top border-2 ' : ''; }}">
          <div class="section-title " data-aos="fade-up">
            <h2>{{ucfirst($category->name) }}</h2>
            <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
          </div>
          <div class="row mx-1 mx-md-0" >
            <div class=" swiper" >
              <div class="swiper-wrapper">
                @if(count($category->products) > 0)
                  @foreach ($category->products as $product)
                  <div class="swiper-slide product" >
                    <div class="card shadow overflow-hidden">
                      <div class="position-relative overflow-hidden bg-light" style="height:250px">
                        <a data-fslightbox="category_{{ $product->category_id }}" data-caption="<h2>{{$product->name}}sd</h2><h3>{{$product->description}}</h3>" href="{{ $product->image }}">
                          <img class="img-fluid object-fit-cover position-absolute top-50 start-50 translate-middle" src="{{ $product->image }}" alt="..." />
                          <div class="hover-overlay">
                            <i class="eye-icon fas fa-eye"></i>
                          </div>
                        </a>
                      </div>
                    </div>
                  </div>
                  @endforeach
                @endif
              </div>
              <div class="swiper-pagination"></div>
            </div>
          </div>
        </section>
      @endforeach
    @endif
    
  </main> 

 
@endsection
<!-- modals -->
@section('page_modals')

@endsection
<!-- script -->
@section('page_script')
<script type="module">
    $(document).ready(function(){
     
    });
</script>
@endsection