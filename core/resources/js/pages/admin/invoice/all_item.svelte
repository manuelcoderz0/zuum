<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import seo  from '@/js/components/seo.svelte';
    import { showAmount, append_query, permit } from '@/js/stores/helpers';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';


    $: title    = $page.props.title;
    $: domain   = $page.props.domain;
    $: invoices_items = $page.props.invoices_items;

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
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('User') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Invoice') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Date') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Total') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Action') }</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each invoices_items.data as invoices_item}
                                    {@const invoice = invoices_item.invoice}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-bold">{ invoices_item.user.fullname }</span>
                                            <br>
                                            <span class="small font-medium">
                                                {#if permit('admin.users.detail', $page)}
                                                    <a class="text-blue-600" href="{ route('admin.users.detail', invoices_item.user.id) }" use:inertia={{ prefetch: true }}><span>@</span>{ invoices_item.user.username }</a>           
                                                {:else}
                                                    <a class="text-blue-600" href="javascript:void(0);"><span>@</span>{ invoices_item.user.username }</a>           
                                                {/if}
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">{ t('Invoice') }</dt>
                                                <dd class="sm:hidden text-blue-600 mt-1 truncate">
                                                    {#if permit('admin.users.detail', $page)}
                                                        <a href="{ route('admin.invoices.details', invoice.id) }" use:inertia={{ prefetch: true }}>
                                                            { invoice.get_invoice_number }
                                                        </a> 
                                                    {:else}
                                                        <a href="javascript:void(0)">
                                                            { invoice.get_invoice_number }
                                                        </a> 
                                                    {/if}
                                                </dd>
                                            </dl>
                                        </td>

                                        <td class="whitespace-nowrap text-blue-600 px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                            {#if permit('admin.users.detail', $page)}
                                                <a href="{ route('admin.invoices.details', invoice.id) }" use:inertia={{ prefetch: true }}>
                                                    { invoice.get_invoice_number }
                                                </a> 
                                            {:else}
                                                <a href="javascript:void(0)">
                                                    { invoice.get_invoice_number }
                                                </a> 
                                            {/if}
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative hidden md:table-cell group truncate">
                                            { dt.fromISO(invoice.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(invoice.created_at).toRelative() }
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm relative ">
                                            <span class="font-bold">
                                                { showAmount(invoice.amount) }
                                            </span><br>
                                            {@html invoice.show_status } 
                                        </td>

                                       
                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            {#if permit('admin.invoices.details', $page)}
                                                <a href="{ route('admin.invoices.details', invoice.id) }" use:inertia={{ prefetch: true }} class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                    <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                        <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                    </svg>
                                                    { t('Details') }
                                                </a>
                                            {:else}
                                                <a href="javascript:void(0)" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                    <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                        <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                    </svg>
                                                    { t('Details') }
                                                </a>
                                            {/if}
                                            
                                        </td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-sm text-gray-500">
                                            { t('No invoices found.') }
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {#if invoices_items.links}
            <svelte:component this={pagination} pagination={invoices_items}></svelte:component>
        {/if}
    </div>
</svelte:component>