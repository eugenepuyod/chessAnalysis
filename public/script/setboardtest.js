var board;
var game = new Chess();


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

function setupBoard() {
// Setup mode: allow dragging and spare pieces
var setupConfig = {
    draggable: true,
    dropOffBoard: 'trash',
    sparePieces: true
};

if (board) board.destroy(); // destroy existing board before re-creating
board = Chessboard("myBoard", setupConfig);
}

function startGame() {
// Get the custom setup
var position = board.position();

// Convert position to FEN
var fen = boardPositionToFen(position,'b'); // you already have this function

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
}





























// function onDragStart(source, piece, position, orientation) {
// if ((game.turn() === 'w' && piece.search(/^b/) !== -1) ||
//     (game.turn() === 'b' && piece.search(/^w/) !== -1)) {
//     return false;
// }
// }

// function onDrop(source, target) {
// var move = game.move({
//     from: source,
//     to: target,
//     promotion: 'q'
// });

// if (move === null) return 'snapback';
// }

// function onSnapEnd() {
// board.position(game.fen());
// }