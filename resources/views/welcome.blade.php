<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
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
            <li><a href="#about">About us</a></li>
            <li><a href="#finddonor1">Find Donor</a></li>
            <li><a href="/donor-form">Become a Donor</a></li>
            <li><a href="#contact1">Help</a></li>
            {{-- <li><a href="/registerForm">register</a></li> --}}
        </div>
    </div>

    <div class="hero-section">
    </div>
    <div id="about">
        <h2>About Us</h2>
        <h2>Welcome to Blood Bank Management System</h2>
        <p id="first-para">“Donate Blood, Save Life – Every Drop Counts!” <br>Our system is designed to simplify and
            digitalize the process of blood donation and distribution.
            It helps connect donors and recipients quickly based on blood group and location, ensuring that every drop
            of blood reaches those who need it on time.
            Our platform is dedicated to bringing together life-saving blood donors and recipients in urgent need.
            We aim to make the process of finding and donating blood faster, safer, and completely digital.
            Through this system, hospitals, donors, and recipients can communicate and coordinate effortlessly.
            Join us in our mission — because a single drop of blood can bring a new ray of hope to someone’s life.</p>


        <div class="about-section">
            <div>
                <h2>🩸 Who We Are</h2>

                <p>The Blood Donation Management System is a web-based platform developed to bridge the gap between
                    blood
                    donors and recipients.
                    Our goal is to make the process of finding suitable blood donors fast, reliable, and easily
                    accessible
                    through a digital solution.
                </p>
            </div>
            <div>
                <h2>🎯 Our Mission</h2>

                <p> Our mission is to save lives by promoting voluntary blood donation and ensuring that no patient
                    suffers
                    due to a lack of available blood.
                    We aim to simplify the process of managing donor data, blood requests, and donation records through
                    technology.</p>
            </div>
            <div>
                <h2>🌟 Our Vision</h2>

                <p> We envision a society where:

                    Blood donation becomes a regular habit for people.

                    Every hospital and blood bank has instant access to donor information.

                    Emergency blood requests can be fulfilled in minutes, not hours.</p>
            </div>
        </div>

    </div>

    <div>


        <div class="find-donor" id="finddonor1">
            <h2>Find Donor</h2>

            <div class="find-donor-outer-section">
                <form action="{{ route('find.donor') }}" method="POST">
                    @csrf
                    <div class="section1">
                        <div>
                            <div>
                                <label for=""><i>Blood Group</i><span style="color: red;">*</span></label>
                            </div>

                            <select name="blood_group" id="" required>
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

                        </div>



                    </div>
                    <div class="locality">
                        Locality<span style="color: red;">*</span> <br> <input type="text" name="locality"
                            placeholder="locality">
                    </div>
                    <button type="submit">Search</button>
                </form>
                <img src="needbloodimg.webp" alt="" width="500px" height="300px">
            </div>


        </div>

        <div class="show-donors">
            @if(session('donors'))
            @php
            $donors = session('donors');
            @endphp
            <h3 style="text-align: center">Available Donors</h3>
            @if($donors->isEmpty())

            <p style="text-align: center; color:red; font-size:20px; margin:10px 0px;">No donors available</p>
            <div>
                <a href="/request-blood">
                    <center><button style="margin-bottom: 20px;">Request blood</button></center>
                </a>
            </div>
            @else

            <table border="1" cellpadding="10">

                <tr>
                    <th>Name</th>
                    <th>Blood-group</th>
                    <th>Contact</th>
                    <th>Address</th>
                </tr>

                @foreach($donors as $d)
                <tr>
                    <td>{{$d->name}}</td>
                    <td>{{$d->bloodGroup}}</td>
                    <td>{{$d->mobile}}</td>
                    <td>{{$d->address}}</td>
                </tr>
                @endforeach
            </table>
            @endif

            @endif
        </div>

        <div class="contact-container" id="contact1">
            <div>
                <h1>Contact Us</h1>
                <p>We’re here to help! Feel free to reach out for any queries or support related to blood donation.</p>

                <div class="contact-info">
                    <h3>📍 Address:</h3>
                    <p>Greater Noida, Uttar Pradesh</p>
                    <h3>📞 Contact:</h3>
                    <p>+91 8210834203</p>
                    <h3>📧 Email:</h3>
                    <p><a href="mailto:raginikumari17062002@gmail.com">raginikumari17062002@gmail.com</a></p>
                </div>
            </div>

            <div>
                @if(session('success'))
                
                    <div class="popup">
                        {{ session('success')}}
                    </div>
                @elseif(session('error'))
                
                    <div class="popup">
                        {{ session('error')}}
                    </div>
                
                @endif

                <form class="contact-form" action="{{ route('contact-us')}}" method="POST">
                    @csrf
                    <label for="name" class="required">Full Name</label>
                    <input type="text" id="name" name="name" placeholder="Enter your full name" required>

                    <label for="phone" class="required">Phone Number</label>
                    <input type="text" id="phone" name="phone" placeholder="Enter your phone number" required>

                    <label for="email" class="required">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>

                    <label for="message" class="required">Message</label>
                    <textarea id="message" name="message" rows="5" placeholder="Type your message..."
                        required></textarea>

                    <button type="submit">Send Message</button>
                </form>
            </div>

        </div>
        <footer>
            <div class="footer-container">

                <div class="footer-section about">
                    <h2>BloodLife</h2>
                    <p>
                        BloodLife is a digital platform connecting blood donors with recipients in need.
                        Our goal is to make the blood donation process faster, reliable, and accessible to everyone.
                        Every drop counts — save a life today!
                    </p>
                </div>

                <div class="footer-section quick-links">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#finddonor1">Find Donor</a></li>
                        <li><a href="donorform.html">Become a Donor</a></li>
                        <li><a href="#contact1">Contact Us</a></li>
                    </ul>
                </div>

                <div class="footer-section ">
                    <h3>Contact Info</h3>
                    <p>📍 Greater Noida, Uttar Pradesh</p>
                    <p>📞 +91 8210834203</p>
                    <p>📧 <a href="mailto:raginikumari17062002@gmail.com">raginikumari17062002@gmail.com</a></p>
                </div>

            </div>

            <div class="footer-bottom">
                <p>© 2025 BloodLife | All Rights Reserved | Designed by <b>Ragini Kumari</b></p>
            </div>
        </footer>


</body>

</html>