<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="w-full">
    <!-- Top Full-Width Image -->
    <div class="w-full h-[300px] md:h-[450px] overflow-hidden">
        <img
            src="{{ asset('assets/images/service/ssd/steel-rod.png') }}"
            alt="Steel Structure"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Structural Steel Detailing – Accurate, <br />
            Code-Compliant & Fabrication-Ready
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Innosteelix provides comprehensive structural steel detailing
            services that transform design intent into constructible, shop-ready
            deliverables. With over 15 years of experience, our team produces
            precise drawings for fabrication, erection, and coordination —
            helping fabricators, contractors, and engineers build better with
            clarity and confidence.
        </p>
    </div>
</section>

<!-- Feature Services -->
<section class="relative bg-[#1e1e1e] text-white py-12 pl-4 md:pl-12 border">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Left Image -->
            <div
                class="w-full md:w-1/2 relative overflow-hidden rounded-lg pr-3"
            >
                <img
                    id="service-carousel-image"
                    src="{{
                        asset('assets/images/home/features/team.png')
                    }}"
                    alt="Carousel image"
                    class="w-full h-auto object-cover rounded-lg transition duration-500 ease-in-out" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            <!-- Right Content -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-semibold mb-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Featured Projects</h2>
                <h3
                    id="service-carousel-title"
                    class="text-yellow-400 font-medium text-lg mb-2"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Industrial Logistics Hub
                </h3>
                <p class="font-medium mb-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Scope: Architectural Misc. Detailing
                </p>
                <p id="service-carousel-desc" class="text-gray-300 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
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

        <div class="flex justify-center my-5">
            <button
                class="bg-yellow-400 text-black text-sm px-5 py-2 rounded-full font-semibold hover:bg-yellow-300 transition" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Explore All Projects
            </button>
        </div>

        <!-- Progress Bar -->
        <div class="mt-8 flex justify-center">
            <div class="w-80 h-1 bg-gray-600 rounded-full overflow-hidden">
                <div
                    id="service-carousel-progress"
                    class="h-1 bg-yellow-400 transition-all duration-500 ease-in-out"
                    style="width: 33.33%"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                ></div>
            </div>
        </div>
    </div>

    <div class="flex justify-end my-3">
        <div
            class="bg-[var(--color-primary)] py-2 border my-2 rounded-l-2xl text-sm px-3 text-[var(--color-dark)]" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
        >
            <p>
                All outputs are reviewed through a quality control checklist to
                ensure dimensional accuracy, field-friendliness, and compliance
                with project specifications.
            </p>
        </div>
    </div>
</section>
<!-- feature End -->

<section class="bg-white py-12 px-4 md:px-12">
    <div
        class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-8"
    >
        <!-- Text Column -->
        <div>
            <h2 class="text-3xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Software & File<br />Formats We Support
            </h2>
            <p class="text-gray-700 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                We work with industry-leading platforms and deliver outputs in
                multiple formats:
            </p>
            <ul class="list-disc list-inside space-y-2 text-gray-800" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>
                    <strong>Software:</strong> Tekla Structures, AutoCAD, SDS/2
                    (on request)
                </li>
                <li>
                    <strong>Files:</strong> DWG, DXF, NC1, KSS, PDF, TIFF, DWF,
                    DSTV (and all latest files)
                </li>
            </ul>
        </div>

        <!-- Image Column -->
        <div class="flex justify-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <img
                src="{{
                    asset('assets/images/service/ssd/mobile-docs.png')
                }}"
                alt="Software and File Formats"
                class="w-full max-w-sm h-auto object-contain"
            />
        </div>
    </div>
</section>

