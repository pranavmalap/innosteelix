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
                asset('assets/images/service/aisc-cisc/aisc-cisc.png')
            }}"
            alt="structure enginnering bridge"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Code-Compliant Steel Detailing – <br />
            Built on AISC & CISC Standards
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, code compliance isn’t optional — it’s a core
            principle. All our steel detailing, connection design, and drawing
            production processes are aligned with the latest standards from the
            American Institute of Steel Construction (AISC) and the Canadian
            Institute of Steel Construction (CISC). Whether your project is in
            the early design stage or nearing fabrication, we ensure that every
            drawing, calculation, and model meets the industry’s most trusted
            structural steel codes.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">What We Follow</h2>
            <div class="text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <h2 class="font-semibold text-xl">
                    <i
                        class="fa-solid fa-diamond mx-2"
                        style="color: #0c5d9b"
                        
                    ></i
                    >AISC Compliance
                </h2>
                <ul class="list-disc list-inside space-y-2">
                    <li>
                        Conformance with the AISC Manual of Steel Construction
                    </li>
                    <li>
                        Adherence to ASD/LRFD methods, tolerances, and
                        fabrication guidelines
                    </li>
                    <li>
                        Proper use of standard connections, plate sizing, bolt
                        spacing, and hole clearances
                    </li>
                    <li>
                        Alignment with erection procedures and safety factors
                    </li>
                </ul>
                <h2 class="font-semibold text-xl">
                    <i
                        class="fa-solid fa-diamond mx-2"
                        style="color: #0c5d9b"
                    ></i
                    >CISC Compliance
                </h2>
                <ul class="list-disc list-inside space-y-2">
                    <li>
                        CISC Handbook-based detailing for Canadian structural
                        projects
                    </li>
                    <li>Metric and imperial system adaptability</li>
                    <li>
                        Accurate beam/girder connections, welding
                        specifications, and bolt charts
                    </li>
                    <li>
                        National Building Code of Canada (NBCC) references as
                        required
                    </li>
                </ul>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/aisc-cisc/cisc.png')
                }}"
                alt="bim services"
                class="w-full max-w-xl h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<section class="py-14 pl-3 my-5 text-black">
    <div class="mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center pr-3">
            <img
                src=" {{
                    asset(
                        'assets/images/service/aisc-cisc/reflects-in-work.png'
                    )
                }}"
                alt="Reflects in work"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                How It Reflects in Our Work
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>
                        Shop drawings prepared with compliant dimensions and
                        tolerances
                    </li>
                    <li>
                        Connection designs adhering to code-driven limit states
                    </li>
                    <li>
                        Material listings structured for fabrication accuracy
                    </li>
                    <li>
                        Field welding and bolting marked as per standard
                        erection procedures
                    </li>
                    <li>
                        Documentation prepared for submittal and consultant
                        review
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why Code Compliance Matters
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>
                    Ensures alignment with fabrication and erection practices
                </li>
                <li>
                    Reduces approval cycle delays from engineers or consultants
                </li>
                <li>Enhances safety and performance of the steel structure</li>
                <li>Improves quality control and traceability for audits</li>
                <li>
                    Avoids costly rework or RFI escalation due to spec
                    mismatches
                </li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset(
                        'assets/images/service/aisc-cisc/why-code-compilence-matters.png'
                    )
                }}"
                alt="people discussing"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<section class="py-14 pl-3 my-5 text-black">
    <div class="mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center pr-3">
            <img
                src=" {{
                    asset(
                        'assets/images/service/aisc-cisc/supported-projects.png'
                    )
                }}"
                alt="Supported projects"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Supported Project Types
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Industrial Warehouses</li>
                    <li>High-Rise Commercial Projects</li>
                    <li>Institutional and Infrastructure Facilities</li>
                    <li>Oil & Gas and Power Plant Structures</li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>