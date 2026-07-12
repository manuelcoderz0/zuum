<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from "svelte";
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: gateway_currency = $page.props.gateway_currency;
    $: cur_text = $page.props.gs.cur_text;

    //$: console.log(gateway_currency);

    $: form = useForm({
        gateway: '',
        currency: '',
        amount: '',
        payment: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('user.deposit.insert'),{
            preserveScroll: false,
        })
    }


    onMount(() => {
        "use strict";
        var amount = parseFloat(jq('.amount').val() || 0);
        var gateway, min_amount, max_amount;

        jq('.amount').on('input', function(e) {
            amount = parseFloat(jq(this).val());
            if (!amount) {
                amount = 0;
            }
            calculation();
        });

        jq('.gateway-input').on('change', function(e) {
            //console.log('Gateway select changed, value:', jq(this).val());
            gateway_change();
        });

        function gateway_change() {
            //console.log('gateway_change() called');

            let gateway_select = jq('.gateway-input');
            //let selected_value = gateway_select.val();
            //console.log('Select found:', gateway_select.length, 'Selected value:', selected_value);
            
            // Get the selected option
            let gateway_element = gateway_select.find('option:selected');
            //console.log('Selected option:', gateway_element.length, 'Text:', gateway_element.text());

            // Parse all gateway data from JSON - read attribute directly
            let gateway_json = gateway_element.attr('data-gateway');
            //console.log('Gateway JSON from option:', gateway_json);
            if (!gateway_json) {
                //console.log('No data-gateway attribute found, exiting');
                return; // Exit if no data
            }
            
            let gateway_data;
            try {
                gateway_data = JSON.parse(gateway_json);
            } catch(e) {
                //console.error('Failed to parse gateway data:', e);
                return;
            }
            
            //console.log('Parsed gateway_data:', gateway_data);
            
            gateway = gateway_data;
            min_amount = showAmount(gateway_data.min_amount);
            max_amount = showAmount(gateway_data.max_amount);



            let processing_fee_info =  `${parseFloat(gateway.percent_charge).toFixed(2)}% with ${parseFloat(gateway.fixed_charge).toFixed(2)} ${cur_text} charge for payment gateway processing fees`
            jq(".proccessing-fee-info").attr("data-bs-original-title", processing_fee_info);
            calculation();
        }

        gateway_change();


        
        function calculation() {
            if (!gateway) return;
            jq(".gateway-limit").text(min_amount + " - " + max_amount);

            let percent_charge = 0;
            let fixed_charge = 0;
            let total_percent_charge = 0;

            if (amount) {
                percent_charge = parseFloat(gateway.percent_charge);
                fixed_charge = parseFloat(gateway.fixed_charge);
                total_percent_charge = parseFloat(amount / 100 * percent_charge);
            }

            let total_charge = parseFloat(total_percent_charge + fixed_charge);
            let total_amount = parseFloat((amount || 0) + total_percent_charge + fixed_charge);

            jq(".final-amount").text(total_amount.toFixed(2));
            jq(".processing-fee").text(total_charge.toFixed(2));
            //jq("input[name=currency]").val(gateway.currency);
            $form.currency = gateway.currency;
            $form.gateway = gateway.method_code;
            //console.log('gateway.currency:', gateway.id);
            jq(".gateway-currency").text(gateway.currency);

            // Update right side summary values
            jq('.summary-amount').text((amount || 0).toFixed(2));
            jq('.summary-fee').text(total_charge.toFixed(2));
            jq('.summary-total').text(total_amount.toFixed(2));

            if (amount < Number(gateway.min_amount) || amount > Number(gateway.max_amount)) {
                jq(".deposit-form button[type=submit]").attr('disabled', true);
            } else {
                jq(".deposit-form button[type=submit]").removeAttr('disabled');
            }

            if (gateway.currency != cur_text && gateway.method.crypto != 1) {
                jq('.deposit-form').addClass('adjust-height')

                jq(".gateway-conversion, .conversion-currency").removeClass('hidden');
                jq(".gateway-conversion").find('.deposit-info__input .text').html(
                    `1 ${cur_text} = <span class="rate">${parseFloat(gateway.rate).toFixed(2)}</span>  <span class="method_currency">${gateway.currency}</span>`
                );
                jq('.in-currency').text(parseFloat(total_amount * gateway.rate).toFixed(gateway.method.crypto == 1 ?
                    8 : 2))
            } else {
                jq(".gateway-conversion, .conversion-currency").addClass('hidden');
                jq('.deposit-form').removeClass('adjust-height')
            }

            if (gateway.method.crypto == 1) {
                jq('.crypto-message').removeClass('hidden');
            } else {
                jq('.crypto-message').addClass('hidden');
            }
        }

        jq('.gateway-input').change();
    });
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


    <section class="bg-white py-12 lg:py-16">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
         
                <div class="my-6 sm:my-8 lg:flex lg:items-start lg:gap-12">
                    <form on:submit={submit} class="deposit-form w-full rounded-lg border border-gray-200 bg-gray-100 p-4 shadow-xs sm:p-6 lg:max-w-xl lg:p-8">
                        <div class="mb-6 grid grid-cols-2 gap-4">
                            <div class="col-span-2 sm:col-span-1">
                                <label for="gateway" class="block text-sm font-medium mb-2">{ t('Gateway') }</label>
                                <select id="gateway" name="gateway" class="py-2.5 gateway-input sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                                    <option value="">{ t('Select One') }</option>
                                    {#each gateway_currency as data}
                                        <option value="{ data.code }" data-gateway="{ JSON.stringify(data) }">{ data.name }</option>
                                    {/each}
                                </select>
                            </div>

                            <div class="col-span-2 sm:col-span-1">
                                <label for="mobile" class="block text-sm font-medium mb-2">{ t('Amount') }</label>    
                                <div class="flex rounded-lg">
                                    <div class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-200 bg-gray-50">
                                        <span class="text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                    </div>
                                    <input type="number" bind:value={ $form.amount } name="amount" id="amount" placeholder="0.00" class="py-2.5 amount sm:py-3 px-4 block w-full bg-white border-gray-200 rounded-e text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                                </div>
                            </div>
                        </div>

                        <button type="submit" disabled class="col-span-full w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                            {#if $form.processing}
                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                </svg>
                                { t('Submitting') }...
                            {:else}
                                { t('Confirm Deposit') }
                            {/if}
                        </button>
                    </form>




                    <div class="mt-6 grow sm:mt-8 lg:mt-0">
                        <div class="space-y-4 rounded-lg border border-gray-100 bg-gray-100 p-6">
                            <div class="space-y-2">
                            <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500">Limit</dt>
                                <dd class="text-base font-medium text-gray-900 gateway-limit">0.00</dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4">
                                <dt class="text-base font-normal text-gray-500">Processing Charge</dt>
                                <dd class="text-base font-medium text-green-500 processing-fee">0.00</dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4  gateway-conversion hidden">
                                <dt class="text-base font-normal text-gray-500">Conversion</dt>
                                <dd class="text-base font-medium text-gray-900 text"></dd>
                            </dl>

                            <dl class="flex items-center justify-between gap-4  conversion-currency hidden">
                                <dt class="text-base font-normal text-gray-500">In <span class="gateway-currency"></span></dt>
                                <dd class="text-base font-medium text-gray-900"><span class="in-currency"></span></dd>
                            </dl>

                            <dl class="flex items-center hidden crypto-message gap-4">
                                <dt class="text-base font-normal text-gray-500">Conversion with <span class="gateway-currency"></span> and final value will Show on next step</dt>
                            </dl>
                            </div>

                            <dl class="flex items-center total-amount justify-between gap-4 border-t border-gray-200 pt-2">
                                <dt class="text-base font-bold text-gray-900">Total</dt>
                                <dd class="text-base font-bold text-gray-900 final-amount">0.00</dd>
                            </dl>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-gray-500 dark:text-gray-400 sm:mt-8 lg:text-left">
                    Secure checkout powered by our payment partners. Protected payment. You’re in control.
                </p>

     
        </div>
    </section>  
</svelte:component>