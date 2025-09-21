<x-layout>
    <h2 class="px-7 text-xl font-semibold mt-3">Currently Available Cards</h2>

    <ul class="flex flex-wrap gap-6 px-7">
        @foreach($cards as $card)
            <x-card href="/cards/{{ $card['id'] }}" :card="$card" />
        @endforeach
    </ul>
</x-layout>