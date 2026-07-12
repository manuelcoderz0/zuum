<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm, router, InfiniteScroll as is  } from '@inertiajs/svelte';
    import { showAmount, nl2br, get_image, show_amount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: result = $page.props.result;
    $: tlds = $page.props.tlds;

</script>


<svelte:head>
    <title>{ page_title }</title>
</svelte:head>


<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <p class="text-white text-sm">{ t('Find your new domain name. Enter your desired domain name or keyword below to check availability') }</p>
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

                <div class="mt-12">

                    <div class="grid grid-cols-1">
                        <div class="flex flex-col">
                            <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                                    <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                                        <svelte:component this={is} data="tlds">
                                        <table class="min-w-full divide-y divide-gray-300">
                                            <thead class="bg-gray-100">
                                                <tr>
                                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('Domain') }</th>
                                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('New Price') }</th>
                                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Renewal') }</th>
                                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Transfer') }</th>
                                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6 hidden md:table-cell">
                                                        <span class="sr-only">{ t('Action') }</span>
                                                    </th>
                                                </tr>
                                            </thead>

                                        
                                            <tbody class="divide-y divide-gray-200 bg-white">
                                                {#each tlds.data as tld}
                                                    <tr>
                                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                                            <span class="font-bold text-blue-600">
                                                                { tld.extension }
                                                            </span>
                                                        </td>

                                                        <td class="whitespace-nowrap text-gray-500 px-3 py-4 font-medium text-sm">
                                                            { show_amount(tld.pricing.firstPrice.price) }
                                                        </td>

                                                        <td class="whitespace-nowrap text-gray-500 px-3 py-4 font-medium text-sm">
                                                            { show_amount(tld.renewPriceForOneYear ?? 'N/A') }
                                                        </td>

                                                        <td class="whitespace-nowrap text-gray-500 px-3 py-4 text-sm hidden md:table-cell">
                                                            { show_amount(tld.renewPriceForOneYear ?? 'N/A') }
                                                        </td>
                                                    
                                                        <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 hidden md:table-cell">
                                                            <a href="{ route('register.domain') }" use:inertia class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                                <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                                    <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                                    <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                                </svg>
                                                                { t('Register') }
                                                            </a>
                                                        </td>
                                                    </tr>
                                                {:else}
                                                    <tr>
                                                        <td colspan="5" class="text-center py-4 text-sm text-gray-500">
                                                            { t('No tld found.') }
                                                        </td>
                                                    </tr>
                                                {/each}
                                            </tbody>
                                            
                                        </table>
                                        </svelte:component>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </section>
</svelte:component>