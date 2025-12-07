<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-xl sm:rounded-lg mb-8 flex">
                @if ($movie->poster_path)
                    <img src="{{ Storage::url($movie->poster_path) }}" alt="{{ $movie->title }} Poster" class="w-48 h-auto object-cover rounded mr-6">
                @endif
                
                <div>
                    <h1 class="text-3xl font-bold mb-2">{{ $movie->title }} ({{ $movie->release_year }})</h1>
                    <p class="mb-4">{{ $movie->summary }}</p>
                    
                    
                    <p class="mt-2">
                        <strong>actor:</strong> 
                        @forelse ($movie->actors as $actor)
                            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">
                                {{ $actor->name }}
                            </span>
                        @empty
                        No actor information available.
                        @endforelse
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>