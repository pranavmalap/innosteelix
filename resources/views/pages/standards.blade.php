<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="relative w-full h-[600px] md:h-[500px]">
    <!-- Background Image -->
    <img
        src="{{ asset('assets/images/standards/steel-rods.png') }}"
        alt="Steel rod"
        class="w-full h-full object-cover"
    />

    <!-- Content Positioned Left -->
    <div class="absolute inset-0 flex items-center">
        <div class="mx-auto px-4 md:px-12 w-full">
            <div class="w-full md:w-1/2 text-white">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 shadow-2xl"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                    Committed to AISC & CISC Compliance – Built to Global Steel
                    Standards
                </h2>

                <p
                    class="mb-4 text-sm md:text-base text-gray-200 leading-relaxed shadow-2xl"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Specialized in structural steel detailing, connection
                    design, and drafting solutions that support fabrication
                    efficiency and construction integrity.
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
                        class="bg-white text-black px-6 py-2 text-sm font-semibold rounded-full hover:bg-gray-100 transition"
                         data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        Request A Quote
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section
    class="flex flex-col md:flex-row items-start md:items-center py-4 bg-white text-black"
>
    {{-- Left: AISC Logo --}}
    <div class="w-full md:w-1/2 flex justify-center md:justify-start">
        <img
            src="{{ asset('assets/images/standards/aisc.png') }}"
            alt="AISC Logo"
            class="h-auto"
             data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        />
    </div>

    {{-- Right: Text Content --}}
    <div class="w-full md:w-1/2 pl-6" >
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            AISC Compliance<br />
            <span class="font-normal">(USA Standards)</span>
        </h2>

        <p class="mb-4 text-xl font-semibold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            We follow the AISC Manual of Steel Construction and related
            specifications for:
        </p>

        <ul class="list-disc pl-5 space-y-2 mb-6 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <li>
                Load and resistance factor design (LRFD) & allowable strength
                design (ASD)
            </li>
            <li>Standard connection detailing and tolerances</li>
            <li>Shop and field welding guidelines</li>
            <li>Bolt spacing, hole clearances, and base plate geometry</li>
            <li>
                Fabrication and erection notes structured as per AISC guidelines
            </li>
        </ul>

        <div
            class="bg-[var(--color-primary)] text-[var(--color-black)] p-4 rounded-l-xl"  data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
        >
            <p class="text-lg font-semibold">
                All shop drawings, erection plans, and connection calculations
                meet AISC formatting and documentation practices for seamless
                consultant approval and on-site application.
            </p>
        </div>
    </div>
</section>

<section
    class="flex flex-col-reverse md:flex-row items-start md:items-center py-8 bg-[var(--color-dark)] text-[var(--color-white)]"
>
    {{-- Left: Text Content --}}
    <div class="w-full md:w-1/2">
        <div class="pl-6">
            <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                CISC Compliance<br />
                <span class="font-normal">(Canada Standards)</span>
            </h2>

            <p class="text-xl font-semibold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                For projects in Canada or governed by Canadian regulations, our
                team ensures:
            </p>

            <ul class="list-disc pl-5 space-y-2 mb-6 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Alignment with the CISC Handbook of Steel Construction</li>
                <li>
                    Conformance with National Building Code of Canada (NBCC)
                </li>
                <li>Use of metric or imperial detailing units as required</li>
                <li>
                    Accurate structural component design for seismic and wind
                    conditions
                </li>
                <li>
                    Proper interpretation of detailing notes and code symbols as
                    per CISC guidelines
                </li>
            </ul>
        </div>

        <div
            class="bg-[var(--color-primary)] text-[var(--color-black)] p-4 rounded-r-lg mr-4"  data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
        >
            <p class="text-lg font-semibold">
                CISC compliance is integrated into our detailing workflows to
                maintain project approval timelines and local regulatory
                adherence.
            </p>
        </div>
    </div>

    {{-- Right: CISC Logo --}}
    <div class="w-full md:w-1/2 flex justify-center md:justify-center">
        <img
            src="{{ asset('assets/images/standards/cisca.png') }}"
            alt="CISC Logo"
            class="h-auto"
             data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        />
    </div>
</section>

<section
    class="flex flex-col md:flex-row items-start md:items-center py-4 bg-white text-black"
