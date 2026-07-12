<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from "svelte";
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: data = $page.props.data;
    $: deposit = $page.props.deposit;

    //$: console.log(data);

    $: form = useForm({
        reference: '',
        trxref: ''
    });

    onMount(() => {
        "use strict";
        var script = document.createElement('script');
        script.src = '//sdk.monnify.com/plugin/monnify.js';
        script.async = true;
        document.body.appendChild(script);

        script.onload = () => {
            jq('#btn-confirm').on('click', function () {
                MonnifySDK.initialize({
                    key: data.key,
                    email: data.email,
                    amount: Math.round(data.amount),
                    currency: data.currency,
                    reference: data.ref,
                    customerName: data.customer_name,
                    customerEmail: data.customer_email,
                    customerMobileNumber: data.customer_phone,
                    apiKey: data.api_key,
                    contractCode: data.contract_code,
                    paymentDescription: data.description,
                    isTestMode: false,
                    onComplete: function (response) {
                        if (response.paymentReference) {
                            console.log("Monnify Callback Response: ", response);
                            //window.location = '{{ url('ipn', ['monnify', $data->ref]) }}';
                            $form.reference = data.ref;
                            $form.trxref = response.paymentReference;
                            $form.post(route('ipn.' + deposit.gateway.alias));
                            //window.location.href = `/ipn/monnify?ref=${response.paymentReference}`;
                        }
                    },
                    onClose: function (data) {
                    },
                }).openIframe();
            });
        };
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
        <div class="">
            <div class="sm:max-w-screen-md mx-auto md:py-6 px-6 sm:px-6 md:px-16 lg:px-20">
                <div class="grid grid-cols-12 justify-center">
                    <div class="col-span-12 bg-white rounded-lg overflow-hidden w-full shadow-sm">
                        
                        <div class="p-8 md:p-[50px]">

                            <form class="">                   
                                <div>
                                    <h3 class="text-lg text-center font-medium text-gray-900 border-b border-gray-200 pb-3 mb-10">{ t('Pay Via') } { deposit.gateway.alias}</h3>
                                </div>

                                <ul class="w-full flex flex-col divide-y divide-gray-200">
                                    <li class="inline-flex justify-between items-center gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                                        <span>{ t('You have to pay') }</span>
                                        <strong>{ showAmount(deposit.final_amount, false, false)} { deposit.method_currency }</strong>
                                    </li>
                                    <li class="inline-flex justify-between items-center gap-x-2 py-3 px-4 text-sm font-medium text-gray-800">
                                        <span>{ t('You will get') }</span>
                                        <strong>{ showAmount(deposit.amount, false, false) }</strong>
                                    </li>
                                </ul>
                                

                                <button type="button" id="btn-confirm" class="w-full mt-5 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                    { t('Pay Now') }
                                </button>

                            </form>
        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</svelte:component>