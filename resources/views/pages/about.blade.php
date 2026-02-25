<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Upload Excel File</title>
</head>
<body>
    @include('commons.header')

<section class="relative w-full h-[600px] md:h-[500px]">
    <!-- Background Image -->
    <img
        src="{{ asset('assets/images/about/team-discussing.png') }}"
        alt="Our Journey"
        class="w-full h-full object-cover"
    />

    <!-- Content Positioned Left -->
    <div class="absolute inset-0 flex items-center">
        <div class="mx-auto px-4 md:px-12 w-full">
            <div class="w-full md:w-1/2 text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">Our Journey</h2>

                <p
                    class="mb-4 text-sm md:text-base text-gray-200 leading-relaxed" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Founded in 2010, Innosteelix has evolved into a trusted name
                    in structural steel detailing and connection design. What
                    started as a compact, passionate detailing unit has grown
                    into a structured team delivering to global standards, with
                    15+ years of industry experience across commercial and
                    industrial construction projects.
                </p>

                <p
                    class="mb-6 text-sm md:text-base text-gray-200 leading-relaxed" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                >
                    We’ve successfully supported fabricators, EPC contractors,
                    and consultants with precise shop drawings, intelligent
                    connection designs, and end-to-end detailing support —
                    always committed to cost efficiency and timely delivery.
                </p>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a
                        href="#projects"
                        class="bg-yellow-400 text-black px-6 py-2 text-sm font-semibold rounded-full hover:bg-yellow-300 transition" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        View Our Projects
                    </a>
                    <a
                        href="#quote"
                        class="bg-white text-black px-6 py-2 text-sm font-semibold rounded-full hover:bg-gray-100 transition" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        Request A Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#1e1e1e] text-white py-16 px-4">
    <div
        class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-12 items-stretch"
    >
        <div class="flex flex-col items-center text-center">
            <div class="mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                <img
                    src="{{ asset('assets/images/about/mission.svg') }}"
                    alt="Mission Icon"
                    
                />
            </div>
            <h3 class="text-2xl font-semibold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Our Mission</h3>
            <p class="text-gray-300 text-sm leading-relaxed max-w-md" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                To provide precise, value-optimized, and constructible steel
                detailing services that enhance our clients' fabrication
                efficiency and project outcomes.
            </p>
        </div>

        <div class="hidden md:flex justify-center">
            <div
                class="w-px bg-white"
                style="height: 100%; min-height: 100%"
            ></div>
        </div>

        <div class="flex flex-col items-center text-center">
            <div class="mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                <img
                    src="{{ asset('assets/images/about/vission.svg') }}"
                    alt="Vision Icon"
                />
            </div>
            <h3 class="text-2xl font-semibold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Our Vision</h3>
            <p class="text-gray-300 text-sm leading-relaxed max-w-md"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                To be recognized globally as a leading detailing solutions
                partner known for innovation, quality, and reliability.
            </p>
        </div>
    </div>
</section>

<section class="bg-white py-16 px-4 text-center">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold mb-12" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Our Core Values</h2>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-8">
            <!-- Value 1 -->
            <div class="flex flex-col items-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <img
                    src="{{ asset('assets/images/about/integrity.svg') }}"
                    alt="Integrity Icon"
                    class="w-14 h-14 mb-4"
                />
                <p class="font-semibold">Integrity:</p>
                <p class="text-sm text-gray-700 mt-1">
                    We deliver what we promise
                </p>
            </div>

            <!-- Value 2 -->
            <div class="flex flex-col items-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <img
                    src="{{ asset('assets/images/about/precision.svg') }}"
                    alt="Precision Icon"
                    class="w-14 h-14 mb-4"
                />
                <p class="font-semibold">Precision:</p>
                <p class="text-sm text-gray-700 mt-1">Every detail matters</p>
            </div>

            <!-- Value 3 -->
            <div class="flex flex-col items-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <img
                    src="{{ asset('assets/images/about/accountability.svg') }}"
                    alt="Accountability Icon"
                    class="w-14 h-14 mb-4"
                />
                <p class="font-semibold">Accountability:</p>
                <p class="text-sm text-gray-700 mt-1">
                    We take full ownership of our deliverables
                </p>
            </div>

            <!-- Value 4 -->
            <div class="flex flex-col items-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <img
                    src="{{ asset('assets/images/about/Collaboration.svg') }}"
                    alt="Collaboration Icon"
                    class="w-14 h-14 mb-4"
                />
                <p class="font-semibold">Collaboration:</p>
                <p class="text-sm text-gray-700 mt-1">
                    We work closely with clients as an extension of their team
                </p>
            </div>

            <!-- Value 5 -->
            <div class="flex flex-col items-center" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <img
                    src="{{ asset('assets/images/about/improvement.svg') }}"
                    alt="Improvement Icon"
                    class="w-14 h-14 mb-4"
                />
                <p class="font-semibold">Continuous Improvement:</p>
                <p class="text-sm text-gray-700 mt-1">
                    We evolve with technology and industry needs
                </p>
            </div>
        </div>
    </div>
