<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount, billing_cycle, module_logo } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import { onMount } from "svelte";

    $: page_title = $page.props.page_title;
    $: service = $page.props.service;
    $: product = $page.props.product;
    $: has_account = $page.props.has_account;
    $: account_summary = $page?.props?.account_summary || {};
    $: server_group = $page.props.server_group;
    $: server = $page.props.server;
    $: disk_usage = $page.props.disk_usage?.toString().replace('%', '') || 0;

    $: invoice_overdue = $page.props.invoice_overdue;

    $: login_form = useForm({})

    function login(e) {
        e.preventDefault()
        $login_form.get(route('user.login.hosting', service.id),{
            preserveScroll: true,
            replace: true,
            preserveState: false,
            preserveUrl: false,
        });
    }
    

    $: cancel_form = useForm({
        service_id: service.id,
        renew_year: ''
    })

    function renew_submit(e) {
        e.preventDefault()
        $cancel_form.post( route('shopping.cart.domain.renew'), {
            preserveScroll: true,
        })
    }


    onMount(() => {
        "use strict";
        if ($page.props.session.login_url) window.open($page.props.session.login_url, '_blank');
    })
</script>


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
            <div class="hidden xl:block w-[260px] shadow bg-gray-100 rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
                <h2 class="text-lg font-medium mb-4">{ t('Actions') }</h2>
                <ul class="space-y-2 text-sm">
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
                {#if invoice_overdue}
                    <div class="bg-gray-100 border border-red-400 text-sm text-gray-600 rounded-lg p-4 mb-5" role="alert" tabindex="-1" aria-labelledby="hs-link-on-right-label">
                        <div class="flex items-center ">
                            <div class="shrink-0">
                                <svg class="shrink-0 size-4 mt-0.5 stroke-red-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                            </div>
                            <div class="flex-1 flex items-cecnter justify-between ms-2">
                                <p id="hs-link-on-right-label" class="text-sm">
                                    You have an overdue invoice.
                                </p>
                                <p class="text-sm mt-0 md:ms-6">
                                    <a href="{ route('user.invoice.view', invoice_overdue.id) }" use:inertia={{ prefetch: true }}  class="text-white bg-red-400 p-1.5 rounded-md hover:bg-red-500 focus:outline-hidden focus:text-gray-500 font-medium whitespace-nowrap">
                                        Details
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                {/if}


                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div class="bg-gray-100 rounded-lg p-6">
                        {#if !product.server_group_id}
                            <div class="flex justify-center rounded-full mb-4">
                                <svg class="size-10 stroke-[1.5] stroke-[#141B34] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                    <path d="M18.5 3H5.5C5.03534 3 4.80302 3 4.60982 3.03843C3.81644 3.19624 3.19624 3.81644 3.03843 4.60982C3 4.80302 3 5.03534 3 5.5C3 5.96466 3 6.19698 3.03843 6.39018C3.19624 7.18356 3.81644 7.80376 4.60982 7.96157C4.80302 8 5.03534 8 5.5 8H18.5C18.9647 8 19.197 8 19.3902 7.96157C20.1836 7.80376 20.8038 7.18356 20.9616 6.39018C21 6.19698 21 5.96466 21 5.5C21 5.03534 21 4.80302 20.9616 4.60982C20.8038 3.81644 20.1836 3.19624 19.3902 3.03843C19.197 3 18.9647 3 18.5 3Z" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M18.5 11H5.5C5.03534 11 4.80302 11 4.60982 11.0384C3.81644 11.1962 3.19624 11.8164 3.03843 12.6098C3 12.803 3 13.0353 3 13.5C3 13.9647 3 14.197 3.03843 14.3902C3.19624 15.1836 3.81644 15.8038 4.60982 15.9616C4.80302 16 5.03534 16 5.5 16H18.5C18.9647 16 19.197 16 19.3902 15.9616C20.1836 15.8038 20.8038 15.1836 20.9616 14.3902C21 14.197 21 13.9647 21 13.5C21 13.0353 21 12.803 20.9616 12.6098C20.8038 11.8164 20.1836 11.1962 19.3902 11.0384C19.197 11 18.9647 11 18.5 11Z" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M12 19V21M5 21H19" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6 13.5H6.01" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M6 5.5H6.01" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9 13.5H9.01" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M9 5.5H9.01" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </div>
                            <h3 class="text-center">{ service.product.name }</h3>
                            <h4 class="text-center">{ service.product.service_category.name}</h4>
                            <span class="text-center block">
                                {@html service.show_status}
                            </span>

                            {#if service.status == 1}
                                <button type="button" class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-hidden">
                                    { t('Request Cancellation') }
                                </button>
                            {/if}
                            {#if service.cancel_request && service.cancel_request.status == 2}
                                <small class="text-center w-full block mt-2 text-red-600">
                                    { t('There is an outstanding cancellation request for this product/service') }
                                </small>
                            {/if}
                        {:else}
                            {#if service.status == 1}
                                <div class="flex justify-between mb-3">
                                    <h4>{ product.name }</h4>
                                    {@html service.show_status}
                                </div>
                                <em>{ product.service_category.name }</em>
                                {#if service.domain}
                                    <a class="text-sm text-blue-600 block mb-3.5" href="http://{ service.domain }" target="_blank">www.{ service.domain }</a>
                                {/if}

                                {@html module_logo(server.group.type)}
                                 
                                <div class="w-full flex justify-between items-center">
                                    <div class="block mt-4">
                                        <a href="http://{ service.domain }" target="_blank" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-md border border-transparent bg-green-600 text-white hover:bg-green-700 focus:outline-hidden focus:bg-green-700 disabled:opacity-50 disabled:pointer-events-none">
                                            { t('Visit Website') }
                                        </a>
                                        {#if has_account}
                                            <button on:click={login} type="button" class="py-2 px-3 inline-flex items-center gap-x-2 text-sm font-medium rounded-md border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none">
                                                { t('Login to ' + (server_group?.get_type ?? 'Control Panel')) }
                                                <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M5 12h14"></path>
                                                    <path d="m12 5 7 7-7 7"></path>
                                                </svg>
                                            </button>
                                        {/if}
                                    </div>
                                </div>
                               
                            {:else if service.status == 2}
                                <div class="bg-yellow-50 border border-yellow-200 text-sm text-yellow-800 rounded-lg p-4" role="alert" tabindex="-1">
                                    <div class="flex">
                                        <div class="shrink-0">
                                            <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                                <path d="M12 9v4"></path>
                                                <path d="M12 17h.01"></path>
                                            </svg>
                                        </div>
                                        <div class="ms-4">
                                            <h3 class="text-sm font-semibold text-yellow-800">
                                                { t('Pending') }
                                            </h3>
                                            <div class="mt-1 text-base text-yellow-700">
                                                <small class="block">{ t('This hosting package is currently Pending') }</small>
                                                <small>{ t('You cannot begin using this hosting account until it is activated') }</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {:else if service.status == 3}
                                <div class="bg-yellow-50 border border-yellow-200 text-sm text-yellow-800 rounded-lg p-4" role="alert" tabindex="-1">
                                    <div class="flex">
                                        <div class="shrink-0">
                                            <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                                <path d="M12 9v4"></path>
                                                <path d="M12 17h.01"></path>
                                            </svg>
                                        </div>
                                        <div class="ms-4">
                                            <h3 class="text-sm font-semibold text-yellow-800">
                                                { t('Suspended') }
                                            </h3>
                                            <div class="mt-1 text-base text-yellow-700">
                                                <small class="block">{ t('This hosting package is currently Suspended') }</small>
                                                <small>{ t('You cannot begin using this hosting account until it is reactivated') }</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {:else if service.status == 4}
                                <div class="bg-red-50 border border-red-200 text-sm text-red-800 rounded-lg p-4" role="alert" tabindex="-1">
                                    <div class="flex">
                                        <div class="shrink-0">
                                            <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                                <path d="M12 9v4"></path>
                                                <path d="M12 17h.01"></path>
                                            </svg>
                                        </div>
                                        <div class="ms-4">
                                            <h3 class="text-sm font-semibold text-red-800">
                                                { t('Terminated') }
                                            </h3>
                                            <div class="mt-1 text-base text-red-700">
                                                <small class="block">{ t('This hosting package is currently Terminated') }</small>
                                                <small>{ t('You cannot use this hosting account again') }</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {:else if service.status == 5}
                                <div class="bg-yellow-50 border border-yellow-200 text-sm text-yellow-800 rounded-lg p-4" role="alert" tabindex="-1">
                                    <div class="flex">
                                        <div class="shrink-0">
                                            <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                                <path d="M12 9v4"></path>
                                                <path d="M12 17h.01"></path>
                                            </svg>
                                        </div>
                                        <div class="ms-4">
                                            <h3 class="text-sm font-semibold text-yellow-800">
                                                { t('Cancelled') }
                                            </h3>
                                            <div class="mt-1 text-base text-yellow-700">
                                                <small class="block">{ t('This hosting package is currently Cancelled') }</small>
                                                <small>{ t('You cannot begin using this hosting account until it is activated') }</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            {/if}
                        {/if}
                    </div>


                    <div class="bg-gray-100 rounded-lg p-6">
                        {#if server_group.type == 1 && disk_usage}
                            <div class="flex justify-between">
                                <div class="relative size-40">
                                    <svg class="rotate-[135deg] size-full" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg">
                                    
                                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-current text-purple-200" stroke-width="1" stroke-dasharray="100 100"></circle>

                                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-current text-purple-600" stroke-width="2" stroke-dasharray="{disk_usage} 100"></circle>
                                    </svg>

                        
                                    <div class="absolute top-1/2 start-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
                                        <span class="text-4xl font-bold text-purple-600">{ account_summary['diskused'] }</span>
                                        <span class="text-purple-600 block">{ t('Used') }</span>
                                    </div>
                                </div>

                                <div class="relative size-40">
                                    <svg class="rotate-[135deg] size-full" viewBox="0 0 36 36" xmlns="http://www.w3.org/2000/svg">
                                        <!-- Background Circle (Gauge) -->
                                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-current text-green-200" stroke-width="1" stroke-dasharray="100 100" stroke-linecap="round"></circle>

                                        <!-- Gauge Progress -->
                                        <circle cx="18" cy="18" r="16" fill="none" class="stroke-current text-green-500" stroke-width="2" stroke-dasharray="56.25 100" stroke-linecap="round"></circle>
                                    </svg>

                                    <!-- Value Text -->
                                    <div class="absolute top-1/2 start-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
                                        <span class="text-4xl font-bold text-green-600">75%</span>
                                        <span class="text-green-600 block">Score</span>
                                    </div>
                                </div>
                            </div>
                        {/if}
                    </div>


                    <div class="col-span-full bg-gray-100 rounded-lg p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <h6 class="text-base font-medium mb-1">{ t('Domain Name') }</h6>
                                <span class="text-blue-600 text-sm"><a href="http://{ service.domain }" target="_blank">{ service.domain }</a></span>
                            </div>
                            <div>
                                <h6 class="text-base font-medium mb-1">{ t('Registration Date') }</h6>
                                <span class="text-gray-600 text-sm">{ service.reg_date ? dt.fromISO(service.reg_date).toFormat('dd LLL yyyy hh:mm a') : 'N/A' }</span>
                            </div>
                            <div>
                                <h6 class="text-base font-medium mb-1">{ t('First Payment Amount') }</h6>
                                <span class="text-gray-600 text-sm">{ showAmount(service.first_payment_amount) }</span>
                            </div>
                            {#if service.billing !== 1}
                                <div>
                                    <h6 class="text-base font-medium mb-1">{ t('Recurring Amount') }</h6>
                                    <span class="text-gray-600 text-sm">{ showAmount(service.recurring_amount) }</span>
                                </div>
                            {/if}
                            <div>
                                <h6 class="text-base font-medium mb-1">{ t('Billing Cycle') }</h6>
                                <span class="text-gray-600 text-sm">{ billing_cycle(service.billing_cycle, true)?.show_text }</span>
                            </div>
                            <div>
                                <h6 class="text-base font-medium mb-1">{ t('Next Due Date') }</h6>
                                <span class="text-gray-600 text-sm">
                                    {#if service.billing_cycle == 0}
                                        { t('N/A') }
                                    {:else}
                                        { service.next_due_date ? dt.fromISO(service.next_due_date).toFormat('dd LLL yyyy hh:mm a') : 'N/A' }
                                    {/if}
                                </span>
                            </div>
                        </div>
                    </div>

                    {#if product.product_type == 3}
                        <div class="col-span-full bg-gray-100 rounded-lg p-6">
                            <h3 class="text-center text-lg mb-4">{t('Server Information')}</h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <h6 class="text-base font-medium mb-1">{ t('Hostname') }</h6>
                                    <span class="text-blue-600 text-sm"><a href="http://{ service.domain }" target="_blank">{ service.domain }</a></span>
                                </div>
                                <div>
                                    <h6 class="text-base font-medium mb-1">{ t('Primary IP') }</h6>
                                    <span class="text-gray-600 text-sm">{ service.dedicated_ip ?? 'N/A' }</span>
                                </div>
                                <div>
                                    <h6 class="text-base font-medium mb-1">{ t('Nameservers') }</h6>
                                    <span class="text-gray-600 text-sm">{ service.ns1 ?? 'N/A' }, { service.ns2 ?? 'N/A' }</span>
                                </div>
                                <div>
                                    <h6 class="text-base font-medium mb-1">{ t('Assigned IPs') }</h6>
                                    <span class="text-gray-600 text-sm">{@html service.assigned_ips }</span>
                                </div>
                            </div>
                        </div>
                    {/if}
                </div>
            </div>
        </div>
    </section>
</svelte:component>