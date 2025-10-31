<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <x-bootstrap></x-bootstrap>
</head>

<body class="p-4">
    <x-navbar></x-navbar>
    <h4>Available Cars</h4>
    <ul id="list" class="list-group w-75 rounded-4">
        {{-- <div class="list-group-active">Available cars list</div> --}}
    </ul>
    <div id="msg"></div>
</body>
<script>
    fetch("/api/cars")
        .then(res => res.json())
        .then(data => {
            if (data.data.length > 1) {
                data.data.forEach((car) => {
                    let credit = Math.round((car.price + ((car.price * 0.11))*4) / 48)
                    let power = ''
                    if (car.power == 'gas') {
                        power = 'fuel-pump'
                    } else if (car.power == 'electric') {
                        power = 'ev-station'
                    } else {
                        power = 'fuel-pump-diesel'
                    }
                    console.log(car)
                    document.getElementById("list").innerHTML += `
                    <li class="list-group-item">
                ${car.id}.${car.brand} ${car.model} ${car.year} | Rp.${car.price}
                <span class="text-secondary text-xs">Rp.${credit}/monthly</span>
                <i class="bi bi-${power}"></i>
                <i class="bi bi-circle-fill ${car.isNew ? "text-success" : "text-warning" } text-xs"></i>    
                </li>
                `
                })
            } else {
                document.getElementById("msg").innerHTML = '<h6>Mohon maaf,tidak ada mobil yang tersedia</h6>'
            }
        })
</script>

</html>
