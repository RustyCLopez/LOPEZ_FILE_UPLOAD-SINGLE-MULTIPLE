<!DOCTYPE html>
<html>
<head>
    <title>Gallery</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen py-10">

<div class="max-w-6xl mx-auto bg-white shadow-xl rounded-2xl p-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            🖼 LOPEZ RUSTY Gallery
        </h1>

        <a href="/upload"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
            + Upload More
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach($photos as $photo)
            <div class="bg-gray-50 border rounded-xl overflow-hidden shadow hover:shadow-lg transition">

                <img src="{{ asset('images/'.$photo->image) }}"
                     class="w-full h-44 object-cover">

                <div class="p-3">

                    <form action="{{ route('photos.destroy', $photo->id) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 hover:bg-red-600 text-white w-full py-2 rounded-lg transition">
                            🗑 Delete
                        </button>
                    </form>

                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $photos->links() }}
    </div>

</div>

</body>
</html>