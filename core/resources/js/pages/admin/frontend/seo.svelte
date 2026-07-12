<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import imgUp from '@/js/components/image-uploader.svelte';
    import { page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import Choices from 'choices.js';
    import { onMount } from 'svelte';
    import 'choices.js/public/assets/styles/choices.css';

    $: title = $page.props.title;
    $: seo   = $page.props.seo;

    $: form = useForm({
        image:         seo.data_values.image,
        keywords:      seo.data_values.keywords,
        description:   seo.data_values.description,
        social_title:  seo.data_values.social_title,
        social_description: seo.data_values.social_description,
    })

    onMount(() => {
        new Choices('.choices', {
            addChoices: true,
            addItems: true,
            searchEnabled: true,
            shouldSort: false,
            itemSelectText: '',
            removeItems: true,
            removeItemButton: true,
        });
    });

    function submit(e) {
        e.preventDefault()
        $form.post( route('admin.frontend.sections.content', 'seo'), {
            preserveScroll: true,
        });
    }
</script>


<svelte:head>
    <title>{ title }</title>
</svelte:head>


<style>
    @media (min-width: 768px) {
        .md\:grid-cols-12 {
            grid-template-columns: repeat(12, minmax(0, 1fr));
        }
    }

    :global(.admin-wrapper .choices[data-type*=select-one]::after) {
        display: none;
    }

    :global(.admin-wrapper .choices__inner) {
        background-color: #f9fafb; /* Tailwind's bg-gray-50 */
        border: 1px solid #d1d5db !important; /* border-gray-300 */
        border-radius: 0.45rem !important;     /* rounded-lg */
        padding: 0.405rem 1.5rem 0.525rem 0.525rem; /* match p-2.5 and right space for icon */
        font-size: 0.875rem;       /* text-sm */
        font-weight: 500;          /* font-medium */
        color: #4b5563;            /* text-gray-600 */
        width: 100%;
        cursor: pointer;
        line-height: 1.5;
        min-height: auto; /* override default Choices height */
        transition: box-shadow 0.2s ease, border-color 0.2s ease;
    }


    :global(.admin-wrapper .choices__list--dropdown),
    :global(.admin-wrapper .choices__list[aria-expanded]) {
        background-color: #f9fafb;
        border: 1px solid #d1d5db !important;
        border-radius: 0.5rem !important;
        font-size: 0.875rem;
        margin-top: 0.25rem; /* Tailwind's mt-1 */
        z-index: 50;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); /* subtle dropdown shadow */
        overflow: hidden;
    }

    /* ======= Option items ======= */
    :global(.admin-wrapper .choices__item--choice) {
        padding: 0.5rem 0.75rem !important;
        cursor: pointer;
        font-weight: 500;
        color: #4b5563 !important; /* text-gray-600 */
        transition: background 0.2s ease, color 0.2s ease;
    }

    :global(.admin-wrapper .choices__list--multiple .choices__item) {
        background-color: #f0f5f8;
        border: 1px solid #d7d7d7;
        color: #111827;
        border-radius: 5px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 500;
        margin-right: 4px;
        margin-bottom: 4px;
    }

    :global(.admin-wrapper .choices__list--multiple .choices__item.is-highlighted) {
        background-color: #1e3a8a; /* darker blue */
        border-color: #1e3a8a;
    }

    :global(.admin-wrapper .choices__list--multiple .choices__item .choices__button) {
        color: #111827;       /* text-gray-600 */
        opacity: 1;           /* make sure it’s visible */
    }

    :global(.admin-wrapper .choices[data-type*=select-multiple] .choices__button,
        .choices[data-type*=text] .choices__button) {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none'%3E%3Cpath d='M18 6L6.00081 17.9992M17.9992 18L6 6.00085' stroke='%234b5563' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-size: 12px;  /* adjust size */
        background-repeat: no-repeat;
        opacity: 1;
        border-left: 1px solid #e5e7eb; /* optional: Tailwind gray-200 */
    }

    :global(.admin-wrapper .choices__input) {
        outline: none !important;
        box-shadow: none !important;
        display: inline-block;
        vertical-align: baseline;
        background-color: #f9f9f9;
        font-size: 14px;
        margin-bottom: 5px;
        border: 0;
        border-radius: 0;
        max-width: 100%;
        padding: 4px 0 4px 2px;
    }


    /* Hover effect */
    :global(.admin-wrapper .choices__list--multiple .choices__item .choices__button:hover) {
        color: #111827;       /* text-gray-900 */
    }

    /* Hover and selected styles */
    :global(body .admin-wrapper  .choices__list--dropdown .choices__item--choice:hover),
    :global(body .admin-wrapper  .choices__list--dropdown .choices__item--choice.is-highlighted) {
        background-color: #3b82f6 !important;
        color: #ffffff !important;
        font-weight: 600;
    }

    /* Selected state */
    :global(body .admin-wrapper  .choices__item--selectable.is-selected) {
        background-color: #3b82f6 !important;
        color: #ffffff !important;
        font-weight: 600;
    }


    /* ======= Focus ring ======= */
    :global(.admin-wrapper .choices__inner.is-focused) {
        outline: 2px solid #3b82f6; /* Tailwind focus:outline-blue-500 */
        outline-offset: 2px;
    }

    /* ======= Placeholder text style ======= */
    :global(.admin-wrapper .choices__placeholder) {
        color: #9ca3af; /* text-gray-400 */
        opacity: 1;
    }
</style>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ title }">

    </svelte:component>

    <div class="bg-white p-4 rounded-lg admin-wrapper">
        <form onsubmit={submit} class="grid grid-cols-1 md:grid-cols-12 gap-4">
            <input type="hidden" name="type" value="data">
            <input type="hidden" name="seo_image" value="1">
            <div class="md:col-span-4">
                <label for="image" class="block mb-2 text-sm font-medium text-gray-800">{ t('Seo Image') }</label>
                <svelte:component this={ imgUp } bind:image={ $form.image } type="seo" required={false} />
                {#if $form.errors.image}
                    <small class="form-error text-red-600">{$form.errors.image}</small>
                {/if}
            </div>
            <div class="md:col-span-8">
                <div class="mb-5">
                    <label for="keywords" class="block mb-2 text-sm font-medium text-gray-800">{ t('Meta Description') }</label>
                    <select id="keywords" bind:value={$form.keywords} class="choices w-full" multiple required>
                        {#if $form.keywords}
                            {#each $form.keywords as keyword}
                                <option value={keyword}>{keyword}</option>
                            {/each}
                        {/if}
                    </select>
                </div>

                <div class="mb-5">
                    <label for="description" class="block mb-2 text-sm font-medium text-gray-800">{ t('Meta Description') }</label>
                    <textarea id="description" bind:value={$form.description}  rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-neutral-300" required></textarea>
                </div>

                <div class="mb-5">
                    <label for="social_title" class="block mb-2 text-sm font-medium text-gray-800">{ t('Social Title') }</label>
                    <input type="text" id="social_title" bind:value={$form.social_title} class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-neutral-300" required />
                </div>

                <div class="mb-5">
                    <label for="social_description" class="block mb-2 text-sm font-medium text-gray-800">{ t('Social Description') }</label>
                    <textarea id="social_description" bind:value={$form.social_description}  rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-neutral-300" required></textarea>
                </div>

                <button type="submit" disabled={$form.processing} class="h-10 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">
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
    </div>
</svelte:component>
