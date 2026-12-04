<x-front-layout title="Our Fine Menu">

    {{-- HERO --}}
    <section class="menu-hero-section dots-bg">
        <div class="container">
            <div class="menu-hero-content text-center">
                <x-alert />
                <a class="navbar-brand menu-brand" href="{{ route('restaurant.home', $restaurant) }}">Food<span class="text-gold">Grids</span></a>
                <h1 class="menu-title">
                    {{ trans('Our Menu') }}
                </h1>
            </div>
        </div>
    </section>

    @if ($categories->isNotEmpty())
        <div class="menu-category-bar">
            <div class="container">
                <nav class="menu-category-strip" aria-label="{{ __('Browse categories') }}">
                    @foreach ($categories as $category)
                        <a href="#cat-{{ $category->id }}"><bdi>{{ $category->name }}</bdi></a>
                    @endforeach
                </nav>
            </div>
        </div>
    @endif

    {{-- PRODUCTS --}}
    <section class="menu-products-section dots-bg">
        <div class="container">
            <p class="menu-no-results" role="status" hidden>{{ __('No dishes or categories match your search.') }}</p>
            @if ($categories->isEmpty())
                <p class="menu-no-results">{{ __('This branch has no dishes available right now.') }}</p>
            @endif

            @if($categories->isNotEmpty() && $categories->first()->image)

                <div class="menu-banner-top">
                    <img
                        src="{{ asset('storage/' . $categories->first()->image) }}"
                        alt="{{ $categories->first()->name }}"
                    >
                </div>

            @endif

            @foreach ($categories as $category)
                @if ($category->products->count())
                    {{-- CATEGORY BLOCK --}}
                    <div class="category-block mb-5" id="cat-{{ $category->id }}" tabindex="-1">

                        <div class="category-header mb-4">
                            <h3 class="category-title fw-italic text-dark mb-0">
                                {{ $category->name }}
                            </h3>
                        </div>

                        {{-- PRODUCTS --}}
                        <div class="category-content">
                            <div class="row">
                                @foreach ($category->products as $product)
                                    <div class="col-lg-3 col-md-4 col-12 mb-3" data-menu-product="{{ $product->name }}">
                                        <div class="menu-card-slot">
                                            <x-product-card :product="$product" :restaurant="$restaurant" :branch="$branch" />
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    {{-- Banner Between Categories --}}
                    @if (!$loop->last && $categories[$loop->index + 1]->image)
                        <div class="menu-banner-between">
                            <img
                                src="{{ asset('storage/' . $categories[$loop->index + 1]->image) }}"
                                alt="{{ $categories[$loop->index + 1]->name }}"
                            >
                        </div>
                    @endif
                @endif
            @endforeach
        </div>
    </section>

    @if ($categories->isNotEmpty())
        @push('scripts')
        <script>
            {
                const bar = document.querySelector('.menu-category-bar');
                const navbar = document.querySelector('.modern-navbar');
                const strip = bar.querySelector('.menu-category-strip');
                let drag;
                let dragged = false;
                let frame = 0;
                let nextScroll;
                let momentumFrame = 0;
                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
                const stopMomentum = () => cancelAnimationFrame(momentumFrame);
                strip.addEventListener('pointerdown', event => {
                    stopMomentum();
                    dragged = false;
                    if (event.pointerType !== 'mouse' || event.button !== 0) return;
                    drag = { id: event.pointerId, x: event.clientX, scroll: strip.scrollLeft,
                        lastX: event.clientX, lastTime: event.timeStamp, velocity: 0 };
                });
                window.addEventListener('pointermove', event => {
                    if (!drag || event.pointerId !== drag.id) return;
                    const distance = event.clientX - drag.x;
                    if (!dragged && Math.abs(distance) < 6) return;
                    if (!dragged) strip.setPointerCapture(event.pointerId);
                    dragged = true;
                    const elapsed = Math.max(8, event.timeStamp - drag.lastTime);
                    const speed = (drag.lastX - event.clientX) / elapsed;
                    const weight = 1 - Math.exp(-elapsed / 35);
                    drag.velocity += (Math.max(-2, Math.min(2, speed)) - drag.velocity) * weight;
                    drag.lastX = event.clientX;
                    drag.lastTime = event.timeStamp;
                    nextScroll = drag.scroll - distance;
                    if (!frame) {
                        frame = requestAnimationFrame(() => {
                            strip.scrollTo({ left: nextScroll, behavior: 'instant' });
                            frame = 0;
                        });
                    }
                });
                const stopDrag = () => { drag = null; };
                window.addEventListener('pointerup', event => {
                    if (!drag || event.pointerId !== drag.id) return;
                    const { velocity, lastTime } = drag;
                    stopDrag();
                    if (!dragged || reducedMotion.matches || event.timeStamp - lastTime > 90 || Math.abs(velocity) < .08) return;
                    let speed = velocity * Math.exp(-(event.timeStamp - lastTime) / 110);
                    let position = nextScroll;
                    let previous = performance.now();
                    const glide = now => {
                        const elapsed = Math.min(32, now - previous);
                        previous = now;
                        const decay = Math.exp(-elapsed / 210);
                        position += speed * 210 * (1 - decay);
                        speed *= decay;
                        strip.scrollTo({ left: position, behavior: 'instant' });
                        if (Math.abs(speed) >= .05 && Math.abs(strip.scrollLeft - position) < 2) {
                            momentumFrame = requestAnimationFrame(glide);
                        }
                    };
                    momentumFrame = requestAnimationFrame(glide);
                });
                window.addEventListener('pointercancel', stopDrag);
                window.addEventListener('blur', () => { stopDrag(); stopMomentum(); });
                strip.addEventListener('wheel', stopMomentum, { passive: true });
                strip.addEventListener('dragstart', event => event.preventDefault());
                strip.addEventListener('click', event => {
                    if (dragged && event.detail) event.preventDefault();
                    dragged = false;
                }, true);
                const links = [...strip.querySelectorAll('a')];
                const sections = links.map(link => document.getElementById(link.hash.slice(1)));
                strip.addEventListener('click', event => {
                    if (event.defaultPrevented || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                    const section = sections[links.indexOf(event.target.closest('a'))];
                    if (!section) return;
                    event.preventDefault();
                    section.scrollIntoView({ block: 'start' });
                });
                const search = navbar.querySelector('.menu-search input');
                const results = document.querySelector('.menu-products-section');
                const emptyMessage = results.querySelector('.menu-no-results');
                const normalize = text => text.toLowerCase().normalize('NFKD')
                    .replace(/[\p{M}ـ]/gu, '').replace(/ى/g, 'ي');
                const categories = sections.map((section, index) => ({
                    section,
                    link: links[index],
                    name: normalize(links[index].textContent),
                    products: [...section.querySelectorAll('[data-menu-product]')].map(product => ({
                        element: product,
                        name: normalize(product.dataset.menuProduct),
                    })),
                }));
                let visibleCategories = categories;
                let current;
                const highlightCategory = () => {
                    const threshold = bar.getBoundingClientRect().bottom + 16;
                    const atEnd = window.scrollY > 0 && Math.ceil(window.scrollY + window.innerHeight) >= document.documentElement.scrollHeight;
                    let index = visibleCategories.length - 1;
                    while (!atEnd && index > 0 && visibleCategories[index].section.getBoundingClientRect().top > threshold) index--;
                    const link = visibleCategories[index]?.link;
                    if (link === current) return;
                    current?.removeAttribute('aria-current');
                    current = link;
                    if (!current) return;
                    current.setAttribute('aria-current', 'location');
                    const bounds = strip.getBoundingClientRect();
                    const item = link.getBoundingClientRect();
                    if (!drag && (item.left < bounds.left || item.right > bounds.right)) {
                        strip.scrollBy({ left: item.left - bounds.left - (bounds.width - item.width) / 2 });
                    }
                };
                const filterMenu = () => {
                    const query = normalize(search.value.trim());
                    const words = query ? query.split(/\s+/) : [];
                    visibleCategories = categories.filter(({ section, link, name, products }) => {
                        let hasMatches = false;
                        for (const { element, name: productName } of products) {
                            element.hidden = !words.every(word => name.includes(word) || productName.includes(word));
                            hasMatches ||= !element.hidden;
                        }
                        section.hidden = link.hidden = !hasMatches;
                        return hasMatches;
                    });
                    results.classList.toggle('is-filtered', words.length > 0);
                    emptyMessage.hidden = visibleCategories.length > 0;
                    if (results.getBoundingClientRect().top < bar.getBoundingClientRect().bottom) {
                        results.scrollIntoView({ behavior: 'instant' });
                    }
                    highlightCategory();
                };
                search.form.addEventListener('submit', event => { event.preventDefault(); filterMenu(); });
                if (search.value) filterMenu();
                search.addEventListener('input', filterMenu);
                window.addEventListener('scroll', highlightCategory, { passive: true });
                const measureNavigation = () => {
                    const headerHeight = navbar.offsetHeight;
                    bar.style.setProperty('--menu-navbar-height', `${headerHeight}px`);
                    bar.parentElement.style.setProperty('--menu-navigation-height', `${headerHeight + bar.offsetHeight}px`);
                    highlightCategory();
                };
                measureNavigation();
                const resize = new ResizeObserver(measureNavigation);
                resize.observe(navbar);
                resize.observe(bar);
            }
        </script>
        @endpush
    @endif


</x-front-layout>
