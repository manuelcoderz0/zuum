<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';


    $: title = $page.props.title;
    $: logs  = $page.props.logs;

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
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Login at') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('IP') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Location') }</th>
                                    <th scope="col" class="py-3.5 whitespace-nowrap pl-3 pr-4 sm:pr-6">
                                        <div class="flex justify-end">
                                            <span class="text-sm font-semibold text-gray-700 hidden md:table-cell">
                                                { t('Browser | OS') }
                                            </span>
                                        </div>
                                    </th>

                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each logs.data as log}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-bold">{ log.user.fullname }</span>
                                            <br>
                                            <span class="small font-medium">
                                                <a class="text-blue-600" href="{ route('admin.users.detail', log.user_id) }" use:inertia={{ prefetch: true }}><span>@</span>{ log.user.username }</a>
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">{ t('Login at') }</dt>
                                                <dd class="sm:hidden text-gray-600 mt-1 truncate">{ dt.fromISO(log.created_at).toFormat('dd LLL yyyy hh:mm a') }</dd>
                                            </dl>
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                            { dt.fromISO(log.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(log.created_at).toRelative() }
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                            <span class="font-semi-bold">
                                                <a href="{ route('admin.report.login.ipHistory',[log.user_ip]) }" use:inertia={{ prefetch: true }} class="text-blue-600">
                                                    { log.user_ip  }
                                                </a>
                                            </span>
                                            { log.details }
                                        </td>

                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            { log.city }
                                            <br>
                                            { log.country }
                                        </td>
                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            { log.browser}
                                            <br>
                                            { log.os }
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
