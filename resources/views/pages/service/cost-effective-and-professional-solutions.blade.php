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
                    'assets/images/service/ceps/steel-bridge-structure.png'
                )
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Smart, Scalable & Value-Driven Steel <br />
            Detailing Services
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, we deliver more than just detailing — we provide
            cost-effective, professional solutions designed to reduce waste,
            minimize revisions, and streamline fabrication. Our deep industry
            experience, lean delivery model, and collaborative workflows help
            clients achieve high precision without inflating project costs.
        </p>
    </div>
</section>
<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-3xl md:text-4xl font-bold mb-10">
                How We Deliver Cost- <br />
                Effective Solutions
            </h2>
            <div class="text-sm md:text-lg space-y-2">
                <ul class="list-disc list-inside font-semibold">
                    <li>Man-Hour Based Project Estimation</li>
                </ul>
                <p>
                    We calculate exact resource requirements using proven
                    benchmarks, ensuring no cost guesswork
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Smart Detailing Techniques</li>
                </ul>
                <p>
                    Avoiding over-detailing, reducing unnecessary welds, and
                    selecting connection options optimized for fabrication
                    speed.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Efficient Use of Materials</li>
                </ul>
                <p>
                    Accurate BOMs and cut lengths that reduce scrap, steel
                    wastage, and costly modifications.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Multi-Format Deliverables</li>
                </ul>
                <p>
                    CNC-compatible file formats (NC1, KSS, DXF) to reduce manual
                    entry and production time.
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Reduced Field Conflicts</li>
                </ul>            
                <p>
                    Drawings with real-world constructibility focus, lowering
                    field errors and rework
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/ceps/touch-pad.png')
                }}"
                alt="checking-approch"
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
                        'assets/images/service/ceps/engineer-structure.png'
                    )
                }}"
                alt="checking-approch"
                class="w-full max-w-lg h-auto object-contain"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-3xl md:text-4xl font-bold mb-10">
                Why Our Approach Works
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3">
                    <li>Experience-backed insights improve constructibility</li>
                    <li>
                        Faster turnaround with optimized resource allocation
                    </li>
                    <li>
                        Reduced coordination cost between fabricator, engineer,
                        and consultant
                    </li>
                    <li>Clear, concise drawings with practical annotations</li>
                    <li>
                        Dedicated communication channels and responsive project
                        support
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000" >
            <h2 class="text-3xl md:text-4xl font-bold mb-10" >
                Professionalism at <br />
                Every Stage
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3">
                <li>
                    Dedicated project managers for single-point accountability
                </li>
                <li>Weekly updates, milestone tracking, and early warnings</li>
                <li>Secure FTP-based file sharing and revision logs</li>
                <li>
                    Complete documentation support for submission and approvals
                </li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/ceps/discussing.png')
                }}"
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