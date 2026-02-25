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
                asset('assets/images/service/cd/connection-design.png')
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            Connection Design for Steel Structures <br />
            – Safe, Efficient & Code-Compliant
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            At Innosteelix, we offer precise and reliable steel connection
            design services that ensure structural integrity, fabrication
            feasibility, and code compliance. Our designs are tailored to your
            specific loading conditions, project constraints, and applicable
            standards — helping reduce coordination delays and fabrication
            issues.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            <h2 class="text-3xl md:text-4xl font-bold mb-10" >
                What’s Included in Our <br />
                Connection Design Services
            </h2>
            <div class="text-sm md:text-lg space-y-2">
                <ul class="list-disc list-inside font-semibold">
                    <li>Moment, Shear & Axial Connection Calculations</li>
                </ul>
                <p>
                    Design of bolted or welded connections as per load paths and
                    member types.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>End Plate, Splice, Clip Angle & Base Plate Designs</li>
                </ul>
                <p>
                    Engineering inputs with detailing-ready sketches and
                    markups.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Design Calculations with Summary Reports</li>
                </ul>
                <p>
                    Structured output including formulas, codes used, and
                    assumptions.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Connection Optimization D</li>
                </ul>
                <p>
                    Designs that minimize fabrication cost and field welding
                    wherever possible
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Design Integration with Detailing</li>
                </ul>

                <p>
                    Seamless integration into shop drawings and erection plans
                    for constructible outcomes.
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/cd/purple-steel-rod.png')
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
                        'assets/images/service/cd/building-blue-print.png'
                    )
                }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" 
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Tools We Use</h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
                    <li>Tekla Structures</li>
                    <li>Revit (on request)</li>
                    <li>Navisworks Manage</li>
                    <li>AutoCAD Plant 3D (where applicable)</li>
                </ul>
                <p
                    class="mt-5 md:mt-10 bg-[var(--color-primary)] px-3 rounded-l-2xl font-semibold py-2"  data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
                >
                    All models are shared through secure channels or CDEs
                    (Common Data Environments) as per client preferences.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3" >
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Types of Connections <br />
                We Handle
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Beam-to-beam & beam-to-column connections</li>
                <li>Column splices and base plate designs</li>
                <li>Bracing connections</li>
                <li>Moment-resisting frames</li>
                <li>Stair and handrail support connections</li>
                <li>Heavy industrial and custom node designs</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/cd/steel-connection.png')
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
                src=" {{ asset('assets/images/service/cd/aisc.png') }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Design Standards
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>AISC Manual of Steel Construction</li>
                    <li>CISC Handbook of Steel Construction</li>
                    <li>
                        Client-specific or project-specific standards (on
                        request)
                    </li>
                </ul>
                <p
                    class="mt-5 md:mt-10 bg-[var(--color-primary)] px-3 rounded-l-2xl font-semibold py-2"  data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
                >
                    Final approvals remain with the licensed Engineer of Record
                    (EOR). We support and accelerate the engineering + detailing
                    cycle.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Benefits of Partnering <br />
                with Innosteelix
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Reduced RFI cycles due to clear connection logic</li>
                <li>Code-compliant, fabrication-friendly designs</li>
                <li>
                    Collaboration with client’s structural engineer when needed
                </li>
                <li>Clear markups and design summaries for transparency</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{ asset('assets/images/service/cd/benifits.png') }}"
                alt="people discussing"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>
   @include('commons.footer')
</body>
</html>