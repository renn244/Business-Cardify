<x-layout>
    <h2 class="px-7 text-xl font-semibold mt-3">Currently Available Cards</h2>

    <ul class="flex flex-wrap gap-6">
        @foreach($cards as $card)
            <x-card href="/cards/{{ $card['name'] }}" :card="$card" />
        @endforeach
    </ul>
</x-layout>