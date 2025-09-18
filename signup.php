<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="Css/student-login.css?v=3">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Sign Up Page</title>
</head>

<body>
    <nav id="nave">
        <div class="div"><img src="imges/Clogo.png" alt=""></div>
        <div class="flex">

             <a href="index.php">
                <div><i class="fa-solid fa-house"></i> Home</div>
            </a>
            <div>About</div>
            <div>Cours</div>
            <div>News</div>
            <div>Events</div>
            <div>Alumini</div>
            <div>More Page</div>
            <div>Dropdown</div>
        </div>

    </nav>
    <div>
        <marquee behavior="" direction="">
            <h3> - - - Welcome To Student Sigin Page - - - </h3>
        </marquee>
    </div>
    <div id="main1">
        <div class="main">
            <form action="add_student.php" method="POST" enctype="multipart/form-data">
                <h2> Student Sign Up</h2>
                <div class="Text">

                    <input type="text" name="name" id="text" required placeholder="Full Name">
                    <hr>
                </div>
                <div class="Text">

                    <input type="text" name="username" id="text" required placeholder="Username">
                    <hr>
                </div>
                <div class="Text" id="password">

                    <input type="email" name="email" id="text" required placeholder="Email">
                    <hr>
                </div>
                <div class="Text" id="password">

                    <input type="password" name="password" id="text" required placeholder="Password">
                    <hr>
                </div>
                <div class="stu-role">
                    <select name="role" >
                        <option value="1">student</option>
                    </select>
                </div>
                <div class="Text" id="password">

                    <input type="file" name="photo" id="text" required placeholder="Upload Image">
                    <hr>
                </div>
                <div class="Text" id="password">
                    <input type="checkbox" name="Yes" id="text" required>
                    <label for="text" class="Username">I agree to the term & conditions</label>
                </div>
                <div class="submit">
                    <button type="submit" class="login" value="Save">Sign Up</button>
                </div>
                <div class="sign">
                    <p class="sign">Already have an account? </p><a href="login.php">Sign In</a>
                </div>
                <footer>
                    <div class="icn"><i class="fa-brands fa-instagram" id="instgram"></i></div>
                    <div class="icn"><i class="fa-brands fa-github" id="instgram"></i></div>
                    <div class="icn"><i class="fa-brands fa-linkedin" id="instgram"></i></div>
                    <div class="icn"><i class="fa-brands fa-square-x-twitter" id="instgram"></i></div>
                </footer>
            </form>
        </div>
        <div class="lower-image"><img src="imges/sign.png" alt=""></div>
    </div>
</body>

</html>