<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { permit, showAmount, billing_cycle, str_limit } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import { onMount } from 'svelte';
    import seo  from '@/js/components/seo.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { default as jq } from 'jquery';

    $: title  = $page.props.title;
    $: order  = $page.props.order;
    $: hostings = order.hostings;
    $: domains  = order.domains;
    $: invoice  = order.invoice;
    $: domain_registers = $page.props.domain_registers;

    $: console.log(hostings);

    $: notes_form = useForm({
        order_id: order.id,
        admin_notes: order.admin_notes
    });

    function submit(e) {
        e.preventDefault()
        $notes_form.post(route('admin.order.notes'),{
            preserveScroll: true,
        });
    }

    $: order_form = useForm({
        order_id: order.id,
        hostings: hostings.reduce((acc, h) => {
            acc[h.id] = { 
                username: h.username, 
                password: h.password, 
                server_id: h.server_id, 
                run_create_module: true, 
                send_email: true
            };
            return acc;
        }, {}),
        domains: domains.reduce((acc, d) => {
            acc[d.id] = { 
                register: d.domain_register_id, 
                domain_register: true, 
                send_email: true 
            };
            return acc;
        }, {})
    });

    function order_submit(e) {
        e.preventDefault()
        $order_form.post(route('admin.order.accept'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#accept')[0].close();
            },
        });
    }


    $: cancel_form = useForm({
        order_id: order.id
    });

    function cancel_submit(e) {
        e.preventDefault()
        $order_form.post(route('admin.order.cancel'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#cancel')[0].close();
            },
        });
    }

    $: pending_form = useForm({
        order_id: order.id
    });

    function pending_submit(e) {
        e.preventDefault()
        $order_form.post(route('admin.order.mark.pending'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#pending')[0].close();
            },
        });
    }


    onMount(() => {
        "use strict";

        jq('.note').toggle();

        jq('.note_btn').on('click', function () {
            jq('.note').slideToggle(500);
        });
    });
</script>



<svelte:component this={ seo } title={ title }></svelte:component>


<style>
    @media (min-width: 640px) {
        .sm\:table-cell {
            display: table-cell;
        }
    }
    @media (min-width: 768px) {
        .md\:table-cell {
            display: table-cell;
        }
    }
</style>


