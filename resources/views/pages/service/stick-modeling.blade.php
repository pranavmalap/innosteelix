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
                asset('assets/images/service/sm/stick-modeling.png')
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
            
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Stick Modeling for Steel Structures –
            <br />
            Fast, Clear, Early-Stage Visualization
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, we offer 3D stick modeling services to help
            engineers, contractors, and fabricators quickly visualize the
            structural layout of a steel project before full detailing begins.
            Stick models provide a fast and lightweight representation of
            framing systems, allowing early-stage alignment on member positions,
            sizes, and connection logic.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                What Is Stick Modeling?
            </h2>
            <p class="font-semibold text-sm md:text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Stick modeling represents structural members as centerline-based
                elements (without full profiles), allowing:
            </p>
            <ul class="list-disc list-inside space-y-3 text-sm md:text-lg"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Quick layout verification</li>
                <li>Identification of framing inconsistencies</li>
                <li>Early discussion of load paths and member interactions</li>
                <li>
                    Connection pre-planning for coordination with engineers or
                    clients
                </li>
            </ul>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset(
                        'assets/images/service/sm/what-is-stick-modeling.png'
                    )
                }}"
                alt="use case of stick modeling"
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
                        'assets/images/service/sm/use-case-stick-modeling.png'
                    )
                }}"
                alt="Tools"
                class="w-full max-w-lg h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Use Cases</h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Pre-bid or conceptual project visualization</li>
                    <li>Basis for connection engineering</li>
                    <li>Input for RFI documentation or design clarification</li>
                    <li>Supporting visual for BIM coordination sessions</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Deliverables Include:
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Tekla or AutoCAD-based 3D stick model</li>
                <li>Member tags and sections (if required)</li>
                <li>Color-coded zone segmentation (optional)</li>
                <li>Basic layout plans extracted from the model</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset(
                        'assets/images/service/sm/Deliverables-include.png'
                    )
                }}"
                alt="deliverables include"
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
                        'assets/images/service/sm/benifits-of-stick-model.png'
                    )
                }}"
                alt="benifits of stick model"
                class="w-full max-w-lg h-auto object-contain" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Benefits of Stick Modeling
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Saves time in early project phases</li>
                    <li>Aligns stakeholders before detailing begins</li>
                    <li>Prevents major redesign during full modeling</li>
                    <li>
                        Lightweight files — ideal for reviews and remote sharing
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>