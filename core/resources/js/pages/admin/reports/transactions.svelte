<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import { showAmount } from '@/js/stores/helpers';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';


    $: title = $page.props.title;
    $: transactions = $page.props.transactions;
    $: remarks = $page.props.remarks;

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
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('TRX') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Details') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Transacted') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Balance') }</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each transactions.data as trx}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-bold">{ trx.user.fullname }</span>
                                            <br>
                                            <span class="small font-medium">
                                                <a class="text-blue-600" href="{$page.url}?search={trx.user.username}" use:inertia><span>@</span>{ trx.user.username }</a>
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">{ t('TRX') }</dt>
                                                <dd class="sm:hidden text-gray-600 mt-1 truncate">{ trx.trx }</dd>
                                            </dl>
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                            <span>{ trx.trx }</span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                            { trx.details }
                                        </td>

                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            { dt.fromISO(trx.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(trx.created_at).toRelative() }
                                        </td>
                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <span class="font-bold { trx.trx_type == '+' ? 'text-green-600' : 'text-red-600' }">
                                                { trx.trx_type } { showAmount(trx.amount) }
                                            </span><br>
                                            { showAmount(trx.post_balance) }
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

        {#if transactions.links}
            <svelte:component this={pagination} pagination={transactions}></svelte:component>
        {/if}
    </div>
</svelte:component>
