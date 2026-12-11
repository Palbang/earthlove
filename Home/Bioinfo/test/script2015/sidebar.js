IE = (document.getElementById)
NS = (navigator.appName=="Netscape" && navigator.appVersion >= "4")

// 폰트키와 색을 정합니다.
YOffset=20;
NSYOffset=7;
XOffset="10";
NSXOffset=2;
staticMode="advanced";
staticYOffset=20;
linkAlign="center";
linkSize="-1";
linkFont="굴림";
linkColor="blue";
linkBGColor="white";
linkHColor="blue";
linkHBGColor="#FFFF99";
hdrAlign="center";
hdrSize="3";
hdrFont="Arial";
hdrColor="blue";
hdrBGColor="#0099FF";
menuIsStatic="yes";
menuWidth=100;
menuBGColor="blue";
subWidth=100;
subBGColor="blue";
baseTarget="";

subMenus = new Array();
items = new Array();
sub = -1;
names = -1;
lastY = 0;

function showNav(obj, e, which){
if (window.hiding){clearTimeout(hiding)}
if (IE) {
obj.style.pixelLeft=document.body.scrollLeft+event.clientX-event.offsetX+menuWidth-6
obj.style.pixelTop=document.body.scrollTop+event.clientY-event.offsetY-3
if (obj.style.pixelTop+obj.offsetHeight>document.body.scrollTop+document.body.clientHeight) {
obj.style.pixelTop=document.body.scrollTop+document.body.clientHeight-obj.offsetHeight}
obj.style.visibility="visible"
for (xyz=0; xyz<which; xyz++) document.all(subMenus[xyz]).style.visibility="hidden"
for (xyz=which+1; xyz<subMenus.length; xyz++) document.all(subMenus[xyz]).style.visibility="hidden"}
if (NS) {
obj.left=e.pageX-e.layerX+menuWidth-4
obj.top=e.pageY-e.layerY-1
if (obj.top+obj.document.height>window.pageYOffset+window.innerHeight) {
obj.top=window.pageYOffset+window.innerHeight-obj.document.height}
obj.visibility="show";
for (xyz=0; xyz<which; xyz++) document.layers[subMenus[xyz]].visibility="hide"
for (xyz=which+1; xyz<subMenus.length; xyz++) document.layers[subMenus[xyz]].visibility="hide"}}
function showNav2(obj){
if (window.hiding){clearTimeout(hiding)}
if (IE) {obj.style.visibility="visible"}
if (NS) {obj.visibility="show"}}
function hideNav() {
hiding = setTimeout('hideNav2();')}
function hideNav2() {
if (IE) {for (xyz=0; xyz<subMenus.length; xyz++) document.all(subMenus[xyz]).style.visibility="hidden"}
if (NS) {for (xyz=0; xyz<subMenus.length; xyz++) document.layers[subMenus[xyz]].visibility="hide"}}

function navMenuClick(e) {
if (this.target&&this.target=="_blank"){
window.open(this.link)}
else if (this.target&&this.target=="_top"){
top.location=this.link}
else if (this.target){
top.frames[this.target].location=this.link}
else {location = this.link;}}

function makeMenuStatic(mode) {
if (IE) {winY = document.body.scrollTop;var NM=document.all.navMenu.style}
if (NS) {winY = window.pageYOffset;var NM=document.navMenu}
if (mode=="smooth") {
if ((IE||NS) && winY!=lastY) {
smooth = .2 * (winY - lastY);
if(smooth > 0) smooth = Math.ceil(smooth);
else smooth = Math.floor(smooth);
if (IE) NM.pixelTop+=smooth;
if (NS) NM.top+=smooth;
lastY = lastY+smooth;}
setTimeout('makeMenuStatic("smooth")', 1)}
else if (mode=="advanced") {
if ((IE||NS) && winY>YOffset-staticYOffset) {
if (IE) {NM.pixelTop=winY+staticYOffset}
if (NS) {NM.top=winY+staticYOffset}}
else {
if (IE) {NM.pixelTop=YOffset}
if (NS) {NM.top=YOffset-NSYOffset}}
setTimeout('makeMenuStatic("advanced")', 1)}}

function startMenu(header){
if (IE){id='<DIV ID="navMenu" STYLE="position:absolute;z-index:199;width:1px;left:'+XOffset+';top:'+YOffset+';">'}
else {id=""}
if (header>''){head=header}
else {head='Menu'}
document.write('<LAYER NAME="navMenu" left="'+(XOffset-NSXOffset)+'" top="'+(YOffset-NSYOffset)+'" VISIBILITY="hidden">'+id+'<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 BGCOLOR="'+menuBGColor+'"><TR><TD><TABLE CELLPADDING=0 CELLSPACING=1 BORDER=0 WIDTH="'+menuWidth+'"><TR><TD BGCOLOR="'+hdrBGColor+'" ALIGN="'+hdrAlign+'"><FONT SIZE="'+hdrSize+'" FACE="'+hdrFont+'" COLOR="'+hdrColor+'"><B>'+head+'</TD></TR><TR><TD><TABLE CELLSPACING=0 CELLPADDING=0 BORDER=0 WIDTH="100%">')
cursub="navMenu"}

