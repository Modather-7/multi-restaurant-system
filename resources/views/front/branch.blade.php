<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Select Location') }} | FoodGrids</title>
    <link rel="stylesheet" href="{{ asset('assets/css/main.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
</head>
<body class="foodgrids-branch-body dots-bg">
    <main class="w-100">
        <div class="container branch-container">
            <div class="branch-minimal-header text-center mb-5">
                <h1 class="branch-title">{{ __('Select Location') }}</h1>
                <p class="branch-subtitle">{{ __('Choose a branch to view the menu and order') }}</p>
            </div>

            <div class="row g-4 justify-content-center">
                @forelse ($branches as $option)
                    <form class="col-12 col-md-6" method="POST"
                        action="{{ route('restaurant.branches.select', [$restaurant, $option]) }}">
                        @csrf
                        <input type="hidden" name="next" value="{{ $next }}">
                        @if ($query !== '')
                            <input type="hidden" name="q" value="{{ $query }}">
                        @endif

                        <button class="restaurant-branch-row-card" type="submit">
                            <span class="branch-details-area">
                                <span class="branch-top-meta">
                                    <bdi class="branch-card-name">{{ $option->name }}</bdi>
                                </span>
                            </span>
                            <span class="branch-select-radio" aria-hidden="true">
                                <span class="radio-circle-ui"></span>
                            </span>
                        </button>
                    </form>
                @empty
                    <p class="text-center">{{ __('No branches are available right now.') }}</p>
                @endforelse
            </div>
        </div>
    </main>
</body>
</html>
