<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class=" dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                
                

                <main>
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 items-start">
                    {{-- <div class="grid grid-cols-3 gap-4"> --}}
                        {{-- <div wire:ignore id="myBoard" class="col-span-2 rounded relative z-1"></div>
                        <svg wire:ignore id="arrows" class="arrow col-span-2 w-[768px] h-[768px] absolute z-2 pointer-events-none"></svg> --}}

                        <div class="lg:col-span-2 flex justify-center items-start">
                            <div class="relative w-full max-w-[768px] aspect-square overflow-hidden" id="board-wrapper">
                                <div
                                    wire:ignore
                                    id="myBoard"
                                    class="absolute inset-0 z-1"
                                     {{-- bg-[url('http://127.0.0.1:8000/img/200.png')] bg-contain bg-center bg-no-repeat --}}
                                >
                                </div>

                                <svg
                                    wire:ignore
                                    id="arrows"
                                    class="absolute inset-0 z-2 w-full h-full pointer-events-none"
                                    viewBox="0 0 768 768"
                                    preserveAspectRatio="xMidYMid meet"
                                ></svg>
                            </div>
                        </div>
                        
                        <div class="text-[#C3C3C2] bg-[#262522] overflow-hidden p-[10px] rounded-md">    
                            @livewire('inner-nav')
                            
                            <hr class="pt-[2px] mt-1" style="border-top: 1px solid #3C3B39" />
                            
                            
                            
                            <div class="clear-both"></div>

                            {{-- <div class="flex relative">
                                <p class="text-[13px] left">Chess AI Analysis </p>
                                <span class="text-[13px] right-[0] absolute">Depth=245 | Engine 17.1</span>
                            </div> --}}
                            {{-- <hr class="mt-1" style="border-top: 1px solid #3C3B39" /> --}}
                            {{-- <p class="text-[13px]"><span id="status"></span></p> --}}
                            {{-- <div class="hiddens"><label class="font-bold">Variantion:</label></div> --}}
                            <div class="hidden overflow-y-auto h-[43px]" id="pgn"></div>

                            {{-- <span>List variation and turn move</span> --}}
                            <div class="text-[0px]" id="wireMaingameVariantion"></div>
                            @livewire('post-request')
                            {{-- <span>List variation and turn move</span> --}}
                            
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
                                {{-- <div class="pb-[10px]">
                                    <button data-modal-target="crud-modal" data-modal-toggle="crud-modal" id="#" class="w-[100%] bg-[#81B64C] hover:bg-[#A3D160] text-white font-bold py-2 rounded">
                                        <div style="margin:0 auto" class="w-[100px] display-block">
                                            <svg class="h-6 w-6 text-white absolute hover:text-[#fff]"  fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                                            <span class="text-[18px] hover:text-[#fff]">Save</span>
                                        </div>
                                    </button>
                                </div> --}}
                                
                                @livewire('add-variation')
                                

                                <div class="w-[50%] text-center float-left">
                                    <button class="w-[99%] bg-[#3C3B39] hover:bg-[#454341] text-[#C3C3C2] font-bold py-2 rounded" id="btnstart">
                                        <div style="margin:0 auto" class="w-[133px] display-block">
                                            <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">  <path stroke="none" d="M0 0h24v24H0z"/>  <path d="M20 11a8.1 8.1 0 0 0 -15.5 -2m-.5 -5v5h5" />  <path d="M4 13a8.1 8.1 0 0 0 15.5 2m.5 5v-5h-5" /></svg>
                                            <span class="ml-[30px] hover:text-[#fff]">Start Position</span>
                                        </div>
                                    </button>
                                </div>
                                <div class="w-[50%] text-center float-left">
                                    <button wire:click="toggleClick" onclick="allowlegalmoves.flipBoard()" class="w-[99%] bg-[#3C3B39] hover:bg-[#454341] text-[#C3C3C2] font-bold py-2 rounded" id="btnflip-disabled">
                                        <div style="margin:0 auto" class="w-[133px] display-block">
                                            <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  viewBox="0 0 24 24"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round">  <rect x="9" y="9" width="13" height="13" rx="2" ry="2" />  <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" /></svg>
                                            <span class="ml-[30px] hover:text-[#fff]">Flip Position</span>
                                        </div>
                                    </button>
                                </div>
                                <div  class="mt-[5px]">
                                    <a href="/set-board" wire:navigate>
                                    <button wire:ignore.self id="setpos" class="mt-[10px] w-[100%] bg-[#3C3B39] hover:bg-[#454341] text-white font-bold py-2 rounded">
                                        <div style="margin:0 auto" class="w-[150px] display-block">                                            
                                            <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                                            <span class="ml-[5px] text-[#C3C3C2] hover:text-[#fff]">Set Board</span>
                                        </div>
                                    </button>
                                    </a>
                                </div>

                                <div  class="pb-[10px] mt-[1px]">
                                    <a href="/scrapping" wire:navigate>
                                    <button wire:ignore.self id="setpos" class="mt-[10px] w-[100%] bg-[#3C3B39] hover:bg-[#454341] text-white font-bold py-2 rounded">
                                        <div style="margin:0 auto" class="w-[250px] display-block">                                            
                                            {{-- <svg class="h-6 w-6 text-[#C3C3C2] absolute hover:text-[#fff]"  fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg> --}}
                                            <span class="ml-[5px] text-[#C3C3C2] hover:text-[#fff]">Search game from lichess</span>
                                        </div>
                                    </button>
                                    </a>
                                </div>

                                
                                
                            </div>
                        </div>
                    </div>
                    @livewire('promotion')
                    
                </main>

                <script src="/script/jquery-3.7.1.min.js"></script>
                <script src="/script/chessboard-1.0.0.min.js"></script>
                <script src="/script/chess-0.10.2.min.js"></script>
                <script src="/script/main-arrow.js"></script>
                <script>
                    


                    // const boarBgImageUrl2 = window.location.hostname;

                    // const boardBgClasses = [
                    //     // `bg-[url('${boarBgImageUrl2}/img/200.png')]`,
                    //     'bg-contain',
                    //     'bg-center',
                    //     'bg-no-repeat'
                    // ];

                    // document.addEventListener('DOMContentLoaded', () => {
                        

                    //     const myBoard = document.querySelector('#myBoard');

                    //     if (myBoard) {
                    //         const chessboard = myBoard?.querySelector('.chessboard-63f37');
                    //         const board = chessboard?.querySelector('.board-b72b1');
                    //         console.log(boardBgImage);

                    //         // board.style.backgroundImage = "`url('${boarBgImageUrl2}/img/200.png')`";


                    //         // board.classList.add(
                    //         //     'bg-contain',
                    //         //     'bg-center',
                    //         //     'bg-no-repeat'
                    //         // );


                    //         // board.style.backgroundImage = `url('http://${boarBgImageUrl2}:8000/img/200.png')`;
                    //         // // myBoard.classList.add(boardBgClasses);
                    //         // board.classList.add(
                    //         //     'bg-contain',
                    //         //     'bg-center',
                    //         //     'bg-no-repeat'
                    //         // );
                    //     }

                    // });
                    
                    // const myBoard = document.querySelector('#myBoard');
                    // myBoard.style.backgroundImage = "url('"+boardBgImage+"')";

                </script>
                

            </div>
        </div>
    </div>
</div>
