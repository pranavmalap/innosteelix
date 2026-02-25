<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Home</title>
</head>
<body>
    @include('commons.header')

<!-- hero carousal -->
<section class="relative bg-black text-white overflow-hidden">
    <div class="carousel w-full relative" id="carousel">
        <div
            class="carousel-item w-full flex flex-col md:flex-row items-center md:items-start px-6 py-16 md:py-32 bg-cover bg-center active h-[600px]"
            style="
                background-image: url('assets/images/home/hero-caraosal-1.png');
            "
        >
            <div class="md:w-1/2 md:space-y-15 space-y-6 z-10">
                <h1 class="text-3xl md:text-5xl font-bold" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                    Detailing Steel.<br />
                    Delivering Precision.
                </h1>
                <p class="text-lg text-gray-200" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                    Specialized in structural steel detailing, connection
                    design, and drafting solutions that support fabrication
                    efficiency and construction integrity.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a
                        href="#projects"
                        class="bg-[var(--color-primary)] text-black px-6 py-3 rounded-2xl" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >View Our Projects</a
                    >
                    <a
                        href="#quote"
                        class="border border-white px-6 py-3 rounded-2xl hover:bg-[var(--color-primary)] hover:text-black" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >Request A Quote</a
                    >
                </div>
            </div>
        </div>

        <div
            class="carousel-item w-full hidden flex flex-col md:flex-row items-center md:items-start px-6 py-16 md:py-32 bg-cover bg-center h-[600px]"
            style="
                background-image: url('assets/images/blogs/construction-worker.png');
            "
        >
            <div class="md:w-1/2 space-y-6 md:space-y-15 z-10">
                <h1 class="text-3xl md:text-5xl font-bold" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                    Innovative Detailing
                </h1>
                <p class="text-lg text-gray-200" data-aos="fade-right"
                data-aos-easing="linear"
                data-aos-duration="1000">
                    Innovative Detailing brings cutting-edge solutions that transform ordinary concepts into extraordinary results, offering unmatched precision, creativity, and quality. Our commitment to excellence ensures every detail is meticulously crafted to exceed expectations and set new standards in the industry.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a
                        href="#projects"
                        class="bg-[var(--color-primary)] text-black px-6 py-3 rounded-2xl" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >View Our Projects</a
                    >
                    <a
                        href="#quote"
                        class="border border-white px-6 py-3 rounded-2xl hover:bg-[var(--color-primary)] hover:text-black" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >Request A Quote</a
                    >
                </div>
            </div>
        </div>

        <div
            class="carousel-item w-full hidden flex flex-col md:flex-row items-center md:items-start px-6 py-16 md:py-32 bg-cover bg-center h-[600px]"
            style="
                background-image: url('assets/images/about/team-discussing.png');
            "
        >
            <div class="md:w-1/2 space-y-6 md:space-y-15 z-10">
                <h1 class="text-3xl md:text-5xl font-bold" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">Connection design</h1>
                <p class="text-lg text-gray-200" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                    Connection Design focuses on creating seamless, efficient, and user-centric solutions that bridge gaps between technology, people, and systems. We prioritize functionality, innovation, and intuitive experiences, ensuring that every connection enhances interaction and drives success across all platforms.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a
                        href="#projects"
                        class="bg-[var(--color-primary)] text-black px-6 py-3 rounded-2xl" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >View Our Projects</a
                    >
                    <a
                        href="#quote"
                        class="border border-white px-6 py-3 rounded-2xl hover:bg-[var(--color-primary)] hover:text-black" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                        >Request A Quote</a
                    >
                </div>
            </div>
        </div>
    </div>

    <div
        class="absolute bottom-6 left-1/2 transform -translate-x-1/2 flex space-x-2 z-20"
        id="carousel-indicators"
    >
        <button
            class="w-3 h-3 bg-yellow-400 rounded-full cursor-pointer"
            data-index="0"
        ></button>
        <button
            class="w-3 h-3 bg-white rounded-full opacity-50 cursor-pointer"
            data-index="1"
        ></button>
        <button
            class="w-3 h-3 bg-white rounded-full opacity-50 cursor-pointer"
            data-index="2"
        ></button>
    </div>
