<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center py-10">

<div class="w-full max-w-4xl bg-white shadow-xl rounded-2xl p-8">

    <h1 class="text-3xl font-bold text-center text-gray-800 mb-8">
        📤 Image Upload System
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-6 text-center">
            {{ session('success') }}
        </div>
    @endif

    <!-- Single Upload -->
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3 text-gray-700">Upload Single Image</h2>

        <form action="{{ route('photos.store.single') }}" method="POST" enctype="multipart/form-data"
              class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border">
            @csrf

            <input type="file" name="image"
                   class="block w-full text-sm text-gray-600 border rounded-lg p-2 bg-white"
                   required>

            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg transition">
                Upload
            </button>
        </form>
    </div>

    <!-- Multiple Upload -->
    <div class="mb-10">
        <h2 class="text-xl font-semibold mb-3 text-gray-700">Upload Multiple Images</h2>

        <form action="{{ route('photos.store.multiple') }}" method="POST" enctype="multipart/form-data"
              class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border">
            @csrf

            <input type="file" name="images[]" multiple
                   class="block w-full text-sm text-gray-600 border rounded-lg p-2 bg-white"
                   required>

            <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg transition">
                Upload
            </button>
        </form>
    </div>

    <!-- Gallery -->
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Uploaded Photos</h2>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
        @foreach($photos as $photo)
            <div class="bg-gray-50 border rounded-xl p-3 shadow hover:shadow-lg transition">

                <img src="{{ asset('images/'.$photo->image) }}"
                     class="w-full h-40 object-cover rounded-lg">

                <form action="{{ route('photos.destroy', $photo->id) }}" method="POST"
                      class="mt-3 text-center">
                    @csrf
                    @method('DELETE')

                    <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg w-full transition">
                        🗑 Delete
                    </button>
                </form>

            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $photos->links() }}
    </div>

</div>

</body>
</html>