function addHdr(text) {
if (!text&&IE){height="2";t000=hdrBGColor;hdrBGColor=menuBGColor;}
else {height="0"}
document.write('</TABLE></TD></TR><TR><TD BGCOLOR="'+hdrBGColor+'" ALIGN="'+hdrAlign+'" WIDTH="100%" HEIGHT="'+height+'"><FONT SIZE="'+hdrSize+'" FACE="'+hdrFont+'" COLOR="'+hdrColor+'"><B>'+text+'</TD></TR><TR><TD><TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%">')
if (height=="2"){hdrBGColor=t000}}

function addItem(text, link, target, subName) {
names++;
if (subName&&cursub=="navMenu") {sub++; show="showNav(sub"+subName+", event, "+sub+")"; hide="hideNav()"; subMenus[sub]="sub"+subName}
else {show="";hide="";subName=names;}
if (!target){target=baseTarget}
if (cursub=="navMenu"){subName="main"+subName}
else {subName="s"+names}
if (IE){
document.write('<TR><TD id="'+subName+'c" BGCOLOR="'+linkBGColor+'" onmouseover="'+subName+'a.style.color=\''+linkHColor+'\';bgColor=\''+linkHBGColor+'\';'+show+'" onmouseout="'+subName+'a.style.color=\''+linkColor+'\';bgColor=\''+linkBGColor+'\';'+hide+'"><P ALIGN="'+linkAlign+'"><FONT SIZE="'+linkSize+'" FACE="'+linkFont+'" COLOR="'+linkColor+'"><DIV ID="'+subName+'a" STYLE="position:relative;width:100%;color:'+linkColor+';cursor:default" ALIGN="'+linkAlign+'">'+text+'</DIV></TD></TR>')}
if (NS){
temph=cursub+'.document.'+subName+'a.document.'+subName+'d'
document.write('<TR><TD BGCOLOR="'+linkBGColor+'"><ILAYER NAME="'+subName+'a"><LAYER NAME="'+subName+'c" WIDTH="100%" onmouseover="'+temph+'.zIndex=\'19\';'+show+'" onmouseout="'+temph+'.zIndex=\'17\';'+hide+'" Z-INDEX="20"></LAYER><LAYER NAME="'+subName+'d" WIDTH="100%" Z-INDEX="17" BGCOLOR="'+linkHBGColor+'"><P ALIGN="'+linkAlign+'"><FONT SIZE="'+linkSize+'" FACE="'+linkFont+'" COLOR="'+linkHColor+'">'+text+'</LAYER><LAYER NAME="'+subName+'b" WIDTH="100%" Z-INDEX="18" BGCOLOR="'+linkBGColor+'"><P ALIGN="'+linkAlign+'"><FONT SIZE="'+linkSize+'" FACE="'+linkFont+'" COLOR="'+linkColor+'">'+text+'</LAYER></ILAYER></TD></TR>')}
if (IE){temp=document.all(subName+"c")
if (target) {temp.target=target} temp.link=link;temp.onclick=navMenuClick}
if (NS){temp=document.layers[cursub].document.layers[subName+"a"].document.layers[subName+"c"]
if (target) {temp.target=target} temp.link=link;temp.captureEvents(Event.MOUSEUP);temp.onmouseup=navMenuClick
items[names]=subName;}}

function endMenu() {
document.write('</TABLE></TD></TR></TABLE></TD></TR></TABLE></LAYER>')
if (IE){document.write('</DIV>')}
if (menuIsStatic == "yes") {makeMenuStatic(staticMode);}
if (NS){
for (i=0; i<items.length; i++){
document.layers["navMenu"].document.layers[items[i]+"a"].document.layers[items[i]+"c"].clip.bottom=document.layers["navMenu"].document.layers[items[i]+"a"].document.layers[items[i]+"b"].document.height}
names=-1}}

function startSubMenu(subName, width) {
if (!width){width=subWidth}
if (IE){id='ID="sub'+subName+'" STYLE="Position:absolute;Z-Index:200;visibility:hidden;width:1px;" onmouseover="showNav2(sub'+subName+');main'+subName+'c.bgColor=\''+linkHBGColor+'\';main'+subName+'a.style.color=\''+linkHColor+'\';" onmouseout="hideNav(sub'+subName+');main'+subName+'c.bgColor=\''+linkBGColor+'\';main'+subName+'a.style.color=\''+linkColor+'\';"'}
document.write('<LAYER NAME="sub'+subName+'" visibility="hide" onmouseover="showNav2(sub'+subName+');window.top.document.navMenu.document.main'+subName+'a.document.main'+subName+'d.zIndex=\'19\';" onmouseout="hideNav(sub'+subName+');window.top.document.navMenu.document.main'+subName+'a.document.main'+subName+'d.zIndex=\'17\';"><DIV '+id+'><TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 BGCOLOR="'+subBGColor+'"><TR><TD><TABLE CELLPADDING=1 CELLSPACING=0 BORDER=0 BGCOLOR="'+subBGColor+'" WIDTH="'+width+'"><TR><TD><TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="'+width+'">')
cursub="sub"+subName}

