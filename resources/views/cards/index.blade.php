<x-layout>
    <h2 class="px-7 text-xl font-semibold mt-3">Currently Available Cards</h2>

    <ul class="grid grid-cols-3 gap-6 px-7 max-w-7xl">
        @foreach($cards as $card)
            <x-card href="{{ route('cards.show', $card->id) }}" :card="$card" />
        @endforeach
    </ul>

    <div class="max-w-7xl px-7">
        {{ $cards->links() }}
    </div>
</x-layout>