</section>
<!-- hero carousal -->

<!-- about section -->
<section class="bg-[var(--color-dark)] text-white px-6 py-12 md:py-20">
    <div
        class="container mx-auto flex flex-col md:flex-row items-center gap-10"
    >
        <!-- Image -->
        <div class="md:w-1/2 w-full">
            <img
                src="assets/images/home/about.png"
                alt="About Innosteelix"
                class="w-full rounded-lg shadow-lg object-cover"
                data-aos="fade-up"
                data-aos-easing="linear"
                data-aos-duration="1000"
            />
        </div>

        <!-- Text Content -->
        <div class="md:w-1/2 w-full space-y-6">
            <h2 class="text-3xl md:text-4xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                About
                <span class="text-[var(--color-primary)]" >Innosteelix</span>
            </h2>

            <p class="text-gray-300 text-sm md:text-base leading-relaxed" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Since 2010, Innosteelix has provided high-precision steel
                detailing services for commercial and industrial structures. We
                blend technical accuracy with proactive collaboration, offering
                not just drawings, but design insights, connection reviews, and
                cost-saving detailing inputs.
            </p>

            <p class="text-gray-300 text-sm md:text-base leading-relaxed" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                With years of industry experience and a strong process-driven
                approach, we've become a reliable partner for steel fabricators,
                consultants, and contractors globally.
            </p>

            <a
                href="#about"
                class="inline-block bg-[var(--color-primary)] text-black font-semibold px-6 py-3 rounded hover:bg-yellow-400 transition" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                Learn More About Us
            </a>
        </div>
    </div>
</section>
<!-- about section end  -->

<!-- Service Overview Section -->
<section
    class="bg-white px-6 py-12 md:py-20"
    style="background-image: url('{{
        asset(
            'assets/images/home/service-overview/service-overview-bg.png'
        )
    }}');"
>
    <div class="max-w-7xl mx-auto grid md:grid-cols-4 gap-10">
        <!-- Left content -->
        <div class="md:col-span-1 flex flex-col justify-start space-y-6">
            <h2 class="text-3xl font-bold text-[var(--color-dark)] fade-up">
                Services Overview
            </h2>
            <p class="text-sm text-gray-600 fade-up">
                Our Core Capabilities Include
            </p>
            <a
                href="#services"
                class="inline-block bg-[var(--color-primary)] text-black font-semibold px-6 py-2 rounded-2xl hover:bg-yellow-400 transition text-center w-50 fade-up"
            >
                View full services
            </a>
        </div>

        <!-- Right: Services grid -->
        <div
            class="md:col-span-3 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6"
        >
            @php $services = [
                [ 'title' => 'Structural Steel Detailing', 'desc' => 'Shop drawings, erection plans, fabrication details. Collaborate faster.', 'img' => 'assets/images/home/service-overview/structure-steel.png', 'route' => route('service.ssd') ],
                [ 'title' => 'Connection Design & Checking', 'desc' => 'Model-led safety checks, connection review & fixing issues.', 'img' => 'assets/images/home/service-overview/connection.png', 'route' => route('service.cd') ],
                [ 'title' => '3D Model-Based Detailing', 'desc' => 'Accurate and efficient 3D modeling solutions.', 'img' => 'assets/images/home/service-overview/stairs.png', 'route' => route('service.bim') ],
                [ 'title' => 'AISC & CISC Code Compliance', 'desc' => 'Drawings that meet local regulations and global standards.', 'img' => 'assets/images/home/service-overview/aisc.png', 'route' => route('service.aisc-cisc') ],
                [ 'title' => 'Bill of Material (Estimation)', 'desc' => 'Accurate BOM extraction for cost planning and bidding.', 'img' => 'assets/images/home/service-overview/engineer.png', 'route' => route('service.es') ],
                [ 'title' => 'Digital File Compatibility', 'desc' => 'NC, DXF,KSS,IFC,EJE,ZEEMAN REPORTS and TRIMBLE CONNECT collaboration', 'img' => 'assets/images/home/service-overview/digital-file.png', 'route' => route('service.sm') ],
            ]; @endphp @foreach ($services as $index => $service)
            <div
                class="relative rounded-2xl overflow-hidden shadow-lg h-80 fade-up"
                data-aos="flip-right"
                data-aos-easing="linear"
                data-aos-duration="1000"
            >
                <img
                    src="{{ asset($service['img']) }}"
                    alt="{{ $service['title'] }}"
                    class="w-full h-64 object-cover"
                />

                @if ($service['title'])
                <div
                    class="absolute bottom-0 left-0 right-0 px-4 py-4 space-y-6
                                {{
                        $index % 2 === 0
                            ? 'bg-[var(--color-primary)] text-black'
                            : 'bg-[var(--color-dark)] text-white'
                    }}"
                >
                    <h3 class="font-bold text-lg">{{ $service["title"] }}</h3>
                    <p class="text-xs">{{ $service["desc"] }}</p>
                    <a href="{{ $service['route'] }}" class="text-sm font-semibold underline" target="_blank" rel="noopener noreferrer">
                        Know More
                    </a>
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Service Overview Section -->

