<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class="w-full">
    <div class=" ">
        <img
            src="{{ asset('assets/images/service/flow/hero-flow.png') }}"
            alt="Construction Workers"
            class="w-full h-80 md:h-120 object-fill brightness-50"
        />
    </div>
</section>

<section class="py-16 px-4 text-center">
    <div class="max-w-4xl mx-auto">
        <h2 class="md:text-4xl text-2xl font-bold text-[--color-dark] mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            Our Detailing Process – From RFQ to Fabrication-Ready Drawings
        </h2>
        <p class="text-md md:text-lg text-gray-700"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
            At Innosteelix, we follow a structured, quality-driven process that
            ensures smooth execution, timely delivery, and accurate
            documentation for every project. Whether it’s a basic framing job or
            a complex industrial structure, our approach is designed to minimize
            delays, maintain control, and keep your projects on track.
        </p>
    </div>
</section>

<section class="py-20">
    <div class="bg-[var(--color-dark)] text-white py-10 mx-auto">
        <h2
            class="text-[var(--color-primary)] text-center text-3xl font-bold py-2 mb-4"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
        >
            Our Standard Detailing Workflow
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 max-w-7xl mx-auto">
            <!-- Left Column (Image) -->
            <div class="py-3 flex justify-center md:justify-start px-5">
                <div class="relative flex items-center">
                    <!-- ICON -->
                    <img
                        src="{{
                            asset(
                                'assets/images/service/flow/requirement-gathering.png'
                            )
                        }}"
                        alt="requirement-gathering"
                        class="relative"
                         data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    />

                    <!-- Horizontal + Vertical Line (true L-shape) -->
                    <div
                        class="hidden md:block relative w-55 h-1 bg-[var(--color-primary)] ml-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    >
                        <!-- ⬇ Vertical line starts from the END -->
                        <span
                            class="hidden md:block absolute left-full top-0 w-1 h-600 bg-[var(--color-primary)]"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                        ></span>
                    </div>
                </div>
            </div>

            <!-- Right Column (Text) -->
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Requirement Gathering & Scope Review</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>Receive RFQ, drawings, models, and project specs</li>
                    <li>
                        Understand scope, codes, file formats, and deadlines
                    </li>
                    <li>Clarify missing inputs and confirm deliverables</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-white)] text-dark py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <div class="py-3 flex justify-center md:justify-end px-5 z-3">
                <img
                    src="{{
                        asset(
                            'assets/images/service/flow/estimited-time.png'
                        )
                    }}"
                    alt="requirement-gathering"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Estimation & Timeline Proposal</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>Project man-hour estimation</li>
                    <li>
                        Submission of quote with timeline and milestone planning
                    </li>
                    <li>Project kick-off upon client approval</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-dark)] text-white py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <div class="py-3 flex justify-center md:justify-start px-5">
                <div class="relative flex items-center">
                    <!-- ICON -->
                    <img
                        src="{{
                            asset(
                                'assets/images/service/flow/modeling.png'
                            )
                        }}"
                        alt="requirement-gathering"
                        class="relative"
                         data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    />

                    <!-- Horizontal + Vertical Line (true L-shape) -->
                    <div
                        class="hidden md:block relative w-55 h-1 bg-[var(--color-primary)] ml-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    ></div>
                </div>
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Modeling & Drafting Initiation</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>
                        Begin 3D modeling of main members (columns, beams,
                        braces)
                    </li>
                    <li>Develop base layout and framing structure</li>
                    <li>
                        Incorporate anchor bolts, plates, and embedded elements
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-white)] text-dark py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <div class="py-3 flex justify-center md:justify-end px-5">
                <img
                    src="{{
                        asset(
                            'assets/images/service/flow/connection-design.png'
                        )
                    }}"
                    alt="requirement-gathering"
                    class="z-3"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Connection Design & Detailing</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>
                        Create/verify connection details as per load inputs or
                        standard library
                    </li>
                    <li>
                        Draft shop drawings with field annotations and
                        fabricator standards
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-dark)] text-white py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <!-- Left Column (Image) -->
            <div class="py-3 flex justify-center md:justify-start px-5">
                <div class="relative flex items-center">
                    <!-- ICON -->
                    <img
                        src="{{
                            asset('assets/images/service/flow/qc.png')
                        }}"
                        alt="requirement-gathering"
                        class="relative"
                         data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    />

                    <!-- Horizontal + Vertical Line (true L-shape) -->
                    <div
                        class="hidden md:block relative w-55 h-1 bg-[var(--color-primary)] ml-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    ></div>
                </div>
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Internal Checking & QC</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>
                        Run internal checks on geometry, dimensions, BOM, and
                        constructability
                    </li>
                    <li>Peer review by senior checker or lead engineer</li>
                    <li>Corrections and iterations logged</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="bg-[var(--color-white)] text-dark py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <div class="py-3 flex justify-center md:justify-end px-5">
                <img
                    src="{{
                        asset(
                            'assets/images/service/flow/client-review.png'
                        )
                    }}"
                    alt="requirement-gathering"
                    class="z-3"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Client Review & Feedback</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>Submit first lot for client review</li>
                    <li>Receive mark-ups and suggestions</li>
                    <li>Revisions incorporated promptly with change log</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-dark)] text-white py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <!-- Left Column (Image) -->
            <div class="py-3 flex justify-center md:justify-start px-5">
                <div class="relative flex items-center">
                    <!-- ICON -->
                    <img
                        src="{{
                            asset('assets/images/service/flow/ftp.png')
                        }}"
                        alt="requirement-gathering"
                        class="relative"
                         data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000"
                    />

                    <!-- Horizontal + Vertical Line (true L-shape) -->
                    <div
                        class="hidden md:block relative w-55 h-1 bg-[var(--color-primary)] ml-2"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                    ></div>
                </div>
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Final Submission</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>
                        Submit final shop and erection drawings, BOM, CNC files
                        (NC1, KSS, DXF)
                    </li>
                    <li>Label all revisions clearly</li>
                    <li>Upload via secure FTP or client’s shared drive</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="bg-[var(--color-white)] text-dark py-10 mx-auto">
        <div class="grid md:grid-cols-2 max-w-7xl mx-auto">
            <div class="py-3 flex justify-center md:justify-end px-5">
                <img
                    src="{{
                        asset(
                            'assets/images/service/flow/requirement-gathering.png'
                        )
                    }}"
                    alt="requirement-gathering"
                    class="z-3"
                     data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
                />
            </div>
            <div class="py-3 px-6 space-y-4 my-auto"  data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <p class="text-xl">Post-Delivery Support</p>
                <ul class="list-disc list-inside space-y-3 text-lg">
                    <li>Assist with RFI resolutions, consultant comments</li>
                    <li>
                        Provide record drawings and revision control documents
                    </li>
                    <li>Support fabrication or field teams as needed</li>
                </ul>
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>