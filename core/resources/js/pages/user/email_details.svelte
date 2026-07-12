<script>
    import { inertia, page } from '@inertiajs/svelte';

    $: email = $page.props.email
</script>

<style>
    .info{
        margin-top: 40px;
        margin-left: 40px;
        margin-bottom: 25px;
    }
    p{
        margin: 0;
        margin-bottom: 10px;
    }
    h4{
        margin: 0;
        margin-bottom: 10px;
    }
</style>

{ @html email.message }