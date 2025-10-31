<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <x-bootstrap></x-bootstrap>
</head>
<body>
    <form action="{{ route('register.info') }}" method="post" class="form">
        @csrf
        <label for="">Full Name
            <input required type="text" name="full_name">
        </label>
        <label for="">Date Of birth
            <input required type="date" name="date_of_birth">
        </label>
        <label for="">Id number
            <input required type="text" name="id_number">
        </label>
        <label for="">Job
            <input required type="text" name="job">
        </label>
        <label for="">Wage
            <input required type="number" min="1000" max="1000000" name="wage">
        </label>
        <label for="">Credit Card Name
            <input required type="text" name="credit_card_name">
        </label>
        <label for="">Credit Card Number
            <input required type="number" name="credit_card_number">
        </label>
        <input required type="submit" value="Send Data">
    </form>
</body>
</html>