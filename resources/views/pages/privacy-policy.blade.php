<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="bg-[var(--color-dark)] text-white py-16">
    <div class="mx-auto py-4 text-center container">
        <h1 class="text-4xl text-center font-bold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Privacy Policy</h1>
    </div>
</section>

<section class="bg-[--color-white] text-[--color-black] py-12 px-4 sm:px-8">
    <div class="max-w-4xl mx-auto space-y-8"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
        <p class="text-xl sm:text-base">
            We are committed to protecting your privacy. This policy outlines
            how we collect, use, and protect your information.
        </p>

        <div class="space-y-6">
            <div>
                <h2 class="font-semibold text-xl">Information We Collect</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        Name, email, phone number, and company (if submitted via
                        forms)
                    </li>
                    <li>
                        IP address and browser data via cookies and analytics
                        tools
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">How We Use Your Data</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>To respond to your inquiries</li>
                    <li>To send project-related communication</li>
                    <li>To improve website performance and user experience</li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">Data Sharing</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        We do not sell or rent your data. It may be shared with
                        trusted third parties (e.g., cloud hosting, analytics
                        tools) for operational purposes.
                    </li>
                </ul>
            </div>

            <div class="">
                <h2 class="font-semibold text-xl">Data Security</h2>
                <ul
                    class="list-disc list-inside mt-2 text-lg sm:text-base mb-4"
                >
                    <li>
                        All data is stored securely, and access is limited to
                        authorized personnel only. Your Rights
                    </li>
                </ul>
                <p class="text-lg sm:text-base">
                    You may request, edit, or delete your personal data by
                    emailing us at: <b>privacy@innosteelix.com</b>
                </p>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>