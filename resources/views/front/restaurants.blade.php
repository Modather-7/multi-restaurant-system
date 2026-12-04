<x-guest-layout>
    <h1 class="mb-4 text-xl font-semibold text-gray-900 dark:text-gray-100">{{ __('Choose a Restaurant') }}</h1>

    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
        @forelse ($restaurants as $restaurant)
            <li>
                <a class="block py-3 text-gray-900 underline dark:text-gray-100"
                    href="{{ route('restaurant.home', ['locale' => app()->getLocale(), 'restaurant' => $restaurant->slug]) }}">
                    {{ $restaurant->name }}
                </a>
            </li>
        @empty
            <li class="py-3 text-gray-600 dark:text-gray-400">{{ __('No restaurants are available right now.') }}</li>
        @endforelse
    </ul>

    {{ $restaurants->links() }}
</x-guest-layout>
