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
                    'assets/images/service/se/structure-engineering-bridge.png'
                )
            }}"
            alt="structure enginnering bridge"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Structural Engineering Support – Practical, <br />
            Design-Aligned, and Detailing-Ready
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, our structural engineering support services bridge
            the gap between design and detailing. Whether it's verifying member
            capacities, resolving connection loads, or optimizing framing
            strategies, our engineering team works in sync with designers and
            fabricators to deliver constructible, code-compliant outcomes that
            reduce ambiguity and enhance project coordination.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-3xl md:text-4xl font-bold mb-10">
                What We Offer Under <br />
                Structural Engineering
            </h2>
            <div class="text-sm md:text-lg space-y-2">
                <ul class="list-disc list-inside font-semibold">
                    <li>Preliminary Structural Reviews</li>
                </ul>
                <p>
                    Validate structural framing schemes before detailing begins.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Load Calculation Support</li>
                </ul>
                <p>
                    Assist in identifying point loads, tributary zones, and
                    support reactions.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Connection Load Verification</li>
                </ul>
                <p>
                    Provide or validate forces for moment, shear, and axial
                    connections.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Constructibility Feedback</li>
                </ul>
                <p>
                    Practical design inputs to reduce complexity in steel
                    fabrication and erection.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Engineer Coordination</li>
                </ul>

                <p>
                    Assist in RFI documentation and design clarification with
                    consultants or owners.
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset(
                        'assets/images/service/se/engineering-working.png'
                    )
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
                        'assets/images/service/se/two-person-working.png'
                    )
                }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                How We Add Value
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Streamline design-to-detailing workflows</li>
                    <li>Identify cost-saving alternatives in early stages</li>
                    <li>
                        Enhance the coordination between architectural and
                        structural teams
                    </li>
                    <li>
                        Ensure member sizes and bracing align with realistic
                        construction practices
                    </li>
                    <li>
                        Reduce errors due to unclear or generic design notes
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
                Our Tools & Capabilities
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>AutoCAD for framing validation</li>
                <li>Excel/MathCAD for structural calculations</li>
                <li>Tekla Tedds or STAAD inputs (if required or provided)</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/se/tool-capability.png')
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
                    asset('assets/images/service/se/use-cases.png')
                }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Typical Use Cases
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>
                        EPC firms seeking engineering + detailing coordination
                    </li>
                    <li>
                        Projects where structural drawings lack connection
                        forces
                    </li>
                    <li>
                        Fabricators needing basic engineering input for
                        constructibility
                    </li>
                    <li>Value engineering in cost-constrained designs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Compliance and Best Practices
            </h2>
            <p  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                All structural inputs are aligned with applicable building
                codes, and final design decisions rest with the licensed
                engineer of record. We act as an extension to improve clarity,
                not to replace licensed design engineers.
            </p>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/se/best-practices.png')
                }}"
                alt="people discussing"
                class="w-full max-w-lg h-auto object-contain" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>