<!-- Why Choose Us  -->
<section
    class="relative bg-[var(--color-dark)] text-white overflow-hidden py-14"
>
    <!-- Top Curve: up > down > up -->
    <div class="absolute top-0 left-0 w-full z-0">
        <svg
            viewBox="0 0 1440 150"
            class="w-full h-[100px]"
            preserveAspectRatio="none"
        >
            <path
                fill="#ffffff"
                d="M0,0 C360,120 1080,120 1440,0 L1440,0 L0,0 Z"
            />
        </svg>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-7xl mx-auto px-6 py-20 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-12" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Why Choose Us</h2>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-8">
            <div
                class="flex flex-col items-center text-center space-y-3"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <img
                    src="assets/images/home/why-choose-us/presision.svg"
                    alt="Precision Delivered"
                    class="w-12 h-24"
                />
                <h3 class="font-semibold text-xl">Precision Delivered</h3>
                <p class="text-md text-gray-300">
                    Every drawing undergoes expert checking for buildability.
                </p>
            </div>
            <div
                class="flex flex-col items-center text-center space-y-3"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <img
                    src="assets/images/home/why-choose-us/code-compilence.svg"
                    alt="Code Compliance"
                    class="w-12 h-24"
                />
                <h3 class="font-semibold text-xl">Code Compliance</h3>
                <p class="text-md text-gray-300">
                    AISC & CISC-aligned detailing ensures production-ready
                    outputs.
                </p>
            </div>
            <div
                class="flex flex-col items-center text-center space-y-3"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <img
                    src="assets/images/home/why-choose-us/clock.svg"
                    alt="Time & Cost Efficiency"
                    class="w-12 h-24"
                />
                <h3 class="font-semibold text-xl">Time & Cost Efficiency</h3>
                <p class="text-md text-gray-300">
                    Smart detailing choices minimize material & turnaround
                    waste.
                </p>
            </div>
            <div
                class="flex flex-col items-center text-center space-y-3"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <img
                    src="assets/images/home/why-choose-us/ftp.svg"
                    alt="Team Strength"
                    class="w-30 h-24"
                />
                <h3 class="font-semibold text-xl">Team Strength</h3>
                <p class="text-md text-gray-300">
                    Trained professionals with multi-project execution
                    experience.
                </p>
            </div>
            <div
                class="flex flex-col items-center text-center space-y-3 col-span-2 mx-auto md:col-span-1"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            >
                <img
                    src="assets/images/home/why-choose-us/presision.svg"
                    alt="Global Delivery Model"
                    class="w-12 h-24"
                />
                <h3 class="font-semibold text-xl">Global Delivery Model</h3>
                <p class="text-xs text-gray-300">
                    Secure cloud collaboration and FTP/IT-enabled handoffs.
                </p>
            </div>
        </div>
    </div>

    <!-- Bottom Curve: down > up > down -->
    <div class="absolute bottom-0 left-0 w-full z-0">
        <svg
            viewBox="0 0 1440 150"
            class="w-full h-[100px]"
            preserveAspectRatio="none"
        >
            <path
                fill="#ffffff"
                d="M0,150 C360,30 1080,30 1440,150 L1440,150 L0,150 Z"
            />
        </svg>
    </div>
