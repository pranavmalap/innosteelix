<!-- Section One: Contact Card Section -->

<section class="bg-[var(--color-white)] py-16 px-4 sm:px-6 lg:px-8">
    <div
        class="max-w-7xl mx-auto bg-[var(--color-primary)] rounded-2xl shadow-2xl p-6 sm:p-8 flex flex-col-reverse md:flex-row gap-8"
        data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
    >
        <!-- Left Text Block (will appear last on mobile) -->
        <div
            class="md:w-1/2 flex flex-col justify-center text-center md:text-left"
        >
            <h2 class="text-3xl sm:text-4xl font-semibold mb-3">
                Let’s Discuss Your <br class="hidden sm:block" />
                Next Project
            </h2>
            <p class="text-base mb-6">
                Whether you’re a fabricator, engineer, or project manager —
                we’re ready to collaborate.
            </p>
            <div class="flex justify-center md:justify-start">
                <button
                    class="bg-[var(--color-white)] text-[var(--color-dark)] px-6 py-2 rounded-full hover:opacity-90 text-sm font-medium"
                >
                    Send Inquiry
                </button>
            </div>
        </div>

        <!-- Right Form Section (will appear first on mobile) -->
        <div
            class="md:w-1/2 bg-white p-5 sm:p-6 rounded-lg shadow text-[var(--color-dark)]"
        >
            <form action="{{ route('footer.contact.submit') }}" method="POST">
                @csrf
                <!-- Name and Mobile -->
                <div class="flex flex-col md:flex-row gap-4 mb-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium mb-1">Name:</label>
                        <input
                            type="text"
                            name="name"
                            placeholder="Your Name"
                            class="w-full border border-[var(--color-dark)] text-[var(--color-white)] px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)]"
                            required
                        />
                    </div>
                    <div class="flex-1">
                        <label class="block text-sm font-medium mb-1">Mobile No.:</label>
                        <input
                            type="text"
                            name="mobile"
                            placeholder="Your Mobile No."
                            class="w-full border border-[var(--color-dark)] text-[var(--color-white)] px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)]"
                            required
                        />
                    </div>
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Email ID:</label>
                    <input
                        type="email"
                        name="email"
                        placeholder="Your Email ID"
                        class="w-full border border-[var(--color-dark)] text-[var(--color-white)] px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)]"
                        required
                    />
                </div>

                <!-- Services -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Services:</label>
                    <select
                        name="service"
                        class="w-full border border-[var(--color-dark)] text-[var(--color-white)] px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)]"
                    >
                        <option value="">Select The Services</option>
                        <option value="Structural Steel Detailing">Structural Steel Detailing</option>
                        <option value="Checking Service">Checking Service</option>
                        <option value="Building Information Modeling">Building Information Modeling</option>
                        <option value="Connection Design">Connection Design</option>
                        <option value="Service Flow">Service Flow</option>
                    </select>
                </div>

                <!-- Message -->
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Message:</label>
                    <textarea
                        name="message"
                        placeholder="Your Message..."
                        class="w-full border border-[var(--color-dark)] text-[var(--color-white)] px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)]"
                    ></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-center">
                    <button
                        type="submit"
                        class="w-full sm:w-auto text-center bg-[var(--color-primary)] text-[var(--color-black)] font-bold py-2 px-6 rounded-xl hover:bg-yellow-400 transition"
                    >
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<footer class="bg-[var(--color-dark)] text-[var(--color-white)] py-12 pl-6">
    <div class="flex flex-col lg:flex-row gap-10 ">
        <!-- Logo -->
        <div class="lg:w-1/5 flex justify-center lg:justify-center ">
            <img
                src="{{ asset('assets/images/footer/logo.png') }}"
                alt="Logo"
                class="h-40"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Links Section: Grid-based -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 flex-1 ">
            <!-- Quick Links -->
            <div class="md:border-r md:pr-6 "  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <h3 class="font-semibold mb-2 text-xl">Quick Links</h3>
                <ul class="space-y-1 text-lg">
                    <li><a href="#" class="hover:underline hover:text-[var(--color-primary)]">Home</a></li>
                    <li><a href="{{route('about')}}" class="hover:underline hover:text-[var(--color-primary)]">About Us</a></li>
                    <li><a href="{{route('career')}}" class="hover:underline hover:text-[var(--color-primary)]">Career</a></li>
                    <li><a href="{{route('service')}}" class="hover:underline hover:text-[var(--color-primary)]">Services</a></li>
                    <li><a href="{{route('projects')}}" class="hover:underline hover:text-[var(--color-primary)]">Projects</a></li>
                    <li><a href="{{route('contact')}}" class="hover:underline hover:text-[var(--color-primary)]">Contact</a></li>
                    <li><a href="{{route('standards')}}">Standards & Compliance</a></li>
                </ul>
            </div>

            <!-- Services -->
            <div class="md:border-r pr-6"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <h3 class="font-semibold mb-2 text-xl">Services</h3>
                <ul class="space-y-1 text-lg">
                    <li>
                        <a href="{{route('service.ssd')}}" class="hover:underline hover:text-[var(--color-primary)]"
                            >Structural Steel Detailing</a
                        >
                    </li>

                    <li>
                        <a href="{{route('service.cs')}}" class="hover:underline hover:text-[var(--color-primary)]"
                            >Checking Service</a
                        >
                    </li>
                    <li>
                        <a href="{{route('service.bim')}}" class="hover:underline hover:text-[var(--color-primary)]"
                            >Building Information Modeling</a
                        >
                    </li>
                    <li>
                        <a href="{{route('service.cd')}}" class="hover:underline hover:text-[var(--color-primary)]"
                            >Connection Design </a
                        >
                    </li>
                    <li>
                        <a href="{{route('service.service-flow')}}" class="hover:underline hover:text-[var(--color-primary)]"
                            >Service Flow</a
                        >
                    </li>
                    
                    
                    
                    
                </ul>
            </div>

            <!-- Privacy -->
             <div class=" sm:pr-6 "  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <h3 class="font-semibold mb-2 text-xl">Terms & Condition</h3>
                <ul class="space-y-1 text-lg">
                    
                    <li><a href="{{route('terms-of-use')}}" class="hover:underline  hover:text-[var(--color-primary)]">Terms of Use</a></li>
                    <li><a href="{{route('privacy-policy')}}" class="hover:underline hover:text-[var(--color-primary)]">Privacy Policy</a></li>
                    <li><a href="{{route('cookie-policy')}}" class="hover:underline hover:text-[var(--color-primary)]">Cookie Policy</a></li>
                    <li><a href="{{route('disclaimer')}}" class="hover:underline hover:text-[var(--color-primary)]">Disclaimer</a></li>
           
                </ul>
            </div>
        </div>

        <!-- Contact Info -->
        <div
            class="bg-[var(--color-primary)] text-[var(--color-dark)] p-4 rounded-l-3xl w-full lg:w-1/4 space-y-2 text-lg mt-10 lg:mt-0"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        >
            <h3 class="font-semibold mb-2 text-xl">Contact Info</h3>

            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/india-location.svg') }}"
                    alt="Location"
                    class="w-4 h-4 mt-1"
                />
                India: Goregaon East, Mumbai
            </p>

            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/us-location.svg') }}"
                    alt="Location"
                    class="w-4 h-4 mt-1"
                />
                USA: Chicago, IL
            </p>

            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/phone-svg.svg') }}"
                    alt="Phone"
                    class="w-4 h-4 mt-1"
                />
                +91 97696 97934 / +91 98833 79941
            </p>

            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/email-svg.svg') }}"
                    alt="Email"
                    class="w-4 h-4 mt-1"
                />
                <a href="mailto:suurabhii.sinha@innosteelix.com" class="underline"
                    >suurabhii.sinha@innosteelix.com</a
                >
            </p>
            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/email-svg.svg') }}"
                    alt="Email"
                    class="w-4 h-4 mt-1"
                />
                <a href="mailto:mak@innosteelix.com" class="underline"
                    >mak@innosteelix.com</a
                >
            </p>
            <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/email-svg.svg') }}"
                    alt="Email"
                    class="w-4 h-4 mt-1"
                />
                <a href="mailto:Info@innosteelix.com" class="underline"
                    >Info@innosteelix.com</a
                >
            </p>

            <!-- <p class="flex items-start gap-2">
                <img
                    src="{{ asset('assets/images/footer/chat-svg.svg') }}"
                    alt="Chat"
                    class="w-4 h-4 mt-1"
                />
                Chat
            </p> -->

            <div class="flex space-x-3 pt-2">
                <img
                    src="{{ asset('assets/images/footer/facebook-svg.svg') }}"
                    alt="Facebook"
                    class="w-5 h-5"
                />
                <img
                    src="{{ asset('assets/images/footer/x-svg.svg') }}"
                    alt="Twitter"
                    class="w-5 h-5"
                />
                <img
                    src="{{ asset('assets/images/footer/yt-svg.svg') }}"
                    alt="YouTube"
                    class="w-5 h-5"
                />
                <img
                    src="{{ asset('assets/images/footer/insta-svg.svg') }}"
                    alt="Instagram"
                    class="w-5 h-5"
                />
            </div>
        </div>
    </div>
