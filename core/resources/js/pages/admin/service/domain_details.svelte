<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import seo  from '@/js/components/seo.svelte';
    import { format_date, permit, date_picker, get_amount } from '@/js/stores/helpers';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import SlimSelect from 'slim-select';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: domain = $page.props.domain;
    $: users = $page.props.users;
    $: tlds = $page.props.tlds;
    $: statuses = $page.props.statuses;
    $: registrars = $page.props.registrars;

    $: form = useForm({
        id: domain.id,
        reg_date: format_date(domain.reg_date),
        expiry_date: format_date(domain.expiry_date),
        next_due_date: format_date(domain.next_due_date),
        next_invoice_date: format_date(domain.next_invoice_date),
        domain: domain.domain,
        user_id: domain.user_id,
        invoice: domain.invoice.toString(),
        tld: domain.domain_setup_id,
        register_id: domain.register_id,
        status: domain.status,
        first_payment_amount: get_amount(domain.first_payment_amount),
        recurring_amount: get_amount(domain.recurring_amount),
        reg_period: domain.reg_period,
        ns1: domain.ns1,
        ns2: domain.ns2,
        ns3: domain.ns3,
        ns4: domain.ns4,
        id_protection: domain.id_protection,
        admin_notes: domain.admin_notes
    })

    //$: console.log($form.invoice);

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.order.domain.update'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#extra')[0].close();
            }
        });
    }


    $: module_form = useForm({
        id: domain.id,
        domain_id: domain.id,
        module_type: '',
        ns1: domain.ns1,
        ns2: domain.ns2,
        ns3: domain.ns3,
        ns4: domain.ns4
    })

    function module_submit(e) {
        e.preventDefault()
        $module_form.post(route('admin.domain.module.command'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#register')[0].close();
                jq('#module')[0].close();
            }
        });
    }


    let reg, exp, due, inv;

    onMount(() => {
        date_picker(reg, v => $form.reg_date = v);
        date_picker(exp, v => $form.expiry_date = v);
        date_picker(due, v => $form.next_due_date = v);
        date_picker(inv, v => $form.next_invoice_date = v);

        "use strict";

        jq('.module_modal').on('click', function () {
            var modal = jq('#module');
            var module_name = jq(this).text();
            modal.find('.register_name').text(get_register_name());
            modal.find('.module_name').text(module_name);
            modal.find('input[name=module_type]').val(jq(this).data('module'));
            $module_form.module_type = jq(this).data('module');
        });

        jq('.register_modal').on('click', function () {
            $module_form.module_type = 1;
        });

        function get_register_name(){
            return jq('select[name=register_id]').find(":selected").text();
        }

        // Initialize Choices.js for each select with choices class
        new SlimSelect({
            select: '.slim',
            settings: {
                contentPosition: 'fixed',
                contentLocation: jq('#extra')[0],
                searchText: 'No user found',
                searchPlaceholder: 'Search users...'
            }
        });
    })


</script>

