<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { showAmount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';
    import { createAvatar } from '@dicebear/core';
    import { initials } from '@dicebear/collection';

    $: page_title = $page.props.page_title;
    $: user = $page.props.user;
    $: total_domain = $page.props.total_domain;
    $: total_service = $page.props.total_service;
    $: total_invoice = $page.props.total_invoice;
    $: balance = $page.props.balance;
    $: total_overdue = $page.props.total_overdue;
    //$: console.log(user);

    $: avatar = createAvatar(initials, {
        seed: user.fullname,
        backgroundColor: ["4855DC","000029"]
    })
    $: svg = avatar.toDataUri();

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
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[34px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-[-4px]"></span>
                <ul class="text-sm text-gray-600 bg-transparent py-1 px-6 relative flex flex-wrap items-center list-style-none mb-0 rounded border-t-2 border-white">
                    <li class="text-[#4855DC] inline-block relative pe-6 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-3 before:-translate-y-1/2 before:size-1 before:bg-gray-300 before:rounded-full">
                        <a href="{ route('user.home') }" use:inertia={{ prefetch: true }}> { t('Dashboard') }</a>       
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
            <div class="hidden xl:block w-[260px] bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
                <img class="size-20 rounded-md" src="{ svg }" alt="">
                <div class="text-white my-4">
                    <strong>{ user.fullname }</strong>
                    <span class="text-gray-300 block mt-1">
                        { user.address }
                    </span>
                    <span class="text-gray-300 block mt-1">
                        { user.city ? user.city + ', ' : '' }
                        { user.state ? user.state + ', ' : '' }
                        { user.zip ? user.zip + ', ' : '' }
                    </span>
                </div>
                <a href="{ route('user.profile.setting') }" use:inertia={{ prefetch: true }} class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex justify-center items-center">
                    { t('Update') }
                </a>


                <ul class="space-y-2 hidden">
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
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{ route('user.transactions') }" use:inertia={{ prefetch: true }} class="w-full rounded-lg bg-gray-100 p-5 aspect">
                        <div class="h-6">
                            <svg class="h-full fill-white stroke-[#4855DC] stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M3 8.5H15C17.8284 8.5 19.2426 8.5 20.1213 9.37868C21 10.2574 21 11.6716 21 14.5V15.5C21 18.3284 21 19.7426 20.1213 20.6213C19.2426 21.5 17.8284 21.5 15 21.5H9C6.17157 21.5 4.75736 21.5 3.87868 20.6213C3 19.7426 3 18.3284 3 15.5V8.5Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M15 8.49833V4.1103C15 3.22096 14.279 2.5 13.3897 2.5C13.1336 2.5 12.8812 2.56108 12.6534 2.67818L3.7623 7.24927C3.29424 7.48991 3 7.97203 3 8.49833" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M17.5 15.5C17.7761 15.5 18 15.2761 18 15C18 14.7239 17.7761 14.5 17.5 14.5M17.5 15.5C17.2239 15.5 17 15.2761 17 15C17 14.7239 17.2239 14.5 17.5 14.5M17.5 15.5V14.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="my-1.5">
                            <h2 class="text-2xl font-bold">{ showAmount(balance) }</h2>
                        </div>

                        <div>
                            <p class="mt-1 font-sans text-sm font-medium text-gray-500">{ t('Deposit Balance') }</p>
                        </div>
                    </a>

                    <a href="{ route('user.domain.list') }" use:inertia={{ prefetch: true }} class="w-full rounded-lg bg-gray-100 p-5 aspect">
                        <div class="h-6">
                            <svg class="h-full fill-white stroke-[#4855DC] stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <circle cx="12" cy="12" r="10" />
                                <path d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z" stroke-linejoin="round" />
                                <path d="M21 15H3" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 9H3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="my-1.5">
                            <h2 class="text-2xl font-bold">{ total_domain }</h2>
                        </div>

                        <div>
                            <p class="mt-1 font-sans text-sm font-medium text-gray-500">{ t('Active Domains') }</p>
                        </div>
                    </a>

                    <a href="{ route('user.service.list') }" use:inertia={{ prefetch: true }} class="w-full rounded-lg bg-gray-100 p-5 aspect">
                        <div class="h-6">
                            <svg class="h-full fill-white stroke-[#4855DC] stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M12.5 8L10 12H14L11.5 16" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M21.011 14.1391C21.5329 13.9955 21.7939 13.9237 21.8969 13.7864C22 13.6491 22 13.4282 22 12.9865V11.0136C22 10.5719 22 10.351 21.8969 10.2137C21.7938 10.0764 21.5329 10.0046 21.011 9.86099C19.0606 9.32431 17.8399 7.24382 18.3433 5.26681C18.4817 4.72311 18.5509 4.45126 18.4848 4.29182C18.4187 4.13238 18.2291 4.0225 17.8497 3.80275L16.125 2.80363C15.7528 2.588 15.5667 2.48018 15.3997 2.50314C15.2326 2.5261 15.0442 2.71792 14.6672 3.10157C13.208 4.58689 10.7936 4.58683 9.33434 3.10147C8.95743 2.71782 8.76898 2.526 8.60193 2.50304C8.43489 2.48008 8.24877 2.5879 7.87653 2.80353L6.15184 3.80266C5.77253 4.02239 5.58287 4.13226 5.51678 4.29168C5.45068 4.4511 5.51987 4.72298 5.65825 5.26674C6.16137 7.2438 4.93972 9.32435 2.98902 9.86101C2.46712 10.0046 2.20617 10.0764 2.10308 10.2137C2 10.351 2 10.5718 2 11.0136V12.9865C2 13.4282 2 13.6491 2.10308 13.7864C2.20615 13.9237 2.46711 13.9955 2.98902 14.1391C4.9394 14.6758 6.16008 16.7563 5.65672 18.7333C5.51829 19.277 5.44907 19.5488 5.51516 19.7083C5.58126 19.8677 5.77092 19.9776 6.15025 20.1973L7.87495 21.1965C8.24721 21.4121 8.43334 21.5199 8.6004 21.497C8.76746 21.474 8.95588 21.2821 9.33271 20.8985C10.7927 19.4119 13.2088 19.4119 14.6689 20.8984C15.0457 21.2821 15.2341 21.4739 15.4012 21.4969C15.5682 21.5198 15.7544 21.412 16.1266 21.1964L17.8513 20.1972C18.2307 19.9775 18.4204 19.8676 18.4864 19.7081C18.5525 19.5487 18.4833 19.2768 18.3448 18.7332C17.8412 16.7563 19.0609 14.6758 21.011 14.1391Z" stroke-linecap="round"></path>
                            </svg>
                        </div>
                        <div class="my-1.5">
                            <h2 class="text-2xl font-bold">{ total_service }</h2>
                        </div>

                        <div>
                            <p class="mt-1 font-sans text-sm font-medium text-gray-500">{ t('Active Services') }</p>
                        </div>
                    </a>

                    <a href="{ route('user.invoice.list') }" use:inertia={{ prefetch: true }} class="w-full rounded-lg bg-gray-100 p-5 aspect">
                        <div class="h-6">
                            <svg class="h-full fill-white stroke-[#4855DC] stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="my-1.5">
                            <h2 class="text-2xl font-bold">{ total_invoice }</h2>
                        </div>

                        <div>
                            <p class="mt-1 font-sans text-sm font-medium text-gray-500">{ t('Pending Invoices') }</p>
                        </div>
                    </a>

                    

                    <div class="col-span-full w-full rounded-lg bg-gray-100 mt-2 sm:mt-4">
                        <div class="flex justify-between px-5 py-3">
                            <h5>{ t('Register New Domain') }</h5>
                            <svg class="size-4.5 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M10.5 6.75C10.5 4.67893 8.82107 3 6.75 3C4.67893 3 3 4.67893 3 6.75C3 8.82107 4.67893 10.5 6.75 10.5C8.82107 10.5 10.5 8.82107 10.5 6.75Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 17.25C21 15.1789 19.3211 13.5 17.25 13.5C15.1789 13.5 13.5 15.1789 13.5 17.25C13.5 19.3211 15.1789 21 17.25 21C19.3211 21 21 19.3211 21 17.25Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.5 17.25C10.5 15.1789 8.82107 13.5 6.75 13.5C4.67893 13.5 3 15.1789 3 17.25C3 19.3211 4.67893 21 6.75 21C8.82107 21 10.5 19.3211 10.5 17.25Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M17.25 3V10.5M21 6.75L13.5 6.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="px-2 pb-2">
                            <form action="" class="domain-form">
                                <div class="mt-4 flex flex-col items-center gap-2 sm:flex-row sm:gap-3 bg-white rounded-lg p-2">
                                    <div class="w-full">
                                        <label for="domain" class="sr-only">Domain</label>
                                        <input type="text" id="domain" name="domain" class="py-2.5 sm:py-3 px-4 block w-full border-transparent rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="{ t('Domain name or keyword') }" required>
                                    </div>
                                    <button type="submit" class="w-full sm:w-auto whitespace-nowrap p-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none" href="#">
                                        Register
                                    </button>
                                </div>
                            </form>     
                        </div>

                    </div>

                    <div class="col-span-full sm:col-span-2 w-full rounded-lg bg-gray-100 mt-2 sm:mt-4">
                        <div class="flex justify-between px-5 py-3">
                            <h5>{ t('Domains Expiring Soon') }</h5>
                            <svg class="size-4.5 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M16 2V6M8 2V6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 10H21" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <ul class="flex flex-col justify-end text-start px-2 pb-2 -space-y-px">
                            <li class="flex items-center gap-x-2 p-3 text-sm bg-white border border-gray-200 text-gray-800 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                <div class="w-full flex justify-between truncate">
                                <span class="me-3 flex-1 w-0 truncate">
                                    Loading...
                                </span>
                                <button type="button" class="flex items-center gap-x-2 text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 whitespace-nowrap">
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    Renew
                                </button>
                                </div>
                            </li>
                            <li class="flex items-center gap-x-2 p-3 text-sm bg-white border border-gray-200 text-gray-800 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                <div class="w-full flex justify-between truncate">
                                <span class="me-3 flex-1 w-0 truncate">
                                    Loading
                                </span>
                                <button type="button" class="flex items-center gap-x-2 text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 whitespace-nowrap">
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    Renew
                                </button>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <div class="col-span-full sm:col-span-2 w-full rounded-lg bg-gray-100 mt-2 sm:mt-4">
                        <div class="flex justify-between px-5 py-3">
                            <h5>{ t('Overdue Invoices') }</h5>
                            <svg class="size-4.5 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M16 2V6M8 2V6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 10H21" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="text-start px-2 pb-2 -space-y-px">
                            <div class="bg-white border p-3 border-gray-200 rounded-lg">
                                <p class="text-sm text-gray-800">You have { total_overdue.total } overdue invoices with a total balance due of { showAmount(total_overdue.totalDue) }.</p>
                                <p class="text-sm text-gray-800">Pay now to avoid any interruptions in service</p>
                                <p class="text-sm text-gray-800"><a href="{ route('user.invoice.list') }" use:inertia={{ prefetch: true }} class="text-[#4855DC]">Click here</a> to pay</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-full sm:col-span-2 w-full rounded-lg bg-gray-100 mt-2 sm:mt-4 hidden">
                        <div class="flex justify-between px-5 py-3">
                            <h5>{ t('Domains Expiring Soon') }</h5>
                            <svg class="size-4.5 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M16 2V6M8 2V6" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 10H21" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <ul class="flex flex-col justify-end text-start px-2 pb-2 -space-y-px">
                            <li class="flex items-center gap-x-2 p-3 text-sm bg-white border border-gray-200 text-gray-800 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                <div class="w-full flex justify-between truncate">
                                <span class="me-3 flex-1 w-0 truncate">
                                    resume_web_ui_developer.csv
                                </span>
                                <button type="button" class="flex items-center gap-x-2 text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 whitespace-nowrap">
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                        <polyline points="7 10 12 15 17 10"></polyline>
                                        <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    Renew
                                </button>
                                </div>
                            </li>
                            <li class="flex items-center gap-x-2 p-3 text-sm bg-white border border-gray-200 text-gray-800 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                                <div class="w-full flex justify-between truncate">
                                <span class="me-3 flex-1 w-0 truncate">
                                    coverletter_web_ui_developer.pdf
                                </span>
                                <button type="button" class="flex items-center gap-x-2 text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 whitespace-nowrap">
                                    <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="7 10 12 15 17 10"></polyline>
                                    <line x1="12" x2="12" y1="15" y2="3"></line>
                                    </svg>
                                    Download
                                </button>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </section>


</svelte:component>