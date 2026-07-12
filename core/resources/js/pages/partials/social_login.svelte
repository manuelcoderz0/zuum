<script>
    import { getImage } from '@/js/stores/helpers.js';
    import { page } from '@inertiajs/svelte';

    $: sc = $page.props.gs.socialite_credentials;
</script>


<div class="flex items-center justify-center mb-6 space-x-3">
    {#if sc.facebook == 1}
        <a href="{ route('user.social.login', 'facebook') }" aria-hidden="true" class="flex shrink-0 justify-center items-center rounded transform transition-all duration-300 ease-in-out hover:scale-110">
            <img src="{ getImage('assets/images/soc/facebook.svg') }" alt="Facebook" class="size-8">
        </a>
    {/if}
    {#if sc.google == 1}
        <a href="{ route('user.social.login', 'google') }" aria-hidden="true" class="flex shrink-0 justify-center items-center rounded transform transition-all duration-300 ease-in-out hover:scale-110">
            <img src="{ getImage('assets/images/soc/google.svg') }" alt="Google" class="size-8">
        </a>
    {/if}
    {#if sc.slack == 1}
        <a href="{ route('user.social.login', 'slack') }" aria-hidden="true" class="flex shrink-0 justify-center items-center rounded transform transition-all duration-300 ease-in-out hover:scale-110">
            <img src="{ getImage('assets/images/soc/slack.svg') }" alt="Slack" class="size-8">
        </a>
    {/if}
    {#if sc.github == 1}
        <a href="{ route('user.social.login', 'github') }" aria-hidden="true" class="flex shrink-0 justify-center items-center rounded transform transition-all duration-300 ease-in-out hover:scale-110">
            <img src="{ getImage('assets/images/soc/github.svg') }" alt="GitHub" class="size-8">
        </a>
    {/if}
    {#if sc.linkedin == 1}
        <a href="{ route('user.social.login', 'linkedin') }" aria-hidden="true" class="flex shrink-0 justify-center items-center rounded transform transition-all duration-300 ease-in-out hover:scale-110">
            <img src="{ getImage('assets/images/soc/linkedin.svg') }" alt="LinkedIn" class="size-8">
        </a>
    {/if}
</div>
