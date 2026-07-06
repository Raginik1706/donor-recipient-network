<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Request Blood</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="navbar">
        <div class="nav-logo">
            <img src="blood-logo.png" alt="">
            <p style="color: aliceblue;">BloodLife</p>
        </div>
        <div class="nav-items">
            <li><a href="/home">Home</a></li>
            <li><a href="/home#about">About us</a></li>
            <li><a href="/home#finddonor1">Find Donor</a></li>
            <li><a href="/donor-form">Become a Donor</a></li>
            <li><a href="/home#contact1">Help</a></li>
        </div>
    </div>
    @if(session('success'))
    <div class="popup">
        {{ session('success') }}
    </div>
    @elseif(session('error'))
    <div  style="color: red;">
        {{ session('error') }}
    </div>
    @endif
    <div class="request-blood">
        <h3>Request Blood</h3>

        <form action="{{route('request-donor.store')}}" method="POST">
            @csrf
            <label for="">Name</label>
            <input type="text" name="name" id="" placeholder="Enter your name">

            <label for="">Contact</label>
            <input type="text" placeholder="+123456789" name="contact">

            <div>
                <label for="bloodGroup"><i>Blood Group</i><span style="color: red;">*</span></label>
            </div>

            <select name="bloodGroup" id="" required>
                <option value="">Select</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <label for="">Location</label>
            <input type="text" placeholder="Enter your location" name="location">

            <label for="">Email</label>
            <input type="email" name="email" id="" placeholder="Enter your email">

            <label for="">Message</label>
            <textarea name="message" id="" cols="50" rows="10" placeholder="Type your message...."></textarea>
            <button type="submit" style="margin-top: 10px;">Submit Request</button>
        </form>
    </div>

</body>

</html>