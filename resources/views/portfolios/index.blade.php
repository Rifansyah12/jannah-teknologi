<x-app-layout>
    <div class="p-6 max-w-6xl mx-auto">

        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">My Portfolio</h1>
            <a href="{{ route('portfolios.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">
                + Add Project
            </a>
        </div>

        <div class="grid grid-cols-3 gap-4">
            @foreach($portfolios as $p)
                <div class="border p-4 rounded">
                    
                    @if($p->image)
                        <img src="{{ Storage::url($p->image) }}" class="w-full h-40 object-cover mb-2">
                    @endif

                    <h2 class="font-bold">{{ $p->title }}</h2>
                    <p class="text-sm text-gray-500">{{ $p->description }}</p>

                </div>
            @endforeach
        </div>

    </div>
</x-app-layout>