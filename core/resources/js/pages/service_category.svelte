<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { pricing, nl2br } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';

    $: service_category = $page.props.service_category;
    $: products = $page.props.products;

    //$: console.log(products);
</script>

<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ service_category.name }</h2>
            <p class="text-white text-sm">{ service_category.short_description }</p>
        </div>
    </section>



    <section class="bg-white py-12 lg:py-16">
        <div class="xl:flex mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
            <div class="hidden xl:block w-[260px] bg-gray-100 rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
                <h2 class="text-xl font-medium mb-4">Actions</h2>
                <ul class="space-y-2">
                    <li class="">
                        <a href="{ route('register.domain') }" use:inertia={{ prefetch: true }} class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"  />
                                <path d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z" stroke-linejoin="round" />
                                <path d="M21 15H3" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 9H3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Register Domain') }
                        </a>
                    </li>
                    <li class="">
                        <a href="#" class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" />
                                <path d="M13.6314 12.525C14.1397 13.1552 15.1725 13.9359 14.9886 14.3065M14.9886 14.3065C15.091 14.6845 14.0911 15.4315 13.6292 16.0014M14.9886 14.3065C12.9059 14.3518 11.6315 14.0999 10.4014 12.875C9.12028 11.5993 8.90953 10.2054 9.01322 7.99683" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Transfer Domain') }
                        </a>
                    </li>
                    <li class="">
                        <a href="#" class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke-linecap="round" />
                                <path d="M6 6H22"  stroke-linecap="round" />
                                <circle cx="6" cy="20" r="2" />
                                <circle cx="17" cy="20" r="2"  />
                                <path d="M8 20L15 20"  stroke-linecap="round" />
                                <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" stroke-linecap="round" />
                            </svg>
                            { t('View Cart') }
                        </a>
                    </li>
                </ul>

            </div>



            <div class="xl:flex-1">
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

                    {#each products.data as product}
                        <div class="flex flex-col border border-gray-200 text-center sm:text-start rounded-lg p-4">
                            <div class="p-4">
                                <h4 class="font-medium text-lg text-gray-800">{ product.name }</h4>
                                <span class="mt-7 font-bold text-3xl text-gray-800">
                                    { $page.props.gs.cur_sym }{ pricing(product.payment_type, product.price, 'price' ) } <span class="text-xs text-gray-500">/ { pricing(product.payment_type, product.price, 'price', true ) }</span> <br>
                                    <span class="text-xs">
                                        {#if pricing(product.payment_type, product.price, 'setup_fee') > 0}
                                            { $page.props.gs.cur_sym }{ pricing(product.payment_type, product.price, 'setup_fee' ) } { t('Setup Fee') }
                                        {/if}
                                    </span>
                                </span>
                                <p class="mt-2 text-sm text-gray-500">Everything you need for a growing business  </p>
                            </div>

                            <div class="rounded-2xl bg-gray-50 p-4 mt-7">
                                <ul class="space-y-2.5 text-sm">
                                    {@html nl2br(product.description)}
                                </ul>

                                <a href={route('product.configure', { categorySlug: service_category.slug,  productSlug: product.slug, id: product.id })} use:inertia={{ prefetch: true }} class="mt-5 py-2.5 px-4 inline-flex w-full justify-center items-center gap-x-2 text-sm text-center font-medium rounded-lg border border-gray-200 bg-[#4855DC] text-white shadow-2xs hover:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50">
                                    { t('Order Now') }
                                </a>
                            </div>

                        </div>
                    {:else}
                        <div class="col-span-full">
                            <div class="bg-yellow-50 border border-yellow-200 text-sm text-yellow-800 rounded-lg p-4" role="alert" tabindex="-1" aria-labelledby="hs-with-description-label">
                                <div class="flex">
                                    <div class="shrink-0">
                                        <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                            <path d="M12 9v4"></path>
                                            <path d="M12 17h.01"></path>
                                        </svg>
                                    </div>
                                    <div class="ms-4">
                                        <h3 id="hs-with-description-label" class="text-sm text-yellow-800 font-semibold">
                                            { t('Unavailable') }
                                        </h3>
                                        <div class="mt-1 text-sm text-yellow-700">
                                            { t('No product available in this category') }
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    {/each}

                    <!--
                    <div class="flex flex-col border-2 border-[#4855DC] text-center shadow-xl rounded-md p-8">
                        <p class="mb-3"><span class="inline-flex items-center gap-1.5 py-1.5 px-3 rounded-lg text-xs uppercase font-semibold bg-blue-100 text-blue-800">Most popular</span></p>
                            <h4 class="font-medium text-lg text-gray-800">Startup</h4>
                            <span class="mt-5 font-bold text-5xl text-gray-800">
                                <span class="font-bold text-2xl -me-2">$</span>
                                39
                            </span>
                        <p class="mt-2 text-sm text-gray-500">All the basics for starting a new business</p>

                        <ul class="mt-7 space-y-2.5 text-sm">
                            <li class="flex gap-x-2">
                            <svg class="shrink-0 mt-0.5 size-4 text-[#4855DC]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span class="text-gray-800">
                                2 users
                            </span>
                            </li>

                            <li class="flex gap-x-2">
                            <svg class="shrink-0 mt-0.5 size-4 text-[#4855DC]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span class="text-gray-800">
                                Plan features
                            </span>
                            </li>

                            <li class="flex gap-x-2">
                            <svg class="shrink-0 mt-0.5 size-4 text-[#4855DC]" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                            <span class="text-gray-800">
                                Product support
                            </span>
                            </li>
                        </ul>

                        <a class="mt-5 py-2.5 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-gray-200 bg-[#4855DC] text-white shadow-2xs hover:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none focus:outline-hidden focus:bg-gray-50" href="#">
                            Sign up
                        </a>
                    </div>
                    -->
                </div>
            </div>
        </div>

    </section>
</svelte:component>