<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        {#if order.status != 2}
            <button command="show-modal" commandfor="edit" type="button" class="text-yellow-400 border border-yellow-400 hover:bg-yellow-500 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C11.3151 2 10.6462 2.06886 10 2.20004M21.8 10C21.9311 10.6462 22 11.3151 22 12C22 12.6849 21.9311 13.3538 21.8 14M14 21.8C13.3538 21.9311 12.6849 22 12 22C11.3151 22 10.6462 21.9311 10 21.8M2.20004 14C2.06886 13.3538 2 12.6849 2 12C2 11.3151 2.06886 10.6462 2.20004 10M17.5 3.64702C18.6332 4.39469 19.6053 5.36678 20.353 6.5M20.353 17.5C19.6053 18.6332 18.6332 19.6053 17.5 20.353M6.5 20.353C5.36678 19.6053 4.39469 18.6332 3.64702 17.5M3.64702 6.5C4.39469 5.36678 5.36678 4.39469 6.5 3.64702" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Mark as Pending') }
            </button>
        {/if}
        <a href="{ route('admin.invoices.details', order.invoice.id) }" use:inertia={{ prefetch: true }} class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            { t('Invoice') }
        </a>
    </svelte:component>


    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white rounded-lg p-4">
            <ul class="flex flex-col divide-y divide-neutral-200">
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Order Status') }</span>
                    <span class="">{@html order.show_status}</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Order Date') }</span>
                    <span class="">{ dt.fromISO(order.created_at).toFormat('dd LLL yyyy hh:mm a') }</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Order') }</span>
                    <span class="text-indigo-700">#{ order.id }</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('User') }</span>
                    <span class="">
                        {#if order.user}
                            <a class="text-blue-600" href="{ route('admin.users.detail', order.user.id) }" use:inertia={{ prefetch: true }}>
                                { order.user.fullname }
                            </a>
                        {/if}
                    </span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('IP Address') }</span>
                    <span class="">
                        <a class="text-blue-600" href="https://extreme-ip-lookup.com/{ order.user.ip_address }" target="_blank">
                            { str_limit(order.ip_address) || 'N/A' }
                        </a>
                    </span>
                </li>
            </ul>
        </div>

        <div class="bg-white rounded-lg p-4">
            <ul class="flex flex-col divide-y divide-neutral-200">
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Amount') }</span>
                    <span>{ showAmount(order.amount) }</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Discount') }</span>
                    <span>{ showAmount(order.discount) }</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('After Discount') }</span>
                    <span>{ showAmount(order.after_discount) }</span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Invoice') }</span>
                    <span>
                        {#if permit('admin.invoices.details', $page)}
                            <a href="{ route('admin.invoices.details', order.invoice.id) }" use:inertia={{ prefetch: true }}>
                                #{ order.invoice.get_invoice_number }
                            </a>
                        {:else}
                            <a href="javascript:void(0)">
                                { order.invoice.get_invoice_number }
                            </a>
                        {/if}
                    </span>
                </li>
                <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                    <span class="font-semibold">{ t('Coupon Code') }</span>
                    <span>{ order.coupon || 'N/A' }</span>
                </li>
            </ul>
        </div>
    </div>


    {#if permit('admin.order.notes', $page)}
        <div class="my-4 flex justify-end">
            <button type="button" class="text-cyan-400 border border-cyan-400 hover:bg-cyan-500 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center note_btn">
                <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M13 3.5H11C7.70017 3.5 6.05025 3.5 5.02513 4.52513C4 5.55025 4 7.20017 4 10.5V15C4 18.2998 4 19.9497 5.02513 20.9749C6.05025 22 7.70017 22 11 22H14L20 16V10.5C20 7.20017 20 5.55025 18.9749 4.52513C17.9497 3.5 16.2998 3.5 13 3.5Z" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M8 14H11.5M8 10H16" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M20 16C17.1716 16 15.7574 16 14.8787 16.8787C14 17.7574 14 19.1716 14 22" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M16.5 2V5M7.5 2V5M12 2V5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
                { t('Admin Notes') }
            </button>
        </div>
        <div class="mb-4 note">
            <div class="md:col-span-9 bg-white rounded p-3">
                <div class="">
                    <h4 class="mb-2 border-b border-gray-200 pb-2 text-lg">{ t('Additional Information or Notes') }</h4>
                </div>

                <div class="mt-4">
                    <form onsubmit={submit} class="grid grid-cols-1 gap-4">
                        <div class="w-full mt-3">
                            <textarea id="admin_notes" bind:value={$notes_form.admin_notes} rows="4" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500" required></textarea>
                        </div>

                        <button type="submit" disabled={$notes_form.processing} class="mt-4 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">
                            {#if $notes_form.processing}
                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                </svg>
                                { t('Loading') }...
                            {:else}
                                { t('Submit') }
                            {/if}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    {/if}

    <form onsubmit={order_submit}>
        <div class="grid grid-cols-1">
            <div class="mt-8 flex flex-col">
                <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('Service') }</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Description') }</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Billing') }</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Amount') }</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Payment Status') }</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-4 text-right text-sm font-semibold text-gray-700 sm:pr-6">{ t('Status') }</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    {#each hostings as hosting}
                                        <tr>
                                            <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                                <span class="font-bold text-blue-600">
                                                        {#if permit('admin.order.hosting.details', $page)}
                                                            <a href="{ route('admin.order.hosting.details', hosting.id) }" use:inertia={{ prefetch: true }}>
                                                                { hosting.domain }
                                                            </a>
                                                        {:else}
                                                            <a href="javascript:void(0)">
                                                                { hosting.domain }
                                                            </a>
                                                        {/if}
                                                </span>
                                                <dl class="lg:hidden font-normal">
                                                    <dt class="sr-only sm:hidden">{ t('Description') }</dt>
                                                    <dd class="sm:hidden mt-1 truncate">
                                                        { hosting.product.service_category.name } - <br>
                                                        {#if permit('admin.product.update.page', $page)}
                                                            <a class="text-blue-600 " href="{ route('admin.product.update.page', hosting.product.id) }" target="_blank">
                                                                { hosting.product.name }
                                                            </a>
                                                        {:else}
                                                            <a href="javascript:void(0)">
                                                                { hosting.product.name }
                                                            </a>
                                                        {/if}
                                                    </dd>
                                                </dl>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                                <span>
                                                    { hosting.product.service_category.name} -
                                                    {#if permit('admin.product.update.page', $page)}
                                                        <a class="text-blue-600" href="{ route('admin.product.update.page', hosting.product.id) }" target="_blank">
                                                            { hosting.product.name }
                                                        </a>
                                                    {:else} 
                                                        <a href="javascript:void(0)">
                                                            { hosting.product.name }
                                                        </a>
                                                    {/if}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                                { billing_cycle(hosting.billing_cycle, true)?.show_text }
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                                { showAmount(hosting.recurring_amount) }
                                            </td>
                                            <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                                {@html hosting.invoice.show_status}
                                            </td>
                                            <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                {@html hosting.show_status}
                                            </td>
                                        </tr>
                                        {#if hosting.status == 2 && order.status == 2 && hosting.product.process !== 'manual'}
                                            <tr class="bg-gray-50">
                                                <td class="text-gray-400 p-5" colspan="100%">
                                                    <div class="grid grid-cols-12 gap-4">
                                                        <div class="col-span-6 md:col-span-4">
                                                            <label for="username" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Username') }</label>
                                                            <input type="text" bind:value={ $order_form.hostings[hosting.id].username } id="username" name="username-{hosting.id}" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                                        </div>
                                                        <div class="col-span-6 md:col-span-4">
                                                            <label for="password" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Password') }</label>
                                                            <input type="text" bind:value={ $order_form.hostings[hosting.id].password } id="password" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                                        </div>
                                                        <div class="col-span-12 md:col-span-4">
                                                            <label for="server-{ hosting.id }" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Server') }</label>
                                                            <select id="server-{ hosting.id }" bind:value={ $order_form.hostings[hosting.id].server_id } class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                                                <option value="">{ t('None') }</option>
                                                                {#each hosting.product?.server_group?.servers ?? [] as server}
                                                                    <option value={ server.id } selected={server.id === hosting.server_id }>
                                                                        { server.hostname } - { server.name }
                                                                    </option>
                                                                {/each}
                                                            </select>
                                                        </div>
                                                        <div class="col-span-12 md:col-span-4">            
                                                            <div class="flex items-center mt-2 md:mt-0">
                                                                <input type="checkbox" id="run_create_module-{ hosting.id }"  bind:checked={ $order_form.hostings[hosting.id].run_create_module } class="h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                                                                <label for="run_create_module-{ hosting.id }" class="ml-2 font-semibold text-gray-500 text-sm">{ t('Run Module Create') } </label>
                                                            </div>
                                                        </div>
                                                        {#if hosting.product.welcome_email !== 0}
                                                            <div class="col-span-12 md:col-span-4">
                                                                <div class="flex items-center mt-2 md:mt-0">
                                                                    <input type="checkbox" id="send_email-{ hosting.id }" bind:checked={ $order_form.hostings[hosting.id].send_email } class="h-4 w-4 text-blue-600 border-gray-300 rounded" />
                                                                    <label for="send_email-{ hosting.id }" class="ml-2 font-semibold text-gray-500 text-sm">{ t('Send Welcome Email') }</label>
                                                                </div>
                                                            </div>
                                                        {/if}
                                                    </div>
                                                </td>
                                            </tr>
                                        {/if}
                                    {/each}

                                    {#each domains as domain}
                                        <tr>
                                            <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                                <span class="font-bold text-blue-600">
                                                    {#if permit('admin.order.domain.details', $page)}
                                                        <a href="{ route('admin.order.domain.details', domain.id) }">{ t('Domain')}</a>
                                                    {:else}
                                                        <a href="javascript:void(0)">{ t('Domain')}</a>
                                                    {/if}
                                                </span>
                                            </td>
                                            <td class="whitespace-nowrap max-w-[300px] px-3 py-4 font-medium text-sm hidden sm:table-cell truncate">
                                                { t('Registration') } - { domain.domain }
                                                {#if domain.id_protection}
                                                    + { t('ID Protection') }
                                                {/if}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                                { domain.reg_period } { t('Year/s') }
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                                { showAmount(domain.recurring_amount) }
                                            </td>
                                            <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell"> 
                                                {@html invoice.show_status }
                                            </td>
                                            <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                {@html domain.show_status }
                                            </td>
                                        </tr>
                                        {#if domain.status === 2 && order.status === 2 && domain_registers}
                                            <tr class="bg-gray-50">
                                                <td class="text-gray-500 w-full p-5" colspan="100%">
                                                    <div class="grid grid-cols-12 gap-4 items-center">
                                                        
                                                        <!-- Register Select -->
                                                        <div class="col-span-12 md:col-span-4">
                                                            <label class="block font-semibold mb-1 text-sm text-gray-500" for="register-{domain.id}"> Register</label>
                                                            <select id="register-{domain.id}" bind:value={$order_form.domains[domain.id].register} class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-blue-300 focus:outline-none">
                                                                {#each domain_registers as register}
                                                                    <option value={register.id}>
                                                                        {register.name}
                                                                    </option>
                                                                {/each}
                                                            </select>
                                                        </div>

                                                        <!-- Send to Register Checkbox -->
                                                        <div class="col-span-12 md:col-span-3">
                                                            <div class="flex items-center mt-2 sm:mt-0">
                                                                <input  type="checkbox" id="domain_register-{domain.id}" bind:checked={ $order_form.domains[domain.id].domain_register } class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                                                                <label for="domain_register-{domain.id}" class="ml-2 font-semibold text-gray-500 text-sm"> Send to Register </label>
                                                            </div>
                                                        </div>

                                                        <!-- Send Email Checkbox -->
                                                        <div class="col-span-12 md:col-span-3">
                                                            <div class="flex items-center mt-2 sm:mt-0">
                                                                <input type="checkbox" id="send_domain_email-{domain.id}" bind:checked={ $order_form.domains[domain.id].send_email } class="h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                                                                <label for="send_domain_email-{domain.id}" class="ml-2 font-semibold text-gray-500 text-sm"> Send Email </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>

                                        {/if}
                                    {/each}
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            
        </div>

        {#if order.status === 2}
            <div class="flex justify-end space-x-2 mt-6">
                {#if permit('admin.order.cancel', $page)}
                    <button command="show-modal" commandfor="cancel" type="button" class="text-red-500 border border-red-500 hover:bg-red-600 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                        <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14.9994 15L9 9M9.00064 15L15 9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Cancel Order') }
                    </button>
                {/if}

                {#if permit('admin.order.accept', $page)}
                    <button command="show-modal" commandfor="accept" type="button" class="text-green-500 border border-green-500 hover:bg-green-600 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                        <svg class="w-3.5 h-3.5 me-2 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"  />
                            <path d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Accept Order') }
                    </button>
                {/if}
            </div>
        {/if}
    


        <el-dialog>
            <dialog id="accept" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
                <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

                <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
                <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                    <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                        <!-- svelte-ignore component_name_lowercase -->

                            <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                                <div class="sm:flex sm:items-start">
                                    <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                            <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                        <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Confirmation Alert!') }</h3>
                                        <div class="mt-2">
                                            <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure you want to accept this order') }?</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit" disabled={$order_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                    {#if $order_form.processing}
                                        <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                        </svg>
                                    {/if}
                                    { t('Yes') }
                                </button>
                                <button type="button" command="close" commandfor="accept" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                            </div>

                    </el-dialog-panel>
                </div>
            </dialog>
        </el-dialog>
    </form>





    <el-dialog>
        <dialog id="cancel" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={cancel_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Confirmation Alert!') }</h3>
                                    <div class="mt-2">
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure you want to cancel this order') }?</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$cancel_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $cancel_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                {/if}
                                { t('Yes') }
                            </button>
                            <button type="button" command="close" commandfor="cancel" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="pending" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={pending_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Confirmation Alert!') }</h3>
                                    <div class="mt-2">
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure to want to set this order back to Pending') }?</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$pending_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $pending_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                {/if}
                                { t('Yes') }
                            </button>
                            <button type="button" command="close" commandfor="pending" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

</svelte:component>
