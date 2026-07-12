<script>
    import layout from '@/js/pages/layouts/master.svelte';
    import { page } from '@inertiajs/svelte';
    import { onMount } from "svelte";

    $: page_title = $page.props.page_title;
    $: data = $page.props.data;

    onMount(() => {
        // Immediately redirect to the external payment URL
        if (data && data.redirect_url) {
            window.location.href = data.redirect_url;
        }
    });
</script>

<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
        </div>
    </section>

    <section class="bg-white py-12 lg:py-16">
        <div class="flex items-center justify-center min-h-[400px]">
            <div class="text-center">
                <div class="inline-block animate-spin rounded-full h-16 w-16 border-b-4 border-[#4855DC] mb-6"></div>
                <p class="text-xl text-gray-700 font-medium">Redirecting to payment page...</p>
                <p class="text-sm text-gray-500 mt-2">Please wait while we redirect you to Cryptomus</p>
            </div>
        </div>
    </section>
</svelte:component>
