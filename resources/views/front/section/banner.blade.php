<!------------ Home Banner ------------>
<section id="banner" class="parallax"
         style="background-image: url('{{ $banner && $banner->image ? asset('storage/banners/' . basename($banner->image)) : asset('front_template/images/home-bg-slideshow1.jpg') }}') !important; background-size: cover !important; background-position: center;">

    <div class="gradient-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-md-offset-2 col-md-8 col-sm-12">
                <h1 class="wow fadeInUp" data-wow-delay="1s">{{ $banner->title ?? 'Dream Vacations' }}</h1>
                <p class="wow fadeInUp" data-wow-delay="1s">{{ $banner->subtitle ?? 'The world is a book...' }}</p>

                @if($banner && $banner->btn_label)
                    <a href="{{ $banner->btn_link ?? '#' }}" class="wow fadeInUp btn btn-transparent-white btn-capsul btn-lg smoothScroll" data-wow-delay="1.3s">
                        {{ $banner->btn_label }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
