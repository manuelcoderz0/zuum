<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';    
    import { DateTime as dt } from 'luxon';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';

    $: page_title = $page.props.page_title;
    $: logs  = $page.props.logs;
    $: user = $page.props.user;
</script>

<svelte:head>
    <title>{ page_title }</title>
</svelte:head>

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

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(page_title) }">
        {#if user}
            <a href="{ route('admin.users.notification.single', user.id) }" use:inertia={{ prefetch: true }} class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-4 h-4 me-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5">
                    <path d="M21.0477 3.05293C18.8697 0.707363 2.48648 6.4532 2.50001 8.551C2.51535 10.9299 8.89809 11.6617 10.6672 12.1581C11.7311 12.4565 12.016 12.7625 12.2613 13.8781C13.3723 18.9305 13.9301 21.4435 15.2014 21.4996C17.2278 21.5892 23.1733 5.342 21.0477 3.05293Z" />
                    <path d="M11.4999 12.5L14.9999 9" />
                </svg>
                { t('Send Notification') }
            </a>
        {:else}
            <svelte:component this={ searchform }></svelte:component>
        {/if}

    </svelte:component>

    <div class="grid grid-cols-1">
        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('User') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Sent') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Sender') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Subject') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Action') }</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each logs.data as log}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            {#if log.user}
                                            <span class="font-bold">{ log.user.fullname }</span>
                                            <br>
                                            <span class="small font-medium">
                                                <a class="text-blue-600" href="{$page.url}?search={log.user.username}" use:inertia><span>@</span>{ log.user.username }</a>
                                            </span>
                                            {:else}
                                                <span class="font-bold">{ t('System') }</span>
                                            {/if}
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                            { dt.fromISO(log.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(log.created_at).toRelative() }
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            <span>{ log.notification_type }</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                            { log.subject }
                                        </td>

                                        
                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="javascript:void(0)" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                    <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                    <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                </svg>
                                                { t('Details') }
                                            </a>
                                        </td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-sm text-gray-500">
                                            { t('No transactions found.') }
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {#if logs.links}
            <svelte:component this={pagination} pagination={logs}></svelte:component>
        {/if}
    </div>
</svelte:component>