<svelte:component this={ seo } title={ page_title }></svelte:component>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(page_title) }">
        {#if permit('admin.orders.details', $page)}
            <a href="{ route('admin.orders.details', domain.id) }" use:inertia={{ prefetch: true }} class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke-linecap="round"></path>
                    <path d="M6 6H22" stroke-linecap="round"></path>
                    <circle cx="6" cy="20" r="2" ></circle>
                    <circle cx="17" cy="20" r="2" ></circle>
                    <path d="M8 20L15 20" stroke-linecap="round"></path>
                    <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" stroke-linecap="round"></path>
                </svg>
                { t('Order') }
            </a>
        {/if}

        {#if permit('admin.invoices.domain.all', $page)}
            <a href="{ route('admin.invoices.domain.all', domain.id) }" use:inertia={{ prefetch: true }} class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Invoices') }
            </a>
        {/if}

        <button command="show-modal" commandfor="extra" type="button" class="text-indigo-700 border border-indigo-700 hover:bg-indigo-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-4 h-4 me-2 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M11.992 12H12.001" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.9842 16H11.9932" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.9998 8H12.0088" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M2.48438 12C2.48438 7.52166 2.48438 5.28249 3.87562 3.89124C5.26686 2.5 7.50603 2.5 11.9844 2.5C16.4627 2.5 18.7019 2.5 20.0931 3.89124C21.4844 5.28249 21.4844 7.52166 21.4844 12C21.4844 16.4783 21.4844 18.7175 20.0931 20.1088C18.7019 21.5 16.4627 21.5 11.9844 21.5C7.50603 21.5 5.26686 21.5 3.87562 20.1088C2.48438 18.7175 2.48438 16.4783 2.48438 12Z" ></path>
            </svg>
            { t('Extra') }
        </button>
    </svelte:component>

    {#if registrars.length > 0}
        <div class="bg-white border border-gray-200 rounded mb-8">
            <div class="relative px-8" data-hs-scroll-nav="">
                <nav class="hs-scroll-nav-body flex  flex-nowrap gap-x-5 overflow-x-auto snap-x snap-mandatory">
                    <button command="show-modal" commandfor="register" type="button" class="snap-start register_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z" />
                            <path d="M10 16V9C10 8.44772 10.4477 8 11 8H12.75C13.9926 8 15 9.00736 15 10.25C15 11.4926 13.9926 12.5 12.75 12.5H10M13 12.5L14.5 16" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Register') }
                    </button>
            
                    <button command="show-modal" commandfor="module" type="button" data-module="2" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Change NS') }
                    </button>

                    <button command="show-modal" commandfor="module" type="button" data-module="10" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M12.9999 17L14.0226 17.5944C14.5372 15.7277 16.5112 14.6199 18.4317 15.1201C19.4148 15.3761 20.1933 16.0039 20.65 16.806M21.9999 20L20.9773 19.4056C20.4627 21.2723 18.4887 22.3801 16.5682 21.8799C15.608 21.6298 14.8429 21.0251 14.3823 20.2496" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M21 13V11.5C21 7.02166 21 4.78249 19.6088 3.39124C18.2175 2 15.9783 2 11.5 2C7.02166 2 4.78249 2 3.39124 3.39124C2 4.78249 2 7.02166 2 11.5C2 15.9783 2 18.2175 3.39124 19.6088C4.61763 20.8351 6.50289 20.9805 10 20.9977H11" stroke-linecap="round"></path>
                            <path d="M2 11.5H21" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12.5 6.5L16.5 6.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <circle cx="7.75" cy="6.5" r="1.25" stroke-linecap="round" stroke-linejoin="round"></circle>
                            <circle cx="7.75" cy="16.5" r="1.25" stroke-linecap="round" stroke-linejoin="round"></circle>
                        </svg>
                        { t('Sync Domain') }
                    </button>

                    <button command="show-modal" commandfor="module" type="button" data-module="3" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">      
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M16 2V6M8 2V6" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M21 12C21 8.22876 21 6.34315 19.8284 5.17157C18.6569 4 16.7712 4 13 4H11C7.22876 4 5.34315 4 4.17157 5.17157C3 6.34315 3 8.22876 3 12V14C3 17.7712 3 19.6569 4.17157 20.8284C5.34315 22 7.22876 22 11 22"  stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M3 10H21" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M18.2671 18.7011L17 18V16.2668M21 18C21 20.2091 19.2091 22 17 22C14.7909 22 13 20.2091 13 18C13 15.7909 14.7909 14 17 14C19.2091 14 21 15.7909 21 18Z"  stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Renew') }
                    </button>

                    {#if permit('admin.order.domain.update', $page)}
                        <a href="{domain.register ? route('admin.order.domain.contact', domain.id) : 'javascript:void(0)' }" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                            <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <rect x="4" y="2" width="17.5" height="20" rx="4" ></rect>
                                <path d="M10.59 13.7408C9.96125 14.162 8.31261 15.0221 9.31674 16.0983C9.80725 16.624 10.3536 17 11.0404 17H14.9596C15.6464 17 16.1928 16.624 16.6833 16.0983C17.6874 15.0221 16.0388 14.162 15.41 13.7408C13.9355 12.7531 12.0645 12.7531 10.59 13.7408Z" ></path>
                                <path d="M15 9C15 10.1046 14.1046 11 13 11C11.8954 11 11 10.1046 11 9C11 7.89543 11.8954 7 13 7C14.1046 7 15 7.89543 15 9Z" ></path>
                                <path d="M5 6L2.5 6M5 12L2.5 12M5 18H2.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            { t('Modify Whois') }
                        </a>
                    {/if}

                    {#if !domain.id_protection}
                        <button command="show-modal" commandfor="module" type="button" data-module="5" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                            <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M16.5 22L16.5 14M12.5 18H20.5" stroke-linecap="round" />
                                <path d="M10.6748 21.9979C6.64007 22.0953 3.5 18.8058 3.5 14.999C3.5 11.1335 6.69664 8 10.6399 8C13.0662 8 15.2098 9.18634 16.5 10.9995" stroke-linecap="round" />
                                <path d="M15 9V6.5C15 4.01472 12.9853 2 10.5 2C8.01472 2 6 4.01472 6 6.5V9.5" stroke-linecap="round" />
                            </svg>
                            { t('Enable Privacy') }
                        </button>
                    {:else}
                        <button command="show-modal" commandfor="module" type="button" data-module="6" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                            <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M11 22C7.06358 22.0975 4 18.8075 4 15C4 11.134 7.11877 8 10.966 8C13.5444 8 15.7956 9.4077 17 11.5" stroke-linecap="round"></path>
                                <path d="M15.5 9.5V6.5C15.5 4.01472 13.4853 2 11 2C8.51472 2 6.5 4.01472 6.5 6.5V9.5" stroke-linecap="round"></path>
                                <path d="M12 17H20" stroke-linecap="round"></path>
                            </svg>
                            { t('Disable Privacy') }
                        </button>
                    {/if}
                </nav>

                <button type="button" class="hs-scroll-nav-prev hs-scroll-nav-disabled:opacity-50 hs-scroll-nav-disabled:pointer-events-none absolute inset-y-0 start-0 w-8 inline-flex justify-center items-center text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-s-lg">
                    <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                        </svg>
                    </span>
                    <span class="sr-only">Previous</span>
                </button>
                <button type="button" class="hs-scroll-nav-next hs-scroll-nav-disabled:opacity-50 hs-scroll-nav-disabled:pointer-events-none absolute inset-y-0 end-0 w-8 inline-flex justify-center items-center text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-e-lg">
                    <span class="sr-only">Next</span>
                    <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    {/if}


    <div class="bg-white border border-gray-200 rounded p-4">
        <form onsubmit="{ submit }">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                <div class="">
                    <label for="reg_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Registration Date') }</label>
                    <input type="text" bind:this={reg} bind:value={$form.reg_date} id="reg_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="expiry_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Expiry Date') }</label>
                    <input type="text" bind:this={exp} bind:value={$form.expiry_date} id="expiry_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="next_due_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Next Due Date') }</label>
                    <input type="text" bind:this={due} bind:value={$form.next_due_date} id="next_due_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="next_invoice_date" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Next Invoice Date') }</label>
                    <input type="text" bind:this={inv} bind:value={$form.next_invoice_date} id="next_invoice_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="domain" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Domain') }</label>
                    <input type="text" bind:value={$form.domain} id="domain" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="register_id" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Registrar') }</label>
                    <select bind:value={$form.register_id} id="register_id" name="register_id" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                        <option value="">{ t('Select One') }</option>
                        {#each registrars as registrar}
                            <option value={ registrar.id }> { registrar.name }</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="status" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                    <select bind:value={$form.status} id="status" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                        <option value="">{ t('Select One') }</option>
                        {#each Object.entries(statuses) as [key, value]}
                            <option value={ +key }>{ value }</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="first_payment_amount" class="block mb-1.5 text-sm font-semibold text-gray-600">{ t('First Payment Amount') }</label>
                    <div class="flex rounded-md">
                        <input type="number" bind:value={$form.first_payment_amount} id="first_payment_amount" step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                        <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_text }</span>
                    </div>
                </div>
                <div class="">
                    <label for="recurring_amount" class="block mb-1.5 text-sm font-semibold text-gray-600">{ t('Recurring Amount') }</label>
                    <div class="flex rounded-md">
                        <input type="number" bind:value={$form.recurring_amount} id="recurring_amount"  step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                        <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_text }</span>
                    </div>
                </div>
                <div class="">
                    <label for="reg_period" class="block mb-1.5 text-sm font-semibold text-gray-600">{ t('Registration Period') }</label>
                    <div class="flex rounded-md">
                        <input type="number" bind:value={$form.reg_period} id="reg_period" step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                        <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ t('Years') }</span>
                    </div>
                </div>
                <div class="">
                    <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 1') }</label>
                    <input type="text" id="ns1" bind:value={$form.ns1} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="ns2" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 2') }</label>
                    <input type="text" id="ns2" bind:value={$form.ns2} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="ns3" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 3') }</label>
                    <input type="text" id="ns3" bind:value={$form.ns3} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="">
                    <label for="ns4" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 4') }</label>
                    <input type="text" id="ns4" bind:value={$form.ns4} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div>
                    <label for="id_protection" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('ID Protection') }</label>
                    <label class="inline-block w-full cursor-pointer">
                        <input type="checkbox" bind:checked={$form.id_protection} id="id_protection" class="peer hidden" />
                        <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                            <span class="enable">{ t('Disabled') }</span>
                            <span class="disable hidden">{ t('Enabled') }</span>
                        </div>
                    </label>
                </div>
                <div class="">
                    <label for="admin_notes" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Description') }</label>
                    <textarea id="admin_notes" bind:value={$form.admin_notes} rows="1" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                {#if permit('admin.order.domain.update', $page)}
                    <div class="col-span-full mt-2">
                        <button type="submit" disabled={$form.processing} class="col-span-full mt-3 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-3 text-sm font-semibold text-white hover:bg-blue-500">
                            {#if $form.processing}
                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                </svg>
                                { t('Loading') }...
                            {:else}
                                { t('Submit') }
                            {/if}
                        </button>
                    </div>
                {/if}
            </div>
        </form>
    </div>

    <el-dialog>
        <dialog id="register" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={module_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1 h-">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">{ t('Register Domain') }</h3>
                                    <div class="max-h-[70vh] sm:max-h-[65vh] overflow-x-hidden overflow-y-auto">
                                        <div class="w-full mt-5">
                                            <label for="registrar" class="block mb-2 text-sm font-medium text-gray-500">{ t('Domain Registrar') }</label>
                                            <input type="text" value="{domain.register.name}" id="registrar" disabled class="bg-gray-200 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="domain" class="block mb-2 text-sm font-medium text-gray-500">{ t('Domain Name') }</label>
                                            <input type="text" value="{domain.domain}" id="domain" disabled class="bg-gray-200 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="reg_period" class="block mb-2 text-sm font-medium text-gray-500">{ t('Registration Period') }</label>
                                            <div class="flex rounded-md">
                                                <input type="number" value="{domain.reg_period}" id="reg_period" disabled step="any" class="bg-gray-200 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" />
                                                <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ t('Years') }</span>
                                            </div>
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="ns1" class="block mb-2 text-sm font-medium text-gray-500">{ t('Nameserver 1') }</label>
                                            <input type="text" bind:value={$module_form.ns1} id="ns1" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="ns2" class="block mb-2 text-sm font-medium text-gray-500">{ t('Nameserver 2') }</label>
                                            <input type="text" bind:value={$module_form.ns2} id="ns2" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="ns3" class="block mb-2 text-sm font-medium text-gray-500">{ t('Nameserver 3') }</label>
                                            <input type="text" bind:value={$module_form.ns3} id="ns3" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="ns4" class="block mb-2 text-sm font-medium text-gray-500">{ t('Nameserver 4') }</label>
                                            <input type="text" bind:value={$module_form.ns4} id="ns3" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$module_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $module_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Loading') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="register" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="extra" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1 h-">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">{ t('Extra') }</h3>
                                    <div class="max-h-[70vh] sm:max-h-[65vh] overflow-x-hidden overflow-y-auto">
                                        <div class="w-full mt-3">
                                            <label for="user_id" class="block mb-2 text-sm font-medium text-gray-500">Owner</label>
                                            <select id="user_id" bind:value={$form.user_id} style="background-color: #f9fafb; border: 1px solid #d1d5db; color: #4b5563; font-size: 0.875rem; border-radius: 0.5rem; width: 100%; padding: 0.625rem;" class="slim" required>
                                                {#each users as user}
                                                    <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" value="{ user.id }">{ user.email }</option>
                                                {/each}
                                            </select>
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="invoice" class="block mb-2 text-sm font-medium text-gray-500">Invoice</label>
                                            <select id="invoice" bind:value={$form.invoice} class="bg-gray-50 border border-gray-300 text-gray-600 placeholder:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                                                <option value="0">Allow</option>
                                                <option value="1">Disallow</option>
                                            </select>
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="tld" class="block mb-2 text-sm font-medium text-gray-500">TLD</label>
                                            <select id="tld" bind:value={$form.tld} class="choices bg-gray-50 border border-gray-300 text-gray-600 placeholder:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                                                {#each tlds as tld}
                                                    <option value="{ tld.id }">{ tld.extension }</option>
                                                {/each}
                                            </select>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Loading') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="extra" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="module" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={module_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Confirm Register Command') }</h3>
                                    <div class="mt-2">
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure you want to run the') } <span class="module_name text-blue-600 font-medium"></span> { t('command request to') } <span class="register_name text-blue-600 font-medium"></span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$module_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $module_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                {/if}
                                { t('Yes') }
                            </button>
                            <button type="button" command="close" commandfor="confirm" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

</svelte:component>