>
    {{-- Left: AISC Logo --}}
    <div class="w-full md:w-1/2 flex justify-center md:justify-center px-4">
        <img
            src="{{ asset('assets/images/standards/best-practice.png') }}"
            alt="AISC Logo"
            class="h-80 w-120"
             data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        />
    </div>

    {{-- Right: Text Content --}}
    <div class="w-full md:w-1/2 pl-6">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Detailing & Checking <br />
            <span class="font-normal">Best Practice</span>
        </h2>

        <p class="mb-4 text-xl font-semibold"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            We maintain a robust internal QA/QC system that ensures:
        </p>

        <ul class="list-disc pl-5 space-y-2 mb-6 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <li>Double-layer checking of all drawings</li>
            <li>Use of pre-approved connection libraries</li>
            <li>Clear bolt markings, edge distances, and weld types</li>
            <li>Fabricator-specific standards incorporated (if provided)</li>
            <li>
                Constructibility review for field logic and bolt accessibility
            </li>
            <li>All revisions tracked with change logs and approval notes</li>
        </ul>

        <div
            class="bg-[var(--color-primary)] text-[var(--color-black)] p-4 rounded-l-xl"  data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
        >
            <p class="text-lg font-semibold">
                All shop drawings, erection plans, and connection calculations
                meet AISC formatting and documentation practices for seamless
                consultant approval and on-site application
            </p>
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-[var(--color-white)] p-6 md:p-12">
    {{-- Heading --}}
    <div class="text-center mb-8">
        <h2 class="text-2xl md:text-4xl font-bold mb-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Use of Industry-Leading<br />Software & Tools
        </h2>
        <p class="text-sm md:text-xl text-gray-300"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            To maintain consistency, speed, and compatibility with fabrication
            systems, we use:
        </p>
    </div>

    {{-- Software Icons Card with vertical dividers (custom height) --}}
    <div class="bg-white text-black rounded-lg p-6 md:p-8">
        <div
            class="flex flex-col md:flex-row justify-around items-center gap-4"
        >
            {{-- Tekla --}}
            <div class="flex items-center gap-2 px-4 py-2">
                <img
                    src="{{ asset('assets/images/standards/tekla.png') }}"
                    alt="Tekla Structures"
                    class="w-full h-auto"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            {{-- Divider --}}
            <div class="hidden md:block h-36 w-px bg-gray-700"></div>

            {{-- AutoCAD --}}
            <div class="flex items-center gap-2 px-4 py-2">
                <img
                    src="{{
                        asset('assets/images/standards/auto-card.png')
                    }}"
                    alt="AutoCAD"
                    class="w-full h-auto"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            {{-- Divider --}}
            <div class="hidden md:block h-36 w-px bg-gray-700"></div>

            {{-- Navisworks / Revit --}}
            <div class="flex items-center gap-2 px-4 py-2">
                <img
                    src="{{
                        asset(
                            'assets/images/standards/navisworks-autodesk.png'
                        )
                    }}"
                    alt="Navisworks and Revit"
                    class="w-full h-auto"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>

            {{-- Divider --}}
            <div class="hidden md:block h-36 w-px bg-gray-700"></div>

            {{-- Excel / MathCAD --}}
            <div class="flex items-center gap-2 px-4 py-2">
                <img
                    src="{{
                        asset('assets/images/standards/math-card.png')
                    }}"
                    alt="Excel / MathCAD"
                    class="w-full h-auto"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>
        </div>
    </div>

    {{-- Description Rows --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center text-sm mb-6">
        <div class="py-4">
            <p class="font-semibold mb-1 text-xl"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Tekla Structures</p>
            <p class="text-gray-300 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                for accurate 3D modeling, GA drawings, and CNC outputs
            </p>
        </div>
        <div class="py-4">
            <p class="font-semibold mb-1 text-xl"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">AutoCAD</p>
            <p class="text-gray-300 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                for clean DWG-based detailing when required
            </p>
        </div>
        <div class="py-4">
            <p class="font-semibold mb-1 text-xl"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Navisworks </p>
            <p class="text-gray-300 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                for BIM coordination and model integration
            </p>
        </div>
        <div class="py-4">
            <p class="font-semibold mb-1 text-xl"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"> Excel</p>
            <p class="text-gray-300 text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                for custom connection calculations
            </p>
        </div>
    </div>

    {{-- Footer Note --}}
    <p class="text-center text-lg text-gray-400"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
        Our outputs include: DWG, DXF, NC1, KSS, PDF, DSTV, and more, making us
        fully compatible with global shop floors and CNC environments.
    </p>
</section>

   @include('commons.footer')
</body>
</html>