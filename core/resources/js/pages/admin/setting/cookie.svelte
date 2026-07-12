<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';
    //import { editor } from '@/js/stores/editor.js';
    import suneditor from 'suneditor'
    import 'suneditor/dist/css/suneditor.min.css'
    import plugins from 'suneditor/src/plugins'


    $: title   = $page.props.title;
    $: cookie  = $page.props.cookie;

    $: form = useForm({
        status:      cookie.data_values.status,
        short_desc:  cookie.data_values.short_desc,
        description: cookie.data_values.description,
    })


    onMount(() => {
        suneditor.create(jq('#description').get(0), {
            height: 300,
            plugins: plugins,
            buttonList: [
                ['undo', 'redo'],
                ['font', 'fontSize', 'formatBlock'],
                ['paragraphStyle', 'blockquote'],
                ['bold', 'underline', 'italic', 'strike', 'subscript', 'superscript'],
                ['fontColor', 'hiliteColor', 'textStyle'],
                ['removeFormat'],
                '/', // Line break
                ['outdent', 'indent'],
                ['align', 'horizontalRule', 'list', 'lineHeight'],
                ['table', 'link', 'image', 'video', 'audio'],
                /** ['imageGallery'] */ // You must add the "imageGalleryUrl". in gkm website
                ['fullScreen', 'showBlocks', 'codeView'],
                ['preview', 'print'],
                ['save', 'template'],
            ],
            defaultStyle: "font-family: inherit; font-size: 14px",
            display: "block",
            placeholder: "Write short description...",
            onChange: (contents) => {
                //console.log('onChange fired:', contents); // This should print the editor content
                $form.description = contents;
            },
            callBackSave: (contents) => {
                //console.log('callBackSave fired:', contents); // ✅ Also works
                $form.description = contents;
            }
        })
    });

    function submit(e) {
        e.preventDefault()
        $form.post($page.url, {
            preserveScroll: true,
            onSuccess: () => {
            },
        });
    }
</script>


<svelte:head>
    <title>{ title }</title>
</svelte:head>

<style>
    /* Editor outer wrapper */
    :global(.sun-editor) {
        border-radius: 8px;
        overflow: hidden;
    }

</style>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">

    </svelte:component>


    <div class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
        <form onsubmit={submit}>
            <div>
                <label for="status" class="block mb-2 text-sm font-medium text-gray-800">{ t('Status') }</label>
                <label class="inline-block cursor-pointer w-full sm:w-auto">
                    <input id="status" bind:checked={$form.status} type="checkbox" class="peer hidden"/>
                    <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                        <span class="enable">{ t('Disabled') }</span>
                        <span class="disable hidden">{ t('Enabled') }</span>
                    </div>
                </label>
            </div>

            <div class="mt-5">
                <label for="short_desc" class="block mb-2  text-sm font-medium text-gray-800">{ t('Short Description') }</label>
                <textarea id="short_desc" bind:value={$form.short_desc} rows="4" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-neutral-300  dark:placeholder-gray-400 " placeholder="Write your thoughts here..."></textarea>
            </div>
 

            <div class="mt-5">
                <label for="description" class="block mb-2  text-sm font-medium text-gray-800">{ t('Long Description') }</label>
                <textarea id="description" bind:value={$form.description} rows="10" class="block p-2.5 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300  dark:placeholder-gray-400 " placeholder="Write your thoughts here..."></textarea>
            </div>
      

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
        </form>
    </div>
</svelte:component>
