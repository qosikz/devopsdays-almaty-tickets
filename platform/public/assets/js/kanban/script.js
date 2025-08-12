//variables
let cardBeignDragged;
let dropzones = document.querySelectorAll('.dropzone');
let priorities;
// let cards = document.querySelectorAll('.kanbanCard');
let statusByColor = {
    "jira-card-yellow" : "Open",
    "blue" : "In Progress",
    "green" : "Done(In prod)",
};
let moves = {
    "jira-card-yellow" : [
        "blue",
    ],
    "blue" : [
        "green"
    ],
    "green" : [],
};
let dataCards = {
    config:{
        maxid:0
    },
    cards:[]
};

$(document).ready(()=>{
    $("#loadingScreen").addClass("d-none");
    initializeBoards();

    initializeCards();
    $('#add').click(()=>{
        const title = $('#titleInput').val()!==''?$('#titleInput').val():null;
        const description = $('#descriptionInput').val()!==''?$('#descriptionInput').val():null;
        $('#titleInput').val('');
        $('#descriptionInput').val('');
        if(title && description){
            let id = dataCards.config.maxid+1;
            const newCard = {
                id,
                title,
                description,
                position:"yellow",
                priority: false
            }
            dataCards.cards.push(newCard);
            dataCards.config.maxid = id;
            //save();
            appendComponents(newCard);
            initializeCards();
        }
    });

    $('.issue_title').click(function () {
        var boards   = $(this).parents('.issue').children('.boards');

        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
            boards.removeClass('open')
        } else {
            $(this).addClass('active');
            boards.addClass('open');
        }
    });
});

//functions
function initializeBoards(){
    let dropzones = document.querySelectorAll('.dropzone');
    dropzones.forEach(dropzone=>{
        dropzone.addEventListener('dragenter', dragenter);
        dropzone.addEventListener('dragover', dragover);
        dropzone.addEventListener('dragleave', dragleave);
        dropzone.addEventListener('drop', drop);
    });
}

function initializeCards(){
    cards = document.querySelectorAll('.kanbanCard');

    cards.forEach(card=>{
        card.addEventListener('dragstart', dragstart);
        card.addEventListener('drag', drag);
        card.addEventListener('dragend', dragend);
    });
}

function initializeComponents(dataArray){
    //create all the stored cards and put inside of the todo area
    dataArray.cards.forEach(card=>{
        appendComponents(card);
    })
}

function togglePriority(event){
    event.target.classList.toggle("is-priority");
    dataCards.cards.forEach(card=>{
        if(event.target.id.split('-')[1] === card.id.toString()){
            card.priority=card.priority?false:true;
        }
    })
}

function deleteCard(id){
    dataCards.cards.forEach(card=>{
        if(card.id === id){
            let index = dataCards.cards.indexOf(card);
            dataCards.cards.splice(index, 1);
        }
    })
}


function removeClasses(cardBeignDragged, color){
    cardBeignDragged.classList.remove('red');
    cardBeignDragged.classList.remove('blue');
    cardBeignDragged.classList.remove('purple');
    cardBeignDragged.classList.remove('green');
    cardBeignDragged.classList.remove('jira-card-yellow');
    cardBeignDragged.classList.add(color);
}

function position(cardBeignDragged, color){
    const index = dataCards.cards.findIndex(card => card.id === parseInt(cardBeignDragged.id));
    dataCards.cards[index].position = color;
}

//cards
function dragstart(){
    elementId = this.id;
    dropzones.forEach( dropzone=>dropzone.classList.add('highlight'));
    this.classList.add('is-dragging');
}

function drag(){
}

function dragend(){
    dropzones.forEach( dropzone=>dropzone.classList.remove('highlight'));
    this.classList.remove('is-dragging');
    var status = this.classList[1];
    var key = this.getElementsByClassName('title')[0].innerText;

    $.ajax({
        type: "GET",
        url: "/jira/board/change-status",
        data: {
            "status": statusByColor[status],
            "issue_key": key
        },
        success: function (data) {
            console.log(data)
        }
    });
}

// Release cards area
function dragenter(){
}

function dragover({target}){
    this.classList.add('over');
    cardBeignDragged = document.querySelector('.is-dragging');
    removeClasses(cardBeignDragged, this.id);
    this.appendChild(cardBeignDragged);
}

function dragleave(){
    this.classList.remove('over');
}

function drop(){
    this.classList.remove('over');
}
