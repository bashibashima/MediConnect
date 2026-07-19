<!-- Topbar Background -->
<div class="bg-blue-700 text-white py-2">
    <!--
        max-w-7xl  -> Maximum container width
        mx-auto    -> Centers the container
        px-4       -> 16px padding on mobile
        sm:px-6    -> 24px padding on small screens (640px+)
        lg:px-8    -> 32px padding on laptops/desktops (1024px+)
    -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!--
            flex              -> Enables Flexbox
            flex-col          -> Mobile: Stack items vertically
            lg:flex-row       -> Desktop: Place items in one row
            justify-between   -> Space between left and right sections
            items-center      -> Vertically center all items
            gap-3             -> 12px space between stacked sections
            text-sm           -> Small text size
        -->
        <div class="flex flex-col lg:flex-row justify-between items-center gap-3 text-sm">

            <!-- Left Side -->
            <!--
                flex               -> Flexbox layout
                flex-col           -> Mobile: Phone & email appear one below another
                sm:flex-row        -> Small screens (640px+): Phone & email appear in one row
                items-center       -> Center vertically
                gap-2              -> Small gap on mobile
                sm:gap-6           -> Larger gap on tablets and above
                text-center        -> Center text on mobile
                lg:text-left       -> Left align text on desktop
            -->
            <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-6 text-center lg:text-left">

                <span>
                    📞 +91 98765 00000
                </span>

                <span>
                    ✉️ support@mediconnect.com
                </span>

            </div>

            <!-- Right Side -->
            <!--
                flex            -> Flexbox layout
                items-center    -> Align icons vertically
                gap-3           -> Space between icons
                flex-wrap       -> Icons wrap to next line if screen is too small
                justify-center  -> Center icons on mobile/tablet
            -->
            <div class="flex items-center gap-3 flex-wrap justify-center">

                <!-- Bold text -->
                <span class="font-medium">
                    Follow Us:
                </span>

                <!--
                    hover:text-gray-200 -> Change icon color on hover
                    transition          -> Smooth hover animation
                -->
                <a href="#" class="hover:text-gray-200 transition">
                    <i class="fab fa-facebook-f"></i>
                </a>

                <a href="#" class="hover:text-gray-200 transition">
                    <i class="fab fa-twitter"></i>
                </a>

                <a href="#" class="hover:text-gray-200 transition">
                    <i class="fab fa-instagram"></i>
                </a>

                <a href="#" class="hover:text-gray-200 transition">
                    <i class="fab fa-linkedin-in"></i>
                </a>

                <a href="#" class="hover:text-gray-200 transition">
                    <i class="fab fa-youtube"></i>
                </a>

            </div>

        </div>

    </div>

</div>