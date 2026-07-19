 <!-- x-data creates a variable named 'open' open = false means the mobile menu is hidden initially 
 (Alpine state: mobile menu is closed by default )-->
<nav class="bg-white shadow-md" x-data="{ open: false }">
    <div class="max-w-7xl mx-auto flex justify-between items-center px-4 md:px-6 py-3 md:py-4">

        
        <!-- Logo & Brand -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/medicare_logo.png') }}"
                 alt="MediConnect Logo"
                 class="w-12 h-12 md:w-16 md:h-16 object-contain">

            <div>
                <h1 class="text-xl md:text-2xl lg:text-3xl font-bold text-blue-700 leading-none">
                    MediConnect
                </h1>

                <h2 class="mt-1 text-xs md:text-sm font-medium text-gray-500 leading-none">
                    Online Doctor Consultation
                </h2>
            </div>
        </div>


        <!-- Navigation Links -->

        <!-- Desktop Navigation  hidden
     Hide by default
     lg:flex  Show only on Desktop
-->
        <div class="hidden lg:flex items-center space-x-6">
            <a href="/" class="text-blue-700 font-semibold hover:text-blue-900">Home</a>
            <a href="#" class="font-semibold hover:text-blue-700">Doctors</a>
            <a href="#" class="font-semibold hover:text-blue-700">Specializations</a>
            <a href="#" class="font-semibold hover:text-blue-700">Services</a>
            <a href="#" class="font-semibold hover:text-blue-700">About Us</a>
            <a href="#" class="font-semibold hover:text-blue-700">Contact Us</a>
        </div>

        <!-- Right Side -->
        <div class="flex items-center gap-3">

            <!-- Buttons (hidden in Mobile and Tablet) -->
            <div class="hidden md:flex items-center space-x-3">
                <a href="/login"
                   class="border border-blue-700 px-4 py-2 rounded text-blue-700 hover:bg-blue-50">
                    Login
                </a>

                <a href="/register"
                   class="bg-blue-700 text-white px-4 py-2 rounded hover:bg-blue-800">
                    Register
                </a>
            </div>

            <!-- Hamburger Menu (Mobile and tablet) -->
<button
    class="lg:hidden text-3xl text-blue-700 p-2"
    @click="open = !open">

    ☰

</button>
          <!-- lg:hidden
     Show on Mobile and Tablet
     Hide on Desktop

     @click="open = !open"
     If open is false → true
     If open is true → false
-->  

        </div>

    </div>

<!-- Mobile & Tablet Menu -->
<div
    x-show="open"
    class="lg:hidden bg-white shadow-md">

    <div class="flex flex-col px-6 py-4 space-y-4">

        <a href="/" class="font-semibold">Home</a>

        <a href="#">Doctors</a>

        <a href="#">Specializations</a>

        <a href="#">Services</a>

        <a href="#">About Us</a>

        <a href="#">Contact Us</a>

        <hr>

        <a href="/login"
           class="border border-blue-700 text-blue-700 px-4 py-2 rounded text-center">

            Login

        </a>

        <a href="/register"
           class="bg-blue-700 text-white px-4 py-2 rounded text-center">

            Register

        </a>

    </div>

</div>
<!-- x-show="open"

If open = false

↓

Menu Hidden

If open = true

↓

Menu Visible
-->




</nav>