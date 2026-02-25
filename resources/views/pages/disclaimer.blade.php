<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="bg-[var(--color-dark)] text-white py-16">
    <div class="mx-auto py-4 text-center container">
        <h1 class="text-4xl text-center font-bold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Disclaimer</h1>
    </div>
</section>

<section class="bg-[--color-white] text-[--color-black] py-12 px-4 sm:px-8">
    <div class="max-w-4xl mx-auto space-y-8"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
        <p class="text-xl sm:text-base">
            All information provided on this website is for general
            informational purposes only. While we aim to keep the content up to
            date and accurate, Innosteelix makes no warranties of any kind
            regarding the completeness or reliability of the information.
        </p>

        <p class="text-xl sm:text-base">
            Innosteelix shall not be held liable for any loss or damage
            resulting from reliance on this website’s content or linked
            third-party content.
        </p>
    </div>
</section>

   @include('commons.footer')
</body>
</html>