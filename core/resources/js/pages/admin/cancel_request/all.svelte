<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import pagination from '@/js/components/pagination.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import { DateTime as dt } from 'luxon';
    import { permit, str_limit } from '@/js/stores/helpers';
    import { useForm, page, inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';


    $: title = $page.props.title;
    $: requests = $page.props.cancel_requests;


    onMount(() => {
        jq(document).on('click', '.add', function () {
            const modal = jq('#edit');
            modal.find('#dialog-title').text(t('Add New Staff'));
          
            jq('#password').attr('required');
        });

    
       
    });

</script>

<svelte:head>
    <title>{ title }</title>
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
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        <svelte:component this={ searchform }></svelte:component>

    </svelte:component>


    <div class="grid grid-cols-1">
        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('Service') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Reason') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Type') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Cancelled By') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Status') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Action') }</span>
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">

                                {#each requests.data as request}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-semibold">
                                                {#if request.service}
                                                    {#if permit('admin.users.detail', $page)}
                                                        <a class="text-blue-600" href="{ route('admin.order.hosting.details', request.service.id) }" use:inertia={{ prefetch: true }}>
                                                            { request.service.product.serviceCategory.name }
                                                        </a>
                                                    {:else}
                                                        <a class="text-blue-600" href="javascript:void(0)">
                                                            { request.service.product.serviceCategory.name }
                                                        </a>
                                                    {/if}
                                                {/if}
                                            </span><br>
                                            <span class="small font-medium">
                                                {#if request.service}
                                                    {#if permit('admin.users.detail', $page)}
                                                        <a class="text-blue-600" href="{ route('admin.users.detail', request.service.user_id) }">
                                                            <span>@</span>{ request.service.user.username }
                                                        </a>
                                                    {:else}
                                                        <a class="text-blue-600" href="javascript:void(0)">
                                                            <span>@</span>{ request.service.user.username }
                                                        </a>
                                                    {/if}
                                                {/if}
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">Username</dt>
                                                <dd class="sm:hidden text-gray-700 mt-1 truncate">h</dd>
                                                <dt class="sr-only">Email</dt>
                                                <dd class="mt-1 text-gray-500 sm:text-gray-700 truncate md:hidden">h</dd>
                                            </dl>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 hidden sm:table-cell">
                                            { str_limit(request.reason, 50) }
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 max-w-[200px] truncate hidden md:table-cell">
                                            <span class="font-semibold">{ request.type }</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                            {#if request.type == 1}
                                                { dt.fromISO(request.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                                <br>
                                                { dt.fromISO(request.created_at).toRelative() }
                                            {:else}
                                                { dt.fromISO(request.service.next_due_date).toFormat('dd LLL yyyy hh:mm a') }
                                                <br>
                                                { dt.fromISO(request.service.next_due_date).toRelative() }
                                            {/if}
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">Status</dt>
                                                <dd class="sm:hidden text-gray-700 mt-1 truncate">{@html request.status_badge}</dd>
                                            </dl>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 hidden md:table-cell">
                                            {@html request.status_badge}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <div class="flex flex-wrap justify-end gap-2">
                                                
                                                <div class="flex gap-2">
                                                    <button command="show-modal" commandfor="edit" data-id="{request.id}" data-title="{ t('Mark as cancellation') }" type="button" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800 edit">
                                                        <svg class="w-2.5 h-2.5 text-white me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" >
                                                            <path d="M3.78181 16.3092L3 21L7.69086 20.2182C8.50544 20.0825 9.25725 19.6956 9.84119 19.1116L20.4198 8.53288C21.1934 7.75922 21.1934 6.5049 20.4197 5.73126L18.2687 3.58024C17.495 2.80658 16.2406 2.80659 15.4669 3.58027L4.88841 14.159C4.30447 14.7429 3.91757 15.4947 3.78181 16.3092Z"/>
                                                            <path d="M14 6L18 10"/>
                                                        </svg>
                                                        { t('Mark as cancellation') }
                                                    </button>
                                                    
                                                    <button command="show-modal" commandfor="confirm" data-reason="{ data.reason }" data-title="{ t('Reason') }" type="button" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-red-600 hover:bg-red-700 focus:ring-red-800 confirm">
                                                        <svg class="size-3 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="none">
                                                            <path d="M14.5 8C14.5 5.23858 12.2614 3 9.5 3C6.73858 3 4.5 5.23858 4.5 8C4.5 10.7614 6.73858 13 9.5 13C12.2614 13 14.5 10.7614 14.5 8Z"  stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M2.5 20C2.5 16.134 5.63401 13 9.5 13C10.5736 13 11.5907 13.2417 12.5 13.6736" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15.55 15.05L20.45 19.95M21.5 17.5C21.5 15.567 19.933 14 18 14C16.067 14 14.5 15.567 14.5 17.5C14.5 19.433 16.067 21 18 21C19.933 21 21.5 19.433 21.5 17.5Z"  stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                        { t('Reason') }
                                                    </button>
                                                   
                                                </div>
                                                <button command="show-modal" commandfor="edit" data-id="{request.id}" data-title="{ t('Delete') }" type="button" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800 edit">
                                                    <svg class="w-2.5 h-2.5 text-white me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" >
                                                        <path d="M3.78181 16.3092L3 21L7.69086 20.2182C8.50544 20.0825 9.25725 19.6956 9.84119 19.1116L20.4198 8.53288C21.1934 7.75922 21.1934 6.5049 20.4197 5.73126L18.2687 3.58024C17.495 2.80658 16.2406 2.80659 15.4669 3.58027L4.88841 14.159C4.30447 14.7429 3.91757 15.4947 3.78181 16.3092Z"/>
                                                        <path d="M14 6L18 10"/>
                                                    </svg>
                                                    { t('Delete') }
                                                </button>
                                                
                                            </div>
                                        </td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-sm text-gray-500">
                                            { t('No request found.') }
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {#if requests.links}
            <svelte:component this={pagination} pagination={requests}></svelte:component>
        {/if}
    </div>

</svelte:component>