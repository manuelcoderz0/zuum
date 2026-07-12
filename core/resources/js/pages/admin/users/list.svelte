<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { page } from '@inertiajs/svelte';
    import { inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';

    $: title = $page.props.title;
    $: users = $page.props.users;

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
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('Name') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Email-Mobile') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Country') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Joined At') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Action') }</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each users.data as user}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-bold">{ user.fullname }</span>
                                            <br>
                                            <span class="font-medium">
                                                <a class="text-blue-600" href="{ route('admin.users.detail', user.id) }"><span>@</span>{ user.username }</a>
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">{ t('Category') }</dt>
                                                <dd class="sm:hidden text-gray-600 mt-1 truncate">{ user.email }</dd>
                                            </dl>
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden sm:table-cell">
                                            { user.email }<br>{ user.phone }
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-0 truncate">
                                            { user.country_name }
                                        </td>
                                        <td class="whitespace-nowrap text-gray-600 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            { dt.fromISO(user.created_at).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(user.created_at).toRelative() }
                                        </td>
                                        <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            <a href="{ route('admin.users.detail', user.id) }" use:inertia={{ prefetch: true }} class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                <svg class="w-2.5 h-2.5 text-white me-1.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"  stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" >
                                                    <path d="M3.78181 16.3092L3 21L7.69086 20.2182C8.50544 20.0825 9.25725 19.6956 9.84119 19.1116L20.4198 8.53288C21.1934 7.75922 21.1934 6.5049 20.4197 5.73126L18.2687 3.58024C17.495 2.80658 16.2406 2.80659 15.4669 3.58027L4.88841 14.159C4.30447 14.7429 3.91757 15.4947 3.78181 16.3092Z"/>
                                                    <path d="M14 6L18 10"/>
                                                </svg>
                                                { t('Details') }
                                            </a>
                                        </td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-sm text-gray-500">
                                            { t('No users found.') }
                                        </td>
                                    </tr>
                                {/each}

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {#if users.links}
            <svelte:component this={pagination} pagination={users}></svelte:component>
        {/if}


    </div>
</svelte:component>
