<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Edit Actor: ') . $actor->name }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('actors.update', $actor) }}">
                    @csrf
                    @method('PUT') <div>
                        <label for="name" class="block font-medium text-sm text-gray-700">Actor Name</label>
                        <input id="name" class="block mt-1 w-full" type="text" name="name" value="{{ old('name', $actor->name) }}" required autofocus />
                        @error('name') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                    <div class="flex items-center justify-end mt-4">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                            Update Actor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>