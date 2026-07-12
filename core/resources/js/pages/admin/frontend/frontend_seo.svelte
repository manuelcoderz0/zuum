<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { page } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';

    $: title = $page.props.title;
</script>

<svelte:head>
    <title>{ title }</title>
</svelte:head>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ title }">

    </svelte:component>



</svelte:component>