</footer>

<!-- Copyright Strip -->
<div
    class="bg-[var(--color-white)] text-[var(--color-black)] text-center text-xl py-3"  
>
    © {{ now()->year }} Innosteelix. All rights reserved.
</div>


<!-- Success Modal -->
@if(session('footer_form_success'))
<div id="success-modal" class="fixed inset-0 bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 px-4">
    <div class="bg-[var(--color-dark)] text-white p-8 rounded-lg shadow-xl text-center max-w-sm mx-auto border-2 border-[var(--color-primary)]">
        <h2 class="text-2xl font-bold text-[var(--color-primary)] mb-4">Success!</h2>
        <p class="mb-6">{{ session('footer_form_success') }}</p>
        <button onclick="closeSuccessModal()" class="bg-[var(--color-primary)] text-[var(--color-dark)] px-6 py-2 rounded-full hover:opacity-90 font-medium">
            Close
        </button>
    </div>
</div>
<script>
    // Disable body scroll when the modal is visible
    document.body.style.overflow = 'hidden';

    function closeSuccessModal() {
        // Hide the modal
        document.getElementById('success-modal').style.display = 'none';
        // Re-enable body scroll
        document.body.style.overflow = 'auto';
    }
</script>
@endif

   <!-- AOS Animation JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>