</section>
<!-- Why Choose Us End  -->

<!-- certification -->
<section class="bg-white text-[var(--color-dark)] px-6 py-16">
    <div class="max-w-7xl mx-auto text-center space-y-8">
        <!-- Heading -->
        <div>
            <h2
                class="text-2xl md:text-3xl font-bold"
                data-aos="fade-up"
                data-aos-duration="3000"
            >
                Certifications & Standards
            </h2>
            <p
                class="mt-2 text-sm text-gray-600"
                data-aos="fade-up"
                data-aos-duration="3000"
            >
                At Innosteelix, every output is compliant with:
            </p>
        </div>

        <!-- Logos Block -->
        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center border border-gray-200 rounded-lg shadow-2xl py-10 px-4"
            data-aos="fade-up"
            data-aos-duration="2000"
        >
            <!-- AISC -->
            <div class="flex flex-col items-center justify-center space-y-4">
                <img
                    src="assets/images/home/certification/aisc.png"
                    alt="AISC Logo"
                    class="w-40 h-auto"
                />
                <p class="text-sm font-medium text-center">
                    American Institute of Steel<br />Construction (AISC)
                </p>
            </div>

            <!-- CISC -->
            <div
                class="flex flex-col items-center justify-center space-y-4 border-t md:border-t-0 md:border-l border-gray-300 pt-6 md:pt-0 md:pl-6"
            >
                <img
                    src="assets/images/home/certification/cisa.png"
                    alt="CISC Logo"
                    class="w-80 h-auto"
                />
                <p class="text-sm font-medium text-center">
                    Canadian Institute of Steel<br />Construction (CISC)
                </p>
            </div>
        </div>

        <!-- Bottom Note -->
        <p class="text-lg text-gray-500 max-w-3xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            We maintain consistency in detailing, structure, and standards
            output using software and practices aligned with global standards.
        </p>
    </div>
</section>
<!-- certification -->

<!-- Feature Services  -->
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
                    src="{{ asset('assets/images/home/features/industrial-logical-hub.png') }}"
                    alt="Slide Image"
                    class="w-full h-auto object-cover rounded-lg transition duration-500 ease-in-out"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            <!-- Right Content -->
            <div class="w-full md:w-1/2">
                <h2 class="text-3xl font-semibold mb-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Featured Projects</h2>
                <h3
                    id="carousel-title"
                    class="text-yellow-400 font-medium text-lg mb-2"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Industrial Logistics Hub
                </h3>
                <p id="carousel-desc" class="text-gray-300 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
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
                class="bg-yellow-400 text-black text-sm px-5 py-2 rounded-full font-semibold hover:bg-yellow-300 transition"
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
<!-- feature -->



