<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Career</title>
</head>
<body>
    @include('commons.header')

<section class="bg-white text-gray-900">
    <div class="mx-auto flex flex-col md:flex-row items-center gap-8">
        <!-- Image -->
        <div class="md:w-1/2 order-1 md:order-2" >
            <img
                src="{{ asset('assets/images/career/team-cheer.png') }}"
                alt="Innosteelix Team"
                class="w-full h-auto shadow-md object-cover"
                data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <!-- Text Content -->
        <div class="md:w-1/2 md:pl-16 pl-5 py-6 md:py-14 order-2 md:order-1" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
            <h2 class="text-2xl md:text-5xl font-bold">
                Careers at
                <span class="text-[var(--color-primary)]">Innosteelix</span>
                –<br />
                <span class="text-[var(--color-dark)]"
                    >Build with Us. Grow with Us.</span
                >
            </h2>
            <p class="mt-4 text-gray-700 leading-relaxed text-md">
                At Innosteelix, we believe our people are the foundation of our
                precision. If you're passionate about structural steel, value
                detailing accuracy, and want to work in a quality-first,
                globally focused company — you're in the right place.
            </p>
            <p class="mt-4 text-gray-700 leading-relaxed">
                We’re always looking for motivated professionals who are ready
                to push boundaries and help shape structures the world can rely
                on.
            </p>
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-white px-6 py-12">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-8">
        <!-- Left Image -->
        <div class="md:w-1/2">
            <img
                src="{{
                    asset('assets/images/career/join-our-team.png')
                }}"
                alt="Interview Scene"
                class="w-full h-auto rounded-xl shadow-md object-cover"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Right Text Content -->
        <div class="md:w-1/2">
            <h2 class="md:text-5xl sm:text-3xl font-semibold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Join Our Team
            </h2>
            <p class="text-gray-300 leading-relaxed mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                We’re always on the lookout for curious, passionate, and driven
                people who want to make an impact in the world and transform
                industry. Whether you are an innovative graduate or a proven
                technical leader ready to lead a strong team, we welcome
                individuals who value integrity, collaboration, and continuous
                learning.
            </p>
            <a
                href="{{ route('career') }}"
                class="inline-block bg-[var(--color-primary)] text-black font-semibold px-6 py-3 rounded-md shadow hover:bg-yellow-400 transition"
            >
                View All
            </a>
        </div>
    </div>
</section>

<section class="bg-white px-6 py-12">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center gap-8">
        <!-- Left: Text Content -->
        <div class="md:w-1/2">
            <h2 class="text-2xl md:text-5xl font-bold mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Why
                <span class="text-[var(--color-primary)]">Innosteelix</span>?
            </h2>
            <ul class="list-disc pl-5 space-y-3 text-gray-700" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>Work on global projects following AISC & CISC standards</li>
                <li>
                    Exposure to advanced detailing software like Tekla
                    Structures
                </li>
                <li>Clear growth paths and skill-building support</li>
                <li>
                    Flexible work culture and secure FTP/cloud-based
                    collaboration
                </li>
                <li>Competitive compensation and performance-based rewards</li>
            </ul>
        </div>

        <!-- Right: Image -->
        <div class="md:w-1/2">
            <img
                src="{{
                    asset('assets/images/career/why-inosteelx.png')
                }}"
                alt="Innosteelix Office"
                class="w-full h-auto rounded-md shadow-md object-cover"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
    </div>
</section>

