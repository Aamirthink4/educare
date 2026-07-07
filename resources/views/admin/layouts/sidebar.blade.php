<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

```
{{-- Brand --}}
<div class="sidebar-brand">
    <a href="{{ route('admin.dashboard') }}" class="brand-link">
        <img src="{{ asset('adminlte/img/logo.png') }}" alt="Restaurant Logo" class="brand-image opacity-75 shadow">
    </a>
</div>

<div class="sidebar-wrapper">
    <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" data-accordion="false">

            {{-- Dashboard --}}
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                    class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-speedometer"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            {{-- Apply Now --}}
            <li class="nav-item">
                <a href="{{ route('admin.apply-now.index') }}"
                    class="nav-link {{ request()->is('admin/apply-now*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-house"></i>
                    <p>Apply Now Details</p>
                </a>
            </li>

            {{-- Hero Section --}}
            <li class="nav-item">
                <a href="{{ route('admin.hero-section.index') }}"
                    class="nav-link {{ request()->is('admin/hero-section*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-house"></i>
                    <p>Hero Section</p>
                </a>
            </li>

            {{-- Counselling --}}
            <li class="nav-item">
                <a href="{{ route('admin.counselling.index') }}"
                    class="nav-link {{ request()->is('admin/counselling*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-people"></i>
                    <p>Counselling</p>
                </a>
            </li>

            {{-- Study Abroad Countries --}}
            <li class="nav-item">
                <a href="{{ route('admin.study-abroad-countries.index') }}"
                    class="nav-link {{ request()->is('admin/study-abroad-countries*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-globe"></i>
                    <p>Study Abroad Countries</p>
                </a>
            </li>

            {{-- Colleges --}}
            <li class="nav-item">
                <a href="{{ route('admin.colleges.index') }}"
                    class="nav-link {{ request()->is('admin/colleges*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-building"></i>
                    <p>Colleges</p>
                </a>
            </li>


            {{-- Fee Structure --}}
            <li class="nav-item {{ request()->is(
                'admin/mbbs-fee-abroad*',
                'admin/top-universities*',
                'admin/mbbs-comparison*',
                'admin/top-current-fees*',
                'admin/top-university-admission-details*'
            ) ? 'menu-open' : '' }}">

                <a href="#" class="nav-link {{ request()->is(
                    'admin/mbbs-fee-abroad*',
                    'admin/top-universities*',
                    'admin/mbbs-comparison*',
                    'admin/top-current-fees*',
                    'admin/top-university-admission-details*'
                ) ? 'active' : '' }}">

                    <i class="nav-icon bi bi-globe"></i>
                    <p>
                        Fee Structure
                        <i class="right fas fa-angle-down"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">

                    <li class="nav-item">
                        <a href="{{ route('admin.mbbs-fee-abroad.index') }}"
                            class="nav-link {{ request()->is('admin/mbbs-fee-abroad*') ? 'active' : '' }}">
                            <p>MBBS Fee Abroad</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.top-universities.index') }}"
                            class="nav-link {{ request()->is('admin/top-universities*') ? 'active' : '' }}">
                            <p>Top MBBS Universities Abroad Fees</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.mbbs-comparison.index') }}"
                            class="nav-link {{ request()->is('admin/mbbs-comparison*') ? 'active' : '' }}">
                            <p>MBBS Abroad vs India Universities Fees Comparison</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.top-current-fees.index') }}"
                            class="nav-link {{ request()->is('admin/top-current-fees*') ? 'active' : '' }}">
                            <p>Top Universities Fees (Current Year)</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.top-university-admission-details.index') }}"
                            class="nav-link {{ request()->is('admin/top-university-admission-details*') ? 'active' : '' }}">
                            <p>Top Universities Fees Structure & Admission Details</p>
                        </a>
                    </li>

                </ul>
            </li>


            {{-- Abroad Quota --}}
            <li class="nav-item {{ request()->is(
                'admin/nri-quota*',
                'admin/top-abroad-universities*',
                'admin/nri-seat-states*',
                'admin/nri-admission-steps*',
                'admin/nri-eligibilities*',
                'admin/nri-documents*',
                'admin/medipedia-process*',
                'admin/nri-conversion*',
                'admin/nri-services*'
            ) ? 'menu-open' : '' }}">

                <a href="#" class="nav-link {{ request()->is(
                    'admin/nri-quota*',
                    'admin/top-abroad-universities*',
                    'admin/nri-seat-states*',
                    'admin/nri-admission-steps*',
                    'admin/nri-eligibilities*',
                    'admin/nri-documents*',
                    'admin/medipedia-process*',
                    'admin/nri-conversion*',
                    'admin/nri-services*'
                ) ? 'active' : '' }}">

                    <i class="nav-icon bi bi-globe"></i>
                    <p>
                        Abroad Quota
                        <i class="right fas fa-angle-down"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-quota.index') }}" class="nav-link {{ request()->is('admin/nri-quota*') ? 'active' : '' }}">
                            <p>NRI Quota Content</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.top-abroad-universities.index') }}" class="nav-link {{ request()->is('admin/top-abroad-universities*') ? 'active' : '' }}">
                            <p>Top MBBS Universities Abroad</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-seat-states.index') }}" class="nav-link {{ request()->is('admin/nri-seat-states*') ? 'active' : '' }}">
                            <p>NRI Seats State Wise</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-admission-steps.index') }}" class="nav-link {{ request()->is('admin/nri-admission-steps*') ? 'active' : '' }}">
                            <p>NRI Admission Steps</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-eligibilities.index') }}" class="nav-link {{ request()->is('admin/nri-eligibilities*') ? 'active' : '' }}">
                            <p>NRI Eligibility</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-documents.index') }}" class="nav-link {{ request()->is('admin/nri-documents*') ? 'active' : '' }}">
                            <p>NRI Documents</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.medipedia-process.index') }}" class="nav-link {{ request()->is('admin/medipedia-process*') ? 'active' : '' }}">
                            <p>Medipedia Process</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-conversion.index') }}" class="nav-link {{ request()->is('admin/nri-conversion*') ? 'active' : '' }}">
                            <p>NRI Conversion Ratio</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.nri-services.index') }}" class="nav-link {{ request()->is('admin/nri-services*') ? 'active' : '' }}">
                            <p>Comprehensive Services</p>
                        </a>
                    </li>

                </ul>
            </li>


            {{-- MBBS Abroad --}}
            <li class="nav-item {{ request()->is(
                'admin/study-abroad*',
                'admin/mbbs-country-fee*',
                'admin/mbbs-additional-cost*',
                'admin/mbbs-india-abroad*'
            ) ? 'menu-open' : '' }}">

                <a href="#" class="nav-link {{ request()->is(
                    'admin/study-abroad*',
                    'admin/mbbs-country-fee*',
                    'admin/mbbs-additional-cost*',
                    'admin/mbbs-india-abroad*'
                ) ? 'active' : '' }}">

                    <i class="nav-icon bi bi-globe"></i>
                    <p>
                        MBBS Abroad
                        <i class="right fas fa-angle-down"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">

                    <li class="nav-item">
                        <a href="{{ route('admin.study-abroad.index') }}" class="nav-link {{ request()->is('admin/study-abroad*') ? 'active' : '' }}">
                            <p>Study Abroad</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.mbbs-country-fee.index') }}" class="nav-link {{ request()->is('admin/mbbs-country-fee*') ? 'active' : '' }}">
                            <p>Country Fee</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.mbbs-additional-cost.index') }}" class="nav-link {{ request()->is('admin/mbbs-additional-cost*') ? 'active' : '' }}">
                            <p>Additional Cost</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.mbbs-india-abroad.index') }}" class="nav-link {{ request()->is('admin/mbbs-india-abroad*') ? 'active' : '' }}">
                            <p>India vs Abroad</p>
                        </a>
                    </li>

                </ul>
            </li>


            {{-- Services --}}
            <li class="nav-item {{ request()->is('admin/service-menu*','admin/services*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ request()->is('admin/service-menu*','admin/services*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-gear"></i>
                    <p>
                        Services
                        <i class="right fas fa-angle-down"></i>
                    </p>
                </a>

                <ul class="nav nav-treeview">
                    <li class="nav-item">
                        <a href="{{ route('admin.service-menu.index') }}" class="nav-link {{ request()->is('admin/service-menu*') ? 'active' : '' }}">
                            <p>Service Menu</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin.services.index') }}" class="nav-link {{ request()->is('admin/services*') ? 'active' : '' }}">
                            <p>Our Services</p>
                        </a>
                    </li>
                </ul>
            </li>


            {{-- Service Enquiry --}}
            <li class="nav-item">
                <a href="{{ route('admin.service.enquiries.index') }}"
                    class="nav-link {{ request()->is('admin/service-enquiries*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-gear"></i>
                    <p>Service Enquiries</p>
                </a>
            </li>


            {{-- About Us --}}
            <li class="nav-item">
                <a href="{{ route('admin.about-us.index') }}"
                    class="nav-link {{ request()->is('admin/about-us*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-info-circle"></i>
                    <p>About Us</p>
                </a>
            </li>

            {{-- Director Message --}}
            <li class="nav-item">
                <a href="{{ route('admin.director-message.index') }}"
                    class="nav-link {{ request()->is('admin/director-message*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-person-badge"></i>
                    <p>Director Message</p>
                </a>
            </li>

            {{-- Contact Messages --}}
            <li class="nav-item">
                <a href="{{ route('admin.contact-messages.index') }}"
                    class="nav-link {{ request()->is('admin/contact-messages*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-person-workspace"></i>
                    <p>Contact Messages</p>
                </a>
            </li>

            {{-- Blogs --}}
            <li class="nav-item">
                <a href="{{ route('admin.blogs.index') }}"
                    class="nav-link {{ request()->is('admin/blogs*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-journal-text"></i>
                    <p>Blogs</p>
                </a>
            </li>

            {{-- Testimonials --}}
            <li class="nav-item">
                <a href="{{ route('admin.testimonials.index') }}"
                    class="nav-link {{ request()->is('admin/testimonials*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-star-fill"></i>
                    <p>Testimonials</p>
                </a>
            </li>

            {{-- Mission Vision --}}
            <li class="nav-item">
                <a href="{{ route('admin.mission-vision.index') }}"
                    class="nav-link {{ request()->is('admin/mission-vision*') ? 'active' : '' }}">
                    <i class="nav-icon bi bi-bullseye"></i>
                    <p>Mission‑Vision</p>
                </a>
            </li>


        </ul>
    </nav>
</div>
```

</aside>
