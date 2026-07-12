<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import pagination from '@/js/components/pagination.svelte';
    import { page, inertia, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';


    $: title            = $page.props.title;
    $: permissionGroups = $page.props.permissionGroups;
    $: role             = $page.props.role;
    $: permissions      = $page.props.permissions;

    $: form = useForm({
        id: role.id,
        name: role.name,
        permissions: permissions ?? [],
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.roles.save', role.id), {
            preserveScroll: true,
            onSuccess: () => {
                $form.reset();
            },
        });
    }

    function camelCaseToNormal(str) {
        return str
            .replace(/([a-z])([A-Z])/g, '$1 $2')
            .replace(/_/g, ' ')
            .trim()
            .replace(/\b\w/g, l => l.toUpperCase());
    }
</script>

<svelte:head>
    <title>{ title }</title>
</svelte:head>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        <a href="{ route('admin.roles.index') }" use:inertia={{ prefetch: true }} class="text-gray-700 border border-gray-700 hover:bg-gray-800 focus:outline-none  font-medium rounded px-3 py-2 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-4 h-4 me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 6H15.5C17.9853 6 20 8.01472 20 10.5C20 12.9853 17.9853 15 15.5 15H4"/>
                <path d="M6.99998 12C6.99998 12 4.00001 14.2095 4 15C3.99999 15.7906 7 18 7 18"/>
            </svg>
            { t('Back') }
        </a>
    </svelte:component>

    <form onsubmit={submit}>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
            <div class="flex-1">
                <label for="name" class="block mb-2 text-sm font-medium text-gray-800/80">{ t('Name') }</label>
                <input type="text" bind:value={ $form.name } id="name" class="bg-white/5 text-sm text-gray-700/70 placeholder-gray-700/70 w-full border border-gray-900/15 rounded-md px-4" required>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6 mt-6">

            {#each Object.entries(permissionGroups) as [key, group]}
                <div class="grid grid-cols-12 gap-4 mt-6 bg-gray-200/20 p-3 rounded">
                    <!-- Group name -->
                    <div class="col-span-12 sm:col-span-3 text-sm font-medium text-gray-800/80">
                        {camelCaseToNormal(key.replace("Controller", ""))}
                    </div>

                    <!-- Permissions -->
                    <div class="col-span-12 sm:col-span-9 flex flex-wrap gap-3">
                        {#each group as permission}
                            <div class="flex items-center gap-2">
                                <input type="checkbox" id={"perm-" + permission.id} value={permission.id} bind:group={$form.permissions} class="size-3 cursor-pointer"/>
                                <label for={"perm-" + permission.id} class="text-sm focus:outline-none font-medium text-gray-800/80 cursor-pointer">
                                    {permission.name}
                                </label>
                            </div>
                        {/each}
                    </div>
                </div>
            {/each}


            <button type="submit" disabled={$form.processing} class="mt-6 h-10 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">
                {#if $form.processing}
                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                    </svg>
                    { t('Loading') }...
                {:else}
                    { t('Submit') }
                {/if}
            </button>
        </div>
    </form>
</svelte:component>
