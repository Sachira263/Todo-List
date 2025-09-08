<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
     
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@3.3.3/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex items-center justify-center min-h-screen bg-gray-100">

    <div class="w-full max-w-md p-8 bg-white rounded-lg shadow-md">
        <h1 class="mb-6 text-3xl font-bold text-center text-green-600">Edit Todo</h1>

        <form action="{{ route('todos.update', $todo->_id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1 font-medium text-gray-700" for="title">Title</label>
                <input
                    type="text"
                    name="title"
                    id="title"
                    value="{{ $todo->title }}"
                    required
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400"
                >
            </div>

            <div>
                <label class="block mb-1 font-medium text-gray-700" for="description">Description</label>
                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-400"
                >{{ $todo->description }}</textarea>
            </div>

            <button
                type="submit"
                class="w-full px-4 py-2 text-white transition-colors bg-green-600 rounded-md hover:bg-green-700"
            >
                Update Todo
            </button>
        </form>
    </div>

</body>
</html>
