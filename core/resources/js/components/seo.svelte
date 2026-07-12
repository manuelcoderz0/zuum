<script>
    import { siteLogo, siteFavicon, getImage } from '@/js/stores/helpers.js';

    $: title =       $$props.title       || "ZuumHost";
    $: description = $$props.description || "ZuumHost — where movies go beyond the screen. Join a community of film lovers and filmmakers shaping the future of cinema.";
    $: keywords =    $$props.keywords    || "ZuumHost, Streaming, Movies, TV Shows";
</script>


<svelte:head>
    <title>{ title } - ZuumHost</title>
    <meta name="description" content={ description } />
    <meta name="keywords" content={ keywords } />
    <meta name="title" content="{ title } - ZuumHost">
    <link rel="shortcut icon" href="{ siteFavicon() }" type="image/x-icon">

    <!-- Apple Stuff -->
    <link rel="apple-touch-icon" href="{ siteFavicon() }">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <meta name="apple-mobile-web-app-title" content="{ title } - ZuumHost">


    <!-- Google / Search Engine Tags -->
    <meta itemprop="name" content="{ title } - ZuumHost">
    <meta itemprop="description" content="{ description }">
    <meta itemprop="image" content="{ siteLogo() }">

    <!-- Facebook Meta Tags -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{ title } - ZuumHost">
    <meta property="og:description" content="{ description }">
    <meta property="og:image" content="{ siteLogo() }">
    <meta property="og:image:type" content="image/svg+xml">

    <meta property="og:image:width" content="300">
    <meta property="og:image:height" content="250">
    <meta property="og:url" content="{ route().current() }">

    <!-- Twitter Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
</svelte:head>
