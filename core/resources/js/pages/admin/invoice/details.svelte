<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import seo  from '@/js/components/seo.svelte';
    import { onMount } from "svelte";
    import { showAmount, format_date, permit, date_picker, get_amount } from '@/js/stores/helpers';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { default as jq } from 'jquery';

    $: title    = $page.props.title;
    $: invoice  = $page.props.invoice;
    $: statuses = $page.props.statuses;
    $: console.log(invoice);
    

    $: form = useForm({
        invoice_id: invoice.id,
        status: invoice.status,
        created: format_date(invoice.created),
        due_date: format_date(invoice.due_date),
        paid_date: format_date(invoice.paid_date),
        admin_notes: invoice.admin_notes,
        items: (invoice.items ?? []).reduce((acc, item) => {
            acc[item.id] = {
                description: item.description,
                amount: get_amount(item.amount)
            };
            return acc;
        }, {})
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.invoice.update'),{
            preserveScroll: true,
        });
    }

    $: refund_form = useForm({
        invoice_id: invoice.id,
        amount: ''
    });

    function refund_submit(e) {
        e.preventDefault()
        $refund_form.post(route('admin.invoice.refund'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#refund')[0].close();
            }
        });
    }


    $: delete_form = useForm({
        id: '',
        invoice_id: invoice.id,
    });

    function delete_submit(e) {
        e.preventDefault()
        $delete_form.post(route('admin.invoice.item.delete'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#delete')[0].close();
            }
        });
    }


    let created, due, paid;

    onMount(() => {
        date_picker(created, v => $form.created = v);
        date_picker(due, v => $form.due_date = v);
        date_picker(paid, v => $form.paid_date = v);

        jq('.delete').on('click', function() {
            var id = jq(this).data('id');
            $delete_form.id = id;
        });

        jq(document).on('input', '.invoice-item', function() {
            totalAmount();
        });

        function totalAmount() {
            var items = jq('.invoice-item');
            var totalAmount = 0;

            jq(items).each(function(index, data) {
                totalAmount += parseFloat(jq(data).val());
            });

            jq('.total-amount').text(totalAmount.toFixed(2));
        }
    });
</script>


<svelte:component this={ seo } title={ title }></svelte:component>


<style>
  :global(:root) {
    --litepicker-container-months-color-bg: #ffffff;
    --litepicker-container-months-box-shadow-color: #e5e7eb; 
    --litepicker-day-width: 32px;
    --litepicker-footer-color-bg: #f9fafb;
    --litepicker-footer-box-shadow-color: #e5e7eb; 
    --litepicker-tooltip-color-bg: #ffffff;
    --litepicker-month-header-color: #1f2937; 
    --litepicker-button-prev-month-color-hover: #2563EB; 
    --litepicker-button-next-month-color-hover: #2563EB; 
    --litepicker-month-weekday-color: #6b7280;
    --litepicker-day-color: #111827;
    --litepicker-day-color-hover: #2563EB; 
    --litepicker-is-today-color: #ef4444; 
    --litepicker-is-in-range-color: #bfdbfe;
    --litepicker-is-start-color-bg: #2563EB; 
    --litepicker-is-end-color-bg: #2563EB; 
    --litepicker-button-apply-color-bg: #2563EB; 
  }
</style>




