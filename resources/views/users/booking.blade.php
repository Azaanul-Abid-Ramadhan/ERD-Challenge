<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CAR WASH BOOKING</title>
</head>

<body>
    <div class="container">
        <h1>Masukkan Data Pemesanan</h1>
        <form action="{{ url('booking') }}" method="POST">
            @csrf
            <ul>
                <li>
                    <label for="car_model">Masukkan Merk Mobil</label>
                    <input type="text" name="car_model" id="car_model" placeholder="Masukkan Merk Mobil" required>
                </li>
                <li>
                    <label for="num_plate">Masukkan Plat Nomor</label>
                    <input type="text" name="num_plate" id="num_plate" placeholder="Masukkan Plat Nomor" required>
                </li>
                <li>
                    <label for="text">Masukkan Warna Mobil</label>
                    <input type="text" name="color" id="color" placeholder="Masukkan Warna Mobil" required>
                </li>
                <li>
                    <label for="date">Masukkan Tanggal Pemesanan</label>
                    <input type="datetime-local" name="booking_date" id="date" required>
                </li>
            </ul>

            <button type="submit">Book Now</button>
        </form>
    </div>
</body>

</html>
