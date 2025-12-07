<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editing movies:') . $movie->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('movies.update', $movie) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') 
                    
                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700">title</label>
                        <input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ old('title', $movie->title) }}" required autofocus />
                        @error('title') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="summary" class="block font-medium text-sm text-gray-700">summary</label>
                        <textarea id="summary" class="block mt-1 w-full" name="summary">{{ old('summary', $movie->summary) }}</textarea>
                    </div>
                    
                    <div class="mt-4">
                        <label for="poster" class="block font-medium text-sm text-gray-700">New movie poster (optional)</label>
                        <input id="poster" type="file" name="poster" class="mt-1 block w-full" />
                        @if ($movie->poster_path)
                            <p class="text-sm text-gray-500 mt-1">The current poster already exists; uploading a new file will overwrite it.</p>
                        @endif
                        @error('poster') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                        Update movies
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>