<section class="bg-[#1e1e1e] text-white py-12 px-4 md:px-12">
    <div
        class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 items-center gap-10"
    >
        <!-- Image -->
        <div>
            <img
                src="{{
                    asset('assets/images/service/ssd/person-working.png')
                }}"
                alt="Steel Detailing Benefits"
                class="w-full h-auto rounded-xl object-cover"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Text Content -->
        <div>
            <h2 class="text-3xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Benefits of Our Steel Detailing Approach
            </h2>
            <ul class="list-disc list-inside space-y-3 text-gray-300" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Reduced fabrication errors and rework</li>
                <li>
                    Faster shop floor execution due to clear, constructible
                    drawings
                </li>
                <li>Optimized use of materials through precise take-offs</li>
                <li>Compatibility with CNC and fabrication workflows</li>
                <li>Field-friendly markups for erection teams</li>
            </ul>
        </div>
    </div>
</section>

<section class="bg-white text-[var(--color-dark)] px-6 py-16">
    <div class="max-w-7xl mx-auto text-center space-y-8">
        <!-- Heading -->
        <div class="space-y-4">
            <h2 class="text-2xl md:text-3xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
             Standards We Follow
            </h2>
            <p class="mt-2 text-md text-gray-600" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                All detailing is done in strict alignment with:
            </p>
            <p data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                We maintain consistency in detail, structure, and drawing output using software and practices aligned with global standards.
            </p>
        </div>

        <!-- Logos Block -->
        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center border border-gray-200 rounded-lg shadow-2xl py-10 px-4"
        >
            <!-- AISC -->
            <div class="flex flex-col items-center justify-center space-y-4">
                <img
                    src="{{ asset('assets/images/home/certification/aisc.png') }}"
                    alt="AISC Logo"
                    class="w-40 h-auto"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
                <p class="text-sm font-medium text-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    American Institute of Steel<br />Construction (AISC)
                </p>
            </div>

            <!-- CISC -->
            <div
                class="flex flex-col items-center justify-center space-y-4 border-t md:border-t-0 md:border-l border-gray-300 pt-6 md:pt-0 md:pl-6"
            >
                <img
                    src="{{ asset('assets/images/home/certification/cisa.png') }}"
                    alt="CISC Logo"
                    class="w-80 h-auto"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
                <p class="text-sm font-medium text-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Canadian Institute of Steel<br />Construction (CISC)
                </p>
            </div>
        </div>

        <!-- Bottom Note -->
        <p class="text-lg text-gray-500 font-semibold max-w-3xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            We are dedicated to delivering zero-error detailing ready for CNC
            processing and site execution.
        </p>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const serviceSlides = [
            {
                img: "{{ asset('assets/images/home/features/industrial-logical-hub.png') }}",
                title: "Industrial Logistics Hub",
                desc: "Full-service drafting, full rendered layouts, connection drawings, BOM.",
            },
            {
                img: "{{ asset('assets/images/home/features/person.png') }}",
                title: "Modern Retail Space",
                desc: "Turnkey design, MEP integration, and 3D rendering for commercial use.",
            },
            {
                img: "{{ asset('assets/images/home/features/team.png') }}",
                title: "High-Tech Manufacturing Facility",
                desc: "Optimized layouts with precision detailing and compliance support.",
            },
        ];

        const imageEl = document.getElementById("service-carousel-image");
        const titleEl = document.getElementById("service-carousel-title");
        const descEl = document.getElementById("service-carousel-desc");
        const progressEl = document.getElementById("service-carousel-progress");

        let index = 0;
        const interval = 6000;

        function updateSlide(i) {
            if (!serviceSlides[i]) return;
            imageEl.src = serviceSlides[i].img;
            titleEl.textContent = serviceSlides[i].title;
            descEl.textContent = serviceSlides[i].desc;
            progressEl.style.width = `${
                ((i + 1) / serviceSlides.length) * 100
            }%`;
        }

        updateSlide(index);
        setInterval(() => {
            index = (index + 1) % serviceSlides.length;
            updateSlide(index);
        }, interval);
    });
</script>

   @include('commons.footer')
</body>
</html>