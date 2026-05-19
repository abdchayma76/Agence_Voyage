<section id="location" class="parallax">
  <div class="container">
    <div class="row">

      <div class="col-md-offset-2 col-md-8 col-sm-offset-1 col-sm-10">
        <div class="wow fadeInUp section-title" data-wow-delay="1s">
          <h2>
            Top Locations
            <small>Every day is a journey, and the journey itself is home.</small>
          </h2>
        </div>
      </div>

      @if(isset($destinations) && $destinations->count() > 0)
        @foreach($destinations as $index => $destination)
          <div class="col-md-6 col-sm-12">
            <div class="media wow fadeInUp" data-wow-delay="{{ 0.5 + ($index * 0.1) }}s">

              <div class="media-object pull-left">
                <img src="{{ asset('storage/' . $destination->image) }}"
                     class="img-responsive"
                     style="width: 150px; height: 100px; object-fit: cover; border-radius: 5px;"
                     alt="{{ $destination->name }}">
              </div>

              <div class="media-body">
                <h3 class="media-heading">{{ $destination->name }}</h3>
                <p>
                  {{ \Illuminate\Support\Str::limit($destination->description, 120) }}
                </p>

                <a href="{{ route('front.destination.details', $destination->slug) }}"
                   class="btn btn-capsul btn-transparent-prime">
                   Explore Now
                </a>
              </div>

            </div>
          </div>
        @endforeach
      @else
        <div class="col-md-12 text-center">
          <p>Aucune destination disponible pour le moment.</p>
        </div>
      @endif

    </div>
  </div>
</section>
