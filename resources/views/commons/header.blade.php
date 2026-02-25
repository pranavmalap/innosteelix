<header>
    <nav class="bg-white shadow-md px-4 py-3">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <!-- Logo -->
            <a href="{{ route('home') }}">
                <img
                    src="{{ asset('assets/images/header/header.png') }}"
                    alt="Logo"
                    class="h-15 w-full"
                />
            </a>

            <!-- Desktop Nav -->
            <div class="hidden md:flex space-x-6 items-center">
                <a
                    href="{{ route('about') }}"
                    class="text-lg font-medium hover:text-[var(--color-primary)]"
                    >About Us</a
                >

                <!-- Services Dropdown -->
                <div
                    class="relative flex items-center gap-1 group"
                    id="services-dropdown"
                >
                    <a
                        href="{{ route('service') }}"
                        class="text-lg font-medium hover:text-[var(--color-primary)]"
                        >Services</a
                    >
                    <button
                        class="text-[var(--color-primary)] cursor-pointer px-2"
                    >
                        <i class="fas fa-chevron-down text-base"></i>
                    </button>
                    <div
                        id="services-menu"
                        class="hidden group-hover:grid absolute left-0 top-full w-100 bg-white shadow-md rounded-md z-20 grid grid-cols-2"
                    >
                        <div>
                            <a
                                href="{{ route('service.ssd') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Structural Steel Detailing</a
                            >
                            <a
                                href="{{ route('service.cs') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Checking Service</a
                            >
                            <a
                                href="{{ route('service.ceps') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Cost-Effective & Professional Solutions
                            </a>
                            <a
                                href="{{ route('service.bim') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Building Information Modeling
                            </a>
                            <a
                                href="{{ route('service.cd') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Connection Design</a
                            >

                            <a
                                href="{{ route('service.se') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Structural Engineering</a
                            >
                        </div>
                        <div>
                            <a
                                href="{{ route('service.aisc-cisc') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >AISC CISC</a
                            >

                            <a
                                href="{{ route('service.es') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Estimation Services</a
                            >

                            <a
                                href="{{ route('service.sm') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                            >
                                Stick Modeling</a
                            >

                            <a
                                href="{{ route('service.mto') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Material Take-Offs
                            </a>

                            <a
                                href="{{ route('service.service-flow') }}"
                                class="block px-4 py-2 text-sm hover:bg-[var(--color-primary)]"
                                >Service Flow</a
                            >
                        </div>
                    </div>
                </div>

                <a
                    href="{{ route('career') }}"
                    class="text-lg font-medium hover:text-[var(--color-primary)]"
                    >Career</a
                >
                <a
                    href="{{ route('projects') }}"
                    class="text-lg font-medium hover:text-[var(--color-primary)]"
                    >Projects</a
                >
                <a
                    href="{{ route('blogs') }}"
                    class="text-lg font-medium hover:text-[var(--color-primary)]"
                    >Blog</a
                >
                <a
                    href="{{ route('contact') }}"
                    class="text-lg font-medium hover:text-[var(--color-primary)]"
                    >Contact Us</a
                >
            </div>

            <!-- Contact Info -->
            <div class="hidden md:flex items-center space-x-4">
                <a
                    href="tel:+919769697434"
                    class="flex items-center space-x-1 cursor-pointer"
                >
                    <img
                        src="{{
                            asset('assets/images/header/india-flag.svg')
                        }}"
                        class="w-5 h-4"
                        alt="India"
                    />
                    <span class="text-lg">+91 97696 97434</span>
                </a>

                <a
                    href="tel:+197696987434"
                    class="flex items-center space-x-1 cursor-pointer"
                >
                    <img
                        src="{{
                            asset('assets/images/header/us-flag.svg')
                        }}"
                        class="w-5 h-4"
                        alt="US"
                    />
                    <span class="text-lg">+1 (976) 9698 7434</span>
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="menu-btn" class="md:hidden text-gray-800 text-xl">
                <i class="fas fa-bars"></i>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="md:hidden hidden mt-4 space-y-2">
            <a href="{{ route('about') }}" class="block text-lg px-2 py-1 font-medium"
                >About Us</a
            >

            <!-- Mobile Services Dropdown -->
            <div class="px-2">
                <div class="flex items-center justify-between">
                    <a
                        href="{{ route('service') }}"
                        class="text-lg font-medium"
                    >
                        Services
                    </a>
                    <button
                        type="button"
                        onclick="toggleMobileServices()"
                        class="text-[var(--color-primary)] ml-2"
                    >
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                </div>

                <div
                    id="mobile-services-dropdown"
                    class="ml-4 mt-1 space-y-2 hidden"
                >
                    <a href="{{route('service.ssd')}}" class="block text-sm">Structural Steel Detailing</a>
                    <a href="{{route('service.cs')}}" class="block text-sm">Checking Service</a>
                    <a href="{{route('service.ceps')}}" class="block text-sm">Cost-Effective & Professional Solutions</a>
                    <a href="{{route('service.bim')}}" class="block text-sm">Building Information Modeling</a>
                    <a href="{{route('service.cd')}}" class="block text-sm">Connection Design</a>
                    <a href="{{route('service.se')}}" class="block text-sm">Structural Engineering</a>
                    <a href="{{route('service.aisc-cisc')}}" class="block text-sm">AISC CISC</a>
                    <a href="{{route('service.es')}}" class="block text-sm">Estimation Services</a>
                    <a href="{{route('service.sm')}}" class="block text-sm">Stick Modeling</a>
                    <a href="{{route('service.mto')}}" class="block text-sm">Material Take-Offs</a>
                    <a href="{{route('service.service-flow')}}" class="block text-sm">Service Flow</a>
                </div>
            </div>
            <a href="{{ route('career') }}" class="block text-lg px-2 py-1 font-medium"
                >Career</a
            >
            <a href="{{ route('projects') }}" class="block text-lg px-2 py-1 font-medium"
                >Projects</a
            >

            <a href="{{ route('blogs') }}" class="block text-lg px-2 py-1 font-medium"
                >Blog</a
            >
            <a href="{{ route('contact') }}" class="block text-lg px-2 py-1 font-medium"
                >Contact Us</a
            >

            <!-- Mobile Contact -->
            <div class="px-2 py-2 border-t">
                <div class="flex items-center space-x-2">
                    <img
                        src="{{
                            asset('assets/images/header/india-flag.svg')
                        }}"
                        class="w-5 h-4"
                        alt="India"
                    />
                    <span class="text-lg">+91 97696 97934</span>
                </div>
                <div class="flex items-center space-x-2 mt-1">
                    <img
                        src="{{
                            asset('assets/images/header/us-flag.svg')
                        }}"
                        class="w-5 h-4"
                        alt="US"
                    />
                    <span class="text-lg">+1 (976) 9698 7434</span>
                </div>
            </div>
        </div>
    </nav>
</header>

