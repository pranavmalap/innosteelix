<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Contact Us</title>
</head>
<body>
    @include('commons.header')

<section class="bg-white text-gray-900">
    <div class="mx-auto flex flex-col md:flex-row items-center gap-8">
        <!-- Image -->
        <div class="md:w-1/2 order-1 md:order-2">
            <img
                src="{{ asset('assets/images/contact/hand-shake.png') }}"
                alt="Innosteelix Team"
                class="w-full h-auto shadow-md object-cover"
                data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <!-- Text Content -->
        <div class="md:w-1/2 md:pl-16 pl-5 py-6 md:py-14 order-2 md:order-1" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-2xl md:text-5xl font-bold">
                Let’s Connect – We’re Ready to Support Your Next Project
            </h2>
            <p class="mt-4 text-gray-700 leading-relaxed text-md">
                Whether you have a steel detailing requirement, a project in
                early design, or need connection design and checking support —
                Innosteelix is here to assist.
            </p>
            <p class="mt-4 text-gray-700 leading-relaxed">
                Get in touch with our team of experts to discuss your project
                scope, request a quote, or simply explore how we can
                collaborate. on.
            </p>
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-white px-6 py-12">
    <div class="w-full flex flex-col md:flex-row items-start gap-8">
        <!-- Left: Contact Form -->
        <div
            class="w-full md:w-1/2 bg-white rounded-xl p-6 shadow text-[var(--color-dark)]"
        >
            <form
                action="{{ route('queryform.submit') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-4"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                @csrf
                @if(session('success'))
                    <div class="bg-green-100 text-green-800 p-2 rounded mb-2">{{ session('success') }}</div>
                @endif

                <!-- Name -->
                <div>
                    <label class="block font-semibold text-sm mb-1"
                        >Name:</label
                    >
                    <input
                        type="text"
                        name="name"
                        placeholder="Your Name"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white"
                    />
                </div>

                <!-- Email + Phone -->
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="w-full">
                        <label class="block font-semibold text-sm mb-1"
                            >Email ID:</label
                        >
                        <input
                            type="email"
                            name="email"
                            placeholder="Your Email Id"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white "
                        />
                    </div>
                    <div class="w-full">
                        <label class="block font-semibold text-sm mb-1"
                            >Phone No with Country Code:</label
                        >
                        <input
                            type="text"
                            name="phone"
                            placeholder="Your Phone No"
                            class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white "
                        />
                    </div>
                </div>

                <!-- Company Name -->
                <div>
                    <label class="block font-semibold text-sm mb-1"
                        >Company Name:</label
                    >
                    <input
                        type="text"
                        name="company"
                        placeholder="Your Company Name"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white"
                    />
                </div>

                <!-- Subject -->
                <div>
                    <label class="block font-semibold text-sm mb-1"
                        >Subject / Project Name:</label
                    >
                    <input
                        type="text"
                        name="subject"
                        placeholder="Add Subject / Project Name"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white"
                    />
                </div>

                <!-- Message -->
                <div>
                    <label class="block font-semibold text-sm mb-1"
                        >Message:</label
                    >
                    <textarea
                        name="message"
                        placeholder="Add Your Message"
                        rows="4"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[var(--color-primary)] bg-[var(--color-dark)] text-white "
                    ></textarea>
                </div>

                <!-- File Upload -->
                <div>
                    <label class="block font-semibold text-sm mb-1"
                        >Upload File (Optional):</label
                    >
                    <input
                        type="file"
                        name="file"
                        class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-[var(--color-primary)] file:text-[var(--color-dark)] hover:file:bg-yellow-400  text-white "
                        id="file-upload-input"
                    />
                    <span id="file-upload-name" class="ml-2 text-sm text-gray-700"></span>
                </div>

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="mt-2 w-full bg-[var(--color-primary)] hover:bg-yellow-400 text-[var(--color-dark)] font-bold py-2 rounded-md text-sm transition"
                >
                    Apply Now!
                </button>
            </form>
        </div>

        <!-- Right: Info Text -->
        <div class="w-full md:w-1/2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-2xl md:text-3xl font-bold mb-4">
                Send us your query or upload your RFQ:
            </h2>
            <p class="text-gray-300 text-xl leading-relaxed mb-4">
                Whether you have a steel detailing requirement, a project in
                early design, or need connection design and checking support —
                Innosteelix is here to assist.
            </p>
            <p class="text-gray-300 text-xl leading-relaxed">
                Get in touch with our team of experts to discuss your project
                scope, request a quote, or simply explore how we can
                collaborate.
            </p>
        </div>
    </div>
</section>

<section class="w-full px-6 py-12 bg-white text-[var(--color-dark)]">
    <div class="flex flex-col gap-8">
        <!-- India Office -->
        <div class="flex flex-col md:flex-row w-full" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <!-- Office Info -->
            <div
                class="w-full md:w-1/2 bg-[var(--color-primary)] p-6 space-y-4"
            >
                <h3 class="text-xl font-bold">
                    India Office<br />(Head Office)
                </h3>
                <p class="text-lg font-semibold">
                    Innosteelix (India) <br />
                    [Mon–Sat: 10:00 AM – 7:00 PM IST]
                </p>
                <p class="text-lg">
                    12, 11th Floor, Vishal Industrial Estate,<br />
                    Goregaon (East), Mumbai – 400063
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-solid fa-phone"></i> +91 91365 97444
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp"></i> +91 82918 79914
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-solid fa-envelope"></i> info@innosteelix.com
                </p>
            </div>

            <!-- Embedded Google Map -->
            <div class="w-full md:w-1/2 h-64 md:h-auto">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3769.159502440223!2d72.855188!3d19.141383!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b72f0e24eb8b%3A0x1234567890abcdef!2sVishal%20Industrial%20Estate%2C%20Mumbai!5e0!3m2!1sen!2sin!4v1717680000000!5m2!1sen!2sin"
                    width="100%"
                    height="100%"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>

        <!-- US Office -->
        <div class="flex flex-col md:flex-row w-full" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <!-- Office Info -->
            <div
                class="w-full md:w-1/2 bg-[var(--color-primary)] p-6 space-y-4"
            >
                <h3 class="text-xl font-bold">U.S. Representative Office</h3>
                <p class="text-lg font-semibold">Innosteelix (USA)</p>
                <p class="text-lg">
                    1541 W Ohio Street,<br />
                    Chicago, IL 60642, USA
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-solid fa-phone"></i> +1 708 735 7794
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-brands fa-whatsapp"></i> +91 82918 79914
                </p>
                <p class="text-lg flex items-center gap-2">
                    <i class="fa-solid fa-envelope"></i> info@innosteelix.com
                </p>
            </div>

            <!-- Embedded Google Map -->
            <div class="w-full md:w-1/2 h-64 md:h-auto">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2968.6201055655854!2d-87.66605478455358!3d41.89375577922111!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd30691a6a88f%3A0xabcdefabcdef1234!2s1541%20W%20Ohio%20St%2C%20Chicago%2C%20IL%2060642%2C%20USA!5e0!3m2!1sen!2sus!4v1717680000000!5m2!1sen!2sus"
                    width="100%"
                    height="100%"
                    style="border: 0"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('file-upload-input');
    const fileNameSpan = document.getElementById('file-upload-name');
    if (fileInput && fileNameSpan) {
        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files.length > 0) {
                fileNameSpan.textContent = fileInput.files[0].name;
            } else {
                fileNameSpan.textContent = '';
            }
        });
    }
});
</script>