var i=0;
var j=0;
var audio1 =new Audio('audio/audio1.mp3');
var audio2 =new Audio('audio/audio2.mp3');
var audio3 =new Audio('audio/audio3.mp3');

function videochange()
{
i++;

console.log(i);
if(i==3)
{
i=0;
}
if(i==0)
{
document.getElementById("count").value=i;
document.getElementById("gray").style.filter="none";
document.getElementById("vfilter").textContent="vfilter";


}
if(i==1)
{
document.getElementById("count").value=i;
document.getElementById("gray").style.filter="grayscale(100%)";
document.getElementById("vfilter").textContent="gray";

}


if(i==2)
{
document.getElementById("gray").style.filter="hue-rotate(90deg)";
document.getElementById("count").value=i;
document.getElementById("vfilter").textContent="hue";

}
}

function audiochange()
{
j++;
//console.log("j"+j);
if(j==3)
{
j=0;
document.getElementById("count1").value=j;
document.getElementById("afilter").textContent="afilter";

}

if(j==1)
{
audio1.play();
document.getElementById("count1").value=j;
document.getElementById("afilter").textContent="child";

}

if(j==2)
{
audio2.play();
document.getElementById("count1").value=j;
document.getElementById("afilter").textContent="base";

}





}
