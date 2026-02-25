<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Projects</title>
</head>
<body>
    @include('commons.header')

<section class="relative w-full h-[600px] md:h-[500px]">
    <!-- Background Image -->
    <img
        src="{{ asset('assets/images/projects/steel-rods.png') }}"
        alt="Steel rod"
        class="w-full h-full object-cover"
         
    />

    <!-- Content Positioned Left -->
    <div class="absolute inset-0 flex items-center">
        <div class="mx-auto px-4 md:px-12 w-full">
            <div class="w-full md:w-1/2 text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 shadow-2xl"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000" >
                    Steel Detailing Projects & Case Studies – Built with
                    Precision
                </h2>

                <p
                    class="mb-4 text-sm md:text-base text-gray-200 leading-relaxed shadow-2xl"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"   
                >
                    Every project at Innosteelix is a reflection of our
                    detailing expertise, engineering foresight, and commitment
                    to quality. Our portfolio spans commercial, industrial, and
                    infrastructure developments — each delivered with precision
                    and in compliance with global steel standards.
                </p>

                <p
                    class="mb-6 text-sm md:text-base text-gray-200 leading-relaxed"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Explore our featured projects and real-world case studies
                    that showcase our impact across various structural
                    challenges.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a
                        href="#projects"
                        class="bg-yellow-400 text-black px-6 py-2 text-sm font-semibold rounded-full hover:bg-yellow-300 transition"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        View Our Projects
                    </a>
                    <a
                        href="#quote"
                        class="bg-white text-black px-6 py-2 text-sm font-semibold rounded-full hover:bg-gray-100 transition"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        Request A Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Feature Services  -->
<!-- same as home carousal the js used is same in app.js for home carousal -->
<section class="relative bg-[#1e1e1e] text-white py-12 px-4 md:px-12">
    <!-- Outer Nav Arrows (Outside max-w) -->
    <!-- <button id="prev-btn" class="absolute left-4 top-1/2 transform -translate-y-1/2 z-20 text-white text-2xl bg-black bg-opacity-50 hover:bg-yellow-500 p-3 rounded-full transition">
    <i class="fas fa-chevron-left"></i>
  </button>
  <button id="next-btn" class="absolute right-4 top-1/2 transform -translate-y-1/2 z-20 text-white text-2xl bg-black bg-opacity-50 hover:bg-yellow-500 p-3 rounded-full transition">
    <i class="fas fa-chevron-right"></i>
  </button> -->

    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Left Image -->
            <div class="w-full md:w-1/2 relative overflow-hidden rounded-lg">
                <img
                    id="carousel-image"
                    src="{{ asset('') }}"
                    alt="Slide Image"
                    class="w-full h-auto object-cover rounded-lg transition duration-500 ease-in-out"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            <!-- Right Content -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-semibold mb-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Featured Projects</h2>
                <h3
                    id="carousel-title"
                    class="text-yellow-400 font-medium text-lg mb-2"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Industrial Logistics Hub
                </h3>
                <p class="font-medium mb-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Scope: Architectural Misc. Detailing
                </p>
                <p id="carousel-desc" class="text-gray-300 mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Full-service drafting, full rendered layouts, connection
                    drawings, BOM.
                </p>
                <i
                    class="fa-solid fa-circle-arrow-right fa-xl"
                    style="color: #ffd43b"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                ></i>
            </div>
        </div>
        <div class="flex flex-column justify-center my-5">
            <button
                class="bg-yellow-400 text-black text-sm px-5 py-2 rounded-full font-semibold hover:bg-yellow-300 transition"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Explore All Projects
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="mt-8 flex justify-center">
            <div class="w-80 h-1 bg-gray-600 rounded-full overflow-hidden">
                <div
                    id="carousel-progress"
                    class="h-1 bg-yellow-400 transition-all duration-500 ease-in-out"
                    style="width: 33.33%"
                ></div>
            </div>
        </div>
    </div>
