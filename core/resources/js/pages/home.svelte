<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { str_limit } from '@/js/stores/helpers.js';
    import slugify from 'slugify';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: service_categories = $page.props.service_categories;
    $: blogs = $page.props.blogs;


    onMount(() => {
        "use strict";
        jq('.domain-form').on('submit', function(e) {
            e.preventDefault();
            var domain = jq(this).find('input[name=domain]').val();
            window.location.href = route('register.domain') + "?domain=" + domain;
        })
    })
</script>

<svelte:head>
    <title>{ page_title }</title>
</svelte:head>

<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC]">
        <div class="py-[60px]">
            <div class="mb-[15px] lg:mb-0">
                <div class="max-w-[85rem] mx-auto md:py-6 px-6 sm:px-6 md:px-15 lg:px-20">
                    <div class="grid md:grid-cols-2 gap-10 md:items-center">

                        <div class="">
                            <h1 class="text-5xl lg:text-6xl text-white tracking-wider font-bold mb-6">
                                Powering your <br class="hidden md:block" />
                                <span class="text-indigdo-500">Online</span> Presence
                            </h1>
                            <p class="text-lg md:text-xl text-gray-300 mb-8">
                                We collaborate with people, teams, and businesses to develop design systems, strategies, and processes to better creative work everyday.
                            </p>
                            <div class="flex gap-2">
                                <a href="{ route('user.register') }" use:inertia={{ prefetch: true }} class="bg-white hover:bg-white/80 border border-white text-[#4855DC] font-medium py-2 px-4 rounded-md">
                                    Get Started
                                </a>
                                <a href="#" class="bg-transparent hover:bg-white border border-white text-white hover:text-[#4855DC] font-medium py-2 px-4 rounded-md">
                                    Learn More
                                </a>
                                
                            </div>
                        </div>

                        <div class="">
                            <img src="assets/images/frontend/hero.webp" alt="Hero Image" class="" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class=" bg-white">
        <div class="max-w-[85rem] mx-auto py-16 px-6 sm:px-6 md:py-24 md:px-15 lg:px-20">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 items-center gap-12">
                <div class="text-center">
                    <div class="flex justify-center items-center size-12 bg-[#4855DC]/5 border border-[#4855DC]/10 text-[#4855DC] hover:bg-[#4855DC] hover:text-white rounded-full mx-auto">
                        <svg class="shrink-0 size-5 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M17 10.8045C17 10.4588 17 10.286 17.052 10.132C17.2032 9.68444 17.6018 9.51076 18.0011 9.32888C18.45 9.12442 18.6744 9.02219 18.8968 9.0042C19.1493 8.98378 19.4022 9.03818 19.618 9.15929C19.9041 9.31984 20.1036 9.62493 20.3079 9.87302C21.2513 11.0188 21.7229 11.5918 21.8955 12.2236C22.0348 12.7334 22.0348 13.2666 21.8955 13.7764C21.6438 14.6979 20.8485 15.4704 20.2598 16.1854C19.9587 16.5511 19.8081 16.734 19.618 16.8407C19.4022 16.9618 19.1493 17.0162 18.8968 16.9958C18.6744 16.9778 18.45 16.8756 18.0011 16.6711C17.6018 16.4892 17.2032 16.3156 17.052 15.868C17 15.714 17 15.5412 17 15.1955V10.8045Z" />
                            <path d="M7 10.8046C7 10.3694 6.98778 9.97821 6.63591 9.6722C6.50793 9.5609 6.33825 9.48361 5.99891 9.32905C5.55001 9.12458 5.32556 9.02235 5.10316 9.00436C4.43591 8.9504 4.07692 9.40581 3.69213 9.87318C2.74875 11.019 2.27706 11.5919 2.10446 12.2237C1.96518 12.7336 1.96518 13.2668 2.10446 13.7766C2.3562 14.6981 3.15152 15.4705 3.74021 16.1856C4.11129 16.6363 4.46577 17.0475 5.10316 16.996C5.32556 16.978 5.55001 16.8757 5.99891 16.6713C6.33825 16.5167 6.50793 16.4394 6.63591 16.3281C6.98778 16.0221 7 15.631 7 15.1957V10.8046Z" />
                            <path d="M5 9C5 5.68629 8.13401 3 12 3C15.866 3 19 5.68629 19 9"  stroke-linecap="square" stroke-linejoin="round" />
                            <path d="M19 17V17.8C19 19.5673 17.2091 21 15 21H13" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="mt-3">
                        <h3 class="text-lg font-semibold text-gray-700">Reliable Support</h3>
                        <p class="mt-1 text-slate-400">24/7 customer support via chat, email to quickly resolve issues.</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="flex justify-center items-center size-12 bg-[#4855DC]/5 border border-[#4855DC]/10 text-[#4855DC] hover:bg-[#4855DC] hover:text-white rounded-full mx-auto">
                        <svg class="shrink-0 size-5 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M18.7088 3.49534C16.8165 2.55382 14.5009 2 12 2C9.4991 2 7.1835 2.55382 5.29116 3.49534C4.36318 3.95706 3.89919 4.18792 3.4496 4.91378C3 5.63965 3 6.34248 3 7.74814V11.2371C3 16.9205 7.54236 20.0804 10.173 21.4338C10.9067 21.8113 11.2735 22 12 22C12.7265 22 13.0933 21.8113 13.8269 21.4338C16.4576 20.0804 21 16.9205 21 11.2371L21 7.74814C21 6.34249 21 5.63966 20.5504 4.91378C20.1008 4.18791 19.6368 3.95706 18.7088 3.49534Z" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="mt-3">
                        <h3 class="text-lg font-semibold text-gray-700">Strong Security</h3>
                        <p class="mt-1 text-slate-400">SSL support, malware protection and regular backups to keep data safe.</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="flex justify-center items-center size-12 bg-[#4855DC]/5 border border-[#4855DC]/10 text-[#4855DC] hover:bg-[#4855DC] hover:text-white rounded-full mx-auto">
                        <svg class="shrink-0 size-5 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M15 2H10" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M4 13.5C4 8.80558 7.80558 5 12.5 5C14.8472 5 16.9722 5.95139 18.5104 7.48959M18.5104 7.48959C20.0486 9.02779 21 11.1528 21 13.5C21 18.1944 17.1944 22 12.5 22H3M18.5104 7.48959L20 6" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M8 19H3" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M6 16H3" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M12.5 13.5L16 10" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </div>
                    <div class="mt-3">
                        <h3 class="text-lg font-semibold text-gray-700">High Performance & Uptime</h3>
                        <p class="mt-1 text-slate-400">Fast speeds and at least 99.9% uptime so your site stays online.</p>
                    </div>
                </div>

                <div class="text-center">
                    <div class="flex justify-center items-center size-12 bg-[#4855DC]/5 border border-[#4855DC]/10 text-[#4855DC] hover:bg-[#4855DC] hover:text-white rounded-full mx-auto">
                        <svg class="shrink-0 size-5 stroke-current" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="10" height="14" x="3" y="8" rx="2"/><path d="M5 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2h-2.4"/><path d="M8 18h.01"/></svg>
                    </div>
                    <div class="mt-3">
                        <h3 class="text-lg font-semibold text-gray-700">Scalability</h3>
                        <p class="mt-1 text-slate-400">Flexible plans with enough bandwidth, storage and easy upgrades</p>
                    </div>
                </div>
            </div>
        </div>
    </section> 


    <section class="relative md:py-24 py-24 bg-gradient-to-r from-[#2B3EB8] to-[#4855DC]">
        <div class="container relative">
            <div class="grid grid-cols-1 text-center">
                <h3 class="mb-4 md:text-3xl md:leading-normal text-2xl leading-normal font-semibold text-white">Register Your Domain</h3>
                <p class="max-w-xl mx-auto text-white/70">Your domain name is your online business’ most valuable asset. After all, it’s much more than just your web address.</p>

                <!-- Centered Form Section -->
                <div class="mt-8 flex justify-center">
                    <div class="w-full max-w-2xl bg-gray-100 border-0 shadow-sm rounded-lg p-6">
                        <div class="subcribe-form mt-5 mb-5">
                            <form class="relative max-w-md mx-auto domain-form">
                                <div class="relative">
                                    <input type="text" name="domain" class="py-4 pe-40 border border-gray-100 w-full h-[50px] outline-none text-slate-900 rounded-md bg-white shadow-sm " placeholder="domain.com" required>
                                </div>
                                <button type="submit" class="py-2 px-5 inline-block font-semibold tracking-wide align-middle duration-500 text-base text-center absolute top-[2px] end-[3px] h-[46px] bg-[#4855DC] hover:bg-[#4855DC]/80 text-white rounded-md">Search</button>
                            </form><!--end form-->
                        </div>
                    </div>
                </div><!--end centered form-->

                <p class="max-w-xl mt-8 mx-auto text-white/70">Register a domain to secure your dream website.</p>
            </div><!--end grid-->
        </div><!--end container-->
    </section>


    <div class="bg-white">
        <div class="max-w-[85rem] mx-auto py-12 md:py-16 px-6 sm:px-6 md:px-16 lg:px-20">
            <div class="py-8 text-center">
                <h3 class="mb-4 text-2xl md:text-3xl font-semibold">{ t('Browse Our Services') }</h3>
                <p class="max-w-xl mx-auto text-slate-400">Select the perfect package for your business that can provide everything you need to generate awareness, drive traffic, connect.</p>
            </div>

            <div class="grid sm:grid-cols-2 md:grid-cols-3 items-center gap-6">
                {#each service_categories as category}
                    <div>
                        <div class="group relative cursor-pointer overflow-hidden bg-gray-100 p-6 shadow-xs ring-1 ring-gray-900/5 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl rounded-2xl">
                            <span class="absolute left-6 top-6 z-0 size-12 rounded-full bg-[#4855DC]/95 transition-all duration-300 group-hover:scale-[20]"></span>

                            <div class="relative z-10">
                                <span class="grid size-12 place-items-center rounded-full bg-[#4855DC] group-hover:border-[1.5px] border-white transition-all duration-300">
                                    <svg class="size-7 transition-all stroke-white stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                        <path d="M18.5 3H5.5C5.03534 3 4.80302 3 4.60982 3.03843C3.81644 3.19624 3.19624 3.81644 3.03843 4.60982C3 4.80302 3 5.03534 3 5.5C3 5.96466 3 6.19698 3.03843 6.39018C3.19624 7.18356 3.81644 7.80376 4.60982 7.96157C4.80302 8 5.03534 8 5.5 8H18.5C18.9647 8 19.197 8 19.3902 7.96157C20.1836 7.80376 20.8038 7.18356 20.9616 6.39018C21 6.19698 21 5.96466 21 5.5C21 5.03534 21 4.80302 20.9616 4.60982C20.8038 3.81644 20.1836 3.19624 19.3902 3.03843C19.197 3 18.9647 3 18.5 3Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M18.5 11H5.5C5.03534 11 4.80302 11 4.60982 11.0384C3.81644 11.1962 3.19624 11.8164 3.03843 12.6098C3 12.803 3 13.0353 3 13.5C3 13.9647 3 14.197 3.03843 14.3902C3.19624 15.1836 3.81644 15.8038 4.60982 15.9616C4.80302 16 5.03534 16 5.5 16H18.5C18.9647 16 19.197 16 19.3902 15.9616C20.1836 15.8038 20.8038 15.1836 20.9616 14.3902C21 14.197 21 13.9647 21 13.5C21 13.0353 21 12.803 20.9616 12.6098C20.8038 11.8164 20.1836 11.1962 19.3902 11.0384C19.197 11 18.9647 11 18.5 11Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M12 19V21M5 21H19" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M6 13.5H6.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M6 5.5H6.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M9 13.5H9.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M9 5.5H9.01" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>

                                <div class="space-y-2.5 pt-4 text-base text-slate-400 transition-all duration-300 group-hover:text-white/90">
                                    <h3 class="text-lg font-semibold text-gray-700 group-hover:text-white/90">{ category.name }</h3>
                                    <p>{ str_limit(category.short_description, 150) }</p>
                                </div>

                                <div class="pt-2 text-base font-semibold">
                                    <p>
                                    <a href="{ route('service.category', category.slug) }" use:inertia={{ prefetch: true }} class="inline-flex items-center text-[#4855DC] text-sm transition-colors duration-300 group-hover:text-white">
                                        { t('Browse Products') }
                                        <span class="inline-block transform transition-transform duration-300 group-hover:translate-x-2 ml-1">&rarr;</span>
                                    </a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                {/each}
            </div>
        </div>
    </div>


    <div class="px-4 py-10 sm:px-6 lg:px-8 lg:py-14 mx-auto">

        <div class="w-2/3 sm:w-1/2 lg:w-1/3 mx-auto text-center mb-6">
            <h2 class="text-gray-600">Trusted by Open Source, enterprise, and more than 99,000 of you</h2>
        </div>


        <div class="flex justify-center gap-x-6 sm:gap-x-12 lg:gap-x-24">
            <svg class="py-3 lg:py-5 w-16 h-auto md:w-20 lg:w-24 mx-auto sm:mx-0 text-gray-500" enable-background="new 0 0 2499 614" viewBox="0 0 2499 614" xmlns="http://www.w3.org/2000/svg"><path d="m431.7 0h-235.5v317.8h317.8v-235.5c0-45.6-36.7-82.3-82.3-82.3zm-308.9 0h-40.5c-45.6 0-82.3 36.7-82.3 82.3v40.5h122.8zm-122.8 196.2h122.8v122.8h-122.8zm392.5 317.8h40.5c45.6 0 82.3-36.7 82.3-82.3v-39.2h-122.8zm-196.3-121.5h122.8v122.8h-122.8zm-196.2 0v40.5c0 45.6 36.7 82.3 82.3 82.3h40.5v-122.8zm828-359.6h-48.1v449.4h254.5v-43h-206.4zm360.8 119c-93.7 0-159.5 69.6-159.5 169.6v11.5c1.3 43 20.3 83.6 51.9 113.9 30.4 27.9 69.6 44.3 111.4 44.3h6.3c44.3 0 86.1-16.5 119-44.3l1.3-1.3-21.5-35.4-2.5 1.3c-26.6 24.1-59.5 38-94.9 38-58.2 0-117.7-38-121.5-122.8h243.1v-2.5s1.3-15.2 1.3-22.8c-.3-91.2-53.4-149.5-134.4-149.5zm-108.9 134.2c10.1-57 51.9-93.7 106.3-93.7 40.5 0 84.8 24.1 88.6 93.7zm521.6-96.2v16.5c-20.3-34.2-58.2-55.7-97.5-55.7h-3.8c-86.1 0-145.6 68.4-145.6 168.4 0 101.3 57 169.6 141.8 169.6 67.1 0 97.5-40.5 107.6-58.2v49.4h45.6v-447h-46.8v157zm-98.8 257c-59.5 0-98.7-50.6-98.7-126.6 0-73.4 41.8-125.3 100-125.3 49.4 0 98.7 39.2 98.7 125.3 0 93.7-51.9 126.6-100 126.6zm424.1-250.7v2.5c-8.9-15.2-36.7-48.1-103.8-48.1-84.8 0-140.5 64.6-140.5 163.3s58.2 165.8 144.3 165.8c46.8 0 78.5-16.5 100-50.6v44.3c0 62-39.2 97.5-108.9 97.5-29.1 0-59.5-7.6-86.1-21.5l-2.5-1.3-17.7 39.2 2.5 1.3c32.9 16.5 69.6 25.3 105.1 25.3 74.7 0 154.4-38 154.4-143.1v-311.3h-46.8zm-93.7 241.8c-62 0-102.5-48.1-102.5-122.8 0-76 35.4-119 96.2-119 67.1 0 98.7 39.2 98.7 119 1.3 78.5-31.6 122.8-92.4 122.8zm331.7-286.1c-93.7 0-158.2 69.6-158.2 168.4v11.4c1.3 43 20.3 83.6 51.9 113.9 30.4 27.9 69.6 44.3 111.4 44.3h6.3c44.3 0 86.1-16.5 119-44.3l1.3-1.3-22.8-35.4-2.5 1.3c-26.6 24.1-59.5 38-94.9 38-58.2 0-117.7-38-121.5-122.8h244.2v-2.5s1.3-15.2 1.3-22.8c0-89.9-53.2-148.2-135.5-148.2zm-107.6 134.2c10.1-57 51.9-93.7 106.3-93.7 40.5 0 84.8 24.1 88.6 93.7zm440.6-127.9c-6.3-1.3-11.4-1.3-17.7-2.5-44.3 0-81 27.9-100 74.7v-72.2h-46.8l1.3 320.3v2.5h48.1v-135.4c0-20.3 2.5-41.8 8.9-60.8 15.2-49.4 49.4-81 89.9-81 5.1 0 10.1 0 15.2 1.3h2.5v-46.8z" fill="currentColor"/></svg>

            <svg class="py-3 lg:py-5 w-16 h-auto md:w-20 lg:w-24 mx-auto sm:mx-0 text-gray-500" xmlns="http://www.w3.org/2000/svg" viewBox="-4.126838974812941 0.900767442746961 939.436838974813 230.18142889845947" width="2500" height="607"><path d="M667.21 90.58c-13.76 0-23.58 4.7-28.4 13.6l-2.59 4.82V92.9h-22.39v97.86h23.55v-58.22c0-13.91 7.56-21.89 20.73-21.89 12.56 0 19.76 7.77 19.76 21.31v58.8h23.56v-63c0-23.3-12.79-37.18-34.22-37.18zm-114.21 0c-27.79 0-45 17.34-45 45.25v13.74c0 26.84 17.41 43.51 45.44 43.51 18.75 0 31.89-6.87 40.16-21l-14.6-8.4c-6.11 8.15-15.87 13.2-25.55 13.2-14.19 0-22.66-8.76-22.66-23.44v-3.89h65.73v-16.23c0-26-17.07-42.74-43.5-42.74zm22.09 43.15h-44.38v-2.35c0-16.11 7.91-25 22.27-25 13.83 0 22.09 8.76 22.09 23.44zm360.22-56.94V58.07h-81.46v18.72h28.56V172h-28.56v18.72h81.46V172h-28.57V76.79zM317.65 55.37c-36.38 0-59 22.67-59 59.18v19.74c0 36.5 22.61 59.18 59 59.18s59-22.68 59-59.18v-19.74c-.01-36.55-22.65-59.18-59-59.18zm34.66 80.27c0 24.24-12.63 38.14-34.66 38.14S283 159.88 283 135.64v-22.45c0-24.24 12.64-38.14 34.66-38.14s34.66 13.9 34.66 38.14zm98.31-45.06c-12.36 0-23.06 5.12-28.64 13.69l-2.53 3.9V92.9h-22.4v131.53h23.56v-47.64l2.52 3.74c5.3 7.86 15.65 12.55 27.69 12.55 20.31 0 40.8-13.27 40.8-42.93v-16.64c0-21.37-12.63-42.93-41-42.93zM468.06 149c0 15.77-9.2 25.57-24 25.57-13.8 0-23.43-10.36-23.43-25.18v-14.72c0-15 9.71-25.56 23.63-25.56 14.69 0 23.82 9.79 23.82 25.56zm298.47-90.92L719 190.76h23.93l9.1-28.44h54.64l.09.28 9 28.16h23.92L792.07 58.07zm-8.66 85.53l21.44-67.08 21.22 67.08zM212.59 95.12a57.27 57.27 0 0 0-4.92-47.05 58 58 0 0 0-62.4-27.79A57.29 57.29 0 0 0 102.06 1a57.94 57.94 0 0 0-55.27 40.14A57.31 57.31 0 0 0 8.5 68.93a58 58 0 0 0 7.13 67.94 57.31 57.31 0 0 0 4.92 47A58 58 0 0 0 83 211.72 57.31 57.31 0 0 0 126.16 231a57.94 57.94 0 0 0 55.27-40.14 57.3 57.3 0 0 0 38.28-27.79 57.92 57.92 0 0 0-7.12-67.95zM126.16 216a42.93 42.93 0 0 1-27.58-10c.34-.19 1-.52 1.38-.77l45.8-26.44a7.43 7.43 0 0 0 3.76-6.51V107.7l19.35 11.17a.67.67 0 0 1 .38.54v53.45A43.14 43.14 0 0 1 126.16 216zm-92.59-39.54a43 43 0 0 1-5.15-28.88c.34.21.94.57 1.36.81l45.81 26.45a7.44 7.44 0 0 0 7.52 0L139 142.52v22.34a.67.67 0 0 1-.27.6l-46.3 26.72a43.14 43.14 0 0 1-58.86-15.77zm-12-100A42.92 42.92 0 0 1 44 57.56V112a7.45 7.45 0 0 0 3.76 6.51l55.9 32.28L84.24 162a.68.68 0 0 1-.65.06L37.3 135.33a43.13 43.13 0 0 1-15.77-58.87zm159 37l-55.9-32.28L144 70a.69.69 0 0 1 .65-.06l46.29 26.73a43.1 43.1 0 0 1-6.66 77.76V120a7.44 7.44 0 0 0-3.74-6.54zm19.27-29c-.34-.21-.94-.57-1.36-.81L152.67 57.2a7.44 7.44 0 0 0-7.52 0l-55.9 32.27V67.14a.73.73 0 0 1 .28-.6l46.29-26.72a43.1 43.1 0 0 1 64 44.65zM78.7 124.3l-19.36-11.17a.73.73 0 0 1-.37-.54V59.14A43.09 43.09 0 0 1 129.64 26c-.34.19-.95.52-1.38.77l-45.8 26.44a7.45 7.45 0 0 0-3.76 6.51zm10.51-22.67l24.9-14.38L139 101.63v28.74l-24.9 14.38-24.9-14.38z" fill="currentColor"/></svg>

            <svg class="py-3 lg:py-5 w-16 h-auto md:w-20 lg:w-24 mx-auto sm:mx-0 text-gray-500" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2428 1002"><path fill-rule="evenodd" clip-rule="evenodd" d="M311.5 389.8h191.8l67 117.5 77.8-117.5h178.3L682.7 590.7l154 220.7H648.1l-77.8-135.8-91.7 135.8h-175l153.2-220.7-145.3-200.9Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M1279.3 640.7H955.4c2.9 26 10 45.2 21 58a76.5 76.5 0 0 0 61.1 27.3c16 0 31.5-4 45.3-12 8.8-5 18.2-13.7 28.2-26.5l159.2 14.7c-24.4 42.4-53.7 72.7-88 91.2-34.5 18.2-83.8 27.5-148.2 27.5-55.8 0-99.7-7.9-131.8-23.6a193.2 193.2 0 0 1-79.6-75c-21-34.4-31.6-74.6-31.6-121 0-65.8 21.2-119.2 63.3-159.8 42.3-40.8 100.6-61.3 175-61.3 60.3 0 108 9.2 142.8 27.5a184 184 0 0 1 79.8 79.3c18.3 34.7 27.4 79.8 27.4 135.3v18.4ZM1115 563.3c-3.2-31.3-11.6-53.7-25.2-67.1a73.1 73.1 0 0 0-53.8-20.3 73.6 73.6 0 0 0-61.6 30.6c-9.7 12.7-16 31.6-18.5 56.8H1115Zm137-173.5h168.3l81.9 267.1 84.5-267H1750l-179.1 421.5h-143.3L1252 389.8Zm463.2 212c0-64.3 21.7-117.4 65-159 43.5-41.7 102-62.6 176-62.6 84.4 0 148.2 24.5 191.3 73.5 34.6 39.4 52 88 52 145.8 0 64.7-21.5 117.8-64.5 159.3-43 41.3-102.4 62-178.5 62-67.7 0-122.5-17.1-164.3-51.5-51.4-42.6-77-98.4-77-167.6Zm162-.5c0 37.7 7.5 65.5 22.8 83.4a72 72 0 0 0 57.3 27.1c23.4 0 42.5-9 57.4-26.7 15-17.8 22.5-46 22.5-85.4 0-36.4-7.6-63.7-22.7-81.5a70.5 70.5 0 0 0-56-26.7c-23.5 0-43 9-58.3 27-15.4 18.2-23 45.9-23 82.8ZM2363.1.1a64 64 0 0 1 0 127.9 64 64 0 0 1 0-128Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M1912.1 671.5c220.3-135 326.4-327 334-419.2 8.7-106.7-71-235.9-358.9-238-345 3.6-790 158.3-1163.6 360.4h138c315.8-152.6 672-266.2 1000.8-275.2 287.7-7.8 304.4 149.2 302 199-3.6 71-74.7 234.5-252.3 373Zm-1315.7-222-36 22.7 10 17.5 26-40.1ZM419.8 567.5C212 717 57 873.2.8 1001.9 77.8 897.1 217 771 394.9 647l40.4-58.1-15.5-21.4Z" fill="currentColor"/><path fill-rule="evenodd" clip-rule="evenodd" d="M2036.3 580a819.8 819.8 0 0 0 114.2-122.8l-3-3.5c-8-9.2-17-17.5-26.5-25-21 39.8-50 83.7-88.2 128.3 1.6 7 2.8 14.7 3.5 23Z" fill="currentColor"/></svg>

            <svg class="py-3 lg:py-5 w-16 h-auto md:w-20 lg:w-24 mx-auto sm:mx-0 text-gray-500" viewBox="0 -8.881784197001252e-16 267.51517722360785 65.24679557585003" xmlns="http://www.w3.org/2000/svg" width="2500" height="610"><path d="M263.043 56.411a4.418 4.418 0 1 0 .085 0zm0 8.33a3.874 3.874 0 1 1 3.809-3.938v.065a3.791 3.791 0 0 1-3.708 3.871h-.1m-16.96-9.535h-9.6V40.17c0-3.585-.064-8.2-4.993-8.2-5 0-5.765 3.906-5.765 7.939v15.294h-9.6V24.287h9.216v4.225h.129a10.1 10.1 0 0 1 9.093-4.994c9.73 0 11.524 6.4 11.524 14.726zm-40.79-35.143a5.571 5.571 0 1 1 5.57-5.572 5.571 5.571 0 0 1-5.57 5.572m4.8 35.143h-9.61V24.287h9.61zM250.87.004h-55.21a4.728 4.728 0 0 0-4.781 4.67v55.439a4.731 4.731 0 0 0 4.781 4.675h55.21a4.741 4.741 0 0 0 4.8-4.675V4.67a4.738 4.738 0 0 0-4.8-4.67m-86.12 31.749c-4.8 0-7.68 3.205-7.68 7.875s2.879 7.878 7.68 7.878 7.687-3.2 7.687-7.878-2.881-7.875-7.687-7.875m16.525 23.437h-8.838v-4.1h-.131a12.071 12.071 0 0 1-9.544 4.868c-9.224 0-15.3-6.657-15.3-16.071 0-8.646 5.377-16.585 14.216-16.585 3.973 0 7.684 1.087 9.861 4.1h.126V9.577h9.609zm-46.139-19.048a5.756 5.756 0 0 0-5.894-5.89 6.406 6.406 0 0 0-6.784 5.89zm8.132 13.7a16.909 16.909 0 0 1-13.128 6.151c-9.6 0-17.286-6.408-17.286-16.331s7.685-16.328 17.286-16.328c8.973 0 14.6 6.4 14.6 16.328v3.01h-22.282a7.171 7.171 0 0 0 7.235 6.019 8.193 8.193 0 0 0 6.851-3.778zM47.834 24.279h9.219v4.225h.131a10.085 10.085 0 0 1 9.09-4.994c9.735 0 11.527 6.405 11.527 14.726V55.19h-9.6V40.159c0-3.588-.066-8.2-5-8.2-4.99 0-5.76 3.907-5.76 7.939v15.288h-9.6zM82.669 9.58h9.6v27.265l10.88-12.583h11.77l-12.6 14.313 12.335 16.63h-12.066L92.397 39.923h-.126v15.28h-9.6zM32.911 24.276h9.6v30.916h-9.6zm4.8-15.37a5.569 5.569 0 1 1-5.57 5.569 5.569 5.569 0 0 1 5.57-5.569M0 9.587h9.993v36.4h18.5v9.222H0zm263.744 51.522a1.2 1.2 0 0 0 1.21-1.269c0-.9-.543-1.33-1.657-1.33h-1.8v4.712h.677v-2.054h.832l.019.025 1.291 2.029h.724l-1.389-2.1zm-.783-.472h-.785v-1.593h.995c.514 0 1.1.084 1.1.757 0 .774-.593.836-1.314.836" fill="currentColor"/></svg>
        </div>
    </div>


    <div class="bg-white">
        <div class="max-w-[85rem] mx-auto py-12 md:py-16 px-6 sm:px-6 md:px-16 lg:px-20 hidden">
            <div class="py-8 text-center">
                <h3 class="mb-4 text-2xl md:text-3xl font-semibold">{ t('Testimonials') }</h3>
                <p class="max-w-xl mx-auto text-slate-400">We are regularly rated 5 stars by our customers and with over 1K+ reviews</p>
            </div>


            <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">

                <div class="flex h-auto">
                    <div class="flex flex-col bg-white border border-gray-100 rounded-xl">
                        <div class="flex-auto p-4 md:p-6">
                            <p class="text-base italic md:text-lg text-gray-800">
                            " ZuumHost has transformed our online presence with their reliable hosting and outstanding support. Our website performance has never been better! "
                            </p>
                        </div>

                        <div class="p-4 bg-gray-100 rounded-b-xl md:px-7">
                            <div class="flex items-center gap-x-3">
                                <div class="grow">
                                    <p class="text-sm sm:text-base font-semibold text-gray-800"> Sarah Mitchell </p>
                                    <p class="text-xs text-gray-500"> CEO | TechStartup Inc</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex h-auto">
                    <div class="flex flex-col bg-white border border-gray-100 rounded-xl">
                        <div class="flex-auto p-4 md:p-6">
                            <p class="text-base italic md:text-lg text-gray-800">
                            " Switching to ZuumHost was the best decision for our business. Their uptime is incredible and the customer service team is always there when we need them. "
                            </p>
                        </div>

                        <div class="p-4 bg-gray-100 rounded-b-xl md:px-7">
                            <div class="flex items-center gap-x-3">
                                <div class="grow">
                                    <p class="text-sm sm:text-base font-semibold text-gray-800"> Marcus Johnson </p>
                                    <p class="text-xs text-gray-500"> Founder | Digital Solutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex h-auto">
                    <div class="flex flex-col bg-white border border-gray-100 rounded-xl">
                        <div class="flex-auto p-4 md:p-6">
                            <p class="text-base italic md:text-lg text-gray-800">
                            " ZuumHost provides exceptional value for money. Fast servers, great security features, and a team that truly cares about their clients' success. "
                            </p>
                        </div>

                        <div class="p-4 bg-gray-100 rounded-b-xl md:px-7">
                            <div class="flex items-center gap-x-3">
                                <div class="grow">
                                    <p class="text-sm sm:text-base font-semibold text-gray-800"> Emily Chen </p>
                                    <p class="text-xs text-gray-500"> Marketing Director | Growth Labs</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>



        <!-- Testimonials with Stats -->
        <div class="max-w-[85rem] mx-auto py-14 md:py-18 px-6 sm:px-6 md:px-16 lg:px-20">
            <div class="py-8 text-center">
                <h3 class="mb-4 text-2xl md:text-3xl font-semibold">{ t('Testimonials') }</h3>
                <p class="max-w-xl mx-auto text-slate-400">We are regularly rated 5 stars by our customers and with over 1K+ reviews</p>
            </div>
            
            <!-- Grid -->
            <div class="lg:grid lg:grid-cols-12 lg:gap-16 lg:items-center lg:justify-between">
                <div class="lg:col-span-5 lg:col-start-1">
                <!-- Title -->
                <div class="mb-8">
                    <h2 class="mb-2 text-3xl text-gray-800 font-bold lg:text-4xl">
                        It's all about speed
                    </h2>
                    <p class="text-gray-600">
                        We provide you with a test account that can be set up in seconds. Our main focus is getting responses to you as soon as we can.
                    </p>
                </div>
                <!-- End Title -->

                <!-- Blockquote -->
                <blockquote class="relative">
                    <svg class="absolute top-0 start-0 transform -translate-x-6 -translate-y-8 size-16 text-gray-200" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M7.39762 10.3C7.39762 11.0733 7.14888 11.7 6.6514 12.18C6.15392 12.6333 5.52552 12.86 4.76621 12.86C3.84979 12.86 3.09047 12.5533 2.48825 11.94C1.91222 11.3266 1.62421 10.4467 1.62421 9.29999C1.62421 8.07332 1.96459 6.87332 2.64535 5.69999C3.35231 4.49999 4.33418 3.55332 5.59098 2.85999L6.4943 4.25999C5.81354 4.73999 5.26369 5.27332 4.84476 5.85999C4.45201 6.44666 4.19017 7.12666 4.05926 7.89999C4.29491 7.79332 4.56983 7.73999 4.88403 7.73999C5.61716 7.73999 6.21938 7.97999 6.69067 8.45999C7.16197 8.93999 7.39762 9.55333 7.39762 10.3ZM14.6242 10.3C14.6242 11.0733 14.3755 11.7 13.878 12.18C13.3805 12.6333 12.7521 12.86 11.9928 12.86C11.0764 12.86 10.3171 12.5533 9.71484 11.94C9.13881 11.3266 8.85079 10.4467 8.85079 9.29999C8.85079 8.07332 9.19117 6.87332 9.87194 5.69999C10.5789 4.49999 11.5608 3.55332 12.8176 2.85999L13.7209 4.25999C13.0401 4.73999 12.4903 5.27332 12.0713 5.85999C11.6786 6.44666 11.4168 7.12666 11.2858 7.89999C11.5215 7.79332 11.7964 7.73999 12.1106 7.73999C12.8437 7.73999 13.446 7.97999 13.9173 8.45999C14.3886 8.93999 14.6242 9.55333 14.6242 10.3Z" fill="currentColor"/>
                    </svg>

                    <div class="relative z-10">
                    <p class="text-xl italic text-gray-800">
                        Amazing people to work with. Very fast and professional partner.
                    </p>
                    </div>

                    <footer class="mt-6">
                    <div class="flex items-center gap-x-4">
                        <div class="grow">
                            <p class="text-sm sm:text-base font-semibold text-gray-800"> Marcus Johnson </p>
                            <p class="text-xs text-gray-500"> Founder | Digital Solutions</p>
                        </div>
                    </div>
                    </footer>
                </blockquote>
                <!-- End Blockquote -->
                </div>
                <!-- End Col -->

                <div class="mt-10 lg:mt-0 lg:col-span-6 lg:col-end-13">
                    <div class="space-y-6 sm:space-y-8">
                        <!-- List -->
                        <ul class="grid grid-cols-2 divide-y divide-y-2 divide-x divide-x-2 divide-gray-200 overflow-hidden">
                            <li class="flex flex-col -m-0.5 p-4 sm:p-8">
                                <div class="flex items-end gap-x-2 text-3xl sm:text-5xl font-bold text-gray-800 mb-2">
                                45k+
                                </div>
                                <p class="text-sm sm:text-base text-gray-600">
                                users - from new startups to public companies
                                </p>
                            </li>

                            <li class="flex flex-col -m-0.5 p-4 sm:p-8">
                                <div class="flex items-end gap-x-2 text-3xl sm:text-5xl font-bold text-gray-800 mb-2">
                                <svg class="shrink-0 size-5 text-[#4855DC]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                                23%
                                </div>
                                <p class="text-sm sm:text-base text-gray-600">
                                increase in traffic on webpages with Cloudflare
                                </p>
                            </li>

                            <li class="flex flex-col -m-0.5 p-4 sm:p-8">
                                <div class="flex items-end gap-x-2 text-3xl sm:text-5xl font-bold text-gray-800 mb-2">
                                    <svg class="shrink-0 size-5 text-[#4855DC]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 7-7 7 7"/><path d="M12 19V5"/></svg>
                                    9.3%
                                </div>
                                <p class="text-sm sm:text-base text-gray-600">
                                    boost in reply response across sales outreach
                                </p>
                            </li>

                            <li class="flex flex-col -m-0.5 p-4 sm:p-8">
                                <div class="flex items-end gap-x-2 text-3xl sm:text-5xl font-bold text-gray-800 mb-2">
                                2x
                                </div>
                                <p class="text-sm sm:text-base text-gray-600">
                                faster than previous normal version servers
                                </p>
                            </li>
                        </ul>
                        <!-- End List -->
                    </div>
                </div>
                <!-- End Col -->
            </div>
            <!-- End Grid -->
        </div>
        <!-- End Testimonials with Stats -->
    </div>


    <section class="relative z-10 overflow-hidden bg-gradient-to-r from-[#2B3EB8] to-[#4855DC]">
        <div class="max-w-[85rem] mx-auto py-6 md:py-10 px-6 sm:px-6 md:px-15 lg:px-20">
            <div class="">
                <div class="flex flex-wrap items-center">
                    <div class="w-full lg:w-1/2">
                        <div class="text-center lg:text-left ">
                            <div class="mb-10 lg:mb-0 ">
                                <h1 class="mt-0 mb-3 text-3xl font-bold leading-tight sm:text-4xl sm:leading-tight md:text-[40px] md:leading-tight text-white "> Available for freelance projects</h1>
                                <p class="w-full text-base font-medium leading-relaxed sm:text-lg sm:leading-relaxed text-white"> </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2">
                        <div class="text-center lg:text-right">
                            <a class="font-semibold rounded-lg mx-auto inline-flex items-center justify-center bg-white py-4 px-9 hover:bg-opacity-90" href="#">
                                Contact Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <span class="absolute top-0 right-0 -z-10">
                <svg width="388" height="250" viewBox="0 0 388 220" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.05" d="M203 -28.5L4.87819e-05 250.5L881.5 250.5L881.5 -28.5002L203 -28.5Z" fill="url(#paint0_linear_971_6910)"></path><defs><linearGradient id="paint0_linear_971_6910" x1="60.5" y1="111" x2="287" y2="111" gradientUnits="userSpaceOnUse"><stop offset="0.520507" stop-color="white"></stop><stop offset="1" stop-color="white" stop-opacity="0"></stop></linearGradient></defs></svg></span><span class="absolute top-0 right-0 -z-10"><svg width="324" height="250" viewBox="0 0 324 220" fill="none" xmlns="http://www.w3.org/2000/svg"><path opacity="0.05" d="M203 -28.5L4.87819e-05 250.5L881.5 250.5L881.5 -28.5002L203 -28.5Z" fill="url(#paint0_linear_971_6911)"></path><defs><linearGradient id="paint0_linear_971_6911" x1="60.5" y1="111" x2="287" y2="111" gradientUnits="userSpaceOnUse"><stop offset="0.520507" stop-color="white"></stop><stop offset="1" stop-color="white" stop-opacity="0"></stop></linearGradient></defs></svg></span><span class="absolute top-4 left-4 -z-10"><svg width="43" height="56" viewBox="0 0 43 56" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.5"><circle cx="40.9984" cy="1.49626" r="1.49626" transform="rotate(90 40.9984 1.49626)" fill="white"></circle><circle cx="27.8304" cy="1.49626" r="1.49626" transform="rotate(90 27.8304 1.49626)" fill="white"></circle><circle cx="14.6644" cy="1.49626" r="1.49626" transform="rotate(90 14.6644 1.49626)" fill="white"></circle><circle cx="1.49642" cy="1.49626" r="1.49626" transform="rotate(90 1.49642 1.49626)" fill="white"></circle><circle cx="40.9984" cy="14.6642" r="1.49626" transform="rotate(90 40.9984 14.6642)" fill="white"></circle><circle cx="27.8304" cy="14.6642" r="1.49626" transform="rotate(90 27.8304 14.6642)" fill="white"></circle><circle cx="14.6644" cy="14.6642" r="1.49626" transform="rotate(90 14.6644 14.6642)" fill="white"></circle><circle cx="1.49642" cy="14.6642" r="1.49626" transform="rotate(90 1.49642 14.6642)" fill="white"></circle><circle cx="40.9984" cy="27.8302" r="1.49626" transform="rotate(90 40.9984 27.8302)" fill="white"></circle><circle cx="27.8304" cy="27.8302" r="1.49626" transform="rotate(90 27.8304 27.8302)" fill="white"></circle><circle cx="14.6644" cy="27.8302" r="1.49626" transform="rotate(90 14.6644 27.8302)" fill="white"></circle><circle cx="1.49642" cy="27.8302" r="1.49626" transform="rotate(90 1.49642 27.8302)" fill="white"></circle><circle cx="40.9984" cy="40.9982" r="1.49626" transform="rotate(90 40.9984 40.9982)" fill="white"></circle><circle cx="27.8304" cy="40.9963" r="1.49626" transform="rotate(90 27.8304 40.9963)" fill="white"></circle><circle cx="14.6644" cy="40.9982" r="1.49626" transform="rotate(90 14.6644 40.9982)" fill="white"></circle><circle cx="1.49642" cy="40.9963" r="1.49626" transform="rotate(90 1.49642 40.9963)" fill="white"></circle><circle cx="40.9984" cy="54.1642" r="1.49626" transform="rotate(90 40.9984 54.1642)" fill="white"></circle><circle cx="27.8304" cy="54.1642" r="1.49626" transform="rotate(90 27.8304 54.1642)" fill="white"></circle><circle cx="14.6644" cy="54.1642" r="1.49626" transform="rotate(90 14.6644 54.1642)" fill="white"></circle><circle cx="1.49642" cy="54.1642" r="1.49626" transform="rotate(90 1.49642 54.1642)" fill="white"></circle></g> </svg>
            </span>
        </div>
    </section>
</svelte:component>