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
                asset('assets/images/service/mto/material-take-off.png')
            }}"
            alt="workers working"
            class="w-full h-full object-cover"
        />
    </div>

    <!-- Text Content -->
    <div class="bg-white text-center px-6 py-12">
        <h2 class="text-2xl md:text-4xl font-bold mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Material Take-Off Services – Accurate <br />
            Quantities for Smarter Procurement
        </h2>
        <p class="text-gray-700 text-sm md:text-lg max-w-4xl mx-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, our Material Take-Off (MTO) services provide precise
            steel quantity breakdowns to support fabrication, procurement, and
            cost planning. Whether extracted manually from drawings or directly
            from Tekla models, our take-offs help avoid overordering, reduce
            wastage, and align project budgets with actual material needs.
        </p>
    </div>
</section>

<section class="py-14 px-3 my-5 bg-[var(--color-dark)] text-white">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="space-y-3 order-2 md:order-1">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                What’s Included in Our <br />
                MTO Services
            </h2>
            <div class="text-sm md:text-lg space-y-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <ul class="list-disc list-inside font-semibold">
                    <li>Beam, Column, and Bracing Quantities</li>
                </ul>
                <p>
                    Profiles, lengths, weights, and cut dimensions for all
                    primary members.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Plates, Base Plates, and Gussets</li>
                </ul>
                <p>
                    Thickness, area, and count of all connection and support
                    plates
                </p>
                <ul class="list-disc list-inside font-semibold">
                    <li>Stairs, Handrails, Ladders & Gratings</li>
                </ul>
                <p>
                    Member-by-member quantities for architectural miscellaneous
                    steel.
                </p>

                <ul class="list-disc list-inside font-semibold">
                    <li>Bolt List / Fastener Take-Off</li>
                </ul>
                <p>
                    Shop & field bolts with diameter, type, and quantities per
                    drawing.
                </p>
            </div>
        </div>
        <div class="flex justify-center order-1 md:order-2">
            <img
                src=" {{
                    asset('assets/images/service/mto/mto-services.png')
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
                    asset('assets/images/service/mto/data-format.png')
                }}"
                alt="Tools"
                class="w-full h-auto object-contain"
                 data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <div class="space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Data Formats We Provide
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>Structured Excel file (sortable, filterable)</li>
                    <li>MTO summary sheet by steel type or floor/zone</li>
                    <li>PDF or CSV versions on request</li>
                    <li>Color-coded BOM sheets for visual validation</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="py-14 my-5 bg-[var(--color-dark)] text-white px-3">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2">
        <div class="order-2 md:order-1 space-y-3">
            <h2 class="text-3xl md:text-4xl font-bold mb-10"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why Accurate MTOs Matter
            </h2>
            <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Supports procurement with clarity</li>
                <li>Reduces excess inventory and steel scrap</li>
                <li>Aids cost control and vendor comparison</li>
                <li>Essential for project budgeting and material scheduling</li>
                <li>Aligns early planning with actual detailing outcomes</li>
            </ul>
        </div>
        <div class="order-1 md:order-2 flex justify-center">
            <img
                src="{{
                    asset('assets/images/service/mto/accurate-mto.png')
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
                Why Choose Innosteelix
            </h2>
            <div class="text-sm md:text-lg">
                <ul class="list-disc list-inside text-sm md:text-lg space-y-3"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                    <li>
                        Take-offs based on real detailing logic, not assumptions
                    </li>
                    <li>
                        Extracted from shop drawings or Tekla model — your
                        choice
                    </li>
                    <li>
                        Multiple format outputs to suit ERP or procurement
                        systems
                    </li>
                    <li>
                        Part of our integrated detailing + estimation workflow
                        (if needed)
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>