<section class="bg-[var(--color-dark)] text-white px-6 py-12">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row gap-8">
        <!-- Left Side: Static Content -->
        <div class="md:w-1/3">
            <h2 class="text-2xl sm:text-3xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Our Current Openings
            </h2>
            <p class="text-xl text-gray-300 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <i
                    class="fa-solid fa-envelope text-[var(--color-primary)] mr-2"
                ></i>
                Don’t see a role that fits? Send us your resume at
                <a
                    href="mailto:careers@innosteelix.com"
                    class="text-[var(--color-primary)] underline"
                >
                    careers@innosteelix.com
                </a>
                – we’re always open to talent.
            </p>

            <!-- <div class="w-20 h-2 bg-[var(--color-primary)] rounded-full"></div> -->
        </div>

        <!-- Right Side: Carousel -->
        <div class="md:w-2/3 relative">
            <!-- Cards Container -->
            <div class="overflow-hidden">
                <div
                    class="flex space-x-4 transition-all duration-500 h-80"
                    id="career-carousel"
                >
                    @foreach ([ ['title' => 'Tekla Modeler (2–5 Years Exp.)',
                    'desc' => 'Experience in 3D modeling of steel
                    structures...'], ['title' => 'Steel Detailer (Fresher or 1+
                    Year Exp.)', 'desc' => 'Ability to read structural
                    drawings...'], ['title' => 'Checker – Steel Detailing (4+
                    Years Exp.)', 'desc' => 'Hands-on experience in checking
                    steel models...'], ['title' => 'Project Coordinator / Client
                    Liaison', 'desc' => 'Manage communication and
                    documentation...'], ['title' => 'Tekla Modeler (2–5 Years
                    Exp.)', 'desc' => 'Experience in 3D modeling of steel
                    structures...'], ['title' => 'Steel Detailer (Fresher or 1+
                    Year Exp.)', 'desc' => 'Ability to read structural
                    drawings...'], ] as $index => $job)
                    <div
                        class="min-w-[250px] max-w-[250px] flex-shrink-0 p-4 rounded-lg shadow flex flex-col justify-around items-center text-center 
                            {{
                            $index % 2 === 0
                                ? 'bg-[var(--color-primary)] text-black'
                                : 'bg-white text-black'
                        }}"
                    >
                        <h3 class="font-bold text-xl mb-2">{{ $job["title"] }}</h3>
                        <p class="text-md text-gray-700 mb-4">
                            {{ $job["desc"] }}
                        </p>
                        <a
                            href="#"
                            class="text-md font-semibold text-[var(--color-dark)] underline"
                            >Apply Now!</a
                        >
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Controls -->
            <div class="flex justify-between mt-4">
                <button
                    class="text-black bg-[var(--color-primary)] px-4 py-2 rounded shadow"
                    id="career-carousel-prev"
                >
                    ‹ Prev
                </button>
                <button
                    class="text-black bg-[var(--color-primary)] px-4 py-2 rounded shadow"
                    id="career-carousel-next"
                >
                    Next ›
                </button>
            </div>
        </div>
    </div>
</section>

<section class="bg-white pl-3 py-12 text-gray-900">
    <div
        class="w-full flex flex-col md:flex-row items-center md:items-start gap-8"
    >
        <!-- Left Image -->
        <div class="w-full md:w-1/2">
            <img
                src="{{
                    asset('assets/images/career/life-at-innosteelix.png')
                }}"
                alt="Life at Innosteelix"
                class="w-100% h-auto rounded-xl shadow object-cover mx-auto"
                data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>

        <!-- Right Text -->
        <div class="w-full md:w-1/2 my-auto">
            <h2 class="text-2xl md:text-4xl font-bold mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                Life at
                <span class="text-[var(--color-primary)]">Innosteelix</span>
            </h2>

            <p class="text-gray-700 mb-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                We blend structure and flexibility — much like the steel frames
                we help bring to life.
            </p>

            <ul class="list-disc pl-5 space-y-2 text-gray-800 mb-6" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                <li>
                    <strong>Supportive</strong> team culture with a focus on
                    mentoring
                </li>
                <li>
                    Work-from-office and hybrid models available
                    (project-dependent)
                </li>
                <li>
                    Clear communication channels and organized delivery process
                </li>
                <li>Celebrate wins, share knowledge, and grow together</li>
            </ul>

            <!-- Right-aligned Quote Block -->
            <div
                class="w-full ml-auto bg-[var(--color-primary)] text-[var(--color-dark)] font-semibold text-sm p-4 rounded-l-lg shadow" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
            >
                “You’re not just another resource here. At
                <span class="font-bold">Innosteelix</span>, you’re part of every
                structure we help shape.”
            </div>
        </div>
    </div>
</section>

   @include('commons.footer')
</body>
</html>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('career-carousel');
    const prevBtn = document.getElementById('career-carousel-prev');
    const nextBtn = document.getElementById('career-carousel-next');
    let scrollX = 0;
    const cardWidth = 270; // 250px card + 20px gap
    const maxScroll = () => carousel.scrollWidth - carousel.clientWidth;

    prevBtn.addEventListener('click', function () {
        scrollX = Math.max(scrollX - cardWidth, 0);
        carousel.style.transform = `translateX(-${scrollX}px)`;
    });
    nextBtn.addEventListener('click', function () {
        scrollX = Math.min(scrollX + cardWidth, maxScroll());
        carousel.style.transform = `translateX(-${scrollX}px)`;
    });
});
</script>