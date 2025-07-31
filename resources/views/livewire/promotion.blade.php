<div>
    {{-- Promostion box --}}
    <div wire:ignore.self id="promotionContainer" class="hidden absolute bg-[#302E2B] w-full h-full top-0 left-0 opacity-60"></div>

    <div wire:ignore.self id="promotionModal" tabindex="-1"  
        class="hidden overflow-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        
        <div class="my-[10%] mx-[auto] relative p-4 w-full max-w-md max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                
                <div class="relative flex flex-col rounded-xl bg-white shadow">
                    <nav class="flex min-w-[240px] flex-col gap-1 p-2">

                        {{-- Modal Heading --}}
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                                Promotion to
                            </h3>
                            {{-- <button wire:click="cancel"
                                type="button" 
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white" 
                                data-modal-toggle="child-crud-modal"
                            >
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button> --}}
                        </div>

                        <div role="button" class="flex w-full items-center rounded-lg p-0 transition-all hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                            <label for="queen-vertical" class="flex w-full cursor-pointer items-center px-3 py-2">
                                <div class="inline-flex items-center">
                                <label class="relative flex items-center cursor-pointer" for="queen-vertical">
                                    <input
                                    name="promotion"
                                    type="radio"
                                    class="peer h-5 w-5 cursor-pointer appearance-none rounded-full border border-slate-300 checked:border-slate-400 transition-all"
                                    id="queen-vertical"
                                    value="q"
                                    checked
                                    />
                                    <span class="absolute bg-slate-800 w-3 h-3 rounded-full opacity-0 peer-checked:opacity-100 transition-opacity duration-200 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></span>
                                </label>
                                <label class="ml-2 text-slate-600 cursor-pointer text-sm" for="queen-vertical">
                                    Queen
                                </label>
                                </div>
                            </label>
                        </div>


                        <div role="button" class="flex w-full items-center rounded-lg p-0 transition-all hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                            <label for="rook-vertical" class="flex w-full cursor-pointer items-center px-3 py-2">
                                <div class="inline-flex items-center">
                                <label class="relative flex items-center cursor-pointer" for="rook-vertical">
                                    <input
                                    name="promotion"
                                    type="radio"
                                    class="peer h-5 w-5 cursor-pointer appearance-none rounded-full border border-slate-300 checked:border-slate-400 transition-all"
                                    id="rook-vertical"
                                    value="r"
                                    />
                                    <span class="absolute bg-slate-800 w-3 h-3 rounded-full opacity-0 peer-checked:opacity-100 transition-opacity duration-200 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></span>
                                </label>
                                <label class="ml-2 text-slate-600 cursor-pointer text-sm" for="rook-vertical">
                                    Rook
                                </label>
                                </div>
                            </label>
                        </div>

                        <div role="button" class="flex w-full items-center rounded-lg p-0 transition-all hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                        <label for="bishop-vertical" class="flex w-full cursor-pointer items-center px-3 py-2">
                            <div class="inline-flex items-center">
                            <label class="relative flex items-center cursor-pointer" for="bishop-vertical">
                                <input
                                name="promotion"
                                type="radio"
                                class="peer h-5 w-5 cursor-pointer appearance-none rounded-full border border-slate-300 checked:border-slate-400 transition-all"
                                id="bishop-vertical"
                                value="b"
                                />
                                <span class="absolute bg-slate-800 w-3 h-3 rounded-full opacity-0 peer-checked:opacity-100 transition-opacity duration-200 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></span>
                            </label>
                            <label class="ml-2 text-slate-600 cursor-pointer text-sm" for="bishop-vertical">
                                Bishop
                            </label>
                            </div>
                        </label>
                        </div>

                        <div role="button" class="flex w-full items-center rounded-lg p-0 transition-all hover:bg-slate-100 focus:bg-slate-100 active:bg-slate-100">
                        <label for="knight-vertical" class="flex w-full cursor-pointer items-center px-3 py-2">
                            <div class="inline-flex items-center">
                            <label class="relative flex items-center cursor-pointer" for="knight-vertical">
                                <input
                                name="promotion"
                                type="radio"
                                class="peer h-5 w-5 cursor-pointer appearance-none rounded-full border border-slate-300 checked:border-slate-400 transition-all"
                                id="knight-vertical"
                                value="n"
                                />
                                <span class="absolute bg-slate-800 w-3 h-3 rounded-full opacity-0 peer-checked:opacity-100 transition-opacity duration-200 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></span>
                            </label>
                            <label class="ml-2 text-slate-600 cursor-pointer text-sm" for="knight-vertical">
                                Knight
                            </label>
                            </div>
                        </label>
                        </div>
                        
                        {{-- Heading button --}}
                        <div class="my-[10px] flex justify-between space-x-3">
                            <button onclick="allowlegalmoves.confirmPromotion()" data-modal-hide="popup-modal" 
                                class="w-full inline-flex items-center justify-center py-2.5 px-5 mss-3 text-sm font-medium text-gray-900 focus:outline-none bg-white rounded-lg border border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-4 focus:ring-gray-100 dark:focus:ring-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700">
                                <svg class="me-1 -ms-1 h-4 w-4 text-gray-900" width="24" height="24" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">  <path stroke="none" d="M0 0h24v24H0z"/>  <line x1="12" y1="5" x2="12" y2="19" />  <line x1="5" y1="12" x2="19" y2="12" /></svg>
                                <pan class="text-gray-900">OK</span>
                            </button>
                        </div>

                    </nav>
                </div>


            </div>
        </div>
    </div> 
</div>