<!-- Case Study -->
<section class="bg-[#1e1e1e] text-white py-16 px-4 md:px-12">
    <div class="max-w-7xl mx-auto space-y-16">
        <!-- === CASE STUDIES === -->
        <div>
            <div
                class="flex flex-col md:flex-row md:justify-between md:items-center mb-8 space-y-4 md:space-y-0"
            >
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                        Case Studies (PPT-ready Section)
                    </h2>
                    <p class="text-gray-300 mt-2 max-w-2xl" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                        We document outcomes where our input directly impacted
                        time savings, steel optimization, or error reduction.
                    </p>
                </div>
                <a
                    href="#"
                    class="inline-block bg-yellow-400 text-black font-semibold px-5 py-2 rounded-full hover:bg-yellow-300 transition"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    <i class="fas fa-file-download mr-2"></i> Download Case
                    Studies PDF
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <!-- Case Study 1 -->
                <div
                    class="bg-black rounded-md overflow-hidden"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    <img
                        src="assets/images/home/case-study/hand-shake.png"
                        alt="Case 1"
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-4 text-sm text-white">
                        Reducing field conflicts through proactive connection
                        design
                    </div>
                </div>

                <!-- Case Study 2 -->
                <div
                    class="bg-black rounded-md overflow-hidden"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    <img
                        src="assets/images/home/case-study/boult.png"
                        alt="Case 2"
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-4 text-sm text-white">
                        Optimizing anchor bolt layouts in tight commercial cores
                    </div>
                </div>

                <!-- Case Study 3 -->
                <div
                    class="bg-black rounded-md overflow-hidden"
                    data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                >
                    <img
                        src="assets/images/home/case-study/streamline-animation.png"
                        alt="Case 3"
                        class="w-full h-48 object-cover"
                    />
                    <div class="p-4 text-sm text-white">
                        Streamlining revisions through modular detailing
                        techniques
                    </div>
                </div>
            </div>
        </div>

        <!-- Divider -->
        <hr class="border-white my-8" />

        <!-- === BLOGS SECTION === -->
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Blogs Info Column -->
            <div class="flex flex-col justify-between">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Blogs</h2>
                    <p class="text-gray-300 mt-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                        Build visibility with industry thought leadership
                    </p>
                </div>
                <div class="mt-6">
                    <a
                        href="#"
                        class="inline-block bg-yellow-400 text-black font-semibold px-5 py-2 rounded-full hover:bg-yellow-300 transition"
                        data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        <i class="fas fa-blog mr-2"></i> View All Latest Blogs
                    </a>
                </div>
            </div>

            <!-- Blogs List Column -->
            <div class="space-y-6">
                <!-- Blog 1 -->
                <div
                    class="flex items-center justify-between border-b border-gray-600 pb-4"
                >
                    <div class="flex items-center gap-4">
                        <img
                            src="{{
                                asset(
                                    '/assets/images/home/case-study/steal-detailing.png'
                                )
                            }}"
                            alt="Blog 1"
                            class="w-20 h-20 object-cover rounded-md"
                            data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                        />
                        <p class="text-sm font-medium max-w-xs" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                            "Top 5 Mistakes Fabricators Face Without Proper
                            Steel Detailing"
                        </p>
                    </div>
                    <a
                        href="#"
                        class="text-yellow-400 text-lg hover:scale-110 transition"
                        data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Blog 2 -->
                <div
                    class="flex items-center justify-between border-b border-gray-600 pb-4"
                >
                    <div class="flex items-center gap-4">
                        <img
                            src="{{
                                asset(
                                    '/assets/images/home/case-study/connection-design.png'
                                )
                            }}"
                            alt="Blog 2"
                            class="w-20 h-20 object-cover rounded-md"
                            data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                        />
                        <p class="text-sm font-medium max-w-xs" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                            "Why Connection Design Is More Critical Than Ever"
                        </p>
                    </div>
                    <a
                        href="#"
                        class="text-yellow-400 text-lg hover:scale-110 transition"
                        data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


   @include('commons.footer')
   <!-- AOS Animation JS -->
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    AOS.init();
</script>
</body>
</html>