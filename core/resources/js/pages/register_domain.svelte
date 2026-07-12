<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm, router } from '@inertiajs/svelte';
    import { showAmount, nl2br, get_image, show_amount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: result = $page.props.result;
    $: tlds = $page.props.tlds;

    let search_domain = '';
    let searching = false;

    function search_submit(e) {
        e.preventDefault();
        if (!search_domain.trim()) return;
        
        searching = true;
        router.get(route('register.domain'), 
            { domain: search_domain },
            {
                preserveScroll: true,
                onFinish: () => {
                    searching = false;
                }
            }
        )
    }



    $: add_form = useForm({
        domain: '',
        domain_setup_id: '',
        domain_reg_id: '',
        type: '3',
    })

    let carousel = {
        loadingClasses: "opacity-0",
        dotsItemClasses: "hs-carousel-active:bg-blue-700 hs-carousel-active:border-blue-700 size-3 border border-gray-400 rounded-full cursor-pointer",
        slidesQty: {
            xs: 2,
            md: 3,
            lg: 4
        }
    };

    onMount(() => {
        "use strict";

        jq('.add-domain').on('click', function () {
            var data = jq(this).data();
            //console.log(data);
            $add_form.domain = data.domain;
            $add_form.domain_setup_id = data.setup;
            $add_form.domain_reg_id = data.reg;
            $add_form.post(route('shopping.cart.add.domain'), {
                preserveScroll: true,
            })
        });
    })
</script>


<svelte:head>
    <title>{ page_title }</title>
</svelte:head>


<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <p class="text-white text-sm">{ t('Find your new domain name. Enter your desired domain name or keyword below to check availability') }</p>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[30px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-0"></span>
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
                <div class="bg-gray-100 rounded-md">
                    <div class="py-[55px] mt-0 mb-0 bg-no-repeat bg-[position:110%_-5px]" style="background-image: url('{get_image(`assets/images/globe.png`)}')">
                        <form onsubmit="{ search_submit }">
                            <div class="flex justify-center">
                                <div class="w-full px-10 md:px-24 lg:px-32">
                                    <div class="mt-4 flex flex-col items-center gap-2 sm:flex-row sm:gap-3 bg-white rounded-lg p-2">
                                        <div class="w-full">
                                            <label for="domain" class="sr-only">Domain</label>
                                            <input type="text" id="domain" name="domain" bind:value={search_domain} disabled={searching} class="py-2.5 sm:py-3 px-4 block w-full border-transparent rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Enter your domain name">
                                        </div>
                                        <button type="submit" disabled={searching} class="w-full sm:w-auto whitespace-nowrap py-3 px-4.5 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none">
                                            {#if searching}
                                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                </svg>
                                                { t('Searching') }...
                                            {:else}
                                                { t('Search') }
                                            {/if}
                                        </button>
                                    </div> 
                                </div>
                            </div>
                        </form>
                    </div>
                </div>


                
                {#if result.domain}
                    {@const searched_domain = result.data?.find(d => d.domain === result.domain)}
                    <div class="mt-8 mb-6">
                        {#if result.success && result.isSupported && searched_domain?.available}
                            <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                                <svg class="size-12 text-green-500 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="text-xl md:text-2xl font-semibold text-green-700 mb-2">Congratulations!</h3>
                                <p class="text-green-600">{result.domain} is available!</p>
                                <span class="text-sm block font-bold text-green-600">{ showAmount(searched_domain.setup.pricing.firstPrice.price) }</span>

                                <button type="button" data-domain="{searched_domain.domain}" data-setup="{searched_domain.setup.id}" data-reg="{searched_domain.setup.reg}" disabled="{ $add_form.processing }" class="add-domain mt-4 py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                                    {#if $add_form.processing}
                                        <svg aria-hidden="true" role="status" class="inline w-4 h-4 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                        </svg>
                                    {:else}
                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                        </svg>
                                        { t('Add to Cart') }
                                    {/if}
                                </button>
                            </div>
                        {:else if result.success && result.isSupported && searched_domain && !searched_domain.available}
                            <div class="bg-red-50 border border-red-200 rounded-lg p-6 text-center">
                                <svg class="size-12 text-red-500 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <h3 class="text-xl md:text-2xl font-semibold text-red-700 mb-2">Domain Unavailable</h3>
                                <p class="text-red-600">{result.domain} is already taken!</p>
                            </div>
                        {:else if !result.isSupported}
                            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                                <svg class="size-12 text-yellow-500 mx-auto mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                </svg>
                                <h3 class="text-xl md:text-2xl font-semibold text-yellow-700 mb-2">Extension Not Supported</h3>
                                <p class="text-yellow-600">We are not supporting {result.tld} right now.</p>
                            </div>
                        {/if}
                    </div>
                {/if}

                {#if result.success && result.isSupported && result.data && result.data.length > 0}
                    <div class="mt-8">
                        <div class="bg-white rounded-lg overflow-hidden">
                            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200 hidden">
                                <h4 class="text-lg font-semibold text-gray-800">Available Domain Extensions</h4>
                            </div>
                            <div class="grid grid-cols-12 gap-4">
                                {#each result.data as domain_data}
                                    <div class="col-span-6 md:col-span-4 lg:col-span-3 px-6 py-4 flex flex-col items-center justify-between rounded-md border border-gray-100 bg-gray-100 hover:bg-gray-50 transition-colors">
                                        <div class="flex items-center mb-2">
                                            <span class="text-base font-medium text-gray-800">{domain_data.domain}</span>
                                        </div>
                                        <div class="flex flex-col items-center gap-4">
                                            {#if domain_data.available}
                                                <span class="text-sm font-bold text-[#4855DC]">{ showAmount(domain_data.setup.pricing.firstPrice.price) }</span>

                                                <button type="button" data-domain="{domain_data.domain}" data-setup="{domain_data.setup.id}" data-reg="{domain_data.setup.reg}" disabled="{ $add_form.processing }" class="add-domain py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none transition-colors">
                                                    {#if $add_form.processing}
                                                        <svg aria-hidden="true" role="status" class="inline w-4 h-4 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                        </svg>
                                                    {:else}
                                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                                        </svg>
                                                        { t('Add') }
                                                    {/if}
                                                </button>

                                            {:else}
                                                <span class="px-3 py-2 text-sm font-medium text-gray-500 bg-gray-100 rounded-lg">Unavailable</span>
                                            {/if}
                                        </div>
                                    </div>
                                {/each}
                            </div>
                        </div>
                    </div>
                {/if}


                <!-- Slider -->
                <div data-hs-carousel={JSON.stringify(carousel)} class="relative mt-12">
                    <div class="hs-carousel w-full overflow-hidden bg-white rounded-lg">
                        <div class="relative min-h-35 -mx-1">
                            <!-- transition-transform duration-700 -->
                            <div class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap opacity-0 transition-transform duration-700">
                                {#each tlds as tld}
                                    <div class="hs-carousel-slide px-1">
                                        <div class="flex flex-col justify-center items-center h-full bg-white border border-gray-200 p-6 rounded-lg">
                                            <img src="{get_image(`assets/images/tlds/${tld.extension}.png`)}" alt="{tld.extension}" class="w-20 h-12 mb-3">
                                            <span class="text-base font-semibold text-gray-800 mb-1">{tld.extension}</span>
                                            <span class="text-sm text-[#4855DC] font-medium">{show_amount(tld.pricing.firstPrice.price)}</span>
                                        </div>
                                    </div>
                                {/each}
                            </div>
                        </div>
                    </div>

                    <button type="button" class="hs-carousel-prev hs-carousel-disabled:opacity-50 hs-carousel-disabled:pointer-events-none absolute inset-y-0 start-0 inline-flex justify-center items-center w-11.5 h-full text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-s-lg">
                        <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m15 18-6-6 6-6"></path>
                        </svg>
                        </span>
                        <span class="sr-only">Previous</span>
                    </button>
                    <button type="button" class="hs-carousel-next hs-carousel-disabled:opacity-50 hs-carousel-disabled:pointer-events-none absolute inset-y-0 end-0 inline-flex justify-center items-center w-11.5 h-full text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-e-lg">
                        <span class="sr-only">Next</span>
                        <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m9 18 6-6-6-6"></path>
                        </svg>
                        </span>
                    </button>

                </div>
                <!-- End Slider -->


            </div>
        </div>
    </section>
</svelte:component>