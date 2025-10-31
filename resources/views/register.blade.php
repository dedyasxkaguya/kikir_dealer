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
    <form action="{{ route('register.user') }}" method="POST" class="form p-4 rounded-4 mx-auto my-4 w-50 shadow-lg d-flex flex-column gap-2">
        <h5>Welcome back to the App</h5>
        <h6 class="text-secondary fw-light">Fill out some form first</h6>
        @csrf
        <label for="">Masukkan Nama
            <input type="text" name="name" id="0" class="form-control">
        </label>
        <label for="">Masukkan Email
            <input type="email" name="email" id="1" class="form-control">
        </label>
        <label for="">Masukkan Password
            <input type="text" name="password" id="2" class="form-control">
        </label>
        <input type="submit" value="Login" class=" btn btn-primary p-2">
        <span class="text-secondary text-decoration-none">Already have an account?
            <a href="/user/login">Login now</a>
        </span>
    </form>
    
    {{-- <button id="btn">Klik disini</button> --}}
</body>
{{-- <script>
    document.getElementById("btn").addEventListener("click", () => {
        fetch("/api/user/register", {
                method: 'POST',
                headers: {'Content-Type': 'application/json',},
                body: JSON.stringify({
                    "name": "Dedyas",
                    "email": "dedyas@gmail.com",
                    "job": "Software Developer",
                    "wage": 100000,
                    "password": "idontknow"
                })
            })
            .then(res => res.json())
            .then(data => console.log(data))
    })
</script> --}}

</html>
