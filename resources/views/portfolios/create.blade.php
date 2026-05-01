<x-app-layout>
    <div class="p-6 max-w-2xl mx-auto">

        <h1 class="text-2xl font-bold mb-4">Add Project</h1>

        <form method="POST" action="{{ route('portfolios.store') }}" enctype="multipart/form-data">
            @csrf

            <input type="text" name="title" placeholder="Title" class="w-full mb-2">

            <textarea name="description" placeholder="Description" class="w-full mb-2"></textarea>

            <input type="text" name="demo_url" placeholder="Demo URL" class="w-full mb-2">

            <input type="text" name="github_url" placeholder="GitHub URL" class="w-full mb-2">

            <input type="file" name="image" class="w-full mb-2">

            <button class="bg-green-500 text-white px-4 py-2">
                Save
            </button>
        </form>

    </div>
</x-app-layout>