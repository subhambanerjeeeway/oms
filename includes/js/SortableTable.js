//what type of data to be sorted.

//need to mention in the table header cell tag.

var type;

//index of the column to be sorted.


var columnIndex,lastIndex,isDescending;

//varaiables for creating up arrow and down arrow.


var upArrow,downArrow;

function initSortArrows()

{

//create a span element.


upArrow = document.createElement("SPAN");

var node6 = document.createTextNode("6");

upArrow.appendChild(node6);

//apply css class to show '5' as an arrow.


upArrow.className = "arrow";



//creating span tag for downArrow.


downArrow = document.createElement("SPAN");

var node5 = document.createTextNode("5");

downArrow.appendChild(node5);

downArrow.className = "arrow";

}



function toString(value)

{

return value.toUpperCase();

}

function toDate(value)

{

return Date.parse(value); 

}

function Custom(a,b)

{



if(a==undefined||b==undefined)

return 0;



var val1=a.children[columnIndex].innerText;

var val2=b.children[columnIndex].innerText;



var a1=val1.split('.');

var b1=val2.split('.');

//get the maximum length of array.


var maxlength;

if(a1.length>b1.length)

maxlength=a1.length;

else

maxlength=b1.length;

//iterate through array item to get individual order no .


for(var i=0;i<maxlength;i++)

{

//if both order number is same conitue to next order.else return the difference


if(a1[i]!=undefined && b1[i]!=undefined)

{

if(parseInt(a1[i])==parseInt(b1[i]))

{

continue;

}

else

{

if(parseInt(a1[i])<parseInt(b1[i]))

return isDescending?-1:+1;

if(parseInt(a1[i])>parseInt(b1[i]))

return isDescending ?+1:-1;

return 0; 



}

}

//if one of the order does not exists,return 1 or -1.


else

{

if(a1[i]==undefined)

return -1;

else

return 1;



}



}



return 0; 

}

//function returning another function.


function customCompare(type,isDescend,columnIndex)

{

var TypeCast;

//assign the typecast to point to the cast function.


//if type is 'Custom' then return the Custom() function.


if(type=="Number")

TypeCast=Number;

else if(type=="Date")

TypeCast=toDate;

else if(type=="Custom")

return Custom;

else

TypeCast=toString;









return function(row1,row2)

{

var val1,val2;



val1=row1.children[columnIndex].innerText;

val2=row2.children[columnIndex].innerText;

if(TypeCast(val1)<TypeCast(val2))

return isDescend ?-1:+1;

if(TypeCast(val1)>TypeCast(val2))

return isDescend ?+1:-1;

return 0;

} 



}



//function used for sorting table rows.


function sortTable(eventclick,index)

{

    //if arrows are not created create it.


    if(upArrow==undefined)

    initSortArrows();

    //get the TD element. 


    var cell=eventclick.srcElement;

    //if the user clicks on the "SPAN" tag which was added dynamically.


    if(cell.tagName=="SPAN")

    cell=cell.parentElement; 

    else if (cell.type==undefined)

    type="String";

    else

    type=cell.type;

    //set the current index.


    columnIndex=index;

    //get the head tag.


    var thead=cell.parentElement;

    var table=thead.parentElement.parentElement;

    //if clicked on span tag go one level up.


    if(!table.tBodies)

    {

    table=table.parentElement; 

    thead=thead.parentElement; 

    }

    var tblBody = table.tBodies[0];

    var tblRows = tblBody.rows;



    //set the direction.


    if(columnIndex==lastIndex)

    {

    if(isDescending==true)

    isDescending=false;

    else

    isDescending=true;

    }

    else 

    isDescending=true;

    //make the array of rows.


    var rowArray=new Array();



    //add each row to array.


    for(var i=0;i<tblRows.length;i++)

    {

    rowArray[i]=tblRows[i];

    } 

    //call the generic function to sort the array.


    //custom comare will return another function whih compares the value passed.


    rowArray.sort(customCompare(type,isDescending,columnIndex));



    //append the sorted array to table.


    for(var i=0;i<rowArray.length;i++)

    {

    tblBody.appendChild(rowArray[i]);

    }

    //first time sorting.


    if(lastIndex==undefined)

    {



    cell.appendChild(downArrow.cloneNode(true));

    isDescending=true;

    }

    else if(index!=lastIndex)

    {

    thead.cells[lastIndex].removeChild(thead.cells[lastIndex].children[0]);

    cell.appendChild(downArrow.cloneNode(true));

    }

    else if(index==lastIndex)

    {

    cell.removeChild(cell.children[0]);

    if(isDescending==true)

    cell.appendChild(downArrow.cloneNode(true));

    else

    cell.appendChild(upArrow.cloneNode(true));

    }

    //set the last sorted column index.


    lastIndex=index;

}