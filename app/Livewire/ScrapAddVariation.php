<?php
namespace App\Livewire;

use App\Models\GameModel;
use App\Models\MovesModel;
use Livewire\Component;
use Carbon\Carbon;


class ScrapAddVariation extends Component
{
    // game turn
    public $gameturn;
    public $wirecolorWon;

    protected $rules = [
        'name' => 'required|min:6',
        'description' => 'required|min:6',
    ];

    protected $messages = [
        'name.required' => 'The name field cannot be empty.',
        'description.required' => 'The description field cannot be empty.',
    ];

    protected $validationAttributes = [
        'name' => 'name',
    ];


    // games table rows:
    // name, description, rwhite, rblack, white, black, book,
    // play, randomgame, todo, donetodo, variationid, date
    
    public $name; // name
    public $category; // book
    public $player; // variationid
    public $description; // description
    public $flag; // for json file
    public $flagdata; // for json file


    // moves table rows:
    // gameid, classorid, movesource, variation, fened
    public $gameid; // gameid
    public $moveId; // classorid
    public $moveSourceId; // movesource
    public $gameVariantion; // variation
    public $newgameVariantion; // variation
    public $fened; // fened


    // filter data
    public $wirevariantionIdfilter = []; // variation return e4, e5
    public $wirenewfenedFilter = []; // fened
    public $wiremoveIdfilter = []; // moveId
    public $wiremoveSourcefilter = []; // movesource
    public $wiremoveSourceCast;

    public $childDetails = [];
    

    public function mount($childDetails)
    {
        // game
        $id = $childDetails['game']['id']?? "";
        $opening = $childDetails['game']['opening']['name'] ?? "";
        $createdAt = $childDetails['game']['createdAt']?? "";
        $winner = $childDetails['game']['winner']?? "";

        $speed = $childDetails['game']['speed']?? "";
        $rated = $childDetails['game']['rated']?? "";
            $statusid = $childDetails['game']['status']['id']?? "";
            $statusname = $childDetails['game']['status']['name']?? "";
        $gameplayer = $childDetails['game']['player']?? "";

        if(!empty($createdAt)){
            $milliseconds = $createdAt;
            $date = Carbon::createFromTimestampMs($milliseconds);
        }

        // clock
        $clockinitial = $childDetails['clock']['initial']?? "";
        $clockincrement = $childDetails['clock']['increment']?? "";

        // player
        $player = "";
        $playerid = $childDetails['player']['user']['id']?? "";
        $playerusername = $childDetails['player']['user']['username']?? "Anonymous";
        $playerRating = $childDetails['player']['rating']?? "";
        $playercolor = $childDetails['player']['color']?? "";
        $playertitle = $childDetails['player']['user']['title']?? "";
        $playerratingdiff = $childDetails['player']['ratingDiff']?? "";
        if($playerusername != "Anonymous"){
            $player = $playerusername." ($playerRating)"?? "";
        }else{
            $player = $playerusername;
        }

        // opponent
        $opponent = "";
        $opponentid = $childDetails['opponent']['user']['id']?? "";
        $opponentusername = $childDetails['opponent']['user']['username']?? "Anonymous";
        $opponentRating = $childDetails['opponent']['rating']?? "";
        $opponentcolor = $childDetails['opponent']['color']?? "";
        $opponenttitle = $childDetails['opponent']['user']['title']?? "";
        $opponentratingdiff = $childDetails['opponent']['ratingDiff']?? "";
        if($opponentusername != "Anonymous"){
            $opponent = $opponentusername." ($opponentRating)";
        }else{
            $opponent = $opponentusername;
        }

        // orientaion
        $orientaion = $childDetails['orientation']?? "";

        // analysis  white
        $whiteInaccuracy = $childDetails['analysis']['white']['inaccuracy']?? "";
        $whiteMistake = $childDetails['analysis']['white']['mistake']?? "";
        $whiteBlunder = $childDetails['analysis']['white']['blunder']?? "";
        $whiteAccuracy = $childDetails['analysis']['white']['accuracy']?? "";

        // analysis  black
        $blackInaccuracy = $childDetails['analysis']['black']['inaccuracy']?? "";
        $blackMistake = $childDetails['analysis']['black']['mistake']?? "";
        $blackBlunder = $childDetails['analysis']['black']['blunder']?? "";
        $blackAccuracy = $childDetails['analysis']['black']['accuracy']?? "";
        
        // $flagData = [
        //     'game' => $childDetails['game'],
        //     'player' => $childDetails['player'],
        //     'opponent' => $childDetails['opponent'],
        //     'analysis' => $childDetails['analysis'],
        //     // 'treeParts' => $childDetails['treeParts'],
        // ];

        $flagData = [
            'game' => [
                'id' => $id,
                'opening' => $opening,
                'createdAt' => $createdAt,
                'winner' => $winner,
                'speed' => $speed,
                'rated' => $rated,
                'status' => [
                    'id' => $statusid,
                    'name' => $statusname,
                ],
            ],
            'player' => [
                'id' => $playerid,
                'username' => $playerusername,
                'rating' => $playerRating,
                'color' => $playercolor,
                'title' => $playertitle,
                'ratingdiff' => $playerratingdiff,
            ],
            'opponent' => [
                'id' => $opponentid,
                'username' => $opponentusername,
                'rating' => $opponentRating,
                'color' => $opponentcolor,
                'title' => $opponenttitle,
                'ratingdiff' => $opponentratingdiff,
            ],
            'clock' => [
                'initial' => $clockinitial,
                'increment' => $clockincrement,
            ],
            'orientation' => $orientaion,
            'analysis' => [
                'white' => [
                    'inaccuracy' => $whiteInaccuracy,
                    'mistake' => $whiteMistake,
                    'blunder' => $whiteBlunder,
                    'accuracy' => $whiteAccuracy,
                ],
                'black' => [
                    'inaccuracy' => $blackInaccuracy,
                    'mistake' => $blackMistake,
                    'blunder' => $blackBlunder,
                    'accuracy' => $blackAccuracy,
                ],
            ],
            'treeParts' => $childDetails['treeParts'],
        ];

        $descriptionData = "Opening: $opening \nPlayer: $player \nOpponent: $opponent \nWinner: $winner \nDate: $date \n";
        $this->name = $opening;
        
        $this->flag = 1;
        $this->flagdata = $flagData;
        $this->description = $descriptionData;

        // dd($flagData);
        // dd($childDetails);
    }