function endSubMenu() {
document.write('</TABLE></TD></TR></TABLE></TD></TR></TABLE></DIV></LAYER>')
if (NS){
for (i=0; i<names+1; i++){
document.layers[cursub].document.layers[items[i]+"a"].document.layers[items[i]+"c"].clip.bottom=document.layers[cursub].document.layers[items[i]+"a"].document.layers[items[i]+"b"].document.height}
names=-1}}

function initNav() {
if (IE){document.all("navMenu").style.visibility="visible";}
if (NS){document.layers["navMenu"].visibility="show";}}

if (document.all||document.getElementById) {
newTitle=document.title
document.title="";
dt=-1;}
function decryptTitle() {
if (document.all||document.getElementById) {
if (dt<newTitle.length) {
dt++;
numbers="123456789"
temp1=newTitle.substring(0, dt+1)
for(theChar = dt; theChar < newTitle.length-1; theChar++){
temp1 += Math.floor(Math.random()*numbers.length);}
document.title=temp1;}
else {clearInterval(decryptIt)}}}
decryptIt = setInterval('decryptTitle()', 100);

YOffset=90;
NSYOffset=7;
XOffset="19";
NSXOffset=2;
staticMode="advanced";
staticYOffset=15;
linkAlign="center";
linkSize="-1";
linkFont="돋움";
linkColor="blue";
linkBGColor="white";
linkHColor="white";
linkHBGColor="#777777";
hdrAlign="center";
hdrSize="-1";
hdrFont="돋움";
hdrColor="white";
hdrBGColor="#170088";
menuIsStatic="yes";
menuWidth=100;
menuBGColor="blue";
subWidth=110;
subBGColor="blue";
baseTarget="";

startMenu('충범 홈'); // 타이틀 이름을 쓴다.
//아래는 타이틀 메뉴아래메뉴를 정한다.
addItem('스크립트', 'http://www.wkhc.ac.kr/~cbkim/d_frame9.html', '', '');
addItem('링크2', 'aaa.htm', '', '');
addItem('링크3', 'aaa.htm', '', '');

addHdr('메뉴2'); // 2번째 타이틀 메뉴

//이번엔 타이틀 메뉴 아래메뉴 및 submenu를 정한다. menu_x는 submenu의 이름
addItem('링크1', 'bbb.htm', '', 'menu_1');
addItem('링크2', 'bbb.htm', '', 'menu_2');
addItem('링크3', 'bbb.htm', '', 'menu_3');
addItem('링크4', 'bbb.htm', '', 'menu_4');
addItem('링크5', 'bbb.htm', '', 'menu_5');
addItem('링크6', 'bbb.htm', '', 'menu_6')
endMenu();

/* 두번째 메뉴 하위 메뉴를 정한다. menu_1','');에서 menu_1 다음 ''안에 숫치는 부메뉴 넓이를 말한다.
만약 ''안에 값을 지정하지 않을경우는 기본값으로 나타낸다.*/
startSubMenu('menu_1', '');  
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
addItem('부메뉴3', 'aaa.htm');
addItem('부메뉴4', 'aaa.htm');
endSubMenu();

startSubMenu('menu_2', '');
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
endSubMenu();

startSubMenu('menu_3', '');
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
addItem('부메뉴3', 'aaa.htm');
addItem('부메뉴4', 'aaa.htm');
endSubMenu();

startSubMenu('menu_4', '120');
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
addItem('부메뉴3', 'aaa.htm');
addItem('부메뉴4', 'aaa.htm');
addItem('부메뉴5', 'aaa.htm');
addItem('부메뉴6', 'aaa.htm');
addItem('부메뉴7', 'aaa.htm');
addItem('부메뉴8', 'aaa.htm');
endSubMenu();

startSubMenu('menu_5', '120');
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
addItem('부메뉴3', 'aaa.htm');
addItem('부메뉴4', 'aaa.htm');
addItem('부메뉴5', 'aaa.htm');
addItem('부메뉴6', 'aaa.htm');
addItem('부메뉴7', 'aaa.htm');
addItem('부메뉴8', 'aaa.htm');
endSubMenu();

startSubMenu('menu_6', '150');
addItem('부메뉴1', 'aaa.htm');
addItem('부메뉴2', 'aaa.htm');
addItem('부메뉴3', 'aaa.htm');
addItem('부메뉴4', 'aaa.htm');
addItem('부메뉴5', 'aaa.htm');
addItem('부메뉴6', 'aaa.htm');
addItem('부메뉴7', 'aaa.htm');
addItem('부메뉴8', 'aaa.htm');
addItem('부메뉴9', 'aaa.htm');
addItem('부메뉴10', 'aaa.htm');
addItem('부메뉴11', 'aaa.htm');
addItem('부메뉴12', 'aaa.htm');
addItem('부메뉴13', 'aaa.htm');
addItem('부메뉴14', 'aaa.htm');
addItem('부메뉴15', 'aaa.htm');
addItem('부메뉴16', 'aaa.htm');
endSubMenu();