<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\GameModel;
use App\Models\MovesModel;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

#[Layout('layouts.app')]
class DetailPage extends Component  
{
    public $id;
    public $userId;
    public $variantion = [];
    public $fenedVariantion = [];
    public $moveVariation = [];
    public $data = [];
    public $scrapData = [];
    public $orientation = "white";
    public $flag;
    

    public function mount(){
        $this->userId = Auth::id();

        $this->id = request()->query('id');
        if(request()->query('orientation') !== null){
            $this->orientation = request()->query('orientation');
        }
        // Get movesource
        $getMoveSource = MovesModel::where('game_id', $this->id)->get();
        $getGame = GameModel::where('id', $this->id)->get();
        
        $this->data = $getGame;
        $this->flag = $getGame[0]['flag'];
        
        foreach($getMoveSource as $index => $move){
            $movesource = $move->movesource;
            $getfened = $move->fened;

            // get movesource
            $movesexplode = explode(", ", $movesource);
            $filtermove = "";
            if(isset($movesexplode[1])){
                $filtermove = [$movesexplode[0], $movesexplode[1]];
            }else{
                $filtermove = [$movesource];
            }
            $this->variantion[] = [   
                'moves' => $filtermove,
            ];

            // get fened
            $this->fenedVariantion[] = [
                'fened' => $getfened,
            ];

            if($index % 2 == 0){
                $this->moveVariation[] = [
                    'move1' => $getMoveSource[$index]->variantion,
                    'move2' => isset($getMoveSource[$index + 1]) ? $getMoveSource[$index + 1]->variantion : "",
                ];
            }
        }

        // get scrap data
        
        if($this->flag === 1){
            foreach($getGame as $i => $scrapgame){
                $date = $scrapgame['data']['game']['createdAt'];
                $dateCreated = Carbon::createFromTimestampMs($date);

                $clock = $scrapgame['data']['clock']['initial']?? 0;
                $clockdivided = $clock / 60;
                $this->scrapData = [
                    'id' => $scrapgame['data']['game']['id'],
                    'opening' => $scrapgame['data']['game']['opening'],
                    'createdAt' => $dateCreated,
                    'winner' => $scrapgame['data']['game']['winner'],
                    'speed' => $scrapgame['data']['game']['speed'],
                    'rated' => $scrapgame['data']['game']['rated'],
                    'status' => [
                        'id' => $scrapgame['data']['game']['status']['id'],
                        'name' => $scrapgame['data']['game']['status']['name'],
                    ],

                    'player' => $scrapgame['data']['player']['username']?? "Anonymous",
                    'playercolor' => $scrapgame['data']['player']['color']?? "",
                    'playerrating' => $scrapgame['data']['player']['rating']?? "",
                    'playertitle' => $scrapgame['data']['player']['title']?? "",
                    'playerratingdiff' => $scrapgame['data']['player']['ratingdiff']?? "",

                    'opponent' => $scrapgame['data']['opponent']['username']?? "Anonymous",
                    'opponentcolor' => $scrapgame['data']['opponent']['color']?? "",
                    'opponentrating' => $scrapgame['data']['opponent']['rating']?? "",
                    'opponenttitle' => $scrapgame['data']['opponent']['title']?? "",
                    'opponentratingdiff' => $scrapgame['data']['opponent']['ratingdiff']?? "",
                    'clock' => [
                        'initial' => $clockdivided,
                        'increment' => $scrapgame['data']['clock']['increment']?? "",
                    ],

                    'orientation' => $scrapgame['data']['orientation']?? "",

                    'analysis' => [
                        'white' => [
                            'accuracy' => $scrapgame['data']['analysis']['white']['accuracy']?? "",
                            'mistake' => $scrapgame['data']['analysis']['white']['mistake']?? "",
                            'blunder' => $scrapgame['data']['analysis']['white']['blunder']?? "",
                        ],
                        'black' => [
                            'accuracy' => $scrapgame['data']['analysis']['black']['accuracy']?? "",
                            'mistake' => $scrapgame['data']['analysis']['black']['mistake']?? "",
                            'blunder' => $scrapgame['data']['analysis']['black']['blunder']?? "",
                        ],
                    ]
                ];
            }
        }

        // dd(json_decode($getGame));

    }

    public function deleteItem($id){
        $game = GameModel::find($id);
        $deletedParent = $game->delete();
        if($deletedParent){
            $game->moves()->delete();
        }   
        return redirect()->route('all-games');
    }

    public function render()
    {
        return view('livewire.detail-page');
    }
}
