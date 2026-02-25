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
            src="{{
                asset('assets/images/service/cs/workers-working.png')
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Steel Detailing Checking Services –<br />
            Accuracy You Can Build On
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, our checking services ensure that every steel shop
            drawing and erection plan meets the highest standards of accuracy,
            compliance, and buildability. Whether created in-house or by third
            parties, we thoroughly review drawings for dimensional correctness,
            adherence to design intent, and compliance with AISC/CISC standards
            — minimizing field errors and fabrication issues.
        </p>
    </div>
</section>

<section class="relative bg-[#1e1e1e] text-white py-12 pl-4 md:pl-12 border">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row items-center gap-8">
            <!-- Left Image -->
            <div
                class="w-full md:w-1/2 relative overflow-hidden rounded-lg pr-3"
            >
                <img
                    id="checking-carousel-image"
                    src="{{
                        asset('assets/images/home/features/team.png')
                    }}"
                    alt="Carousel image"
                    class="w-full h-auto object-cover rounded-lg transition duration-500 ease-in-out"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            <!-- Right Content -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-semibold mb-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Featured Projects</h2>
                <h3
                    id="checking-carousel-title"
                    class="text-yellow-400 font-medium text-lg mb-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Industrial Logistics Hub
                </h3>
                <p class="font-medium mb-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Scope: Architectural Misc. Detailing
                </p>
                <p id="checking-carousel-desc" class="text-gray-300 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    Full-service drafting, full rendered layouts, connection
                    drawings, BOM.
                </p>
                <i
                    class="fa-solid fa-circle-arrow-right fa-xl"
                    style="color: #ffd43b" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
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
            <div class="w-80 h-1 bg-gray-600 rounded-full overflow-hidden" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <div
                    id="checking-carousel-progress"
                    class="h-1 bg-yellow-400 transition-all duration-500 ease-in-out"
                    style="width: 33.33%"
                ></div>
            </div>
        </div>
    </div>
</section>

<section class="py-4 px-3 my-5">
    <div
        class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 text-[var(--color-dark)] gap-8"
    >
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Our Checking Approach
            </h2>
            <div class="text-sm md:text-lg space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <ul class="list-disc list-inside font-semibold" >
                    <li>Two-Level Review Process</li>
                </ul>
                <p>
                    Primary checker + senior reviewer before drawings are
                    approved for submission.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Code & Client Specification Alignment</li>
                </ul>
                <p>
                    Ensure every detail meets AISC/CISC or any provided
                    client-specific standards.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Error Flagging + Suggestions</li>
                </ul>
                <p>
                    Highlight critical inconsistencies and offer corrective
                    recommendations
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Mark-Up Support</li>
                </ul>
                <p>
                    Checked drawings returned with clearly annotated markups for
                    quick resolution
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/cs/checking-approch.png')
                }}"
                alt="checking-approch"
                class="w-full max-w-lg h-auto object-contain" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] py-14 px-3 my-5">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/cs/student-studing.png')
                }}"
                alt="student-studing"
                class="w-full max-w-lg h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="text-start text-white space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Deliverables You Can Expect
            </h2>
            <div class="py-4 text-sm md:text-lg">
                <ul class="list-disc list-inside space-y-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Checked PDF or DWG with annotations</li>
                    <li>Mark-up report summarizing key issues</li>
                    <li>Sheet-by-sheet review log (if required)</li>
                    <li>Coordination calls to walk through complex comments</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="text-black py-12">
    <div
        class="max-w-7xl mx-auto px-4 flex flex-col lg:flex-row items-center gap-8"
    >
        <!-- Text Content -->
        <div class="lg:w-1/2 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold text-[--color-dark] mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why It Matters
            </h2>
            <ul
                class="space-y-5 text-[--color-dark] text-sm md:text-lg list-disc list-inside" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <li>Reduces RFIs and fabrication rework</li>
                <li>Speeds up approval processes</li>
                <li>Increases confidence in drawing accuracy</li>
                <li>
                    Supports fabricators and EPCs in quality compliance audits
                </li>
                <li>
                    Ensures clear CIV, CDC code and material processing
                    alignment
                </li>
            </ul>
        </div>

        <!-- Image -->
        <div class="lg:w-1/2 flex justify-center order-1 md:order-2">
            <img
                src="{{
                    asset('assets/images/service/cs/satisfaction.png')
                }}"
                alt="Satisfaction Survey on Laptop"
                class="rounded-xl shadow-lg w-full max-w-xl"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const checkingSlides = [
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

        const imageEl = document.getElementById("checking-carousel-image");
        const titleEl = document.getElementById("checking-carousel-title");
        const descEl = document.getElementById("checking-carousel-desc");
        const progressEl = document.getElementById(
            "checking-carousel-progress"
        );

        let index = 0;
        const interval = 6000;

        function updateSlide(i) {
            if (!checkingSlides[i]) return;
            imageEl.src = checkingSlides[i].img;
            titleEl.textContent = checkingSlides[i].title;
            descEl.textContent = checkingSlides[i].desc;
            progressEl.style.width = `${
                ((i + 1) / checkingSlides.length) * 100
            }%`;
        }

        updateSlide(index);
        setInterval(() => {
            index = (index + 1) % checkingSlides.length;
            updateSlide(index);
        }, interval);
    });
</script>

   @include('commons.footer')
</body>
</html>