<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        {#if invoice.status == 1}
            <button command="show-modal" commandfor="refund" type="button" class="text-yellow-400 border border-yellow-400 hover:bg-yellow-500 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M14 2.20004C13.3538 2.06886 12.6849 2 12 2C11.3151 2 10.6462 2.06886 10 2.20004M21.8 10C21.9311 10.6462 22 11.3151 22 12C22 12.6849 21.9311 13.3538 21.8 14M14 21.8C13.3538 21.9311 12.6849 22 12 22C11.3151 22 10.6462 21.9311 10 21.8M2.20004 14C2.06886 13.3538 2 12.6849 2 12C2 11.3151 2.06886 10.6462 2.20004 10M17.5 3.64702C18.6332 4.39469 19.6053 5.36678 20.353 6.5M20.353 17.5C19.6053 18.6332 18.6332 19.6053 17.5 20.353M6.5 20.353C5.36678 19.6053 4.39469 18.6332 3.64702 17.5M3.64702 6.5C4.39469 5.36678 5.36678 4.39469 6.5 3.64702" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Refund') }
            </button>
        {/if}

        {#if permit('admin.invoice.download', $page)}
            <a href="{ route('admin.invoice.download', { id: invoice.id, view: 'preview' }) }" target="_blank" class="text-indigo-700 border border-indigo-700 hover:bg-indigo-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19 13.0052V10.6606C19 9.84276 19 9.43383 18.8478 9.06613C18.6955 8.69843 18.4065 8.40927 17.8284 7.83096L13.0919 3.09236C12.593 2.59325 12.3436 2.3437 12.0345 2.19583C11.9702 2.16508 11.9044 2.13778 11.8372 2.11406C11.5141 2 11.1614 2 10.4558 2C7.21082 2 5.58831 2 4.48933 2.88646C4.26731 3.06554 4.06508 3.26787 3.88607 3.48998C3 4.58943 3 6.21265 3 9.45908V14.0052C3 17.7781 3 19.6645 4.17157 20.8366C5.11466 21.7801 6.52043 21.9641 9 22M12 2.50022V3.00043C12 5.83009 12 7.24492 12.8787 8.12398C13.7574 9.00304 15.1716 9.00304 18 9.00304H18.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M16 22C18.7614 22 21 19 21 19C21 19 18.7614 16 16 16C13.2386 16 11 19 11 19C11 19 13.2386 22 16 22Z" stroke-linejoin="round" />
                    <path d="M15.9902 19H15.9992" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Preview') }
            </a>
            <a href="{ route('admin.invoice.download', invoice.id) }" class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M4 7C4.58984 7.60684 6.15973 10 7 10C7.84027 10 9.41016 7.60684 10 7M7 9L7 2" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M4 13L4 14.5442C4 17.7892 4 19.4117 4.88607 20.5107C5.06508 20.7327 5.26731 20.9349 5.48933 21.1139C6.58831 22 8.21082 22 11.4558 22C12.1614 22 12.5141 22 12.8372 21.886C12.9044 21.8623 12.9702 21.835 13.0345 21.8043C13.3436 21.6564 13.593 21.407 14.0919 20.9081L18.8284 16.1716C19.4065 15.5935 19.6955 15.3045 19.8478 14.9369C20 14.5694 20 14.1606 20 13.3431V10C20 6.22876 20 4.34315 18.8284 3.17157C17.6569 2 15.7712 2 12 2M13 21.5V21C13 18.1716 13 16.7574 13.8787 15.8787C14.7574 15 16.1716 15 19 15H19.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Download') }
            </a>
        {/if}

        {#if invoice.order}
            <a href="{ route('admin.orders.details', invoice.order.id) }" use:inertia={{ prefetch: true }} class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke-linecap="round"></path>
                    <path d="M6 6H22" stroke-linecap="round"></path>
                    <circle cx="6" cy="20" r="2" ></circle>
                    <circle cx="17" cy="20" r="2" ></circle>
                    <path d="M8 20L15 20" stroke-linecap="round"></path>
                    <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" stroke-linecap="round"></path>
                </svg>
                { t('Details') }
            </a>
        {/if}
    </svelte:component>


    <form onsubmit="{ submit }">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="">
                <ul class="flex flex-col divide-y divide-neutral-200 bg-white rounded-lg p-4">
                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                        <span class="font-semibold">{ t('Invoice Status') }</span>
                        <span class="">{ @html invoice.show_status }</span>
                    </li>
                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                        <span class="font-semibold">{ t('Total Amount') }</span>
                        <span class="">{ showAmount(invoice.amount) }</span>
                    </li>
                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                        <span class="font-semibold">{ t('Go to View') }</span>
                        <span class="text-indigo-700">{ @html invoice.view_details.html }</span>
                    </li>
                    <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                        <span class="font-semibold">{ t('User') }</span>
                        <span class="">
                            {#if permit('admin.users.detail', $page)}
                                <a class="text-blue-600" href="{ route('admin.users.detail', invoice.user_id) }" use:inertia={{ prefetch: true }}>
                                    { invoice.user.fullname }
                                </a>
                            {:else}
                                <a class="text-blue-600" href="javascript:void(0)" >
                                    { invoice.user.fullname }
                                </a>
                            {/if}
                        </span>
                    </li>
                    {#if invoice.payments && invoice.payments.length > 0}
                        <li class="inline-flex items-center justify-between gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                            <span class="font-semibold">{ t('Transactions') }</span>
                            <span class="">
                                {#if permit('admin.invoices.payment.transactions', $page)}
                                    <a class="text-blue-600" href="{ route('admin.invoices.payment.transactions', invoice.id) }" use:inertia={{ prefetch: true }}>
                                        { invoice.payments.length || 0 }
                                    </a>
                                {:else}
                                    <a class="text-blue-600" href="javascript:void(0)" >
                                        { invoice.payments.length || 0 }
                                    </a>
                                {/if}
                            </span>
                        </li>
                    {/if}
                </ul>
            </div>

            <div class="bg-white rounded-lg p-4 grid grid-cols-2 gap-3">
                <div class="mt-2">
                    <label for="created" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Invoice Date') }</label>
                    <input type="text" bind:this={created} bind:value={ $form.created } id="created" class="border border-gray-200 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="mt-2">
                    <label for="due_date" class="block mb-1.5 text-sm font-medium text-gray-500">{ t('Due Date') }</label>
                    <input type="text" bind:this={due} bind:value={ $form.due_date } id="due_date" class="border border-gray-200 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>

                <div class="mt-2">
                    <label for="paid_date" class="block mb-1.5 text-sm font-medium text-gray-500">{ t('Paid Date') }</label>
                    <input type="text" bind:this={paid} bind:value={ $form.paid_date } id="paid_date" class="border border-gray-200 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                </div>
                <div class="mt-2">
                    <label for="status" class="block mb-1.5 text-sm font-bold text-gray-500">{ t('Status') }</label>
                    <select bind:value={ $form.status } id="status" disabled={ $form.status == 5 } class="border border-gray-300 text-gray-600 placeholder:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                        {#each Object.entries(statuses) as [key, value]}
                            <option value={ +key } disabled={ +key === 5 } >{ value }</option>
                        {/each}
                    </select>
                </div>

                <div class="col-span-full mt-2">
                    <label for="admin_notes" class="block mb-1.5 text-sm font-medium text-gray-500">{ t('Admin Notes') }</label>
                    <textarea bind:value={ $form.admin_notes } id="admin_notes" rows="3" class="border border-gray-200 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                {#if permit('admin.invoice.update', $page)}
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
                {/if}
            </div>
        </div>


        <div class="my-8 flex justify-end">
            {#if invoice.status !== 5}
                <button type="button" class="text-cyan-400 border border-cyan-400 hover:bg-cyan-500 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center add_btn">
                    <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                        <path d="M12 4V20M20 12H4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    { t('Add Item') }
                </button>
            {/if}
        </div>
  

        <div class="grid grid-cols-1">
            <div class="flex flex-col">
                <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                    <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                        <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                            <table class="min-w-full divide-y divide-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-5 pr-3 text-left font-semibold text-gray-700 sm:pl-6">{ t('Items') }</th>              
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    {#each invoice.items as item (item.id)}
                                        <tr class="bg-gray-50">
                                            <td class="text-gray-400 p-5" colspan="100%">
                                                <div class="grid grid-cols-12 gap-4">
                                                    <div class="col-span-full md:col-span-6">
                                                        <label for="item-desc-{item.id}" class="block mb-2 text-sm font-medium text-gray-500">{ t('Description') }</label>
                                                        <textarea id="item-desc-{item.id}" bind:value={$form.items[item.id].description} rows="2" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500" required></textarea>
                                                    </div>
                                                    <div class="col-span-6 md:col-span-3">
                                                        <label for="amount-{item.id}" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Amount') }</label>
                                                        <div class="flex rounded-md">
                                                            <input id="amount-{item.id}" bind:value={$form.items[item.id].amount} type="number" step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                                                            <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_text }</span>
                                                        </div>
                                                    </div>
                                                    <div class="col-span-6 md:col-span-3">
                                                        <label for="action" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Action') }</label>
                                                        {#if permit('admin.order.notes', $page)}
                                                            <button command="show-modal" commandfor="delete" type="button" data-id="{ item.id }" class="bg-red-500 hover:bg-red-400 font-medium text-white text-sm rounded-md block w-full p-2.5 delete">
                                                                { t('Delete') }
                                                            </button>
                                                        {:else}
                                                            <button disabled class="bg-red-500 hover:bg-red-400 font-medium text-white text-sm rounded-md block w-full p-2.5">
                                                                { t('Delete') }
                                                            </button>
                                                        {/if}
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    {:else}
                                        <tr>
                                            <td colspan="6" class="text-center py-4 text-sm text-gray-500">
                                                { t('No invoice item found') }
                                            </td>
                                        </tr>
                                    {/each}
                                </tbody>
                            </table>

                            <div class="flex items-center justify-end my-3 mx-5">
                                <h5 class="font-semibold text-lg me-2">{ t('Total') }: </h5>
                                <span class="text-gray-600 text-lg">{ $page.props.gs.cur_sym }</span>
                                <span class="total-amount text-gray-600 text-lg mx-1">{ get_amount(invoice.amount) }</span>
                                <span class="text-gray-600 text-lg">{ $page.props.gs.cur_text }</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {#if permit('admin.invoice.update', $page)}
            <div class="col-span-full mt-5">
                <button type="submit" disabled={$form.processing || invoice.status === 5} class="col-span-full mt-3 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-3 text-sm font-semibold text-white hover:bg-blue-500">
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
    </form>



    <el-dialog>
        <dialog id="delete" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit="{ delete_submit }">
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
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure to delete this item? This action cannot be undone') }?</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {#if permit('admin.invoice.item.delete', $page)}
                            <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                                <button type="submit" disabled={ $delete_form.processing } class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                    {#if $delete_form.processing }
                                        <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                        </svg>
                                    {/if}
                                    { t('Yes') }
                                </button>
                                <button type="button" command="close" commandfor="delete" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                            </div>
                        {/if}
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    
    <el-dialog>
        <dialog id="refund" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={refund_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4 w-full">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Are you sure to refund') }?</h3>
                                    <div class="w-full my-3">
                                        <label for="amount" class="block mb-1.5 text-sm font-medium text-gray-500">{ t('Amount') } <span class="text-red-400"><code>({ t('Leave blank for full refund') })</code></span> </label>
                                        <input type="number" bind:value={ $refund_form.amount } placeholder="0.00" step="any" id="amount" class="bg-gray-50 border border-gray-200 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled="{ $refund_form.processing }" class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $refund_form.processing}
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

</svelte:component>