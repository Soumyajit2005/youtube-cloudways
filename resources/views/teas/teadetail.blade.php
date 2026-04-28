<x-layout>

    <h1>Tea details</h1>
    <h2 class="text-3xl font-bold">{{ $tea['name'] }}</h2>
    <p class="text-3xl">Price: ${{ $tea['price'] }}</p>
    <a href="/teas">Go back</a>

</x-layout>