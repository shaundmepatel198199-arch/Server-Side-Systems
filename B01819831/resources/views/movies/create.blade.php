<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create a new movie') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('movies.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div>
                        <label for="title" class="block font-medium text-sm text-gray-700">Title</label>
                        <input id="title" class="block mt-1 w-full" type="text" name="title" value="{{ old('title') }}" required autofocus />
                        @error('title') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="summary" class="block font-medium text-sm text-gray-700">Summary</label>
                        <textarea id="summary" class="block mt-1 w-full" name="summary">{{ old('summary') }}</textarea>
                        @error('summary') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="release_year" class="block font-medium text-sm text-gray-700">Release Year</label>
                        <input id="release_year" class="block mt-1 w-1/4" type="number" name="release_year" value="{{ old('release_year') }}" />
                        @error('release_year') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                
                    <div class="mt-4">
                        <label for="actors" class="block font-medium text-sm text-gray-700">Actors (Select Multiple)</label>
                        <select id="actors" name="actors[]" multiple class="block mt-1 w-full h-32">
                            @foreach ($actors as $actor)
                                <option value="{{ $actor->id }}" @selected(in_array($actor->id, old('actors', [])))>
                                    {{ $actor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('actors') <span class="text-red-500">{{ $message }}</span> @enderror
                        @error('actors.*') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mt-4">
                        <label for="poster" class="block font-medium text-sm text-gray-700">Movie Poster</label>
                        <input id="poster" type="file" name="poster" class="mt-1 block w-full" required />
                        @error('poster') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                    
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="bg-red-700 hover:bg-red-800 text-white font-bold py-2 px-4 rounded">
                            Save Movie
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>