 <section class="relative overflow-hidden bg-gradient-to-r from-blue-50 to-white">

    <div class="grid lg:grid-cols-2 min-h-[700px]">

        <!-- ================= Left Content ================= -->
        <div class="flex items-center px-8 lg:px-16">

            <div class="max-w-xl">

                <!-- Small Heading -->
                <p class="text-blue-600 font-semibold uppercase tracking-wide mb-4">
                    Welcome to MediConnect
                </p>

                <!-- Main Heading -->
                <h1 class="text-5xl lg:text-6xl font-bold leading-tight text-gray-900">
                    Your Health,
                    <br>
                    <span class="text-blue-600">
                        Our Priority
                    </span>
                </h1>

                <!-- Description -->
                <p class="mt-6 text-lg text-gray-600 leading-8">
                    Consult with experienced doctors online from the comfort of your home.
                    Book appointments, receive digital prescriptions, and manage your healthcare with ease.
                </p>

                <!-- Features -->
                <div class="mt-10 space-y-4">

                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">✔</span>
                        <span class="text-gray-700">Experienced & Certified Doctors</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">✔</span>
                        <span class="text-gray-700">Secure & Private Consultations</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">✔</span>
                        <span class="text-gray-700">Instant Digital Prescription</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">✔</span>
                        <span class="text-gray-700">Easy Appointment Booking</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="text-green-500 text-xl">✔</span>
                        <span class="text-gray-700">Safe Online Payment</span>
                    </div>

                </div>

                <!-- Buttons -->
                <div class="mt-12 flex gap-5">

                    <a href="#"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-lg font-semibold transition">

                        Book Appointment

                    </a>

                    <a href="#"
                        class="border-2 border-blue-600 text-blue-600 hover:bg-blue-50 px-8 py-4 rounded-lg font-semibold transition">

                        Find Doctors

                    </a>

                </div>

            </div>

        </div>

        <!-- ================= Right Side Background ================= -->
{{-- <div >
    <img src="{{ asset('images/mediconnect_hero.png') }}"
         alt="Hero Image"
         class="w-full h-full object-contain">
</div> --}}
        <div
            class="hidden lg:block bg-contain bg-right bg-no-repeat"
            style="background-image:url('{{ asset('images/mediconnect_hero.png') }}');">

        </div>

    </div>

</section>