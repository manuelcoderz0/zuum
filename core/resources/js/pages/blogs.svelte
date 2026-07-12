<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';    


    $: page_title = $page.props.page_title;


</script>

<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[34px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-[-4px]"></span>
                <ul class="text-sm text-gray-600 bg-transparent py-1 px-6 relative flex flex-wrap items-center list-style-none mb-0 rounded border-t-2 border-white">
                    <li class="text-[#4855DC] inline-block relative pe-6 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-3 before:-translate-y-1/2 before:size-1 before:bg-gray-300 before:rounded-full">
                        <a href="{ route('home') }" use:inertia={{ prefetch: true }}> { t('Home') }</a>       
                    </li>
                    <li class="inline-block relative pe-6 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-3 before:-translate-y-1/2 before:size-1 before:bg-gray-300 before:rounded-full">
                        { page_title }     
                    </li>
                </ul>
            </div>
        </div>
    </section>


    <section class="bg-white py-12 lg:py-16">

        <!-- Card Blog -->
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20">
        <!-- Grid -->
        <div class="grid lg:grid-cols-2 lg:gap-y-16 gap-10">
            <!-- Card -->
            <a class="group block rounded-xl overflow-hidden focus:outline-hidden" href="#">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div class="shrink-0 relative rounded-xl overflow-hidden w-full sm:w-56 h-44">
                <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out size-full absolute top-0 start-0 object-cover rounded-xl" src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=320&q=80" alt="Blog Image">
                </div>

                <div class="grow">
                <h3 class="text-xl font-semibold text-gray-800 group-hover:text-gray-600">
                    Studio by Preline
                </h3>
                <p class="mt-3 text-gray-600">
                    Produce professional, reliable streams easily leveraging Preline's innovative broadcast studio
                </p>
                <p class="mt-4 inline-flex items-center gap-x-1 text-sm text-blue-600 decoration-2 group-hover:underline group-focus:underline font-medium">
                    Read more
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </p>
                </div>
            </div>
            </a>
            <!-- End Card -->

            <!-- Card -->
            <a class="group block rounded-xl overflow-hidden focus:outline-hidden" href="#">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div class="shrink-0 relative rounded-xl overflow-hidden w-full sm:w-56 h-44">
                <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out size-full absolute top-0 start-0 object-cover rounded-xl" src="https://images.unsplash.com/photo-1668906093328-99601a1aa584?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=320&q=80" alt="Blog Image">
                </div>

                <div class="grow">
                <h3 class="text-xl font-semibold text-gray-800 group-hover:text-gray-600">
                    Onsite
                </h3>
                <p class="mt-3 text-gray-600">
                    Optimize your in-person experience with best-in-class capabilities like badge printing and lead retrieval
                </p>
                <p class="mt-4 inline-flex items-center gap-x-1 text-sm text-blue-600 decoration-2 group-hover:underline group-focus:underline font-medium">
                    Read more
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </p>
                </div>
            </div>
            </a>
            <!-- End Card -->

            <!-- Card -->
            <a class="group block rounded-xl overflow-hidden focus:outline-hidden" href="#">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div class="shrink-0 relative rounded-xl overflow-hidden w-full sm:w-56 h-44">
                <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out size-full absolute top-0 start-0 object-cover rounded-xl" src="https://images.unsplash.com/photo-1567016526105-22da7c13161a?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=320&q=80" alt="Blog Image">
                </div>

                <div class="grow">
                <h3 class="text-xl font-semibold text-gray-800 group-hover:text-gray-600">
                    The complete guide to OKRs
                </h3>
                <p class="mt-3 text-gray-600">
                    How to make objectives and key results work for your company
                </p>
                <p class="mt-4 inline-flex items-center gap-x-1 text-sm text-blue-600 decoration-2 group-hover:underline group-focus:underline font-medium">
                    Read more
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </p>
                </div>
            </div>
            </a>
            <!-- End Card -->

            <!-- Card -->
            <a class="group block rounded-xl overflow-hidden focus:outline-hidden" href="#">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div class="shrink-0 relative rounded-xl overflow-hidden w-full sm:w-56 h-44">
                <img class="group-hover:scale-105 group-focus:scale-105 transition-transform duration-500 ease-in-out size-full absolute top-0 start-0 object-cover rounded-xl" src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=320&q=80" alt="Blog Image">
                </div>

                <div class="grow">
                <h3 class="text-xl font-semibold text-gray-800 group-hover:text-gray-600">
                    People program models
                </h3>
                <p class="mt-3 text-gray-600">
                    Six approaches to bringing your People strategy to life
                </p>
                <p class="mt-4 inline-flex items-center gap-x-1 text-sm text-blue-600 decoration-2 group-hover:underline group-focus:underline font-medium">
                    Read more
                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                </p>
                </div>
            </div>
            </a>
            <!-- End Card -->
        </div>
        <!-- End Grid -->
        </div>
        <!-- End Card Blog -->

    </section>
</svelte:component>