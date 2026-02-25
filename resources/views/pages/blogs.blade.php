<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
    <title>Blogs</title>
</head>
<body>
    @include('commons.header')

<section class="bg-white text-gray-900">
    <div class="mx-auto flex flex-col md:flex-row items-center gap-8">
        <!-- Image -->
        <div class="md:w-1/2 order-1 md:order-2">
            <img
                src="{{ asset('assets/images/blogs/working-hand.png') }}"
                alt="Innosteelix Team"
                class="w-full h-auto shadow-md object-cover"
                data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1000"
            />
        </div>
        <!-- Text Content -->
        <div class="md:w-1/2 md:pl-16 pl-5 py-6 md:py-14 order-2 md:order-1">
            <h2 class="text-2xl md:text-5xl font-bold" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                Insights on Steel Detailing, Engineering, and Fabrication
            </h2>
            <p class="mt-4 text-gray-700 leading-relaxed text-md" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1000">
                Welcome to the Innosteelix Blog — your source for industry insights, technical tips, and thought leadership in the world of structural steel detailing. Whether you’re a fabricator, engineer, architect, or project coordinator, our blog delivers relevant knowledge that helps you stay sharp, avoid errors, and build better.
            </p>
          
        </div>
    </div>
</section>
<section class="bg-[var(--color-dark)] text-[var(--color-white)] py-10 px-4 md:px-10">
    <div class="max-w-screen-xl mx-auto relative grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Cols 1–2: Static Blog Cards -->
        <div class="md:col-span-2 space-y-6">
            <!-- Blog Card 1 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-md overflow-hidden">
                    <img src="{{ asset('assets/images/blogs/top-5-steel-deatiling.png') }}" alt="Top 5 Steel Detailing Mistakes" class="w-full h-60 object-cover rounded-md" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                </div>
                <div class="flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-semibold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Top 5 Steel Detailing Mistakes That Lead to Fabrication Delays</h3>
                        <p class="text-sm text-gray-300 mt-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Understand the common oversights that cost time and money — and how to prevent them.</p>
                        <a href="{{ route('blog.steel-detailing-mistake') }}" class="text-[var(--color-primary)] text-sm mt-3 inline-block" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Read More…</a>
                    </div>
                    <p class="text-md text-gray-400 mt-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Published on 12/05/2025</p>
                </div>
            </div>

            <!-- Blog Card 2 -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="rounded-md overflow-hidden">
                    <img src="{{ asset('assets/images/blogs/why-connection-design.png') }}" alt="Why Connection Design Should Start Early" class="w-full h-60 object-cover rounded-md" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">
                </div>
                <div class="flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-semibold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Why Connection Design Should Start Early in the Project Lifecycle</h3>
                        <p class="text-sm text-gray-300 mt-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Explore how early connection planning improves buildability and avoids last-minute RFIs.</p>
                        <a href="#" class="text-[var(--color-primary)] text-sm mt-3 inline-block" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Read More…</a>
                    </div>
                    <p class="text-md text-gray-400 mt-2" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Published on 12/05/2025</p>
                </div>
            </div>
        </div>

        <!-- Col 3: Dynamic Blogs + Pagination -->
        <aside class="space-y-4">
            <h2 class="text-4xl font-semibold" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000">Recent Blogs</h2>
            <div id="recent-blogs" class="space-y-3" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"></div>
            <div id="pagination" class="flex space-x-2 mt-4" data-aos="fade-up" data-aos-easing="linear" data-aos-duration="1000"></div>
        </aside>

        <!-- Absolute Vertical Divider -->
        <div class="hidden md:block absolute top-0 bottom-0 left-2/3 w-px bg-white"></div>
    </div>
</section>


