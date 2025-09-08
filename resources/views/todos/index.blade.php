<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen p-6 bg-gray-100">

    <div class="max-w-3xl p-6 mx-auto bg-white rounded-lg shadow-md">
        <h1 class="mb-6 text-3xl font-bold text-center text-gray-800">Todo List</h1>

        <div class="mb-6 text-right">
            <a href="{{ route('todos.create') }}"
               class="px-4 py-2 text-white transition bg-blue-500 rounded hover:bg-blue-600">
               Add New Todo
            </a>
        </div>

        <ul class="space-y-4">
            @foreach($todos as $todo)
                <li class="flex items-center justify-between p-4 transition rounded shadow-sm bg-gray-50 hover:shadow-md">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-700">{{ $todo->title }}</h2>
                        <p class="text-gray-500">{{ $todo->description }}</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('todos.edit', $todo->_id) }}"
                           class="px-3 py-1 text-white transition bg-yellow-400 rounded hover:bg-yellow-500">
                           Edit
                        </a>
                        <form action="{{ route('todos.destroy', $todo->_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1 text-white transition bg-red-500 rounded hover:bg-red-600">
                                Delete
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

</body>
</html>



