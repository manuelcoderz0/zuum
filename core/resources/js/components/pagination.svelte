<script>
    export let pagination;

    import { inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';

</script>


{#if pagination.links.length > 3}
    <nav class="flex items-center justify-between border-t border-white/10 py-3">
        <div class="flex flex-1 justify-between sm:hidden">
            {#if pagination.prev_page_url}
                <a href="{pagination.prev_page_url}" use:inertia={{ prefetch: true }} class="relative inline-flex items-center rounded border border-gray-700/10 bg-white/90 px-4 py-1.5 text-sm font-medium text-gray-600 hover:bg-white">{ t('Prev') }</a>
            {:else}
                <a href="javascript:void(0)" class="relative mr-3 inline-flex items-center rounded border border-gray-700/10 bg-white/5 px-4 py-1.5 text-sm font-medium text-gray-400 hover:bg-white/5 cursor-not-allowed">{ t('Prev') }</a>
            {/if}

            {#if pagination.next_page_url}
                <a href="{pagination.next_page_url}" use:inertia={{ prefetch: true }} class="relative inline-flex items-center rounded border border-gray-700/10 bg-white/90 px-4 py-1.5 text-sm font-medium text-gray-600 hover:bg-white">{ t('Next') }</a>
            {:else}
                <a href="javascript:void(0)" class="relative ml-3 inline-flex items-center rounded border border-gray-700/10 bg-white/5 px-4 py-1.5 text-sm font-medium text-gray-400 hover:bg-white/5 cursor-not-allowed">{ t('Next') }</a>
            {/if}
        </div>
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-gray-400">
                    { t('Showing') }
                    <span class="font-medium text-gray-500">{pagination.from}</span>
                    { t('to') }
                    <span class="font-medium text-gray-500">{pagination.to}</span>
                    { t('of') }
                    <span class="font-medium text-gray-500">{pagination.total}</span>
                    { t('results') }
                </p>
            </div>
            <div>
                <nav aria-label="pagination" class="isolate inline-flex space-x-1 rounded">
                    {#each pagination.links as link, i}
                        {#if i > 0 && i < pagination.links.length - 1 && i >= pagination.current_page - 3 && i <= pagination.current_page + 1}
                            {#if link.url === null}
                                <a href="javascript:void(0)" class="disabled relative inline-flex items-center justify-center rounded size-8 text-gray-400 inset-ring inset-ring-gray-700/10 hover:bg-white/5 focus:z-20 focus:outline-offset-0 cursor-not-allowed">
                                    {@html link.label}
                                </a>
                            {:else}
                                <a href={link.url} use:inertia={{ prefetch: true }} class="relative inline-flex items-center justify-center rounded size-8 text-sm font-semibold {link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-400 hover:bg-white/5'} inset-ring inset-ring-gray-700/10 focus:z-20 focus:outline-offset-0">{@html link.label}</a>
                            {/if}
                        {/if}
                    {/each}
                </nav>
            </div>
        </div>
    </nav>
{/if}
