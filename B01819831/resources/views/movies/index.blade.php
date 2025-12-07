<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Movie List') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:-px-8">
            
            @if (auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('movies.create') }}" class="bg-blue-900 hover:bg-blue-950 text-white font-bold py-2 px-4 rounded mb-4 inline-block">
                    Create a new movie
                </a>
            @endif

            <div class="mb-6 bg-white p-4 shadow-sm sm:rounded-lg">
                <form method="GET" action="{{ route('movies.index') }}" class="flex flex-wrap items-end gap-4">
                    
                    <div>
                        <label for="search" class="block text-sm font-medium text-gray-700">Search title/summary</label>
                        <input type="text" name="search" id="search" placeholder="Enter keywords..." 
                               value="{{ old('search', $search ?? '') }}" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    
                    <button type="submit" class="bg-indigo-900 hover:bg-indigo-950 text-white font-bold py-2 px-4 rounded h-10">
                    confirm
                    </button>

                    @if (($search ?? null))
                        <a href="{{ route('movies.index') }}" class="text-gray-500 hover:text-gray-700 underline text-sm h-10 pt-3">
                        Reset
                        </a>
                    @endif
                </form>
            </div>
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($movies->isEmpty())
                        <p class="text-center text-gray-500">No matching movie found.</p>
                    @endif
                    
                    @foreach ($movies as $movie)
                        <div class="border-b pb-4 mb-4 flex justify-between items-center">
                            
                            <div>
                                <a href="{{ route('movies.show', $movie) }}" class="hover:text-indigo-600"> 
                                    <h3 class="text-2xl font-bold">{{ $movie->title }} ({{ $movie->release_year }})</h3>
                                </a>
                            </div>

                            @if (auth()->check() && auth()->user()->role === 'admin')
                                <div class="flex space-x-2">
                                    <a href="{{ route('movies.edit', $movie) }}" class="bg-yellow-700 hover:bg-yellow-800 text-white font-bold py-2 px-4 rounded text-sm">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('movies.destroy', $movie) }}" onsubmit="return confirm('Are you sure you want to delete this movie?');">
                                        @csrf
                                        @method('DELETE') 
                                        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded text-sm">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>