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
                asset(
                    'assets/images/service/bim/building-information-modeling.png'
                )
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            BIM for Structural Steel – Smarter <br />
            Coordination. Seamless Execution.
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            At Innosteelix, we offer integrated Building Information Modeling
            (BIM) services to enable smarter collaboration, reduce conflicts,
            and optimize steel construction workflows. Our BIM-ready models are
            created to ensure every connection, member, and detail aligns with
            fabrication and erection goals, while supporting multi-disciplinary
            coordination across trades.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                What We Offer Under <br />
                BIM Services
            </h2>
            <div class="text-sm md:text-lg space-y-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                <ul class="list-disc list-inside font-semibold">
                    <li>3D Structural Steel Modeling</li>
                </ul>
                <p>
                    Comprehensive modeling of structural steel elements
                    (columns, beams, braces, embeds, stairs, rails, joists,
                    decks).
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Clash Detection Support C</li>
                </ul>
                <p>
                    Coordinate with MEP, concrete, and architectural models to
                    identify and resolve interface conflicts.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>BIM Coordination Services</li>
                </ul>
                <p>
                    Participate in federated model reviews and respond to
                    coordination issues in Navisworks or equivalent platforms.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>LOD 300 / 350 / 400 Models</li>
                </ul>
                <p>
                    Produce models with precise levels of detail as required by
                    project phase or contract
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Model-Based Quantity Take-Offs (QTO)</li>
                </ul>

                <p>
                    Extract accurate material quantities directly from the BIM
                    model for estimation or procurement.
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/bim/bim-services.png')
                }}"
                alt="bim services"
                class="w-full max-w-xl h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" 
            />
        </div>
    </div>
</section>

<section class="py-14 px-3 my-5 text-black">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center">
            <img
                src=" {{ asset('assets/images/service/bim/tools.png') }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" 
            />
        </div>
        <div class="space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            <h2 class="text-3xl md:text-4xl font-bold mb-10">Tools We Use</h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3">
                    <li>Tekla Structures</li>
                    <li>Revit (on request)</li>
                    <li>Navisworks Manage</li>
                    <li>AutoCAD Plant 3D (where applicable)</li>
                </ul>
                <p class="mt-10">
                    All models are shared through secure channels or CDEs
                    (Common Data Environments) as per client preferences.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                Why BIM with <br />
                Innosteelix?
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                <li>Early clash detection avoids costly on-site changes</li>
                <li>Supports fabrication from a single source of truth</li>
                <li>Improves coordination with other trades and contractors</li>
                <li>
                    Enhances scheduling and material management through accurate
                    quantities
                </li>
                <li>Supports digital workflows from model to machine (M2M)</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/bim/person-working.png')
                }}"
                alt="people discussing"
                class="w-full max-w-lg h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" 
            />
        </div>
    </div>
</section>

<section class="py-14 px-3 my-5 text-black">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex justify-center">
            <img
                src=" {{
                    asset(
                        'assets/images/service/bim/project-sustainability.png'
                    )
                }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" 
            />
        </div>
        <div class="space-y-3 my-auto">
            <h2 class="text-3xl md:text-4xl font-bold mb-10" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                Project Suitability
            </h2>
            <div class="text-sm md:text-lg space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                <p class="font-semibold">Ideal for:</p>
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3">
                    <li>Complex commercial or industrial steel structures</li>
                    <li>
                        Projects with multiple stakeholders needing BIM
                        coordination
                    </li>
                    <li>
                        Pre-construction planning and design-assist delivery
                        models
                    </li>
                    <li>
                        EPC projects with phased steel detailing requirements
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>