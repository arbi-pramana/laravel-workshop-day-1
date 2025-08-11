<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h2>Edit Transaction</h2>
    <form action="{{ url('transactions/update/' . $transaction->id) }}" method="POST">
        @method('PUT')
        @csrf
        <div>
            <label for="transaction_number">Transaction Number:</label>
            <input type="text" id="transaction_number" name="transaction_number"
                value="{{ $transaction->transaction_number }}" required>
        </div>
        <div>
            <label for="category_id">Category ID:</label>
            <select name="category_id" id="">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @if ($category->id == $transaction->category_id) selected="selected" @endif>
                        {{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="amount">Amount:</label>
            <input type="number" step="0.01" id="amount" name="amount" value="{{ $transaction->amount }}"
                required>
        </div>
        <button type="submit">Submit</button>
    </form>
</body>

</html>
