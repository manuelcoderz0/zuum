<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { DateTime as dt } from 'luxon';
    import { showAmount, siteFavicon, nl2br } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from "svelte";
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: invoice = $page.props.invoice;
    $: user = $page.props.user;
    $: balance = $page.props.balance;
    $: order = $page.props.order;
    $: items = $page.props.items;
    $: address = $page.props.address;
    $: gateway_currency = $page.props.gateway_currency;

    $: total_amount = Object.values(items).flat(2)
    .reduce((sum, data) => {
        const amount = parseFloat(data.amount) || 0;
        return sum + amount;
    }, 0);
    
    
    //$: console.log('Total amount:', total_amount);

    $: form = useForm({
        invoice_id: invoice.id,
        method_code: '',
        currency: '',
        payment: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('user.invoice.payment'),{
            preserveScroll: true
        })
    }

    onMount(() => {
        "use strict";
        jq('.gateway').on('change', function() {
            var gateway = jq(this).val();
            var resource = jq('select[name=payment] option:selected').data();

            if (gateway == 'wallet') {
                jq('.pay_btn').prop('disabled', false);
                $form.currency = '';
                $form.method_code = '';
            } else if (gateway && gateway != 'wallet') {
                $form.currency = resource.currency;
                $form.method_code = resource.method;
                jq('.pay_btn').prop('disabled', false);
            } else {
                $form.currency = '';
                $form.method_code = '';
                jq('.pay_btn').prop('disabled', true);
            }
        });

        jq('#download').on('click', function() {
            window.print();
        });
    })
</script>


