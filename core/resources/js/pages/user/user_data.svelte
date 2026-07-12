<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount, billing_cycle, nl2br } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from "svelte";   
    import { default as jq } from 'jquery';
    import SlimSelect from 'slim-select'


    $: page_title = $page.props.page_title;
    $: countries = $page.props.countries;
    $: user = $page.props.user;
    $: mobile_code = $page.props.mobile_code;

    //$: console.log(countries);

    $: form = useForm({
        username: '',
        company: '',
        country: '',
        mobile: '',
        country_code: '',
        mobile_code: mobile_code,
        state: '',
        city: '',
        address: '',
        zip: '',
    })
    function submit(e) {
        e.preventDefault()
        $form.post(route('user.data.submit'), {
            preserveScroll: true,
        })
    }



    onMount(() => {
        "use strict";

        // Set initial country if mobile_code is provided
        if (mobile_code) {
            jq(`option[data-mobile_code="${mobile_code}"]`).attr('selected', true);
            $form.country = jq('select[name=country] :selected').val();
        }

        // Update form values when country changes
        jq('select[name=country]').on('change',function() {
            $form.mobile_code = jq('select[name=country] :selected').data('mobile_code');
            $form.country_code = jq('select[name=country] :selected').data('code');
            jq('.mobile-code').text('+' + jq('select[name=country] :selected').data('mobile_code'));
        });

        // Set initial values for mobile_code and country_code
        $form.mobile_code = jq('select[name=country] :selected').data('mobile_code') || '';
        $form.country_code = jq('select[name=country] :selected').data('code') || '';
        jq('.mobile-code').text('+' + ($form.mobile_code || ''));

        new SlimSelect({
            select: '.slim',
            settings: {
                searchText: 'No extension found',
                searchPlaceholder: 'Search extension...'
            }
        });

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




    <div class="py-[60px]">
        <div class="sm:max-w-screen-md mx-auto md:py-6 px-6 sm:px-6 md:px-16 lg:px-20">
            <div class="grid grid-cols-12 justify-center">
                <div class="col-span-12 bg-white rounded-lg overflow-hidden w-full shadow-sm">
                    
                    <div class="p-[50px]">

                        <form onsubmit={ submit } class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4">                   
                           
                            <div class="sm:col-span-6">
                                <label for="username" class="block text-sm font-medium mb-2">{ t('Username') }</label>
                                <input type="text" bind:value={ $form.username } id="username" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="company" class="block text-sm font-medium mb-2">{ t('Company') }</label>
                                <input type="text" bind:value={ $form.company } id="company" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="country" class="block text-sm font-medium mb-2">{ t('Country') }</label>
                                <select bind:value={ $form.country } id="country" name="country" style="padding: 0.725rem 0.625rem; width: 100%; background-color: #f3f4f6; border: 1px solid #e5e7eb; border-radius: 0.25rem; font-size: 0.875rem; z-index: 10;" class="slim" required>
                                    {#each Object.entries(countries) as [code, country]}
                                        <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" data-mobile_code="{ country.dial_code }" value="{country.country}" data-code="{code}">{country.country}</option>
                                    {/each}
                                </select>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="mobile" class="block text-sm font-medium mb-2">{ t('Mobile') }</label>    
                                <div class="flex rounded-lg">
                                    <div class="px-4 inline-flex items-center min-w-fit rounded-s border border-e-0 border-gray-200 bg-gray-50">
                                        <span class="text-sm text-gray-500 mobile-code"></span>
                                    </div>
                                    <input type="number" bind:value={ $form.mobile } name="mobile" id="mobile" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded-e text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="address" class="block text-sm font-medium mb-2">{ t('Address') }</label>
                                <input type="text" bind:value={ $form.address } id="address" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="state" class="block text-sm font-medium mb-2">{ t('State') }</label>
                                <input type="text" bind:value={ $form.state } id="address" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="zip" class="block text-sm font-medium mb-2">{ t('Zip Code') }</label>
                                <input type="text" bind:value={ $form.zip } id="zip" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="city" class="block text-sm font-medium mb-2">{ t('City') }</label>
                                <input type="text" bind:value={ $form.city } id="city" class="py-3 px-4 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                            </div>

                              

                            <button type="submit" disabled={$form.processing} class="col-span-full w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Submitting') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>

                        </form>
       
                    </div>
                </div>
            </div>
        </div>
    </div>
</svelte:component>