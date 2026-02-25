<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="bg-[var(--color-dark)] text-white py-16">
    <div class="mx-auto py-4 text-center container">
        <h1 class="text-4xl text-center font-bold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">Cookie Policy</h1>
    </div>
</section>

<section class="bg-[--color-white] text-[--color-black] py-12 px-4 sm:px-8">
    <div class="max-w-4xl mx-auto space-y-8"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
        <p class="text-xl sm:text-base">
            This site uses cookies to enhance your experience and analyze site
            traffic.
        </p>

        <div class="space-y-6" >
            <div>
                <h2 class="font-semibold text-xl">What Are Cookies?</h2>
                <p class="mt-2 text-lg sm:text-base">
                    Cookies are small files stored on your device that help us
                    improve your browsing experience
                </p>
            </div>

            <div>
                <h2 class="font-semibold text-xl">Types of Cookies We Use</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        <b>Essential cookies – </b>Enable core site
                        functionality
                    </li>
                    <li>
                        <b>Analytics cookies – </b>Enable core site
                        functionality
                    </li>
                    <li>
                        <b>Preference cookies -</b>Enable core site
                        functionality
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">Managing Cookies</h2>
                <p class="mt-2 text-lg sm:text-base">
                    You can control or disable cookies via your browser
                    settings. By continuing to use the site, you consent to our
                    cookie usage.
                </p>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>