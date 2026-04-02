<?php 
/*
 * Write here your options
 */
$options = array(
array(
        "type" => "section",
        "icon" => "acera-icon-home",
        "title" => "Opciones Generales",
        "id" => "general",
        "expanded" => "true"
    ),
    array(
        "section" => "general",
        "type" => "heading",
        "title" => "Configuracion General",
        "id" => "general-config"
		),
		
	// Options under Configuracion general
array(
    "under_section" => "general-config",
    "type" => "checkbox",
    "name" => "Activar Peliculas online",
    "id" => array("activar-pelicula"),
    "options" => array("Desea Activar Modo Peliculas"), 
    "desc" => "Luego de activar el el modo peliculas online, podra agregar y mostrar el embed de la pelicula en el sitio web..",
    "default" => array("not")),

array(
    "under_section" => "general-config",
    "type" => "checkbox",
    "name" => "Cometarios con facebook",
    "id" => array("activar-comfacebook"),
    "options" => array("Desea activar cometarios con facebook?"), 
    "desc" => "Tome en cuenta que si activa los comentarios de facebook, se desactivaran los comentarios de Wordpress cms.",
    "default" => array("")),

// array(
//    "under_section" => "general-config",
//    "type" => "checkbox",
//    "name" => "Activar Autocompletador",
//    "id" => array("activar-autoimdb"),
//    "options" => array("Activar IMDB y Desantivar Filmaffinity"), 
//    "desc" => "<p style='color:#CC0000;font-weight: bold;'>Por defecto el auto-completado de contenido lo realiza Filmaffinity, si desea activar IMDb marque, una vez realizado eso el // auto-completado de contenido lo realizara solo IMDb</p>..",
 //   "default" => array("not")),

	array(
    "under_section" => "general-config",
    "type" => "image", //Required
    "placeholder" => "Subir logo",
    "name" => "Subir Logo", //Required
    "id" => "general-logo", //Required
    "desc" => "Si desea agregar un logotipo puede hacerlo desde aqui, debe ser exactamente de 200px de ancho por 38px de alto, en PNG con transparencia",
    "default" => ""),
	array(
    "under_section" => "general-config",
    "type" => "image", //Required
    "placeholder" => "Subir Favicon",
    "name" => "Subir Favicon", //Required
    "id" => "general-favicon", //Required
    "desc" => "Si desea agregar un favicon puede hacerlo aqui, preferentemente en formato (.ico) que es el estandard en los navegadores.",
    "default" => ""),

//	 array(
//    "under_section" => "general-config",
//    "type" => "checkbox",
//    "name" => "Mostrar mas contenido",
//    "id" => array("entrada-mas-contenido"),
//    "options" => array("Mostrar miniaturas en las entradas?"), 
//    "desc" => "De activar este modulo aparecera mas contenido disponible de forma aleatoria en la parte inferior de las entradas.",
//    "default" => array("not")),


	array(
    "under_section" => "general-config", //Required
    "type" => "textarea", //Required
    "name" => "Keywords", //Required
    "id" => "seo-keywords", //Required
    "placeholder" => "Palabras claves.",
    "desc" => "Agregue aqui todas las palabras claves de tu sitio web.",
    "default" => ""
),

	array(
    "under_section" => "general-config", //Required
    "type" => "textarea", //Required
    "name" => "Describe tu sitio", //Required
    "id" => "seo-descripcion", //Required
    "placeholder" => "Web Descripci&oacute;n",
    "desc" => "Has una breve descripci&oacute;n de lo que es y hace tu sitio web.",
    "default" => ""
),
	array(
    "under_section" => "general-config", //Required
    "type" => "textarea", //Required
    "name" => "Google Analytics", //Required
    "id" => "g-analytics", //Required
    "placeholder" => "Ingresar codigo de seguimiento",
    "desc" => "Agregue aqui su codigo de seguimiento de Google Analytics o similar.",
    "default" => ""
),


// array(
//     "under_section" => "general-config", //Required
//     "type" => "text", //Required
//     "name" => "Verificacion Webmaster Tools", //Required
//     "id" => "g-webmasters", //Required
//     "placeholder" => "Ingrese su codigo de verificacion",
//     "desc" => "Si desea verificar su sitio en Google Webmaster tools, puede pegar aqui su codigo de verificacion",
//     "default" => ""
// ),
// Options under Social Config
array(
        "section" => "general",
        "type" => "heading",
        "title" => "Configuracion Social",
        "id" => "general-social"
		),

array(
    "under_section" => "general-social", //Required
    "type" => "text", //Required
    "name" => "Facebook", //Required
    "id" => "fbk_url", //Required
    "placeholder" => "Facebook url",
    "desc" => "Ingrese la url de su Fanpage de Facebook, no olvide el http://",
    "default" => ""
),

array(
    "under_section" => "general-social", //Required
    "type" => "text", //Required
    "name" => "Usuario Twitter", //Required
    "id" => "tw_url", //Required
    "placeholder" => "Solo nombre",
    "desc" => "Ingrese el usuario de twitter (solo usuario, sin url)",
    "default" => ""
),
array(
    "under_section" => "general-social", //Required
    "type" => "text", //Required
    "name" => "Google +", //Required
    "id" => "google_url", //Required
    "placeholder" => "Google+ url",
    "desc" => "Ingrese la url de su perfil de Google+, no olvide el http://",
    "default" => ""
),
// Seccion diseno
array(
        "type" => "section",
        "icon" => "acera-icon-window",
        "title" => "Anuncios",
        "id" => "ads",
        "expanded" => "true"
    ),
// UNder mostrar ocultar
array(
        "section" => "ads",
        "type" => "heading",
        "title" => "Anuncio 160x600",
        "id" => "ads-160"
		),
array(
        "section" => "ads",
        "type" => "heading",
        "title" => "Anuncio 300x250",
        "id" => "ads-300"
		),

array(
        "section" => "ads",
        "type" => "heading",
        "title" => "Anuncio 336x280",
        "id" => "ads-336"
		),

		
array(
        "section" => "ads",
        "type" => "heading",
        "title" => "Anuncio 468x60",
        "id" => "ads-468"
		),



array(
    "under_section" => "ads-160", //Required
    "type" => "textarea", //Required
    "name" => "Anuncio de 160x600", //Required
    "id" => "ads-160-600", //Required
    "placeholder" => "Ingresar codigo de anuncio",
    "desc" => "Asegurate que sea el ancho de tu anuncio sea de 160x600",
    "default" => ""
),
    array(
    "under_section" => "ads-160",
    "type" => "checkbox",
    "name" => "Activar anuncio 160x600",
    "id" => array("activar-160"),
    "options" => array("Deseas mostrar este anuncio?"), 
    "desc" => "Marque la casilla si desea mostrar anuncios.",
    "default" => array("not")),

	array(
    "under_section" => "ads-300", //Required
    "type" => "textarea", //Required
    "name" => "Anuncio de 300x250", //Required
    "id" => "ads-300-250", //Required
    "placeholder" => "Ingresar codigo de anuncio",
    "desc" => "Asegurate que sea el del tamaño indicado para que entre justo en el dise&ntilde;o",
    "default" => ""
),

	 array(
    "under_section" => "ads-300",
    "type" => "checkbox",
    "name" => "Activar anuncio 300x250",
    "id" => array("activar-300"),
    "options" => array("Activar Anuncio de 300x250"), 
    "desc" => "Marque la casilla si desea mostrar anuncios.",
    "default" => array("not")),

	array(
    "under_section" => "ads-336", //Required
    "type" => "textarea", //Required
    "name" => "Anuncio de 336x280", //Required
    "id" => "ads-336-280", //Required
    "placeholder" => "Ingresar codigo de anuncio",
    "desc" => "Asegurate que sea el del tamaño indicado para que entre justo en el dise&ntilde;o",
    "default" => ""
),

    array(
    "under_section" => "ads-336",
    "type" => "checkbox",
    "name" => "Activar anuncio 336x280",
    "id" => array("activar-336"),
    "options" => array("Deseas mostrar este anuncio?"), 
    "desc" => "Marque la casilla si desea mostrar anuncios.",
    "default" => array("not")),

	array(
    "under_section" => "ads-468", //Required
    "type" => "textarea", //Required
    "name" => "Anuncio de 468x60", //Required
    "id" => "ads-468-60", //Required
    "placeholder" => "Ingresar codigo de anuncio",
    "desc" => "Asegurate que sea el del tamaño indicado para que entre justo en el dise&ntilde;o",
    "default" => ""
),

    array(
    "under_section" => "ads-468",
    "type" => "checkbox",
    "name" => "Activar anuncio 468x60",
    "id" => array("activar-468"),
    "options" => array("Deseas mostrar este anuncio?"), 
    "desc" => "Marque la casilla si desea mostrar anuncios.",
    "default" => array("not")),

);
?>