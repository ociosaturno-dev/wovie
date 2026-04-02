$(document).on("ready",function(){

$(document).on('click','.click',function(){
var id_div = $(this).attr('id');
$('.click').removeClass('se');
$(this).addClass('se');
$('div').removeClass('block');
$('#tab_'+id_div).addClass('block');
return false;
});


$("#carrutop").jCarouselLite({
vertical:false,
hoverPause:true, 
btnNext: "#car_top .b",
btnPrev: "#car_top .a",
visible: 6,
speed: 700,
auto: 2000,
});

$("#carru2").jCarouselLite({
vertical:false,
hoverPause:true, 
btnNext: "#slidem .b",
btnPrev: "#slidem .a",
visible: 6,
speed: 500,
auto: 1000,
});


/** top noticias **/

$(document).on('click','#tp-noti',function(){
if( $('#tp-noticias').length == 0 ) $('<div/>',{ 'id': 'tp-noticias' }).appendTo('.top-noticias');
$('body').addClass('borrar_top');
$.get( "ajax.global.php", { cmd: "top-noticias"} ).done(function( data ) {
	$('#tp-noticias').html( data );
	$(document).on('click','.borrar_top',function(){
		$(this).removeClass('borrar_top');
		$('#tp-noticias').remove();
	});
});

return false;
});

$(document).on('click','.t-n-f',function(){
var link = $(this).attr('href');
var nombre = $(this).find('span').text();
var img = $(this).find('.img>img').attr('src');
var descripcion = $(this).find('i').text();
var html = '<a href="'+link+'">'
		+'<div class="img"> <h2>'+nombre+'</h2> <img src="'+img+'" /> </div>'
		+'<p>'+descripcion+'</p></a>';
	$('.vista-noticia').html( html );
return false;
});



});


var amigable = (function() {
var tildes = "ÃÀÁÄÂÈÉËÊÌÍÏÎÒÓÖÔÙÚÜÛãàáäâèéëêìíïîòóöôùúüûÑñÇç", 
conver = "AAAAAEEEEIIIIOOOOUUUUaaaaaeeeeiiiioooouuuunncc",
cuerpo = {};

for (var i=0, j=tildes.length; i<j; i++ ) { 
cuerpo[tildes.charAt(i)] = conver.charAt(i);}
return function(str) {
var salida = [];
for( var i = 0, j = str.length; i < j; i++) {
var c = str.charAt( i );
if(cuerpo.hasOwnProperty(str.charAt(i))) {
salida.push(cuerpo[c]);
} else {salida.push(c);}}
return salida.join('').replace(/[^-A-Za-z0-9]+/g,'-').replace('---','-').toLowerCase();}
})();

function vercarte(fln){
cadenabus=fln.q.value;
if(cadenabus){bus = amigable(cadenabus);
parent.location.href = './ver/'+bus+'';
//alert(bus);
}}