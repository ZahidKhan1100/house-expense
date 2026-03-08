<!DOCTYPE html>
<html>

<head>
    <title>House Expense Tracker</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-5xl mx-auto py-10">

        <h1 class="text-3xl font-bold text-center mb-8 text-gray-800">
            🏠 House Expense Tracker
        </h1>


        <!-- ADD EXPENSE CARD -->

        <div class="bg-white shadow-lg rounded-xl p-6 mb-8">

            <h2 class="text-xl font-semibold mb-4">Add Expense</h2>

            <form method="POST" action="/expense" class="grid grid-cols-4 gap-4">

                @csrf

                <select name="user" class="border p-2 rounded">
                    @foreach ($data['users'] ?? [] as $user)
                        <option value="{{ $user['name'] }}">
                            {{ $user['name'] }}
                        </option>
                    @endforeach
                </select>


                <select name="type" class="border p-2 rounded">
                    <option value="groceries">Groceries</option>
                    <option value="rent">Rent</option>
                    <option value="meat">Meat</option>
                </select>



                <input type="number" name="amount" step="0.01" placeholder="Amount" class="border p-2 rounded" />

                <button class="bg-blue-500 text-white rounded px-4 hover:bg-blue-600">
                    Add
                </button>

            </form>

        </div>



        <!-- EXPENSE TABLE -->

        <div class="bg-white shadow-lg rounded-xl p-6">

            <h2 class="text-xl font-semibold mb-4">Expenses</h2>

            <table class="w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="p-3">Person</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Action</th> <!-- New column -->
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data['expenses'] as $index => $e)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-3">{{ $e['user'] }}</td>
                            <td class="p-3 capitalize">{{ $e['type'] }}</td>
                            <td class="p-3 font-semibold">${{ number_format($e['amount'], 2) }}</td>
                            <td class="p-3">
                                <a href="/expense/delete/{{ $index }}"
                                    class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600"
                                    onclick="return confirm('Are you sure you want to delete this expense?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>



        <!-- BUTTONS -->

        <div class="flex justify-center gap-4 mt-8">

            <a href="/calculate" class="bg-green-500 text-white px-6 py-3 rounded-lg shadow hover:bg-green-600">

                Calculate Month

            </a>

            <a href="/reset" class="bg-red-500 text-white px-6 py-3 rounded-lg shadow hover:bg-red-600">

                Reset Month

            </a>

        </div>


    </div>

</body>

</html>
