<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

    <div class="form-container">
        <h1>Donate Blood</h1>
        <form action="{{ route('donor.store') }}" method="POST">
            @csrf
            <div class="form-section1">
                <label for="name"><i>Full Name</i><span style="color: red;">*</span></label>
                <input type="text" name="name" required>

                <label for="mobile"><i>Mobile Number</i><span style="color: red;">*</span></label>
                <input type="text" name="mobile" required>

                <label for="email"><i>Email</i></label>
                <input type="email" name="email" id="">
                <div>
                    <label for="address"><i>Address</i><span style="color: red;">*</span></label>
                    <br>
                    <textarea name="address" id="" rows="8" cols="65" required></textarea>
                </div>
            </div>


            <div class="form-section1">
                <label for="age"><i>Age</i><span style="color: red;">*</span></label>
                <input type="text" name="age" required>


                <label for="gender"><i>Gender</i><span style="color: red;">*</span></label>
                <div class="gender-section">
                    Male<input type="radio" name="gender" value="male" id="male" required>
                    Female<input type="radio" name="gender" value="female" id="female" required>
                    Others<input type="radio" name="gender" value="others" id="other" required>
                </div>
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


                <button type="submit">Registerd as donor</button>
            </div>



        </form>
    </div>
    @if(session('success'))
<div class="popup">{{ session('success') }}</div>
@endif


</body>

</html>