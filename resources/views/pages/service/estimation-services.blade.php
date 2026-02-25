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
                asset('assets/images/service/es/bridge-structure.png')
            }}"
            alt="structure enginnering bridge"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Structural Steel Estimation – <br />
            Accurate, Transparent & Scope-Driven
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, we provide reliable structural steel estimation
            services to support early project planning, tender submissions, and
            man-hour budgeting. Our estimates are driven by real-world
            experience in detailing and fabrication — ensuring our clients
            receive accurate, transparent, and scope-specific projections that
            reduce surprises down the line.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                What We Cover in Our <br />
                Estimation Services
            </h2>
            <div class="text-sm md:text-lg space-y-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <ul class="list-disc list-inside font-semibold">
                    <li>Man-Hour Based Estimation</li>
                </ul>
                <p>
                    Project effort estimated based on member types, tonnage,
                    complexity, and standard detailing benchmarks.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Coverage Planning</li>
                </ul>
                <p>
                    Assist in identifying point loads, tributary zones, and
                    support reactions.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>RFQ Review & Scope Clarification</li>
                </ul>
                <p>
                    Itemized understanding of what is included and what may be
                    missing or ambiguous.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Steel Tonnage & Drawing Quantity Forecasting</li>
                </ul>
                <p>
                    Approximate count of sheets, members, and drawings needed
                    based on inputs
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Risk Buffer & Assumption Documentation</li>
                </ul>

                <p>
                    Clear notes on estimations and revision impact (if design
                    changes occur).
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/es/paper-work.png')
                }}"
                alt="paper work"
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
                    asset('assets/images/service/es/deliverables.png')
                }}"
                alt="Deliverables"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Deliverables May Include:
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>PDF or Excel-based estimation sheet</li>
                    <li>Man-hour charts with drawing/task-wise breakdown</li>
                    <li>Scope coverage map or checklist</li>
                    <li>Optional pricing (if agreed upon in NDA/contract)</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Ideal For:</h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Fabricators bidding for steel projects</li>
                <li>EPC firms outsourcing detailing</li>
                <li>Structural consultants planning workload</li>
                <li>Developers seeking budget alignment</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/es/ideal-for.png')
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
                    asset('assets/images/service/es/why-innosteelx.png')
                }}"
                alt="Supported projects"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why Innosteelix for Estimation?
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>15+ years of detailing insight</li>
                    <li>Detailing-specific logic — not just rough take-offs</li>
                    <li>Transparent, item-wise assumptions</li>
                    <li>Quick turnaround for bid deadlines</li>
                    <li>Trusted by contractors and fabricators alike</li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>