</section>
<!-- feature End -->
<!--   -->

<section class="bg-white text-black py-12">
    <div class="text-center py-4 md:py-14 px-3 space-y-4">
        <h2 class="text-xl md:text-4xl font-bold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Real Challenges. Smart Detailing Solutions.
        </h2>
        <p  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Each case study highlights how our expertise directly impacted a
            project’s accuracy, cost efficiency, or schedule performance.
        </p>
    </div>

    <div
        class="container mx-auto px-4 flex flex-col md:flex-row items-center md:items-center gap-8"
    >
        <!-- Image -->
        <div class="w-full md:w-1/2">
            <img
                src="{{
                    asset('assets/images/projects/3d-sheet.png')
                }}"
                alt="Workers welding steel in a factory"
                class="w-full h-auto rounded-lg shadow-lg"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Text Content -->
        <div class="w-full md:w-1/2">
            <h2 class="text-2xl md:text-4xl font-semibold text-gray-900 mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Case Study 1: Reducing Rework with Early Connection Input
            </h2>

            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Client Type:</span> Steel Fabricator
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Challenge:</span> Frequent
                back-and-forth with engineer during connection reviews
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Our Role:</span> Provided
                specialized solution to coordinate with clear bolt layouts
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Result:</span> Reduced RFI cycles by
                40%, saved 1+ weeks in fabrication delay
            </p>

            <a
                href="#"
                class="inline-block mt-4 bg-[var(--color-primary)] text-black font-semibold px-6 py-3 rounded shadow hover:bg-yellow-400 transition"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Learn More
            </a>
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-white py-12">
    <div
        class="container mx-auto px-4 flex flex-col md:flex-row items-center md:items-center gap-8"
    >
        <!-- Text Content -->
        <div class="w-full md:w-1/2">
            <h2 class="text-2xl md:text-4xl font-semibold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Case Study 2: BOM Optimization for Cost-Sensitive Project
            </h2>

            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Client Type:</span> EPC Contractor
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Challenge:</span> Excess steel
                material due to overestimation
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Our Role:</span> Delivered precise
                quantity take-offs from 3D model
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Result:</span>12% reduction in raw
                steel purchase, tighter production planning
            </p>

            <a
                href="#"
                class="inline-block mt-4 bg-[var(--color-primary)] text-black font-semibold px-6 py-3 rounded shadow hover:bg-yellow-400 transition"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Learn More
            </a>
        </div>

        <!-- Image -->
        <div class="w-full md:w-1/2">
            <img
                src="{{
                    asset('assets/images/projects/assembly-sheet.png')
                }}"
                alt="Blueprints and BOM documents"
                class="w-full h-auto rounded-lg shadow-lg"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<section class="bg-white text-black py-12">
    <div
        class="container mx-auto px-4 flex flex-col md:flex-row items-center md:items-center gap-8"
    >
        <!-- Image -->
        <div class="w-full md:w-1/2">
            <img
                src="{{
                    asset('assets/images/projects/erection-sheet.png')
                }}"
                alt="Workers welding steel in a factory"
                class="w-full h-auto rounded-lg shadow-lg"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Text Content -->
        <div class="w-full md:w-1/2">
            <h2 class="text-2xl md:text-4xl font-semibold text-gray-900 mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Case Study 3: Field Issue Prevention via Detailed Erection Plans
            </h2>

            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Client Type:</span> Commercial
                Builder
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Challenge:</span> Misaligned columns
                due to poor framing clarity in initial design
            </p>
            <p class="mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Our Role:</span> Supplied detailed
                erection layouts with section markers
            </p>
            <p class="mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <span class="font-semibold">Result:</span> Zero field conflicts
                reported; smooth site execution
            </p>

            <a
                href="#"
                class="inline-block mt-4 bg-[var(--color-primary)] text-black font-semibold px-6 py-3 rounded shadow hover:bg-yellow-400 transition"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Learn More
            </a>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>