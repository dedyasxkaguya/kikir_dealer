<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <x-bootstrap></x-bootstrap>
    <style>
        #carsDetail img {
            width: 50%;
            height: auto;
            object-fit: cover;
        }
    </style>
</head>


<body class="p-4">
    <h5>Halo {{ $user->name }}</h5>
    <p>Silahkan pilih mobil yang ingin anda ambil</p>
    <form action="{{ route('installment.request') }}" method="POST">
        @csrf
        <input type="hidden" name="name" value={{ $user->name }}>
        <input type="hidden" name="date_of_birth" value={{ $information->date_of_birth }}>
        <input type="hidden" name="job" value={{ $information->job }}>
        <input type="hidden" name="wage" value={{ $information->wage }}>
        <input type="hidden" name="id_number" value={{ $information->id_number }}>
        <input type="hidden" name="card_name" value={{ $information->credit_card_name }}>
        <input type="hidden" name="card_number" value={{ $information->credit_card_number }}>
        <select name="" id="cars" class="form-select">
            <option value="default" hidden>Select A Car</option>
        </select>
        <div id="carsDetail">
            <div class="d-flex gap-4 shadow p-4 rounded-4 w-75 mx-auto my-4">

                <img src="https://placehold.co/300x200?text=Check+The+Car" class="rounded-3">
                <div>
                    <p class="m-0"><span class="text-secondary">Select A Car First</p>
                    <button class="btn btn-success p-2 my-2 btn-disabled " aria-disabled="true" disabled
                        style="cursor:not-allowed ">Request This Car</button>
                </div>
            </div>
        </div>
    </form>
    <div id="cardDetail">
        <div class="d-flex gap-4 shadow p-4 rounded-4 w-75 mx-4 my-4">
            ${car.image}
            <div>
                <p class="m-0"><span class="text-secondary">Job </span> : ${car.brand}</p>
                <p class="m-0"><span class="text-secondary">Wage </span> : ${car.model}</p>
                <p class="m-0"><span class="text-secondary">Monthly Wage </span> : ${car.year}</p>
                <p class="m-0"><span class="text-secondary">Credit Card Name </span> : ${car.isNew ? "New" : "Used"}
                </p>
                <p class="m-0"><span class="text-secondary">Credit Card Number </span> : ${car.year}</p>
                {{-- <p class="m-0"><span class="text-secondary">OTR </span> : ${car.price}</p>
                <p class="m-0"><span class="text-secondary">Credit </span> : ${credit}</p>
                <p class="m-0"><span class="text-secondary">Adalah Wok</span> : ${credit*48}</p>
                <button class="btn btn-success p-2 my-2">Request This Car</button> --}}
            </div>
        </div>
    </div>
</body>
<script>
    const cars = document.getElementById("cars")
    const carsDetail = document.getElementById("carsDetail")
    fetch('/api/cars')
        .then(res => res.json())
        .then(data => {
            data.data.forEach((car) => {
                cars.innerHTML +=
                    `<option value=${car.id}>${car.brand} ${car.model}</option>`
            })
        })
    cars.addEventListener("change", () => {
        carsDetail.innerHTML = `<h2>Wait A Second...</h2>`
        fetch('/api/cars')
            .then(res => res.json())
            .then(data => {
                data.data.forEach((car) => {
                    let credit = Math.round((car.price + ((car.price) * 0.11)) / 48)
                    if (car.id == cars.value) {

                        carsDetail.innerHTML = `
                        <div class="d-flex gap-4 shadow p-4 rounded-4 w-75 mx-auto my-4">
                            <img src="${car.image}" class="rounded-3">
                            <div>
                                <p class="m-0"><span class="text-secondary">Brand </span> : ${car.brand}</p>
                                <p class="m-0"><span class="text-secondary">Model </span> : ${car.model}</p>
                                <p class="m-0"><span class="text-secondary">Year </span> : ${car.year}</p>
                                <p class="m-0"><span class="text-secondary">Condition </span> : ${car.isNew ? "New" : "Used"}</p>
                                <p class="m-0"><span class="text-secondary">Power </span> : ${car.power }</p>
                                <p class="m-0"><span class="text-secondary">OTR </span> : Rp.${car.price}</p>
                                <p class="m-0"><span class="text-secondary">Credit </span> : Rp.${credit} (48 Months)</p>
                                <p class="m-0"><span class="text-secondary">Adalah Wok</span>  :Rp. ${credit*48}</p>
                                <input type="submit" class="btn btn-success p-2 my-2" value="Request This Car"></input>
                                </div>
                                </div>
                                `
                    }
                })
            })

    })
</script>

</html>