<script>
document.addEventListener("DOMContentLoaded", function () {
    const blogs = [
        {
            title: "Tekla Structures vs AutoCAD – Which Is Right for Your Project?",
            date: "12/06/2025",
            text: "We compare two leading platforms for steel detailing from a project productivity perspective.",
            url: "#",
        },
        {
            title: "Understanding AISC & CISC Compliance: What It Means for Your Project",
            date: "12/06/2025",
            text: "Break down the codes and read how compliance impacts fabrication, safety, and inspections.",
            url: "#",
        },
        {
            title: "From Drawings to Data: How BIM Is Reshaping Steel Construction",
            date: "12/06/2025",
            text: "Discover how BIM enhances coordination, reduces clashes, and supports real-time changes.",
            url: "#",
        },
        {
            title: "How Structural Modeling Improves Approval Turnaround",
            date: "12/07/2025",
            text: "Learn how real-time modeling accelerates approval timelines and reduces revisions.",
            url: "#",
        },
        {
            title: "BIM vs CAD: Which One Fits Your Project Workflow?",
            date: "12/08/2025",
            text: "We compare BIM and CAD approaches for modern project coordination.",
            url: "#",
        },
           {
            title: "Understanding AISC & CISC Compliance: What It Means for Your Project",
            date: "12/06/2025",
            text: "Break down the codes and read how compliance impacts fabrication, safety, and inspections.",
            url: "#",
        },
        {
            title: "From Drawings to Data: How BIM Is Reshaping Steel Construction",
            date: "12/06/2025",
            text: "Discover how BIM enhances coordination, reduces clashes, and supports real-time changes.",
            url: "#",
        },
        {
            title: "How Structural Modeling Improves Approval Turnaround",
            date: "12/07/2025",
            text: "Learn how real-time modeling accelerates approval timelines and reduces revisions.",
            url: "#",
        },
           {
            title: "Understanding AISC & CISC Compliance: What It Means for Your Project",
            date: "12/06/2025",
            text: "Break down the codes and read how compliance impacts fabrication, safety, and inspections.",
            url: "#",
        },
        {
            title: "From Drawings to Data: How BIM Is Reshaping Steel Construction",
            date: "12/06/2025",
            text: "Discover how BIM enhances coordination, reduces clashes, and supports real-time changes.",
            url: "#",
        },
        {
            title: "How Structural Modeling Improves Approval Turnaround",
            date: "12/07/2025",
            text: "Learn how real-time modeling accelerates approval timelines and reduces revisions.",
            url: "#",
        }
    ];

    let currentPage = 1;
    const itemsPerPage = 3;

    const recentCol = document.getElementById("recent-blogs");
    const pagination = document.getElementById("pagination");

    function renderPage(page) {
        const start = (page - 1) * itemsPerPage;
        const visibleBlogs = blogs.slice(start, start + itemsPerPage);

        recentCol.innerHTML = visibleBlogs.map((blog, index) => {
            const bg = (index % 2 === 0) ? "var(--color-primary)" : "var(--color-white)";
            const color = (index % 2 === 0) ? "var(--color-dark)" : "var(--color-black)";
            const linkColor = (index % 2 === 0) ? "var(--color-black)" : "var(--color-primary)";

            return `
                <div class="p-4 rounded-md" style="background:${bg}; color:${color};">
                    <h4 class="font-semibold">${blog.title}</h4>
                    <p class="text-sm mt-1">${blog.text}</p>
                    <a href="${blog.url}" class="font-medium inline-block mt-2 text-sm" style="color:${linkColor};">Read More…</a>
                </div>
            `;
        }).join("");

        renderPagination();
    }

    function renderPagination() {
        const totalPages = Math.ceil(blogs.length / itemsPerPage);
        pagination.innerHTML = "";

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement("button");
            btn.textContent = i;
            btn.className = `px-3 py-1 border rounded`;
            btn.setAttribute("style", i === currentPage
                ? "background: var(--color-primary); color: var(--color-black);"
                : "background: #4B5563; color: white;");
            btn.onclick = () => {
                currentPage = i;
                renderPage(currentPage);
            };
            pagination.appendChild(btn);
        }
    }

    renderPage(currentPage);
});
</script>

   @include('commons.footer')
</body>
</html>