<!DOCTYPE html>
<html>
<head>
    <title>Jannah Digital Teknologi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-6xl mx-auto py-10">

    <h1 class="text-3xl font-bold text-center mb-10">
        Jannah Digital Teknologi 🚀
    </h1>

    <p class="text-center text-gray-600 mb-10">
        Web Development Agency from Indonesia
    </p>

    <!-- TEAM SECTION -->
    <h2 class="text-2xl font-bold mb-5">Our Team</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

        @foreach($users as $user)
        <div class="bg-white p-5 rounded shadow text-center">

            @if($user->profile && $user->profile->photo)
                <img src="{{ Storage::url($user->profile->photo) }}"
                     class="w-20 h-20 mx-auto rounded-full mb-3">
            @else
                <img src="https://ui-avatars.com/api/?name={{ $user->name }}"
                     class="w-20 h-20 mx-auto rounded-full mb-3">
            @endif

            <h3 class="font-bold">{{ $user->name }}</h3>

            <p class="text-sm text-gray-500">
                {{ $user->profile->position ?? 'Developer' }}
            </p>

        </div>
        @endforeach

    </div>

</div>

</body>
</html>