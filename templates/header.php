
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, viewport-fit=cover"
    />
    <title>FloraDesk</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=Instrument+Serif&display=swap"
      rel="stylesheet"
    />
    <link href="/assets/css/output.css" rel="stylesheet" />
  </head>
  <body class="bg-bg font-sans text-sm leading-5 text-tx tabular-nums">
   
    <svg width="0" height="0" class="absolute">
      <defs>
        <symbol id="search" viewBox="0 0 24 24">
          <circle cx="11" cy="11" r="8" />
          <path d="m21 21-4.3-4.3" />
        </symbol>
        <symbol id="sun" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="4" />
          <path
            d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"
          />
        </symbol>
        <symbol id="leaf" viewBox="0 0 24 24">
          <path
            d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"
          />
          <path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12" />
        </symbol>
        <symbol id="plus" viewBox="0 0 24 24">
          <path d="M5 12h14M12 5v14" />
        </symbol>
        <symbol id="box" viewBox="0 0 24 24">
          <path
            d="M21 8v8a2 2 0 0 1-1 1.73l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.73l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"
          />
          <path d="m3.3 7 8.7 5 8.7-5M12 22V12" />
        </symbol>
        <symbol id="pin" viewBox="0 0 24 24">
          <path d="M20 10c0 6-8 12-8 12S4 16 4 10a8 8 0 0 1 16 0Z" />
          <circle cx="12" cy="10" r="3" />
        </symbol>
        <symbol id="wind" viewBox="0 0 24 24">
          <path
            d="M17.7 7.7a2.5 2.5 0 1 1 1.8 4.3H2M9.6 4.6A2 2 0 1 1 11 8H2M12.6 19.4A2 2 0 1 0 14 16H2"
          />
        </symbol>
        <symbol id="drop" viewBox="0 0 24 24">
          <path
            d="M12 22a7 7 0 0 0 7-7c0-2-1-3.9-3-5.5s-3.5-4-4-6.5c-.5 2.5-2 4.9-4 6.5C6 11.1 5 13 5 15a7 7 0 0 0 7 7z"
          />
        </symbol>
        <symbol id="cal" viewBox="0 0 24 24">
          <rect x="3" y="4" width="18" height="18" rx="2" />
          <path d="M16 2v4M8 2v4M3 10h18" />
        </symbol>
        <symbol id="bulb" viewBox="0 0 24 24">
          <path
            d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1 .2 2.2 1.5 3.5.7.7 1.3 1.5 1.5 2.5M9 18h6M10 22h4"
          />
        </symbol>
        <symbol id="bars" viewBox="0 0 24 24">
          <path d="M18 20V10M12 20V4M6 20v-6" />
        </symbol>
        <symbol id="dl" viewBox="0 0 24 24">
          <path
            d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"
          />
        </symbol>
        <symbol id="cloud" viewBox="0 0 24 24">
          <path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />
        </symbol>
        <symbol id="arr" viewBox="0 0 24 24">
          <path d="M5 12h14m-7-7 7 7-7 7" />
        </symbol>
        <symbol id="warn" viewBox="0 0 24 24">
          <path
            d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3M12 9v4M12 17h.01"
          />
        </symbol>
        <symbol id="heart" viewBox="0 0 24 24">
          <path
            d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"
          />
        </symbol>
      </defs>
    </svg>

    <header
      class="flex justify-between h-16 items-center gap-6 border-b border-line px-4 lg:px-8"
    >
  
      <a href="/index.php" class="flex items-center gap-2 text-lg font-semibold"
        ><svg class="i !size-5 text-ac"><use href="#leaf" /></svg>FloraDesk</a
      >

      

      <a href="/ajouter.php"
                    class="inline-flex h-9 items-center gap-2 rounded-lg bg-ac px-4 font-medium text-acfg transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ac">
                    <svg class="i"><use href="#plus" /></svg>Add Plante
                  </a>
    </header>