<!DOCTYPE html>
<html lang="en">
<head>
    @include('commons.headerlinks')
  
</head>
<body>
    @include('commons.header')

<section class=" w-full">
    <div class=" ">
        <img 
            src="{{ asset('assets/images/blogs/construction-worker.png') }}" 
            alt="Construction Workers"
            class="w-full h-80 md:h-120 object-cover brightness-50"
        >
    </div>
</section>

<section class="bg-[var(--color-dark)] text-[var(--color-white)] py-10 px-4 md:px-10">
    <div class="max-w-screen-xl mx-auto relative grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Cols 1–2: Blog Content -->
        <div class="md:col-span-2 space-y-6">
            <h1 class="text-3xl font-bold">Top 5 Steel Detailing Mistakes That Lead to Fabrication Delays</h1>
            <p class="text-gray-400 text-sm">Published on 12/05/2025</p>

            <div class="space-y-5 text-sm text-gray-100 leading-relaxed">
                <h2 class="text-xl font-semibold text-white">What are the most common steel detailing mistakes that lead to fabrication delays?</h2>
                <p>
                    Some common mistakes include poor communication between the design and fabrication teams, inaccurate dimensions, incomplete or unclear details, failing to account for material constraints, and missing or incorrect weld symbols. These errors can cause confusion, rework, and delays during the fabrication process.
                </p>

                <h2 class="text-xl font-semibold text-white">Why do these steel detailing mistakes lead to fabrication delays?</h2>
                <p>
                    These mistakes lead to delays because they create errors in the fabrication process that require additional time to correct. For example, inaccurate dimensions may result in parts that don't fit together, requiring remeasurement or redesign. Similarly, unclear details can cause misinterpretation and wasted effort, further prolonging the project timeline. 
                </p>

                <h2 class="text-xl font-semibold text-white">Where do these steel detailing mistakes typically occur in the process?</h2>
                <p>
                    These mistakes often occur during the transition from design to detailing, where communication gaps can happen. They can also occur during the creation of shop drawings or when details are overlooked during design review phases. Additionally, fabrication delays can stem from the failure to review material constraints and site-specific needs.
                </p>

                <h2 class="text-xl font-semibold text-white">What impact do steel detailing mistakes have on the overall project timeline?</h2>
                <p>
                    Steel detailing mistakes can significantly extend the project timeline as they often require rework, additional inspections, or delays in the procurement of materials. These issues can also affect downstream activities such as assembly, welding, and delivery, causing a ripple effect that disrupts the entire construction schedule.

                </p>
            </div>
        </div>

        <!-- Col 3: Recent Blogs (Dynamic Carousel) -->
        <aside class="space-y-4">
            <h2 class="text-2xl font-semibold">Recent Blogs</h2>
            <div id="recent-blogs" class="space-y-3"></div>
            <div id="pagination" class="flex space-x-2 mt-4"></div>
        </aside>

        <!-- Vertical Divider -->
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