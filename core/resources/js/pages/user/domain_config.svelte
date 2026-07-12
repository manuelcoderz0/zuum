<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm, router } from '@inertiajs/svelte';
    import { showAmount, nl2br } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: cart = $page.props.cart;
    $: contacts   = $page.props.contacts;
    $: domain_setup = $page.props.domain_setup;
    $: pricing = domain_setup.pricing;

    //$: console.log(cart)


    $: form = useForm({
        cart_id: cart.id,
        domain_setup_id: cart.domain_setup_id,
        contact_id: cart.contact_id ?? '',
        reg_period: '',
        id_protection: '',
        ns1: cart.ns1 ?? cart.domainRegister?.ns1 ?? 'ns1.zuumservers.com',
        ns2: cart.ns2 ?? cart.domainRegister?.ns2 ?? 'ns2.zuumservers.com',
        ns3: cart.ns1 && cart.ns2 ? cart.ns3 : cart.domainRegister?.ns3 ?? '',
        ns4: cart.ns1 && cart.ns2 ? cart.ns4 : cart.domainRegister?.ns4 ?? ''
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('shopping.cart.config.domain.update'), {
            preserveScroll: true,
        })
    }

    onMount(() => {
        "use strict";

        jq(`input[name='reg_period'][value=${cart.reg_period}]`).prop('checked', true);
        jq(`input[name='id_protection'][value=${cart.id_protection}]`).prop('disabled', false);

        if( cart.id_protection ){
            jq(`input[name='id_protection'][value=${cart.id_protection}]`).prop('checked', true).attr('isChecked', 'checked');
        }

        jq('input[name=reg_period]').on('click', function(){

            jq('input[name=id_protection]').each(function(){ 
                jq(this).prop('checked', false).prop('disabled', true);
            });

            if(jq(this).prop('checked') == true){
                jq(this).parents('.card-body').find('input[type=radio]').last().prop('disabled', false);
            }
        });

        jq('input[name=id_protection]').on('click', function(){

            var data = jq(this).attr('isChecked');

            if(data != 'checked'){
                jq(this).attr('isChecked', 'checked');
                return jq(this).prop('checked', true);
            }

            jq(this).attr('isChecked', 'unChecked');
            return jq(this).prop('checked', false);

        });
    })
</script>



<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <p class="text-white text-sm">{ t('Please review your domain name selections and any addons that are available for them') }</p>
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
                <form onsubmit={ submit }>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.one_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="one_year_price" value="1" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="one_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('One year') }</label>
                                <small>({ showAmount(pricing.one_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="one_year_id_protection" value="1" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="one_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.one_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.two_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="two_year_price" value="2" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="two_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('Two year') }</label>
                                <small>({ showAmount(pricing.two_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="two_year_id_protection" value="2" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="two_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.two_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.three_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="three_year_price" value="3" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="three_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('Three year') }</label>
                                <small>({ showAmount(pricing.three_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="three_year_id_protection" value="3" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="three_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.three_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.four_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="four_year_price" value="4" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="four_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('Four year') }</label>
                                <small>({ showAmount(pricing.four_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="four_year_id_protection" value="4" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="four_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.four_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.five_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="five_year_price" value="5" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="five_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('Five year') }</label>
                                <small>({ showAmount(pricing.five_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="five_year_id_protection" value="5" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="five_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.five_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                        <div class="rounded-lg bg-gray-100 p-4.5 card-body form-group { pricing.six_year_price >= 0 ? '' : 'hidden' }">
                            <div class="flex">
                                <input type="radio" bind:group={$form.reg_period} id="six_year_price" value="6" name="reg_period" required class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="six_year_price" class="text-sm text-gray-500 ms-2 me-1">{ t('Six year') }</label>
                                <small>({ showAmount(pricing.six_year_price) } { $page.props.gs.cur_text })</small>
                            </div>
                            <div class="flex mt-3">
                                <input type="radio" bind:group={$form.id_protection} id="six_year_id_protection" value="6" name="id_protection" disabled class="shrink-0 mt-0.5 border-gray-200 rounded-full text-blue-600 focus:ring-blue-500 checked:border-blue-500 disabled:opacity-50 disabled:pointer-events-none">
                                <label for="six_year_id_protection" class="text-sm text-gray-500 ms-2 me-1">{ t('With ID Protection') }</label>
                                <small class="block">({ showAmount(pricing.six_year_id_protection) } { $page.props.gs.cur_text })</small>
                            </div>
                        </div>

                    </div>

                    {#if $page.props.auth.user}
                    <div class="rounded-lg bg-gray-100 p-4.5 mt-6">
                        <div class="">
                            <h5 class="text-left text-lg">{ t('Whois Info') }</h5>
                            <p class="text-gray-500 text-sm mb-3">You may specify alternative registered contact details for the domain registration(s) in your order when placing an order on behalf of another person or entity. If you do not require this, you can skip this section.</p>
                            <div class="grid grid-cols-1 gap-4">
                                <select bind:value={ $form.contact_id } name="contact" id="contact" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500">
                                    {#each contacts as contact}
                                        <option value={contact.id}>{contact.firstname} - {contact.email}</option>
                                    {/each}
                                </select>
                            </div>
                        </div>
                    </div>
                    {/if}

                    {#if !cart.product_id}
                    <div class="rounded-lg bg-gray-100 p-4.5 mt-6">
                        <div class="">
                            <h5 class="text-left text-lg mb-3">{ t('Nameservers') }</h5>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="">
                                    <label for="ns1" class="block text-sm font-medium mb-2">{ t('Nameserver 1') }</label>
                                    <input type="text" bind:value={ $form.ns1 } id="ns1" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns1.example.com">
                                </div>
                                <div class="">
                                    <label for="ns2" class="block text-sm font-medium mb-2">{ t('Nameserver 2') }</label>
                                    <input type="text" bind:value={ $form.ns2 } id="ns2" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns2.example.com">
                                </div>
                                <div class="">
                                    <label for="ns3" class="block text-sm font-medium mb-2">{ t('Nameserver 3') }</label>
                                    <input type="text" bind:value={ $form.ns3 } id="ns3" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="">
                                </div>
                                <div class="">
                                    <label for="ns4" class="block text-sm font-medium mb-2">{ t('Nameserver 4') }</label>
                                    <input type="text" bind:value={ $form.ns4 } id="ns4" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="">
                                </div>
                            </div>

                            <button type="submit" disabled={$form.processing} class="col-span-full w-full mt-6 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Saving') }...
                                {:else}
                                    { t('Continue') }
                                    <svg class="size-4 stroke-current stroke-2 ms-1 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                        <path d="M18.5 12L4.99997 12" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M13 18C13 18 19 13.5811 19 12C19 10.4188 13 6 13 6" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                {/if}
                            </button>
                        </div>
                    </div>
                    {/if}

                </form>
            </div>
        </div>
    </section>
</svelte:component>