<?php



require __DIR__ . '/../config.php';
require __DIR__ . '/../includes/plantes.php';


$plantes = getPlantes();


require __DIR__ . '/../templates/header.php';
?>

    <!-- Main dashboard content -->
    <main
      class="mx-auto grid max-w-[1440px] animate-rise gap-6 p-4 motion-reduce:animate-none lg:p-8"
    >
      <!-- Page title and weather section -->
      <section class="flex flex-wrap items-end justify-between gap-6">
        <div>
          <h1 class="font-serif text-[44px] leading-[1.1] tracking-[-0.02em]">
            Daily Nursery Overview
          </h1>
          <p class="mt-2 text-base leading-6 text-tx2">
            Inventory, watering and weather for the nursery
          </p>
          <a href="#inv" class="mt-4 inline-flex items-center gap-2 font-medium transition-colors hover:text-ac">View
            inventory <svg class="i">
              <use href="#arr" />
            </svg></a>
        </div>
      
        <!--weather aside-->
        <aside aria-label="Weather"
          class="grid w-full grid-cols-[auto_1fr] items-center gap-x-6 gap-y-1 rounded-2xl border border-line bg-card px-5 py-4 lg:w-auto lg:min-w-[340px]">
          <!-- City search (always visible) -->
          <form id="city-form" class="col-span-2 mb-2 flex gap-2">
            <label class="search flex-1 bg-bg">
              <svg class="i">
                <use href="#pin" />
              </svg>
              <input id="city-input" placeholder="Search a city" aria-label="City"
                class="w-full bg-transparent text-tx outline-none" />
            </label>
            <button id="city-submit" type="submit"
              class="h-9 rounded-lg border border-line bg-raised px-3 font-medium text-tx transition hover:brightness-95 disabled:opacity-60">
              Search
            </button>
          </form>
      
          <!-- Error (hidden until something fails) -->
          <p id="weather-error-message" class="col-span-2 mb-1 hidden text-[#e0805e]"></p>
      
          <!-- Loader: replaces the weather data while a city is loading -->
          <div id="weather-loader" class="col-span-2 hidden">
            <div class="flex h-36 items-center justify-center">
              <l-grid id="weather-loading" size="60" speed="1.5" color="black"></l-grid>
            </div>
          </div>
      
          <!-- Weather data: hidden while loading -->
          <div id="weather-content" class="col-span-2">
            <div class="grid grid-cols-[auto_1fr] items-center gap-x-6 gap-y-1">
      
              <p id="weather-city" class="col-span-2 mb-1 font-medium text-tx"></p>
      
              <div>
                <b id="weather-temp" class="text-[32px] font-medium leading-none"></b>
                <div id="weather-summary" class="mt-1 text-tx2"></div>
              </div>
      
              <div class="grid gap-1 text-tx2">
                <span class="flex items-center gap-2">
                  <svg class="i">
                    <use href="#wind" />
                  </svg><span id="weather-wind"></span>
                </span>
                <span class="flex items-center gap-2">
                  <svg class="i">
                    <use href="#drop" />
                  </svg><span id="weather-rain"></span>
                </span>
              </div>
      
              <div id="weather-note" class="col-span-2 mt-2 border-t border-line pt-3 text-tx2"></div>
            </div>
          </div>
        </aside>
      </section>

      <!-- Inventory statistics section -->
      <section class="flex flex-col gap-4 md:flex-row  ">
        <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
          <span class="text-tx2">Plant references</span>
          <b id="plantReference" class="mt-2 block text-[32px] font-medium leading-none">0</b>
        </div>

        <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
          <span class="text-tx2">Total plants</span>
          <b id="totalPlants" class="mt-2 block text-[32px] font-medium leading-none">0</b>
        </div>

        <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
          <span class="text-tx2">Total units</span>
          <b id="totalUnits" class="mt-2 block text-[32px] font-medium leading-none">0</b>
        </div>

        <div class="min-w-0 flex-1 rounded-2xl border border-line bg-card px-6 py-5">
          <span class="text-tx2">Inventory value</span>
          <b class="mt-2 block text-[32px] font-medium leading-none">
            <span id="incomeValue">0</span><small class="ml-1 text-base font-normal text-tx3">DH</small>
          </b>
        </div>
      </section>

      <!--plants inventory sections-->
      <section id="inv" class="grid items-start gap-6 lg:grid-cols-[1fr_340px]">

              <!-- Plant inventory -->
              <div class="panel">

              
                <div class="flex items-center justify-between gap-4">
                  <h2 class="text-lg font-medium leading-6">Plant inventory</h2>
                  <button
                    data-open-form
                    class="inline-flex h-9 items-center gap-2 rounded-lg bg-ac px-4 font-medium text-acfg transition hover:brightness-110 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-ac"
                  >
                    <svg class="i"><use href="#plus" /></svg>Add plant
                  </button>
                </div>

                
                <div class="mb-5 mt-4 flex flex-wrap gap-2">
                  <label class="search min-w-[200px] flex-1 bg-card">
                    <svg class="i"><use href="#search" /></svg>
                    <input
                      id="searchInput"
                      placeholder="Search by name"
                      aria-label="Search plants"
                      class="w-full bg-transparent text-tx outline-none"
                    />
                  </label>

                  <select id="categorySelect" aria-label="Category" class="field">
                    <option value="All">All categories</option>
                  </select>

                  <select id="sortSelect" aria-label="Sort by" class="field">
                    <option value="">Sort by</option>
                    <option value="name-asc">Name A to Z</option>
                    <option value="name-desc">Name Z to A</option>
                    <option value="price-asc">Price, low to high</option>
                    <option value="price-desc">Price, high to low</option>
                    <option value="quantity-asc">Stock, low to high</option>
                    <option value="quantity-desc">Stock, high to low</option>
                  </select>
                </div>


                <!--plants container grid-->
                <div id="plants" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4"></div>
                <p id="plant-error-message" class="mt-4 hidden rounded-lg border border-[#e0805e]/30 bg-[#e0805e]/10 px-4 py-3 text-[#e0805e]"></p>

                <nav id="pagination" aria-label="Pagination" class="mt-6 flex items-center justify-between gap-4">
              <button
                id="prev-page"
                type="button"
                class="h-9 shrink-0 rounded-lg border border-line bg-raised px-4 font-medium text-tx transition-colors hover:border-tx3 disabled:opacity-40"
              >
                Previous
              </button>

              <div id="page-info" class="whitespace-nowrap text-tx2">0</div>

              <button
                id="next-page"
                type="button"
                class="h-9 shrink-0 rounded-lg border border-line bg-raised px-4 font-medium text-tx transition-colors hover:border-tx3 disabled:opacity-40"
              >
                Next
              </button>
            </nav>
                
              </div>

          
            <!--stock alert and quick actions buttons-->
            <aside class="grid gap-6">

            <!-- Stock alert: fixed height, the list scrolls inside -->
            <div class="panel flex h-[420px] flex-col">
              <h2 class="flex shrink-0 items-center gap-2 text-lg font-medium leading-6">
                <svg class="i text-bad"><use href="#warn" /></svg>Stock alert
              </h2>
              <p id="alert-text" class="shrink-0 text-tx2"></p>

              <div
                id="alert-list"
                class="mt-4 grid min-h-0 flex-1 content-start gap-3 overflow-y-auto pr-2 [scrollbar-color:var(--tx3)_transparent] [scrollbar-width:thin]"
              ></div>
            </div>

            <!-- Quick actions -->
            <div class="panel">
              <h2 class="mb-4 text-lg font-medium leading-6">Quick actions</h2>
              <div class="grid grid-cols-2 gap-2">
                <button data-open-form class="ghost !justify-start px-3">
                  <svg class="i"><use href="#plus" /></svg>Add plant
                </button>
                <button class="ghost !justify-start px-3">
                  <svg class="i"><use href="#bars" /></svg>Analytics
                </button>
                <button class="ghost !justify-start px-3">
                  <svg class="i"><use href="#cloud" /></svg>Weather
                </button>
                <button class="ghost !justify-start px-3">
                  <svg class="i"><use href="#dl" /></svg>Export CSV
                </button>
              </div>
            </div>
            </aside>

      </section>

      <!-- Upcoming watering and gardening tip section -->
      <section class="grid gap-4 lg:grid-cols-2">
              <div class="strip">
                <svg class="i text-tx2"><use href="#cal" /></svg>
                <div>
                  <b class="block font-medium">Upcoming watering</b
                  ><span class="text-tx2">2 plants need watering soon</span>
                </div>
                <div class="ml-auto flex gap-2">
                  <img
                    src="https://images.unsplash.com/photo-1509587584298-0f3b3a3a1797?auto=format&fit=crop&w=600&q=80"
                    alt="Aloe Vera"
                    class="size-10 rounded-full object-cover"
                  /><img
                    src="https://images.unsplash.com/photo-1614594975525-e45190c55d0b?auto=format&fit=crop&w=600&q=80"
                    alt="Boston Fern"
                    class="size-10 rounded-full object-cover"
                  />
                </div>
              </div>
              <div class="strip">
                <svg class="i text-tx2"><use href="#bulb" /></svg>
                <div>
                  <b class="block font-medium">Gardening tip</b
                  ><span class="text-tx2"
                    >Water your plants in the morning for healthier growth</span
                  >
                </div>
              </div>
      </section>


    <!--dialogs-->
      <dialog id="plant-dialog"
  class="m-auto w-full max-w-2xl rounded-2xl border border-black/10 bg-white p-0 text-[#1f1b16] shadow-xl backdrop:bg-black/60">

  <div class="p-8">
    <h2 id="form-title" class="mb-6 text-xl font-medium">Add plant</h2>

    <!-- novalidate: our own validation shows the errors under each input -->
    <form id="plant-form" class="grid gap-5" novalidate>
      <div class="grid gap-5 sm:grid-cols-2">

        <label class="grid content-start gap-1 text-[#5e554a]">Name
          <input name="name"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="name" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Scientific name
          <input name="scientificName"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="scientificName" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Category
          <input name="category"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="category" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Exposition
          <input name="exposition"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="exposition" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Watering
          <input name="watering"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="watering" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Quantity
          <input name="quantity" type="number" min="0" step="1"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="quantity" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Price (DH)
          <input name="price" type="number" min="0" step="0.5"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="price" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

        <label class="grid content-start gap-1 text-[#5e554a]">Image URL
          <input name="image" type="url"
            class="h-10 rounded-lg border border-black/15 bg-white px-3 text-[#1f1b16] outline-none focus:border-[#3f7a2e] aria-[invalid=true]:border-[#b84a2a]">
          <p data-error="image" class="hidden text-xs text-[#b84a2a]"></p>
        </label>

      </div>

      <!-- for server errors only (for example "Failed to create the plant") -->
      <p id="form-error" class="hidden text-sm text-[#b84a2a]"></p>

      <div class="mt-2 flex justify-end gap-2">
        <button type="button" id="plant-cancel"
          class="h-10 rounded-lg px-4 text-[#5e554a] hover:bg-black/5">Cancel</button>
        <button type="submit" id="form-submit"
          class="h-10 rounded-lg bg-[#3f7a2e] px-5 font-medium text-white hover:brightness-110">Save plant</button>
      </div>
    </form>
  </div>

      </dialog>


      <dialog id="delete-dialog"
        class="m-auto w-full max-w-sm rounded-2xl border border-black/10 bg-white p-0 text-[#1f1b16] shadow-xl backdrop:bg-black/60"
      >
        <div class="p-6">
          <h2 class="text-lg font-medium">Delete plant?</h2>
          <p id="delete-message" class="mt-2 text-[#5e554a]"></p>
          <p id="delete-error" class="mt-3 hidden text-sm text-[#b84a2a]"></p>

          <div class="mt-6 flex justify-end gap-2">
            <button type="button" id="delete-cancel"
              class="h-10 rounded-lg px-4 text-[#5e554a] hover:bg-black/5">Cancel</button>
            <button type="button" id="delete-confirm"
              class="h-10 rounded-lg bg-[#b84a2a] px-5 font-medium text-white hover:brightness-110 disabled:opacity-60">Delete</button>
          </div>
        </div>
      </dialog>


    </main>
  </body>
</html>