</section>

<section class="bg-[#1e1e1e] text-white py-16 px-4">
    <div
        class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center"
    >
        <!-- Message Text -->
        <div>
            <h2 class="text-3xl md:text-4xl font-bold mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Founder’s Message
            </h2>

            <p class="text-sm md:text-base text-gray-300 mb-6 leading-relaxed" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                “At Innosteelix, we believe detailing is not just about drawing
                lines — it’s about understanding structures, solving problems,
                and delivering clarity for the shop floor.
                <br /><br />
                With years of hands-on experience, I’ve seen how the smallest
                detailing decisions can significantly impact fabrication time,
                safety, and cost. Our goal is to bring precision,
                responsibility, and foresight into every drawing we produce.”
            </p>

            <p class="font-semibold text-sm text-white" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                — Founder, Innosteelix
            </p>
        </div>

        <!-- Image -->
        <div class="rounded-xl overflow-hidden shadow-lg" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <img
                src="{{ asset('assets/images/about/founder.png') }}"
                alt="Founder Image"
                class="w-full h-auto object-cover"
            />
        </div>
    </div>
</section>

<section class="bg-white text-[var(--color-dark)] px-6 py-16">
    <div class="max-w-7xl mx-auto text-center space-y-8">
        <!-- Heading -->
        <div class="space-y-4">
            <h2 class="text-2xl md:text-3xl font-bold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Our Commitment to Quality
            </h2>
            <p class="mt-2 text-md text-gray-600" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Quality is embedded in our workflow. Every drawing goes through
                a thorough review process that ensures <br />alignment with
                project specifications and fabrication feasibility.
            </p>
            <p class="mt-2 text-md text-gray-600" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                We maintain structured QA/QC checklists, support multistage
                checking, and are equipped to handle <br />feedback cycles with
                agility.
            </p>
        </div>

        <!-- Logos Block -->
        <div
            class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center border border-gray-200 rounded-lg shadow-2xl py-10 px-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        >
            <!-- AISC -->
            <div class="flex flex-col items-center justify-center space-y-4">
                <img
                    src="public/assets/images/home/certification/aisc.png"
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
                    src="public/assets/images/home/certification/cisa.png"
                    alt="CISC Logo"
                    class="w-80 h-auto"
                />
                <p class="text-sm font-medium text-center">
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

<section class="bg-[var(--color-dark)] py-16 px-4 text-white">
    <div
        class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-center"
    >
        <!-- Left Image -->
        <div class="rounded-lg overflow-hidden shadow-md" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <img
                src="{{ asset('assets/images/about/team-clap.png') }}"
                alt="Team Celebrating"
                class="w-full h-auto object-cover"
            />
        </div>

        <!-- Right Content -->
        <div data-aos="fade-up" >
            <h2 class="text-3xl md:text-4xl font-bold mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why Innosteelix?
            </h2>
            <ul class="space-y-3 text-sm md:text-base list-disc list-inside"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>
                    <span class="font-medium" 
                        >15+ Years of Field-Aligned Experience</span
                    >
                </li>
                <li>
                    <span class="font-medium" 
                        >AISC & IS:800 Code Compliance</span
                    >
                </li>
                <li>
                    <span class="font-medium" 
                        >Collaborative Detailing Process</span
                    >
                </li>
                <li>
                    <span class="font-medium"  
                        >Capability Across Commercial & Industrial
                        Projects</span
                    >
                </li>
                <li>
                    <span class="font-medium" 
                        >Secure FTP-Based Delivery and Communication
                        Channels</span
                    >
                </li>
                <li>
                    <span class="font-medium" 
                        >Multi-format Output: DWG, DWF, DXF, IFC, PDF, and
                        more</span
                    >
                </li>
                <li>
                    <span class="font-medium" 
                        >Flexible Scaling & Modern Project Values</span
                    >
                </li>
            </ul>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>