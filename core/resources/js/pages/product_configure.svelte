<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { pricing, nl2br, billing_cycle } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';    
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';
    import SlimSelect from 'slim-select'

    $: page_title = $page.props.page_title;
    $: product = $page.props.product;
    $: domains = $page.props.domains;
    $: cart = $page.props.cart;
    $: is_update = $page.props.is_update || false;
    $: price = $page.props.price;

    
    $: action_url = is_update ? route('shopping.cart.config.service.update') : route('shopping.cart.add.service');

    $: options = pricing(product.payment_type, price);

    $: form = useForm({
        cart_id: cart?.id || 0,
        domain: '',
        product_id: product.id,
        price: product.price,
        domain_id: 0,
        billing_cycle: '',
    })

    //$: console.log(is_update);

    function submit(e) {
        e.preventDefault()
        $form.post(action_url, {
            preserveScroll: true,
        });
    }

    onMount(() => {
        "use strict";

        var all_options = jq('.options');


        var globalSetup = pricing(product.payment_type, price, 'setup_fee' );
        var addingSetupFee = 0;

        var globalPrice = pricing(product.payment_type, price, 'price' );
        var addingPrice = 0;

        var basicPrice = jq('.basicPrice');

        var billingType = jq('.billingType');
        var setupFee = jq('.setupFee');
        var billingPrice = jq('.billingPrice');

        var finalAmount = jq('.finalAmount');

        var info = '';

        jq('.domain-option').on('click', function() {
            var form = jq(this).data('form');

            if (form == 'register_domain_form') {
                jq('input[data-form=domain_form]').prop('checked', false);
                jq('.register_domain_form').parent().removeClass('hidden');
                return jq('.domain_form').parent().addClass('hidden');
            }

            jq('input[data-form=register_domain_form]').prop('checked', false);
            jq('.register_domain_form').parent().addClass('hidden');
            return jq('.domain_form').parent().removeClass('hidden');

        });

        
        if (product.domain_register) {
            var hide_element = jq('.hide_element');
            var domain_area = jq('.domain_area');

            jq('.register_domain_form').on('submit', function(e) {
                e.preventDefault();

                var sld = jq(this).find('.domain_name').val();
                var tld = jq(this).find('.extension :selected').val();

                if(!sld){
                    return false;
                }

                jq('.show_availability').empty();
                jq('.availability').empty();

                var domain = sld + tld;
                checkDomain(domain);
            });


            jq('.domain_form').on('submit', function(e) {
                e.preventDefault();

                var domainName = jq(this).find('.domain_name').val();
                var extension = jq(this).find('.extension').val();
                var domain = domainName + '.' + extension;

                if (domain) {
                    //jq('.domain').val(domain);
                    $form.domain = domain;
                    jq('.domain_id').val(0);
                    hide_element.removeClass('hidden');
                    domain_area.addClass('hidden');
                }
            });


            function checkDomain(domain) {

                jq.ajax({
                    url: route('search.domain'),
                    data: {
                        domain: domain
                    },
                    headers: {
                        'X-CSRF-TOKEN': $page.props.csrf_token
                    },

                    beforeSend: function(){
                        jq('.availability').html(`<h5 class='text-[#4855DC] font-bold text-xl'>Loading...<h5>`); 
                    },
                    
                    success: function(getResponse) {
                
                        if (!getResponse['success']) {
                            jq('.availability').html(``);

                            var errors = getResponse['message'];
                            if(typeof(errors) != 'object'){
                                errors = [errors];
                            }

                            jq.each(errors, function(index, message) {
                                return jq('.availability').append(`<h5 class='text-green-600 font-bold text-xl'>${message}<h5>`);
                            });
                            return false;
                        }

                        var response = getResponse.result;
                        var available = false;

                        jq.each(response.data.sort(function(a, b) {
                            return b.match - a.match;
                        }), function(key, data) {

                            var domain = data.domain;
                            var setup  = data.setup;
                            var match  = data.match;
                            var button = `<span class="text-yellow-600 text-base font-bold">Unavailable</span>`;

                            if(response.domain == domain && data.available){ 
                                $form.domain = domain;
                                available = true;
                            }

                            if(data.available){  
                                button = `
                                    <span class='font-bold text-sm'>${$page.props.gs.cur_sym}${parseFloat(setup.pricing.firstPrice['price'] ?? 0).toFixed(2)}</span>
                                    <button class="add-domain py-2 px-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none transition-colors btn--base${ !match ? '-outline' : '' } 
                                        register_domain_btn ms-2" 
                                        data-domain="${domain}" data-id="${setup.id}">
                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
                                        </svg>
                                         Add
                                    </button>`
                                ;
                            }

                            var html = `
                                <div class="col-span-6 md:col-span-4 lg:col-span-3 px-6 py-2.5 my-2 flex flex-col items-center justify-center rounded-md bg-white hover:bg-white/80 transition-colors ${match}">
                                    <span class="text-base font-bold text-center text-sm mb-2 text-[#4855DC]">${domain}</span>
                                    <div class='flex flex-col items-center gap-4 text-end'>
                                        ${button}
                                    </div>
                                </div>`;

                            jq('.show_availability').append(html);
                        });

                        if(available){
                            jq('.availability').html(`
                                <h3 class='mb-4 text-xl'>Congratulations! <span class='text-[#4855DC]'>${response.domain}</span> is available!<h3>
                            `);
                        }else{
                            jq('.availability').html(`<h3 class='mb-4 text-xl'>Sorry! <span class='text-red-600'>${response.domain}</span> is unavailable</h3>`);
                        }
                    },
                    error: function(error) {
                        jq('.availability').html(`<h5 class='text-red-600 text-xl'>${error.responseJSON.messages}<h5>`);
                    }
                });
            }


            jq(document).on('click', '.register_domain_btn', function() {
                jq('.domain').val(jq(this).data('domain'));
                jq('.domain_id').val(jq(this).data('id'));
                hide_element.removeClass('hidden');
                domain_area.addClass('hidden');
            });
        }

        jq('select[name=billing_cycle]').on('change', function() {
            var value = jq(this).val();

            var price = pricings(product.price, 'price', value);
            var setup = pricings(product.price, 'setupFee', value);
            var type = pricings(0, null, value);

            var totalPriceForSelectedItem = pricings(product.price, null, value);

            billingType.text(type);
            basicPrice.text(price);
            billingPrice.text(price);
            setupFee.text(setup);

            finalAmount.text(totalPriceForSelectedItem);
            all_options.attr('data-type', value);

            globalSetup = setup;
            globalPrice = price;

            showSelect(value);
        }).change();


        all_options.on('change', function() {
            var column = jq(this).attr('data-type');
            var getPrice = jq(this).find(":selected").data('price');
            var setup = getPrice[column + '_setup_fee'];

            showSelect(column, false);
        });


        function pricings(price, type, column) {
            try {
                if (!price) {
                    column = column.replaceAll('_', ' ');

                    if (product.payment_type == 1) {
                        column = 'One Time:';
                    }

                    return column.replaceAll(/(?:^|\s)\S/g, function(word) {
                        return word.toUpperCase();
                    });
                }

                if (!type) {
                    var price = product.price[column];
                    var fee = product.price[column + '_setup_fee'];
                    var sum = (parseFloat(fee) + parseFloat(price));

                    return getAmount(sum);
                }

                var amount = 0;

                if (type == 'price') {
                    amount = product.price[column];
                } else {
                    column = column + '_setup_fee';
                    amount = product.price[column];
                }

                return getAmount(amount);

            } catch (message) {
                console.log(message);
            }
        }

        function getAmount(getAmount, length = 2) {
            var amount = parseFloat(getAmount).toFixed(length);
            return amount;
        }


        function showSelect(value, showDropdown = true) {

            try {
                addingSetupFee = 0;
                addingPrice = 0;

                var getColumn = value;
                var getFeeColumn = value + '_setup_fee';

                all_options.each(function(index, data) {
                    var options = jq(data).find('option');
                    var finalText = null;

                    options.each(function(iteration, dropdown) {
                        var dropdown = jq(dropdown);
                        var dropdownOptions = null;
                        var optionSetupFee = '';

                        if (dropdown.data('price')) {
                            var priceForThisItem = dropdown.data('price');
                            var mainText = dropdown.data('text');
                            var display = product.payment_type == 1 ? 'One Time' : pricings(0, null, getColumn);

                            if (product.payment_type == 1) {
                                getColumn = 'monthly'
                            }

                            if (priceForThisItem[getFeeColumn] > 0) {
                                optionSetupFee = ` + ${$page.props.gs.cur_sym}${getAmount(priceForThisItem[getFeeColumn])} ${$page.props.gs.cur_text} Setup Fee`
                            }

                            dropdownOptions = `${$page.props.gs.cur_sym}${getAmount(priceForThisItem[getColumn])} ${$page.props.gs.cur_text} ${display} ${optionSetupFee}`;

                            finalText = mainText + ' ' + dropdownOptions;

                            if (showDropdown) {
                                dropdown.text(finalText);
                            }

                        }

                        if (dropdown.filter(':selected').attr('data-price')) {

                            var configurableOption = jq('.configurablePrice')
                            configurableOption.empty();

                            info += `<div class='flex justify-between fs-12 mt-2 flex-wrap'>
                                    <span><i class='fa fa-angle-double-right'></i> ${jq(data).data('name')}:</span>
                                    <span>${finalText}</span>
                                </div>`

                            configurableOption.append(info);

                            addingSetupFee = sum(addingSetupFee, priceForThisItem[getFeeColumn]);
                            addingPrice = sum(addingPrice, priceForThisItem[getColumn]);

                            setupFee.text(sum(addingSetupFee, globalSetup));
                            billingPrice.text(sum(addingPrice, globalPrice));

                            finalAmount.text(sum(sum(addingSetupFee, globalSetup), sum(addingPrice, globalPrice)));
                        }

                    });

                });

                info = '';

            } catch (message) {
                console.log(message);
            }

        }

        function sum(param1, param2) {
            var amount = parseFloat(param1) + parseFloat(param2);
            return getAmount(amount);
        }


        //For update operation
        if (cart) {
            
            var billingCycle = billing_cycle();

            var column = billingCycle;
            jq(`select[name=billing_cycle] option[value=${column}]`).prop('selected', true).change();
            jq('select[name=billing_cycle]').parent().hide();

            jq('.hide_element').removeClass('hidden');
            jq('.domain_area').addClass('hidden');

            jq('.domain').val(cart.domain);
            jq('.hostname').val(cart.hostname);
            jq('.root_password').val(cart.password);
            jq('.ns1_prefix').val(cart.ns1);
            jq('.ns2_prefix').val(cart.ns2);

            var length = Object.keys(cart.config_options).length;

            for (var i = 0; i <= length; i++) {
                var selectName = Object.keys(cart.config_options)[i];
                var selectOption = Object.values(cart.config_options)[i];

                jq(`select[name='config_options[${selectName}]'] option[value=${selectOption}]`).prop('selected', true);

                var price = pricings(productPrice, 'price', column);
                var setup = pricings(productPrice, 'setupFee', column);
                var type = pricings(0, null, column);

                var totalPriceForSelectedItem = pricings(productPrice, null, column);

                billingType.text(type);
                basicPrice.text(price);
                billingPrice.text(price);
                setupFee.text(setup);

                finalAmount.text(totalPriceForSelectedItem);
                all_options.attr('data-type', column);

                globalSetup = setup;
                globalPrice = price;

                showSelect(column, false);
            }
        }


        new SlimSelect({
            select: '.slim',
            settings: {
                searchText: 'No extension found',
                searchPlaceholder: 'Search extension...'
            }
        });

    });
