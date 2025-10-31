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
    <x-navbar>
        {{ $user->id }}
    </x-navbar>
    <main class="p-4">
        <h1>This is dashboard page</h1>
        <h2>Hello {{ $user->name }}</h2>
    </main>
</body>
</html>
{{-- {{ dd($user->email) }} --}}
