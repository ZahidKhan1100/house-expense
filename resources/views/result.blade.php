<!DOCTYPE html>
<html>
<head>
<title>Monthly Result</title>

<script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100 min-h-screen">

<div class="max-w-4xl mx-auto py-10">

<h1 class="text-3xl font-bold text-center mb-8">
📊 Monthly Result
</h1>

<!-- BALANCES TABLE -->
<div class="bg-white shadow-xl rounded-xl p-6">

<table class="w-full">

<thead>
<tr class="bg-gray-200">

<th class="p-3 text-left">Name</th>
<th class="p-3 text-left">Spent</th>
<th class="p-3 text-left">Should Pay</th>
<th class="p-3 text-left">Balance</th>

</tr>
</thead>

<tbody>

@foreach($balances as $r)

<tr class="border-b hover:bg-gray-50">

<td class="p-3 font-medium">{{$r['name']}}</td>

<td class="p-3">€{{number_format($r['spent'],2)}}</td>

<td class="p-3">€{{number_format($r['shouldPay'],2)}}</td>

<td class="p-3">

@if($r['balance'] > 0)

<span class="text-green-600 font-bold">
+€{{number_format($r['balance'],2)}}
</span>

@else

<span class="text-red-600 font-bold">
€{{number_format($r['balance'],2)}}
</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

<!-- WHO PAYS WHO -->
<h2 class="text-xl font-bold mt-10 mb-4">Who Pays Who</h2>

<div class="bg-white p-6 rounded-xl shadow">

@if(count($transactions) > 0)
    @foreach($transactions as $t)
    <div class="flex justify-between border-b py-2">
        <span class="font-medium text-red-600">{{$t['from']}}</span>
        <span>→</span>
        <span class="font-medium text-green-600">{{$t['to']}}</span>
        <span class="font-bold">€{{number_format($t['amount'],2)}}</span>
    </div>
    @endforeach
@else
    <p class="text-gray-500 text-center">No transactions needed. All balances are settled!</p>
@endif

</div>

<!-- BACK BUTTON -->
<div class="text-center mt-8">
<a href="/"
class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600">
Back
</a>
</div>

</div>

</body>
</html>