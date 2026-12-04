<x-front-layout>

    <section class="hero-section dots-bg">
        <div class="container">
            <div class="row align-items-center g-5">
                {{-- TEXT --}}
                <div class="col-lg-6">
                    <x-alert />
                    <h1 class="hero-title">
                        Crispy Experience<br>
                        Crafted With <span>Precision</span>
                    </h1>
                    <p class="hero-desc">
                        Fresh ingredients, bold flavors, fast delivery and a premium dining experience built for quality
                        lovers.
                    </p>
                    @if ($component->branch)
                        <div class="home-branch-actions">
                            <a href="{{ route('restaurant.menu.index', [$restaurant, $component->branch]) }}" class="btn btn-gold hero-btn">
                                <bdi>{{ $component->branch->name }}</bdi>
                            </a>
                            <a class="home-branch-edit" href="{{ route('restaurant.branches', $restaurant) }}"
                                aria-label="{{ __('Change branch') }}" title="{{ __('Change branch') }}">
                                <i class="lni lni-pencil" aria-hidden="true"></i>
                            </a>
                        </div>
                    @else
                        <a href="{{ route('restaurant.branches', $restaurant) }}" class="btn btn-gold hero-btn">
                            {{ trans('Choose Branch') }}
                        </a>
                    @endif
                </div>

                {{-- IMAGE --}}
                <div class="col-lg-6 text-center">
                    <div class="hero-image-wrapper">
                        <img src="{{ asset('assets/images/hero/FoodGrids.png') }}" alt=""
                            class="hero-image">
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-front-layout>
