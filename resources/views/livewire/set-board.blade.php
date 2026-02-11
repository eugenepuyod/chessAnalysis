<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                
                {{-- <link rel="stylesheet" href="/css/chessboard-1.0.0.min.css" /> --}}
                <link rel="stylesheet" href="/css/setboard.css" />
                <main>
                    <div class="grid grid-cols-3 gap-4">
                        <div wire:ignore id="myBoard" class="col-span-2 rounded"></div>
                        
                        <div class="text-[#C3C3C2] bg-[#262522] overflow-hidden p-[10px] rounded-md">    
                            @livewire('inner-nav')
                            
                            <hr class="pt-[2px] mt-1" style="border-top: 1px solid #3C3B39" />
                                                        
                            <div class="clear-both"></div>

                            <div class="hidden overflow-y-auto h-[43px]" id="pgn"></div>

                            <div class="text-[0px]" id="wireMaingameVariantion"></div>
                            @livewire('post-request')
                            
                            <div class="hidden">
                                <label>Won:</label>
                                <div id="colorWon"></div>
                        
                                <label">FEN:</label>
                                <div id="fen"></div>

                                <label>Move Id:</label>
                                <div id="moveId"></div>
                        
                                <label>Move Source:</label>
                                <div id="moveSource"></div>
                                <br />
                            </div>

                            <div>
                                @livewire('stockfish-component', ['toggleFlip' => $toggleFlip])
                            </div>

                            <hr class="py-1 mt-1" style="border-top: 1px solid #3C3B39" />

                            <div class="buttons w-[100%] overflow-hidden">

                                @livewire('add-variation')
                                <div class="mb-2 col-span-2 sm:col-span-1">
                                    <select id="sideTurn" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-600 dark:border-gray-500 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                                        <option selected value="w">Select Turn</option>
                                        <option value="w">White</option>
                                        <option value="b">Black</option>

                                    </select>
                                </div>
                                <div  class="pb-[10px]">
                                    <button wire:ignore.self data-modal-target="crud-modal" data-modal-toggle="crud-modal" id="startGame" class="w-[100%] bg-[#81B64C] hover:bg-[#A3D160] text-white font-bold py-2 rounded">
                                        <div style="margin:0 auto" class="w-[100px] display-block">
                                            <svg class="h-6 w-6 text-white absolute hover:text-[#fff]"  fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                            <span class="text-[18px] hover:text-[#fff]">Start</span>
                                        </div>
                                    </button>
                                </div>

                                <div class="w-[50%] text-center float-left">
                                    <button class="w-[99%] bg-[#3C3B39] hover:bg-[#454341] text-[#C3C3C2] font-bold py-2 rounded" id="btnstart">
                                        <div style="margin:0 auto" class="w-[133px] display-block">
                                            <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">  <path stroke="none" d="M0 0h24v24H0z"/>  <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5" />  <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5" /></svg>
                                            <span class="ml-[30px] hover:text-[#fff]">Set Position</span>
                                        </div>
                                    </button>
                                </div>
                                <div class="w-[50%] text-center float-left">
                                    
                                    {{-- <button wire:click="toggleClick" class="w-[99%] bg-[#3C3B39] hover:bg-[#454341] text-[#C3C3C2] font-bold py-2 rounded" id="setBtnflip"> --}}
                                    <button class="w-[99%] bg-[#3C3B39] hover:bg-[#454341] text-[#C3C3C2] font-bold py-2 rounded" id="setBtnflip">
                                        <div style="margin:0 auto" class="w-[133px] display-block">
                                            <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />  <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
                                            <span class="ml-[30px] hover:text-[#fff]">Flip Position</span>
                                        </div>
                                    </button>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                    @livewire('promotion')
                    
                </main>

                <script src="/script/jquery-3.7.1.min.js"></script>
                <script src="/script/chessboard-1.0.0.min.js"></script>
                <script src="/script/chess-0.10.2.min.js"></script>
                <script src="/script/setboadconfig.js"></script>
                {{-- <script src="/script/setboardtest.js"></script> --}}
                {{-- <script src="/script/setboard.js"></script> --}}

            </div>
        </div>
    </div>
</div>
