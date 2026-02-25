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
        <img src="{{ asset('assets/images/service/steel-structure.png') }}"
             alt="Steel Structure"
             class="w-full h-full object-cover">
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Steel Detailing Services Backed by<br>
            Experience, Accuracy & Compliance
        </h2>
        <p class="text-gray-700 text-sm md:text-base max-w-3xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
           At Innosteelix, we deliver end-to-end structural steel detailing and engineering services designed for precision, performance, and fabrication-readiness. From estimation and material take-offs to stick modeling and 3D BIM collaboration, our team ensures your project receives accurate, code-compliant, and cost-effective outputs — with fast turnaround and international standards always at the core.
        </p>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-white px-6 py-12">
    <h2 class="text-2xl md:text-3xl font-bold text-center mb-10" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
        Our Service Offerings
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach ([
            ['title' => 'Structural Steel Detailing', 'desc' => 'Complete detailing of columns, beams, braces, anchor bolts, embed plates, stairs, ladders, handrails, and more — aligned with fabrication workflows and constructability.', 'img' => 'structure-detailing.png', 'route' => route('service.ssd')],
            ['title' => 'Structural Engineering', 'desc' => 'Technical support and basic structural engineering services for ensuring feasibility, design review, and optimization of member connections.', 'img' => 'structure-engineering.png', 'route' => route('service.se')],
            ['title' => 'Building Information Modeling (BIM)', 'desc' => 'Integrated 3D modeling and coordination using BIM tools for clash detection, material take-off, and collaborative design across trades.', 'img' => 'bim.png', 'route' => route('service.bim')],
            ['title' => 'Connection Design', 'desc' => 'Design and calculation of moment, shear, splice, and bolted/welded connections in full compliance with steel design codes and fabrication guidelines.', 'img' => 'connection-design.png', 'route' => route('service.cd')],
            ['title' => 'Checking Services', 'desc' => 'Independent checking of shop drawings and erection plans for accuracy, completeness, and compliance with contract documents.', 'img' => 'checking-services.png', 'route' => route('service.cs')],
            ['title' => 'AISC & CISC Code Compliance', 'desc' => 'Detailing practices strictly follow AISC (USA) and CISC (Canada) standards for both commercial and industrial structural projects.', 'img' => 'aisc.png', 'route' => route('service.aisc-cisc')],
            ['title' => 'Cost-Effective & Professional Solutions', 'desc' => 'A lean approach to detailing ensures optimal use of steel, efficient fabrication, and reduced field errors — saving cost without compromising quality.', 'img' => 'professional-solution.png', 'route' => route('service.ceps')],
            ['title' => 'Process Flow (Coming Soon)', 'desc' => 'A step-by-step visual flow of how we execute each project — from RFQ to final file handover.', 'img' => 'process-flow.png', 'route' => route('service.service-flow')],
            ['title' => 'Stick Modeling', 'desc' => '3D stick models for early-phase visualization, structural clarity, and connection planning.', 'img' => 'stick-modeling.png', 'route' => route('service.sm')],
            ['title' => 'Estimation Services', 'desc' => 'Accurate scope-based man-hour estimation, structural coverage planning, and quantity forecasting for bidding support.', 'img' => 'estimited-services.png', 'route' => route('service.es')],
            ['title' => 'Material Take-Offs', 'desc' => 'Automated or manual extraction of steel quantities directly from models or drawings, delivered in fabrication-ready formats.', 'img' => 'material-take-off.png', 'route' => route('service.mto')],
        ] as $i => $item)
            <div class="{{ $i % 2 === 1 ? 'bg-[var(--color-primary)] text-black' : 'bg-white text-black' }} rounded-xl overflow-hidden shadow flex flex-col h-120" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <!-- Image -->
                <img src="{{ asset('assets/images/service/' . $item['img']) }}"
                     alt="{{ $item['title'] }}"
                     class="h-60 w-full object-cover" />

                <!-- Content -->
                <div class="p-4 flex flex-col justify-around flex-1">
                    <h3 class="font-bold text-2xl mb-2">{{ $i + 1 }}. {{ $item['title'] }}</h3>
                    <p class="text-md text-gray-700">{{ $item['desc'] }}</p>
                    <a href="{{$item['route']}}" class="text-sm font-semibold text-[var(--color-dark)] underline mt-auto flex items-center gap-1" target="_blank" rel="noopener noreferrer">
                        Know More <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</section>


   @include('commons.footer')
</body>
</html>