<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: contacts   = $page.props.contacts;
    $: countries  = $page.props.countries;

    $: form = useForm({
        firstname: '',
        lastname: '',
        email: '',
        mobile: '',
        mobile_code: '',
        address: '',
        city: '',
        state: '',
        zip: '',
        country: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post( route('user.contact.add'), {
            preserveScroll: true,
            onSuccess: () => {
                $form.reset();
            },
        })
    }


    onMount(() => {
        "use strict"

        jq('select[name=country]').on('change',function() {
            jq('input[name=mobile_code]').val(jq('select[name=country] :selected').data('mobile_code'));
            jq('input[name=country_code]').val(jq('select[name=country] :selected').data('country_code'));
            jq('.mobile-code').text('+' + jq('select[name=country] :selected').data('mobile_code'));
            
            $form.country = jq('select[name=country] :selected').data('country');
            $form.mobile_code = jq('select[name=country] :selected').data('mobile_code');
        });

        jq('input[name=mobile_code]').val(jq('select[name=country] :selected').data('mobile_code'));
        jq('input[name=country_code]').val(jq('select[name=country] :selected').data('country_code'));
        jq('.mobile-code').text('+' + jq('select[name=country] :selected').data('mobile_code'));

        $form.country = jq('select[name=country] :selected').data('country');
        $form.mobile_code = jq('select[name=country] :selected').data('mobile_code');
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
        <div class="xl:flex mx-auto px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
            <div class="hidden xl:block w-[260px] shadow bg-gray-100 rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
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
                <div class="bg-gray-100 shadow rounded-lg p-6 mb-4.5">
                    <div class="w-full">
                        <select name="contact" id="contact" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            {#each contacts as contact}
                                <option value={contact.id}>{contact.firstname} - {contact.email}</option>
                            {/each}
                        </select>
                    </div>
                </div>

                <div class="bg-gray-100 shadow rounded-lg p-6">
                    <h5 class="text-lg mb-5.5">{ t('Add New Contact') }</h5>
                    <form onsubmit="{ submit }">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="">
                                <label for="firstname" class="block text-sm font-medium mb-2">{ t('First Name') }</label>
                                <input bind:value={ $form.firstname } type="text" id="firstname" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="">
                                <label for="lastname" class="block text-sm font-medium mb-2">{ t('Last Name') }</label>
                                <input bind:value={ $form.lastname } type="text" id="lastname" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            
                            <div class="col-span-full">
                                <label for="address" class="block text-sm font-medium mb-2">{ t('Address') }</label>
                                <input bind:value={ $form.address } type="text"  id="address" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="">
                                <label for="country" class="block text-sm font-medium mb-2">{ t('Country') }</label>
                                <select id="country" name="country" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500">
                                    {#each Object.values(countries) as country}
                                        <option data-mobile_code="{ country.dial_code }" data-country="{country.country}" >{country.country}</option>
                                    {/each}
                                </select>
                            </div>
                            <div class="">
                                <label for="mobile" class="block text-sm font-medium mb-2">{ t('Mobile Number') }</label>    
                                <div class="flex rounded">
                                    <div class="px-4 inline-flex items-center min-w-fit rounded-s border border-e-0 border-gray-200 bg-gray-50">
                                        <span class="text-sm text-gray-500 mobile-code"></span>
                                    </div>
                                    <input bind:value={ $form.mobile } type="number" name="mobile" id="mobile" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded-e text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                                </div>
                            </div>
                            <div class="">
                                <label for="email" class="block text-sm font-medium mb-2">{ t('E-mail Address') }</label>
                                <input bind:value={ $form.email } type="email" id="email" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 read-only:bg-gray-50" required>
                            </div>
                            <div class="">
                                <label for="state" class="block text-sm font-medium mb-2">{ t('State') }</label>
                                <input bind:value={ $form.state } type="text"  id="state" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="">
                                <label for="zip" class="block text-sm font-medium mb-2">{ t('Zip Code') }</label>
                                <input bind:value={ $form.zip } type="text"  id="zip" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                            <div class="">
                                <label for="city" class="block text-sm font-medium mb-2">{ t('City') }</label>
                                <input bind:value={ $form.city } type="text"  id="city" class="py-2.5 sm:py-3 px-4 block w-full bg-white border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <button type="submit" disabled={$form.processing} class="col-span-full w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-2.5 text-center inline-flex justify-center items-center">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Saving') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</svelte:component>