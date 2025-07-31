// var chessgame = new Chess();
// var moveDisplay = "";




var board = null;
function allowlegalmoves() {
  // var board = null;
  var game = new Chess();
  var $status = $("#status");
  var $fen = $("#fen");
  var $inputfen = $("input#fen");
  var $fened = $("#fened");
  var $wirefened = $("#wirefened");
  var $pgn = $("#pgn");
  var $moveId = $("#moveId");
  var $moveSource = $("#moveSource");
  var $colorWon = $("#colorWon");
  var moveIdArray = "";
  var moveSourceArray = "";

  var $variantionId = $("#variantionId");
  var $wiregameVariantion = $("#wiregameVariantion");
  var $wireMaingameVariantion = $("#wireMaingameVariantion");
  var $moveIdId = $("#moveIdId");
  var $wiremoveId = $("#wiremoveId");
  var $wiregameturn = $("#wiregameturn");
  var $getTurn = $("#getTurn");

  var $moveSourceId = $("#moveSourceId");
  var $wiremoveSourceId = $("#wiremoveSourceId");
  // var $colorWonId = $("#colorWonId");
  var $wirecolorWon = $("#wirecolorWon");
  var $savebutton = $("#savebutton");
  // var $name = $("#name");
  // var $description = $("textarea#description");
  // var $formselect = $("select#formselect");
  var datafened = [];
  var datafenedString = "";


  let pendingMove = null;

  
  // let fendata = ['rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1'];
  let fendata = [];
  let variationData = [];
  let countFenArray = 0;
  let countVariationArray = 0;

  let countTotalClick = 0;
  






  
  // // game.load('rnbqkbnr/pppp1ppp/8/4p3/4P3/8/PPPP1PPP/RNBQKBNR w KQkq e6 0 2');

  // // Custom move
  // const move = game.move({ from: "e2", to: "e4" });

  // if (move) {
  // console.log("Move successful:", move);
  // console.log(game.ascii());
  // } else {
  // console.log("Invalid move!");
  // }











  function onDragStart(source, piece, position, orientation) {
    // do not pick up pieces if the game is over
    if (game.game_over()) return false;

    // only pick up pieces for the side to move
    if (
      (game.turn() === "w" && piece.search(/^b/) !== -1) ||
      (game.turn() === "b" && piece.search(/^w/) !== -1)
    ) {
      return false;
    }
  }

  function onDrop(source, target, piece) {
  
    // Check if it's a promotion square
    const pieces = game.get(source);
    if (pieces && pieces.type === "p" && (target[1] === "1" || target[1] === "8")) 
    {
      pendingMove = { from: source, to: target, piece: piece };
      document.getElementById("promotionContainer").style.display = "block";
      document.getElementById("promotionModal").style.display = "block";

      // piece = pendingMove.piece;
      // source = pendingMove.from;
      // target = pendingMove.to;

      // moveIdArray += piece + source + target + " ";
      // moveSourceArray += source + "-" + target + " ";
      // // $moveId.html(moveIdArray);
      // // $moveIdId.val(moveIdArray);

      // // $wiremoveId.html(moveIdArray); // updating
      // let moveidDynamicFromKey = "";
      // let moveSourceArrayDynamicFromKey = "";
      // if(allowlegalmoves.getVariationData().length > 0){
      //   for(let i = 0; i < allowlegalmoves.getVariationData().length; i++){
      //     let movefrom = allowlegalmoves.getVariationData()[i].from;
      //     let moveto = allowlegalmoves.getVariationData()[i].to;
      //     let movepiece = allowlegalmoves.getVariationData()[i].piece;
      //     let mergethesemove = movepiece+movefrom+moveto+" ";
      //     let mergeSourceArray = movefrom+"-"+moveto+" ";

      //     moveidDynamicFromKey += mergethesemove;
      //     moveSourceArrayDynamicFromKey += mergeSourceArray
      //   }
      // }
      // $wiremoveId.html(moveidDynamicFromKey); // updating
      // $moveId.html(moveidDynamicFromKey);
      // $moveIdId.val(moveidDynamicFromKey);


      // $moveSource.html(moveSourceArray);
      // $moveSourceId.val(moveSourceArray);

      // // $wiremoveSourceId.html(moveSourceArray); // updating
      // $wiremoveSourceId.html(moveSourceArrayDynamicFromKey); // updating

      
      // $thisfened = game.fen();
      // datafenedString += $thisfened +" && ";
      // $wirefened.html(datafenedString)

      // updateStatus();
      board.position(game.fen(), true);

      
      return;
    }

    // see if the move is legal or normal
    var move = game.move({
      from: source,
      to: target,
      promotion: "q", // NOTE: always promote to a queen for example simplicity
    });

    
    // chessgame.move(move);

    // illegal move
    if (move === null) return "snapback";

    

    

    

    // game.move({'from':target, 'to':source});
    // console.log(game.ascii());




    if(countTotalClick > 0){
      fendata.splice(countTotalClick,countVariationArray);
      variationData.splice(countTotalClick-1,countVariationArray);
      // countFenArray = 1;
      // countVariationArray = 0;
      countTotalClick = 0;
    }
    






    // create fen data array
    allowlegalmoves.createFenData();
    // Count all fen
    allowlegalmoves.countAllFen();
    // create variation object
    variationData.push({ from: source, to: target, piece: piece });
    
    allowlegalmoves.updateCountFenArray();
    allowlegalmoves.updateCountVariationArray();


    console.log(game.ascii());

    console.log(allowlegalmoves.getVariationData());
    console.log(allowlegalmoves.getFenData());

    console.log(countVariationArray);
    console.log(countFenArray-1);
    console.log(countTotalClick);


    // console.log(allowlegalmoves.getFenData());
    // console.log(allowlegalmoves.getVariationData());
    
    // updating wirefened
    updateStatus();

    // updating wiremoveId
    moveIdArray += piece + source + target + " ";
    moveSourceArray += source + "-" + target + " ";
    // $moveId.html(moveIdArray);
    // $moveIdId.val(moveIdArray);

    // $wiremoveId.html(moveIdArray); // updating
    let moveidDynamicFromKey = "";
    let moveSourceArrayDynamicFromKey = "";
    if(allowlegalmoves.getVariationData().length > 0){
      for(let i = 0; i < allowlegalmoves.getVariationData().length; i++){
        let movefrom = allowlegalmoves.getVariationData()[i].from;
        let moveto = allowlegalmoves.getVariationData()[i].to;
        let movepiece = allowlegalmoves.getVariationData()[i].piece;
        let mergethesemove = movepiece+movefrom+moveto+" ";
        let mergeSourceArray = movefrom+"-"+moveto+" ";

        moveidDynamicFromKey += mergethesemove;
        moveSourceArrayDynamicFromKey += mergeSourceArray
      }
    }
    // $wiremoveId.html(moveidDynamicFromKey); // updating
    $wiremoveId.html(moveidDynamicFromKey); // updating
    $moveId.html(moveidDynamicFromKey);
    $moveIdId.val(moveidDynamicFromKey);

    $moveSource.html(moveSourceArray);
    $moveSourceId.val(moveSourceArray);
    // $wiremoveSourceId.html(moveSourceArray); // updating
    $wiremoveSourceId.html(moveSourceArrayDynamicFromKey); // updating
  }





  allowlegalmoves.createFenData = function(){
    fendata.push(game.fen());
  }

  allowlegalmoves.getFenData = function(){
    return fendata;
  }

  allowlegalmoves.getVariationData = function(){
    return variationData;
  }

  allowlegalmoves.countAllFen = function(){
    return fendata.length;
  }

  allowlegalmoves.updateCountFenArray = function(){
    countFenArray = fendata.length;
  }

  allowlegalmoves.updateCountVariationArray = function(){
    countVariationArray = variationData.length;
  }


  allowlegalmoves.confirmPromotion = function(){
    const promotion = document.querySelector('input[name="promotion"]:checked').value;
    
    document.getElementById("promotionContainer").style.display = "none";
    document.getElementById("promotionModal").style.display = "none";

    if (!pendingMove) return;

  

    // game.move({'from':pendingMove.from, 'to':pendingMove.to});
    // // board.position(fenData);

    

    

    const move = game.move({
      from: pendingMove.from,
      to: pendingMove.to,
      promotion: promotion
    });

    // create variation array
    variationData.push(pendingMove);
    // create fen array
    fendata.push(game.fen());

    console.log(allowlegalmoves.getFenData());
    console.log(allowlegalmoves.getVariationData());
    console.log(game.ascii());

    pendingMove = null;

    if (move === null) {
      board.position(game.fen(), true); // Reset board
      return "snapback";
    }

    // // ===========================

    
    // // piece = pendingMove.piece;
    // //   source = pendingMove.from;
    // //   target = pendingMove.to;

    // //   moveIdArray += piece + source + target + " ";
    // //   moveSourceArray += source + "-" + target + " ";
    //   // $moveId.html(moveIdArray);
    //   // $moveIdId.val(moveIdArray);

    //   // $wiremoveId.html(moveIdArray); // updating
    //   let moveidDynamicFromKey = "";
    //   let moveSourceArrayDynamicFromKey = "";
    //   if(allowlegalmoves.getVariationData().length > 0){
    //     for(let i = 0; i < allowlegalmoves.getVariationData().length; i++){
    //       let movefrom = allowlegalmoves.getVariationData()[i].from;
    //       let moveto = allowlegalmoves.getVariationData()[i].to;
    //       let movepiece = allowlegalmoves.getVariationData()[i].piece;
    //       let mergethesemove = movepiece+movefrom+moveto+" ";
    //       let mergeSourceArray = movefrom+"-"+moveto+" ";

    //       moveidDynamicFromKey += mergethesemove;
    //       moveSourceArrayDynamicFromKey += mergeSourceArray
    //     }
    //   }
    //   $wiremoveId.html(moveidDynamicFromKey); // updating
    //   $moveId.html(moveidDynamicFromKey);
    //   $moveIdId.val(moveidDynamicFromKey);


    //   // $moveSource.html(moveSourceArray);
    //   // $moveSourceId.val(moveSourceArray);

    //   $moveSource.html(moveSourceArrayDynamicFromKey);
    //   $moveSourceId.val(moveSourceArrayDynamicFromKey);

    //   // $wiremoveSourceId.html(moveSourceArray); // updating
    //   $wiremoveSourceId.html(moveSourceArrayDynamicFromKey); // updating

    // // ===========================




    board.position(game.fen(), true);
    updateStatus();
    $wiregameVariantion.html(game.vgn());
    
  }




  // update the board position after the piece snap
  // for castling, en passant, pawn promotion
  function onSnapEnd() {
    board.position(game.fen());
  }

  function updateStatus() {
    var status = "";
    

    var moveColor = "White";
    if (game.turn() === "b") {
      moveColor = "Black";
      $savebutton.removeClass("hidden");

    }

    var WonColor = "Black";
    if (game.turn() === "b") {
      WonColor = "White";
    }

    // checkmate?
    if (game.in_checkmate()) {
      status = "Game over, " + moveColor + " is in checkmate.";
      $colorWon.html(WonColor);
      // $colorWonId.val(WonColor);
      $wirecolorWon.html(WonColor);
      $savebutton.removeClass("hidden");
      
    }

    // draw?
    else if (game.in_draw()) {
      status = "Game over, drawn position";
    }

    // game still on
    else {
      status = moveColor + " to move";

      // check?
      if (game.in_check()) {
        status += ", " + moveColor + " is in check";
      }
    }
    $thisfened = game.fen();
    $status.html(status);
    $fen.html(game.fen());
    $pgn.html(game.pgn());
    $variantionId.val(game.vgn());


    let pgn = game.pgn();
    pgn = pgn.replace(/\[SetUp\s+"1"\]\s*/, '');
    pgn = pgn.replace(/\[FEN\s+"[^"]*"\]\s*/, '');
    pgn = pgn.replace(/\d+\.\s*/g, '');
    
    // $wiregameVariantion.html(game.vgn());
    $wiregameVariantion.html(pgn);


    // $wireMaingameVariantion.html(game.vgn());
    $wireMaingameVariantion.html(pgn);
    datafenedString += $thisfened +" && ";

    $fened.val(datafenedString);
    datafened.push($thisfened);
    // console.log(datafened);
    $inputfen.val(game.fen());



    // $wirefened.html(datafenedString) // updating
    // $wirefened.html("") // updating
    let newDataFenedString = "";
    if(allowlegalmoves.getFenData().length > 0){
      for(var i = 1; i < allowlegalmoves.getFenData().length; i++){
        newDataFenedString += allowlegalmoves.getFenData()[i]+" && ";
      }
    }
    
    $wirefened.html(newDataFenedString) // updating


    $wiregameturn.html(game.turn())
    $getTurn.html(game.turn())

    jQuery('#sendDataBtn').trigger('click');
    jQuery('#clickWireMaingameVariantion').trigger('click');
  }





    //   var config = {
    //     draggable: true,
    //     position: "start",
    //     onDragStart: onDragStart,
    //     onDrop: onDrop,
    //     onSnapEnd: onSnapEnd,
    //   };

    //   board = Chessboard("myBoard", config);







    // ==================================================================================================
    // setboard start here

    var setupConfig = {
        draggable: true,
        dropOffBoard: 'trash',
        sparePieces: true
    };

    if (board) board.destroy(); // destroy existing board before re-creating
    board = Chessboard("myBoard", setupConfig);


    function boardPositionToFen(posObj, sideToMove = 'w', enPassant = '-', halfMove = '0', fullMove = '1') {
        const fileMap = { a: 0, b: 1, c: 2, d: 3, e: 4, f: 5, g: 6, h: 7 };
        const boardArray = Array(8).fill().map(() => Array(8).fill('1'));

        for (const square in posObj) {
            const file = fileMap[square[0]];
            const rank = 8 - parseInt(square[1]);
            const piece = posObj[square];
            boardArray[rank][file] = (piece[0] === 'w' ? piece[1].toUpperCase() : piece[1].toLowerCase());
        }

        const fenRows = boardArray.map(row => {
            let fenRow = '';
            let emptyCount = 0;

            row.forEach(cell => {
            if (cell === '1') {
                emptyCount++;
            } else {
                if (emptyCount > 0) {
                fenRow += emptyCount;
                emptyCount = 0;
                }
                fenRow += cell;
            }
            });

            if (emptyCount > 0) fenRow += emptyCount;

            return fenRow;
        });

        const piecePlacement = fenRows.join('/');
        const castling = detectCastlingRights(posObj);

        return `${piecePlacement} ${sideToMove} ${castling} ${enPassant} ${halfMove} ${fullMove}`;
    }

    function detectCastlingRights(pos) {
        let rights = '';

        // White King-side (K)
        if (pos.e1 === 'wK' && pos.h1 === 'wR' && !pos.f1 && !pos.g1) {
            rights += 'K';
        }
        // White Queen-side (Q)
        if (pos.e1 === 'wK' && pos.a1 === 'wR' && !pos.b1 && !pos.c1 && !pos.d1) {
            rights += 'Q';
        }
        // Black King-side (k)
        if (pos.e8 === 'bK' && pos.h8 === 'bR' && !pos.f8 && !pos.g8) {
            rights += 'k';
        }
        // Black Queen-side (q)
        if (pos.e8 === 'bK' && pos.a8 === 'bR' && !pos.b8 && !pos.c8 && !pos.d8) {
            rights += 'q';
        }

        return rights || '-';
    }

    allowlegalmoves.setupBoard = function() {
        // Setup mode: allow dragging and spare pieces
        var setupConfig = {
            draggable: true,
            dropOffBoard: 'trash',
            sparePieces: true
        };

        if (board) board.destroy(); // destroy existing board before re-creating
        board = Chessboard("myBoard", setupConfig);
    }

    allowlegalmoves.startGame = function(turn) {
        // Get the custom setup
        var position = board.position();

        // Convert position to FEN
        var fen = boardPositionToFen(position,turn); // you already have this function

        if (!game.load(fen)) {
            alert("Invalid FEN from setup!");
            return;
        }

        // Game mode: disable spare pieces, add game logic
        var playConfig = {
            position: fen,
            draggable: true,
            onDragStart: onDragStart,
            onDrop: onDrop,
            onSnapEnd: onSnapEnd
        };

        board.destroy(); // destroy setup board
        board = Chessboard("myBoard", playConfig); // recreate with new config


        fendata.push(fen);
        



        $thisfened = fen;
        // $status.html(status);
        $fen.html(fen);
        $pgn.html(game.pgn());
        $variantionId.val(game.vgn());
        $wiregameVariantion.html(game.vgn());
        $wireMaingameVariantion.html(game.vgn());
        datafenedString += $thisfened +" && ";

        $fened.val(datafenedString);
        datafened.push($thisfened);
        // console.log(datafened);
        $inputfen.val(fen);



        // $wirefened.html(datafenedString) // updating
        // $wirefened.html("") // updating



        let newDataFenedString = "";
        if(allowlegalmoves.getFenData().length > 0){
        for(var i = 1; i < allowlegalmoves.getFenData().length; i++){
            newDataFenedString += allowlegalmoves.getFenData()[i]+" && ";
        }
        }
        $wirefened.html(newDataFenedString) // updating


        $wiregameturn.html(game.turn())
        $getTurn.html(game.turn())

        jQuery('#sendDataBtn').trigger('click');
        // jQuery('#clickWireMaingameVariantion').trigger('click');




    }







    // setboard last here
    // =====================================================================================================










  $("#btnstart").on("click", function () {
    board.start;
    // var href = window.location.href;
    // window.location.href = href;
    location.reload();
  });
  // $("#btnflip").on("click", board.flip);

   //   updateStatus();





  // On Keypress
  document.onkeydown = function(e) {
    
    // top key
    if(e.keyCode == 38){
        // jQuery('#rightindex').text(0);
        // board.position(setPosition);
    }


    // bottom key
    if(e.keyCode == 40){   
        // jQuery('#rightindex').text(fenedVariantion.length);
        // var lastMoveid = fenedVariantion.length - 1;
        // var lastMove = fenedVariantion[lastMoveid];
        // board.position(lastMove);
    }



    // right key
    if(e.keyCode == 39){
      if(countFenArray === 0 || countFenArray === allowlegalmoves.countAllFen()) return;

      if(countFenArray < allowlegalmoves.countAllFen()){
        countFenArray++;
        countTotalClick = countFenArray;

        let fenData = allowlegalmoves.getFenData()[countTotalClick-1];
        let variationData = allowlegalmoves.getVariationData()[countTotalClick-2];
        
        game.move({'from':variationData.from, 'to':variationData.to});
        board.position(fenData);
        console.log(game.ascii());
        console.log(fenData);


        // console.log(variationData);
        // game.move(variationData);
      }

      // console.log(countTotalClick);

      // console.log(allowlegalmoves.getFenData());
      // console.log(allowlegalmoves.getVariationData());
      // console.log(game.ascii());


      // console.log(allowlegalmoves.getFenData()[countTotalClick-1]);
      // console.log(allowlegalmoves.getVariationData()[countTotalClick-1]);

      // console.log(allowlegalmoves.getFenData());
      // console.log(allowlegalmoves.getVariationData());
      // console.log(allowlegalmoves.countAllFen());
      console.log(countTotalClick);



        // if(rightindex < fenedVariantion.length){
        //     jQuery('#rightindex').text(rightindex + 1);
        // }
        // for(i = 0; i < fenedVariantion.length; i++){
        //     if(i === rightindex){
        //     board.move(variantion[i][0]);
        //     board.position(fenedVariantion[i]);
        //     }
        // }
    }



    // left key
    if(e.keyCode == 37){ 
      if(countFenArray === 0 || countFenArray === 1) return;

      if(countFenArray > 1){
        countFenArray--;
        countTotalClick = countFenArray;

        let fenData = allowlegalmoves.getFenData()[countTotalClick-1];
        let variationData = allowlegalmoves.getVariationData()[countTotalClick-1];
        
        game.undo();
        board.position(fenData);
        console.log(game.ascii());

        
      }

      
      console.log(allowlegalmoves.getVariationData());
      
      console.log(countTotalClick);
      

        
    }
  }

  
}


jQuery("document").ready(function () {
  allowlegalmoves();
  let sidturn = 'w';

  document.getElementById('sideTurn').addEventListener('change', function () {
    sidturn = this.value;
  });

  document.getElementById('startGame').addEventListener('click', function () {
    this.style.display = 'none';
    document.getElementById('sideTurn').style.display = 'none';

    allowlegalmoves.startGame(sidturn);
  });

  document.getElementById('setBtnflip').addEventListener('click', function () {
    board.flip()
    
    
  });

});

