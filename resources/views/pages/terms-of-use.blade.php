<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="bg-[var(--color-dark)] text-white py-16">
    <div class="mx-auto py-4 text-center container">
        <h1 class="text-4xl text-center font-bold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">Terms of Use</h1>
    </div>
</section>

<section class="bg-[--color-white] text-[--color-black] py-12 px-4 sm:px-8">
    <div class="max-w-4xl mx-auto space-y-8">
        <p class="text-xl sm:text-base"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
            By accessing and using this website (www.innosteelix.com), you agree
            to comply with and be bound by the following Terms of Use. If you do
            not agree with these terms, please do not use this website.
        </p>

        <div class="space-y-6"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1500">
            <div>
                <h2 class="font-semibold text-xl" >Use of Website</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        The content of this website is for general information
                        purposes only. It is subject to change without notice.
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">Intellectual Property</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        All content, images, and materials on this site are the
                        property of Innosteelix or its licensors. Reproduction
                        is prohibited unless authorized in writing.
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">Limitation of Liability</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        We make every effort to ensure the accuracy of
                        information; however, Innosteelix is not liable for any
                        loss or damage arising from the use of this site or the
                        reliance on information provided.
                    </li>
                </ul>
            </div>

            <div>
                <h2 class="font-semibold text-xl">External Links</h2>
                <ul class="list-disc list-inside mt-2 text-lg sm:text-base">
                    <li>
                        Our website may contain links to third-party sites. We
                        do not endorse or take responsibility for the content or
                        practices of these sites.
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>