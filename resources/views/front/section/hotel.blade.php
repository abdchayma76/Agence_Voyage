<section id="hotels" class="parallax">
  <div class="container">
    <div class="row">

      <div class="col-md-12">
        <div class="col-md-offset-2 col-md-8 col-sm-offset-1 col-sm-10 text-center">
          <div class="wow fadeInUp section-title" data-wow-delay="1s">
            <h2>
              Best Hotels out there
              <small>The great advantage of a hotel is that it is a refuge from home life.</small>
            </h2>
          </div>
        </div>

        <div class="iso-section wow fadeInUp text-center" data-wow-delay="0.5">

          <ul class="filter-wrapper clearfix">
            <li><a href="#" data-filter="*" class="selected opc-main-bg">All</a></li>
            {{-- التحقق من وجود الوجهات قبل عمل Loop --}}
            @if(isset($destinations))
                @foreach($destinations as $dest)
                  <li><a href="#" class="opc-main-bg" data-filter=".{{ \Illuminate\Support\Str::slug($dest->name) }}">{{ $dest->name }}</a></li>
                @endforeach
            @endif
          </ul>

          <div class="iso-box-section wow fadeInUp" data-wow-delay="0.9s">
            <div class="iso-box-wrapper col4-iso-box">

              {{-- الحل المصحح هنا: نتحقق من وجود المتغير أولاً --}}
              @if(isset($hotels) && $hotels->count() > 0)
                @foreach($hotels as $hotel)
                  <div class="iso-box {{ \Illuminate\Support\Str::slug($hotel->destination->name ?? 'general') }} col-md-4 col-sm-6">
                    <div class="gallery-thumb">
                      <a href="{{ asset('storage/' . $hotel->image) }}" data-lightbox-gallery="food-gallery">
                        <img src="{{ asset('storage/' . $hotel->image) }}"
                             class="fluid-img"
                             alt="{{ $hotel->name }}"
                             style="height: 250px; width: 100%; object-fit: cover;">

                        <div class="gallery-overlay">
                          <div class="gallery-item">
                            <i class="fa fa-search"></i>
                          </div>
                        </div>
                      </a>
                    </div>
                    <h3 class="mt-2">{{ $hotel->name }}</h3>
                    <p class="text-muted small">
                        {{ $hotel->stars }} ⭐ | {{ $hotel->price }} DT
                        <br>
                        <span class="text-primary">{{ $hotel->destination->name ?? '' }}</span>
                    </p>
                  </div>
                @endforeach
              @else
                <div class="col-md-12 text-center">
                    <p>Aucun hôtel trouvé.</p>
                </div>
              @endif

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>