    // update objects set form javascript
    public function updateFened($value){
        $this->fened = $value;
    }

    public function updateMoveId($value){
        $this->moveId = $value;
    }

    public function updateMoveSourceId($value){
        $this->moveSourceId = $value;
    }

    public function updateGameVariantion($value){
        $this->gameVariantion = $value;
    }

    public function updateWirecolorWon($value){
        $this->wirecolorWon = $value;
    }

    public function updateGameturn($value){
        $this->gameturn = $value;
    }



    public function getVariation($post){
        $variantionId = $post;
        $variantionId = explode(" ",$variantionId);
        $variantionIdmap = array_map("trim",$variantionId);
        $variantionIdfilter = array_values(array_filter($variantionIdmap));
        $this->wirevariantionIdfilter = $variantionIdfilter;
    }

    public function getfened($post){
        $fenedPost = $post;
        $fenedExplode = explode(" && ",$fenedPost);
        $fenedTrim = array_map("trim",$fenedExplode);
        $fenedFilter = array_values(array_filter($fenedTrim));
        // unset($fenedFilter[0]);
        $newfenedFilter = array_values($fenedFilter);
        $this->wirenewfenedFilter = $newfenedFilter;
    }

    public function getMoveId($post){
        $moveId = $post;
        $moveId = explode(" ",$moveId);
        $moveIdmap = array_map("trim",$moveId);
        $moveIdfilter = array_values(array_filter($moveIdmap));
        $this->wiremoveIdfilter = $moveIdfilter;
    }

    public function getMoveSource($post){
        $moveSource = $post;
        $moveSource = explode(" ",$moveSource);
        $moveSourcemap = array_map("trim",$moveSource);
        $moveSourcefilter = array_values(array_filter($moveSourcemap));
        $this->wiremoveSourcefilter = $moveSourcefilter;

    }

    public function getMoveCastling($moveSourcefilter){
        $moveSourceCast = "";
        if($moveSourcefilter == 'e1-g1'){
            $moveSourceCast = 'e1-g1, h1-f1';
        }else if($moveSourcefilter == 'e1-c1'){
            $moveSourceCast = 'e1-c1, a1-d1';
        }else if($moveSourcefilter == 'e8-g8'){
            $moveSourceCast = 'e8-g8, h8-f8';
        }else if($moveSourcefilter == 'e8-c8'){
            $moveSourceCast = 'e8-c8, a8-d8';
        }
        else{
            $moveSourceCast = $moveSourcefilter;
        }
        $this->wiremoveSourceCast = $moveSourceCast;
    }


    public function submit(){
        $this->validate();

        $white = ($this->wirecolorWon == "White") ? 1 : 0;
        $black = ($this->wirecolorWon == "Black") ? 1 : 0;
        $checkPlayerIsEmpty = ($this->player == "") ? "1" : $this->player; // new player data
        $checkCategoryIsEmpty = ($this->category == "") ? "1" : $this->category; // category data
        
        $this->getVariation($this->gameVariantion);
        $this->getfened($this->fened);

        $rwhite = (count($this->wirevariantionIdfilter) % 2 == 0) ? 1 : 0;
        $rblack = (count($this->wirevariantionIdfilter) % 2 != 0) ? 1 : 0;

        $rblack = ($white) ? 0 : $rblack;
        $rwhite = ($black) ? 0 : $rwhite;

        $this->getMoveId($this->moveId);
        $this->getMoveSource($this->moveSourceId);

        // save game
        $game = new GameModel();
        $game->name = $this->name;
        $game->description = $this->description;
        $game->rwhite = $rwhite;
        $game->rblack = $rblack;
        $game->white = $white;
        $game->black = $black;
        $game->book = $checkCategoryIsEmpty;
        $game->variationid = $checkPlayerIsEmpty;
        $game->flag = $this->flag;
        $game->data = $this->flagdata;
        $game->save();

        // save moves
        if($game->id){
            for($i = 0; $i < count($this->wirevariantionIdfilter); $i++){
                $this->getMoveCastling($this->wiremoveSourcefilter[$i]);

                $moves = new MovesModel();
                $moves->game_id = $game->id;
                $moves->classorid = $this->wiremoveIdfilter[$i];
                $moves->movesource = $this->wiremoveSourceCast;
                $moves->variantion = $this->wirevariantionIdfilter[$i];
                $moves->fened = $this->wirenewfenedFilter[$i];
                $moves->save(); 

            }  
        }

        $this->name = "";
        $this->category = "";
        $this->player = "";
        $this->description = "";

        return $this->redirect('/all-games', navigate: true);
    }

    public function cancel(){
        // $this->name = "";
        // $this->category = "";
        // $this->player = "";
        // $this->description = "";
        // return $this->redirect('/json-page', navigate: true);
    }

    public function render()
    {
        return view('livewire.scrap-add-variation');
    }
}
