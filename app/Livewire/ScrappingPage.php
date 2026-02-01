<?php

namespace App\Livewire;


use Livewire\Component;
use App\Models\GameModel;
use App\Models\MovesModel;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

use DOMDocument;
use DOMXPath;


#[Layout('layouts.app')]


class ScrappingPage extends Component
{
    public $id;
    public $userId;
    public $variantion = [];
    public $fenedVariantion = [];
    public $moveVariation = [];
    public $data = [];
    public $orientation = "";

    // scrapping
    public $scrapgameid;
    public $scrapFen = []; // wirefened
    public $scrapUci = []; // wiremoveSourceId
    public $scrapSan = []; // wiregameVariantion
    public $scrapVariation = [];
    public $scrapMoveId = []; // wiremoveId
    public $opening;
    public $message;
    public $scrappingnotfound = false;
    

    public function mount(){
        $this->userId = Auth::id();
        
        if(request()->query('scrapgameid') !== null){
            $this->scrapgameid = request()->query('scrapgameid');
        }

        $response = Http::get("https://lichess.org/".htmlspecialchars($this->scrapgameid)."");
        // for testing
        // $response = Http::get("http://127.0.0.1:8000/json-page?scrapgameid=".htmlspecialchars($this->scrapgameid)."");

        
        // $this->id = request()->query('id');
        if(request()->query('orientation') !== null){
            $this->orientation = request()->query('orientation');
        }

        if ($response->ok()) {
            $this->scrappingnotfound = true;
            $this->getScraping();
        }else{
            $this->scrappingnotfound = false;
            $this->message = "No item found";
        }


        // Get movesource
        // $getMoveSource = MovesModel::where('game_id', $this->id)->get();
        // $getGame = GameModel::where('id', $this->id)->get();
        // $this->data = $getGame;
        
        // foreach($getMoveSource as $index => $move){
        //     $movesource = $move->movesource;
        //     $getfened = $move->fened;

        //     // get movesource
        //     $movesexplode = explode(", ", $movesource);
        //     $filtermove = "";
        //     if(isset($movesexplode[1])){
        //         $filtermove = [$movesexplode[0], $movesexplode[1]];
        //     }else{
        //         $filtermove = [$movesource];
        //     }
        //     $this->variantion[] = [   
        //         'moves' => $filtermove,
        //     ];

        //     // get fened
        //     $this->fenedVariantion[] = [
        //         'fened' => $getfened,
        //     ];

        //     if($index % 2 == 0){
        //         $this->moveVariation[] = [
        //             'move1' => $getMoveSource[$index]->variantion,
        //             'move2' => isset($getMoveSource[$index + 1]) ? $getMoveSource[$index + 1]->variantion : "",
        //         ];
        //     }
        // }
        
        
    }
    
    public function scrapFetch($url){
        $context = stream_context_create([
            'http' => [
                'header' => "User-Agent: Mozilla/5.0\r\n"
            ]
        ]);
        return file_get_contents($url, false, $context);
    }

    public function getScraping(){

        if(request()->query('scrapgameid') !== null){
            $this->scrapgameid = request()->query('scrapgameid');
        }
        
        
        $html = $this->scrapFetch("https://lichess.org/".htmlspecialchars($this->scrapgameid)."");
        
        
        if ($html === false) {
            $this->message = "Failed to fetch page";
            
        }

        libxml_use_internal_errors(true);

        $dom = new DOMDocument();
        $dom->loadHTML($html);
        $xpath = new DOMXPath($dom);

        // look for <script id="page-init-data">...</scrip>
        $script = $xpath->query("//script[@id='page-init-data']")->item(0);
        if (!$script) {
            die("page-init-data not found");
        }

        $data = json_decode(trim($script->textContent), true);
        if (!$data) {
            die("JSON decode failed");
        }
        // Scrap data fen ...
        $fen = $data['cfg']['data']['treeParts'] ?? null;

        // Scrap data opening name
        $this->opening = $data['cfg']['data']['game']['opening']['name'] ?? "";
        

        if (!$fen) {
            // die("FEN not found in page data");
            $this->message = "FEN not found in page data";
            $this->scrappingnotfound = false;
            return;
        }

        usort($fen, function($a, $b) {
            return $a['ply'] <=> $b['ply'];
        });

        foreach($fen as $index => $move){
            if ($move['ply'] === 0) continue; // skip starting position
    
            $this->scrapFen[] = [
                'fened' => $move['fen']. " && "
            ];
            $this->scrapUci[] = [   
                'moves' => [
                    substr($move['uci'], 0, 2) . "-" . substr($move['uci'], 2, 2)
                ]
            ];
            $this->scrapSan[] = [
                'san' => $move['san']
            ];

            if($index % 2 == 0){
                $this->scrapVariation[] = [
                    'move1' => $fen[$index - 1]['san'],
                    'move2' => isset($fen[$index]) ? $fen[$index]['san'] : "",
                ];
            }

            
            
        }
        
    }

    public function search()
    {
        return redirect()->route('scrapping', [
            'scrapgameid' => $this->scrapgameid,
            'orientation' => $this->orientation
        ]);
    }

    public function deleteItem($id){
        // $game = GameModel::find($id);
        // $deletedParent = $game->delete();
        // if($deletedParent){
        //     $game->moves()->delete();
        // }   
        // return redirect()->route('all-games');
    }

    public function render()
    {
        return view('livewire.scrapping-page');
    }
}