<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[30px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-0"></span>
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

    <section class="bg-whfite py-12 lg:py-16">

        <!-- Invoice -->
        <div class="max-w-[85rem] px-4 sm:px-6 lg:px-8 mx-auto my-4 sm:my-10" id="invoice">
            <div class="sm:w-11/12 lg:w-3/4 mx-auto">
                <!-- Card -->
                <div class="flex flex-col p-4 sm:p-10 bg-white shadow-md rounded-xl">
                    <!-- Grid -->
                    <div class="flex justify-between">
                        <div>
                            <img class="size-10" src="{ siteFavicon() }" alt="">
                            <h1 class="mt-2 text-lg md:text-xl font-semibold text-[#4855DC]">{ $page.props.gs.site_name }</h1>
                        </div>
                        <!-- Col -->

                        <div class="text-end">
                            <h2 class="text-2xl md:text-3xl font-semibold text-gray-800">{ t('Invoice') } #</h2>
                            <span class="mt-1 block text-gray-500">
                                { invoice.get_invoice_number } {@html invoice.show_status}
                            </span>

                            <address class="mt-4 not-italic text-gray-800">
                                { address.data_values.address }
                            </address>
                        </div>
                        <!-- Col -->
                    </div>
                    <!-- End Grid -->

                    <!-- Grid -->
                    <div class="mt-8 grid sm:grid-cols-2 gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">{ t('Invoiced To') }:</h3>
                            <p class="text-lg font-medium text-gray-800">{ user.fullname }</p>
                            <address class="mt-2 not-italic text-gray-500">
                                { user.address }<br>
                                { user.city }, { user.state }, { user.zip },<br>
                                { user.country_name }<br>
                            </address>
                        </div>
                        <!-- Col -->

                        <div class="sm:text-end space-y-2">
                            <!-- Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-1 gap-3 sm:gap-2">
                                <dl class="grid sm:grid-cols-5 gap-x-3">
                                    <dt class="col-span-3 font-semibold text-gray-800">{ t('Invoice date') }:</dt>
                                    <dd class="col-span-2 text-gray-500">{ dt.fromISO(invoice.created_at).toFormat('dd LLL yyyy') }</dd>
                                </dl>
                                <dl class="grid sm:grid-cols-5 gap-x-3">
                                    <dt class="col-span-3 font-semibold text-gray-800">{ t('Due date')}:</dt>
                                    <dd class="col-span-2 text-gray-500">{ dt.fromISO(invoice.due_date).toFormat('dd LLL yyyy') }</dd>
                                </dl>
                            </div>
                            <!-- End Grid -->
                        </div>
                        <!-- Col -->
                    </div>
                    <!-- End Grid -->



                    <div class="mt-6">
                        <div class="border border-gray-200 p-4 rounded-lg space-y-4">
                            <div class="hidden sm:grid sm:grid-cols-6">
                                <div class="sm:col-span-3 text-xs font-medium text-gray-500 uppercase">Item</div>
                                <div class="text-start text-xs font-medium text-gray-500 uppercase">Qty</div>
                                <div class="text-start text-xs font-medium text-gray-500 uppercase">Rate</div>
                                <div class="text-end text-xs font-medium text-gray-500 uppercase">Amount</div>
                            </div>

                            <div class="hidden sm:block border-b border-gray-200"></div>

                            {#each Object.keys(items) as key}
                                {#each items[key] as groups}
                                    {#each groups as data, dataIndex (data.id)}
                                        <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                                            <div class="col-span-full sm:col-span-3">
                                                <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Item</h5>
                                                <p class="font-medium text-sm text-gray-800">{@html nl2br(data.description)}</p>
                                            </div>
                                            <div>
                                                <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Qty</h5>
                                                <p class="text-gray-800 text-sm">1</p>
                                            </div>
                                            <div>
                                                <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Rate</h5>
                                                <p class="text-gray-800 text-sm">
                                                    {showAmount(parseFloat(data.amount))}
                                                </p>
                                            </div>
                                            <div>
                                                <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Amount</h5>
                                                <p class="sm:text-end text-sm text-gray-800">
                                                    {#if groups.length <= 1}
                                                        {showAmount(parseFloat(data.amount))} <!-- For a single item, amount = rate -->
                                                    {:else}
                                                        {#if data.trx_type === '+'} 
                                                            {showAmount(parseFloat(data.amount))}  <!-- Positive amounts -->
                                                        {:else}
                                                            ({showAmount(Math.abs(parseFloat(data.amount)))}) <!-- Negative amounts -->
                                                        {/if}
                                                    {/if}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="sm:hiddedn border-b border-gray-200"></div>
                                    {/each}
                                {/each}
                            {/each}
                            
                            <div class="flex justify-between gap-x-3">
                                <div class="col-span-1 font-semibold text-gray-800">Total:</div>
                                <div class="col-span-1 text-gray-500">{ showAmount(total_amount) }</div>
                            </div>
                        </div>
                    </div>
                    <!-- End Table -->

                    {#if invoice.payments.length > 0}
                        <div class="mt-6">
                            <div class="border border-gray-200 p-4 rounded-lg space-y-4">
                                <div class="hidden sm:grid sm:grid-cols-4">
                                    <div class="sm:col-span-1 text-xs font-medium text-gray-500 uppercase">Date/Trx</div>
                                    <div class="text-start text-xs font-medium text-gray-500 uppercase">Gateway</div>
                                    <div class="text-start text-xs font-medium text-gray-500 uppercase">Charge</div>
                                    <div class="text-end text-xs font-medium text-gray-500 uppercase">Amount</div>
                                </div>

                                <div class="hidden sm:block border-b border-gray-200"></div>

                                {#each invoice.payments as payment}
                                    <div class="grid grid-cols-3 sm:grid-cols-4 gap-2">
                                        <div class="col-span-full sm:col-span-1">
                                            <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Date/Trx</h5>
                                            <p class="font-medium text-sm text-gray-800">
                                                { dt.fromISO(payment.created_at).toFormat('dd LLL yyyy') }<br>
                                                { payment.trx }
                                            </p>
                                        </div>
                                        <div>
                                            <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Gateway</h5>
                                            <p class="text-gray-800 text-sm">{ payment.gateway.name }</p>
                                        </div>
                                        <div>
                                            <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Charge</h5>
                                            <p class="text-gray-800 text-sm">
                                                {showAmount(payment.charge)}
                                            </p>
                                        </div>
                                        <div>
                                            <h5 class="sm:hidden text-xs font-medium text-gray-500 uppercase">Amount</h5>
                                            <p class="sm:text-end text-sm text-gray-800">
                                                {showAmount(payment.charge + payment.amount)}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="sm:hidden border-b border-gray-200"></div>
                                {/each}
                            </div>
                        </div>
                    {/if}


                    
                        <div class="mt-10 mx-4 flex justify-center">
                            <div class="max-w-md">
                                {#if invoice.status == 2}
                                    <form onsubmit={submit} class="grid grid-cols-2 gap-4">
                                        <div class="">
                                            <select bind:value={ $form.payment } id="payment" name="payment" class="py-2.5 gateway sm:py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500">
                                                <option value="">{ t('Payment Methods') }</option>
                                                <option value="wallet">{ t('Wallet Balance') } { showAmount(balance) }</option>
                                                {#each gateway_currency as data}
                                                    <option value="{data.method_code}" data-currency="{ data.currency }" data-method="{ data.method_code }">{ data.name }</option>
                                                {/each}
                                            </select>
                                        </div>

                                        <button type="submit" disabled class="w-full pay_btn bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                            {#if $form.processing}
                                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                </svg>
                                                { t('Loading') }...
                                            {:else}
                                                <svg class="shrink-0 size-4 mr-1.5 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                    <path d="M2 12C2 8.46252 2 6.69377 3.0528 5.5129C3.22119 5.32403 3.40678 5.14935 3.60746 4.99087C4.86213 4 6.74142 4 10.5 4H13.5C17.2586 4 19.1379 4 20.3925 4.99087C20.5932 5.14935 20.7788 5.32403 20.9472 5.5129C22 6.69377 22 8.46252 22 12C22 15.5375 22 17.3062 20.9472 18.4871C20.7788 18.676 20.5932 18.8506 20.3925 19.0091C19.1379 20 17.2586 20 13.5 20H10.5C6.74142 20 4.86213 20 3.60746 19.0091C3.40678 18.8506 3.22119 18.676 3.0528 18.4871C2 17.3062 2 15.5375 2 12Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M10 16H11.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M14.5 16L18 16" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    <path d="M2 9H22" stroke-linejoin="round"></path>
                                                </svg>
                                                { t('Pay Now') }
                                            {/if}
                                        </button>
                                    </form>
                                {/if}

                                <div class="grid grid-cols-2 gap-4 mt-4">
                                    <button type="button" id="download" class="w-full bg-teal-600 hover:bg-teal-700 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                        <svg class="shrink-0 size-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" x2="12" y1="15" y2="3"/></svg>
                                        { t('Download') }
                                    </button>

                                    <button type="button" id="preview" class="w-full bg-gray-600 hover:bg-gray-700 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                        <svg class="shrink-0 size-4 mr-1.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/></svg>
                                        { t('Preview') }
                                    </button>
                                </div>
                            </div>
                        </div>

                 

                        <div class="mt-8 sm:mt-12">
                            <h4 class="text-lg font-semibold text-gray-800">Thank you!</h4>
                            <p class="text-gray-500">If you have any questions concerning this invoice, use the following contact information:</p>
                            <div class="mt-2">
                                <p class="block text-sm font-medium text-gray-800">support@zuumhost.com</p>
                            </div>
                        </div>

                        <p class="mt-5 text-sm text-gray-500">© 2025 { $page.props.gs.site_name }.</p>

            
                </div>
                <!-- End Card -->
            </div>
        </div>
    </section>
</svelte:component>