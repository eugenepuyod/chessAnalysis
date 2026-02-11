
function allowlegalmoves() {
  var board = null;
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

  let fendata = ['rnbqkbnr/pppppppp/8/8/8/8/PPPPPPPP/RNBQKBNR w KQkq - 0 1'];
  let variationData = [];
  let countFenArray = 0;
  let countVariationArray = 0;

  let countTotalClick = 0;
  let orientation = 'white'; // or 'black'
  let dstart = "";
  let dlast = "";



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


    
    
    // updating wirefened
    updateStatus();

    // updating wiremoveId
    moveIdArray += piece + source + target + " ";
    moveSourceArray += source + "-" + target + " ";
    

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


    const svg = document.getElementById('arrows');
    svg.innerHTML = ''; // clear previous arrows
    
    getArrowMove();


  }


  function getArrowMove(){
    setTimeout(function() {
      const svg = document.getElementById('arrows');
      svg.innerHTML = ''; // clear previous arrows
      
      document.getElementById("arrows").classList.remove('hidden');
      document.getElementById("arrows").style.opacity = 1;

      let setIntval = setInterval(function(){
        dstart = document.getElementById("best_move_start").innerText;
        dlast = document.getElementById("best_move_last").innerText;

        console.log(dstart+" - "+dlast);
        drawArrow(dstart, dlast);
        // clearInterval(setIntval);
      }, 1000)
      

    }, 1700);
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
    $wiregameVariantion.html(game.vgn());
    $wireMaingameVariantion.html(game.vgn());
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

  var config = {
    draggable: true,
    position: "start",
    onDragStart: onDragStart,
    onDrop: onDrop,
    onSnapEnd: onSnapEnd,
    orientation: orientation,
  };

  board = Chessboard("myBoard", config);

  // additional for arrow resizing
  function resizeBoard() {
    const wrapper = document.getElementById('board-wrapper');
    const size = wrapper.offsetWidth;
    console.log(size);

    board.resize(size); // chessboard.js API
  }

  window.addEventListener('resize', resizeBoard);
  resizeBoard();
  // additional for arrow resizing last here


  $("#btnstart").on("click", function () {
    board.start;
    // var href = window.location.href;
    // window.location.href = href;
    location.reload();
  });
  $("#btnflip").on("click", board.flip);



  function squareToCoords(square) {
    const wrapper = document.getElementById('board-wrapper');
    const size = wrapper.offsetWidth;

    const files = 'abcdefgh';
    const squareSize = 95; // 400px board / 8
    
    let file = files.indexOf(square[0]);
    let rank = 8 - parseInt(square[1]);

    if (orientation === 'black') {
      file = 7 - file;
      rank = 7 - rank;
    }

    let getfile = file * squareSize + squareSize / 2;
    let getrank = rank * squareSize + squareSize / 2;

    if(size == 603 &&  size <= 670){
      getfile = file * squareSize + squareSize / 2 + 3;
      getrank = rank * squareSize + squareSize / 2 - 120;
    }


    return {
      // x: file * squareSize + squareSize / 2,
      // y: rank * squareSize + squareSize / 2

      x: getfile,
      y: getrank
    };
  }




  // function squareToCoords(square) {
  //     const files = 'abcdefgh';

  //     // Get the REAL rendered chessboard
  //     const boardEl = document.querySelector('#myBoard .board-b72b1');
  //     const svg = document.getElementById('arrows');

  //     if (!boardEl || !svg) return { x: 0, y: 0 };

  //     const boardRect = boardEl.getBoundingClientRect();
  //     const svgRect = svg.getBoundingClientRect();

  //     // Responsive square size
  //     const squareSize = boardRect.width / 8;

  //     let file = files.indexOf(square[0]);
  //     let rank = 8 - parseInt(square[1], 10);

  //     if (orientation === 'black') {
  //         file = 7 - file;
  //         rank = 7 - rank;
  //     }

  //     return {
  //         x: boardRect.left - svgRect.left + (file + 0.5) * squareSize,
  //         y: boardRect.top  - svgRect.top  + (rank + 0.5) * squareSize
  //     };
  // }






  // function squareToCoords(square) {
  //   const files = 'abcdefgh';

  //   const boardEl = document.querySelector('#myBoard .board-b72b1');
  //   const svg = document.getElementById('arrows');

  //   if (!boardEl || !svg) return { x: 0, y: 0 };

  //   const boardRect = boardEl.getBoundingClientRect();
  //   const svgRect = svg.getBoundingClientRect();

  //   // REAL square size after scaling
  //   const squareSize = boardRect.width / 8;

  //   let file = files.indexOf(square[0]);
  //   let rank = 8 - parseInt(square[1], 10);

  //   if (orientation === 'black') {
  //     file = 7 - file;
  //     rank = 7 - rank;
  //   }

  //   return {
  //     x: boardRect.left - svgRect.left + (file + 0.5) * squareSize,
  //     y: boardRect.top  - svgRect.top  + (rank + 0.5) * squareSize
  //   };
  // }




  // function drawArrow(from, to, color = 'rgba(255, 165, 0, 0.5)') {
  //     const svg = document.getElementById('arrows');
  //     svg.innerHTML = ''; // clear previous arrows

  //     const start = squareToCoords(from);
  //     const end = squareToCoords(to);

  //     const arrow = document.createElementNS('http://www.w3.org/2000/svg', 'line');
  //     arrow.setAttribute('x1', start.x);
  //     arrow.setAttribute('y1', start.y);
  //     arrow.setAttribute('x2', end.x);
  //     arrow.setAttribute('y2', end.y);
  //     arrow.setAttribute('stroke', color);
  //     arrow.setAttribute('stroke-width', '4');
  //     arrow.setAttribute('marker-end', 'url(#arrowhead)');

  //     const marker = document.createElementNS('http://www.w3.org/2000/svg', 'marker');
  //     marker.setAttribute('id', 'arrowhead');
  //     marker.setAttribute('markerWidth', '10');
  //     marker.setAttribute('markerHeight', '7');
  //     marker.setAttribute('refX', '9');
  //     marker.setAttribute('refY', '3.5');
  //     marker.setAttribute('orient', 'auto');

  //     const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
  //     path.setAttribute('d', 'M0,0 L0,7 L10,3.5 z');
  //     path.setAttribute('fill', color);
  //     marker.appendChild(path);

  //     svg.appendChild(marker);
  //     svg.appendChild(arrow);
  // }

  function drawArrow(from, to, color = 'rgba(255, 165, 0, 0.7)') {
    const svg = document.getElementById('arrows');
    svg.innerHTML = ''; // clear previous arrows

    const start = squareToCoords(from);
    const end = squareToCoords(to);

    // Calculate the distance (length) between the start and end points
    const dx = end.x - start.x;
    const dy = end.y - start.y;
    const length = Math.sqrt(dx * dx + dy * dy);

    // Calculate direction vector
    const normalizedDx = dx / length;
    const normalizedDy = dy / length;

    // Move the end point 30px towards the start (if desired)
    const newEndX = end.x - normalizedDx * 35;
    const newEndY = end.y - normalizedDy * 35;

    // Dynamically scale the arrowhead size based on the line length
    const arrowheadSize = Math.min(length / 5, 3.4)  - 0.5; // Ensure the arrowhead is not bigger than 1/5th of the line's length or 15px

    // Create the arrow line
    const arrow = document.createElementNS('http://www.w3.org/2000/svg', 'line');
    arrow.setAttribute('x1', start.x);
    arrow.setAttribute('y1', start.y);
    arrow.setAttribute('x2', newEndX);
    arrow.setAttribute('y2', newEndY);
    arrow.setAttribute('stroke', color);           // Set stroke color for the line
    arrow.setAttribute('stroke-width', '20');      // Set stroke width for the line
    // arrow.setAttribute('stroke-linecap', 'round'); // Round the tail of the line
    arrow.setAttribute('marker-end', 'url(#arrowhead)'); // Add arrowhead at the end

    // Create the arrowhead marker
    const marker = document.createElementNS('http://www.w3.org/2000/svg', 'marker');
    marker.setAttribute('id', 'arrowhead');
    marker.setAttribute('markerWidth', '30');  // Scale the width of the arrowhead
    marker.setAttribute('markerHeight', '20');  // Adjust the height proportionally
    marker.setAttribute('refX', arrowheadSize - 2.89);  // Adjust the reference point to match the new size
    marker.setAttribute('refY', arrowheadSize / 2);
    marker.setAttribute('orient', 'auto');

    // Create the arrowhead path
    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    path.setAttribute('d', `M0,0 L0,${arrowheadSize} L${arrowheadSize - 1},${arrowheadSize / 2} z`);
    path.setAttribute('fill', color);          // Set fill color for the arrowhead
    path.setAttribute('stroke', 'none');       // Remove border from the arrowhead path
    marker.appendChild(path);

    svg.appendChild(marker);
    svg.appendChild(arrow);
}

  allowlegalmoves.flipBoard = function() {
      orientation = (orientation === 'white') ? 'black' : 'white';
      board.orientation(orientation);
      if(dstart === "" && dlast === "") return;
      drawArrow(dstart, dlast); // re-draw with flipped coords
  }


  updateStatus();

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

      }  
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
    }
  }

  
}


jQuery("document").ready(function () {
  allowlegalmoves();
});