</script>



<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[34px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-[-4px]"></span>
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
        <div class="xl:flex mx-auto px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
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
                <div class="">
                    {#if product.stock_control && product.stock_quantity <= 0}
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
                                    <h3 class="text-sm font-semibold">
                                        { t('Out of Stock') }
                                    </h3>
                                    <div class="mt-1 text-sm text-yellow-700">
                                        { t('Sorry, this product is currently out of stock') }
                                    </div>
                                </div>
                            </div>
                        </div>
                    {:else}
                        {#if product.domain_register && !cart}
                            <div class="domain_area">
                                <div class="bg-gray-100 rounded-lg p-6">
                                    <h3 class="text-lg mb-3.5">{ t('Choose a Domain') }</h3>

                                    <div class="grid space-y-3">
                                        <label for="register_domain" class="p-3 w-full bg-white border border-gray-200 rounded-lg text-sm focus:border-[#4855DC] focus:ring-[#4855DC]"> 
                                            <div class="flex ">
                                                <input type="radio" id="register_domain" data-form="register_domain_form" checked class="domain-option shrink-0 mt-0.5 border-gray-200 rounded-full text-[#4855DC] focus:ring-0 focus:outline-none checked:border-[#4855DC] disabled:opacity-50 disabled:pointer-events-none">
                                                <span class="text-sm text-gray-500 ms-3">{ t('Register New Domain') }</span>
                                            </div>

                                            <div class="bg-gray-100 mt-3 p-4 rounded-md">
                                                <form class="register_domain_form form">
                                                    <div class="grid grid-cols-12 gap-3">
                                                        <div class="col-span-12 sm:col-span-6">
                                                            <div class="relative">
                                                                <input type="text" name="" class="py-3 px-4 ps-14 pe-16 block w-full border-gray-200 rounded-lg text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none domain_name" placeholder="{ t('example') }" required>
                                                                <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                                                    <span class="text-gray-500">{ t('www.') }</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <select style="padding: 0.765rem 0.8rem 0.765rem 0.8rem; width: 100%; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 0.375rem; font-size: 0.875rem; z-index: 10;" class="slim extension" required>
                                                                {#each domains as domain}
                                                                    <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" value="{ domain.extension }">{ domain.extension }</option>
                                                                {/each}
                                                            </select>
                                                        </div>
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <button type="submit" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-md border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none exclude">
                                                                { t('Check') }
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </label>


                                        <label for="existing_domain" class="p-3 w-full bg-white border border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500">
                                            <div class="flex ">
                                                <input type="radio" id="existing_domain" data-form="domain_form" class="domain-option shrink-0 mt-0.5 border-gray-200 rounded-full text-[#4855DC] focus:ring-0 focus:outline-none checked:border-[#4855DC] disabled:opacity-50 disabled:pointer-events-none">
                                                <span class="text-sm text-gray-500 ms-3">{ t('Use Existing Domain') }</span>
                                            </div>

                                            <div class="bg-gray-100 mt-3 p-4 rounded-md hidden">
                                                <form class="domain_form form">
                                                    <div class="grid grid-cols-12 gap-3">
                                                        <div class="col-span-12 sm:col-span-6">
                                                            <div class="relative">
                                                                <input type="text" name="domain_name" class="py-3 px-4 ps-14 pe-16 block w-full border-gray-200 rounded-lg text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none domain_name" placeholder="{ t('example') }" required>
                                                                <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                                                    <span class="text-gray-500">{ t('www.') }</span>
                                                                </div>
                                                                <div class="absolute inset-y-0 end-0 flex items-center pointer-events-none z-20 pe-4">
                                                                    <span class="text-gray-500">{ t('·') }</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                        
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <input type="text" class="py-3 px-4 block w-full bg-white border-gray-200 rounded-md text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 extension" placeholder="{ t('com') }" required>
                                                        </div>
                                                        <div class="col-span-6 sm:col-span-3">
                                                            <button type="submit" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-md border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none exclude">
                                                                { t('Use') }
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="text-center my-8 availability"></div>
                                    <div class="show_availability grid grid-cols-12 gap-4"></div>
                                </div>
                            </div>
                        {/if}

                        <form class="" onsubmit="{ submit }">
                            <div class="grid grid-cols-12 gap-6 { product.domain_register ? 'hidden hide_element' : null}">
                              
                                <div class="col-span-12 md:col-span-8">
                                    <h3 class="text-lg">{ t('Product Configure') }</h3>
                                    <p class="mt-1 mb-3.5">{ t('Configure your desired options and continue to checkout') }</p>
                                
                                    <div class="bg-gray-100 rounded-lg p-6">
                                        <div>
                                            <h5 class="text-lg mb-1.5">{ product.name }</h5>
                                        </div>
                                        <div>
                                            <h5>{@html nl2br(product.description) }</h5>
                                        </div>
                                    </div>

                                    <div class="mt-5 { product.payment_type == 1 ? 'hidden' : '' }">
                                        <label for="billing_cycle" class="">{ t('Choose Billing Type') }</label>
                                        <select bind:value={ $form.billing_cycle } id="billing_cycle" name="billing_cycle" class="mt-3 py-2.5 sm:py-3 px-4 pe-9 block w-full bg-white border-gray-200 rounded-md text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500">
                                            {@html options}
                                        </select>
                                    </div>
                                </div>

                                <div class="col-span-12 md:col-span-4">
                                    <div class="bg-gray-100 rounded-lg p-6">
                                        <h3 class="text-lg text-center">{ t('Order Summary') }</h3>

                                        <ul class="flex flex-col divide-y divide-gray-200 mt-2">
                                            <li class="inline-flex flex-col gap-x-2 py-3 text-sm font-medium text-gray-800">
                                                <b>{ product.name}</b>
                                                <span class="block italic">{ product.service_category.name }</span>
                                            </li>
                                            <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                                                <span>{ product.name }</span>
                                                <span>{ $page.props.gs.cur_sym } { pricing(product.payment_type, price, 'price' ) }</span>
                                            </li>
                                            <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                                                <span>{ t('Setup Fees') }</span>
                                                <span>{ $page.props.gs.cur_sym } { pricing(product.payment_type, price, 'setup_fee' ) }</span>
                                            </li>
                                            <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                                                <span class="billing_type">{ pricing(product.payment_type, price, 'price', true ) }</span>
                                                <span>{ $page.props.gs.cur_sym } { pricing(product.payment_type, price, 'price' ) }</span>
                                            </li>
                                            <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                                                <span class="font-semibold">{ t('Total') }</span>
                                                <span class="final_amount font-semibold">{ $page.props.gs.cur_sym } { pricing(product.payment_type, price, 'price' ) + pricing(product.payment_type, price, 'setup_fee' ) }</span>
                                            </li>
                                        </ul>

                                        <button type="submit" disabled={$form.processing} class="mt-2.5 w-full py-2.5 sm:py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-md border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none">
                                            {#if $form.processing}
                                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                </svg>
                                                { t('Loading') }...
                                            {:else}
                                                { t('Continue') }
                                            {/if}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    {/if}
                </div>
            </div>
        </div>
    </section>

</svelte:component>