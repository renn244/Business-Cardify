<x-layout>
    <h2 class="px-7 text-xl font-semibold mt-3">Card Name - {{ $card->name }} </h2>

    <div class="px-7">
        <div class="max-w-md bg-white rounded-lg shadow-lg p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">

                    {{-- @if(!blank($card->logo_path))
                        <img src="{{ $card->logo_path }}" alt="{{ $card->company }} logo" class="w-12 h-12 rounded-full object-cover">
                    @endif --}}

                    <div>
                        <h2 class="text-xl font-semibold text-gray-900">{{ $card->name }}</h2>
                        <p class="text-gray-600 text-sm">{{ $card->company }}</p>
                    </div>
                </div>
                <div>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-400 {{ $card->favorite ? '' : 'opacity-20' }}" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.462a1 1 0 00.95-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>

            <div class="text-gray-700 text-sm space-y-1">
                <p>
                    <span class="font-medium">Email:</span> {{ $card->email }}
                </p>
                <p>
                    <span class="font-medium">Phone:</span> {{ $card->phone }}
                </p>
                <p>
                    <span class="font-medium">Website:</span> {{ $card->website }}
                </p>
                <p>
                    <span class="font-medium">Address:</span> {{ $card->address }}
                </p>
            </div>
        </div>
    </div>

    <div class="px-7 mt-4 flex gap-2">
        <form action="{{ route('cards.destroy', $card->id) }}" method="POST">
            @csrf
            @method('DELETE')

            <button type="submit" class="focus:outline-none text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-900">
                Delete
            </button>
        </form>    

        <form action="{{ route('cards.edit', $card->id) }}">
            @csrf
            @method('GET')

            <button type="submit" class="focus:outline-none text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-900">
                Edit
            </button>
        </form>
    </div>
</x-layout>