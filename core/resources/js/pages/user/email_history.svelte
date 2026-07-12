<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import pagination from '@/js/components/pagination.svelte';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: emails = $page.props.emails;

     onMount(() => {
        jq('.details').on('click', function () {
            var modal = jq('#details');

            var message = jq(this).data('message');
            var details = `<iframe src="${message}" height="500" width="100%" title="{ t('Email Details') }"></iframe>`

            jq('.detail').html(details)
        });
    });
</script>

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
        <div class="xl:flex mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
            <div class="hidden xl:block w-[260px] shadow bg-gray-100 rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
                <h2 class="text-xl font-medium mb-4">{ t('Actions') }</h2>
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

                <div class="grid grid-cols-1">
                    <div class="flex flex-col">
                        <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                                <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('Subject') }</th>
                                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Sent') }</th>
                                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                    <span class="sr-only">{ t('Action') }</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            {#each emails.data as email}
                                                <tr>
                                                    <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                                        <span class="">{ email.subject }</span>
                                                        <dl class="lg:hidden font-normal">
                                                            <dt class="sr-only sm:hidden">{ t('Date') }</dt>
                                                            <dd class="sm:hidden text-gray-600 mt-1 truncate">{ dt.fromISO(email.created_at).toFormat('dd LLL yyyy hh:mm a') }</dd>
                                                        </dl>
                                                    </td>

                                                    <td class="whitespace-nowrap max-w-[200px] px-3 py-4 font-medium text-sm hidden sm:table-cell truncate">
                                                        { dt.fromISO(email.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                                        <br>
                                                        { dt.fromISO(email.created_at).toRelative() }
                                                    </td>
                                                
                                                    <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                        <button command="show-modal" commandfor="details" type="button" data-message="{ route('user.email.details', email.id) }" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800 details">
                                                            <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                                <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                                <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                            </svg>
                                                            { t('Details') }
                                                        </button>
                                                    </td>
                                                </tr>
                                            {:else}
                                                <tr>
                                                    <td colspan="3" class="text-center py-4 text-sm text-gray-500">
                                                        { t('No emails found.') }
                                                    </td>
                                                </tr>
                                            {/each}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    {#if emails.links}
                        <svelte:component this={pagination} pagination={emails}></svelte:component>
                    {/if}
                </div>

            </div>
        </div>
    </section>





    <el-dialog>
        <dialog id="details" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">
                                    <h3 id="dialog-title" class="text-lg mb-3 font-semibold text-gray-700">{ t('Email Details') }</h3>
                       
                                    <div class="detail"></div>
                                </div>
                            </div>
                        </div>
                   
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>
</svelte:component>